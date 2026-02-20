<?php
$pageTitle = 'Mes cartes cadeaux';
$pageDescription = 'Gérez vos cartes cadeaux';
$currentPage = 'dashboard';
require_once __DIR__ . '/../layouts/header.php';
?>

<!-- Header Start -->
<div class="container-fluid bg-breadcrumb">
    <div class="container text-center py-5" style="max-width: 900px;">
        <h3 class="text-white display-3 mb-4">Mes cartes cadeaux</h3>
        <p class="text-white">Achetez ou utilisez vos cartes cadeaux</p>
    </div>
</div>
<!-- Header End -->

<!-- Gift Cards Start -->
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
                <div class="bg-white rounded shadow-sm p-4 mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h4 class="mb-0">Mes cartes cadeaux</h4>
                        <button class="btn btn-primary rounded-pill" data-bs-toggle="modal" data-bs-target="#purchaseGiftCardModal">
                            <i class="fa fa-gift me-2"></i>Acheter une carte cadeau
                        </button>
                    </div>

                    <?php if (empty($giftCards)): ?>
                        <div class="text-center py-5">
                            <i class="fa fa-gift fa-4x text-muted mb-3"></i>
                            <p class="text-muted">Vous n'avez pas encore de cartes cadeaux</p>
                            <button class="btn btn-primary rounded-pill" data-bs-toggle="modal" data-bs-target="#purchaseGiftCardModal">
                                Acheter ma première carte cadeau
                            </button>
                        </div>
                    <?php else: ?>
                        <div class="row g-3">
                            <?php foreach ($giftCards as $card): ?>
                                <div class="col-md-6">
                                    <div class="card border-<?= $card['is_used'] ? 'secondary' : 'primary' ?> h-100">
                                        <div class="card-body">
                                            <div class="d-flex justify-content-between align-items-start mb-3">
                                                <h5 class="card-title mb-0">
                                                    <i class="fa fa-gift text-primary me-2"></i>
                                                    Carte cadeau
                                                </h5>
                                                <?php if ($card['is_used']): ?>
                                                    <span class="badge bg-secondary">Utilisée</span>
                                                <?php else: ?>
                                                    <span class="badge bg-success">Active</span>
                                                <?php endif; ?>
                                            </div>
                                            <p class="text-muted mb-2"><strong>Code:</strong> <?= htmlspecialchars($card['code']) ?></p>
                                            <p class="mb-2"><strong>Montant:</strong> <?= number_format($card['amount'], 2, ',', ' ') ?> €</p>
                                            <?php if (!$card['is_used']): ?>
                                                <p class="mb-2"><strong>Reste:</strong> <?= number_format($card['remaining_amount'], 2, ',', ' ') ?> €</p>
                                            <?php endif; ?>
                                            <?php if ($card['message']): ?>
                                                <p class="text-muted mb-2"><em>"<?= htmlspecialchars($card['message']) ?>"</em></p>
                                            <?php endif; ?>
                                            <p class="text-muted small mb-0">
                                                <?php if ($card['purchased_by'] == $user['id']): ?>
                                                    Achetée le <?= date('d/m/Y', strtotime($card['created_at'])) ?>
                                                <?php else: ?>
                                                    Reçue le <?= date('d/m/Y', strtotime($card['created_at'])) ?>
                                                <?php endif; ?>
                                            </p>
                                            <?php if ($card['expires_at']): ?>
                                                <p class="text-muted small mb-0">
                                                    Expire le <?= date('d/m/Y', strtotime($card['expires_at'])) ?>
                                                </p>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="bg-white rounded shadow-sm p-4 mb-4">
                    <h5 class="mb-3">Appliquer un code</h5>
                    <form method="POST">
                        <input type="hidden" name="action" value="apply">
                        <div class="mb-3">
                            <input type="text" class="form-control" name="code" placeholder="Entrez le code de la carte cadeau" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 rounded-pill">
                            <i class="fa fa-check me-2"></i>Appliquer
                        </button>
                    </form>
                </div>

                <div class="bg-white rounded shadow-sm p-4">
                    <h5 class="mb-3">Comment ça marche ?</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><i class="fa fa-check text-primary me-2"></i>Achetez une carte cadeau pour offrir à vos proches</li>
                        <li class="mb-2"><i class="fa fa-check text-primary me-2"></i>Recevez une carte cadeau et appliquez le code</li>
                        <li class="mb-2"><i class="fa fa-check text-primary me-2"></i>Utilisez votre carte lors de la réservation</li>
                        <li class="mb-2"><i class="fa fa-check text-primary me-2"></i>Les cartes cadeaux sont valables 1 an</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Gift Cards End -->

<!-- Purchase Gift Card Modal -->
<div class="modal fade" id="purchaseGiftCardModal" tabindex="-1" aria-labelledby="purchaseGiftCardModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="purchaseGiftCardModalLabel">Acheter une carte cadeau</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="action" value="purchase">
                    <div class="mb-3">
                        <label for="amount" class="form-label">Montant (€)</label>
                        <input type="number" class="form-control" id="amount" name="amount" step="0.01" min="10" required>
                        <small class="text-muted">Montant minimum: 10 €</small>
                    </div>
                    <div class="mb-3">
                        <label for="message" class="form-label">Message (optionnel)</label>
                        <textarea class="form-control" id="message" name="message" rows="3" placeholder="Un message pour le destinataire..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary">Acheter</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>




