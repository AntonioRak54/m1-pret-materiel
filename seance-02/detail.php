<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();

$id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1],
]);

$badges = [
    'Disponible' => 'text-bg-success',
    'Prêté'      => 'text-bg-warning',
    'En panne'   => 'text-bg-danger',
];

$equipement = null;
$prets = [];

if ($id !== false) {
    $requete = $pdo->prepare('SELECT * FROM equipements WHERE id = :id');
    $requete->execute([':id' => $id]);
    $equipement = $requete->fetch();

    if ($equipement) {
        $requetePrets = $pdo->prepare(
            'SELECT * FROM prets WHERE equipement_id = :id ORDER BY date_sortie DESC, id DESC'
        );
        $requetePrets->execute([':id' => $id]);
        $prets = $requetePrets->fetchAll();
    }
}

if (!$equipement) {
    http_response_code(404);
}
?>
<!DOCTYPE html>
<html lang="fr">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $equipement ? e($equipement['reference'] . ' · ' . $equipement['designation']) : 'Équipement introuvable' ?> | Prêt de matériel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
  </head>
  <body>
    <header>
      <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
          <a class="navbar-brand" href="index.php">Prêt de matériel</a>
          <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navPrincipale" aria-controls="navPrincipale" aria-expanded="false" aria-label="Afficher la navigation">
            <span class="navbar-toggler-icon"></span>
          </button>
          <div class="collapse navbar-collapse" id="navPrincipale">
            <ul class="navbar-nav ms-auto">
              <li class="nav-item">
                <a class="nav-link active" aria-current="page" href="liste.php">Équipements</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="formulaire.php">Nouveau prêt</a>
              </li>
            </ul>
          </div>
        </div>
      </nav>
    </header>

    <main class="container py-4">
      <a href="liste.php" class="btn btn-sm btn-outline-secondary mb-3">← Retour à la liste</a>

      <?php if (!$equipement): ?>
        <div class="alert alert-danger">
          <?= $id === false ? "Identifiant d'équipement invalide." : "Cet équipement n'existe pas." ?>
        </div>
      <?php else: ?>
        <article class="card mb-4">
          <div class="card-body">
            <h2 class="card-title h4">
              <?= e($equipement['reference']) ?> · <?= e($equipement['designation']) ?>
              <span class="badge <?= $badges[$equipement['etat']] ?? 'text-bg-secondary' ?>"><?= e($equipement['etat']) ?></span>
            </h2>
            <?php if ($equipement['etat'] === 'Disponible'): ?>
              <a href="formulaire.php?equipement=<?= (int) $equipement['id'] ?>" class="btn btn-primary">Emprunter</a>
            <?php endif; ?>
          </div>
        </article>

        <section>
          <h3 class="h5 mb-3">Historique des prêts</h3>
          <?php if (empty($prets)): ?>
            <p class="text-secondary">Aucun prêt enregistré pour cet équipement.</p>
          <?php else: ?>
            <ul class="list-group">
              <?php foreach ($prets as $pret): ?>
                <li class="list-group-item">
                  <?= e($pret['emprunteur']) ?> · <?= e($pret['date_sortie']) ?> → <?= e($pret['date_retour_prevue']) ?>
                  <?php if (!empty($pret['date_retour_effective'])): ?>
                    · retourné le <?= e($pret['date_retour_effective']) ?>
                  <?php else: ?>
                    · prêt en cours
                  <?php endif; ?>
                  <?php if (!empty($pret['remarques'])): ?>
                    <span class="text-secondary">— <?= e($pret['remarques']) ?></span>
                  <?php endif; ?>
                </li>
              <?php endforeach; ?>
            </ul>
          <?php endif; ?>
        </section>
      <?php endif; ?>
    </main>

    <footer class="border-top mt-5 py-3 text-center text-secondary small">
      <div class="container">
        <p class="mb-0">© 2026 ITUniversity</p>
      </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>
