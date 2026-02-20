<?php
// Les données sont déjà passées depuis le contrôleur

$pageTitle = 'Copines de Voyage - Voyages entre femmes en petits groupes';
$pageDescription = 'Copines de Voyage - Trouvez le voyage de vos rêves. Voyages en petits groupes 100% féminins avec guides francophones.';
$currentPage = 'home';
require_once __DIR__ . '/../layouts/header.php';
?>

<!-- Hero Image Start -->
<div class="container-fluid p-0 hero-section" style="width: 100%; max-width: 100%; padding: 0; margin: 0; margin-top: 0 !important; padding-top: 0 !important; position: static;">
    <img src="<?= APP_URL ?>/img/10_ANS_e115c6ddef.jpg" class="img-fluid w-100 hero-image" alt="Copines de Voyage - 10 ans" style="min-height: 70vh; height: 70vh; object-fit: cover; object-position: center center; width: 100%; max-width: 100%; display: block; position: relative; z-index: 0;">
</div>
<!-- Hero Image End -->

<!-- Video Section Start -->
<div class="container-fluid" style="background: #000; padding: 0; margin: 0;">
    <div class="container-fluid px-0">
        <div class="video-wrapper w-100" style="background: #000;">
            <video 
                class="w-100" 
                controls
                loop 
                playsinline
                style="display: block; min-height: 80vh; height: 80vh; object-fit: cover;"
            >
                <source src="<?= APP_URL ?>/img/VIDEO_DESKTOP_160276365a.mp4" type="video/mp4">
                Votre navigateur ne supporte pas la lecture de vidéos.
            </video>
        </div>
    </div>
</div>
<!-- Video Section End -->

<!-- Concept Start -->
<div class="container-fluid about py-5" id="concept">
    <div class="container py-5">
        <div class="row g-5 align-items-center">
            <div class="col-lg-5">
                <div class="h-100">
                    <img src="<?= APP_URL ?>/img/DSC_08630_aca4eb6d33.jpg" class="img-fluid w-100 h-100" alt="Voyages entre femmes" style="border-radius: 10px;">
                </div>
            </div>
            <div class="col-lg-7" style="background: linear-gradient(rgba(255, 255, 255, .8), rgba(255, 255, 255, .8)), url(<?= APP_URL ?>/img/about-img-1.png);">
                <h5 class="section-about-title pe-3">Notre concept</h5>
                <h1 class="mb-4">Une agence de voyages <span class="text-primary">unique</span></h1>
                <p class="mb-4">Copines de Voyage est une agence spécialisée dans les voyages entre femmes. Nous proposons des voyages en petits groupes pour favoriser la convivialité, les échanges et créer des liens durables.</p>
                <p class="mb-4">Avec plus de 40 000 voyageuses déjà parties et une communauté de plus d'un million de membres, nous vous offrons la possibilité de voyager seule tout en rejoignant un groupe de femmes partageant les mêmes aspirations.</p>
                <div class="row gy-3 gx-4 mb-4">
                    <div class="col-sm-6">
                        <div class="d-flex align-items-center">
                            <i class="fa fa-users fa-2x text-primary me-3"></i>
                            <div>
                                <h6 class="mb-1">Des voyages en petits groupes</h6>
                                <p class="mb-0 small">De 3 à 12 personnes maximum</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="d-flex align-items-center">
                            <i class="fa fa-heart fa-2x text-primary me-3"></i>
                            <div>
                                <h6 class="mb-1">Une offre 100% féminine</h6>
                                <p class="mb-0 small">Voyages exclusivement entre femmes</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="d-flex align-items-center">
                            <i class="fa fa-comments fa-2x text-primary me-3"></i>
                            <div>
                                <h6 class="mb-1">Guide ou contact francophone</h6>
                                <p class="mb-0 small">Accompagnement en français sur place</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="d-flex align-items-center">
                            <i class="fa fa-comment-dots fa-2x text-primary me-3"></i>
                            <div>
                                <h6 class="mb-1">Échangez avant de réserver</h6>
                                <p class="mb-0 small">Discutez avec vos futures copines</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="d-flex align-items-center mb-4">
                    <div class="me-4">
                        <h2 class="text-primary mb-0">4.7</h2>
                        <p class="mb-0 small">Note moyenne</p>
                    </div>
                    <div>
                        <h2 class="text-primary mb-0">40 000+</h2>
                        <p class="mb-0 small">Voyageuses parties</p>
                    </div>
                </div>
                <a class="btn btn-primary rounded-pill py-3 px-5 mt-2" href="<?= APP_URL ?>/destinations">Découvrir notre concept</a>
            </div>
        </div>
    </div>
</div>
<!-- Concept End -->

<!-- Collections Start -->
<div class="container-fluid bg-light service py-5" id="destinations">
    <div class="container py-5">
        <div class="mx-auto text-center mb-5" style="max-width: 900px;">
            <h5 class="section-title px-3">Nos collections</h5>
            <h1 class="mb-0">Explorez nos destinations</h1>
            <p class="mb-0 mt-3">Découvrez plus de 80 destinations soigneusement sélectionnées pour toutes vos envies d'évasion</p>
        </div>
        <div class="row g-4">
            <?php foreach ($categories as $category): ?>
                <div class="col-lg-3 col-md-6">
                    <a href="<?= APP_URL ?>/destinations?categorie=<?= htmlspecialchars($category['slug'] ?? '') ?>" class="text-decoration-none">
                        <div class="service-content-inner d-flex flex-column align-items-center bg-white border border-primary rounded p-4 text-center h-100">
                            <div class="service-icon p-4">
                                <?php if (!empty($category['icon'])): ?>
                                    <i class="fa <?= htmlspecialchars($category['icon']) ?> fa-4x text-primary"></i>
                                <?php endif; ?>
                            </div>
                            <div class="service-content">
                                <h5 class="mb-3"><?= htmlspecialchars($category['name'] ?? '') ?></h5>
                                <?php if (!empty($category['description'])): ?>
                                    <p class="mb-0"><?= htmlspecialchars($category['description'] ?? '') ?></p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="col-12 mt-5">
            <div class="text-center">
                <a class="btn btn-primary rounded-pill py-3 px-5 mt-2" href="<?= APP_URL ?>/destinations">Voir toutes les destinations</a>
            </div>
        </div>
    </div>
