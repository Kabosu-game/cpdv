<?php
$pageTitle = 'Gestion des avoirs';
$currentPage = 'admin-credits';
require_once __DIR__ . '/layouts/header.php';
?>

<div class="container-fluid p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Gestion des avoirs</h2>
        <div class="d-flex gap-2">
            <form method="GET" class="d-flex">
                <select name="type" class="form-select me-2">
                    <option value="">Tous les types</option>
                    <option value="manual" <?= $type === 'manual' ? 'selected' : '' ?>>Manuel</option>
                    <option value="referral_welcome" <?= $type === 'referral_welcome' ? 'selected' : '' ?>>Parrainage (bienvenue)</option>
                    <option value="referral_bonus" <?= $type === 'referral_bonus' ? 'selected' : '' ?>>Parrainage (bonus)</option>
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
        <div class="col-md-4">
            <div class="card stat-card bg-primary text-white shadow-sm">
                <div class="card-body">
                    <h6 class="text-white-50 mb-2">Total crédits</h6>
                    <h2 class="mb-0"><?= number_format($stats['total_credits'], 2, ',', ' ') ?> €</h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stat-card bg-success text-white shadow-sm">
                <div class="card-body">
                    <h6 class="text-white-50 mb-2">Crédits utilisés</h6>
                    <h2 class="mb-0"><?= number_format($stats['used_credits'], 2, ',', ' ') ?> €</h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stat-card bg-info text-white shadow-sm">
                <div class="card-body">
                    <h6 class="text-white-50 mb-2">Crédits disponibles</h6>
                    <h2 class="mb-0"><?= number_format($stats['available_credits'], 2, ',', ' ') ?> €</h2>
                </div>
            </div>
        </div>
    </div>

    <!-- Formulaire d'ajout de crédit -->
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0"><i class="fa fa-plus me-2"></i>Ajouter un crédit manuellement</h5>
        </div>
        <div class="card-body">
            <form method="POST">
                <input type="hidden" name="add_credit" value="1">
                <div class="row">
                    <div class="col-md-4">
                        <label class="form-label">Utilisateur (email)</label>
                        <input type="email" name="user_email" class="form-control" placeholder="email@example.com" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Montant (€)</label>
                        <input type="number" name="amount" class="form-control" step="0.01" min="0.01" placeholder="0.00" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Description</label>
                        <input type="text" name="description" class="form-control" placeholder="Raison du crédit" required>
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
            <?php if (empty($credits)): ?>
                <p class="text-muted text-center py-5">Aucun crédit trouvé</p>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Utilisateur</th>
                                <th>Montant</th>
                                <th>Description</th>
                                <th>Type</th>
                                <th>Statut</th>
                                <th>Créé le</th>
                                <th>Utilisé le</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($credits as $credit): ?>
                                <tr>
                                    <td>#<?= $credit['id'] ?></td>
                                    <td>
                                        <?= htmlspecialchars($credit['first_name'] . ' ' . $credit['last_name']) ?><br>
                                        <small class="text-muted"><?= htmlspecialchars($credit['email']) ?></small>
                                    </td>
                                    <td class="fw-bold"><?= number_format($credit['amount'], 2, ',', ' ') ?> €</td>
                                    <td><?= htmlspecialchars($credit['description'] ?? '-') ?></td>
                                    <td>
                                        <span class="badge bg-secondary">
                                            <?= htmlspecialchars($credit['type'] ?? 'manual') ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-<?= $credit['used_at'] ? 'success' : 'warning' ?>">
                                            <?= $credit['used_at'] ? 'Utilisé' : 'Disponible' ?>
                                        </span>
                                    </td>
                                    <td><?= date('d/m/Y H:i', strtotime($credit['created_at'])) ?></td>
                                    <td>
                                        <?= $credit['used_at'] ? date('d/m/Y H:i', strtotime($credit['used_at'])) : '-' ?>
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
                                    <a class="page-link" href="?page=<?= $i ?><?= $search ? '&search=' . urlencode($search) : '' ?><?= $type ? '&type=' . urlencode($type) : '' ?>"><?= $i ?></a>
                                </li>
                            <?php endfor; ?>
                        </ul>
                    </nav>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
// Récupérer l'ID utilisateur depuis l'email
document.querySelector('form[method="POST"]').addEventListener('submit', function(e) {
    const emailInput = this.querySelector('input[name="user_email"]');
    const email = emailInput.value;
    
    if (email) {
        // Faire une requête pour obtenir l'ID utilisateur
        fetch('<?= APP_URL ?>/admin/users?search=' + encodeURIComponent(email))
            .then(response => response.text())
            .then(html => {
                // Parser la réponse pour trouver l'ID (simplifié, en production utiliser une API)
                // Pour l'instant, on laisse le backend gérer la recherche par email
            });
    }
});
</script>

<?php require_once __DIR__ . '/layouts/footer.php'; ?>




