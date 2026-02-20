<?php
$pageTitle = 'Gestion des parrainages';
$currentPage = 'admin-referrals';
require_once __DIR__ . '/layouts/header.php';
?>

<div class="container-fluid p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Gestion des parrainages</h2>
        <div class="d-flex gap-2">
            <form method="GET" class="d-flex">
                <select name="status" class="form-select me-2">
                    <option value="">Tous les statuts</option>
                    <option value="pending" <?= $status === 'pending' ? 'selected' : '' ?>>En attente</option>
                    <option value="completed" <?= $status === 'completed' ? 'selected' : '' ?>>Complétés</option>
                </select>
                <input type="text" name="search" class="form-control me-2" placeholder="Rechercher..." value="<?= htmlspecialchars($search) ?>">
                <button type="submit" class="btn btn-primary">
                    <i class="fa fa-search"></i>
                </button>
            </form>
        </div>
    </div>

    <!-- Statistiques -->
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card stat-card bg-primary text-white shadow-sm">
                <div class="card-body">
                    <h6 class="text-white-50 mb-2">Total parrainages</h6>
                    <h2 class="mb-0"><?= number_format($stats['total_referrals'], 0, ',', ' ') ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card bg-success text-white shadow-sm">
                <div class="card-body">
                    <h6 class="text-white-50 mb-2">Complétés</h6>
                    <h2 class="mb-0"><?= number_format($stats['completed_referrals'], 0, ',', ' ') ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card bg-warning text-white shadow-sm">
                <div class="card-body">
                    <h6 class="text-white-50 mb-2">En attente</h6>
                    <h2 class="mb-0"><?= number_format($stats['pending_referrals'], 0, ',', ' ') ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card bg-info text-white shadow-sm">
                <div class="card-body">
                    <h6 class="text-white-50 mb-2">Bonus payés</h6>
                    <h2 class="mb-0"><?= number_format($stats['total_bonus_paid'], 2, ',', ' ') ?> €</h2>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <?php if (empty($referrals)): ?>
                <p class="text-muted text-center py-5">Aucun parrainage trouvé</p>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Marraine</th>
                                <th>Filleule</th>
                                <th>Code parrainage</th>
                                <th>Statut</th>
                                <th>Bonus payé le</th>
                                <th>Créé le</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($referrals as $referral): ?>
                                <tr>
                                    <td>#<?= $referral['id'] ?></td>
                                    <td>
                                        <strong><?= htmlspecialchars($referral['referrer_first_name'] . ' ' . $referral['referrer_last_name']) ?></strong><br>
                                        <small class="text-muted"><?= htmlspecialchars($referral['referrer_email']) ?></small>
                                    </td>
                                    <td>
                                        <strong><?= htmlspecialchars($referral['referred_first_name'] . ' ' . $referral['referred_last_name']) ?></strong><br>
                                        <small class="text-muted"><?= htmlspecialchars($referral['referred_email']) ?></small>
                                    </td>
                                    <td>
                                        <code class="bg-light p-2 rounded"><?= htmlspecialchars($referral['referral_code']) ?></code>
                                    </td>
                                    <td>
                                        <span class="badge bg-<?= $referral['bonus_paid_at'] ? 'success' : 'warning' ?>">
                                            <?= $referral['bonus_paid_at'] ? 'Complété' : 'En attente' ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?= $referral['bonus_paid_at'] ? date('d/m/Y H:i', strtotime($referral['bonus_paid_at'])) : '-' ?>
                                    </td>
                                    <td><?= date('d/m/Y H:i', strtotime($referral['created_at'])) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <?php if ($totalPages > 1): ?>
                    <nav>
                        <ul class="pagination justify-content-center">
                            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                                <li class="page-item <?= $i == $page ? 'active' : '' ?>">
                                    <a class="page-link" href="?page=<?= $i ?><?= $search ? '&search=' . urlencode($search) : '' ?><?= $status ? '&status=' . urlencode($status) : '' ?>"><?= $i ?></a>
                                </li>
                            <?php endfor; ?>
                        </ul>
                    </nav>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/layouts/footer.php'; ?>

