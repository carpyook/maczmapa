<?php require __DIR__ . '/partials/header.php'; ?>
<section class="card form-card" aria-labelledby="register-heading">
    <h1 id="register-heading">Rejestracja</h1>
    <?php require __DIR__ . '/partials/form-errors.php'; ?>
    <form class="form" method="post" action="/register">
        <?php require __DIR__ . '/partials/csrf.php'; ?>
        <div class="field">
            <label for="name">Imię</label>
            <input id="name" name="name" type="text" autocomplete="name" required maxlength="120" value="<?= htmlspecialchars($form['name'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
        </div>
        <div class="field">
            <label for="email">E-mail</label>
            <input id="email" name="email" type="email" autocomplete="email" required value="<?= htmlspecialchars($form['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
        </div>
        <div class="field">
            <label for="password">Hasło</label>
            <input id="password" name="password" type="password" autocomplete="new-password" required minlength="8" aria-describedby="password-hint">
            <small id="password-hint" class="muted">Co najmniej 8 znaków.</small>
        </div>
        <div class="field">
            <label for="passwordConfirmation">Powtórz hasło</label>
            <input id="passwordConfirmation" name="passwordConfirmation" type="password" autocomplete="new-password" required minlength="8">
        </div>
        <button class="button" type="submit">Załóż konto</button>
    </form>
    <p class="muted">Masz już konto? <a href="/login">Zaloguj się</a></p>
</section>
<?php require __DIR__ . '/partials/footer.php'; ?>
