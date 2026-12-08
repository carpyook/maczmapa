<?php require __DIR__ . '/partials/header.php'; ?>
<nav aria-label="Okruszki" class="breadcrumbs">
    <a href="/places">Ranking</a> / <span><?= htmlspecialchars($place->getName()) ?></span>
</nav>
<?php if ($reported): ?>
    <p class="alert alert-success" role="status">Dziękujemy! Twoja cena czeka na weryfikację.</p>
<?php endif; ?>
<article class="card place-detail">
    <h1><?= htmlspecialchars($place->getName()) ?></h1>
    <p class="muted"><?= htmlspecialchars($place->getAddress()) ?>, <?= htmlspecialchars($place->getDistrict()) ?>, Kraków</p>
    <section aria-labelledby="prices-heading">
        <h2 id="prices-heading">Cennik od społeczności</h2>
        <?php if ($prices === []): ?>
            <p class="muted">Brak potwierdzonych cen w tym lokalu.</p>
        <?php else: ?>
            <dl class="price-list">
                <?php foreach ($prices as $price): ?>
                    <div class="price-row">
                        <dt><?= htmlspecialchars($price->getProductName()) ?></dt>
                        <dd class="price"><?= $price->getFormattedAmount() ?></dd>
                    </div>
                <?php endforeach; ?>
            </dl>
        <?php endif; ?>
        <p><a class="button" href="/prices/new?place=<?= $place->getId() ?>">Zgłoś aktualną cenę</a></p>
    </section>
</article>
<?php require __DIR__ . '/partials/footer.php'; ?>
