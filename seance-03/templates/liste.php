    <main class="container py-4">
      <h2 class="mb-4">Équipements</h2>

      <form action="<?= e(url('/equipements')) ?>" method="get" class="row g-2 align-items-end mb-4">
        <div class="col-md-6">
          <label for="q" class="form-label">Rechercher une désignation</label>
          <input type="search" class="form-control" id="q" name="q" value="<?= e($q) ?>">
        </div>
        <div class="col-md-4">
          <label for="etat" class="form-label">État</label>
          <select class="form-select" id="etat" name="etat">
            <option value="">Tous les états</option>
            <?php foreach ($etatsAutorises as $etat): ?>
              <option value="<?= e($etat) ?>"<?= $etatFiltre === $etat ? ' selected' : '' ?>><?= e($etat) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-2">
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
                    <span class="badge <?= e(classe_etat($eq['etat'])) ?>"><?= e($eq['etat']) ?></span>
                  </td>
                  <td>
                    <a class="btn btn-sm btn-outline-primary" href="<?= e(url('/equipements/' . (int) $eq['id'])) ?>">Voir</a>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </main>
