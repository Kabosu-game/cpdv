<?php
$pageTitle = 'Paramètres système';
$currentPage = 'admin-settings';
require_once __DIR__ . '/layouts/header.php';
?>

<div class="container-fluid p-4">
    <h2 class="mb-4">Paramètres système</h2>

    <form method="POST" action="<?= APP_URL ?>/admin/settings">
        <div class="row">
            <div class="col-lg-6">
                <!-- Coordonnées bancaires -->
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-white">
                        <h5 class="mb-0"><i class="fa fa-university text-primary me-2"></i>Coordonnées bancaires</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Nom du bénéficiaire</label>
                            <input type="text" name="setting_bank_name" class="form-control" value="<?= htmlspecialchars($settings['bank_name']['setting_value'] ?? 'Copines de Voyage') ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">IBAN</label>
                            <input type="text" name="setting_bank_iban" class="form-control" value="<?= htmlspecialchars($settings['bank_iban']['setting_value'] ?? '') ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">BIC</label>
                            <input type="text" name="setting_bank_bic" class="form-control" value="<?= htmlspecialchars($settings['bank_bic']['setting_value'] ?? '') ?>">
                        </div>
                    </div>
                </div>

                <!-- Instructions de paiement -->
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-white">
                        <h5 class="mb-0"><i class="fa fa-info-circle text-primary me-2"></i>Instructions de paiement</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Instructions</label>
                            <textarea name="setting_payment_instructions" class="form-control" rows="6"><?= htmlspecialchars($settings['payment_instructions']['setting_value'] ?? '') ?></textarea>
                            <small class="text-muted">Ces instructions seront affichées aux clients lors du paiement par virement bancaire.</small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <!-- Paramètres généraux -->
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-white">
                        <h5 class="mb-0"><i class="fa fa-cog text-primary me-2"></i>Paramètres généraux</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Email de contact</label>
                            <input type="email" name="setting_contact_email" class="form-control" value="<?= htmlspecialchars($settings['contact_email']['setting_value'] ?? 'contact@copineenvoyage.com') ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Téléphone de contact</label>
                            <input type="text" name="setting_contact_phone" class="form-control" value="<?= htmlspecialchars($settings['contact_phone']['setting_value'] ?? '') ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Numéro WhatsApp</label>
                            <input type="text" name="setting_whatsapp_number" class="form-control" value="<?= htmlspecialchars($settings['whatsapp_number']['setting_value'] ?? '') ?>" placeholder="33XXXXXXXXX">
                            <small class="text-muted">Numéro utilisé pour le bouton "Discuter" (format: 33XXXXXXXXX sans le +)</small>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Adresse</label>
                            <textarea name="setting_contact_address" class="form-control" rows="3"><?= htmlspecialchars($settings['contact_address']['setting_value'] ?? '') ?></textarea>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-end gap-2">
            <a href="<?= APP_URL ?>/admin" class="btn btn-outline-secondary">
                <i class="fa fa-times me-1"></i>Annuler
            </a>
            <button type="submit" class="btn btn-primary">
                <i class="fa fa-save me-1"></i>Enregistrer les paramètres
            </button>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/layouts/footer.php'; ?>

