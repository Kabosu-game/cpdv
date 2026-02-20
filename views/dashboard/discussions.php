<?php
$pageTitle = 'Mes discussions';
$pageDescription = 'Discutez avec vos futures copines de voyage';
$currentPage = 'discussions';
require_once __DIR__ . '/../layouts/header.php';
?>

<!-- Header Start -->
<div class="container-fluid bg-breadcrumb">
    <div class="container text-center py-5" style="max-width: 900px;">
        <h3 class="text-white display-3 mb-4">Mes discussions</h3>
        <ol class="breadcrumb justify-content-center mb-0">
            <li class="breadcrumb-item"><a href="<?= APP_URL ?>/dashboard">Tableau de bord</a></li>
            <li class="breadcrumb-item active text-white">Mes discussions</li>
        </ol>    
    </div>
</div>
<!-- Header End -->

<!-- Discussions Start -->
<div class="container-fluid py-5">
    <div class="container py-5">
        <div class="bg-white rounded shadow-sm p-4">
            <h4 class="mb-4">Vos discussions avec les copines</h4>
            <?php if (empty($discussions)): ?>
                <div class="text-center py-5">
                    <i class="fa fa-comments fa-4x text-muted mb-3"></i>
                    <p class="text-muted">Vous n'avez pas encore de discussions</p>
                    <a href="<?= APP_URL ?>/destinations" class="btn btn-primary rounded-pill">Découvrir nos voyages</a>
                </div>
            <?php else: ?>
                <div class="list-group">
                    <?php foreach ($discussions as $discussion): ?>
                        <div class="list-group-item">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <h6 class="mb-1"><?= htmlspecialchars($discussion['first_name'] . ' ' . $discussion['last_name']) ?></h6>
                                    <p class="mb-1"><?= htmlspecialchars($discussion['message']) ?></p>
                                    <small class="text-muted"><?= date('d/m/Y à H:i', strtotime($discussion['created_at'])) ?></small>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<!-- Discussions End -->

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>

