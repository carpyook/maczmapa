<?php require __DIR__ . '/partials/header.php'; ?>
<h1>Zgłoszenia do weryfikacji</h1>
<p class="muted">Widok dostępny tylko dla roli administratora.</p>
<?php if ($reports === []): ?>
    <p>Brak zgłoszeń czekających na weryfikację.</p>
<?php else: ?>
    <ul class="place-grid">
        <?php foreach ($reports as $report): ?>
            <li>
                <article class="card place-card">
                    <h2><a href="/places/<?= $report->getPlaceId() ?>"><?= htmlspecialchars($report->getPlaceName()) ?></a></h2>
                    <p class="muted"><?= htmlspecialchars($report->getProductName()) ?> · <?= $report->getReportedAt()->format('d.m.Y H:i') ?></p>
                    <p class="price"><?= $report->getFormattedAmount() ?></p>
                    <p class="badge">Oczekuje</p>
                </article>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>
<?php require __DIR__ . '/partials/footer.php'; ?>
