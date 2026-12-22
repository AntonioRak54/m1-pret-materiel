<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$q = trim($_GET['q'] ?? '');
$requete = $pdo->prepare('SELECT * FROM equipements WHERE designation LIKE :q ORDER BY reference');
$requete->execute([':q' => '%' . $q . '%']);
$equipements = $requete->fetchAll();

$badges = [
    'Disponible' => 'text-bg-success',
    'Prêté'      => 'text-bg-warning',
    'En panne'   => 'text-bg-danger',
];

$titrePage = 'Équipements';
$pageActive = 'liste';
require __DIR__ . '/inc/header.php';
?>

    <main class="container py-4">
      <h2 class="mb-4">Équipements</h2>

      <form action="liste.php" method="get" class="row g-2 mb-4">
        <div class="col-md-8">
          <label for="q" class="form-label">Rechercher une désignation</label>
          <input type="search" class="form-control" id="q" name="q" value="<?= e($q) ?>">
        </div>
        <div class="col-md-4 d-flex align-items-end">
          <button type="submit" class="btn btn-primary w-100">Rechercher</button>
        </div>
      </form>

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

<?php require __DIR__ . '/inc/footer.php'; ?>
