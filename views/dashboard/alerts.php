<?php
$pageTitle = 'Mes alertes';
$pageDescription = 'Gérez vos alertes de voyages';
$currentPage = 'dashboard';
require_once __DIR__ . '/../layouts/header.php';
?>

<!-- Header Start -->
<div class="container-fluid bg-breadcrumb">
    <div class="container text-center py-5" style="max-width: 900px;">
        <h3 class="text-white display-3 mb-4">Mes alertes</h3>
        <p class="text-white">Soyez informé des nouveaux voyages qui vous intéressent</p>
    </div>
</div>
<!-- Header End -->

<!-- Alerts Start -->
<div class="container-fluid py-5">
    <div class="container py-5">
        <?php if ($success = Session::flash('success')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i><?= htmlspecialchars($success) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if ($error = Session::flash('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i><?= htmlspecialchars($error) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="row">
            <div class="col-lg-8">
                <div class="bg-white rounded shadow-sm p-4 mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h4 class="mb-0">Mes alertes actives</h4>
                        <button class="btn btn-primary rounded-pill" data-bs-toggle="modal" data-bs-target="#createAlertModal">
                            <i class="fa fa-plus me-2"></i>Créer une alerte
                        </button>
                    </div>

                    <?php if (empty($alerts)): ?>
                        <div class="text-center py-5">
                            <i class="fa fa-bell fa-4x text-muted mb-3"></i>
                            <p class="text-muted">Vous n'avez pas encore d'alertes</p>
                            <button class="btn btn-primary rounded-pill" data-bs-toggle="modal" data-bs-target="#createAlertModal">
                                Créer ma première alerte
                            </button>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Destination</th>
                                        <th>Voyage</th>
                                        <th>Prix max</th>
                                        <th>Date départ</th>
                                        <th>Statut</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($alerts as $alert): ?>
                                        <tr>
                                            <td><?= htmlspecialchars($alert['destination'] ?? '-') ?></td>
                                            <td><?= htmlspecialchars($alert['trip_title'] ?? 'Tous les voyages') ?></td>
                                            <td><?= $alert['price_max'] ? number_format($alert['price_max'], 2, ',', ' ') . ' €' : '-' ?></td>
                                            <td><?= $alert['departure_date'] ? date('d/m/Y', strtotime($alert['departure_date'])) : '-' ?></td>
                                            <td>
                                                <span class="badge bg-<?= $alert['is_active'] ? 'success' : 'secondary' ?>">
                                                    <?= $alert['is_active'] ? 'Active' : 'Inactive' ?>
                                                </span>
                                            </td>
                                            <td>
                                                <form method="POST" style="display: inline;">
                                                    <input type="hidden" name="action" value="toggle">
                                                    <input type="hidden" name="alert_id" value="<?= $alert['id'] ?>">
                                                    <button type="submit" class="btn btn-sm btn-outline-primary">
                                                        <?= $alert['is_active'] ? 'Désactiver' : 'Activer' ?>
                                                    </button>
                                                </form>
                                                <form method="POST" style="display: inline;" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette alerte ?');">
                                                    <input type="hidden" name="action" value="delete">
                                                    <input type="hidden" name="alert_id" value="<?= $alert['id'] ?>">
                                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                                        <i class="fa fa-trash"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="bg-white rounded shadow-sm p-4">
                    <h5 class="mb-3">Comment ça marche ?</h5>
                    <p class="text-muted">Créez des alertes pour être notifié dès qu'un nouveau voyage correspond à vos critères.</p>
                    <ul class="list-unstyled">
                        <li class="mb-2"><i class="fa fa-check text-primary me-2"></i>Recevez des notifications par email</li>
                        <li class="mb-2"><i class="fa fa-check text-primary me-2"></i>Définissez vos critères de recherche</li>
                        <li class="mb-2"><i class="fa fa-check text-primary me-2"></i>Activez ou désactivez vos alertes</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Alerts End -->

<!-- Create Alert Modal -->
<div class="modal fade" id="createAlertModal" tabindex="-1" aria-labelledby="createAlertModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="createAlertModalLabel">Créer une alerte</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="action" value="create">
                    <div class="mb-3">
                        <label for="destination" class="form-label">Destination</label>
                        <input type="text" class="form-control" id="destination" name="destination" placeholder="Ex: Maroc, Espagne...">
                    </div>
                    <div class="mb-3">
                        <label for="price_max" class="form-label">Prix maximum (€)</label>
                        <input type="number" class="form-control" id="price_max" name="price_max" step="0.01" min="0">
                    </div>
                    <div class="mb-3">
                        <label for="departure_date" class="form-label">Date de départ souhaitée</label>
                        <input type="date" class="form-control" id="departure_date" name="departure_date">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary">Créer l'alerte</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>




