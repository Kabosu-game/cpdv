<?php
$pageTitle = 'Destinations';
$pageDescription = 'Découvrez plus de 80 destinations pour vos voyages entre femmes';
$currentPage = 'destinations';
require_once __DIR__ . '/../layouts/header.php';

// Déterminer le mode d'affichage
$view_mode = $view_mode ?? 'continents';
?>

<!-- Header Start -->
<div class="container-fluid bg-breadcrumb">
    <div class="container text-center py-5" style="max-width: 900px;">
        <h3 class="text-white display-3 mb-4">Nos destinations</h3>
        <p class="text-white">Explorez le monde par continent, pays et ville</p>
        <ol class="breadcrumb justify-content-center mb-0">
            <li class="breadcrumb-item"><a href="<?= APP_URL ?>/">Accueil</a></li>
            <?php if ($view_mode === 'continents'): ?>
                <li class="breadcrumb-item active text-white">Destinations</li>
            <?php elseif ($view_mode === 'countries'): ?>
                <li class="breadcrumb-item"><a href="<?= APP_URL ?>/destinations">Destinations</a></li>
                <li class="breadcrumb-item active text-white"><?= htmlspecialchars($selected_continent ?? '') ?></li>
            <?php elseif ($view_mode === 'cities'): ?>
                <li class="breadcrumb-item"><a href="<?= APP_URL ?>/destinations">Destinations</a></li>
                <li class="breadcrumb-item"><a href="<?= APP_URL ?>/destinations?continent=<?= urlencode($selected_continent ?? '') ?>"><?= htmlspecialchars($selected_continent ?? '') ?></a></li>
                <li class="breadcrumb-item active text-white"><?= htmlspecialchars($selected_country ?? '') ?></li>
            <?php elseif ($view_mode === 'trips'): ?>
                <li class="breadcrumb-item"><a href="<?= APP_URL ?>/destinations">Destinations</a></li>
                <li class="breadcrumb-item"><a href="<?= APP_URL ?>/destinations?continent=<?= urlencode($selected_continent ?? '') ?>"><?= htmlspecialchars($selected_continent ?? '') ?></a></li>
                <li class="breadcrumb-item"><a href="<?= APP_URL ?>/destinations?continent=<?= urlencode($selected_continent ?? '') ?>&pays=<?= urlencode($selected_country ?? '') ?>"><?= htmlspecialchars($selected_country ?? '') ?></a></li>
                <li class="breadcrumb-item active text-white"><?= htmlspecialchars($selected_city ?? '') ?></li>
            <?php endif; ?>
        </ol>    
    </div>
</div>
<!-- Header End -->

<?php if ($view_mode === 'continents'): ?>
<!-- Continents Menu Start -->
<div class="container-fluid bg-gradient-primary py-5" style="background: linear-gradient(135deg, #7D61D1 0%, #9B7FE8 100%);">
    <div class="container py-5">
        <div class="mx-auto text-center mb-5" style="max-width: 900px;">
            <h5 class="section-title px-3 text-white-50 mb-3">Nos destinations</h5>
            <h1 class="mb-3 text-white fw-bold">Explorez le monde par continent</h1>
            <p class="text-white-50 fs-5 mb-0">Découvrez plus de 80 destinations à travers le globe</p>
        </div>
    </div>
</div>

