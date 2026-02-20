<?php
$pageTitle = 'Inviter mes amies';
$pageDescription = 'Invitez vos amies à rejoindre Copines de Voyage';
$currentPage = 'dashboard';
require_once __DIR__ . '/../layouts/header.php';
?>

<!-- Header Start -->
<div class="container-fluid bg-breadcrumb">
    <div class="container text-center py-5" style="max-width: 900px;">
        <h3 class="text-white display-3 mb-4">Inviter mes amies</h3>
        <p class="text-white">Partagez votre passion du voyage avec vos amies</p>
    </div>
</div>
<!-- Header End -->

<!-- Invite Friends Start -->
<div class="container-fluid py-5">
    <div class="container py-5">
        <?php if ($success = Session::flash('success')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i><?= htmlspecialchars($success) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if ($error = Session::flash('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i><?= htmlspecialchars($error) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="row">
            <div class="col-lg-8">
                <!-- Lien de parrainage -->
                <div class="bg-white rounded shadow-sm p-4 mb-4">
                    <h4 class="mb-3">Mon lien de parrainage</h4>
                    <div class="alert alert-info d-flex align-items-center mb-3">
                        <i class="fa fa-info-circle fa-2x me-3"></i>
                        <div>
                            <strong>Avantages du parrainage :</strong><br>
                            Lorsque l'une de vos amies va réserver son 1er voyage, vous recevrez une remise de <strong>75 €</strong>. 
                            Votre amie recevra une remise de bienvenue de <strong>35 €</strong>. 
                            <a href="<?= APP_URL ?>/conditions-parrainage" class="alert-link">Lire les conditions du Parrainage</a>.
                        </div>
                    </div>
                    <div class="input-group mb-3">
                        <input type="text" class="form-control" id="referralLink" value="<?= htmlspecialchars($referralLink) ?>" readonly>
                        <button class="btn btn-primary" type="button" onclick="copyReferralLink()">
                            <i class="fa fa-copy me-2"></i>Copier
                        </button>
                    </div>
                    <p class="text-muted small mb-0">
                        <i class="fa fa-share-alt me-2"></i>Partagez ce lien avec vos amies pour qu'elles bénéficient d'une remise de bienvenue et que vous receviez votre remise !
                    </p>
                </div>

                <div class="bg-white rounded shadow-sm p-4 mb-4">
                    <h4 class="mb-4">Envoyer des invitations</h4>
                    <form method="POST">
                        <div class="mb-3">
                            <label for="emails" class="form-label">Adresses email</label>
                            <textarea class="form-control" id="emails" name="emails" rows="4" placeholder="Entrez les adresses email séparées par des virgules&#10;Exemple: amie1@example.com, amie2@example.com" required></textarea>
                            <small class="text-muted">Séparez les adresses par des virgules</small>
                        </div>
                        <button type="submit" class="btn btn-primary rounded-pill">
                            <i class="fa fa-paper-plane me-2"></i>Envoyer les invitations
                        </button>
                    </form>
                </div>

                <div class="bg-white rounded shadow-sm p-4">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h4 class="mb-0">Mes invitations envoyées</h4>
                    </div>

                    <?php if (empty($invitations)): ?>
                        <div class="text-center py-5">
                            <i class="fa fa-user-plus fa-4x text-muted mb-3"></i>
                            <p class="text-muted">Vous n'avez pas encore envoyé d'invitations</p>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Email</th>
                                        <th>Date d'envoi</th>
                                        <th>Statut</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($invitations as $invitation): ?>
                                        <tr>
                                            <td><?= htmlspecialchars($invitation['email']) ?></td>
                                            <td><?= date('d/m/Y à H:i', strtotime($invitation['invited_at'])) ?></td>
                                            <td>
                                                <?php if ($invitation['registered_at']): ?>
                                                    <span class="badge bg-success">
                                                        <i class="fa fa-check me-1"></i>Inscrite
                                                    </span>
                                                <?php else: ?>
                                                    <span class="badge bg-warning">
                                                        <i class="fa fa-clock me-1"></i>En attente
                                                    </span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="bg-white rounded shadow-sm p-4">
                    <h5 class="mb-3">Pourquoi inviter vos amies ?</h5>
                    <ul class="list-unstyled">
                        <li class="mb-3">
                            <i class="fa fa-users fa-2x text-primary mb-2 d-block"></i>
                            <strong>Voyagez ensemble</strong>
                            <p class="text-muted small mb-0">Partagez vos expériences de voyage avec vos proches</p>
                        </li>
                        <li class="mb-3">
                            <i class="fa fa-gift fa-2x text-primary mb-2 d-block"></i>
                            <strong>Avantages exclusifs</strong>
                            <p class="text-muted small mb-0">Bénéficiez d'avantages spéciaux pour chaque amie inscrite</p>
                        </li>
                        <li class="mb-3">
                            <i class="fa fa-heart fa-2x text-primary mb-2 d-block"></i>
                            <strong>Créez des souvenirs</strong>
                            <p class="text-muted small mb-0">Vivez des moments inoubliables avec vos amies</p>
                        </li>
                    </ul>
                </div>

                <div class="bg-white rounded shadow-sm p-4 mt-4">
                    <h5 class="mb-3">Partager sur les réseaux</h5>
                    <p class="text-muted small mb-3">Invitez vos amies via les réseaux sociaux</p>
                    <div class="d-grid gap-2">
                        <a href="https://www.facebook.com/sharer/sharer.php?u=<?= urlencode($referralLink) ?>" target="_blank" class="btn btn-outline-primary rounded-pill">
                            <i class="fab fa-facebook me-2"></i>Partager sur Facebook
                        </a>
                        <a href="https://twitter.com/intent/tweet?url=<?= urlencode($referralLink) ?>&text=<?= urlencode('Rejoignez-moi sur Copines de Voyage et bénéficiez de 35€ de remise !') ?>" target="_blank" class="btn btn-outline-primary rounded-pill">
                            <i class="fab fa-twitter me-2"></i>Partager sur Twitter
                        </a>
                        <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?= urlencode($referralLink) ?>" target="_blank" class="btn btn-outline-primary rounded-pill">
                            <i class="fab fa-linkedin me-2"></i>Partager sur LinkedIn
                        </a>
                        <a href="https://wa.me/?text=<?= urlencode('Rejoignez-moi sur Copines de Voyage et bénéficiez de 35€ de remise ! ' . $referralLink) ?>" target="_blank" class="btn btn-outline-primary rounded-pill">
                            <i class="fab fa-whatsapp me-2"></i>Partager sur WhatsApp
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Invite Friends End -->

<script>
function copyReferralLink() {
    var copyText = document.getElementById("referralLink");
    copyText.select();
    copyText.setSelectionRange(0, 99999); // Pour mobile
    
    navigator.clipboard.writeText(copyText.value).then(function() {
        // Afficher un message de confirmation
        var btn = event.target.closest('button');
        var originalText = btn.innerHTML;
        btn.innerHTML = '<i class="fa fa-check me-2"></i>Copié !';
        btn.classList.remove('btn-primary');
        btn.classList.add('btn-success');
        
        setTimeout(function() {
            btn.innerHTML = originalText;
            btn.classList.remove('btn-success');
            btn.classList.add('btn-primary');
        }, 2000);
    }, function(err) {
        // Fallback pour les navigateurs plus anciens
        document.execCommand('copy');
        alert('Lien copié !');
    });
}
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>

