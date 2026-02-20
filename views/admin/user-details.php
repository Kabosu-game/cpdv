<?php
$pageTitle = 'Détails utilisateur - ' . htmlspecialchars($userDetails['first_name'] . ' ' . $userDetails['last_name']);
$currentPage = 'admin-users';
require_once __DIR__ . '/layouts/header.php';
?>

<div class="container-fluid p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2>Détails de l'utilisateur</h2>
            <p class="text-muted mb-0"><?= htmlspecialchars($userDetails['first_name'] . ' ' . $userDetails['last_name']) ?></p>
        </div>
        <a href="<?= APP_URL ?>/admin/users" class="btn btn-outline-secondary">
            <i class="fa fa-arrow-left me-1"></i>Retour à la liste
        </a>
    </div>

    <div class="row">
        <!-- Informations personnelles -->
        <div class="col-lg-8">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0"><i class="fa fa-user text-primary me-2"></i>Informations personnelles</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small">Nom complet</label>
                            <p class="mb-0 fw-bold"><?= htmlspecialchars($userDetails['first_name'] . ' ' . $userDetails['last_name']) ?></p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small">Email</label>
                            <p class="mb-0"><?= htmlspecialchars($userDetails['email']) ?></p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small">Téléphone</label>
                            <p class="mb-0"><?= htmlspecialchars($userDetails['phone'] ?? '-') ?></p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small">Date de naissance</label>
                            <p class="mb-0"><?= $userDetails['birth_date'] ? date('d/m/Y', strtotime($userDetails['birth_date'])) : '-' ?></p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small">Ville</label>
                            <p class="mb-0"><?= htmlspecialchars($userDetails['city'] ?? '-') ?></p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small">Pays</label>
                            <p class="mb-0"><?= htmlspecialchars($userDetails['country'] ?? 'France') ?></p>
                        </div>
                        <?php if (!empty($userDetails['bio'])): ?>
                            <div class="col-12 mb-3">
                                <label class="text-muted small">Biographie</label>
                                <p class="mb-0"><?= nl2br(htmlspecialchars($userDetails['bio'])) ?></p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Réservations récentes -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fa fa-calendar-check text-primary me-2"></i>Réservations récentes</h5>
                    <a href="<?= APP_URL ?>/admin/reservations?user_id=<?= $userDetails['id'] ?>" class="btn btn-sm btn-outline-primary">Voir tout</a>
                </div>
                <div class="card-body">
                    <?php if (empty($recentReservations)): ?>
                        <p class="text-muted text-center py-3">Aucune réservation</p>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Voyage</th>
                                        <th>Date</th>
                                        <th>Montant</th>
                                        <th>Statut</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recentReservations as $reservation): ?>
                                        <tr>
                                            <td>#<?= $reservation['id'] ?></td>
                                            <td><?= htmlspecialchars($reservation['trip_title'] ?? 'N/A') ?></td>
                                            <td><?= date('d/m/Y', strtotime($reservation['created_at'])) ?></td>
                                            <td><?= number_format($reservation['total_price'], 2, ',', ' ') ?> €</td>
                                            <td>
                                                <span class="badge bg-<?= $reservation['status'] === 'confirmed' ? 'success' : ($reservation['status'] === 'pending' ? 'warning' : 'secondary') ?>">
                                                    <?= ucfirst($reservation['status']) ?>
                                                </span>
                                            </td>
                                            <td>
                                                <a href="<?= APP_URL ?>/reservation-details?id=<?= $reservation['id'] ?>" class="btn btn-sm btn-outline-primary">
                                                    <i class="fa fa-eye"></i>
                                                </a>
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

        <!-- Statistiques et statut -->
        <div class="col-lg-4">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0"><i class="fa fa-chart-bar text-primary me-2"></i>Statistiques</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="text-muted">Réservations</span>
                            <span class="fw-bold"><?= $stats['reservations_count'] ?></span>
                        </div>
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar bg-primary" style="width: <?= min(100, ($stats['reservations_count'] / 10) * 100) ?>%"></div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="text-muted">Favoris</span>
                            <span class="fw-bold"><?= $stats['favorites_count'] ?></span>
                        </div>
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar bg-success" style="width: <?= min(100, ($stats['favorites_count'] / 10) * 100) ?>%"></div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="text-muted">Discussions</span>
                            <span class="fw-bold"><?= $stats['discussions_count'] ?></span>
                        </div>
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar bg-primary" style="width: <?= min(100, ($stats['discussions_count'] / 10) * 100) ?>%"></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0"><i class="fa fa-info-circle text-primary me-2"></i>Statut du compte</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="text-muted small">Statut</label>
                        <p class="mb-0">
                            <span class="badge bg-<?= $userDetails['is_active'] ? 'success' : 'danger' ?>">
                                <?= $userDetails['is_active'] ? 'Actif' : 'Inactif' ?>
                            </span>
                        </p>
                    </div>
                    <div class="mb-3">
                        <label class="text-muted small">Email vérifié</label>
                        <p class="mb-0">
                            <span class="badge bg-<?= $userDetails['email_verified'] ? 'success' : 'warning' ?>">
                                <?= $userDetails['email_verified'] ? 'Vérifié' : 'Non vérifié' ?>
                            </span>
                        </p>
                    </div>
                    <div class="mb-3">
                        <label class="text-muted small">Rôle</label>
                        <p class="mb-0">
                            <span class="badge bg-<?= ($userDetails['role'] ?? 'user') === 'admin' ? 'danger' : 'primary' ?>">
                                <?= ucfirst($userDetails['role'] ?? 'user') ?>
                            </span>
                        </p>
                    </div>
                    <div class="mb-3">
                        <label class="text-muted small">Inscrit le</label>
                        <p class="mb-0"><?= date('d/m/Y à H:i', strtotime($userDetails['created_at'])) ?></p>
                    </div>
                    <?php if ($userDetails['updated_at'] && $userDetails['updated_at'] !== $userDetails['created_at']): ?>
                        <div class="mb-3">
                            <label class="text-muted small">Dernière mise à jour</label>
                            <p class="mb-0"><?= date('d/m/Y à H:i', strtotime($userDetails['updated_at'])) ?></p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/layouts/footer.php'; ?>