<div class="container-fluid py-5 bg-light">
    <div class="container py-5">
        <div class="row g-4">
            <?php 
            $continents = [
                'AFRIQUE' => ['icon' => 'fa-globe-africa', 'color' => '#7D61D1'],
                'AMERIQUE' => ['icon' => 'fa-globe-americas', 'color' => '#7D61D1'],
                'ASIE' => ['icon' => 'fa-globe-asia', 'color' => '#7D61D1'],
                'EUROPE' => ['icon' => 'fa-globe-europe', 'color' => '#7D61D1'],
                'Les Îles' => ['icon' => 'fa-water', 'color' => '#7D61D1'],
                'Moyen Orient' => ['icon' => 'fa-mosque', 'color' => '#7D61D1'],
                'Océanie' => ['icon' => 'fa-water', 'color' => '#7D61D1']
            ];
            foreach ($geography ?? [] as $continentName => $countries): 
                $continentInfo = $continents[$continentName] ?? ['icon' => 'fa-globe', 'color' => '#7D61D1'];
                $countryCount = $countryCounts[$continentName] ?? count($countries);
            ?>
            <div class="col-lg-4 col-md-6">
                <a href="<?= APP_URL ?>/destinations?continent=<?= urlencode($continentName) ?>" class="text-decoration-none">
                    <div class="service-content-inner d-flex flex-column align-items-center bg-white border border-primary rounded p-5 text-center h-100 shadow-sm hover-shadow-lg transition">
                        <div class="service-icon p-4">
                            <i class="fa <?= $continentInfo['icon'] ?> fa-4x text-primary"></i>
                        </div>
                        <div class="service-content">
                            <h4 class="mb-3 text-primary"><?= htmlspecialchars($continentName) ?></h4>
                            <p class="mb-0 text-muted"><?= $countryCount ?> pays disponible<?= $countryCount > 1 ? 's' : '' ?></p>
                        </div>
                    </div>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
<!-- Continents Menu End -->

<?php elseif ($view_mode === 'countries'): ?>
<!-- Countries Menu Start -->
<div class="container-fluid bg-gradient-primary py-5" style="background: linear-gradient(135deg, #7D61D1 0%, #9B7FE8 100%);">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <h2 class="text-white mb-2 fw-bold">
                    <i class="fa fa-globe me-3"></i>
                    <?= htmlspecialchars($selected_continent ?? '') ?>
                </h2>
                <p class="text-white-50 mb-0 fs-5">Sélectionnez un pays pour découvrir nos voyages</p>
            </div>
            <div class="col-lg-4 text-end mt-3 mt-lg-0">
                <a href="<?= APP_URL ?>/destinations" class="btn btn-light btn-lg rounded-pill px-4">
                    <i class="fa fa-arrow-left me-2"></i>Retour aux continents
                </a>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid py-5 bg-light">
    <div class="container py-5">
        <?php if (!empty($countries)): ?>
        <div class="mb-4">
            <p class="text-muted mb-0">
                <i class="fa fa-globe me-2 text-primary"></i>
                <strong><?= count($countries) ?></strong> pays disponible<?= count($countries) > 1 ? 's' : '' ?>
            </p>
        </div>
        <div class="row g-4">
            <?php 
            // Utiliser directement la variable $countries passée par le contrôleur
            foreach ($countries as $country): 
            ?>
            <div class="col-lg-3 col-md-4 col-sm-6">
                <a href="<?= APP_URL ?>/destinations?continent=<?= urlencode($selected_continent ?? '') ?>&pays=<?= urlencode($country) ?>" class="text-decoration-none">
                    <div class="service-content-inner d-flex flex-column align-items-center bg-white border border-primary rounded-4 p-4 text-center h-100 shadow-sm hover-shadow-lg transition">
                        <div class="service-icon p-3 mb-2">
                            <i class="fa fa-map-marker-alt fa-3x text-primary"></i>
                        </div>
                        <div class="service-content">
                            <h5 class="mb-0 fw-bold"><?= htmlspecialchars($country) ?></h5>
                        </div>
                    </div>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <div class="text-center py-5">
            <i class="fa fa-map-marker-alt fa-4x text-muted mb-3"></i>
            <h4 class="text-muted">Aucun pays disponible</h4>
            <p class="text-muted">Il n'y a pas encore de pays disponibles pour ce continent.</p>
            <a href="<?= APP_URL ?>/destinations" class="btn btn-primary rounded-pill mt-3">
                <i class="fa fa-arrow-left me-2"></i>Retour aux destinations
            </a>
        </div>
        <?php endif; ?>
    </div>
</div>
<!-- Countries Menu End -->

<?php elseif ($view_mode === 'cities'): ?>
<!-- Cities Menu Start -->
<div class="container-fluid bg-light py-4">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="mb-1 text-primary">
                    <i class="fa fa-map-marker-alt me-2"></i>
                    <?= htmlspecialchars($selected_country ?? '') ?>
                </h3>
                <p class="text-muted mb-0">Sélectionnez une ville</p>
            </div>
            <a href="<?= APP_URL ?>/destinations?continent=<?= urlencode($selected_continent ?? '') ?>" class="btn btn-primary rounded-pill">
                <i class="fa fa-arrow-left me-2"></i>Retour aux pays
            </a>
        </div>
    </div>
