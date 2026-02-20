<?php
$pageTitle = 'Inscription';
$pageDescription = 'Rejoignez Copines de Voyage et découvrez le monde entre femmes';
$currentPage = 'register';
require_once __DIR__ . '/../layouts/header.php';
?>

<!-- Header Start -->
<div class="container-fluid bg-breadcrumb">
    <div class="container text-center py-5" style="max-width: 900px;">
        <h3 class="text-white display-3 mb-4">Créer un compte</h3>
        <ol class="breadcrumb justify-content-center mb-0">
            <li class="breadcrumb-item"><a href="<?= APP_URL ?>/">Accueil</a></li>
            <li class="breadcrumb-item active text-white">Inscription</li>
        </ol>    
    </div>
</div>
<!-- Header End -->

<!-- Register Start -->
<div class="container-fluid py-5">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="bg-white rounded shadow-sm p-5">
                    <div class="text-center mb-4">
                        <h2 class="mb-3">Rejoignez la communauté Copines de Voyage</h2>
                        <p class="text-muted">Créez votre compte gratuitement et commencez à explorer le monde entre copines</p>
                    </div>

                    <?php if (isset($referral_code) && $referral_code): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fa fa-gift fa-2x me-3 float-start"></i>
                            <strong>Remise de bienvenue !</strong><br>
                            Vous bénéficiez d'une remise de <strong>35 €</strong> grâce au parrainage. Cette remise sera appliquée lors de votre première réservation !
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <?php if ($error = Session::flash('error')): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-circle me-2"></i><?= htmlspecialchars($error) ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <?php if ($errors = Session::flash('errors')): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-circle me-2"></i>
                            <ul class="mb-0">
                                <?php foreach ($errors as $error): ?>
                                    <li><?= htmlspecialchars($error) ?></li>
                                <?php endforeach; ?>
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="<?= APP_URL ?>/inscription">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control" id="first_name" name="first_name" placeholder="Prénom" required value="<?= htmlspecialchars($_POST['first_name'] ?? '') ?>">
                                    <label for="first_name">Prénom *</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control" id="last_name" name="last_name" placeholder="Nom" required value="<?= htmlspecialchars($_POST['last_name'] ?? '') ?>">
                                    <label for="last_name">Nom *</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-floating">
                                    <input type="email" class="form-control" id="email" name="email" placeholder="Email" required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                                    <label for="email">Email *</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="password" class="form-control" id="password" name="password" placeholder="Mot de passe" required minlength="<?= PASSWORD_MIN_LENGTH ?>">
                                    <label for="password">Mot de passe *</label>
                                    <small class="text-muted">Minimum <?= PASSWORD_MIN_LENGTH ?> caractères</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="tel" class="form-control" id="phone" name="phone" placeholder="Téléphone" value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>">
                                    <label for="phone">Téléphone</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="date" class="form-control" id="birth_date" name="birth_date" value="<?= htmlspecialchars($_POST['birth_date'] ?? '') ?>">
                                    <label for="birth_date">Date de naissance</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control" id="city" name="city" placeholder="Ville" value="<?= htmlspecialchars($_POST['city'] ?? '') ?>">
                                    <label for="city">Ville</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="terms" required>
                                    <label class="form-check-label" for="terms">
                                        J'accepte les <a href="<?= APP_URL ?>/conditions-generales" target="_blank">conditions générales</a> et la <a href="<?= APP_URL ?>/politique-de-confidentialite" target="_blank">politique de confidentialité</a> *
                                    </label>
                                </div>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary w-100 py-3 rounded-pill">
                                    <i class="fas fa-user-plus me-2"></i>Créer mon compte
                                </button>
                            </div>
                            <div class="col-12 text-center">
                                <p class="mb-0">Déjà un compte ? <a href="<?= APP_URL ?>/connexion" class="text-primary">Connectez-vous</a></p>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Register End -->

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>

