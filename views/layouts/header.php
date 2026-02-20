<?php
// S'assurer que APP_URL est défini
if (!defined('APP_URL')) {
    require_once __DIR__ . '/../../config/database.php';
}

// Récupérer l'utilisateur connecté si la variable n'est pas déjà définie
if (!isset($user)) {
    require_once __DIR__ . '/../../app/Auth.php';
    $auth = new Auth();
    $user = $auth->user();
}

// Fonction pour récupérer les collections depuis la base de données
function getCollectionsFromDB() {
    try {
        require_once __DIR__ . '/../../app/Database.php';
        $db = Database::getInstance()->getConnection();
        
        // Créer la table si elle n'existe pas
        $db->exec("CREATE TABLE IF NOT EXISTS collections (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            slug VARCHAR(100) NOT NULL,
            icon VARCHAR(100) DEFAULT 'fa-th',
            description TEXT,
            image VARCHAR(255),
            sort_order INT DEFAULT 0,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            UNIQUE KEY unique_collection_name (name),
            UNIQUE KEY unique_collection_slug (slug)
        )");
        
        $stmt = $db->query("SELECT * FROM collections ORDER BY sort_order ASC, name ASC");
        $collections = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Convertir au format attendu
        $result = [];
        foreach ($collections as $collection) {
            $result[$collection['name']] = [
                'slug' => $collection['slug'],
                'icon' => $collection['icon'],
                'description' => $collection['description'] ?? '',
                'image' => $collection['image'] ?? ''
            ];
        }
        
        // Si aucune collection en base, retourner les collections par défaut
        if (empty($result)) {
            return [
                'Les élaireuses' => [
                    'slug' => 'elaireuses',
                    'icon' => 'fa-route',
                    'description' => 'Sillonner le monde sur les plus beaux circuits.',
                    'image' => 'elaireuses.jpg'
                ],
                'Les urbaines' => [
                    'slug' => 'urbaines',
                    'icon' => 'fa-city',
                    'description' => 'Explorer une ville mythique, en toute liberté.',
                    'image' => 'urbaines.jpg'
                ],
                'Les solaires' => [
                    'slug' => 'solaires',
                    'icon' => 'fa-sun',
                    'description' => 'Chiller et profiter des destinations ensoleillées.',
                    'image' => 'solaire.jpg'
                ],
                'Les polaires' => [
                    'slug' => 'polaires',
                    'icon' => 'fa-snowflake',
                    'description' => 'S\'émerveiller du froid, dans un cocon chaleureux.',
                    'image' => 'polaire.jpg'
                ]
            ];
        }
        
        return $result;
    } catch (Exception $e) {
        error_log("Erreur getCollectionsFromDB: " . $e->getMessage());
        // Retourner les collections par défaut en cas d'erreur
        return [
            'Les élaireuses' => ['slug' => 'elaireuses', 'icon' => 'fa-route', 'description' => 'Sillonner le monde sur les plus beaux circuits.', 'image' => 'elaireuses.jpg'],
            'Les urbaines' => ['slug' => 'urbaines', 'icon' => 'fa-city', 'description' => 'Explorer une ville mythique, en toute liberté.', 'image' => 'urbaines.jpg'],
            'Les solaires' => ['slug' => 'solaires', 'icon' => 'fa-sun', 'description' => 'Chiller et profiter des destinations ensoleillées.', 'image' => 'solaire.jpg'],
            'Les polaires' => ['slug' => 'polaires', 'icon' => 'fa-snowflake', 'description' => 'S\'émerveiller du froid, dans un cocon chaleureux.', 'image' => 'polaire.jpg']
        ];
    }
}

