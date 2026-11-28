-- Dane demonstracyjne (zmyślone lokale).

INSERT INTO places (name, district, address) VALUES
    ('Zielona Filiżanka', 'Kazimierz', 'ul. Józefa 12'),
    ('Liść i Ziarno', 'Stare Miasto', 'ul. Floriańska 30'),
    ('Kawa na Rogu', 'Podgórze', 'ul. Limanowskiego 5'),
    ('Matcharnia', 'Krowodrza', 'ul. Królewska 41');

INSERT INTO products (name, category) VALUES
    ('Matcha latte', 'matcha'),
    ('Espresso', 'coffee'),
    ('Flat white', 'coffee');

INSERT INTO price_reports (place_id, product_id, price, status, created_at) VALUES
    (1, 1, 21.00, 'accepted', NOW() - INTERVAL '20 days'),
    (1, 1, 22.00, 'accepted', NOW() - INTERVAL '2 days'),
    (1, 2, 9.00, 'accepted', NOW() - INTERVAL '5 days'),
    (2, 1, 25.00, 'accepted', NOW() - INTERVAL '3 days'),
    (2, 3, 15.00, 'accepted', NOW() - INTERVAL '3 days'),
    (3, 1, 19.00, 'accepted', NOW() - INTERVAL '1 day'),
    (3, 2, 8.00, 'accepted', NOW() - INTERVAL '1 day'),
    (3, 1, 17.00, 'pending', NOW() - INTERVAL '2 hours'),
    (4, 1, 18.50, 'accepted', NOW() - INTERVAL '4 days'),
    (4, 1, 9.99, 'rejected', NOW() - INTERVAL '6 days');