</div>

<div class="container-fluid py-5">
    <div class="container py-5">
        <?php if (!empty($cities)): ?>
        <div class="row g-4">
            <?php foreach ($cities as $city): ?>
            <div class="col-lg-3 col-md-4 col-sm-6">
                <a href="<?= APP_URL ?>/destinations?continent=<?= urlencode($selected_continent ?? '') ?>&pays=<?= urlencode($selected_country ?? '') ?>&ville=<?= urlencode($city) ?>" class="text-decoration-none">
                    <div class="service-content-inner d-flex flex-column align-items-center bg-white border border-primary rounded p-4 text-center h-100 shadow-sm hover-shadow-lg transition">
                        <div class="service-icon p-3">
                            <i class="fa fa-city fa-3x text-primary"></i>
                        </div>
                        <div class="service-content">
                            <h5 class="mb-2"><?= htmlspecialchars($city) ?></h5>
                        </div>
                    </div>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <div class="text-center py-5">
            <i class="fa fa-info-circle fa-3x text-primary mb-3"></i>
            <h5 class="mb-3">Aucune ville spécifique</h5>
            <p class="text-muted mb-4">Les voyages sont directement associés au pays.</p>
            <a href="<?= APP_URL ?>/destinations?continent=<?= urlencode($selected_continent ?? '') ?>&pays=<?= urlencode($selected_country ?? '') ?>&ville=<?= urlencode($selected_country ?? '') ?>" class="btn btn-primary rounded-pill px-5">
                <i class="fa fa-suitcase me-2"></i>Voir les voyages pour <?= htmlspecialchars($selected_country ?? '') ?>
            </a>
        </div>
        <?php endif; ?>
    </div>
</div>
<!-- Cities Menu End -->

