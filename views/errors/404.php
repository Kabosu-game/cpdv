<?php
$pageTitle = 'Page non trouvée';
require_once __DIR__ . '/../layouts/header.php';
?>

<!-- Header Start -->
<div class="container-fluid bg-breadcrumb">
    <div class="container text-center py-5" style="max-width: 900px;">
        <h3 class="text-white display-3 mb-4">404</h3>
        <p class="text-white">Page non trouvée</p>
    </div>
</div>
<!-- Header End -->

<!-- 404 Start -->
<div class="container-fluid py-5">
    <div class="container py-5">
        <div class="text-center">
            <h1 class="display-1 fw-bold">404</h1>
            <h2 class="mb-4">Page non trouvée</h2>
            <p class="mb-4">La page que vous recherchez n'existe pas ou a été déplacée.</p>
            <a href="<?= APP_URL ?>/" class="btn btn-primary rounded-pill py-3 px-5">Retour à l'accueil</a>
        </div>
    </div>
</div>
<!-- 404 End -->

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>

