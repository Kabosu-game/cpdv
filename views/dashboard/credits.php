<?php
$pageTitle = 'Mes avoirs';
$pageDescription = 'Gérez vos avoirs et crédits';
$currentPage = 'dashboard';
require_once __DIR__ . '/../layouts/header.php';
?>

<!-- Header Start -->
<div class="container-fluid bg-breadcrumb">
    <div class="container text-center py-5" style="max-width: 900px;">
        <h3 class="text-white display-3 mb-4">Mes avoirs</h3>
        <p class="text-white">Consultez votre solde et l'historique de vos avoirs</p>
    </div>
</div>
<!-- Header End -->

<!-- Credits Start -->
<div class="container-fluid py-5">
    <div class="container py-5">
        <?php if ($success = Session::flash('success')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i><?= htmlspecialchars($success) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="row">
            <div class="col-lg-4 mb-4">
                <div class="bg-white rounded shadow-sm p-4 text-center">
                    <i class="fa fa-wallet fa-4x text-primary mb-3"></i>
                    <h2 class="text-primary mb-2"><?= number_format($credits, 2, ',', ' ') ?> €</h2>
                    <p class="text-muted mb-0">Solde disponible</p>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="bg-white rounded shadow-sm p-4">
                    <h4 class="mb-4">Historique des transactions</h4>

                    <?php if (empty($transactions)): ?>
                        <div class="text-center py-5">
                            <i class="fa fa-history fa-4x text-muted mb-3"></i>
                            <p class="text-muted">Aucune transaction pour le moment</p>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>Montant</th>
                                        <th>Raison</th>
                                        <th>Expiration</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($transactions as $transaction): ?>
                                        <tr>
                                            <td><?= date('d/m/Y', strtotime($transaction['created_at'])) ?></td>
                                            <td class="<?= $transaction['amount'] >= 0 ? 'text-success' : 'text-danger' ?>">
                                                <?= $transaction['amount'] >= 0 ? '+' : '' ?><?= number_format($transaction['amount'], 2, ',', ' ') ?> €
                                            </td>
                                            <td><?= htmlspecialchars($transaction['reason'] ?? 'Avoir') ?></td>
                                            <td><?= $transaction['expires_at'] ? date('d/m/Y', strtotime($transaction['expires_at'])) : 'Sans expiration' ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-12">
                <div class="bg-white rounded shadow-sm p-4">
                    <h5 class="mb-3">Comment utiliser mes avoirs ?</h5>
                    <p class="text-muted">Vos avoirs peuvent être utilisés lors de la réservation d'un voyage. Ils seront automatiquement appliqués au paiement.</p>
                    <ul class="list-unstyled">
                        <li class="mb-2"><i class="fa fa-check text-primary me-2"></i>Les avoirs sont appliqués automatiquement lors du paiement</li>
                        <li class="mb-2"><i class="fa fa-check text-primary me-2"></i>Certains avoirs peuvent avoir une date d'expiration</li>
                        <li class="mb-2"><i class="fa fa-check text-primary me-2"></i>Vous recevrez un avoir en cas d'annulation selon nos conditions</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Credits End -->

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>




