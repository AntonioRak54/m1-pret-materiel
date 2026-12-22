<?php
$titrePage = $titrePage ?? 'Prêt de matériel';
$pageActive = $pageActive ?? '';
?>
<!DOCTYPE html>
<html lang="fr">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titrePage) ?> | Prêt de matériel</title>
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
                <a class="nav-link<?= $pageActive === 'liste' ? ' active' : '' ?>"<?= $pageActive === 'liste' ? ' aria-current="page"' : '' ?> href="liste.php">Équipements</a>
              </li>
              <li class="nav-item">
                <a class="nav-link<?= $pageActive === 'formulaire' ? ' active' : '' ?>"<?= $pageActive === 'formulaire' ? ' aria-current="page"' : '' ?> href="formulaire.php">Nouveau prêt</a>
              </li>
            </ul>
          </div>
        </div>
      </nav>
    </header>
