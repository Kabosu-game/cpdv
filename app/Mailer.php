<?php
/**
 * Envoi d'emails via SMTP (sans dépendance externe).
 * Utilise la configuration définie dans config/mail.php
 */
class Mailer {
    private $host;
    private $port;
    private $encryption;
    private $username;
    private $password;
    private $fromEmail;
    private $fromName;
    /** Dernière erreur rencontrée (pour debug) */
    private $lastError = '';
    
    public function __construct() {
        if (!defined('MAIL_HOST')) {
            require_once __DIR__ . '/../config/mail.php';
        }
        $this->host = trim((string) MAIL_HOST);
        $this->port = (int) MAIL_PORT;
        $this->encryption = MAIL_ENCRYPTION ?? 'tls';
        $this->username = trim((string) MAIL_USERNAME);
        $this->password = (string) MAIL_PASSWORD; // ne pas trim (mot de passe peut finir par espace)
        $this->fromEmail = trim((string) MAIL_FROM_EMAIL);
        $this->fromName = trim((string) MAIL_FROM_NAME);
    }
    
    /**
     * Envoyer un email
     * @param string $to Adresse destinataire
     * @param string $subject Sujet
     * @param string $bodyHtml Corps HTML
     * @param string $bodyText Corps texte (optionnel)
     * @param string $replyTo Réponse à (optionnel)
     * @return bool
     */
    public function send($to, $subject, $bodyHtml, $bodyText = '', $replyTo = null) {
        $to = trim($to);
        $this->lastError = '';
        if (!filter_var($to, FILTER_VALIDATE_EMAIL)) {
            $this->lastError = "Adresse invalide: $to";
            error_log("Mailer: " . $this->lastError);
            return false;
        }
        
        $prefix = ($this->encryption === 'ssl' && (int)$this->port === 465) ? 'ssl://' : '';
        $address = $prefix . $this->host . ':' . $this->port;
        
        $errno = 0;
        $errstr = '';
        $context = stream_context_create(['ssl' => ['verify_peer' => false, 'verify_peer_name' => false]]);
        $sock = @stream_socket_client($address, $errno, $errstr, 20, STREAM_CLIENT_CONNECT, $context);
        
        if (!$sock) {
            $this->lastError = "Connexion SMTP impossible vers {$this->host}:{$this->port} — $errstr (code $errno). Vérifiez le pare-feu et que le port sortant est autorisé.";
            error_log("Mailer: " . $this->lastError);
            return false;
        }
        
        stream_set_timeout($sock, 15);
        
        $readResponse = function() use ($sock) {
            $line = '';
            while ($str = fgets($sock, 515)) {
                $line .= $str;
                if (isset($str[3]) && $str[3] === ' ') break;
            }
            return $line;
        };
        
        $send = function($cmd) use ($sock, $readResponse) {
            fwrite($sock, $cmd . "\r\n");
            return $readResponse();
        };
        
        $banner = $readResponse();
        
        if ($this->encryption === 'tls' && (int)$this->port === 587) {
            $send("EHLO localhost");
            $send("STARTTLS");
            if (!@stream_socket_enable_crypto($sock, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)) {
                $this->lastError = "Échec du passage en TLS (STARTTLS). Le serveur peut exiger le port 465 (SSL).";
                fclose($sock);
                return false;
            }
            $send("EHLO localhost");
        } else {
            $send("EHLO localhost");
        }
        
        // Authentification : essayer PLAIN d'abord (souvent requis par Hostinger), puis LOGIN
        $authOk = false;
        $authResp = '';
        $plainToken = base64_encode("\0" . $this->username . "\0" . $this->password);
        $authResp = $send("AUTH PLAIN " . $plainToken);
        if (strpos($authResp, '235') !== false) {
            $authOk = true;
        }
        if (!$authOk) {
            $authResp = $send("AUTH LOGIN");
            if (strpos($authResp, '334') !== false) {
                $send(base64_encode($this->username));
                $authResp = $send(base64_encode($this->password));
            }
            if (strpos($authResp, '235') !== false) {
                $authOk = true;
            }
        }
        if (!$authOk) {
            $msg = trim(preg_replace('/\s+/', ' ', $authResp));
            $this->lastError = "Authentification SMTP refusée. Réponse serveur: " . ($msg ?: '(vide)')
                . "\n\nVérifiez dans config/mail.php : MAIL_USERNAME = adresse complète (ex: contact@copineenvoyage.com), MAIL_PASSWORD = mot de passe du webmail Hostinger.";
            error_log("Mailer: " . $this->lastError);
            fclose($sock);
            return false;
        }
        
        $from = $this->fromEmail;
        $name = $this->fromName;
        $send("MAIL FROM:<$from>");
        $send("RCPT TO:<$to>");
        $send("DATA");
        
        $boundary = '----=_Part_' . md5(uniqid());
        $headers = "From: =?UTF-8?B?" . base64_encode($name) . "?= <$from>\r\n";
        $headers .= "To: $to\r\n";
        $headers .= "Subject: =?UTF-8?B?" . base64_encode($subject) . "?=\r\n";
        $headers .= "MIME-Version: 1.0\r\n";
        $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
        $headers .= "Content-Transfer-Encoding: base64\r\n";
        
        $body = $bodyHtml;
        $body = wordwrap(base64_encode($body), 76, "\r\n", true);
        $send($headers . "\r\n" . $body . "\r\n.");
        
        $resp = $readResponse();
        fclose($sock);
        
        if (strpos($resp, '250') === false) {
            $this->lastError = "Envoi refusé par le serveur. Réponse: " . trim(preg_replace('/\s+/', ' ', $resp));
            error_log("Mailer: " . $this->lastError);
            return false;
        }
        return true;
    }
    
    /** Retourne le message de la dernière erreur (pour debug). */
    public function getLastError() {
        return $this->lastError;
    }
    
    /**
     * Raccourci pour envoyer un email avec un template HTML simple
     */
    public function sendTemplate($to, $subject, $title, $contentLines, $footer = '') {
        $content = '<h2 style="color:#7D61D1;">' . htmlspecialchars($title) . '</h2>';
        $content .= '<div style="font-family:sans-serif;line-height:1.6;">';
        foreach ($contentLines as $line) {
            $content .= '<p>' . nl2br(htmlspecialchars($line)) . '</p>';
        }
        if ($footer) {
            $content .= '<p style="color:#666;font-size:0.9em;">' . nl2br(htmlspecialchars($footer)) . '</p>';
        }
        $content .= '</div>';
        $body = $this->wrapHtml($content);
        return $this->send($to, $subject, $body);
    }
    
    private function wrapHtml($content) {
        return '<!DOCTYPE html><html><head><meta charset="UTF-8"></head><body style="margin:0;padding:20px;background:#f5f5f5;">'
            . '<div style="max-width:600px;margin:0 auto;background:#fff;padding:30px;border-radius:8px;box-shadow:0 2px 8px rgba(0,0,0,0.08);">'
            . $content
            . '<hr style="border:none;border-top:1px solid #eee;margin:20px 0;">'
            . '<p style="color:#999;font-size:12px;">' . htmlspecialchars(APP_NAME ?? 'Copines de Voyage') . '</p>'
            . '</div></body></html>';
    }
}
