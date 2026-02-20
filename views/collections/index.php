<?php
$pageTitle = 'Collections';
$pageDescription = 'Découvrez nos collections de voyages : Les élaireuses, Les urbaines, Les solaires, Les polaires';
$currentPage = 'collections';
require_once __DIR__ . '/../layouts/header.php';

// Déterminer le mode d'affichage
$view_mode = $view_mode ?? 'list';
?>

<!-- Header Start -->
<div class="container-fluid bg-breadcrumb">
    <div class="container text-center py-5" style="max-width: 900px;">
        <h3 class="text-white display-3 mb-4">Nos collections</h3>
        <p class="text-white">Découvrez nos voyages organisés par style</p>
        <ol class="breadcrumb justify-content-center mb-0">
            <li class="breadcrumb-item"><a href="<?= APP_URL ?>/">Accueil</a></li>
            <?php if ($view_mode === 'list'): ?>
                <li class="breadcrumb-item active text-white">Collections</li>
            <?php elseif ($view_mode === 'trips'): ?>
                <li class="breadcrumb-item"><a href="<?= APP_URL ?>/collections">Collections</a></li>
                <li class="breadcrumb-item active text-white"><?= htmlspecialchars($collection['name'] ?? '') ?></li>
            <?php endif; ?>
        </ol>    
    </div>
</div>
<!-- Header End -->

<?php if ($view_mode === 'list'): ?>
<!-- Collections List Start -->
<div class="container-fluid bg-gradient-primary py-5" style="background: linear-gradient(135deg, #7D61D1 0%, #9B7FE8 100%);">
    <div class="container py-5">
        <div class="mx-auto text-center mb-5" style="max-width: 900px;">
            <h5 class="section-title px-3 text-white-50 mb-3">Nos collections</h5>
            <h1 class="mb-3 text-white fw-bold">Voyagez selon votre style</h1>
            <p class="text-white-50 fs-5 mb-0">Découvrez nos voyages organisés par style de voyage</p>
        </div>
    </div>
</div>

<div class="container-fluid py-5 bg-light">
    <div class="container py-5">
        <div class="row g-4">
            <?php 
            foreach ($collections ?? [] as $collectionName => $data): 
            ?>
            <div class="col-lg-4 col-md-6">
                <a href="<?= APP_URL ?>/collections?collection=<?= urlencode($data['slug']) ?>" class="text-decoration-none">
                    <div class="service-content-inner d-flex flex-column align-items-center bg-white border border-primary rounded-4 p-5 text-center h-100 shadow-sm hover-shadow-lg transition position-relative overflow-hidden">
                        <?php if (!empty($data['image'])): ?>
                            <div class="position-absolute top-0 start-0 w-100 h-100" style="opacity: 0.05; background: url('<?= APP_URL ?>/img/<?= htmlspecialchars($data['image']) ?>') center/cover; background-size: cover;"></div>
                        <?php endif; ?>
                        <div class="service-icon p-4 position-relative mb-3">
                            <i class="fa <?= htmlspecialchars($data['icon'] ?? 'fa-images') ?> fa-4x text-primary"></i>
                        </div>
                        <div class="service-content position-relative">
                            <h4 class="mb-3 text-primary fw-bold"><?= htmlspecialchars($collectionName) ?></h4>
                            <p class="mb-0 text-muted"><?= htmlspecialchars($data['description']) ?></p>
                        </div>
                    </div>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
<!-- Collections List End -->

<?php elseif ($view_mode === 'trips'): ?>
<!-- Trips List Start -->
<div class="container-fluid bg-gradient-primary py-5" style="background: linear-gradient(135deg, #7D61D1 0%, #9B7FE8 100%);">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <h2 class="text-white mb-2 fw-bold">
                    <i class="fa <?= htmlspecialchars($collection['icon'] ?? 'fa-images') ?> me-3"></i>
                    <?= htmlspecialchars($collection['name'] ?? '') ?>
                </h2>
                <p class="text-white-50 mb-0 fs-5"><?= htmlspecialchars($collection['description'] ?? '') ?></p>
            </div>
            <div class="col-lg-4 text-end mt-3 mt-lg-0">
                <a href="<?= APP_URL ?>/collections" class="btn btn-light btn-lg rounded-pill px-4">
                    <i class="fa fa-arrow-left me-2"></i>Retour aux collections
                </a>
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
            <?php 
            // Récupérer les catégories pour chaque voyage
            require_once __DIR__ . '/../../app/Database.php';
            $db = Database::getInstance()->getConnection();
            foreach ($trips as $trip): 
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
        </div>
        <?php else: ?>
        <div class="text-center py-5">
            <i class="fa fa-images fa-4x text-muted mb-3"></i>
            <h4 class="text-muted">Aucun voyage disponible</h4>
            <p class="text-muted">Il n'y a pas encore de voyages disponibles pour cette collection.</p>
            <a href="<?= APP_URL ?>/collections" class="btn btn-primary rounded-pill mt-3">
                <i class="fa fa-arrow-left me-2"></i>Retour aux collections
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

/* Styles pour les cartes de collections */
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

