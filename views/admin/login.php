<?php
// S'assurer que APP_URL est défini
if (!defined('APP_URL')) {
    require_once __DIR__ . '/../../config/database.php';
}
require_once __DIR__ . '/../../app/Session.php';
$pageTitle = 'Connexion Admin';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title><?= $pageTitle ?> - Copines de Voyage</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Jost:wght@500;600&family=Roboto&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css"/>
    <link href="<?= APP_URL ?>/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= APP_URL ?>/css/style.css" rel="stylesheet">
</head>
<body>

<div class="container-fluid py-5" style="min-height: 100vh; background: linear-gradient(135deg, #7D61D1 0%, #9D7FE1 100%);">
    <div class="container">
        <div class="row justify-content-center align-items-center" style="min-height: 80vh;">
            <div class="col-md-6 col-lg-4">
                <div class="bg-white rounded shadow-lg p-5">
                    <div class="text-center mb-4">
                        <i class="fa fa-shield-alt fa-4x text-primary mb-3"></i>
                        <h3 class="mb-2">Administration</h3>
                        <p class="text-muted">Copines de Voyage</p>
                    </div>

                    <?php 
                    if (!class_exists('Session')) {
                        require_once __DIR__ . '/../../app/Session.php';
                    }
                    if (Session::has('error')): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <?= Session::get('error') ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="<?= APP_URL ?>/admin/login">
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" required autofocus>
                        </div>
                        <div class="mb-4">
                            <label for="password" class="form-label">Mot de passe</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 rounded-pill py-2">
                            <i class="fa fa-sign-in-alt me-2"></i>Se connecter
                        </button>
                    </form>

                    <div class="text-center mt-4">
                        <a href="<?= APP_URL ?>/" class="text-muted small">
                            <i class="fa fa-arrow-left me-1"></i>Retour au site
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- JavaScript Libraries -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

