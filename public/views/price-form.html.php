<?php require __DIR__ . '/partials/header.php'; ?>
<section class="card form-card" aria-labelledby="price-heading">
    <h1 id="price-heading">Dodaj cenę</h1>
    <p class="muted">Twoje zgłoszenie pojawi się w cenniku po weryfikacji.</p>
    <?php require __DIR__ . '/partials/form-errors.php'; ?>
    <form class="form" method="post" action="/prices/new">
        <?php require __DIR__ . '/partials/csrf.php'; ?>
        <div class="field">
            <label for="placeId">Lokal</label>
            <select id="placeId" name="placeId" required>
                <option value="">Wybierz lokal</option>
                <?php foreach ($places as $place): ?>
                    <option value="<?= $place->getId() ?>" <?= $place->getId() === $form['placeId'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($place->getName() . ' (' . $place->getDistrict() . ')') ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="field">
            <label for="productId">Produkt</label>
            <select id="productId" name="productId" required>
                <option value="">Wybierz produkt</option>
                <?php foreach ($products as $product): ?>
                    <option value="<?= $product->getId() ?>" <?= $product->getId() === $form['productId'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($product->getName()) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="field">
            <label for="price">Cena (zł)</label>
            <input id="price" name="price" type="number" inputmode="decimal" step="0.01" min="0.01" max="999.99" required value="<?= htmlspecialchars($form['price'], ENT_QUOTES, 'UTF-8') ?>">
        </div>
        <button class="button" type="submit">Zgłoś cenę</button>
    </form>
</section>
<?php require __DIR__ . '/partials/footer.php'; ?>
