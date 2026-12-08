<?php require __DIR__ . '/partials/header.php'; ?>
<section class="card empty-state">
    <h1><?= htmlspecialchars($heading ?? 'Coś poszło nie tak') ?></h1>
    <p class="muted"><?= htmlspecialchars($message ?? 'Spróbuj ponownie za chwilę.') ?></p>
    <a class="button" href="/">Wróć na stronę główną</a>
</section>
<?php require __DIR__ . '/partials/footer.php'; ?>
