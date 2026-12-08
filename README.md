# Gdzie Macza (maczmapa)

Mapa miejsc w Krakowie z matchą i kawą oraz ich aktualnymi cenami, dodawanymi i weryfikowanymi przez użytkowników.

## Funkcje

| Obszar | Co robi |
|---|---|
| Mapa | Pokazuje kawiarnie z matchą i kawą w okolicy |
| Lista miejsc | Lista miejsc z cenami, sortowanie po cenie |
| Szczegóły miejsca | Adres i ceny w wybranej kawiarni |
| Dodawanie cen | Użytkownicy zgłaszają aktualne ceny |
| Weryfikacja cen | Inni użytkownicy akceptują lub odrzucają zgłoszenia |

## Tech stack

| Warstwa | Technologie |
|---|---|
| Frontend | HTML, CSS, JavaScript |
| Backend | PHP 8.3 (własny szkielet MVC, Composer autoload) |
| Baza danych | PostgreSQL 17 |
| Serwer HTTP | Nginx |
| Konteneryzacja | Docker Compose |
| Usługi pomocnicze | pgAdmin, Mailpit, Ollama |

## Szybki start

```bash
git clone https://github.com/carpyook/maczmapa.git
cd maczmapa
cp .env.example .env   # uzupełnij hasła
docker compose up --build -d
docker compose exec php composer dump-autoload
```

## Konta demonstracyjne

| Rola | E-mail | Hasło | Co może |
|---|---|---|---|
| Użytkownik | `user@maczmapa.test` | `Matcha123!` | zgłaszać ceny (`/prices/new`) |
| Administrator | `admin@maczmapa.test` | `Matcha123!` | to samo + przegląd zgłoszeń (`/admin/prices`) |

Własne konto można założyć pod `/register`.

## Adresy usług

| Usługa | Adres |
|---|---|
| Aplikacja | http://localhost:8080 |
| pgAdmin | http://localhost:5050 |
| Mailpit | http://localhost:8025 |
| PostgreSQL | localhost:5433 |

## Routing

| Metoda | Adres | Kontroler | Dostęp |
|---|---|---|---|
| GET | `/` | `DefaultController::index` | wszyscy |
| GET | `/places` | `PlaceController::index` | wszyscy |
| GET | `/places/{id}` | `PlaceController::show` | wszyscy (404 dla nieznanego id) |
| GET, POST | `/login` | `SecurityController::login` | wszyscy |
| GET, POST | `/register` | `SecurityController::register` | wszyscy |
| POST | `/logout` | `SecurityController::logout` | zalogowani, token CSRF |
| GET, POST | `/prices/new` | `PriceController::create` | zalogowani (inaczej przekierowanie do `/login`) |
| GET | `/admin/prices` | `PriceController::pending` | rola `admin` (inaczej 403) |

## Struktura projektu

- `public/` – jedyny katalog dostępny z przeglądarki; `index.php` to front controller
- `public/views/` – widoki HTML
- `src/Routing.php` – router z białą listą tras
- `src/controllers/` – kontrolery (dziedziczą po `AppController`: render, przekierowania, sesja, CSRF, role)
- `src/models/` – modele danych (`Place`, `Price`, `Product`, `User`), bez SQL
- `src/repositories/` – cały SQL (PDO, prepared statements) i mapowanie wierszy na modele
- `src/Database.php` – połączenie PDO z danymi z `.env`
- `docker/` – Dockerfile i konfiguracje usług

## Zasady developmentu

- Branch dla każdej funkcji, zmiany do `main` przez Pull Request (merge commit, bez squash).
- Małe, logiczne commity.
- Sekrety wyłącznie w `.env`.

## Autorzy

- Mateusz Karpiuk

## Diagram ERD bazy danych

```mermaid
erDiagram
    PLACES ||--o{ PRICE_REPORTS : "ma ceny"
    PRODUCTS ||--o{ PRICE_REPORTS : "jest wyceniany"
    USERS |o--o{ PRICE_REPORTS : "zgłasza"
    USERS {
        bigint id PK
        varchar name
        varchar email UK "unikalny bez względu na wielkość liter"
        varchar password_hash "password_hash()"
        varchar role "user | admin"
        timestamptz created_at
    }
    PLACES {
        bigint id PK
        varchar name
        varchar district
        varchar address
        timestamptz created_at
        timestamptz updated_at
    }
    PRODUCTS {
        bigint id PK
        varchar name UK
        varchar category "matcha | coffee"
    }
    PRICE_REPORTS {
        bigint id PK
        bigint place_id FK "ON DELETE CASCADE"
        bigint product_id FK "ON DELETE RESTRICT"
        bigint user_id FK "ON DELETE SET NULL"
        numeric price "CHECK > 0"
        varchar status "pending | accepted | rejected"
        timestamptz created_at
    }
```

Schemat i dane demonstracyjne (`docker/db/*.sql`) ładują się automatycznie przy pierwszym uruchomieniu pustej bazy.
Reset bazy: `docker compose down -v && docker compose up -d`.

Dodanie tabeli użytkowników do już istniejącej bazy (bez kasowania danych):

```bash
docker compose exec -T db sh -c 'psql -U "$POSTGRES_USER" -d "$POSTGRES_DB"' < docker/db/03-users.sql
```
