<?php

declare(strict_types=1);

use App\Controller\DefaultController;
use App\Controller\PlaceController;
use App\Controller\PriceController;
use App\Controller\SecurityController;
use App\Routing;

require_once dirname(__DIR__) . '/vendor/autoload.php';

// Sesja startuje w jednym miejscu, zanim powstanie jakikolwiek HTML.
$isHttps = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';

session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'secure' => $isHttps,
    'httponly' => true,
    'samesite' => 'Lax',
]);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$routing = new Routing();

$routing->get('/', DefaultController::class, 'index');
$routing->get('/places', PlaceController::class, 'index');
$routing->get('/places/{id}', PlaceController::class, 'show');
$routing->get('/prices/new', PriceController::class, 'create');
$routing->post('/prices/new', PriceController::class, 'create');
$routing->get('/admin/prices', PriceController::class, 'pending');
$routing->get('/login', SecurityController::class, 'login');
$routing->post('/login', SecurityController::class, 'login');
$routing->get('/register', SecurityController::class, 'register');
$routing->post('/register', SecurityController::class, 'register');
$routing->post('/logout', SecurityController::class, 'logout');

try {
    $routeFound = $routing->dispatch(
        $_SERVER['REQUEST_METHOD'],
        $_SERVER['REQUEST_URI'],
    );

    if (!$routeFound) {
        http_response_code(404);
        (new DefaultController())->notFound();
    }
} catch (Throwable $exception) {
    // Szczegóły trafiają do logu kontenera, użytkownik widzi ogólny komunikat.
    error_log((string) $exception);
    http_response_code(500);
    (new DefaultController())->serverError();
}
