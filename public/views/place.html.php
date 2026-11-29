<?php require __DIR__ . '/partials/header.php'; ?>
<nav aria-label="Okruszki" class="breadcrumbs">
    <a href="/places">Ranking</a> / <span><?= htmlspecialchars($place->getName()) ?></span>
</nav>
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
    </section>
</article>
<?php require __DIR__ . '/partials/footer.php'; ?>
