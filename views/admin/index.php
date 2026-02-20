<?php
$pageTitle = 'Tableau de bord';
$currentPage = 'admin-dashboard';
require_once __DIR__ . '/layouts/header.php';
?>

<div class="container-fluid p-4">
    <h2 class="mb-4">Tableau de bord</h2>

    <!-- Statistiques -->
    <div class="row g-4 mb-4">
        <div class="col-md-6 col-lg-3">
            <div class="card stat-card bg-primary text-white shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-white-50 mb-2">Utilisateurs</h6>
                            <h2 class="mb-0"><?= number_format($stats['total_users'], 0, ',', ' ') ?></h2>
                        </div>
                        <i class="fa fa-users fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="card stat-card bg-success text-white shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-white-50 mb-2">Voyages</h6>
                            <h2 class="mb-0"><?= number_format($stats['total_trips'], 0, ',', ' ') ?></h2>
                        </div>
                        <i class="fa fa-map-marked-alt fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="card stat-card bg-primary text-white shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-white-50 mb-2">Réservations</h6>
                            <h2 class="mb-0"><?= number_format($stats['total_reservations'], 0, ',', ' ') ?></h2>
                        </div>
                        <i class="fa fa-calendar-check fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="card stat-card bg-warning text-white shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-white-50 mb-2">En attente</h6>
                            <h2 class="mb-0"><?= number_format($stats['pending_reservations'], 0, ',', ' ') ?></h2>
                        </div>
                        <i class="fa fa-clock fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Revenus -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title mb-3">
                        <i class="fa fa-euro-sign text-primary me-2"></i>Revenus totaux
                    </h5>
                    <h2 class="text-primary mb-0"><?= number_format($stats['total_revenue'], 2, ',', ' ') ?> €</h2>
                    <p class="text-muted mb-0 small">Total des réservations payées</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Dernières réservations -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Dernières réservations</h5>
                    <a href="<?= APP_URL ?>/admin/reservations" class="btn btn-sm btn-primary">Voir tout</a>
                </div>
                <div class="card-body">
                    <?php if (empty($stats['recent_reservations'])): ?>
                        <p class="text-muted text-center py-4">Aucune réservation</p>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Voyage</th>
                                        <th>Client</th>
                                        <th>Date</th>
                                        <th>Montant</th>
                                        <th>Statut</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($stats['recent_reservations'] as $reservation): ?>
                                        <tr>
                                            <td>#<?= $reservation['id'] ?></td>
                                            <td><?= htmlspecialchars($reservation['trip_title'] ?? 'N/A') ?></td>
                                            <td><?= htmlspecialchars($reservation['first_name'] . ' ' . $reservation['last_name']) ?></td>
                                            <td><?= date('d/m/Y', strtotime($reservation['created_at'])) ?></td>
                                            <td><?= number_format($reservation['total_price'], 2, ',', ' ') ?> €</td>
                                            <td>
                                                <span class="badge bg-<?= $reservation['status'] === 'confirmed' ? 'success' : ($reservation['status'] === 'pending' ? 'warning' : 'secondary') ?>">
                                                    <?= ucfirst($reservation['status']) ?>
                                                </span>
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

<?php require_once __DIR__ . '/layouts/footer.php'; ?>

