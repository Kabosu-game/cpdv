<?php
$pageTitle = 'Tableau de bord';
$pageDescription = 'Votre espace personnel Copines de Voyage';
$currentPage = 'dashboard';
require_once __DIR__ . '/../layouts/header.php';
?>

<!-- Header Start -->
<div class="container-fluid bg-breadcrumb">
    <div class="container text-center py-5" style="max-width: 900px;">
        <h3 class="text-white display-3 mb-4">Mon espace</h3>
        <p class="text-white">Bienvenue <?= htmlspecialchars($user['first_name']) ?> !</p>
    </div>
</div>
<!-- Header End -->

<!-- Dashboard Start -->
<div class="container-fluid py-5">
    <div class="container py-5">
        <?php if ($success = Session::flash('success')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i><?= htmlspecialchars($success) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Stats Cards -->
        <div class="row g-4 mb-5">
            <div class="col-lg-3 col-md-6">
                <div class="bg-white rounded shadow-sm p-4 text-center h-100">
                    <i class="fa fa-suitcase fa-3x text-primary mb-3"></i>
                    <h3 class="text-primary mb-2"><?= $stats['reservations'] ?></h3>
                    <p class="mb-0">Réservations</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="bg-white rounded shadow-sm p-4 text-center h-100">
                    <i class="fa fa-heart fa-3x text-primary mb-3"></i>
                    <h3 class="text-primary mb-2"><?= $stats['favorites'] ?></h3>
                    <p class="mb-0">Favoris</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="bg-white rounded shadow-sm p-4 text-center h-100">
                    <i class="fa fa-comments fa-3x text-primary mb-3"></i>
                    <h3 class="text-primary mb-2"><?= $stats['discussions'] ?></h3>
                    <p class="mb-0">Discussions</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="bg-white rounded shadow-sm p-4 text-center h-100">
                    <i class="fa fa-calendar-check fa-3x text-primary mb-3"></i>
                    <h3 class="text-primary mb-2"><?= $stats['upcoming_trips'] ?></h3>
                    <p class="mb-0">Voyages à venir</p>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="row g-4 mb-5">
            <div class="col-12">
                <div class="bg-white rounded shadow-sm p-4">
                    <h4 class="mb-4">Actions rapides</h4>
                    <div class="row g-3">
                        <div class="col-md-3 col-sm-6">
                            <a href="<?= APP_URL ?>/destinations" class="btn btn-outline-primary w-100 py-3 rounded-pill">
                                <i class="fa fa-search me-2"></i>Découvrir les voyages
                            </a>
                        </div>
                        <div class="col-md-3 col-sm-6">
                            <a href="<?= APP_URL ?>/mon-profil" class="btn btn-outline-primary w-100 py-3 rounded-pill">
                                <i class="fa fa-user me-2"></i>Mon profil
                            </a>
                        </div>
                        <div class="col-md-3 col-sm-6">
                            <a href="<?= APP_URL ?>/mes-favoris" class="btn btn-outline-primary w-100 py-3 rounded-pill">
                                <i class="fa fa-heart me-2"></i>Mes favoris
                            </a>
                        </div>
                        <div class="col-md-3 col-sm-6">
                            <a href="<?= APP_URL ?>/mes-discussions" class="btn btn-outline-primary w-100 py-3 rounded-pill">
                                <i class="fa fa-comments me-2"></i>Mes discussions
                            </a>
                        </div>
                        <div class="col-md-3 col-sm-6">
                            <a href="<?= APP_URL ?>/mes-alertes" class="btn btn-outline-primary w-100 py-3 rounded-pill">
                                <i class="fa fa-bell me-2"></i>Mes alertes
                            </a>
                        </div>
                        <div class="col-md-3 col-sm-6">
                            <a href="<?= APP_URL ?>/mes-avoirs" class="btn btn-outline-primary w-100 py-3 rounded-pill">
                                <i class="fa fa-wallet me-2"></i>Mes avoirs
                            </a>
                        </div>
                        <div class="col-md-3 col-sm-6">
                            <a href="<?= APP_URL ?>/mes-cartes-cadeaux" class="btn btn-outline-primary w-100 py-3 rounded-pill">
                                <i class="fa fa-gift me-2"></i>Mes cartes cadeaux
                            </a>
                        </div>
                        <div class="col-md-3 col-sm-6">
                            <a href="<?= APP_URL ?>/inviter-mes-amies" class="btn btn-outline-primary w-100 py-3 rounded-pill">
                                <i class="fa fa-user-plus me-2"></i>Inviter mes amies
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Reservations -->
        <div class="row">
            <div class="col-12">
                <div class="bg-white rounded shadow-sm p-4">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h4 class="mb-0">Mes dernières réservations</h4>
                        <a href="<?= APP_URL ?>/mes-reservations" class="btn btn-primary rounded-pill">Voir tout</a>
                    </div>
                    <?php if (empty($recent_reservations)): ?>
                        <div class="text-center py-5">
                            <i class="fa fa-suitcase fa-4x text-muted mb-3"></i>
                            <p class="text-muted">Vous n'avez pas encore de réservations</p>
                            <a href="<?= APP_URL ?>/destinations" class="btn btn-primary rounded-pill">Découvrir nos voyages</a>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Voyage</th>
                                        <th>Date</th>
                                        <th>Statut</th>
                                        <th>Prix</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recent_reservations as $reservation): ?>
                                        <tr>
                                            <td>Voyage #<?= $reservation['trip_id'] ?></td>
                                            <td><?= date('d/m/Y', strtotime($reservation['reservation_date'])) ?></td>
                                            <td>
                                                <span class="badge bg-<?= $reservation['status'] === 'confirmed' ? 'success' : ($reservation['status'] === 'pending' ? 'warning' : 'danger') ?>">
                                                    <?= ucfirst($reservation['status']) ?>
                                                </span>
                                            </td>
                                            <td><?= number_format($reservation['total_price'], 2, ',', ' ') ?> €</td>
                                            <td>
                                                <a href="<?= APP_URL ?>/mes-reservations" class="btn btn-sm btn-outline-primary">Voir</a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Dashboard End -->

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>

