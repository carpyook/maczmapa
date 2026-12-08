<?php require __DIR__ . '/partials/header.php'; ?>
<section class="card form-card" aria-labelledby="login-heading">
    <h1 id="login-heading">Logowanie</h1>
    <?php if ($registered ?? false): ?>
        <p class="alert alert-success" role="status">Konto utworzone. Możesz się zalogować.</p>
    <?php endif; ?>
    <?php require __DIR__ . '/partials/form-errors.php'; ?>
    <form class="form" method="post" action="/login">
        <?php require __DIR__ . '/partials/csrf.php'; ?>
        <div class="field">
            <label for="email">E-mail</label>
            <input id="email" name="email" type="email" autocomplete="email" required value="<?= htmlspecialchars($email ?? '', ENT_QUOTES, 'UTF-8') ?>">
        </div>
        <div class="field">
            <label for="password">Hasło</label>
            <input id="password" name="password" type="password" autocomplete="current-password" required>
        </div>
        <button class="button" type="submit">Zaloguj się</button>
    </form>
    <p class="muted">Nie masz konta? <a href="/register">Zarejestruj się</a></p>
</section>
<?php require __DIR__ . '/partials/footer.php'; ?>
