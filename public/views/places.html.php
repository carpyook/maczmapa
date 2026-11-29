<?php require __DIR__ . '/partials/header.php'; ?>
<h1>Ranking cen matchy</h1>
<p class="muted">Najtańsze miejsca w Krakowie według potwierdzonych cen: <?= htmlspecialchars($productName) ?>.</p>
<?php if ($ranking === []): ?>
    <p>Brak potwierdzonych cen.</p>
<?php else: ?>
    <ol class="place-grid">
        <?php foreach ($ranking as $price): ?>
            <li>
                <article class="card place-card">
                    <h2><a href="/places/<?= $price->getPlaceId() ?>"><?= htmlspecialchars($price->getPlaceName()) ?></a></h2>
                    <p class="muted"><?= htmlspecialchars($price->getDistrict()) ?></p>
                    <p class="price"><?= $price->getFormattedAmount() ?></p>
                    <p class="badge"><?= htmlspecialchars($price->getProductName()) ?></p>
                </article>
            </li>
        <?php endforeach; ?>
    </ol>
<?php endif; ?>
<?php require __DIR__ . '/partials/footer.php'; ?>