</div>
<!-- Collections End -->

<!-- Best Sellers Start -->
<div class="container-fluid blog py-5">
    <div class="container py-5">
        <div class="mx-auto text-center mb-5" style="max-width: 900px;">
            <h5 class="section-title px-3">Nos best-sellers</h5>
            <h1 class="mb-4">Les voyages les plus appréciés</h1>
            <p class="mb-0">Découvrez les destinations préférées de nos voyageuses, avec des milliers de participantes satisfaites.
            </p>
        </div>
        <div class="row g-4 justify-content-center">
            <?php if (empty($best_sellers)): ?>
                <div class="col-12 text-center">
                    <p class="text-muted">Aucun voyage disponible pour le moment</p>
                    <p class="text-muted small">Debug: best_sellers est vide</p>
                </div>
            <?php else: ?>
                <?php 
                require_once __DIR__ . '/../../app/Models/Trip.php';
                $tripModel = new Trip();
                foreach ($best_sellers as $trip): 
                    $tripCategories = $tripModel->getCategories($trip['id']);
                ?>
                    <div class="col-lg-4 col-md-6">
                        <div class="trip-card bg-white rounded-4 shadow-sm overflow-hidden h-100 position-relative">
                            <div class="trip-image position-relative overflow-hidden">
                                <?php 
                                $imageUrl = $trip['image_url'] ?? 'img/blog-1.jpg';
                                if (strpos($imageUrl, 'http') === 0) {
                                    // URL absolue
                                } elseif (strpos($imageUrl, '/') === 0) {
                                    $imageUrl = APP_URL . $imageUrl;
                                } else {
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
                                <?php if (!empty($tripCategories)): ?>
                                    <div class="position-absolute top-0 start-0 m-3">
                                        <?php foreach (array_slice($tripCategories, 0, 2) as $category): ?>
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
            <?php endif; ?>
        </div>
        <div class="text-center mt-5">
            <a class="btn btn-primary rounded-pill py-3 px-5" href="<?= APP_URL ?>/destinations">Voir tous nos voyages</a>
        </div>
    </div>
</div>
<!-- Best Sellers End -->

<!-- Testimonials Carousel Start -->
<?php require_once __DIR__ . '/../components/testimonials.php'; ?>
<!-- Testimonials Carousel End -->

<!-- Recent Bookings Start -->
<div class="container-fluid blog py-5">
    <div class="container py-5">
        <div class="mx-auto text-center mb-5" style="max-width: 900px;">
            <h5 class="section-title px-3">Derniers voyages réservés</h5>
            <h1 class="mb-4">Les dernières réservations</h1>
            <p class="mb-0">Découvrez les voyages qui viennent d'être réservés par nos voyageuses.
            </p>
        </div>
        <div class="row g-4 justify-content-center">
            <?php if (empty($recent_reservations)): ?>
                <div class="col-12 text-center">
                    <p class="text-muted">Aucune réservation récente</p>
                    <p class="text-muted small">Debug: recent_reservations est vide</p>
                </div>
            <?php else: ?>
                <?php 
                require_once __DIR__ . '/../../app/Database.php';
                $db = Database::getInstance()->getConnection();
                foreach (array_slice($recent_reservations, 0, 3) as $trip): 
                    // Récupérer les catégories
                    $stmt = $db->prepare("
                        SELECT c.name, c.slug, c.icon
                        FROM categories c
                        INNER JOIN trip_categories tc ON c.id = tc.category_id
                        WHERE tc.trip_id = ?
                        ORDER BY c.name
                    ");
                    $stmt->execute([$trip['id']]);
                    $tripCategories = $stmt->fetchAll(PDO::FETCH_ASSOC);
                ?>
                    <div class="col-lg-4 col-md-6">
                        <div class="trip-card bg-white rounded-4 shadow-sm overflow-hidden h-100 position-relative">
                            <div class="trip-image position-relative overflow-hidden">
                                <?php 
                                $imageUrl = $trip['image_url'] ?? 'img/blog-1.jpg';
                                if (strpos($imageUrl, 'http') === 0) {
                                    // URL absolue
                                } elseif (strpos($imageUrl, '/') === 0) {
                                    $imageUrl = APP_URL . $imageUrl;
                                } else {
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
                                <?php if (!empty($tripCategories)): ?>
                                    <div class="position-absolute top-0 start-0 m-3">
                                        <?php foreach (array_slice($tripCategories, 0, 2) as $category): ?>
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
            <?php endif; ?>
        </div>
        <div class="text-center mt-5">
            <p class="mb-3">Plus de 100 voyages vous attendent !</p>
            <a class="btn btn-primary rounded-pill py-3 px-5" href="<?= APP_URL ?>/destinations">Voir tous nos voyages</a>
        </div>
    </div>
</div>
<!-- Recent Bookings End -->

<!-- FAQ Start -->
<?php require_once __DIR__ . '/../components/faq.php'; ?>
<!-- FAQ End -->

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

.badge {
    font-weight: 500;
    letter-spacing: 0.5px;
}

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

