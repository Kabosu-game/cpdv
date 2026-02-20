<?php
$pageTitle = 'Mes voyages';
$pageDescription = 'Consultez tous vos voyages';
$currentPage = 'my-trips';
require_once __DIR__ . '/../layouts/header.php';
?>

<!-- Header Start -->
<div class="container-fluid bg-breadcrumb">
    <div class="container text-center py-5" style="max-width: 900px;">
        <h3 class="text-white display-3 mb-4">Mes voyages</h3>
        <ol class="breadcrumb justify-content-center mb-0">
            <li class="breadcrumb-item"><a href="<?= APP_URL ?>/dashboard">Tableau de bord</a></li>
            <li class="breadcrumb-item active text-white">Mes voyages</li>
        </ol>    
    </div>
</div>
<!-- Header End -->

<!-- My Trips Start -->
<div class="container-fluid py-5">
    <div class="container py-5">
        <div class="bg-white rounded shadow-sm p-4">
            <h4 class="mb-4">Tous mes voyages</h4>
            <?php if (empty($reservations)): ?>
                <div class="text-center py-5">
                    <i class="fa fa-suitcase fa-4x text-muted mb-3"></i>
                    <p class="text-muted">Vous n'avez pas encore de voyages</p>
                    <a href="<?= APP_URL ?>/destinations" class="btn btn-primary rounded-pill">Découvrir nos voyages</a>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Voyage</th>
                                <th>Date de réservation</th>
                                <th>Date du voyage</th>
                                <th>Statut</th>
                                <th>Prix</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($reservations as $reservation): ?>
                                <tr>
                                    <td>Voyage #<?= $reservation['trip_id'] ?></td>
                                    <td><?= date('d/m/Y', strtotime($reservation['created_at'])) ?></td>
                                    <td><?= date('d/m/Y', strtotime($reservation['reservation_date'])) ?></td>
                                    <td>
                                        <span class="badge bg-<?= $reservation['status'] === 'confirmed' ? 'success' : ($reservation['status'] === 'pending' ? 'warning' : 'danger') ?>">
                                            <?= ucfirst($reservation['status']) ?>
                                        </span>
                                    </td>
                                    <td><?= number_format($reservation['total_price'], 2, ',', ' ') ?> €</td>
                                    <td>
                                        <a href="<?= APP_URL ?>/mes-reservations" class="btn btn-sm btn-outline-primary">Détails</a>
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
<!-- My Trips End -->

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>

