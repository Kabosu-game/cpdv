<?php
$pageTitle = 'Gestion des pays';
$currentPage = 'admin-countries';
require_once __DIR__ . '/layouts/header.php';
?>

<div class="container-fluid p-4">
    <div class="row">
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <i class="fa fa-map-marker-alt me-2"></i>
                        <?= isset($_GET['edit']) && !empty($countries) ? 'Modifier un pays' : 'Nouveau pays' ?>
                    </h5>
                </div>
                <div class="card-body">
                    <?php
                    $editingCountry = null;
                    if (isset($_GET['edit'])) {
                        foreach ($countries as $c) {
                            if ($c['id'] == $_GET['edit']) {
                                $editingCountry = $c;
                                break;
                            }
                        }
                    }
                    ?>
                    <form method="POST" action="<?= APP_URL ?>/admin/countries">
                        <?php if ($editingCountry): ?>
                            <input type="hidden" name="id" value="<?= $editingCountry['id'] ?>">
                        <?php endif; ?>
                        <div class="mb-3">
                            <label for="name" class="form-label">Nom du pays *</label>
                            <input type="text" class="form-control" id="name" name="name" 
                                   value="<?= htmlspecialchars($editingCountry['name'] ?? '') ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="continent_id" class="form-label">Continent *</label>
                            <select class="form-select" id="continent_id" name="continent_id" required>
                                <option value="">Sélectionner un continent</option>
                                <?php foreach ($continents as $continent): ?>
                                    <option value="<?= $continent['id'] ?>" 
                                            <?= ($editingCountry && $editingCountry['continent_id'] == $continent['id']) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($continent['name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control" id="description" name="description" rows="3"><?= htmlspecialchars($editingCountry['description'] ?? '') ?></textarea>
                        </div>
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fa fa-save me-1"></i>
                                <?= $editingCountry ? 'Mettre à jour' : 'Créer' ?>
                            </button>
                            <?php if ($editingCountry): ?>
                                <a href="<?= APP_URL ?>/admin/countries" class="btn btn-secondary">Annuler</a>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-md-8">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Liste des pays</h2>
                <a href="<?= APP_URL ?>/admin/countries?import=1" class="btn btn-primary" onclick="return confirm('Voulez-vous importer les pays depuis le menu ? Les pays existants ne seront pas dupliqués. Les continents seront également importés si nécessaire.')">
                    <i class="fa fa-download me-1"></i>Importer depuis le menu
                </a>
            </div>

            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Nom</th>
                            <th>Continent</th>
                            <th>Slug</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($countries) || !isset($countries)): ?>
                            <tr>
                                <td colspan="4" class="text-center text-muted py-5">
                                    <i class="fa fa-info-circle fa-2x mb-3 d-block"></i>
                                    Aucun pays enregistré. Utilisez le formulaire à gauche pour en ajouter un.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($countries as $country): ?>
                                <tr>
                                    <td><?= htmlspecialchars($country['name']) ?></td>
                                    <td><?= htmlspecialchars($country['continent_name'] ?? 'N/A') ?></td>
                                    <td><small class="text-muted"><?= htmlspecialchars($country['slug']) ?></small></td>
                                    <td>
                                        <a href="<?= APP_URL ?>/admin/countries?edit=<?= $country['id'] ?>" class="btn btn-sm btn-outline-warning" title="Modifier">
                                            <i class="fa fa-edit"></i>
                                        </a>
                                        <a href="<?= APP_URL ?>/admin/countries?delete=<?= $country['id'] ?>" class="btn btn-sm btn-outline-danger" title="Supprimer" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce pays ?')">
                                            <i class="fa fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/layouts/footer.php'; ?>

