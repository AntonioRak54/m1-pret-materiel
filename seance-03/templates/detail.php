    <main class="container py-4">
      <a href="<?= e(url('/equipements')) ?>" class="btn btn-sm btn-outline-secondary mb-3">← Retour à la liste</a>

      <article class="card mb-4">
        <div class="card-body">
          <h2 class="card-title h4">
            <?= e($equipement['reference']) ?> · <?= e($equipement['designation']) ?>
            <span class="badge <?= e(classe_etat($equipement['etat'])) ?>"><?= e($equipement['etat']) ?></span>
          </h2>
          <?php if ($equipement['etat'] === 'Disponible'): ?>
            <a href="<?= e(url('/prets/nouveau?equipement=' . (int) $equipement['id'])) ?>" class="btn btn-primary">Emprunter</a>
          <?php endif; ?>
        </div>
      </article>

      <section>
        <h3 class="h5 mb-3">Historique des prêts</h3>
        <?php if (empty($prets)): ?>
          <p class="text-secondary">Aucun prêt enregistré pour cet équipement.</p>
        <?php else: ?>
          <ul class="list-group">
            <?php foreach ($prets as $pret): ?>
              <li class="list-group-item d-flex justify-content-between align-items-center gap-2">
                <div>
                  <?= e($pret['emprunteur']) ?> · <?= e($pret['date_sortie']) ?> → <?= e($pret['date_retour_prevue']) ?>
                  <?php if (!empty($pret['date_retour_effective'])): ?>
                    · retourné le <?= e($pret['date_retour_effective']) ?>
                  <?php else: ?>
                    · prêt en cours
                  <?php endif; ?>
                  <?php if (!empty($pret['remarques'])): ?>
                    <span class="text-secondary">— <?= e($pret['remarques']) ?></span>
                  <?php endif; ?>
                </div>
                <?php if (empty($pret['date_retour_effective'])): ?>
                  <form action="<?= e(url('/prets/' . (int) $pret['id'] . '/retour')) ?>" method="post" class="m-0">
                    <button type="submit" class="btn btn-sm btn-success">Enregistrer le retour</button>
                  </form>
                <?php endif; ?>
              </li>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>
      </section>
    </main>
