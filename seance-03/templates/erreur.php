    <main class="container py-4">
      <div class="alert alert-danger">
        <h2 class="h4">Erreur <?= (int) $code ?></h2>
        <p class="mb-0"><?= e($message) ?></p>
      </div>
      <a class="btn btn-outline-primary" href="<?= e(url('/equipements')) ?>">Retour aux équipements</a>
    </main>
