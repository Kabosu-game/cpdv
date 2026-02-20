<?php
$pageTitle = 'Gestion des collections';
$currentPage = 'admin-collections';
require_once __DIR__ . '/layouts/header.php';
?>

<div class="container-fluid p-4">
    <div class="row">
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <i class="fa fa-th me-2"></i>
                        <?= isset($_GET['edit']) && !empty($collections) ? 'Modifier une collection' : 'Nouvelle collection' ?>
                    </h5>
                </div>
                <div class="card-body">
                    <?php
                    $editingCollection = null;
                    if (isset($_GET['edit'])) {
                        foreach ($collections as $c) {
                            if ($c['id'] == $_GET['edit']) {
                                $editingCollection = $c;
                                break;
                            }
                        }
                    }
                    ?>
                    <form method="POST" action="<?= APP_URL ?>/admin/collections">
                        <?php if ($editingCollection): ?>
                            <input type="hidden" name="id" value="<?= $editingCollection['id'] ?>">
                        <?php endif; ?>
                        <div class="mb-3">
                            <label for="name" class="form-label">Nom de la collection *</label>
                            <input type="text" class="form-control" id="name" name="name" 
                                   value="<?= htmlspecialchars($editingCollection['name'] ?? '') ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="icon" class="form-label">Icône Font Awesome</label>
                            <input type="text" class="form-control" id="icon" name="icon" 
                                   value="<?= htmlspecialchars($editingCollection['icon'] ?? 'fa-th') ?>" 
                                   placeholder="fa-th">
                            <small class="text-muted">Ex: fa-route, fa-city, fa-sun, fa-snowflake</small>
                        </div>
                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control" id="description" name="description" rows="3"><?= htmlspecialchars($editingCollection['description'] ?? '') ?></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="image" class="form-label">Image</label>
                            <input type="text" class="form-control" id="image" name="image" 
                                   value="<?= htmlspecialchars($editingCollection['image'] ?? '') ?>" 
                                   placeholder="nom-image.jpg">
                        </div>
                        <div class="mb-3">
                            <label for="sort_order" class="form-label">Ordre d'affichage</label>
                            <input type="number" class="form-control" id="sort_order" name="sort_order" 
                                   value="<?= $editingCollection['sort_order'] ?? 0 ?>" min="0">
                        </div>
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fa fa-save me-1"></i>
                                <?= $editingCollection ? 'Mettre à jour' : 'Créer' ?>
                            </button>
                            <?php if ($editingCollection): ?>
                                <a href="<?= APP_URL ?>/admin/collections" class="btn btn-secondary">Annuler</a>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-md-8">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Liste des collections</h2>
                <a href="<?= APP_URL ?>/admin/collections?import=1" class="btn btn-primary" onclick="return confirm('Voulez-vous importer les collections depuis le menu ? Les collections existantes ne seront pas dupliquées.')">
                    <i class="fa fa-download me-1"></i>Importer depuis le menu
                </a>
            </div>

            <div class="row g-4">
                <?php if (empty($collections) || !isset($collections)): ?>
                    <div class="col-12">
                        <div class="alert alert-info text-center py-5">
                            <i class="fa fa-info-circle fa-2x mb-3 d-block"></i>
                            <p class="mb-0">Aucune collection enregistrée. Utilisez le formulaire à gauche pour en ajouter une.</p>
                        </div>
                    </div>
                <?php else: ?>
                    <?php foreach ($collections as $collection): ?>
                        <div class="col-md-6">
                            <div class="card shadow-sm h-100">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-start mb-3">
                                        <div>
                                            <h5 class="card-title mb-1">
                                                <i class="fa <?= htmlspecialchars($collection['icon'] ?? 'fa-th') ?> text-primary me-2"></i>
                                                <?= htmlspecialchars($collection['name']) ?>
                                            </h5>
                                            <?php if (!empty($collection['description'])): ?>
                                                <p class="text-muted small mb-0"><?= htmlspecialchars($collection['description']) ?></p>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <small class="text-muted d-block">Slug: <?= htmlspecialchars($collection['slug']) ?></small>
                                            <small class="text-muted">Ordre: <?= $collection['sort_order'] ?? 0 ?></small>
                                            <?php if (!empty($collection['image'])): ?>
                                                <small class="text-muted d-block">Image: <?= htmlspecialchars($collection['image']) ?></small>
                                            <?php endif; ?>
                                        </div>
                                        <div>
                                            <a href="<?= APP_URL ?>/admin/collections?edit=<?= $collection['id'] ?>" class="btn btn-sm btn-outline-warning" title="Modifier">
                                                <i class="fa fa-edit"></i>
                                            </a>
                                            <a href="<?= APP_URL ?>/admin/collections?delete=<?= $collection['id'] ?>" class="btn btn-sm btn-outline-danger" title="Supprimer" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette collection ?')">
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

