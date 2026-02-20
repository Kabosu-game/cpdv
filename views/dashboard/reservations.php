<?php
$pageTitle = 'Mes réservations';
$pageDescription = 'Gérez vos réservations';
$currentPage = 'reservations';
require_once __DIR__ . '/../layouts/header.php';
?>

<!-- Header Start -->
<div class="container-fluid bg-breadcrumb">
    <div class="container text-center py-5" style="max-width: 900px;">
        <h3 class="text-white display-3 mb-4">Mes réservations</h3>
        <ol class="breadcrumb justify-content-center mb-0">
            <li class="breadcrumb-item"><a href="<?= APP_URL ?>/dashboard">Tableau de bord</a></li>
            <li class="breadcrumb-item active text-white">Mes réservations</li>
        </ol>    
    </div>
</div>
<!-- Header End -->

<!-- Reservations Start -->
<div class="container-fluid py-5">
    <div class="container py-5">
        <div class="bg-white rounded shadow-sm p-4">
            <h4 class="mb-4">Toutes mes réservations</h4>
            <?php if (empty($reservations)): ?>
                <div class="text-center py-5">
                    <i class="fa fa-calendar-check fa-4x text-muted mb-3"></i>
                    <p class="text-muted">Vous n'avez pas encore de réservations</p>
                    <a href="<?= APP_URL ?>/destinations" class="btn btn-primary rounded-pill">Découvrir nos voyages</a>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Référence</th>
                                <th>Voyage</th>
                                <th>Date</th>
                                <th>Personnes</th>
                                <th>Statut</th>
                                <th>Paiement</th>
                                <th>Prix</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($reservations as $reservation): ?>
                                <tr>
                                    <td>#<?= $reservation['id'] ?></td>
                                    <td>
                                        <?php 
                                        // Afficher le titre du voyage si disponible, sinon l'ID
                                        if (!empty($reservation['trip_title'])) {
                                            echo htmlspecialchars($reservation['trip_title']);
                                        } else {
                                            echo 'Voyage #' . $reservation['trip_id'];
                                        }
                                        ?>
                                    </td>
                                    <td>
                                        <?php 
                                        // Helper : n'afficher une date que si elle est valide (évite 30/11/-0001 avec 0000-00-00 ou NULL)
                                        $formatDateSafe = function($dateStr) {
                                            if ($dateStr === null || $dateStr === '' || $dateStr === '0000-00-00' || substr((string)$dateStr, 0, 10) === '0000-00-00') {
                                                return null;
                                            }
                                            $ts = strtotime($dateStr);
                                            if ($ts === false || $ts < 0) {
                                                return null;
                                            }
                                            return date('d/m/Y', $ts);
                                        };
                                        $depDate = $formatDateSafe($reservation['departure_date'] ?? null);
                                        $retDate = $formatDateSafe($reservation['return_date'] ?? null);
                                        $resDate = $formatDateSafe($reservation['reservation_date'] ?? null);
                                        $createdDate = $formatDateSafe($reservation['created_at'] ?? null);
                                        if ($depDate !== null) {
                                            echo $depDate;
                                            if ($retDate !== null) {
                                                echo ' → ' . $retDate;
                                            }
                                        } elseif ($resDate !== null) {
                                            echo $resDate;
                                        } elseif ($createdDate !== null) {
                                            echo $createdDate;
                                        } else {
                                            echo '—';
                                        }
                                        ?>
                                    </td>
                                    <td><?= (int)($reservation['number_of_people'] ?? 1) ?></td>
                                    <td>
                                        <?php $status = $reservation['status'] ?? 'draft'; ?>
                                        <span class="badge bg-<?= $status === 'confirmed' ? 'success' : ($status === 'pending' ? 'warning' : ($status === 'draft' ? 'secondary' : 'danger')) ?>">
                                            <?= ucfirst($status) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php $payStatus = $reservation['payment_status'] ?? '—'; ?>
                                        <span class="badge bg-<?= $payStatus === 'paid' ? 'success' : 'warning' ?>">
                                            <?= $payStatus !== '' && $payStatus !== '—' ? ucfirst($payStatus) : '—' ?>
                                        </span>
                                    </td>
                                    <td><?= number_format((float)($reservation['total_price'] ?? 0), 2, ',', ' ') ?> €</td>
                                    <td>
                                        <a href="<?= APP_URL ?>/reservation-details?reservation=<?= $reservation['id'] ?>" class="btn btn-sm btn-outline-primary">Détails</a>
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
<!-- Reservations End -->

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>

