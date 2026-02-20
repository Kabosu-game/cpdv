<?php
$pageTitle = 'Gestion des vols - ' . htmlspecialchars($trip['title']);
$currentPage = 'admin-trips';
require_once __DIR__ . '/layouts/header.php';
?>

<div class="container-fluid p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2>Gestion des vols</h2>
            <p class="text-muted mb-0">Voyage: <?= htmlspecialchars($trip['title']) ?></p>
        </div>
        <div>
            <a href="<?= APP_URL ?>/admin/trips" class="btn btn-outline-secondary me-2">
                <i class="fa fa-arrow-left me-1"></i>Retour
            </a>
            <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#flightModal" onclick="resetFlightForm()">
                <i class="fa fa-plus me-1"></i>Nouveau vol
            </button>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <?php if (empty($flights)): ?>
                <p class="text-muted text-center py-5">Aucun vol configuré pour ce voyage</p>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Compagnie</th>
                                <th>Numéro</th>
                                <th>Départ</th>
                                <th>Arrivée</th>
                                <th>Date</th>
                                <th>Prix</th>
                                <th>Places</th>
                                <th>Statut</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($flights as $flight): ?>
                                <tr>
                                    <td><?= htmlspecialchars($flight['airline']) ?></td>
                                    <td><?= htmlspecialchars($flight['flight_number']) ?></td>
                                    <td>
                                        <?= htmlspecialchars($flight['departure_airport']) ?><br>
                                        <small class="text-muted"><?= $flight['departure_time'] ? date('H:i', strtotime($flight['departure_time'])) : '' ?></small>
                                    </td>
                                    <td>
                                        <?= htmlspecialchars($flight['arrival_airport']) ?><br>
                                        <small class="text-muted"><?= $flight['arrival_time'] ? date('H:i', strtotime($flight['arrival_time'])) : '' ?></small>
                                    </td>
                                    <td><?= date('d/m/Y', strtotime($flight['departure_date'])) ?></td>
                                    <td><?= number_format($flight['price'], 2, ',', ' ') ?> €</td>
                                    <td><?= $flight['available_seats'] ?></td>
                                    <td>
                                        <span class="badge bg-<?= $flight['is_active'] ? 'success' : 'secondary' ?>">
                                            <?= $flight['is_active'] ? 'Actif' : 'Inactif' ?>
                                        </span>
                                    </td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-warning" onclick="editFlight(<?= htmlspecialchars(json_encode($flight)) ?>)" title="Modifier">
                                            <i class="fa fa-edit"></i>
                                        </button>
                                        <a href="<?= APP_URL ?>/admin/flight-delete?id=<?= $flight['id'] ?>&trip_id=<?= $trip['id'] ?>" class="btn btn-sm btn-outline-danger" title="Supprimer" onclick="return confirm('Supprimer ce vol ?')">
                                            <i class="fa fa-trash"></i>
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

<!-- Modal pour ajouter/modifier un vol -->
<div class="modal fade" id="flightModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="flightModalTitle">Nouveau vol</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="<?= APP_URL ?>/admin/flights?trip_id=<?= $trip['id'] ?>" id="flightForm">
                <div class="modal-body">
                    <input type="hidden" name="flight_id" id="flight_id" value="">
                    <input type="hidden" name="trip_id" value="<?= $trip['id'] ?>">
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Compagnie aérienne *</label>
                            <input type="text" name="airline" class="form-control" id="airline" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Numéro de vol *</label>
                            <input type="text" name="flight_number" class="form-control" id="flight_number" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Aéroport de départ *</label>
                            <input type="text" name="departure_airport" class="form-control" id="departure_airport" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Aéroport d'arrivée *</label>
                            <input type="text" name="arrival_airport" class="form-control" id="arrival_airport" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Date de départ *</label>
                            <input type="date" name="departure_date" class="form-control" id="departure_date" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Heure de départ</label>
                            <input type="time" name="departure_time" class="form-control" id="departure_time">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Date de retour</label>
                            <input type="date" name="return_date" class="form-control" id="return_date">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Heure de retour</label>
                            <input type="time" name="return_departure_time" class="form-control" id="return_departure_time">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Prix (€) *</label>
                            <input type="number" name="price" class="form-control" step="0.01" id="price" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Places disponibles</label>
                            <input type="number" name="available_seats" class="form-control" id="available_seats" value="0">
                        </div>
                        <div class="col-md-12 mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="is_active" id="flight_is_active" value="1" checked>
                                <label class="form-check-label" for="flight_is_active">Actif</label>
                            </div>
                        </div>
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
function resetFlightForm() {
    document.getElementById('flightModalTitle').textContent = 'Nouveau vol';
    document.getElementById('flight_id').value = '';
    document.getElementById('flightForm').reset();
}

function editFlight(flight) {
    document.getElementById('flightModalTitle').textContent = 'Modifier le vol';
    document.getElementById('flight_id').value = flight.id;
    document.getElementById('airline').value = flight.airline || '';
    document.getElementById('flight_number').value = flight.flight_number || '';
    document.getElementById('departure_airport').value = flight.departure_airport || '';
    document.getElementById('arrival_airport').value = flight.arrival_airport || '';
    document.getElementById('departure_date').value = flight.departure_date || '';
    document.getElementById('departure_time').value = flight.departure_time ? flight.departure_time.substring(0, 5) : '';
    document.getElementById('return_date').value = flight.return_date || '';
    document.getElementById('return_departure_time').value = flight.return_departure_time ? flight.return_departure_time.substring(0, 5) : '';
    document.getElementById('price').value = flight.price || '';
    document.getElementById('available_seats').value = flight.available_seats || 0;
    document.getElementById('flight_is_active').checked = flight.is_active == 1;
    
    new bootstrap.Modal(document.getElementById('flightModal')).show();
}
</script>

<?php require_once __DIR__ . '/layouts/footer.php'; ?>

