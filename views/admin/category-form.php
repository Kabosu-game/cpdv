<?php
$pageTitle = $category ? 'Modifier la catégorie' : 'Nouvelle catégorie';
$currentPage = 'admin-categories';
require_once __DIR__ . '/layouts/header.php';
?>

<div class="container-fluid p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><?= $category ? 'Modifier la catégorie' : 'Nouvelle catégorie' ?></h2>
        <a href="<?= APP_URL ?>/admin/categories" class="btn btn-outline-secondary">
            <i class="fa fa-arrow-left me-1"></i>Retour
        </a>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <form method="POST" action="<?= APP_URL ?>/admin/category-form<?= $category ? '?id=' . $category['id'] : '' ?>">
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-white">
                        <h5 class="mb-0">Informations de la catégorie</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Nom de la catégorie *</label>
                            <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($category['name'] ?? '') ?>" required autofocus>
                            <small class="text-muted">Le nom qui sera affiché sur le site</small>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea name="description" class="form-control" rows="4"><?= htmlspecialchars($category['description'] ?? '') ?></textarea>
                            <small class="text-muted">Description de la catégorie (optionnel)</small>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Icône Font Awesome</label>
                                <input type="text" name="icon" class="form-control" value="<?= htmlspecialchars($category['icon'] ?? 'fa-tag') ?>" placeholder="fa-tag">
                                <small class="text-muted">Ex: fa-tag, fa-map, fa-camera, fa-heart</small>
                                <div class="mt-2">
                                    <small class="text-muted">Icônes populaires :</small>
                                    <div class="d-flex flex-wrap gap-2 mt-1">
                                        <button type="button" class="btn btn-sm btn-outline-secondary" onclick="setIcon('fa-tag')">
                                            <i class="fa fa-tag"></i> Tag
                                        </button>
                                        <button type="button" class="btn btn-sm btn-outline-secondary" onclick="setIcon('fa-map')">
                                            <i class="fa fa-map"></i> Map
                                        </button>
                                        <button type="button" class="btn btn-sm btn-outline-secondary" onclick="setIcon('fa-camera')">
                                            <i class="fa fa-camera"></i> Camera
                                        </button>
                                        <button type="button" class="btn btn-sm btn-outline-secondary" onclick="setIcon('fa-heart')">
                                            <i class="fa fa-heart"></i> Heart
                                        </button>
                                        <button type="button" class="btn btn-sm btn-outline-secondary" onclick="setIcon('fa-umbrella')">
                                            <i class="fa fa-umbrella"></i> Umbrella
                                        </button>
                                        <button type="button" class="btn btn-sm btn-outline-secondary" onclick="setIcon('fa-sun')">
                                            <i class="fa fa-sun"></i> Sun
                                        </button>
                                        <button type="button" class="btn btn-sm btn-outline-secondary" onclick="setIcon('fa-mountain')">
                                            <i class="fa fa-mountain"></i> Mountain
                                        </button>
                                        <button type="button" class="btn btn-sm btn-outline-secondary" onclick="setIcon('fa-water')">
                                            <i class="fa fa-water"></i> Water
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Ordre d'affichage</label>
                                <input type="number" name="sort_order" class="form-control" value="<?= $category['sort_order'] ?? 0 ?>" min="0">
                                <small class="text-muted">Plus le nombre est petit, plus la catégorie apparaît en premier</small>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" <?= ($category['is_active'] ?? 1) ? 'checked' : '' ?>>
                                <label class="form-check-label" for="is_active">
                                    Catégorie active
                                </label>
                            </div>
                            <small class="text-muted">Les catégories inactives ne seront pas affichées sur le site</small>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="<?= APP_URL ?>/admin/categories" class="btn btn-outline-secondary">
                        <i class="fa fa-times me-1"></i>Annuler
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fa fa-save me-1"></i>Enregistrer
                    </button>
                </div>
            </form>
        </div>

        <div class="col-lg-4">
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Aperçu</h5>
                </div>
                <div class="card-body">
                    <div class="text-center p-4">
                        <i class="fa <?= htmlspecialchars($category['icon'] ?? 'fa-tag') ?> fa-4x text-primary mb-3" id="preview-icon"></i>
                        <h5 id="preview-name"><?= htmlspecialchars($category['name'] ?? 'Nom de la catégorie') ?></h5>
                        <p class="text-muted small mb-0" id="preview-description"><?= htmlspecialchars($category['description'] ?? 'Description de la catégorie') ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function setIcon(icon) {
    document.querySelector('input[name="icon"]').value = icon;
    document.getElementById('preview-icon').className = 'fa ' + icon + ' fa-4x text-primary mb-3';
}

// Mise à jour en temps réel de l'aperçu
document.addEventListener('DOMContentLoaded', function() {
    const nameInput = document.querySelector('input[name="name"]');
    const descInput = document.querySelector('textarea[name="description"]');
    const iconInput = document.querySelector('input[name="icon"]');
    
    if (nameInput) {
        nameInput.addEventListener('input', function() {
            document.getElementById('preview-name').textContent = this.value || 'Nom de la catégorie';
        });
    }
    
    if (descInput) {
        descInput.addEventListener('input', function() {
            document.getElementById('preview-description').textContent = this.value || 'Description de la catégorie';
        });
    }
    
    if (iconInput) {
        iconInput.addEventListener('input', function() {
            const icon = this.value || 'fa-tag';
            document.getElementById('preview-icon').className = 'fa ' + icon + ' fa-4x text-primary mb-3';
        });
    }
});
</script>

<?php require_once __DIR__ . '/layouts/footer.php'; ?>