<?php elseif ($view_mode === 'trips'): ?>
<!-- Trips List Start -->
<div class="container-fluid bg-gradient-primary py-5" style="background: linear-gradient(135deg, #7D61D1 0%, #9B7FE8 100%);">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <?php if (!empty($search_filters)): ?>
                    <h2 class="text-white mb-2 fw-bold">
                        <i class="fa fa-search me-3"></i>
                        Résultats de votre recherche
                    </h2>
                    <p class="text-white-50 mb-0 fs-5">
                        <?php
                        $filtersText = [];
                        if (!empty($search_filters['destination'])) {
                            $filtersText[] = 'Destination: ' . htmlspecialchars($search_filters['destination']);
                        }
                        if (!empty($search_filters['collection'])) {
                            $collections = ['elaireuses' => 'Les élaireuses', 'urbaines' => 'Les urbaines', 'solaires' => 'Les solaires', 'polaires' => 'Les polaires', 'les-iles' => 'Les îles'];
                            $filtersText[] = 'Collection: ' . ($collections[$search_filters['collection']] ?? $search_filters['collection']);
                        }
                        if (!empty($search_filters['rythme'])) {
                            $rythmes = ['detente' => 'Détente', 'modere' => 'Modéré', 'dynamique' => 'Dynamique'];
                            $filtersText[] = 'Rythme: ' . ($rythmes[$search_filters['rythme']] ?? $search_filters['rythme']);
                        }
                        if (!empty($search_filters['date_from']) || !empty($search_filters['date_to'])) {
                            $dates = [];
                            if (!empty($search_filters['date_from'])) {
                                $dates[] = 'Du ' . date('d/m/Y', strtotime($search_filters['date_from']));
                            }
                            if (!empty($search_filters['date_to'])) {
                                $dates[] = 'au ' . date('d/m/Y', strtotime($search_filters['date_to']));
                            }
                            $filtersText[] = implode(' ', $dates);
                        }
                        echo !empty($filtersText) ? implode(' • ', $filtersText) : 'Voyages disponibles';
                        ?>
                    </p>
                <?php else: ?>
                    <h2 class="text-white mb-2 fw-bold">
                        <i class="fa fa-map-marker-alt me-3"></i>
                        <?= htmlspecialchars($selected_country ?? '') ?>
                    </h2>
                    <?php if (!empty($selected_continent)): ?>
                        <p class="text-white-50 mb-0 fs-5">
                            <i class="fa fa-globe me-2"></i><?= htmlspecialchars($selected_continent) ?>
                        </p>
                    <?php else: ?>
                        <p class="text-white-50 mb-0 fs-5">Voyages disponibles</p>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
            <div class="col-lg-4 text-end mt-3 mt-lg-0">
                <?php if (empty($search_filters)): ?>
                    <a href="<?= APP_URL ?>/destinations?continent=<?= urlencode($selected_continent ?? '') ?>" class="btn btn-light btn-lg rounded-pill px-4">
                        <i class="fa fa-arrow-left me-2"></i>Retour
                    </a>
                <?php else: ?>
                    <button type="button" class="btn btn-light btn-lg rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#searchModal">
                        <i class="fa fa-search me-2"></i>Modifier la recherche
                    </button>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid py-5 bg-light">
    <div class="container py-5">
        <?php if (!empty($trips)): ?>
        <div class="mb-4">
            <p class="text-muted mb-0">
                <i class="fa fa-suitcase me-2 text-primary"></i>
                <strong><?= count($trips) ?></strong> voyage<?= count($trips) > 1 ? 's' : '' ?> disponible<?= count($trips) > 1 ? 's' : '' ?>
            </p>
        </div>
        <div class="row g-4">
            <?php foreach ($trips as $trip): ?>
            <div class="col-lg-4 col-md-6">
                <div class="trip-card bg-white rounded-4 shadow-sm overflow-hidden h-100 position-relative">
                    <div class="trip-image position-relative overflow-hidden">
                        <?php 
                        // Résoudre correctement le chemin de l'image
                        $imageUrl = $trip['image_url'] ?? 'img/blog-1.jpg';
                        if (strpos($imageUrl, 'http') === 0) {
                            // URL absolue, utiliser tel quel
                        } elseif (strpos($imageUrl, '/') === 0) {
                            // Chemin root-relative, ajouter APP_URL
                            $imageUrl = APP_URL . $imageUrl;
                        } else {
                            // Chemin relatif, ajouter APP_URL avec /
                            $imageUrl = APP_URL . '/' . $imageUrl;
                        }
                        ?>
                        <img src="<?= htmlspecialchars($imageUrl) ?>" 
                             class="img-fluid w-100 trip-img" 
                             alt="<?= htmlspecialchars($trip['title']) ?>" 
                             onerror="this.src='<?= APP_URL ?>/img/blog-1.jpg'">
                        <div class="trip-overlay position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center">
                            <a href="<?= APP_URL ?>/destination?slug=<?= htmlspecialchars($trip['slug']) ?>" class="btn btn-primary btn-lg rounded-pill px-4 shadow-lg">
                                <i class="fa fa-arrow-right me-2"></i>Découvrir
                            </a>
                        </div>
                        <?php if ($trip['flight_included']): ?>
                            <div class="position-absolute top-0 end-0 m-3">
                                <span class="badge bg-success px-3 py-2 rounded-pill shadow">
                                    <i class="fa fa-plane me-1"></i>Vol Inclus
                                </span>
                            </div>
                        <?php endif; ?>
                        <?php if (!empty($trip['categories'])): ?>
                            <div class="position-absolute top-0 start-0 m-3">
                                <?php foreach (array_slice($trip['categories'], 0, 2) as $category): ?>
                                    <span class="badge bg-primary bg-opacity-90 px-3 py-2 rounded-pill shadow mb-1 d-block">
                                        <i class="fa <?= htmlspecialchars($category['icon'] ?? 'fa-tag') ?> me-1"></i>
                                        <?= htmlspecialchars($category['name']) ?>
                                    </span>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="trip-content p-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="text-muted small d-flex align-items-center">
                                <i class="fa fa-calendar-alt me-2 text-primary"></i>
                                <?php 
                                if (!empty($trip['duration_custom'])) {
                                    echo htmlspecialchars($trip['duration_custom']);
                                } else {
                                    echo $trip['duration_days'] . ' jour' . ($trip['duration_days'] > 1 ? 's' : '');
                                }
                                ?>
                            </span>
                            <?php if (!empty($trip['rating'])): ?>
                                <div class="d-flex align-items-center">
                                    <i class="fa fa-star text-warning me-1"></i>
                                    <span class="fw-bold text-dark"><?= number_format($trip['rating'], 1) ?></span>
                                </div>
                            <?php endif; ?>
                        </div>
                        <h4 class="mb-3 fw-bold">
                            <a href="<?= APP_URL ?>/destination?slug=<?= htmlspecialchars($trip['slug']) ?>" class="text-dark text-decoration-none trip-title">
                                <?= htmlspecialchars($trip['title']) ?>
                            </a>
                        </h4>
                        <?php if (!empty($trip['destination']) || !empty($trip['country'])): ?>
                            <p class="text-muted mb-3 small">
                                <i class="fa fa-map-marker-alt me-2 text-primary"></i>
                                <?= htmlspecialchars($trip['destination'] ?? $trip['country'] ?? '') ?>
                            </p>
                        <?php endif; ?>
                        <p class="mb-4 text-muted"><?= htmlspecialchars(mb_substr(strip_tags($trip['short_description'] ?? $trip['description'] ?? ''), 0, 120)) ?><?= mb_strlen($trip['short_description'] ?? $trip['description'] ?? '') > 120 ? '...' : '' ?></p>
                        <div class="d-flex justify-content-between align-items-center pt-3 border-top">
                            <div>
                                <span class="text-muted small d-block mb-1">À partir de</span>
                                <span class="text-primary fw-bold fs-4"><?= number_format($trip['price_from'], 0, ',', ' ') ?> €</span>
                            </div>
                            <a href="<?= APP_URL ?>/destination?slug=<?= htmlspecialchars($trip['slug']) ?>" class="btn btn-primary rounded-pill px-4">
                                Voir le voyage
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <div class="text-center py-5">
            <i class="fa fa-map-marker-alt fa-4x text-muted mb-3"></i>
            <h4 class="text-muted">Aucun voyage disponible</h4>
            <p class="text-muted">Il n'y a pas encore de voyages disponibles pour cette destination.</p>
            <a href="<?= APP_URL ?>/destinations" class="btn btn-primary rounded-pill mt-3">
                <i class="fa fa-arrow-left me-2"></i>Retour aux destinations
            </a>
        </div>
        <?php endif; ?>
    </div>
