<?php
// S'assurer que APP_URL est défini
if (!defined('APP_URL')) {
    require_once __DIR__ . '/../../../config/database.php';
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title><?= $pageTitle ?? 'Administration' ?> - Copines de Voyage</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Jost:wght@500;600&family=Roboto&display=swap" rel="stylesheet"> 

    <!-- Icon Font Stylesheet -->
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css"/>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="<?= APP_URL ?>/css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="<?= APP_URL ?>/css/style.css" rel="stylesheet">
    
    <style>
        .admin-sidebar {
            min-height: 100vh;
            background: linear-gradient(135deg, #7D61D1 0%, #9D7FE1 100%);
            padding: 0;
        }
        .admin-sidebar .nav-link {
            color: rgba(255, 255, 255, 0.8);
            padding: 15px 20px;
            border-left: 3px solid transparent;
            transition: all 0.3s;
        }
        .admin-sidebar .nav-link:hover,
        .admin-sidebar .nav-link.active {
            background: rgba(255, 255, 255, 0.1);
            color: #fff;
            border-left-color: #fff;
        }
        .admin-content {
            background: #f8f9fa;
            min-height: 100vh;
        }
        .stat-card {
            border-radius: 10px;
            transition: transform 0.3s;
        }
        .stat-card:hover {
            transform: translateY(-5px);
        }
    </style>
</head>
<body>

    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 admin-sidebar">
                <div class="p-4">
                    <h4 class="text-white mb-4">
                        <i class="fa fa-shield-alt me-2"></i>Administration
                    </h4>
                    <nav class="nav flex-column">
                        <a class="nav-link <?= ($currentPage ?? '') === 'admin-dashboard' ? 'active' : '' ?>" href="<?= APP_URL ?>/admin">
                            <i class="fa fa-tachometer-alt me-2"></i>Tableau de bord
                        </a>
                        <a class="nav-link <?= ($currentPage ?? '') === 'admin-users' ? 'active' : '' ?>" href="<?= APP_URL ?>/admin/users">
                            <i class="fa fa-users me-2"></i>Utilisateurs
                        </a>
                        <a class="nav-link <?= ($currentPage ?? '') === 'admin-trips' ? 'active' : '' ?>" href="<?= APP_URL ?>/admin/trips">
                            <i class="fa fa-map-marked-alt me-2"></i>Voyages
                        </a>
                        <a class="nav-link <?= ($currentPage ?? '') === 'admin-reservations' ? 'active' : '' ?>" href="<?= APP_URL ?>/admin/reservations">
                            <i class="fa fa-calendar-check me-2"></i>Réservations
                        </a>
                        <a class="nav-link <?= ($currentPage ?? '') === 'admin-categories' ? 'active' : '' ?>" href="<?= APP_URL ?>/admin/categories">
                            <i class="fa fa-tags me-2"></i>Catégories
                        </a>
                        <a class="nav-link <?= ($currentPage ?? '') === 'admin-collections' ? 'active' : '' ?>" href="<?= APP_URL ?>/admin/collections">
                            <i class="fa fa-th me-2"></i>Collections
                        </a>
                        <a class="nav-link <?= ($currentPage ?? '') === 'admin-continents' ? 'active' : '' ?>" href="<?= APP_URL ?>/admin/continents">
                            <i class="fa fa-globe me-2"></i>Continents
                        </a>
                        <a class="nav-link <?= ($currentPage ?? '') === 'admin-countries' ? 'active' : '' ?>" href="<?= APP_URL ?>/admin/countries">
                            <i class="fa fa-map-marker-alt me-2"></i>Pays
                        </a>
                        <hr class="text-white">
                        <a class="nav-link <?= ($currentPage ?? '') === 'admin-alerts' ? 'active' : '' ?>" href="<?= APP_URL ?>/admin/alerts">
                            <i class="fa fa-bell me-2"></i>Alertes
                        </a>
                        <a class="nav-link <?= ($currentPage ?? '') === 'admin-credits' ? 'active' : '' ?>" href="<?= APP_URL ?>/admin/credits">
                            <i class="fa fa-wallet me-2"></i>Avoirs
                        </a>
                        <a class="nav-link <?= ($currentPage ?? '') === 'admin-gift-cards' ? 'active' : '' ?>" href="<?= APP_URL ?>/admin/gift-cards">
                            <i class="fa fa-gift me-2"></i>Cartes cadeaux
                        </a>
                        <a class="nav-link <?= ($currentPage ?? '') === 'admin-referrals' ? 'active' : '' ?>" href="<?= APP_URL ?>/admin/referrals">
                            <i class="fa fa-user-plus me-2"></i>Parrainages
                        </a>
                        <hr class="text-white">
                        <a class="nav-link <?= ($currentPage ?? '') === 'admin-settings' ? 'active' : '' ?>" href="<?= APP_URL ?>/admin/settings">
                            <i class="fa fa-cog me-2"></i>Paramètres
                        </a>
                        <hr class="text-white">
                        <a class="nav-link" href="<?= APP_URL ?>/">
                            <i class="fa fa-home me-2"></i>Retour au site
                        </a>
                        <a class="nav-link" href="<?= APP_URL ?>/admin/logout">
                            <i class="fa fa-sign-out-alt me-2"></i>Déconnexion
                        </a>
                    </nav>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-md-9 col-lg-10 admin-content">
                <!-- Top Bar -->
                <div class="bg-white shadow-sm p-3 mb-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><?= $pageTitle ?? 'Administration' ?></h5>
                        <div class="d-flex align-items-center">
                            <span class="me-3">
                                <i class="fa fa-user-circle me-2"></i>
                                <?= htmlspecialchars($user['first_name'] . ' ' . $user['last_name']) ?>
                            </span>
                            <a href="<?= APP_URL ?>/admin/logout" class="btn btn-sm btn-outline-danger">
                                <i class="fa fa-sign-out-alt me-1"></i>Déconnexion
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Flash Messages -->
                <?php if (Session::has('success')): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <?= Session::get('success') ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                <?php if (Session::has('error')): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <?= Session::get('error') ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

