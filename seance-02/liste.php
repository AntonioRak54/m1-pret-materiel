<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$equipements = $pdo->query('SELECT * FROM equipements ORDER BY reference')->fetchAll();

$badges = [
    'Disponible' => 'text-bg-success',
    'Prêté'      => 'text-bg-warning',
    'En panne'   => 'text-bg-danger',
];
?>
<!DOCTYPE html>
<html lang="fr">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Équipements | Prêt de matériel</title>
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
      <h2 class="mb-4">Équipements</h2>

      <?php if (empty($equipements)): ?>
        <div class="alert alert-info">Aucun équipement</div>
      <?php else: ?>
        <div class="table-responsive">
          <table class="table table-striped table-hover align-middle">
            <thead class="table-light">
              <tr>
                <th>Référence</th>
                <th>Désignation</th>
                <th>État</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($equipements as $eq): ?>
                <tr>
                  <td><?= e($eq['reference']) ?></td>
                  <td><?= e($eq['designation']) ?></td>
                  <td>
                    <span class="badge <?= $badges[$eq['etat']] ?? 'text-bg-secondary' ?>"><?= e($eq['etat']) ?></span>
                  </td>
                  <td>
                    <a class="btn btn-sm btn-outline-primary" href="detail.php?id=<?= (int) $eq['id'] ?>">Voir</a>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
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
