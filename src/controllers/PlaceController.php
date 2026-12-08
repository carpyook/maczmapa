<?php

declare(strict_types=1);

namespace App\Controller;

use App\Database;
use App\Repository\PlaceRepository;
use App\Repository\PriceRepository;

final class PlaceController extends AppController
{
    private const RANKING_PRODUCT = 'Matcha latte';

    private PlaceRepository $places;
    private PriceRepository $prices;

    public function __construct()
    {
        $connection = (new Database())->connect();
        $this->places = new PlaceRepository($connection);
        $this->prices = new PriceRepository($connection);
    }

    public function index(): void
    {
        $this->render('places', [
            'pageTitle' => 'Ranking cen matchy',
            'productName' => self::RANKING_PRODUCT,
            'ranking' => $this->prices->findRanking(self::RANKING_PRODUCT),
        ]);
    }

    public function show(int $id): void
    {
        $place = $this->places->find($id);

        if ($place === null) {
            http_response_code(404);
            $this->render('not-found', ['pageTitle' => 'Nie znaleziono lokalu']);
            return;
        }

        $this->render('place', [
            'pageTitle' => $place->getName(),
            'place' => $place,
            'prices' => $this->prices->findCurrentForPlace($id),
            'reported' => isset($_GET['reported']),
        ]);
    }
}
