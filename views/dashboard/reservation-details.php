<?php
$pageTitle = 'Détails de la réservation';
$pageDescription = 'Détails de votre réservation';
$currentPage = 'reservations';
require_once __DIR__ . '/../layouts/header.php';
?>

<!-- Header Start -->
<div class="container-fluid bg-breadcrumb">
    <div class="container text-center py-5" style="max-width: 900px;">
        <h3 class="text-white display-3 mb-4">Détails de la réservation</h3>
        <ol class="breadcrumb justify-content-center mb-0">
            <li class="breadcrumb-item"><a href="<?= APP_URL ?>/dashboard">Tableau de bord</a></li>
            <li class="breadcrumb-item"><a href="<?= APP_URL ?>/mes-reservations">Mes réservations</a></li>
            <li class="breadcrumb-item active text-white">Détails</li>
        </ol>    
    </div>
</div>
<!-- Header End -->

<!-- Reservation Details Start -->
<div class="container-fluid py-5">
    <div class="container py-5">
        <div class="row">
            <div class="col-lg-8">
                <div class="bg-white rounded shadow-sm p-4 mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h4 class="mb-0">Réservation #<?= $reservation['id'] ?></h4>
                        <span class="badge bg-<?= $reservation['status'] === 'confirmed' ? 'success' : ($reservation['status'] === 'pending' ? 'warning' : ($reservation['status'] === 'draft' ? 'secondary' : 'danger')) ?> fs-6">
                            <?= ucfirst($reservation['status']) ?>
                        </span>
                    </div>
                    
                    <hr>
                    
                    <!-- Informations du voyage -->
                    <div class="mb-4">
                        <h5 class="mb-3"><i class="fa fa-map-marked-alt text-primary me-2"></i>Voyage</h5>
                        <div class="row">
                            <div class="col-md-6">
                                <p class="mb-2"><strong>Destination :</strong> <?= htmlspecialchars($reservation['trip_title'] ?? 'Voyage #' . $reservation['trip_id'] ?? '') ?></p>
                                <p class="mb-2"><strong>Lieu :</strong> <?= htmlspecialchars($reservation['destination'] ?? 'Non spécifié') ?></p>
                                <p class="mb-2"><strong>Durée :</strong> <?= $reservation['duration_days'] ?? 'N/A' ?> jours</p>
                            </div>
                            <div class="col-md-6">
                                <?php 
                                // Afficher la date de départ depuis trip_departures
                                $departureDate = $reservation['departure_date'] ?? null;
                                if ($departureDate && $departureDate !== '0000-00-00' && $departureDate !== '1970-01-01'): 
                                ?>
                                    <p class="mb-2"><strong>Date de départ :</strong> <?= date('d/m/Y', strtotime($departureDate)) ?></p>
                                <?php endif; ?>
                                <?php 
                                $returnDate = $reservation['return_date'] ?? null;
                                if ($returnDate && $returnDate !== '0000-00-00' && $returnDate !== '1970-01-01'): 
                                ?>
                                    <p class="mb-2"><strong>Date de retour :</strong> <?= date('d/m/Y', strtotime($returnDate)) ?></p>
                                <?php endif; ?>
                                <p class="mb-2"><strong>Nombre de personnes :</strong> <?= $reservation['number_of_people'] ?? 1 ?></p>
                            </div>
                        </div>
                        <div class="d-flex gap-2 mt-2">
                            <?php if ($reservation['trip_slug']): ?>
                                <a href="<?= APP_URL ?>/destination?slug=<?= htmlspecialchars($reservation['trip_slug'] ?? '') ?>" class="btn btn-sm btn-outline-primary">
                                    <i class="fa fa-eye me-1"></i>Voir le voyage
                                </a>
                            <?php endif; ?>
                            <?php if ($reservation['departure_id']): ?>
                                <a href="<?= APP_URL ?>/discussions?trip_id=<?= $reservation['trip_id'] ?>&departure_id=<?= $reservation['departure_id'] ?>" class="btn btn-sm btn-primary">
                                    <i class="fa fa-comments me-1"></i>Discuter avec les copines
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <hr>
                    
                    <!-- Informations du vol -->
                    <?php if ($reservation['flight_id'] || $reservation['departure_airport']): ?>
                        <div class="mb-4">
                            <h5 class="mb-3"><i class="fa fa-plane text-primary me-2"></i>Vol</h5>
                            <?php if ($reservation['flight_id'] && $reservation['airline']): ?>
                                <div class="row">
                                    <div class="col-md-6">
                                        <p class="mb-2"><strong>Compagnie :</strong> <?= htmlspecialchars($reservation['airline'] ?? '') ?></p>
                                        <?php if (!empty($reservation['flight_number'])): ?>
                                            <p class="mb-2"><strong>Numéro de vol :</strong> <?= htmlspecialchars($reservation['flight_number']) ?></p>
                                        <?php endif; ?>
                                        <p class="mb-2"><strong>Départ de :</strong> <?= htmlspecialchars($reservation['departure_airport'] ?? '') ?></p>
                                        <p class="mb-2"><strong>Arrivée à :</strong> <?= htmlspecialchars($reservation['arrival_airport'] ?? '') ?></p>
                                    </div>
                                    <div class="col-md-6">
                                        <?php if (!empty($reservation['flight_departure_date']) && $reservation['flight_departure_date'] !== '0000-00-00'): ?>
                                            <p class="mb-2"><strong>Date de départ :</strong> <?= date('d/m/Y', strtotime($reservation['flight_departure_date'])) ?></p>
                                        <?php endif; ?>
                                        <?php if (!empty($reservation['departure_time'])): ?>
                                            <p class="mb-2"><strong>Heure de départ :</strong> <?= date('H:i', strtotime($reservation['departure_time'])) ?></p>
                                        <?php endif; ?>
                                        <?php if (!empty($reservation['flight_return_date']) && $reservation['flight_return_date'] !== '0000-00-00'): ?>
                                            <p class="mb-2"><strong>Date de retour :</strong> <?= date('d/m/Y', strtotime($reservation['flight_return_date'])) ?></p>
                                        <?php endif; ?>
                                        <?php if (!empty($reservation['flight_price']) && floatval($reservation['flight_price']) > 0): ?>
                                            <p class="mb-2"><strong>Prix du vol :</strong> <?= number_format($reservation['flight_price'], 2, ',', ' ') ?> €</p>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php else: ?>
                                <?php if (!empty($reservation['departure_airport'])): ?>
                                    <p class="mb-2"><strong>Aéroport de départ :</strong> <?= htmlspecialchars($reservation['departure_airport'] ?? '') ?></p>
                                <?php endif; ?>
                                <?php if (!empty($reservation['flight_price']) && floatval($reservation['flight_price']) > 0): ?>
                                    <p class="mb-2"><strong>Prix du vol :</strong> <?= number_format($reservation['flight_price'], 2, ',', ' ') ?> €</p>
                                <?php endif; ?>
                            <?php endif; ?>
                        </div>
                        
                        <hr>
                    <?php endif; ?>
                    
                    <!-- Informations du passager -->
                    <div class="mb-4">
                        <h5 class="mb-3"><i class="fa fa-user text-primary me-2"></i>Passager</h5>
                        <div class="row">
                            <div class="col-md-6">
                                <p class="mb-2"><strong>Nom :</strong> <?= htmlspecialchars($reservation['passenger_last_name'] ?? $user['last_name'] ?? 'Non renseigné') ?></p>
                                <p class="mb-2"><strong>Prénom :</strong> <?= htmlspecialchars($reservation['passenger_first_name'] ?? $user['first_name'] ?? 'Non renseigné') ?></p>
                                <p class="mb-2"><strong>Email :</strong> <?= htmlspecialchars($reservation['passenger_email'] ?? $user['email'] ?? 'Non renseigné') ?></p>
                            </div>
                            <div class="col-md-6">
                                <p class="mb-2"><strong>Téléphone :</strong> <?= htmlspecialchars($reservation['passenger_phone'] ?? $user['phone'] ?? 'Non renseigné') ?></p>
                                <?php if ($reservation['passenger_birth_date']): ?>
                                    <p class="mb-2"><strong>Date de naissance :</strong> <?= date('d/m/Y', strtotime($reservation['passenger_birth_date'])) ?></p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    
                    <hr>
                    
                    <!-- Assurance -->
                    <?php if ($reservation['insurance_enabled']): ?>
                        <div class="mb-4">
                            <h5 class="mb-3"><i class="fa fa-shield-alt text-primary me-2"></i>Assurance</h5>
                            <p class="mb-2"><strong>Assurance TOUS RISQUES :</strong> Oui</p>
                            <p class="mb-2"><strong>Prix :</strong> <?= number_format($reservation['insurance_price'], 2, ',', ' ') ?> €</p>
                            <p class="small text-muted mb-0">
                                <i class="fa fa-info-circle me-1"></i>
                                Annulation pour toute cause personnelle justifiée, couverture frais médicaux, assurance départs manqués, bagages abîmés, assistance 24/24 et 7j/7
                            </p>
                        </div>
                        
                        <hr>
                    <?php endif; ?>
                    
                    <!-- Notes -->
                    <?php if ($reservation['notes']): ?>
                        <div class="mb-4">
                            <h5 class="mb-3"><i class="fa fa-sticky-note text-primary me-2"></i>Notes</h5>
                            <p class="mb-0"><?= nl2br(htmlspecialchars($reservation['notes'] ?? '')) ?></p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Sidebar -->
            <div class="col-lg-4">
                <div class="bg-white rounded shadow-sm p-4 sticky-top" style="top: 100px;">
                    <h5 class="mb-4">Récapitulatif</h5>
                    
                    <div class="d-flex justify-content-between mb-2">
                        <span>Prix de base</span>
                        <span><?= number_format($reservation['base_price'], 2, ',', ' ') ?> €</span>
                    </div>
                    
                    <?php if ($reservation['flight_price'] > 0): ?>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Vol</span>
                            <span><?= number_format($reservation['flight_price'], 2, ',', ' ') ?> €</span>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ($reservation['insurance_enabled']): ?>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Assurance</span>
                            <span><?= number_format($reservation['insurance_price'], 2, ',', ' ') ?> €</span>
                        </div>
                    <?php endif; ?>
                    
                    <hr>
                    
                    <div class="d-flex justify-content-between mb-4">
                        <strong>Total</strong>
                        <strong class="text-primary h5 mb-0"><?= number_format($reservation['total_price'], 2, ',', ' ') ?> €</strong>
                    </div>
                    
                    <!-- Statut du paiement -->
                    <div class="mb-4">
                        <h6 class="mb-2">Statut du paiement</h6>
                        <span class="badge bg-<?= $reservation['payment_status'] === 'paid' ? 'success' : 'warning' ?> fs-6">
                            <?= ucfirst($reservation['payment_status']) ?>
                        </span>
                    </div>
                    
                    <?php if ($reservation['payment_status'] === 'pending' && $reservation['payment_method'] === 'bank_transfer'): ?>
                        <div class="alert alert-info">
                            <h6 class="alert-heading">Paiement par virement bancaire</h6>
                            <?php if ($reservation['bank_transfer_reference']): ?>
                                <p class="mb-1"><strong>Référence :</strong> <?= htmlspecialchars($reservation['bank_transfer_reference'] ?? '') ?></p>
                            <?php endif; ?>
                            <p class="mb-1"><strong>Bénéficiaire :</strong> <?= htmlspecialchars($payment_settings['bank_beneficiary'] ?? 'Copines de Voyage') ?></p>
                            <p class="mb-1"><strong>IBAN :</strong> <?= htmlspecialchars($payment_settings['bank_iban'] ?? '') ?></p>
                            <p class="mb-0"><strong>BIC :</strong> <?= htmlspecialchars($payment_settings['bank_bic'] ?? '') ?></p>
                        </div>
                    <?php endif; ?>
                    
                    <!-- Dates -->
                    <div class="mb-4">
                        <h6 class="mb-2">Dates importantes</h6>
                        <p class="mb-1 small"><strong>Réservation créée :</strong><br><?= date('d/m/Y à H:i', strtotime($reservation['created_at'])) ?></p>
                        <?php if ($reservation['updated_at'] && $reservation['updated_at'] !== $reservation['created_at']): ?>
                            <p class="mb-0 small"><strong>Dernière mise à jour :</strong><br><?= date('d/m/Y à H:i', strtotime($reservation['updated_at'])) ?></p>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Actions -->
                    <div class="d-grid gap-2">
                        <a href="<?= APP_URL ?>/mes-reservations" class="btn btn-outline-secondary">
                            <i class="fa fa-arrow-left me-1"></i>Retour aux réservations
                        </a>
                        <?php if ($reservation['trip_slug']): ?>
                            <a href="<?= APP_URL ?>/destination?slug=<?= htmlspecialchars($reservation['trip_slug'] ?? '') ?>" class="btn btn-outline-primary">
                                <i class="fa fa-eye me-1"></i>Voir le voyage
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Reservation Details End -->

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>

