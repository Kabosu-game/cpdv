<?php
$pageTitle = 'Gestion des cartes cadeaux';
$currentPage = 'admin-gift-cards';
require_once __DIR__ . '/layouts/header.php';
?>

<div class="container-fluid p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Gestion des cartes cadeaux</h2>
        <div class="d-flex gap-2">
            <form method="GET" class="d-flex">
                <select name="status" class="form-select me-2">
                    <option value="">Tous les statuts</option>
                    <option value="available" <?= $status === 'available' ? 'selected' : '' ?>>Disponibles</option>
                    <option value="used" <?= $status === 'used' ? 'selected' : '' ?>>Utilisées</option>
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
                    <h6 class="text-white-50 mb-2">Total cartes</h6>
                    <h2 class="mb-0"><?= number_format($stats['total_cards'], 0, ',', ' ') ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card bg-success text-white shadow-sm">
                <div class="card-body">
                    <h6 class="text-white-50 mb-2">Cartes utilisées</h6>
                    <h2 class="mb-0"><?= number_format($stats['used_cards'], 0, ',', ' ') ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card bg-info text-white shadow-sm">
                <div class="card-body">
                    <h6 class="text-white-50 mb-2">Cartes disponibles</h6>
                    <h2 class="mb-0"><?= number_format($stats['available_cards'], 0, ',', ' ') ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card stat-card bg-warning text-white shadow-sm">
                <div class="card-body">
                    <h6 class="text-white-50 mb-2">Valeur totale</h6>
                    <h2 class="mb-0"><?= number_format($stats['total_value'], 2, ',', ' ') ?> €</h2>
                </div>
            </div>
        </div>
    </div>

    <!-- Formulaire de création de carte cadeau -->
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0"><i class="fa fa-gift me-2"></i>Créer une carte cadeau</h5>
        </div>
        <div class="card-body">
            <form method="POST">
                <input type="hidden" name="create_gift_card" value="1">
                <div class="row">
                    <div class="col-md-4">
                        <label class="form-label">Bénéficiaire (email)</label>
                        <input type="email" name="user_email" class="form-control" placeholder="email@example.com" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Montant (€)</label>
                        <input type="number" name="amount" class="form-control" step="0.01" min="0.01" placeholder="0.00" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Message (optionnel)</label>
                        <input type="text" name="message" class="form-control" placeholder="Message personnalisé">
                    </div>
                    <div class="col-md-1 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fa fa-plus"></i>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <?php if (empty($giftCards)): ?>
                <p class="text-muted text-center py-5">Aucune carte cadeau trouvée</p>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Code</th>
                                <th>Bénéficiaire</th>
                                <th>Montant</th>
                                <th>Message</th>
                                <th>Achetée par</th>
                                <th>Statut</th>
                                <th>Créée le</th>
                                <th>Utilisée le</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($giftCards as $card): ?>
                                <tr>
                                    <td>
                                        <code class="bg-light p-2 rounded"><?= htmlspecialchars($card['code']) ?></code>
                                    </td>
                                    <td>
                                        <?= htmlspecialchars($card['first_name'] . ' ' . $card['last_name']) ?><br>
                                        <small class="text-muted"><?= htmlspecialchars($card['owner_email']) ?></small>
                                    </td>
                                    <td class="fw-bold"><?= number_format($card['amount'], 2, ',', ' ') ?> €</td>
                                    <td><?= htmlspecialchars($card['message'] ?? '-') ?></td>
                                    <td>
                                        <?php if ($card['buyer_email']): ?>
                                            <?= htmlspecialchars($card['buyer_first_name'] . ' ' . $card['buyer_last_name']) ?><br>
                                            <small class="text-muted"><?= htmlspecialchars($card['buyer_email']) ?></small>
                                        <?php else: ?>
                                            <span class="text-muted">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <span class="badge bg-<?= $card['used_at'] ? 'success' : 'warning' ?>">
                                            <?= $card['used_at'] ? 'Utilisée' : 'Disponible' ?>
                                        </span>
                                    </td>
                                    <td><?= date('d/m/Y H:i', strtotime($card['created_at'])) ?></td>
                                    <td>
                                        <?= $card['used_at'] ? date('d/m/Y H:i', strtotime($card['used_at'])) : '-' ?>
                                    </td>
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




