<?php
$pageTitle = 'Gestion des dates de départ - ' . htmlspecialchars($trip['title']);
$currentPage = 'admin-trips';
require_once __DIR__ . '/layouts/header.php';
?>

<div class="container-fluid p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2>Gestion des dates de départ</h2>
            <p class="text-muted mb-0">Voyage: <?= htmlspecialchars($trip['title']) ?></p>
        </div>
        <div>
            <a href="<?= APP_URL ?>/admin/trips" class="btn btn-outline-secondary me-2">
                <i class="fa fa-arrow-left me-1"></i>Retour
            </a>
            <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#departureModal" onclick="resetDepartureForm()">
                <i class="fa fa-plus me-1"></i>Nouvelle date
            </button>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <?php if (empty($departures)): ?>
                <p class="text-muted text-center py-5">Aucune date de départ configurée</p>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Date de départ</th>
                                <th>Date de retour</th>
                                <th>Prix</th>
                                <th>Places disponibles</th>
                                <th>Garanti</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($departures as $departure): ?>
                                <tr>
                                    <td><?= date('d/m/Y', strtotime($departure['departure_date'])) ?></td>
                                    <td><?= $departure['return_date'] ? date('d/m/Y', strtotime($departure['return_date'])) : '-' ?></td>
                                    <td><?= number_format($departure['price'], 2, ',', ' ') ?> €</td>
                                    <td><?= $departure['available_spots'] ?></td>
                                    <td>
                                        <?php if ($departure['is_guaranteed']): ?>
                                            <span class="badge bg-success">Oui</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary">Non</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-warning" onclick="editDeparture(<?= htmlspecialchars(json_encode($departure)) ?>)" title="Modifier">
                                            <i class="fa fa-edit"></i>
                                        </button>
                                        <a href="<?= APP_URL ?>/admin/departure-delete?id=<?= $departure['id'] ?>&trip_id=<?= $trip['id'] ?>" class="btn btn-sm btn-outline-danger" title="Supprimer" onclick="return confirm('Supprimer cette date ?')">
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

<!-- Modal pour ajouter/modifier une date de départ -->
<div class="modal fade" id="departureModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="departureModalTitle">Nouvelle date de départ</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="<?= APP_URL ?>/admin/departures?trip_id=<?= $trip['id'] ?>" id="departureForm">
                <div class="modal-body">
                    <input type="hidden" name="departure_id" id="departure_id" value="">
                    <input type="hidden" name="trip_id" value="<?= $trip['id'] ?>">
                    
                    <div class="mb-3">
                        <label class="form-label">Date de départ *</label>
                        <input type="date" name="departure_date" class="form-control" id="departure_date" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Date de retour</label>
                        <input type="date" name="return_date" class="form-control" id="return_date">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Prix (€) *</label>
                        <input type="number" name="price" class="form-control" step="0.01" id="departure_price" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Places disponibles</label>
                        <input type="number" name="available_spots" class="form-control" id="available_spots" value="0">
                    </div>
                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="is_guaranteed" id="is_guaranteed" value="1">
                            <label class="form-check-label" for="is_guaranteed">Départ garanti</label>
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
function resetDepartureForm() {
    document.getElementById('departureModalTitle').textContent = 'Nouvelle date de départ';
    document.getElementById('departure_id').value = '';
    document.getElementById('departureForm').reset();
}

function editDeparture(departure) {
    document.getElementById('departureModalTitle').textContent = 'Modifier la date de départ';
    document.getElementById('departure_id').value = departure.id;
    document.getElementById('departure_date').value = departure.departure_date || '';
    document.getElementById('return_date').value = departure.return_date || '';
    document.getElementById('departure_price').value = departure.price || '';
    document.getElementById('available_spots').value = departure.available_spots || 0;
    document.getElementById('is_guaranteed').checked = departure.is_guaranteed == 1;
    
    new bootstrap.Modal(document.getElementById('departureModal')).show();
}
</script>

<?php require_once __DIR__ . '/layouts/footer.php'; ?>

