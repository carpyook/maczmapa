<?php

declare(strict_types=1);

namespace App\Controller;

final class DefaultController extends AppController
{
    public function index(): void
    {
        $this->render('home', [
            'pageTitle' => 'Gdzie Macza',
            'city' => 'Kraków',
        ]);
    }

    public function notFound(): void
    {
        $this->render('not-found', [
            'pageTitle' => 'Nie znaleziono strony',
        ]);
    }

    public function serverError(): void
    {
        $this->render('error', [
            'pageTitle' => 'Błąd serwera',
        ]);
    }
}
