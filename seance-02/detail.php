<!DOCTYPE html>
<html lang="fr">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Détail de l'équipement | Prêt de matériel</title>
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
                <a class="nav-link active" aria-current="page" href="liste.html">Équipements</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="formulaire.html">Nouveau prêt</a>
              </li>
            </ul>
          </div>
        </div>
      </nav>
    </header>

    <main class="container py-4">
      <a href="liste.html" class="btn btn-sm btn-outline-secondary mb-3">← Retour à la liste</a>

      <article class="card mb-4">
        <div class="card-body">
          <h2 class="card-title h4">
            VP-001 · Vidéoprojecteur
            <span class="badge text-bg-success">Disponible</span>
          </h2>
          <p class="card-text text-secondary">Salle B12 · acheté en 2023</p>
          <a href="formulaire.html" class="btn btn-primary">Emprunter</a>
        </div>
      </article>

      <section>
        <h3 class="h5 mb-3">Historique des prêts</h3>
        <ul class="list-group">
          <li class="list-group-item">Rakoto · 12/11 → 14/11</li>
          <li class="list-group-item">Rasoa · 03/11 → 05/11</li>
        </ul>
      </section>
    </main>

    <footer class="border-top mt-5 py-3 text-center text-secondary small">
      <div class="container">
        <p class="mb-0">© 2026 ITUniversity</p>
      </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>
