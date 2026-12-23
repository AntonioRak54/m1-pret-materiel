<?php
require __DIR__ . '/inc/db.php';

$titrePage = 'Nouveau prêt';
$pageActive = 'formulaire';
require __DIR__ . '/inc/header.php';
?>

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

<?php require __DIR__ . '/inc/footer.php'; ?>
