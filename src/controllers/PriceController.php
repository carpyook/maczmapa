<?php

declare(strict_types=1);

namespace App\Controller;

use App\Database;
use App\Model\User;
use App\Repository\PlaceRepository;
use App\Repository\PriceRepository;
use App\Repository\ProductRepository;

final class PriceController extends AppController
{
    private const MAX_PRICE = 999.99;

    private PlaceRepository $places;
    private ProductRepository $products;
    private PriceRepository $prices;

    public function __construct()
    {
        $connection = (new Database())->connect();
        $this->places = new PlaceRepository($connection);
        $this->products = new ProductRepository($connection);
        $this->prices = new PriceRepository($connection);
    }

    public function create(): void
    {
        $userId = $this->requireLogin();

        if (!$this->isPost()) {
            $this->renderForm(['placeId' => (int) ($_GET['place'] ?? 0), 'productId' => 0, 'price' => '']);
            return;
        }

        $form = [
            'placeId' => (int) $this->postString('placeId'),
            'productId' => (int) $this->postString('productId'),
            'price' => str_replace(',', '.', $this->postString('price')),
        ];

        $errors = $this->validate($form);

        if ($errors !== []) {
            if (http_response_code() !== 403) {
                http_response_code(422);
            }
            $this->renderForm($form, $errors);
            return;
        }

        $this->prices->report($form['placeId'], $form['productId'], (float) $form['price'], $userId);
        $this->redirect('/places/' . $form['placeId'] . '?reported=1');
    }

    public function pending(): void
    {
        $this->requireRole(User::ROLE_ADMIN);

        $this->render('admin-prices', [
            'pageTitle' => 'Zgłoszenia do weryfikacji',
            'reports' => $this->prices->findPending(),
        ]);
    }

    /**
     * @param array{placeId: int, productId: int, price: string} $form
     * @return list<string>
     */
    private function validate(array $form): array
    {
        $errors = [];

        if (!$this->isCsrfTokenValid()) {
            http_response_code(403);
            $errors[] = 'Formularz wygasł. Odśwież stronę i spróbuj ponownie.';
        }
        if ($this->places->find($form['placeId']) === null) {
            $errors[] = 'Wybierz lokal z listy.';
        }
        if (!$this->products->exists($form['productId'])) {
            $errors[] = 'Wybierz produkt z listy.';
        }

        $price = is_numeric($form['price']) ? (float) $form['price'] : 0.0;
        if ($price <= 0 || $price > self::MAX_PRICE) {
            $errors[] = 'Podaj cenę od 0,01 do 999,99 zł.';
        }

        return $errors;
    }

    /**
     * @param array{placeId: int, productId: int, price: string} $form
     * @param list<string> $errors
     */
    private function renderForm(array $form, array $errors = []): void
    {
        $this->render('price-form', [
            'pageTitle' => 'Dodaj cenę',
            'places' => $this->places->findAll(),
            'products' => $this->products->findAll(),
            'form' => $form,
            'errors' => $errors,
        ]);
    }
}
