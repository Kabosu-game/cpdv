<?php
$pageTitle = 'Gestion des catégories';
$currentPage = 'admin-categories';
require_once __DIR__ . '/layouts/header.php';
?>

<div class="container-fluid p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Gestion des catégories</h2>
        <a href="<?= APP_URL ?>/admin/category-form" class="btn btn-success">
            <i class="fa fa-plus me-1"></i>Nouvelle catégorie
        </a>
    </div>

    <div class="row g-4">
        <?php if (empty($categories)): ?>
            <div class="col-12">
                <p class="text-muted text-center py-5">Aucune catégorie</p>
            </div>
        <?php else: ?>
            <?php foreach ($categories as $category): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card shadow-sm h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div>
                                    <h5 class="card-title mb-1">
                                        <?php if (!empty($category['icon'])): ?>
                                            <i class="fa <?= htmlspecialchars($category['icon']) ?> text-primary me-2"></i>
                                        <?php endif; ?>
                                        <?= htmlspecialchars($category['name'] ?? '') ?>
                                    </h5>
                                    <?php if (!empty($category['description'])): ?>
                                        <p class="text-muted small mb-0"><?= htmlspecialchars($category['description'] ?? '') ?></p>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <small class="text-muted d-block">Slug: <?= htmlspecialchars($category['slug'] ?? '') ?></small>
                                    <small class="text-muted">Ordre: <?= $category['sort_order'] ?? 0 ?></small>
                                    <?php if (!($category['is_active'] ?? 1)): ?>
                                        <span class="badge bg-secondary mt-1">Inactive</span>
                                    <?php endif; ?>
                                </div>
                                <div>
                                    <a href="<?= APP_URL ?>/admin/category-form?id=<?= $category['id'] ?>" class="btn btn-sm btn-outline-warning" title="Modifier">
                                        <i class="fa fa-edit"></i>
                                    </a>
                                    <a href="<?= APP_URL ?>/admin/category-delete?id=<?= $category['id'] ?>" class="btn btn-sm btn-outline-danger" title="Supprimer" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette catégorie ? Les voyages associés ne seront pas supprimés.')">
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

<?php require_once __DIR__ . '/layouts/footer.php'; ?>

