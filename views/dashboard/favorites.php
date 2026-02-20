<?php
$pageTitle = 'Mes favoris';
$pageDescription = 'Vos voyages favoris';
$currentPage = 'favorites';
require_once __DIR__ . '/../layouts/header.php';
?>

<!-- Header Start -->
<div class="container-fluid bg-breadcrumb">
    <div class="container text-center py-5" style="max-width: 900px;">
        <h3 class="text-white display-3 mb-4">Mes favoris</h3>
        <ol class="breadcrumb justify-content-center mb-0">
            <li class="breadcrumb-item"><a href="<?= APP_URL ?>/dashboard">Tableau de bord</a></li>
            <li class="breadcrumb-item active text-white">Mes favoris</li>
        </ol>    
    </div>
</div>
<!-- Header End -->

<!-- Favorites Start -->
<div class="container-fluid py-5">
    <div class="container py-5">
        <div class="bg-white rounded shadow-sm p-4">
            <h4 class="mb-4">Vos voyages favoris</h4>
            <?php if (empty($favorites)): ?>
                <div class="text-center py-5">
                    <i class="fa fa-heart fa-4x text-muted mb-3"></i>
                    <p class="text-muted">Vous n'avez pas encore de favoris</p>
                    <a href="<?= APP_URL ?>/destinations" class="btn btn-primary rounded-pill">Découvrir nos voyages</a>
                </div>
            <?php else: ?>
                <div class="row g-4">
                    <?php foreach ($favorites as $favorite): ?>
                        <div class="col-md-6 col-lg-4">
                            <div class="card h-100 shadow-sm">
                                <?php if (!empty($favorite['image_url'])): ?>
                                    <img src="<?= APP_URL ?>/<?= htmlspecialchars($favorite['image_url']) ?>" 
                                         class="card-img-top" alt="<?= htmlspecialchars($favorite['trip_title'] ?? 'Voyage') ?>" 
                                         style="height: 200px; object-fit: cover;">
                                <?php endif; ?>
                                <div class="card-body d-flex flex-column">
                                    <h5 class="card-title"><?= htmlspecialchars($favorite['trip_title'] ?? 'Voyage #' . $favorite['trip_id']) ?></h5>
                                    <?php if (!empty($favorite['destination'])): ?>
                                        <p class="card-text text-muted small mb-2">
                                            <i class="fa fa-map-marker-alt me-1"></i><?= htmlspecialchars($favorite['destination']) ?>
                                        </p>
                                    <?php endif; ?>
                                    <?php if (!empty($favorite['duration_days'])): ?>
                                        <p class="card-text text-muted small mb-2">
                                            <i class="fa fa-calendar me-1"></i><?= $favorite['duration_days'] ?> jours
                                        </p>
                                    <?php endif; ?>
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <?php if (!empty($favorite['price_from'])): ?>
                                            <span class="text-primary fw-bold">À partir de <?= number_format($favorite['price_from'], 0, ',', ' ') ?> €</span>
                                        <?php endif; ?>
                                        <?php if (!empty($favorite['rating']) && $favorite['rating'] > 0): ?>
                                            <span class="badge bg-primary">
                                                <i class="fa fa-star me-1"></i><?= number_format($favorite['rating'], 1) ?>
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                    <p class="card-text text-muted small mb-auto">
                                        <i class="fa fa-heart me-1"></i>Ajouté le <?= date('d/m/Y', strtotime($favorite['favorited_at'])) ?>
                                    </p>
                                    <div class="mt-3">
                                        <?php if (!empty($favorite['trip_slug'])): ?>
                                            <a href="<?= APP_URL ?>/destination?slug=<?= htmlspecialchars($favorite['trip_slug']) ?>" 
                                               class="btn btn-primary rounded-pill w-100">
                                                <i class="fa fa-eye me-1"></i>Voir le voyage
                                            </a>
                                        <?php else: ?>
                                            <a href="<?= APP_URL ?>/destinations" 
                                               class="btn btn-primary rounded-pill w-100">
                                                <i class="fa fa-eye me-1"></i>Voir le voyage
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<!-- Favorites End -->

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>

