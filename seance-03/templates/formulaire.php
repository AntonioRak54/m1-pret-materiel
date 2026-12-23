    <main class="container py-4">
      <h2 class="mb-4">Nouveau prêt</h2>

      <?php if (!empty($erreurs)): ?>
        <div class="alert alert-danger">
          <ul class="mb-0">
            <?php foreach ($erreurs as $messageErreur): ?>
              <li><?= e($messageErreur) ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>

      <form action="<?= e(url('/prets/nouveau')) ?>" method="post">
        <div class="row g-3">
          <div class="col-12">
            <label for="emprunteur" class="form-label">Nom de l'emprunteur</label>
            <input type="text" class="form-control" id="emprunteur" name="nom" value="<?= e($valeurs['nom']) ?>" required>
          </div>
          <div class="col-12">
            <label for="email" class="form-label">E-mail</label>
            <input type="email" class="form-control" id="email" name="email" value="<?= e($valeurs['email']) ?>" required>
          </div>
          <div class="col-12">
            <label for="equipement" class="form-label">Équipement</label>
            <select class="form-select" id="equipement" name="equipement" required>
              <option value="">Choisir un équipement</option>
              <?php foreach ($equipements as $eq): ?>
                <option value="<?= (int) $eq['id'] ?>"<?= (int) $valeurs['equipement'] === (int) $eq['id'] ? ' selected' : '' ?>>
                  <?= e($eq['reference'] . ' · ' . $eq['designation']) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-md-6">
            <label for="date_sortie" class="form-label">Date de sortie</label>
            <input type="date" class="form-control" id="date_sortie" name="date_sortie" value="<?= e($valeurs['date_sortie']) ?>" required>
          </div>
          <div class="col-md-6">
            <label for="date_retour" class="form-label">Retour prévu</label>
            <input type="date" class="form-control" id="date_retour" name="date_retour" value="<?= e($valeurs['date_retour']) ?>" required>
          </div>
          <div class="col-12">
            <label for="remarques" class="form-label">Remarques</label>
            <textarea class="form-control" id="remarques" name="remarques" rows="3"><?= e($valeurs['remarques']) ?></textarea>
          </div>
          <div class="col-12">
            <button type="submit" class="btn btn-primary w-100">Enregistrer le prêt</button>
          </div>
        </div>
      </form>
    </main>
