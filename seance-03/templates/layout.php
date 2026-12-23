<?php
$chemin = chemin_courant();
$actifListe = $chemin === '/equipements' || str_starts_with($chemin, '/equipements/');
$actifFormulaire = $chemin === '/prets/nouveau';
?>
<!DOCTYPE html>
<html lang="fr">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titre) ?> | <?= e(NOM_APPLICATION) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= e(url('/css/style.css')) ?>" rel="stylesheet">
  </head>
  <body>
    <header>
      <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
          <a class="navbar-brand" href="<?= e(url('/')) ?>"><?= e(NOM_APPLICATION) ?></a>
          <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navPrincipale" aria-controls="navPrincipale" aria-expanded="false" aria-label="Afficher la navigation">
            <span class="navbar-toggler-icon"></span>
          </button>
          <div class="collapse navbar-collapse" id="navPrincipale">
            <ul class="navbar-nav ms-auto">
              <li class="nav-item">
                <a class="nav-link<?= $actifListe ? ' active' : '' ?>"<?= $actifListe ? ' aria-current="page"' : '' ?> href="<?= e(url('/equipements')) ?>">Équipements</a>
              </li>
              <li class="nav-item">
                <a class="nav-link<?= $actifFormulaire ? ' active' : '' ?>"<?= $actifFormulaire ? ' aria-current="page"' : '' ?> href="<?= e(url('/prets/nouveau')) ?>">Nouveau prêt</a>
              </li>
            </ul>
          </div>
        </div>
      </nav>
    </header>

<?= $contenu ?>

    <footer class="border-top mt-5 py-3 text-center text-secondary small">
      <div class="container">
        <p class="mb-0">© 2026 ITUniversity</p>
      </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>
