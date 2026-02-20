<?php
$pageTitle = 'Paramètres';
$pageDescription = 'Gérez vos paramètres de compte';
$currentPage = 'settings';
require_once __DIR__ . '/../layouts/header.php';
?>

<!-- Header Start -->
<div class="container-fluid bg-breadcrumb">
    <div class="container text-center py-5" style="max-width: 900px;">
        <h3 class="text-white display-3 mb-4">Paramètres</h3>
        <ol class="breadcrumb justify-content-center mb-0">
            <li class="breadcrumb-item"><a href="<?= APP_URL ?>/dashboard">Tableau de bord</a></li>
            <li class="breadcrumb-item active text-white">Paramètres</li>
        </ol>    
    </div>
</div>
<!-- Header End -->

<!-- Settings Start -->
<div class="container-fluid py-5">
    <div class="container py-5">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <div class="bg-white rounded shadow-sm p-4">
                    <?php if ($success = Session::flash('success')): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle me-2"></i><?= htmlspecialchars($success) ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <h4 class="mb-4">Changer mon mot de passe</h4>
                    <form method="POST" action="<?= APP_URL ?>/parametres">
                        <div class="mb-3">
                            <div class="form-floating">
                                <input type="password" class="form-control" id="current_password" name="current_password" placeholder="Mot de passe actuel" required>
                                <label for="current_password">Mot de passe actuel *</label>
                            </div>
                        </div>
                        <div class="mb-3">
                            <div class="form-floating">
                                <input type="password" class="form-control" id="new_password" name="new_password" placeholder="Nouveau mot de passe" required minlength="<?= PASSWORD_MIN_LENGTH ?>">
                                <label for="new_password">Nouveau mot de passe *</label>
                            </div>
                        </div>
                        <div class="mb-3">
                            <div class="form-floating">
                                <input type="password" class="form-control" id="confirm_password" name="confirm_password" placeholder="Confirmer le mot de passe" required>
                                <label for="confirm_password">Confirmer le nouveau mot de passe *</label>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary rounded-pill py-3 px-5">
                            <i class="fas fa-save me-2"></i>Enregistrer
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Settings End -->

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>

