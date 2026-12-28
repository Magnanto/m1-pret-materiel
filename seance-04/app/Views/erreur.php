<main class="container py-5 text-center">
    <div class="card-body p-5">
        <h1 class="display-4 text-danger">
            <?= e($code) ?>
        </h1>
        <h2 class="h4 mb-3">
            <?= e($message)?>
        </h2>

        <a href="<?= e(url()) ?>" class="btn btn-primary">
            Retour à l'accueil
        </a>
    </div>
</main>