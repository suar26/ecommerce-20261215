DROP TABLE IF EXISTS produit;
DROP TABLE IF EXISTS categorie;

CREATE TABLE categorie (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL
);

CREATE TABLE produit (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL,
    prix REAL NOT NULL,
    description TEXT,
    note INTEGER CHECK (note BETWEEN 1 AND 5),
    photo TEXT,
    categorie_id INTEGER NOT NULL,
    FOREIGN KEY (categorie_id) REFERENCES categorie(id)
);

INSERT INTO categorie (nom) VALUES ('Men''s'), ('Women''s'), ('Kid''s');

INSERT INTO produit (nom, prix, description, note, photo, categorie_id) VALUES
('Classic Spring', 120.00, 'Chemise classique pour le printemps.', 5, 'men-01.jpg', 1),
('Air Force 1 X', 90.00, 'Baskets confortables pour tous les jours.', 4, 'men-02.jpg', 1),
('Love Nana 20', 150.00, 'Veste légère et élégante.', 3, 'men-03.jpg', 1),
('New Green Jacket', 75.00, 'Veste verte pour femme.', 5, 'women-01.jpg', 2),
('Robe d''été', 60.00, 'Robe légère à fleurs.', 4, 'women-02.jpg', 2),
('Sac à main', 45.00, 'Sac pratique et solide.', 3, 'women-03.jpg', 2),
('T-shirt enfant', 25.00, 'T-shirt en coton doux.', 4, 'kid-01.jpg', 3),
('Short enfant', 30.00, 'Short confortable pour jouer.', 5, 'kid-02.jpg', 3),
('Casquette enfant', 15.00, 'Casquette réglable.', 3, 'kid-03.jpg', 3);
