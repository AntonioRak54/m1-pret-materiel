<!DOCTYPE html>
<html lang="fr">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Nouveau prêt | Prêt de matériel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
  </head>
  <body>
    <header>
      <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
          <a class="navbar-brand" href="index.html">Prêt de matériel</a>
          <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navPrincipale" aria-controls="navPrincipale" aria-expanded="false" aria-label="Afficher la navigation">
            <span class="navbar-toggler-icon"></span>
          </button>
          <div class="collapse navbar-collapse" id="navPrincipale">
            <ul class="navbar-nav ms-auto">
              <li class="nav-item">
                <a class="nav-link" href="liste.html">Équipements</a>
              </li>
              <li class="nav-item">
                <a class="nav-link active" aria-current="page" href="formulaire.html">Nouveau prêt</a>
              </li>
            </ul>
          </div>
        </div>
      </nav>
    </header>

    <main class="container py-4">
      <h2 class="mb-4">Nouveau prêt</h2>
      <form action="#" method="post">
        <div class="row g-3">
          <div class="col-12">
            <label for="emprunteur" class="form-label">Nom de l'emprunteur</label>
            <input type="text" class="form-control" id="emprunteur" name="nom" required>
          </div>
          <div class="col-12">
            <label for="email" class="form-label">E-mail</label>
            <input type="email" class="form-control" id="email" name="email" required>
          </div>
          <div class="col-12">
            <label for="equipement" class="form-label">Équipement</label>
            <select class="form-select" id="equipement" name="equipement">
              <option value="VP-001">Vidéoprojecteur</option>
              <option value="VP-002">Appareil photo</option>
              <option value="VP-003">Ordinateur</option>
            </select>
          </div>
          <div class="col-md-6">
            <label for="date_sortie" class="form-label">Date de sortie</label>
            <input type="date" class="form-control" id="date_sortie" name="date_sortie" required>
          </div>
          <div class="col-md-6">
            <label for="date_retour" class="form-label">Retour prévu</label>
            <input type="date" class="form-control" id="date_retour" name="date_retour" required>
          </div>
          <div class="col-12">
            <label for="remarques" class="form-label">Remarques</label>
            <textarea class="form-control" id="remarques" name="remarques" rows="3"></textarea>
          </div>
          <div class="col-12">
            <button type="submit" class="btn btn-primary w-100">Enregistrer le prêt</button>
          </div>
        </div>
      </form>
    </main>

    <footer class="border-top mt-5 py-3 text-center text-secondary small">
      <div class="container">
        <p class="mb-0">© 2026 ITUniversity</p>
      </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>
