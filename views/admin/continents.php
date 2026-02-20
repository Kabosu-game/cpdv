<?php
$pageTitle = 'Gestion des continents';
$currentPage = 'admin-continents';
require_once __DIR__ . '/layouts/header.php';
?>

<div class="container-fluid p-4">
    <div class="row">
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <i class="fa fa-globe me-2"></i>
                        <?= isset($_GET['edit']) && !empty($continents) ? 'Modifier un continent' : 'Nouveau continent' ?>
                    </h5>
                </div>
                <div class="card-body">
                    <?php
                    $editingContinent = null;
                    if (isset($_GET['edit'])) {
                        foreach ($continents as $c) {
                            if ($c['id'] == $_GET['edit']) {
                                $editingContinent = $c;
                                break;
                            }
                        }
                    }
                    ?>
                    <form method="POST" action="<?= APP_URL ?>/admin/continents">
                        <?php if ($editingContinent): ?>
                            <input type="hidden" name="id" value="<?= $editingContinent['id'] ?>">
                        <?php endif; ?>
                        <div class="mb-3">
                            <label for="name" class="form-label">Nom du continent *</label>
                            <input type="text" class="form-control" id="name" name="name" 
                                   value="<?= htmlspecialchars($editingContinent['name'] ?? '') ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="icon" class="form-label">Icône Font Awesome</label>
                            <input type="text" class="form-control" id="icon" name="icon" 
                                   value="<?= htmlspecialchars($editingContinent['icon'] ?? 'fa-globe') ?>" 
                                   placeholder="fa-globe">
                            <small class="text-muted">Ex: fa-globe, fa-globe-africa, fa-globe-americas</small>
                        </div>
                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control" id="description" name="description" rows="3"><?= htmlspecialchars($editingContinent['description'] ?? '') ?></textarea>
                        </div>
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fa fa-save me-1"></i>
                                <?= $editingContinent ? 'Mettre à jour' : 'Créer' ?>
                            </button>
                            <?php if ($editingContinent): ?>
                                <a href="<?= APP_URL ?>/admin/continents" class="btn btn-secondary">Annuler</a>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-md-8">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Liste des continents</h2>
                <a href="<?= APP_URL ?>/admin/continents?import=1" class="btn btn-primary" onclick="return confirm('Voulez-vous importer les continents depuis le menu ? Les continents existants ne seront pas dupliqués.')">
                    <i class="fa fa-download me-1"></i>Importer depuis le menu
                </a>
            </div>

            <div class="row g-4">
                <?php if (empty($continents) || !isset($continents)): ?>
                    <div class="col-12">
                        <div class="alert alert-info text-center py-5">
                            <i class="fa fa-info-circle fa-2x mb-3 d-block"></i>
                            <p class="mb-0">Aucun continent enregistré. Utilisez le formulaire à gauche pour en ajouter un.</p>
                        </div>
                    </div>
                <?php else: ?>
                    <?php foreach ($continents as $continent): ?>
                        <div class="col-md-6">
                            <div class="card shadow-sm h-100">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-start mb-3">
                                        <div>
                                            <h5 class="card-title mb-1">
                                                <i class="fa <?= htmlspecialchars($continent['icon'] ?? 'fa-globe') ?> text-primary me-2"></i>
                                                <?= htmlspecialchars($continent['name']) ?>
                                            </h5>
                                            <?php if (!empty($continent['description'])): ?>
                                                <p class="text-muted small mb-0"><?= htmlspecialchars($continent['description']) ?></p>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <small class="text-muted d-block">Slug: <?= htmlspecialchars($continent['slug']) ?></small>
                                        </div>
                                        <div>
                                            <a href="<?= APP_URL ?>/admin/continents?edit=<?= $continent['id'] ?>" class="btn btn-sm btn-outline-warning" title="Modifier">
                                                <i class="fa fa-edit"></i>
                                            </a>
                                            <a href="<?= APP_URL ?>/admin/continents?delete=<?= $continent['id'] ?>" class="btn btn-sm btn-outline-danger" title="Supprimer" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce continent ?')">
                                                <i class="fa fa-trash"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/layouts/footer.php'; ?>