</div>
<!-- Trips List End -->
<?php endif; ?>

<style>
/* Styles pour les cartes de voyages */
.trip-card {
    transition: all 0.3s ease;
    border: 1px solid rgba(125, 97, 209, 0.1);
}

.trip-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 1rem 3rem rgba(125, 97, 209, 0.25) !important;
}

.trip-image {
    height: 280px;
    overflow: hidden;
    background: linear-gradient(135deg, #7D61D1 0%, #9B7FE8 100%);
}

.trip-img {
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s ease;
}

.trip-card:hover .trip-img {
    transform: scale(1.1);
}

.trip-overlay {
    background: rgba(125, 97, 209, 0.85);
    opacity: 0;
    transition: opacity 0.3s ease;
}

.trip-card:hover .trip-overlay {
    opacity: 1;
}

.trip-title {
    transition: color 0.3s ease;
}

.trip-card:hover .trip-title {
    color: #7D61D1 !important;
}

/* Styles pour les sections */
.bg-gradient-primary {
    background: linear-gradient(135deg, #7D61D1 0%, #9B7FE8 100%);
}

/* Styles pour les cartes de continents/pays */
.hover-shadow-lg:hover {
    box-shadow: 0 1rem 3rem rgba(125, 97, 209, 0.175) !important;
    transform: translateY(-5px);
    transition: all 0.3s ease;
}

.transition {
    transition: all 0.3s ease;
}

/* Amélioration des badges */
.badge {
    font-weight: 500;
    letter-spacing: 0.5px;
}

/* Responsive */
@media (max-width: 768px) {
    .trip-image {
        height: 220px;
    }
    
    .trip-content {
        padding: 1.5rem !important;
    }
}
</style>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
