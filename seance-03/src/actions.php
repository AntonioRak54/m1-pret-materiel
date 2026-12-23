<?php
function charger_equipements_disponibles(PDO $pdo): array
{
    return $pdo->query("SELECT * FROM equipements WHERE etat = 'Disponible' ORDER BY reference")->fetchAll();
}

function date_valide(string $date): bool
{
    $objet = DateTimeImmutable::createFromFormat('!Y-m-d', $date);
    return $objet !== false && $objet->format('Y-m-d') === $date;
}

function action_accueil(): void
{
    vue('accueil', [], 'Accueil');
}

function action_liste(): void
{
    $pdo = connecter();

    $q = trim($_GET['q'] ?? '');
    $etatFiltre = trim($_GET['etat'] ?? '');
    $etatsAutorises = ['Disponible', 'Prêté', 'En panne'];

    $sql = 'SELECT * FROM equipements WHERE 1 = 1';
    $parametres = [];

    if ($q !== '') {
        $sql .= ' AND designation LIKE :q';
        $parametres[':q'] = '%' . $q . '%';
    }
    if (in_array($etatFiltre, $etatsAutorises, true)) {
        $sql .= ' AND etat = :etat';
        $parametres[':etat'] = $etatFiltre;
    } else {
        $etatFiltre = '';
    }
    $sql .= ' ORDER BY reference';

    $requete = $pdo->prepare($sql);
    $requete->execute($parametres);
    $equipements = $requete->fetchAll();

    vue('liste', [
        'equipements'    => $equipements,
        'q'              => $q,
        'etatFiltre'     => $etatFiltre,
        'etatsAutorises' => $etatsAutorises,
    ], 'Équipements');
}

function action_detail(int $id): void
{
    $pdo = connecter();

    $requete = $pdo->prepare('SELECT * FROM equipements WHERE id = :id');
    $requete->execute([':id' => $id]);
    $equipement = $requete->fetch();

    if (!$equipement) {
        erreur(404, "Cet équipement n'existe pas.");
    }

    $requetePrets = $pdo->prepare(
        'SELECT * FROM prets WHERE equipement_id = :id ORDER BY date_sortie DESC, id DESC'
    );
    $requetePrets->execute([':id' => $id]);
    $prets = $requetePrets->fetchAll();

    vue('detail', [
        'equipement' => $equipement,
        'prets'      => $prets,
    ], $equipement['reference'] . ' · ' . $equipement['designation']);
}

function action_formulaire(): void
{
    $pdo = connecter();
    $equipements = charger_equipements_disponibles($pdo);

    $selection = filter_var($_GET['equipement'] ?? null, FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1],
    ]);
    if ($selection === false) {
        $selection = 0;
    }

    $valeurs = [
        'nom'         => '',
        'email'       => '',
        'equipement'  => $selection,
        'date_sortie' => '',
        'date_retour' => '',
        'remarques'   => '',
    ];

    vue('formulaire', [
        'equipements' => $equipements,
        'valeurs'     => $valeurs,
        'erreurs'     => [],
    ], 'Nouveau prêt');
}

function action_enregistrer(): void
{
    $pdo = connecter();

    $valeurs = [
        'nom'         => trim($_POST['nom'] ?? ''),
        'email'       => trim($_POST['email'] ?? ''),
        'equipement'  => (int) ($_POST['equipement'] ?? 0),
        'date_sortie' => trim($_POST['date_sortie'] ?? ''),
        'date_retour' => trim($_POST['date_retour'] ?? ''),
        'remarques'   => trim($_POST['remarques'] ?? ''),
    ];

    $erreurs = [];

    if ($valeurs['nom'] === '') {
        $erreurs[] = "Le nom de l'emprunteur est obligatoire.";
    }
    if ($valeurs['email'] === '' || !filter_var($valeurs['email'], FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = "L'adresse e-mail est invalide.";
    }

    if ($valeurs['equipement'] <= 0) {
        $erreurs[] = 'Veuillez choisir un équipement.';
    } else {
        $requete = $pdo->prepare('SELECT * FROM equipements WHERE id = :id');
        $requete->execute([':id' => $valeurs['equipement']]);
        $equipement = $requete->fetch();

        if (!$equipement) {
            $erreurs[] = "Cet équipement n'existe pas.";
        } elseif ($equipement['etat'] !== 'Disponible') {
            $erreurs[] = "Cet équipement n'est pas disponible.";
        }
    }

    if ($valeurs['date_sortie'] === '' || !date_valide($valeurs['date_sortie'])) {
        $erreurs[] = 'La date de sortie est invalide.';
    }
    if ($valeurs['date_retour'] === '' || !date_valide($valeurs['date_retour'])) {
        $erreurs[] = 'La date de retour prévue est invalide.';
    }
    if (
        date_valide($valeurs['date_sortie'])
        && date_valide($valeurs['date_retour'])
        && $valeurs['date_retour'] < $valeurs['date_sortie']
    ) {
        $erreurs[] = 'La date de retour prévue doit être après la date de sortie.';
    }

    if (!empty($erreurs)) {
        $equipements = charger_equipements_disponibles($pdo);
        vue('formulaire', [
            'equipements' => $equipements,
            'valeurs'     => $valeurs,
            'erreurs'     => $erreurs,
        ], 'Nouveau prêt');
        return;
    }

    $pdo->beginTransaction();
    try {
        $requete = $pdo->prepare(
            'INSERT INTO prets (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques)
             VALUES (:equipement_id, :emprunteur, :email, :date_sortie, :date_retour_prevue, :remarques)'
        );
        $requete->execute([
            ':equipement_id'     => $valeurs['equipement'],
            ':emprunteur'        => $valeurs['nom'],
            ':email'             => $valeurs['email'],
            ':date_sortie'       => $valeurs['date_sortie'],
            ':date_retour_prevue' => $valeurs['date_retour'],
            ':remarques'         => $valeurs['remarques'] !== '' ? $valeurs['remarques'] : null,
        ]);

        $requete = $pdo->prepare(
            "UPDATE equipements SET etat = 'Prêté' WHERE id = :id AND etat = 'Disponible'"
        );
        $requete->execute([':id' => $valeurs['equipement']]);

        $pdo->commit();
    } catch (Throwable $exception) {
        $pdo->rollBack();
        throw $exception;
    }

    rediriger('/equipements/' . $valeurs['equipement']);
}

function action_retour(int $id): void
{
    $pdo = connecter();

    $requete = $pdo->prepare('SELECT * FROM prets WHERE id = :id');
    $requete->execute([':id' => $id]);
    $pret = $requete->fetch();

    if (!$pret) {
        erreur(404, "Ce prêt n'existe pas.");
    }
    if (!empty($pret['date_retour_effective'])) {
        erreur(409, 'Ce prêt a déjà été rendu.');
    }

    $pdo->beginTransaction();
    try {
        $requete = $pdo->prepare(
            'UPDATE prets SET date_retour_effective = :date WHERE id = :id AND date_retour_effective IS NULL'
        );
        $requete->execute([
            ':date' => date('Y-m-d'),
            ':id'   => $id,
        ]);

        $requete = $pdo->prepare("UPDATE equipements SET etat = 'Disponible' WHERE id = :id");
        $requete->execute([':id' => $pret['equipement_id']]);

        $pdo->commit();
    } catch (Throwable $exception) {
        $pdo->rollBack();
        throw $exception;
    }

    rediriger('/equipements/' . $pret['equipement_id']);
}
