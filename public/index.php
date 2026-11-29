<?php

declare(strict_types=1);

use App\Controller\DefaultController;
use App\Controller\PlaceController;
use App\Routing;

require_once dirname(__DIR__) . '/vendor/autoload.php';

$routing = new Routing();

$routing->get('/places', PlaceController::class, 'index');
$routing->get('/places/{id}', PlaceController::class, 'show');
$routing->get('/', DefaultController::class, 'index');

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
