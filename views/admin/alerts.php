<?php
$pageTitle = 'Gestion des alertes';
$currentPage = 'admin-alerts';
require_once __DIR__ . '/layouts/header.php';
?>

<div class="container-fluid p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Gestion des alertes</h2>
        <div class="d-flex gap-2">
            <form method="GET" class="d-flex">
                <select name="status" class="form-select me-2">
                    <option value="">Tous les statuts</option>
                    <option value="active" <?= $status === 'active' ? 'selected' : '' ?>>Actives</option>
                    <option value="inactive" <?= $status === 'inactive' ? 'selected' : '' ?>>Inactives</option>
                </select>
                <input type="text" name="search" class="form-control me-2" placeholder="Rechercher..." value="<?= htmlspecialchars($search) ?>">
                <button type="submit" class="btn btn-primary">
                    <i class="fa fa-search"></i>
                </button>
            </form>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <?php if (empty($alerts)): ?>
                <p class="text-muted text-center py-5">Aucune alerte trouvée</p>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Utilisateur</th>
                                <th>Voyage/Destination</th>
                                <th>Prix max</th>
                                <th>Date départ</th>
                                <th>Statut</th>
                                <th>Créée le</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($alerts as $alert): ?>
                                <tr>
                                    <td>#<?= $alert['id'] ?? '-' ?></td>
                                    <td>
                                        <?= htmlspecialchars(($alert['first_name'] ?? '') . ' ' . ($alert['last_name'] ?? '')) ?><br>
                                        <small class="text-muted"><?= htmlspecialchars($alert['email'] ?? '') ?></small>
                                    </td>
                                    <td>
                                        <?php if (!empty($alert['trip_title'])): ?>
                                            <?= htmlspecialchars($alert['trip_title']) ?>
                                        <?php elseif (!empty($alert['destination'])): ?>
                                            <?= htmlspecialchars($alert['destination']) ?>
                                        <?php else: ?>
                                            <span class="text-muted">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?= !empty($alert['max_price']) ? number_format($alert['max_price'], 2, ',', ' ') . ' €' : '-' ?>
                                    </td>
                                    <td>
                                        <?= !empty($alert['departure_date']) ? date('d/m/Y', strtotime($alert['departure_date'])) : '-' ?>
                                    </td>
                                    <td>
                                        <span class="badge bg-<?= !empty($alert['is_active']) ? 'success' : 'secondary' ?>">
                                            <?= !empty($alert['is_active']) ? 'Active' : 'Inactive' ?>
                                        </span>
                                    </td>
                                    <td><?= !empty($alert['created_at']) ? date('d/m/Y H:i', strtotime($alert['created_at'])) : '-' ?></td>
                                    <td>
                                        <form method="POST" class="d-inline">
                                            <input type="hidden" name="alert_id" value="<?= $alert['id'] ?>">
                                            <input type="hidden" name="action" value="toggle">
                                            <button type="submit" class="btn btn-sm btn-outline-<?= $alert['is_active'] ? 'warning' : 'success' ?>" title="<?= $alert['is_active'] ? 'Désactiver' : 'Activer' ?>">
                                                <i class="fa fa-<?= $alert['is_active'] ? 'pause' : 'play' ?>"></i>
                                            </button>
                                        </form>
                                        <form method="POST" class="d-inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette alerte ?');">
                                            <input type="hidden" name="alert_id" value="<?= $alert['id'] ?>">
                                            <input type="hidden" name="action" value="delete">
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Supprimer">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </form>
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
                                    <a class="page-link" href="?page=<?= $i ?><?= $search ? '&search=' . urlencode($search) : '' ?><?= $status ? '&status=' . urlencode($status) : '' ?>"><?= $i ?></a>
                                </li>
                            <?php endfor; ?>
                        </ul>
                    </nav>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/layouts/footer.php'; ?>




