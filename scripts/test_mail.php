<?php
/**
 * Script de test d'envoi d'email - envoie un message à l'adresse indiquée.
 * URL : http://localhost/copineenvoyage_vf/scripts/test_mail.php
 */
header('Content-Type: text/html; charset=utf-8');

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/mail.php';
require_once __DIR__ . '/../app/Mailer.php';

$testEmail = 'macairegbego@gmail.com';
$subject = 'Test d\'envoi - Copines de Voyage';
$body = '<h2 style="color:#7D61D1;">Test de configuration email</h2>'
    . '<p>Si vous recevez ce message, l\'envoi d\'emails depuis votre site Copines de Voyage est bien configuré.</p>'
    . '<p>Serveur SMTP : ' . htmlspecialchars(MAIL_HOST) . ' (port ' . MAIL_PORT . ', ' . MAIL_ENCRYPTION . ')</p>'
    . '<p>Expéditeur : ' . htmlspecialchars(MAIL_FROM_NAME) . ' &lt;' . htmlspecialchars(MAIL_FROM_EMAIL) . '&gt;</p>'
    . '<p><em>Vous pouvez supprimer le fichier scripts/test_mail.php après ce test.</em></p>';

echo '<!DOCTYPE html><html><head><meta charset="utf-8"><title>Test email</title></head><body style="font-family:sans-serif;padding:20px;max-width:700px;">';
echo '<h1>Test d\'envoi d\'email</h1>';
echo '<p>Envoi vers <strong>' . htmlspecialchars($testEmail) . '</strong> (SMTP ' . MAIL_HOST . ':' . MAIL_PORT . ' ' . MAIL_ENCRYPTION . ')...</p>';

$ok = false;
$lastError = '';
try {
    $mailer = new Mailer();
    $ok = $mailer->send($testEmail, $subject, $body);
    $lastError = $mailer->getLastError();
} catch (Throwable $e) {
    $lastError = $e->getMessage();
}

if ($ok) {
    echo '<p style="color:green;font-weight:bold;">✓ Email envoyé avec succès.</p>';
    echo '<p>Vérifiez la boîte de réception (et les <strong>spams</strong>) de <strong>' . htmlspecialchars($testEmail) . '</strong>.</p>';
} else {
    echo '<p style="color:red;font-weight:bold;">✗ L\'envoi a échoué.</p>';
    if ($lastError) {
        echo '<p style="background:#fff3cd;padding:12px;border-radius:6px;border-left:4px solid #ff0;"><strong>Détail :</strong> ' . nl2br(htmlspecialchars($lastError)) . '</p>';
    }
    echo '<p><strong>Pistes :</strong></p><ul>';
    if ($lastError && stripos($lastError, 'Authentification') !== false) {
        echo '<li><strong>Mot de passe :</strong> dans hPanel Hostinger → Emails → Gérer → réinitialiser le mot de passe du compte <code>' . htmlspecialchars(MAIL_USERNAME ?? '') . '</code>, puis recopier exactement ce mot de passe dans <code>config/mail.php</code> (MAIL_PASSWORD). Pas d\'espace avant/après.</li>';
        echo '<li><strong>Identifiant :</strong> MAIL_USERNAME doit être l\'adresse email complète (ex: contact@copineenvoyage.com).</li>';
    }
    echo '<li>En <strong>local (WAMP)</strong>, le port sortant 465/587 est parfois bloqué. Tester sur l\'hébergement Hostinger (même code) fonctionne souvent.</li>';
    echo '<li>Vérifier <code>config/mail.php</code> : MAIL_USERNAME, MAIL_PASSWORD, MAIL_FROM_EMAIL.</li>';
    echo '</ul>';
}

echo '<p><a href="../">Retour à l\'accueil</a></p>';
echo '</body></html>';
