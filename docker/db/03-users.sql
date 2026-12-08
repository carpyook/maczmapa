-- Konta użytkowników i autor zgłoszenia ceny.
-- Na istniejącej bazie uruchom ręcznie (patrz README), na pustej wykona się automatycznie.

CREATE TABLE users (
    id BIGINT GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(255) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'user',
    created_at TIMESTAMPTZ NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT users_role_check CHECK (role IN ('user', 'admin'))
);

CREATE UNIQUE INDEX users_email_unique ON users (LOWER(email));

-- Usunięcie konta nie usuwa zgłoszonych cen, tylko odpina autora (SET NULL).
ALTER TABLE price_reports
    ADD COLUMN user_id BIGINT NULL REFERENCES users (id) ON DELETE SET NULL;

CREATE INDEX price_reports_user_idx ON price_reports (user_id);

-- Konta demonstracyjne, hasło obu: Matcha123!
INSERT INTO users (name, email, password_hash, role) VALUES
    ('Ola Użytkowniczka', 'user@maczmapa.test', '$2y$10$Nn3IdDC6RI9D04JgPDyMduV5UZL2bZYCFba/agJSs6qfVX1FRBsrq', 'user'),
    ('Adam Admin', 'admin@maczmapa.test', '$2y$10$Nn3IdDC6RI9D04JgPDyMduV5UZL2bZYCFba/agJSs6qfVX1FRBsrq', 'admin');
