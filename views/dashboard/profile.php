<?php
$pageTitle = 'Mon profil';
$pageDescription = 'Gérez votre profil Copines de Voyage';
$currentPage = 'profile';
require_once __DIR__ . '/../layouts/header.php';
?>

<!-- Header Start -->
<div class="container-fluid bg-breadcrumb">
    <div class="container text-center py-5" style="max-width: 900px;">
        <h3 class="text-white display-3 mb-4">Mon profil</h3>
        <ol class="breadcrumb justify-content-center mb-0">
            <li class="breadcrumb-item"><a href="<?= APP_URL ?>/dashboard">Tableau de bord</a></li>
            <li class="breadcrumb-item active text-white">Mon profil</li>
        </ol>    
    </div>
</div>
<!-- Header End -->

<!-- Profile Start -->
<div class="container-fluid py-5">
    <div class="container py-5">
        <div class="row">
            <div class="col-lg-4 mb-4">
                <div class="bg-white rounded shadow-sm p-4 text-center">
                    <div class="position-relative d-inline-block mb-3">
                        <div id="avatar-preview" class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center mx-auto" style="width: 120px; height: 120px;">
                            <?php if (!empty($user['avatar'])): ?>
                                <img src="<?= APP_URL ?>/uploads/avatars/<?= htmlspecialchars($user['avatar']) ?>" alt="Avatar" class="rounded-circle" style="width: 120px; height: 120px; object-fit: cover;">
                            <?php else: ?>
                                <i class="fa fa-user fa-4x"></i>
                            <?php endif; ?>
                        </div>
                        <button type="button" class="btn btn-sm btn-primary position-absolute bottom-0 end-0 rounded-circle" onclick="document.getElementById('avatar').click()" style="width: 32px; height: 32px;">
                            <i class="fa fa-camera fa-sm"></i>
                        </button>
                    </div>
                    <h4><?= htmlspecialchars($user['first_name'] . ' ' . $user['last_name']) ?></h4>
                    <p class="text-muted"><?= htmlspecialchars($user['email']) ?></p>
                    <hr>
                    <div class="text-start">
                        <p><i class="fa fa-phone me-2 text-primary"></i><?= htmlspecialchars($user['phone'] ?? 'Non renseigné') ?></p>
                        <p><i class="fa fa-map-marker-alt me-2 text-primary"></i><?= htmlspecialchars($user['city'] ?? 'Non renseigné') ?></p>
                        <p><i class="fa fa-calendar me-2 text-primary"></i>Membre depuis <?= date('d/m/Y', strtotime($user['created_at'])) ?></p>
                    </div>
                </div>
            </div>
            <div class="col-lg-8">
                <div class="bg-white rounded shadow-sm p-4">
                    <?php if ($success = Session::flash('success')): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle me-2"></i><?= htmlspecialchars($success) ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <h4 class="mb-4">Modifier mon profil</h4>
                    <form method="POST" action="<?= APP_URL ?>/mon-profil" enctype="multipart/form-data">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control" id="first_name" name="first_name" placeholder="Prénom" required value="<?= htmlspecialchars($user['first_name']) ?>">
                                    <label for="first_name">Prénom *</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control" id="last_name" name="last_name" placeholder="Nom" required value="<?= htmlspecialchars($user['last_name']) ?>">
                                    <label for="last_name">Nom *</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-floating">
                                    <input type="email" class="form-control" id="email" value="<?= htmlspecialchars($user['email']) ?>" disabled>
                                    <label for="email">Email</label>
                                    <small class="text-muted">L'email ne peut pas être modifié</small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="tel" class="form-control" id="phone" name="phone" placeholder="Téléphone" value="<?= htmlspecialchars($user['phone'] ?? '') ?>">
                                    <label for="phone">Téléphone</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="date" class="form-control" id="birth_date" name="birth_date" value="<?= htmlspecialchars($user['birth_date'] ?? '') ?>">
                                    <label for="birth_date">Date de naissance</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control" id="city" name="city" placeholder="Ville" value="<?= htmlspecialchars($user['city'] ?? '') ?>">
                                    <label for="city">Ville</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control" id="country" name="country" placeholder="Pays" value="<?= htmlspecialchars($user['country'] ?? 'France') ?>">
                                    <label for="country">Pays</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-floating">
                                    <textarea class="form-control" id="bio" name="bio" placeholder="Biographie" style="height: 100px"><?= htmlspecialchars($user['bio'] ?? '') ?></textarea>
                                    <label for="bio">Biographie</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <label for="avatar" class="form-label">Photo de profil</label>
                                <input type="file" class="form-control" id="avatar" name="avatar" accept="image/*">
                                <small class="text-muted">Formats acceptés : JPG, PNG, GIF. Taille maximale : 2MB</small>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary rounded-pill py-3 px-5">
                                    <i class="fas fa-save me-2"></i>Enregistrer les modifications
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Profile End -->

<script>
document.getElementById('avatar').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const preview = document.getElementById('avatar-preview');
            preview.innerHTML = '<img src="' + e.target.result + '" alt="Avatar" class="rounded-circle" style="width: 120px; height: 120px; object-fit: cover;">';
        };
        reader.readAsDataURL(file);
    }
});
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>

