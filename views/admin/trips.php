<?php
$pageTitle = 'Gestion des voyages';
$currentPage = 'admin-trips';
require_once __DIR__ . '/layouts/header.php';
?>

<div class="container-fluid p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Gestion des voyages</h2>
        <div class="d-flex gap-2">
            <form method="GET" class="d-flex">
                <select name="category" class="form-select me-2">
                    <option value="">Toutes les catégories</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= $cat['id'] ?>" <?= $category == $cat['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($cat['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <input type="text" name="search" class="form-control me-2" placeholder="Rechercher..." value="<?= htmlspecialchars($search) ?>">
                <button type="submit" class="btn btn-primary">
                    <i class="fa fa-search"></i>
                </button>
            </form>
            <a href="<?= APP_URL ?>/admin/trip-form" class="btn btn-success">
                <i class="fa fa-plus me-1"></i>Nouveau voyage
            </a>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <?php if (empty($trips)): ?>
                <p class="text-muted text-center py-5">Aucun voyage trouvé</p>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Titre</th>
                                <th>Destination</th>
                                <th>Catégories</th>
                                <th>Prix</th>
                                <th>Statut</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($trips as $trip): ?>
                                <tr>
                                    <td>#<?= $trip['id'] ?></td>
                                    <td><?= htmlspecialchars($trip['title']) ?></td>
                                    <td><?= htmlspecialchars($trip['destination']) ?></td>
                                    <td>
                                        <small class="text-muted"><?= htmlspecialchars($trip['category_names'] ?? '-') ?></small>
                                    </td>
                                    <td><?= number_format($trip['price_from'], 0, ',', ' ') ?> €</td>
                                    <td>
                                        <span class="badge bg-<?= $trip['is_active'] ? 'success' : 'secondary' ?>">
                                            <?= $trip['is_active'] ? 'Actif' : 'Inactif' ?>
                                        </span>
                                    </td>
                                    <td>
                                        <a href="<?= APP_URL ?>/destination?slug=<?= htmlspecialchars($trip['slug']) ?>" class="btn btn-sm btn-outline-primary" title="Voir" target="_blank">
                                            <i class="fa fa-eye"></i>
                                        </a>
                                        <a href="<?= APP_URL ?>/admin/trip-form?id=<?= $trip['id'] ?>" class="btn btn-sm btn-outline-warning" title="Modifier">
                                            <i class="fa fa-edit"></i>
                                        </a>
                                        <a href="<?= APP_URL ?>/admin/flights?trip_id=<?= $trip['id'] ?>" class="btn btn-sm btn-outline-info" title="Gérer les vols">
                                            <i class="fa fa-plane"></i>
                                        </a>
                                        <a href="<?= APP_URL ?>/admin/departures?trip_id=<?= $trip['id'] ?>" class="btn btn-sm btn-outline-secondary" title="Gérer les dates">
                                            <i class="fa fa-calendar"></i>
                                        </a>
                                        <a href="<?= APP_URL ?>/admin/trip-delete?id=<?= $trip['id'] ?>" class="btn btn-sm btn-outline-danger" title="Supprimer" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce voyage ?')">
                                            <i class="fa fa-trash"></i>
                                        </a>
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
                                    <a class="page-link" href="?page=<?= $i ?><?= $search ? '&search=' . urlencode($search) : '' ?><?= $category ? '&category=' . $category : '' ?>"><?= $i ?></a>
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

