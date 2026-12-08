<?php

declare(strict_types=1);

namespace App\Controller;

use App\Database;
use App\Model\User;
use App\Repository\UserRepository;
use DomainException;

final class SecurityController extends AppController
{
    private const MIN_PASSWORD_LENGTH = 8;
    private const EXPIRED_FORM = 'Formularz wygasł. Odśwież stronę i spróbuj ponownie.';

    private UserRepository $users;

    public function __construct()
    {
        $this->users = new UserRepository((new Database())->connect());
    }

    public function login(): void
    {
        if (!$this->isPost()) {
            $this->render('login', [
                'pageTitle' => 'Logowanie',
                'registered' => isset($_GET['registered']),
            ]);
            return;
        }

        $email = mb_strtolower($this->postString('email'));
        $password = (string) ($_POST['password'] ?? '');

        if (!$this->isCsrfTokenValid()) {
            http_response_code(403);
            $this->render('login', ['pageTitle' => 'Logowanie', 'errors' => [self::EXPIRED_FORM], 'email' => $email]);
            return;
        }

        $user = $this->users->findByEmail($email);

        // Jeden ogólny komunikat: nie zdradzamy, czy konto z tym adresem istnieje.
        if ($user === null || !$user->verifyPassword($password)) {
            http_response_code(401);
            $this->render('login', [
                'pageTitle' => 'Logowanie',
                'errors' => ['Nieprawidłowy e-mail lub hasło.'],
                'email' => $email,
            ]);
            return;
        }

        session_regenerate_id(true);
        $_SESSION['user_id'] = $user->getId();
        $_SESSION['user_name'] = $user->getName();
        $_SESSION['user_role'] = $user->getRole();
        $_SESSION['logged_in_at'] = time();

        $this->redirect('/');
    }

    public function register(): void
    {
        if (!$this->isPost()) {
            $this->render('register', ['pageTitle' => 'Rejestracja']);
            return;
        }

        $name = $this->postString('name');
        $email = mb_strtolower($this->postString('email'));
        $password = (string) ($_POST['password'] ?? '');
        $confirmation = (string) ($_POST['passwordConfirmation'] ?? '');

        $errors = $this->validateRegistration($name, $email, $password, $confirmation);

        if ($errors === []) {
            try {
                $this->users->save(new User(null, $name, $email, password_hash($password, PASSWORD_DEFAULT)));
                $this->redirect('/login?registered=1');
            } catch (DomainException $exception) {
                $errors[] = $exception->getMessage();
            }
        }

        if (http_response_code() !== 403) {
            http_response_code(422);
        }

        $this->render('register', [
            'pageTitle' => 'Rejestracja',
            'errors' => $errors,
            'form' => ['name' => $name, 'email' => $email],
        ]);
    }

    public function logout(): void
    {
        if (!$this->isCsrfTokenValid()) {
            $this->forbidden();
        }

        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', [
                'expires' => time() - 42000,
                'path' => $params['path'],
                'domain' => $params['domain'],
                'secure' => $params['secure'],
                'httponly' => $params['httponly'],
                'samesite' => $params['samesite'] ?? 'Lax',
            ]);
        }

        session_destroy();
        $this->redirect('/login');
    }

    /** @return list<string> */
    private function validateRegistration(string $name, string $email, string $password, string $confirmation): array
    {
        $errors = [];

        if (!$this->isCsrfTokenValid()) {
            http_response_code(403);
            $errors[] = self::EXPIRED_FORM;
        }
        if ($name === '' || mb_strlen($name) > 120) {
            $errors[] = 'Podaj imię (maksymalnie 120 znaków).';
        }
        if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            $errors[] = 'Podaj poprawny adres e-mail.';
        }
        if (mb_strlen($password) < self::MIN_PASSWORD_LENGTH) {
            $errors[] = 'Hasło musi mieć co najmniej ' . self::MIN_PASSWORD_LENGTH . ' znaków.';
        }
        if ($password !== $confirmation) {
            $errors[] = 'Hasła nie są takie same.';
        }

        return $errors;
    }
}
