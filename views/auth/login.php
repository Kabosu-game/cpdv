<?php
$pageTitle = 'Connexion';
$pageDescription = 'Connectez-vous à votre compte Copines de Voyage';
$currentPage = 'login';
require_once __DIR__ . '/../layouts/header.php';
?>

<!-- Header Start -->
<div class="container-fluid bg-breadcrumb">
    <div class="container text-center py-5" style="max-width: 900px;">
        <h3 class="text-white display-3 mb-4">Connexion</h3>
        <ol class="breadcrumb justify-content-center mb-0">
            <li class="breadcrumb-item"><a href="<?= APP_URL ?>/">Accueil</a></li>
            <li class="breadcrumb-item active text-white">Connexion</li>
        </ol>    
    </div>
</div>
<!-- Header End -->

<!-- Login Start -->
<div class="container-fluid py-5">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="bg-white rounded shadow-sm p-5">
                    <div class="text-center mb-4">
                        <h2 class="mb-3">Connectez-vous</h2>
                        <p class="text-muted">Accédez à votre espace personnel et découvrez vos voyages</p>
                    </div>

                    <?php if ($error = Session::flash('error')): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-circle me-2"></i><?= htmlspecialchars($error) ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <?php if ($success = Session::flash('success')): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle me-2"></i><?= htmlspecialchars($success) ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="<?= APP_URL ?>/connexion">
                        <div class="mb-3">
                            <div class="form-floating">
                                <input type="email" class="form-control" id="email" name="email" placeholder="Email" required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                                <label for="email">Email</label>
                            </div>
                        </div>
                        <div class="mb-3">
                            <div class="form-floating">
                                <input type="password" class="form-control" id="password" name="password" placeholder="Mot de passe" required>
                                <label for="password">Mot de passe</label>
                            </div>
                        </div>
                        <div class="mb-3 d-flex justify-content-between align-items-center">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="remember" name="remember">
                                <label class="form-check-label" for="remember">Se souvenir de moi</label>
                            </div>
                            <a href="<?= APP_URL ?>/mot-de-passe-oublie" class="text-primary small">Mot de passe oublié ?</a>
                        </div>
                        <div class="mb-3">
                            <button type="submit" class="btn btn-primary w-100 py-3 rounded-pill">
                                <i class="fas fa-sign-in-alt me-2"></i>Se connecter
                            </button>
                        </div>
                        <div class="text-center">
                            <p class="mb-0">Pas encore de compte ? <a href="<?= APP_URL ?>/inscription" class="text-primary">Inscrivez-vous gratuitement</a></p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Login End -->

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>

