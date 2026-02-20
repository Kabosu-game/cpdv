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
                    <p class="text-muted mb-4">Rejoignez une discussion depuis la page d'un voyage pour échanger avec vos futures copines !</p>
                    <a href="<?= APP_URL ?>/destinations" class="btn btn-primary rounded-pill">Découvrir nos voyages</a>
                </div>
            <?php else: ?>
                <div class="row g-4">
                    <?php foreach ($discussions as $discussion): ?>
                        <div class="col-md-6 col-lg-4">
                            <div class="card h-100 shadow-sm">
                                <?php if ($discussion['image_url']): ?>
                                    <img src="<?= APP_URL ?>/<?= htmlspecialchars($discussion['image_url']) ?>" class="card-img-top" alt="<?= htmlspecialchars($discussion['trip_title']) ?>" style="height: 200px; object-fit: cover;">
                                <?php endif; ?>
                                <div class="card-body">
                                    <h5 class="card-title"><?= htmlspecialchars($discussion['trip_title']) ?></h5>
                                    <p class="card-text">
                                        <i class="fa fa-map-marker-alt text-primary me-2"></i><?= htmlspecialchars($discussion['destination']) ?><br>
                                        <?php if ($discussion['departure_date']): ?>
                                            <i class="fa fa-calendar text-primary me-2"></i>Départ le <?= date('d/m/Y', strtotime($discussion['departure_date'])) ?><br>
                                        <?php endif; ?>
                                        <i class="fa fa-comments text-primary me-2"></i><?= $discussion['message_count'] ?> message(s)
                                    </p>
                                </div>
                                <div class="card-footer bg-white border-top-0">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <small class="text-muted">
                                            Dernier message : <?= date('d/m/Y', strtotime($discussion['last_message_date'])) ?>
                                        </small>
                                        <a href="<?= APP_URL ?>/discussions?trip_id=<?= $discussion['trip_id'] ?><?= $discussion['departure_id'] ? '&departure_id=' . $discussion['departure_id'] : '' ?>" class="btn btn-primary btn-sm rounded-pill">
                                            Voir la discussion
                                        </a>
                                    </div>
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

