<?php
require __DIR__ . '/inc/db.php';

$titrePage = 'Accueil';
$pageActive = '';
require __DIR__ . '/inc/header.php';
?>

    <main class="container py-4">
      <h2 class="mb-3">Prêt de matériel</h2>
      <p>Bienvenue sur l'application de prêt de matériel de l'ITUniversity.</p>
      <a href="liste.php" class="btn btn-primary">Voir les équipements</a>
      <a href="formulaire.php" class="btn btn-outline-primary">Nouveau prêt</a>
    </main>

<?php require __DIR__ . '/inc/footer.php'; ?>
