<?php
$pageTitle = 'Gestion des réservations';
$currentPage = 'admin-reservations';
require_once __DIR__ . '/layouts/header.php';
?>

<div class="container-fluid p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Gestion des réservations</h2>
        <div class="d-flex gap-2">
            <form method="GET" class="d-flex">
                <select name="status" class="form-select me-2">
                    <option value="">Tous les statuts</option>
                    <option value="pending" <?= $status == 'pending' ? 'selected' : '' ?>>En attente</option>
                    <option value="confirmed" <?= $status == 'confirmed' ? 'selected' : '' ?>>Confirmées</option>
                    <option value="cancelled" <?= $status == 'cancelled' ? 'selected' : '' ?>>Annulées</option>
                    <option value="completed" <?= $status == 'completed' ? 'selected' : '' ?>>Terminées</option>
                </select>
                <button type="submit" class="btn btn-primary">
                    <i class="fa fa-filter"></i> Filtrer
                </button>
            </form>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <?php if (empty($reservations)): ?>
                <p class="text-muted text-center py-5">Aucune réservation trouvée</p>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Voyage</th>
                                <th>Client</th>
                                <th>Date réservation</th>
                                <th>Montant</th>
                                <th>Statut</th>
                                <th>Paiement</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($reservations as $reservation): ?>
                                <tr>
                                    <td>#<?= $reservation['id'] ?></td>
                                    <td><?= htmlspecialchars($reservation['trip_title'] ?? 'N/A') ?></td>
                                    <td>
                                        <?= htmlspecialchars($reservation['first_name'] . ' ' . $reservation['last_name']) ?><br>
                                        <small class="text-muted"><?= htmlspecialchars($reservation['user_email']) ?></small>
                                    </td>
                                    <td>
                                        <?php 
                                        $createdAt = $reservation['created_at'] ?? null;
                                        if ($createdAt && $createdAt !== '0000-00-00' && substr((string)$createdAt, 0, 10) !== '0000-00-00') {
                                            $ts = strtotime($createdAt);
                                            echo ($ts !== false && $ts > 0) ? date('d/m/Y', $ts) : '—';
                                        } else {
                                            echo '—';
                                        }
                                        ?>
                                    </td>
                                    <td><?= number_format($reservation['total_price'], 2, ',', ' ') ?> €</td>
                                    <td>
                                        <span class="badge bg-<?= $reservation['status'] === 'confirmed' ? 'success' : ($reservation['status'] === 'pending' ? 'warning' : ($reservation['status'] === 'cancelled' ? 'danger' : 'info')) ?>">
                                            <?= ucfirst($reservation['status']) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-<?= $reservation['payment_status'] === 'paid' ? 'success' : 'warning' ?>">
                                            <?= ucfirst($reservation['payment_status']) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="<?= APP_URL ?>/reservation-details?id=<?= $reservation['id'] ?>" class="btn btn-sm btn-outline-primary" title="Voir détails">
                                                <i class="fa fa-eye"></i>
                                            </a>
                                            <?php if ($reservation['status'] === 'pending'): ?>
                                                <button class="btn btn-sm btn-success" onclick="updateReservationStatus(<?= $reservation['id'] ?>, 'confirmed')" title="Valider">
                                                    <i class="fa fa-check"></i>
                                                </button>
                                                <button class="btn btn-sm btn-danger" onclick="updateReservationStatus(<?= $reservation['id'] ?>, 'cancelled')" title="Annuler">
                                                    <i class="fa fa-times"></i>
                                                </button>
                                            <?php elseif ($reservation['status'] === 'confirmed'): ?>
                                                <button class="btn btn-sm btn-primary" onclick="updateReservationStatus(<?= $reservation['id'] ?>, 'completed')" title="Marquer comme terminée">
                                                    <i class="fa fa-check-double"></i>
                                                </button>
                                                <button class="btn btn-sm btn-danger" onclick="updateReservationStatus(<?= $reservation['id'] ?>, 'cancelled')" title="Annuler">
                                                    <i class="fa fa-times"></i>
                                                </button>
                                            <?php endif; ?>
                                            <button class="btn btn-sm btn-outline-secondary" onclick="showStatusModal(<?= $reservation['id'] ?>, '<?= $reservation['status'] ?>', '<?= $reservation['payment_status'] ?>')" title="Modifier le statut">
                                                <i class="fa fa-edit"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <?php if ($totalPages > 1): ?>
                    <nav>
                        <ul class="pagination justify-content-center">
                            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                                <li class="page-item <?= $i == $page ? 'active' : '' ?>">
                                    <a class="page-link" href="?page=<?= $i ?><?= $status ? '&status=' . urlencode($status) : '' ?>"><?= $i ?></a>
                                </li>
                            <?php endfor; ?>
                        </ul>
                    </nav>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Modal pour modifier le statut -->
<div class="modal fade" id="statusModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Modifier le statut de la réservation</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="statusForm" method="POST" action="<?= APP_URL ?>/admin/reservation-update-status">
                <div class="modal-body">
                    <input type="hidden" name="reservation_id" id="reservation_id">
                    
                    <div class="mb-3">
                        <label class="form-label">Statut de la réservation</label>
                        <select name="status" id="reservation_status" class="form-select" required>
                            <option value="pending">En attente</option>
                            <option value="confirmed">Confirmée</option>
                            <option value="cancelled">Annulée</option>
                            <option value="completed">Terminée</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Statut du paiement</label>
                        <select name="payment_status" id="payment_status" class="form-select" required>
                            <option value="pending">En attente</option>
                            <option value="paid">Payé</option>
                            <option value="refunded">Remboursé</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary">Enregistrer</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function updateReservationStatus(reservationId, newStatus) {
    if (!confirm('Êtes-vous sûr de vouloir ' + 
        (newStatus === 'confirmed' ? 'valider' : 
         newStatus === 'cancelled' ? 'annuler' : 
         'marquer comme terminée') + ' cette réservation ?')) {
        return;
    }
    
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = '<?= APP_URL ?>/admin/reservation-update-status';
    
    const reservationIdInput = document.createElement('input');
    reservationIdInput.type = 'hidden';
    reservationIdInput.name = 'reservation_id';
    reservationIdInput.value = reservationId;
    form.appendChild(reservationIdInput);
    
    const statusInput = document.createElement('input');
    statusInput.type = 'hidden';
    statusInput.name = 'status';
    statusInput.value = newStatus;
    form.appendChild(statusInput);
    
    // Conserver le statut de paiement actuel
    const paymentStatusInput = document.createElement('input');
    paymentStatusInput.type = 'hidden';
    paymentStatusInput.name = 'payment_status';
    paymentStatusInput.value = 'paid'; // Par défaut, on garde le paiement
    form.appendChild(paymentStatusInput);
    
    document.body.appendChild(form);
    form.submit();
}

function showStatusModal(reservationId, currentStatus, currentPaymentStatus) {
    document.getElementById('reservation_id').value = reservationId;
    document.getElementById('reservation_status').value = currentStatus;
    document.getElementById('payment_status').value = currentPaymentStatus;
    
    const modal = new bootstrap.Modal(document.getElementById('statusModal'));
    modal.show();
}
</script>

<?php require_once __DIR__ . '/layouts/footer.php'; ?>

