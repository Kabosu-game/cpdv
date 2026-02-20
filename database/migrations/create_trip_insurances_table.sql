-- Migration pour créer la table des assurances des voyages
-- Cette table permet de stocker les informations détaillées des assurances pour chaque voyage

CREATE TABLE IF NOT EXISTS trip_insurances (
    id INT AUTO_INCREMENT PRIMARY KEY,
    trip_id INT NOT NULL,
    name VARCHAR(255) NOT NULL COMMENT 'Nom de l\'assurance',
    description TEXT COMMENT 'Description détaillée de l\'assurance',
    price DECIMAL(10, 2) DEFAULT NULL COMMENT 'Prix de l\'assurance (NULL si gratuit)',
    features TEXT COMMENT 'Caractéristiques de l\'assurance (une par ligne)',
    logo_url VARCHAR(500) COMMENT 'URL du logo de l\'assurance',
    sort_order INT DEFAULT 0 COMMENT 'Ordre d\'affichage',
    is_active TINYINT(1) DEFAULT 1 COMMENT 'Assurance active ou non',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (trip_id) REFERENCES trips(id) ON DELETE CASCADE,
    INDEX idx_trip_id (trip_id),
    INDEX idx_active (is_active),
    INDEX idx_sort_order (sort_order)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Assurances disponibles pour chaque voyage';

-- Insérer quelques assurances d'exemple pour le voyage Escapade mauricienne (ID: 73)
INSERT IGNORE INTO trip_insurances (trip_id, name, description, price, features, sort_order) VALUES
(73, 'Mutuaide Assistance', 'Assurance complète pour votre séjour à Maurice', 89.00, 'Annulation pour toute cause personnelle justifiée\nCouverture frais médicaux importants\nAssurance départs manqués, bagages abîmés\nAssistance rapatriement 24/7', 1),
(73, 'AXA Assistance', 'Protection voyage premium', 125.00, 'Annulation jusqu\'à la veille du départ\nFrais médicaux jusqu\'à 150 000€\nBagages et objets de valeur\nResponsabilité civile vie privée', 2),
(73, 'Assurance Basique', 'Couverture essentielle incluse', 0.00, 'Frais médicaux d\'urgence\nAssistance rapatriement\nBagages perdus (limité)', 3);