// Fonction pour récupérer la géographie (continents et pays) depuis la base de données
function getGeographyFromDB() {
    try {
        require_once __DIR__ . '/../../app/Database.php';
        $db = Database::getInstance()->getConnection();
        
        // Créer les tables si elles n'existent pas
        $db->exec("CREATE TABLE IF NOT EXISTS continents (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            slug VARCHAR(100) NOT NULL,
            icon VARCHAR(100) DEFAULT 'fa-globe',
            description TEXT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            UNIQUE KEY unique_continent_name (name),
            UNIQUE KEY unique_continent_slug (slug)
        )");
        
        $db->exec("CREATE TABLE IF NOT EXISTS countries (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            slug VARCHAR(100) NOT NULL,
            continent_id INT,
            description TEXT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            UNIQUE KEY unique_country_slug (slug),
            FOREIGN KEY (continent_id) REFERENCES continents(id) ON DELETE SET NULL
        )");
        
        // Récupérer les continents avec leurs pays
        $stmt = $db->query("
            SELECT c.id, c.name, c.slug, c.icon, 
                   GROUP_CONCAT(co.name ORDER BY co.name SEPARATOR '|||') as countries
            FROM continents c
            LEFT JOIN countries co ON c.id = co.continent_id
            GROUP BY c.id, c.name, c.slug, c.icon
            ORDER BY c.name ASC
        ");
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        $geography = [];
        foreach ($results as $row) {
            $countries = !empty($row['countries']) ? explode('|||', $row['countries']) : [];
            $geography[$row['name']] = [
                'icon' => $row['icon'] ?? 'fa-globe',
                'countries' => $countries
            ];
        }
        
        // Toujours forcer la liste complète des pays pour "Les Îles"
        $geography['Les Îles'] = [
            'icon' => 'fa-water',
            'countries' => [
                'Cuba',
                'Guadeloupe',
                'Île Maurice, Rodrigues',
                'Indonésie',
                'Islande',
                'Japon',
                'Madagascar',
                'Madère',
                'Maldives',
                'Panama',
                'Polynésie française',
                'République Dominicaine',
                'Réunion',
                'Sri Lanka',
                'Zanzibar'
            ]
        ];
        
        // Si aucune donnée en base, retourner la géographie par défaut
        if (empty($geography)) {
            return [
                'AFRIQUE' => ['icon' => 'fa-globe-africa', 'countries' => ['Afrique du Sud', 'Île Maurice, Rodrigues', 'Kenya', 'Madagascar', 'Maroc', 'Namibie', 'Réunion', 'Sénégal', 'Tanzanie', 'Tunisie', 'Zanzibar']],
                'AMERIQUE' => ['icon' => 'fa-globe-americas', 'countries' => ['Bolivie', 'Brésil', 'Colombie', 'Costa Rica', 'Cuba', 'États-Unis', 'Guadeloupe', 'Mexique', 'République Dominicaine']],
                'ASIE' => ['icon' => 'fa-globe-asia', 'countries' => ['Cambodge', 'Corée du Sud', 'Inde', 'Indonésie', 'Japon', 'Maldives', 'Mongolie', 'Ouzbékistan', 'Sri Lanka', 'Thaïlande', 'Vietnam']],
                'EUROPE' => ['icon' => 'fa-globe-europe', 'countries' => ['Albanie', 'Espagne', 'Estonie', 'Finlande', 'France', 'Grèce', 'Hongrie', 'Islande', 'Italie', 'Lettonie', 'Madère', 'Norvège', 'Portugal', 'Suède']],
                'Les Îles' => ['icon' => 'fa-water', 'countries' => ['Cuba', 'Guadeloupe', 'Île Maurice, Rodrigues', 'Indonésie', 'Islande', 'Japon', 'Madagascar', 'Madère', 'Maldives', 'Panama', 'Polynésie française', 'République Dominicaine', 'Réunion', 'Sri Lanka', 'Zanzibar']],
                'Moyen Orient' => ['icon' => 'fa-mosque', 'countries' => ['Égypte', 'Jordanie', 'Oman']],
                'Océanie' => ['icon' => 'fa-water', 'countries' => ['Polynésie française']]
            ];
        }
        
        return $geography;
    } catch (Exception $e) {
        error_log("Erreur getGeographyFromDB: " . $e->getMessage());
        // Retourner la géographie par défaut en cas d'erreur
        return [
            'AFRIQUE' => ['icon' => 'fa-globe-africa', 'countries' => ['Afrique du Sud', 'Île Maurice, Rodrigues', 'Kenya', 'Madagascar', 'Maroc', 'Namibie', 'Réunion', 'Sénégal', 'Tanzanie', 'Tunisie', 'Zanzibar']],
            'AMERIQUE' => ['icon' => 'fa-globe-americas', 'countries' => ['Bolivie', 'Brésil', 'Colombie', 'Costa Rica', 'Cuba', 'États-Unis', 'Guadeloupe', 'Mexique', 'République Dominicaine']],
            'ASIE' => ['icon' => 'fa-globe-asia', 'countries' => ['Cambodge', 'Corée du Sud', 'Inde', 'Indonésie', 'Japon', 'Maldives', 'Mongolie', 'Ouzbékistan', 'Sri Lanka', 'Thaïlande', 'Vietnam']],
            'EUROPE' => ['icon' => 'fa-globe-europe', 'countries' => ['Albanie', 'Espagne', 'Estonie', 'Finlande', 'France', 'Grèce', 'Hongrie', 'Islande', 'Italie', 'Lettonie', 'Madère', 'Norvège', 'Portugal', 'Suède']],
            'Les Îles' => ['icon' => 'fa-water', 'countries' => ['Cuba', 'Guadeloupe', 'Île Maurice, Rodrigues', 'Indonésie', 'Islande', 'Japon', 'Madagascar', 'Madère', 'Maldives', 'Polynésie française', 'République Dominicaine', 'Réunion', 'Sri Lanka', 'Zanzibar']],
            'Moyen Orient' => ['icon' => 'fa-mosque', 'countries' => ['Égypte', 'Jordanie', 'Oman']],
            'Océanie' => ['icon' => 'fa-water', 'countries' => ['Polynésie française']]
        ];
    }
}

// Fonction pour récupérer les pays de "Les îles"
function getIlesCountries() {
    // Liste exacte des pays pour "Les îles" comme demandé par l'utilisateur
    return [
        'Cuba',
        'Guadeloupe',
        'Île Maurice, Rodrigues',
        'Indonésie',
        'Islande',
        'Japon',
        'Madagascar',
        'Madère',
        'Maldives',
        'Panama',
        'Polynésie française',
        'République Dominicaine',
        'Réunion',
        'Sri Lanka',
        'Zanzibar'
    ];
}

// Récupérer les données depuis la base de données
$collections = getCollectionsFromDB();
$geography = getGeographyFromDB();
$ilesCountries = getIlesCountries();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title><?= $pageTitle ?? 'Copines de Voyage' ?> - Copines de Voyage</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="voyage entre femmes, voyage solo, petits groupes, agence de voyage féminine" name="keywords">
    <meta content="<?= $pageDescription ?? 'Copines de Voyage - Agence de voyages spécialisée dans les voyages entre femmes. Voyages en petits groupes de 3 à 12 personnes, 100% féminins, avec guides francophones. Plus de 40 000 voyageuses déjà parties !' ?>" name="description">
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="<?= APP_URL ?>/img/logo-horiz-color-10.png">
    <link rel="shortcut icon" type="image/png" href="<?= APP_URL ?>/img/logo-horiz-color-10.png">
    <link rel="apple-touch-icon" href="<?= APP_URL ?>/img/logo-horiz-color-10.png">
    
    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?= APP_URL ?><?= $_SERVER['REQUEST_URI'] ?? '/' ?>">
    <meta property="og:title" content="<?= $pageTitle ?? 'Copines de Voyage' ?>">
    <meta property="og:description" content="<?= $pageDescription ?? 'Copines de Voyage - Agence de voyages spécialisée dans les voyages entre femmes. Voyages en petits groupes de 3 à 12 personnes, 100% féminins, avec guides francophones.' ?>">
    <meta property="og:image" content="<?= APP_URL ?>/img/logo-horiz-color-10.png">
    
    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="<?= APP_URL ?><?= $_SERVER['REQUEST_URI'] ?? '/' ?>">
    <meta property="twitter:title" content="<?= $pageTitle ?? 'Copines de Voyage' ?>">
    <meta property="twitter:description" content="<?= $pageDescription ?? 'Copines de Voyage - Agence de voyages spécialisée dans les voyages entre femmes. Voyages en petits groupes de 3 à 12 personnes, 100% féminins, avec guides francophones.' ?>">
    <meta property="twitter:image" content="<?= APP_URL ?>/img/logo-horiz-color-10.png">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Jost:wght@500;600&family=Roboto&display=swap" rel="stylesheet"> 

    <!-- Icon Font Stylesheet -->
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css"/>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="<?= APP_URL ?>/css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="<?= APP_URL ?>/css/style.css" rel="stylesheet">
</head>
<body>

    <!-- Spinner Start -->
    <div id="spinner" class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
        <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
            <span class="sr-only">Loading...</span>
        </div>
    </div>
    <!-- Spinner End -->

    <!-- Topbar Start -->
    <div class="container-fluid bg-primary px-3 px-md-4 px-lg-5 d-none d-lg-block">
        <div class="row gx-0">
            <div class="col-12 text-center text-lg-end">
                <div class="d-inline-flex align-items-center justify-content-center justify-content-lg-end" style="height: 45px;">
                    <?php if (isset($user) && $user): ?>
                        <a href="<?= APP_URL ?>/mon-profil" class="me-2 me-md-3 text-light"><small>
                            <?php if (!empty($user['avatar'])): ?>
                                <img src="<?= APP_URL ?>/uploads/avatars/<?= htmlspecialchars($user['avatar']) ?>" alt="Avatar" class="rounded-circle me-2" style="width: 24px; height: 24px; object-fit: cover;">
                            <?php else: ?>
                                <i class="fa fa-user me-2"></i>
                            <?php endif; ?>
                            <span class="d-none d-sm-inline"><?= htmlspecialchars($user['first_name']) ?></span>
                        </small></a>
                        <a href="<?= APP_URL ?>/deconnexion" class="me-2 me-md-3 text-light"><small><i class="fa fa-sign-out-alt me-2"></i><span class="d-none d-sm-inline">Déconnexion</span></small></a>
                        <div class="dropdown">
                            <a href="#" class="dropdown-toggle text-light" data-bs-toggle="dropdown"><small><i class="fa fa-home me-2"></i><span class="d-none d-sm-inline">Mon espace</span></small></a>
                            <div class="dropdown-menu rounded">
                                <a href="<?= APP_URL ?>/dashboard" class="dropdown-item"><i class="fas fa-tachometer-alt me-2"></i> Tableau de bord</a>
                                <a href="<?= APP_URL ?>/mon-profil" class="dropdown-item"><i class="fas fa-user-alt me-2"></i> Mon profil</a>
                                <a href="<?= APP_URL ?>/mes-voyages" class="dropdown-item"><i class="fas fa-suitcase me-2"></i> Mes voyages</a>
                                <a href="<?= APP_URL ?>/mes-favoris" class="dropdown-item"><i class="fas fa-heart me-2"></i> Mes favoris</a>
                                <a href="<?= APP_URL ?>/mes-discussions" class="dropdown-item"><i class="fas fa-comments me-2"></i> Mes discussions</a>
                                <a href="<?= APP_URL ?>/deconnexion" class="dropdown-item"><i class="fas fa-power-off me-2"></i> Déconnexion</a>
                            </div>
                        </div>
                    <?php else: ?>
                        <a href="<?= APP_URL ?>/inscription"><small class="me-2 me-md-3 text-light"><i class="fa fa-user me-2"></i><span class="d-none d-sm-inline">S'inscrire</span></small></a>
                        <a href="<?= APP_URL ?>/connexion"><small class="me-2 me-md-3 text-light"><i class="fa fa-sign-in-alt me-2"></i><span class="d-none d-sm-inline">Connexion</span></small></a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    <!-- Topbar End -->

    <!-- Navbar Start -->
    <div class="container-fluid position-relative p-0" style="background: #fff; width: 100%; max-width: 100%; overflow-x: hidden; margin-bottom: 0; padding-bottom: 0;">
            <nav class="navbar navbar-expand-lg navbar-light px-2 px-lg-5 py-2 py-lg-0" style="background: #fff !important; width: 100%; max-width: 100%; overflow-x: hidden; margin-bottom: 0; padding-bottom: 0;">
            <a href="<?= APP_URL ?>/" class="navbar-brand p-0">
                <img src="<?= APP_URL ?>/img/logo-horiz-color-10.png" alt="Copines de Voyage" class="img-fluid" style="max-height: 48px;">
            </a>
            <div class="d-flex align-items-center" style="position: relative; z-index: 10001 !important;">
                <!-- User Menu Button (visible uniquement sur mobile) -->
                <button class="btn btn-link text-dark p-2 me-3 d-md-none" type="button" data-bs-toggle="collapse" data-bs-target="#userMenuCollapse" aria-expanded="false" aria-controls="userMenuCollapse" style="text-decoration: none; border: none; outline: none; cursor: pointer;">
                    <i class="fa fa-user fa-lg"></i>
                </button>
                <!-- Hamburger Menu -->
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                    <span class="fa fa-bars"></span>
                </button>
            </div>
            <!-- User Menu Collapse (comme navbar collapse) - Visible uniquement sur mobile -->
            <div class="collapse navbar-collapse d-md-none" id="userMenuCollapse">
                <div class="navbar-nav ms-auto py-0">
                    <?php if (isset($user) && $user): ?>
                        <a href="<?= APP_URL ?>/mon-profil" class="nav-item nav-link"><i class="fas fa-user-alt me-2"></i> Mon profil</a>
                        <a href="<?= APP_URL ?>/mes-voyages" class="nav-item nav-link"><i class="fas fa-suitcase me-2"></i> Mes voyages</a>
                        <a href="<?= APP_URL ?>/mes-alertes" class="nav-item nav-link"><i class="fas fa-bell me-2"></i> Mes alertes</a>
                        <a href="<?= APP_URL ?>/mes-avoirs" class="nav-item nav-link"><i class="fas fa-wallet me-2"></i> Mes avoirs</a>
                        <a href="<?= APP_URL ?>/inviter-mes-amies" class="nav-item nav-link"><i class="fas fa-user-plus me-2"></i> Parrainage</a>
                        <a href="<?= APP_URL ?>/inviter-mes-amies" class="nav-item nav-link"><i class="fas fa-star me-2"></i> Programme de fidélité</a>
                        <a href="<?= APP_URL ?>/parametres" class="nav-item nav-link"><i class="fas fa-cog me-2"></i> Préférences</a>
                        <hr class="dropdown-divider my-2">
                        <a href="<?= APP_URL ?>/deconnexion" class="nav-item nav-link"><i class="fas fa-power-off me-2"></i> Déconnexion</a>
                    <?php else: ?>
                        <a href="<?= APP_URL ?>/inscription" class="nav-item nav-link"><i class="fa fa-user-plus me-2"></i> Inscription</a>
                        <a href="<?= APP_URL ?>/connexion" class="nav-item nav-link"><i class="fa fa-sign-in-alt me-2"></i> Connexion</a>
                    <?php endif; ?>
                </div>
            </div>
            <div class="collapse navbar-collapse" id="navbarCollapse">
                <div class="navbar-nav ms-auto py-0">
                    <!-- Collections - Lien simple sur mobile -->
                    <a href="<?= APP_URL ?>/collections" class="nav-item nav-link mobile-menu-link d-lg-none <?= ($currentPage ?? '') === 'collections' ? 'active' : '' ?>">
                        <i class="fa fa-th me-2"></i>Collections
                    </a>
                    <!-- Collections Mega Menu - Desktop uniquement -->
                    <div class="nav-item dropdown collections-dropdown d-none d-lg-block">
                        <span class="nav-link dropdown-toggle <?= ($currentPage ?? '') === 'collections' ? 'active' : '' ?>" id="collectionsDropdown" role="button" aria-expanded="false" style="cursor: pointer;">
                            Collections
                        </span>
                        <div class="dropdown-menu mega-menu mega-menu-collections p-0" aria-labelledby="collectionsDropdown" id="collectionsMegaMenu">
                            <div class="container-fluid p-0">
                                <div class="row g-0">
                                    <!-- Colonne gauche : Liste des collections -->
                                    <div class="col-md-4 border-end">
                                        <div class="p-4">
                                            <?php
                                            // $collections est déjà récupéré depuis la base de données en haut du fichier
                                            foreach ($collections as $collectionName => $data):
                                            ?>
                                            <div class="collection-item p-3 mb-2 rounded" data-collection="<?= htmlspecialchars($data['slug']) ?>">
                                                <a href="<?= APP_URL ?>/collections?collection=<?= urlencode($data['slug']) ?>" class="text-dark text-decoration-none d-flex align-items-center">
                                                    <i class="fa <?= $data['icon'] ?> text-primary me-3 fa-lg"></i>
                                                    <span class="fw-semibold"><?= htmlspecialchars($collectionName) ?></span>
                                                </a>
                                            </div>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                    
                                    <!-- Colonne centrale : Description (affichée au survol) -->
                                    <div class="col-md-5 border-end mega-menu-center">
                                        <div class="p-4 collections-container" style="min-height: 400px;">
                                            <div class="collections-placeholder text-center text-muted py-5">
                                                <i class="fa fa-images fa-3x mb-3"></i>
                                                <p>Survolez une collection pour voir les détails</p>
                                            </div>
                                            <?php foreach ($collections as $collectionName => $data): ?>
                                            <div class="collection-details" data-collection="<?= htmlspecialchars($data['slug']) ?>" style="display: none;">
                                                <h6 class="text-primary mb-3">
                                                    <i class="fa <?= $data['icon'] ?> me-2"></i>
                                                    <?= htmlspecialchars($collectionName) ?>
                                                </h6>
                                                <?php if ($data['slug'] === 'les-iles'): ?>
                                                    <!-- Afficher les pays pour "Les îles" -->
                                                    <p class="text-muted mb-3"><?= htmlspecialchars($data['description']) ?></p>
                                                    <h6 class="mb-2 small fw-bold">Pays disponibles:</h6>
                                                    <ul class="list-unstyled mb-4">
                                                        <?php 
                                                        // Toujours afficher la liste complète des pays
                                                        $paysList = getIlesCountries();
                                                        foreach ($paysList as $country): ?>
                                                        <li class="mb-2">
                                                            <a href="<?= APP_URL ?>/destinations?pays=<?= urlencode($country) ?>" class="text-dark text-decoration-none d-flex align-items-center">
                                                                <i class="fa fa-map-marker-alt text-primary me-2 small"></i>
                                                                <span><?= htmlspecialchars($country) ?></span>
                                                            </a>
                                                        </li>
                                                        <?php endforeach; ?>
                                                    </ul>
                                                    <a href="<?= APP_URL ?>/collections?collection=<?= urlencode($data['slug']) ?>" class="btn btn-primary rounded-pill">
                                                        <i class="fa fa-arrow-right me-2"></i>Voir tous les voyages
                                                    </a>
                                                <?php else: ?>
                                                    <!-- Affichage normal pour les autres collections -->
                                                    <p class="text-muted mb-4"><?= htmlspecialchars($data['description']) ?></p>
                                                    <a href="<?= APP_URL ?>/collections?collection=<?= urlencode($data['slug']) ?>" class="btn btn-primary rounded-pill">
                                                        <i class="fa fa-arrow-right me-2"></i>Voir les voyages
                                                    </a>
                                                <?php endif; ?>
                                            </div>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                    
                                    <!-- Colonne droite : Image et bouton -->
                                    <div class="col-md-3 mega-menu-right">
                                        <div class="p-4 text-center h-100 d-flex flex-column justify-content-center align-items-center">
                                            <div class="collection-image-container mb-4" style="min-height: 200px; display: flex; align-items: center; justify-content: center;">
                                                <div class="collection-image-placeholder text-muted">
                                                    <i class="fa fa-image fa-4x"></i>
                                                </div>
                                                <?php foreach ($collections as $collectionName => $data): ?>
                                                <img src="<?= APP_URL ?>/img/<?= htmlspecialchars($data['image']) ?>" alt="<?= htmlspecialchars($collectionName) ?>" class="img-fluid rounded collection-image" data-collection="<?= htmlspecialchars($data['slug']) ?>" style="max-height: 200px; object-fit: cover; display: none;">
                                                <?php endforeach; ?>
                                            </div>
                                            <a href="<?= APP_URL ?>/collections" class="btn btn-primary rounded-pill px-4 w-100">
                                                <i class="fa fa-th me-2"></i>Voir toutes les collections
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Destinations - Lien simple sur mobile -->
                    <a href="<?= APP_URL ?>/destinations" class="nav-item nav-link mobile-menu-link d-lg-none <?= ($currentPage ?? '') === 'destinations' ? 'active' : '' ?>">
                        <i class="fa fa-globe me-2"></i>Destinations
                    </a>
                    <!-- Destinations Mega Menu - Desktop uniquement -->
                    <div class="nav-item dropdown destinations-dropdown d-none d-lg-block">
                        <span class="nav-link dropdown-toggle <?= ($currentPage ?? '') === 'destinations' ? 'active' : '' ?>" id="destinationsDropdown" role="button" aria-expanded="false" style="cursor: pointer;">
                            Destinations
                        </span>
                        <div class="dropdown-menu mega-menu mega-menu-destinations p-0" aria-labelledby="destinationsDropdown" id="destinationsMegaMenu">
                            <div class="container-fluid p-0">
                                <div class="row g-0">
                                    <!-- Colonne gauche : Liste des continents -->
                                    <div class="col-md-4 border-end">
                                        <div class="p-4">
                                            <?php
                                            // $geography est déjà récupéré depuis la base de données en haut du fichier
                                            foreach ($geography as $continent => $data):
                                            ?>
                                            <div class="continent-item p-3 mb-2 rounded" data-continent="<?= htmlspecialchars($continent) ?>">
                                                <a href="<?= APP_URL ?>/destinations?continent=<?= urlencode($continent) ?>" class="text-dark text-decoration-none d-flex align-items-center">
                                                    <i class="fa <?= $data['icon'] ?> text-primary me-3 fa-lg"></i>
                                                    <span class="fw-semibold"><?= htmlspecialchars($continent) ?></span>
                                                </a>
                                            </div>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                    
                                    <!-- Colonne centrale : Pays (affichés au survol) -->
                                    <div class="col-md-5 border-end mega-menu-center">
                                        <div class="p-4 countries-container" style="min-height: 400px;">
                                            <div class="countries-placeholder text-center text-muted py-5">
                                                <i class="fa fa-globe fa-3x mb-3"></i>
                                                <p>Survolez un continent pour voir les pays</p>
                                            </div>
                                            <?php foreach ($geography as $continent => $data): ?>
                                            <div class="countries-list" data-continent="<?= htmlspecialchars($continent) ?>" style="display: none;">
                                                <h6 class="text-primary mb-3">
                                                    <i class="fa <?= $data['icon'] ?> me-2"></i>
                                                    <?= htmlspecialchars($continent) ?>
                                                </h6>
                                                <ul class="list-unstyled">
                                                    <?php foreach ($data['countries'] as $country): ?>
                                                    <li class="mb-2">
                                                        <a href="<?= APP_URL ?>/destinations?continent=<?= urlencode($continent) ?>&pays=<?= urlencode($country) ?>" class="text-dark text-decoration-none d-flex align-items-center">
                                                            <i class="fa fa-map-marker-alt text-primary me-2 small"></i>
                                                            <span><?= htmlspecialchars($country) ?></span>
                                                        </a>
                                                    </li>
                                                    <?php endforeach; ?>
                                                </ul>
                                            </div>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                    
                                    <!-- Colonne droite : Image et bouton -->
                                    <div class="col-md-3 mega-menu-right">
                                        <div class="p-4 text-center h-100 d-flex flex-column justify-content-center align-items-center">
                                            <img src="<?= APP_URL ?>/img/about-img-1.png" alt="Destinations" class="img-fluid rounded mb-4" style="max-height: 200px; object-fit: cover;">
                                            <a href="<?= APP_URL ?>/destinations" class="btn btn-primary rounded-pill px-4 w-100">
                                                <i class="fa fa-globe me-2"></i>Voir toutes les catégories
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <button type="button" class="btn btn-primary rounded-pill py-2 px-4 ms-lg-4" data-bs-toggle="modal" data-bs-target="#searchModal">
                    <i class="fa fa-search me-2"></i><span class="d-none d-md-inline">Trouvez le voyage de vos rêves</span><span class="d-md-none">Rechercher</span>
                </button>
            </div>
        </nav>
    </div>
    <!-- Navbar End -->

    <!-- Search Modal -->
    <div class="modal fade" id="searchModal" tabindex="-1" aria-labelledby="searchModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content rounded-4 border-0 shadow-lg">
                <div class="modal-header border-0 pb-0">
                    <h2 class="modal-title text-primary fw-bold" id="searchModalLabel">Trouvez le voyage de vos rêves</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body pt-0">
                    <form id="searchForm" method="GET" action="<?= APP_URL ?>/destinations">
                        <!-- Rechercher par destination -->
                        <div class="mb-4 position-relative">
                            <label for="searchDestination" class="form-label fw-semibold text-dark mb-2">
                                <i class="fa fa-map-marker-alt text-primary me-2"></i>Rechercher par destination
                            </label>
                            <input type="text" class="form-control form-control-lg rounded-pill" id="searchDestination" name="destination" placeholder="Ex: Maroc, Thaïlande, Japon..." autocomplete="off">
                            <div id="countrySuggestions" class="country-suggestions"></div>
                        </div>

                        <!-- Rechercher par dates -->
                        <div class="mb-4">
                            <label for="searchDates" class="form-label fw-semibold text-dark mb-2">
                                <i class="fa fa-calendar-alt text-primary me-2"></i>Rechercher par dates
                            </label>
                            <div class="row g-2">
                                <div class="col-md-6">
                                    <input type="date" class="form-control form-control-lg rounded-pill" id="searchDateFrom" name="date_from" placeholder="Date de départ">
                                </div>
                                <div class="col-md-6">
                                    <input type="date" class="form-control form-control-lg rounded-pill" id="searchDateTo" name="date_to" placeholder="Date de retour">
                                </div>
                            </div>
                        </div>

                        <!-- Rechercher par collection -->
                        <div class="mb-4">
                            <label for="searchCollection" class="form-label fw-semibold text-dark mb-2">
                                <i class="fa fa-th text-primary me-2"></i>Rechercher par collection
                            </label>
                            <select class="form-select form-select-lg rounded-pill" id="searchCollection" name="collection">
                                <option value="">Toutes les collections</option>
                                <?php foreach ($collections as $collectionName => $data): ?>
                                    <option value="<?= htmlspecialchars($data['slug']) ?>"><?= htmlspecialchars($collectionName) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- Rechercher par rythme -->
                        <div class="mb-4">
                            <label class="form-label fw-semibold text-dark mb-3">
                                <i class="fa fa-tachometer-alt text-primary me-2"></i>Rechercher par rythme
                            </label>
                            <div class="rythme-options">
                                <div class="form-check rythme-card mb-3 p-3 rounded-3 border" data-rythme="detente">
                                    <input class="form-check-input" type="radio" name="rythme" id="rythmeDetente" value="detente">
                                    <label class="form-check-label w-100" for="rythmeDetente">
                                        <strong class="d-block mb-1">Détente</strong>
                                        <small class="text-muted">Un seul hébergement pour des vacances sans stress.</small>
                                    </label>
                                </div>
                                <div class="form-check rythme-card mb-3 p-3 rounded-3 border" data-rythme="modere">
                                    <input class="form-check-input" type="radio" name="rythme" id="rythmeModere" value="modere">
                                    <label class="form-check-label w-100" for="rythmeModere">
                                        <strong class="d-block mb-1">Modéré</strong>
                                        <small class="text-muted">Au moins deux nuits par étape et du temps pour souffler.</small>
                                    </label>
                                </div>
                                <div class="form-check rythme-card mb-3 p-3 rounded-3 border" data-rythme="dynamique">
                                    <input class="form-check-input" type="radio" name="rythme" id="rythmeDynamique" value="dynamique">
                                    <label class="form-check-label w-100" for="rythmeDynamique">
                                        <strong class="d-block mb-1">Dynamique</strong>
                                        <small class="text-muted">Des voyages avec des étapes fréquentes et peu de temps libre.</small>
                                    </label>
                                </div>
                                <div class="form-check rythme-card mb-3 p-3 rounded-3 border" data-rythme="">
                                    <input class="form-check-input" type="radio" name="rythme" id="rythmeTous" value="" checked>
                                    <label class="form-check-label w-100" for="rythmeTous">
                                        <strong class="d-block mb-1">Tous les rythmes</strong>
                                        <small class="text-muted">Aucune préférence de rythme.</small>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="d-grid gap-2 mt-4">
                            <button type="submit" class="btn btn-primary btn-lg rounded-pill py-3">
                                <i class="fa fa-search me-2"></i>Rechercher
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- Search Modal End -->

    <script>
    // Fermer le modal après soumission du formulaire
    document.addEventListener('DOMContentLoaded', function() {
        const searchForm = document.getElementById('searchForm');
        const searchModal = document.getElementById('searchModal');
        
        if (searchForm && searchModal) {
            searchForm.addEventListener('submit', function(e) {
                // Le formulaire sera soumis normalement, le modal se fermera automatiquement
                // grâce à la redirection de la page
            });
        }
        
        // Autocomplétion pour les pays
        const searchDestination = document.getElementById('searchDestination');
        const countrySuggestions = document.getElementById('countrySuggestions');
        let currentRequest = null;
        let selectedIndex = -1;
        let suggestions = [];
        
        if (searchDestination && countrySuggestions) {
            // Fonction pour récupérer les suggestions
            function fetchSuggestions(query) {
                if (currentRequest) {
                    currentRequest.abort();
                }
                
                if (query.length < 2) {
                    countrySuggestions.innerHTML = '';
                    countrySuggestions.classList.remove('show');
                    return;
                }
                
                const url = '<?= APP_URL ?>/api/countries?q=' + encodeURIComponent(query);
                currentRequest = new XMLHttpRequest();
                currentRequest.open('GET', url, true);
                
                currentRequest.onload = function() {
                    if (currentRequest.status === 200) {
                        try {
                            const data = JSON.parse(currentRequest.responseText);
                            suggestions = data.countries || [];
                            displaySuggestions(suggestions);
                        } catch (e) {
                            console.error('Erreur parsing JSON:', e);
                            countrySuggestions.innerHTML = '';
                            countrySuggestions.classList.remove('show');
                        }
                    }
                };
                
                currentRequest.onerror = function() {
                    countrySuggestions.innerHTML = '';
                    countrySuggestions.classList.remove('show');
                };
                
                currentRequest.send();
            }
            
            // Fonction pour afficher les suggestions
            function displaySuggestions(countries) {
                if (countries.length === 0) {
                    countrySuggestions.innerHTML = '';
                    countrySuggestions.classList.remove('show');
                    return;
                }
                
                let html = '<ul class="list-unstyled mb-0">';
                countries.forEach((country, index) => {
                    html += `<li class="suggestion-item ${index === selectedIndex ? 'active' : ''}" data-index="${index}" data-country="${country}">
                        <i class="fa fa-map-marker-alt text-primary me-2"></i>${country}
                    </li>`;
                });
                html += '</ul>';
                
                countrySuggestions.innerHTML = html;
                countrySuggestions.classList.add('show');
                
                // Ajouter les événements de clic
                const items = countrySuggestions.querySelectorAll('.suggestion-item');
                items.forEach(item => {
                    item.addEventListener('click', function() {
                        const country = this.getAttribute('data-country');
                        searchDestination.value = country;
                        countrySuggestions.innerHTML = '';
                        countrySuggestions.classList.remove('show');
                        selectedIndex = -1;
                    });
                });
            }
            
            // Écouter les changements dans le champ de recherche
            let debounceTimer;
            searchDestination.addEventListener('input', function(e) {
                clearTimeout(debounceTimer);
                const query = e.target.value.trim();
                selectedIndex = -1;
                
                debounceTimer = setTimeout(function() {
                    fetchSuggestions(query);
                }, 300);
            });
            
            // Gérer la navigation au clavier
            searchDestination.addEventListener('keydown', function(e) {
                if (!countrySuggestions.classList.contains('show') || suggestions.length === 0) {
                    return;
                }
                
                if (e.key === 'ArrowDown') {
                    e.preventDefault();
                    selectedIndex = (selectedIndex + 1) % suggestions.length;
                    updateSelectedSuggestion();
                } else if (e.key === 'ArrowUp') {
                    e.preventDefault();
                    selectedIndex = selectedIndex <= 0 ? suggestions.length - 1 : selectedIndex - 1;
                    updateSelectedSuggestion();
                } else if (e.key === 'Enter' && selectedIndex >= 0) {
                    e.preventDefault();
                    searchDestination.value = suggestions[selectedIndex];
                    countrySuggestions.innerHTML = '';
                    countrySuggestions.classList.remove('show');
                    selectedIndex = -1;
                } else if (e.key === 'Escape') {
                    countrySuggestions.innerHTML = '';
                    countrySuggestions.classList.remove('show');
                    selectedIndex = -1;
                }
            });
            
            function updateSelectedSuggestion() {
                const items = countrySuggestions.querySelectorAll('.suggestion-item');
                items.forEach((item, index) => {
                    if (index === selectedIndex) {
                        item.classList.add('active');
                        item.scrollIntoView({ block: 'nearest', behavior: 'smooth' });
                    } else {
                        item.classList.remove('active');
                    }
                });
            }
            
            // Fermer les suggestions quand on clique ailleurs
            document.addEventListener('click', function(e) {
                if (!searchDestination.contains(e.target) && !countrySuggestions.contains(e.target)) {
                    countrySuggestions.classList.remove('show');
                }
            });
            
            // Réinitialiser quand le modal se ferme
            if (searchModal) {
                searchModal.addEventListener('hidden.bs.modal', function() {
                    countrySuggestions.innerHTML = '';
                    countrySuggestions.classList.remove('show');
                    selectedIndex = -1;
                    suggestions = [];
                });
            }
        }
    });
    </script>

