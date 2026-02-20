# Backend Copines de Voyage

## Installation

### 1. Base de données

1. Créez une base de données MySQL nommée `copinesdevoyage`
2. Importez le fichier `database/schema.sql` dans votre base de données :
   ```sql
   mysql -u root -p copinesdevoyage < database/schema.sql
   ```
   Ou via phpMyAdmin : importez le fichier `database/schema.sql`

### 2. Configuration

Modifiez le fichier `config/database.php` avec vos paramètres de base de données :
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'copinesdevoyage');
define('DB_USER', 'root');
define('DB_PASS', '');
```

### 3. Configuration Apache

Assurez-vous que le module `mod_rewrite` est activé dans Apache.

Pour WAMP :
- Cliquez sur l'icône WAMP
- Apache > Modules Apache > Vérifiez que `rewrite_module` est coché

### 4. URLs propres

Le fichier `.htaccess` est déjà configuré pour les URLs propres. Les URLs fonctionnent ainsi :
- `/` → Page d'accueil
- `/inscription` → Page d'inscription
- `/connexion` → Page de connexion
- `/dashboard` → Tableau de bord (protégé)
- `/mon-profil` → Profil utilisateur (protégé)
- `/mes-voyages` → Mes voyages (protégé)
- etc.

## Structure du projet

```
copineenvoyage/
├── app/
│   ├── Controllers/          # Contrôleurs MVC
│   ├── Auth.php              # Gestion de l'authentification
│   ├── Database.php          # Singleton de connexion DB
│   ├── Router.php            # Système de routing
│   └── Session.php           # Gestion des sessions
├── config/
│   ├── database.php          # Configuration DB
│   └── routes.php            # Définition des routes
├── database/
│   └── schema.sql            # Schéma de la base de données
├── views/
│   ├── auth/                 # Vues d'authentification
│   ├── dashboard/            # Vues du dashboard
│   ├── errors/               # Pages d'erreur
│   └── layouts/              # Layouts réutilisables
├── .htaccess                 # Configuration Apache
└── index.php                 # Point d'entrée
```

## Fonctionnalités

### Authentification
- Inscription avec validation
- Connexion/Déconnexion
- Sessions sécurisées
- Protection des routes

### Dashboard utilisateur
- Tableau de bord avec statistiques
- Gestion du profil
- Mes voyages
- Mes favoris
- Mes discussions
- Mes réservations
- Paramètres du compte

### Sécurité
- Mots de passe hashés (bcrypt)
- Protection CSRF (à implémenter)
- Sessions sécurisées
- Routes protégées

## Utilisation

### Créer un compte
1. Allez sur `/inscription`
2. Remplissez le formulaire
3. Vous êtes automatiquement connecté après l'inscription

### Se connecter
1. Allez sur `/connexion`
2. Entrez votre email et mot de passe
3. Accédez à votre dashboard

### Dashboard
Une fois connecté, accédez à :
- `/dashboard` - Vue d'ensemble
- `/mon-profil` - Modifier votre profil
- `/mes-voyages` - Consulter vos voyages
- `/mes-favoris` - Vos voyages favoris
- `/mes-discussions` - Discussions avec les copines
- `/mes-reservations` - Gérer vos réservations
- `/parametres` - Paramètres du compte

## Notes

- Les fichiers HTML existants (index.html, about.html, etc.) continuent de fonctionner
- Le système de routing redirige vers les fichiers HTML pour les pages publiques
- Les pages protégées nécessitent une connexion
- Le style du site est préservé dans toutes les nouvelles pages

