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
    $titrePage = 'Équipement introuvable';
} else {
    $titrePage = $equipement['reference'] . ' · ' . $equipement['designation'];
}
$pageActive = 'liste';
require __DIR__ . '/inc/header.php';
?>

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

<?php require __DIR__ . '/inc/footer.php'; ?>
