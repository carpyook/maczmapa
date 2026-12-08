<?php

declare(strict_types=1);

namespace App\Controller;

abstract class AppController
{
    protected function render(string $template, array $variables = []): void
    {
        $templatePath = dirname(__DIR__, 2) . '/public/views/' . $template . '.html.php';

        if (!is_file($templatePath)) {
            throw new \RuntimeException('View not found: ' . $template);
        }

        // Dane wspólnego nagłówka: token CSRF (przycisk wylogowania) i zalogowany użytkownik.
        $variables += [
            'csrfToken' => $this->csrfToken(),
            'currentUserName' => $_SESSION['user_name'] ?? null,
            'currentUserRole' => $_SESSION['user_role'] ?? null,
        ];

        extract($variables, EXTR_SKIP);
        require $templatePath;
    }

    protected function isPost(): bool
    {
        return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
    }

    protected function postString(string $key): string
    {
        return trim((string) ($_POST[$key] ?? ''));
    }

    protected function redirect(string $path): never
    {
        header('Location: ' . $path, true, 303);
        exit;
    }

    /** Zwraca id zalogowanego użytkownika albo przekierowuje do logowania. */
    protected function requireLogin(): int
    {
        if (empty($_SESSION['user_id'])) {
            $this->redirect('/login');
        }

        return (int) $_SESSION['user_id'];
    }

    protected function requireRole(string $role): void
    {
        $this->requireLogin();

        if (($_SESSION['user_role'] ?? null) !== $role) {
            $this->forbidden();
        }
    }

    protected function forbidden(): never
    {
        http_response_code(403);
        $this->render('error', [
            'pageTitle' => 'Brak dostępu',
            'heading' => 'Brak dostępu',
            'message' => 'Nie masz uprawnień do tej strony.',
        ]);
        exit;
    }

    protected function csrfToken(): string
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['csrf_token'];
    }

    protected function isCsrfTokenValid(): bool
    {
        $token = (string) ($_POST['csrfToken'] ?? '');

        return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
    }
}
