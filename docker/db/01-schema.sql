-- Schemat bazy Gdzie Macza. Uruchamiany automatycznie przy pierwszym starcie pustej bazy.

CREATE TABLE places (
    id BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    district VARCHAR(60) NOT NULL,
    address VARCHAR(160) NOT NULL,
    created_at TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE products (
    id BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    name VARCHAR(80) NOT NULL UNIQUE,
    category VARCHAR(20) NOT NULL,
    CONSTRAINT products_category_check CHECK (category IN ('matcha', 'coffee'))
);

-- Zgłoszenie ceny: usunięcie lokalu usuwa jego ceny (CASCADE),
-- produktu, który ma ceny, nie da się usunąć (RESTRICT).
CREATE TABLE price_reports (
    id BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    place_id BIGINT NOT NULL REFERENCES places (id) ON DELETE CASCADE,
    product_id BIGINT NOT NULL REFERENCES products (id) ON DELETE RESTRICT,
    price NUMERIC(6, 2) NOT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'pending',
    created_at TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT price_reports_price_check CHECK (price > 0),
    CONSTRAINT price_reports_status_check CHECK (status IN ('pending', 'accepted', 'rejected'))
);

CREATE INDEX price_reports_place_idx ON price_reports (place_id);
CREATE INDEX price_reports_status_idx ON price_reports (status);
