-- Tables pour les voyages et catégories

-- Table des catégories de voyages
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) UNIQUE NOT NULL,
    description TEXT,
    icon VARCHAR(50),
    is_active TINYINT(1) DEFAULT 1,
    sort_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_slug (slug),
    INDEX idx_active (is_active)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table des voyages
CREATE TABLE IF NOT EXISTS trips (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    slug VARCHAR(255) UNIQUE NOT NULL,
    description TEXT,
    short_description VARCHAR(500),
    destination VARCHAR(255) NOT NULL,
    duration_days INT NOT NULL,
    price_from DECIMAL(10, 2) NOT NULL,
    rating DECIMAL(3, 1) DEFAULT 0,
    travelers_count INT DEFAULT 0,
    min_travelers INT DEFAULT 3,
    max_travelers INT DEFAULT 12,
    flight_included TINYINT(1) DEFAULT 0,
    guaranteed_departure TINYINT(1) DEFAULT 0,
    featured TINYINT(1) DEFAULT 0,
    is_active TINYINT(1) DEFAULT 1,
    image_url VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_slug (slug),
    INDEX idx_destination (destination),
    INDEX idx_active (is_active),
    INDEX idx_featured (featured),
    INDEX idx_rating (rating)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table de liaison voyages-catégories (many-to-many)
CREATE TABLE IF NOT EXISTS trip_categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    trip_id INT NOT NULL,
    category_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (trip_id) REFERENCES trips(id) ON DELETE CASCADE,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE,
    UNIQUE KEY unique_trip_category (trip_id, category_id),
    INDEX idx_trip_id (trip_id),
    INDEX idx_category_id (category_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table des dates de départ
CREATE TABLE IF NOT EXISTS trip_departures (
    id INT AUTO_INCREMENT PRIMARY KEY,
    trip_id INT NOT NULL,
    departure_date DATE NOT NULL,
    return_date DATE,
    price DECIMAL(10, 2),
    available_spots INT DEFAULT 12,
    is_guaranteed TINYINT(1) DEFAULT 0,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (trip_id) REFERENCES trips(id) ON DELETE CASCADE,
    INDEX idx_trip_id (trip_id),
    INDEX idx_departure_date (departure_date),
    INDEX idx_active (is_active)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table des options de voyage
CREATE TABLE IF NOT EXISTS trip_options (
    id INT AUTO_INCREMENT PRIMARY KEY,
    trip_id INT NOT NULL,
    option_type ENUM('included', 'optional', 'highlight') DEFAULT 'included',
    name VARCHAR(255) NOT NULL,
    description TEXT,
    icon VARCHAR(50),
    sort_order INT DEFAULT 0,
    FOREIGN KEY (trip_id) REFERENCES trips(id) ON DELETE CASCADE,
    INDEX idx_trip_id (trip_id),
    INDEX idx_type (option_type)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insertion des catégories
INSERT INTO categories (name, slug, description, icon, sort_order) VALUES
('Last Minute', 'last-minute', 'Dernières places disponibles pour partir rapidement', 'fa-clock', 1),
('Séjours Printemps', 'sejours-printemps', 'Profitez du renouveau avec nos séjours printaniers', 'fa-sun', 2),
('Nouveautés', 'nouveautes', 'Découvrez nos dernières destinations ajoutées', 'fa-star', 3),
('Winter', 'winter', 'Séjours d\'hiver et destinations enneigées', 'fa-snowflake', 4),
('Nouvel An', 'nouvel-an', 'Célébrez la nouvelle année entre copines', 'fa-glass-cheers', 5),
('Croisières d\'exception', 'croisieres', 'Croisières de luxe dans des destinations paradisiaques', 'fa-ship', 6),
('Départs garantis', 'departs-garantis', 'Voyages confirmés, partez l\'esprit tranquille', 'fa-check-circle', 7),
('Asie', 'asie', 'Découvrez l\'Asie en petits groupes', 'fa-globe-asia', 8),
('Escapades', 'escapades', 'Escapades courtes pour se ressourcer', 'fa-umbrella-beach', 9)
ON DUPLICATE KEY UPDATE name=VALUES(name);

-- Insertion de quelques voyages d'exemple
INSERT INTO trips (title, slug, description, short_description, destination, duration_days, price_from, rating, travelers_count, min_travelers, max_travelers, flight_included, guaranteed_departure, featured, image_url) VALUES
('Louxor j\'adore', 'louxor-jadore', 'Découvrez les trésors de l\'Égypte antique entre copines', 'Découvrez les trésors de l\'Égypte antique entre copines', 'Égypte', 7, 1890.00, 4.8, 1675, 3, 12, 0, 1, 1, 'img/blog-1.jpg'),
('Expérience Vietnam', 'experience-vietnam', 'Tour d\'horizon des incontournables du Nord au Centre', 'Tour d\'horizon des incontournables du Nord au Centre du pays entre filles !', 'Vietnam', 11, 2175.00, 4.6, 1012, 3, 12, 0, 1, 1, 'img/blog-2.jpg'),
('Bali pour les Baroudeuses', 'bali-baroudeuses', 'Rando, rizières, cascades, jungle et virée en side-car', 'Rando, rizières, cascades, jungle et virée en side-car', 'Bali', 10, 1780.00, 4.6, 1869, 3, 12, 0, 1, 1, 'img/blog-3.jpg'),
('Douceurs et découvertes à Madère', 'madere-douceurs', 'Découvrez l\'île aux fleurs entre copines', 'Découvrez l\'île aux fleurs entre copines', 'Madère', 7, 1590.00, 4.7, 1052, 3, 12, 0, 1, 0, 'img/blog-1.jpg'),
('Aventure en Laponie Finlandaise', 'laponie-finlande', 'Les aurores boréales et la magie de l\'hiver', 'Les aurores boréales et la magie de l\'hiver', 'Finlande', 6, 2150.00, 4.8, 585, 3, 12, 0, 1, 0, 'img/blog-2.jpg'),
('Bien-être et découverte à Marrakech', 'marrakech-bienetre', 'Séjour entre riads, souks et moments de détente', 'Séjour entre riads, souks et moments de détente', 'Maroc', 7, 1250.00, 4.7, 596, 3, 12, 0, 1, 0, 'img/blog-3.jpg'),
('Farniente & safari au Kenya', 'kenya-safari', 'Séjour entre plage et savane !', 'Séjour entre plage et savane !', 'Kenya', 7, 2205.00, 4.7, 339, 3, 12, 0, 1, 0, 'img/blog-1.jpg'),
('Sri Lanka, l\'île fantastique', 'sri-lanka', 'Découvrez l\'île aux mille facettes', 'Découvrez l\'île aux mille facettes', 'Sri Lanka', 10, 1980.00, 4.6, 645, 3, 12, 0, 1, 0, 'img/blog-2.jpg'),
('Circuit au Rajasthan', 'rajasthan-circuit', 'D\'Udaipur au Taj Mahal', 'D\'Udaipur au Taj Mahal', 'Inde', 12, 2290.00, 4.7, 795, 3, 12, 0, 1, 0, 'img/blog-3.jpg'),
('Les baroudeuses en Namibie', 'namibie-baroudeuses', 'Aventure dans les déserts et réserves naturelles', 'Aventure dans les déserts et réserves naturelles', 'Namibie', 9, 2450.00, 4.8, 516, 3, 12, 0, 1, 0, 'img/blog-1.jpg'),
('New York, New York !', 'new-york', 'City-break à Manhattan', 'City-break à Manhattan', 'États-Unis', 5, 1810.00, 4.6, 4271, 3, 12, 1, 1, 0, 'img/blog-2.jpg'),
('Bali Bien-être', 'bali-bienetre', 'Zen attitude et plaisir des sens sur l\'île des Dieux', 'Zen attitude et plaisir des sens sur l\'île des Dieux', 'Bali', 10, 2215.00, 4.4, 222, 3, 12, 0, 1, 0, 'img/blog-3.jpg'),
('Cap sur l\'Afrique du Sud', 'afrique-sud', 'Du Cap au Parc Kruger, entre ville et safaris', 'Du Cap au Parc Kruger, entre ville et safaris', 'Afrique du Sud', 8, 2970.00, 4.5, 121, 3, 12, 0, 1, 0, 'img/blog-1.jpg'),
('Détente aux portes du désert', 'maroc-desert', 'Ecolodge de charme pour un séjour lâcher-prise près de Ouarzazate', 'Ecolodge de charme pour un séjour lâcher-prise près de Ouarzazate', 'Maroc', 7, 1050.00, 4.8, 698, 3, 12, 0, 1, 0, 'img/blog-2.jpg'),
('Croisière et snorkeling dans les Maldives', 'maldives-croisiere', 'Cabotage dans les lagons de l\'Océan Indien', 'Cabotage dans les lagons de l\'Océan Indien', 'Maldives', 7, 3105.00, 4.9, 443, 3, 12, 1, 1, 0, 'img/blog-3.jpg')
ON DUPLICATE KEY UPDATE title=VALUES(title);

-- Association voyages-catégories
INSERT INTO trip_categories (trip_id, category_id) VALUES
(1, 7), (1, 3), -- Louxor - Départs garantis, Nouveautés
(2, 7), (2, 8), -- Vietnam - Départs garantis, Asie
(3, 7), (3, 8), -- Bali Baroudeuses - Départs garantis, Asie
(4, 2), (4, 7), -- Madère - Printemps, Départs garantis
(5, 4), (5, 5), -- Laponie - Winter, Nouvel An
(6, 7), (6, 9), -- Marrakech - Départs garantis, Escapades
(7, 7), (7, 1), -- Kenya - Départs garantis, Last Minute
(8, 8), (8, 7), -- Sri Lanka - Asie, Départs garantis
(9, 8), (9, 7), -- Rajasthan - Asie, Départs garantis
(10, 7), (10, 3), -- Namibie - Départs garantis, Nouveautés
(11, 1), (11, 9), -- New York - Last Minute, Escapades
(12, 7), (12, 8), -- Bali Bien-être - Départs garantis, Asie
(13, 7), (13, 1), -- Afrique du Sud - Départs garantis, Last Minute
(14, 7), (14, 9), -- Maroc Désert - Départs garantis, Escapades
(15, 6), (15, 7) -- Maldives - Croisières, Départs garantis
ON DUPLICATE KEY UPDATE trip_id=VALUES(trip_id);

-- Insertion de dates de départ d'exemple
INSERT INTO trip_departures (trip_id, departure_date, return_date, price, available_spots, is_guaranteed, is_active) VALUES
(1, DATE_ADD(CURDATE(), INTERVAL 30 DAY), DATE_ADD(CURDATE(), INTERVAL 37 DAY), 1890.00, 8, 1, 1),
(1, DATE_ADD(CURDATE(), INTERVAL 60 DAY), DATE_ADD(CURDATE(), INTERVAL 67 DAY), 1890.00, 12, 1, 1),
(2, DATE_ADD(CURDATE(), INTERVAL 45 DAY), DATE_ADD(CURDATE(), INTERVAL 56 DAY), 2175.00, 5, 1, 1),
(3, DATE_ADD(CURDATE(), INTERVAL 20 DAY), DATE_ADD(CURDATE(), INTERVAL 30 DAY), 1780.00, 10, 1, 1),
(11, DATE_ADD(CURDATE(), INTERVAL 7 DAY), DATE_ADD(CURDATE(), INTERVAL 12 DAY), 1810.00, 3, 1, 1)
ON DUPLICATE KEY UPDATE trip_id=VALUES(trip_id);

