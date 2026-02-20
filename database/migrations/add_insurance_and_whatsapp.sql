-- Migration pour ajouter le champ d'assurance individuel par voyage
-- et le numéro WhatsApp dans les settings

-- Ajouter le champ d'assurance individuel à la table trips
ALTER TABLE trips 
ADD COLUMN insurance_price DECIMAL(10, 2) DEFAULT NULL COMMENT 'Prix de l\'assurance pour ce voyage spécifique';

-- Ajouter le champ d'assurance activée/désactivée
ALTER TABLE trips 
ADD COLUMN insurance_enabled TINYINT(1) DEFAULT 1 COMMENT 'L\'assurance est-elle disponible pour ce voyage ?';

-- Insérer le setting pour le numéro WhatsApp s'il n'existe pas
INSERT IGNORE INTO settings (setting_key, setting_value, setting_type, setting_label, setting_description) 
VALUES (
    'whatsapp_number', 
    '33780938395', 
    'text', 
    'Numéro WhatsApp', 
    'Numéro de téléphone WhatsApp pour le bouton "Discuter" (format: 33XXXXXXXXX)'
);

-- Mettre à jour les settings existants pour ajouter les labels manquants
UPDATE settings SET 
    setting_label = 'Prix de l\'assurance',
    setting_description = 'Prix par défaut de l\'assurance voyage',
    setting_type = 'number'
WHERE setting_key = 'insurance_price';

UPDATE settings SET 
    setting_label = 'Email de contact',
    setting_description = 'Adresse email de contact pour le site',
    setting_type = 'email'
WHERE setting_key = 'contact_email';

UPDATE settings SET 
    setting_label = 'Téléphone de contact',
    setting_description = 'Numéro de téléphone de contact',
    setting_type = 'text'
WHERE setting_key = 'contact_phone';

UPDATE settings SET 
    setting_label = 'Adresse',
    setting_description = 'Adresse postale complète',
    setting_type = 'textarea'
WHERE setting_key = 'contact_address';

UPDATE settings SET 
    setting_label = 'Nom du bénéficiaire',
    setting_description = 'Nom du titulaire du compte bancaire',
    setting_type = 'text'
WHERE setting_key = 'bank_name';

UPDATE settings SET 
    setting_label = 'IBAN',
    setting_description = 'IBAN du compte bancaire',
    setting_type = 'text'
WHERE setting_key = 'bank_iban';

UPDATE settings SET 
    setting_label = 'BIC/SWIFT',
    setting_description = 'Code BIC ou SWIFT du compte bancaire',
    setting_type = 'text'
WHERE setting_key = 'bank_bic';

UPDATE settings SET 
    setting_label = 'Instructions de paiement',
    setting_description = 'Instructions affichées lors du paiement par virement',
    setting_type = 'textarea'
WHERE setting_key = 'payment_instructions';
