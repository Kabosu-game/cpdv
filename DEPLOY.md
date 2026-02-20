# Guide de déploiement - Copines de Voyage

Ce guide vous explique comment mettre en ligne le site sur un hébergeur mutualisé.

## 📋 Prérequis

- Un hébergeur mutualisé avec PHP 7.4 ou supérieur
- MySQL/MariaDB
- Accès FTP/SFTP ou cPanel
- Un nom de domaine (optionnel mais recommandé)

## 🚀 Étapes de déploiement

### 1. Préparer les fichiers

1. **Téléchargez tous les fichiers** du projet sur votre ordinateur
2. **Ne téléchargez PAS** les fichiers suivants (ils seront recréés) :
   - `config/database.production.php` (si vous l'avez créé en local)

### 2. Configuration de la base de données

1. **Créez une base de données** via votre panneau d'administration (cPanel, Plesk, etc.)
2. **Notez les informations** :
   - Nom de la base de données
   - Nom d'utilisateur MySQL
   - Mot de passe MySQL
   - Serveur (généralement `localhost`)

3. **Modifiez le fichier `config/database.php`** avec vos informations :
   ```php
   define('DB_HOST', 'localhost'); // Ou l'adresse fournie
   define('DB_NAME', 'votre_nom_de_base');
   define('DB_USER', 'votre_utilisateur');
   define('DB_PASS', 'votre_mot_de_passe');
   ```

### 3. Upload des fichiers

1. **Connectez-vous** à votre hébergeur via FTP/SFTP
2. **Uploadez tous les fichiers** dans le dossier `public_html` ou `www` (selon votre hébergeur)
3. **Vérifiez les permissions** :
   - Dossiers : `755` ou `775`
   - Fichiers : `644` ou `664`
   - `index.php` : `644`

### 4. Configuration du .htaccess

Le fichier `.htaccess` est déjà configuré pour fonctionner sur un hébergeur mutualisé. 

**Si vous avez des problèmes** :
- Vérifiez que `mod_rewrite` est activé sur votre hébergeur
- Certains hébergeurs nécessitent que le `.htaccess` soit dans le dossier racine

### 5. Installation de la base de données

1. **Accédez à votre site** : `https://votredomaine.com/install.php`
2. **Suivez les instructions** à l'écran
3. **Supprimez le fichier `install.php`** après l'installation pour des raisons de sécurité

### 6. Configuration de l'URL

L'URL de l'application est **détectée automatiquement** depuis `$_SERVER['HTTP_HOST']`.

Si vous avez besoin de forcer une URL spécifique, modifiez `config/database.php` :
```php
define('APP_URL', 'https://votredomaine.com');
```

### 7. Vérifications finales

1. ✅ **Testez l'accès** : `https://votredomaine.com`
2. ✅ **Testez les routes** : `/destinations`, `/contact`, etc.
3. ✅ **Testez la connexion** : `/connexion`
4. ✅ **Vérifiez les images** : elles doivent s'afficher correctement
5. ✅ **Testez l'admin** : `/admin/login`

## 🔒 Sécurité

### Fichiers à protéger

Assurez-vous que ces fichiers/dossiers ne sont **pas accessibles publiquement** :
- `/app/` (déjà protégé par `.htaccess`)
- `/config/` (déjà protégé par `.htaccess`)
- `/database/` (ajoutez une protection si nécessaire)

### Recommandations

1. **Changez le mot de passe admin** après la première connexion
2. **Supprimez `install.php`** après l'installation
3. **Activez HTTPS** (SSL) si disponible
4. **Sauvegardez régulièrement** votre base de données

## 🐛 Résolution de problèmes

### Erreur 500 (Internal Server Error)

1. Vérifiez les **logs d'erreur** de votre hébergeur
2. Vérifiez les **permissions** des fichiers
3. Vérifiez que **PHP 7.4+** est activé
4. Vérifiez que **mod_rewrite** est activé

### Les images ne s'affichent pas

1. Vérifiez que le dossier `img/` est bien uploadé
2. Vérifiez les permissions du dossier `img/`
3. Vérifiez que `APP_URL` est correctement configuré

### Les routes ne fonctionnent pas

1. Vérifiez que `.htaccess` est bien uploadé
2. Vérifiez que `mod_rewrite` est activé
3. Contactez votre hébergeur si nécessaire

### Erreur de connexion à la base de données

1. Vérifiez les **identifiants** dans `config/database.php`
2. Vérifiez que la **base de données existe**
3. Vérifiez que l'**utilisateur a les droits** nécessaires

## 📞 Support

Si vous rencontrez des problèmes, vérifiez :
1. Les logs d'erreur PHP de votre hébergeur
2. Les logs Apache/Nginx
3. La documentation de votre hébergeur

## ✅ Checklist de déploiement

- [ ] Base de données créée
- [ ] Fichiers uploadés
- [ ] `config/database.php` configuré
- [ ] Permissions des fichiers vérifiées
- [ ] `install.php` exécuté
- [ ] `install.php` supprimé
- [ ] Site testé
- [ ] Mot de passe admin changé
- [ ] HTTPS activé (si disponible)
- [ ] Sauvegarde effectuée

