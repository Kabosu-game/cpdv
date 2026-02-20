<?php
$pageTitle = 'Réservation - ' . htmlspecialchars($trip['title']);
$pageDescription = 'Réservez votre voyage ' . htmlspecialchars($trip['title']);
$currentPage = 'reservation';
require_once __DIR__ . '/../layouts/header.php';
?>
<style>
/* Responsivité prix des vols et excursions */
.min-width-0 { min-width: 0; }
#flights-list .card-body,
#flights-list .form-check-label { overflow-wrap: break-word; }
.reservation-price-block { max-width: 100%; }
.flight-city-badge { background-color: #7D61D1; color: #fff !important; padding: 0.2em 0.5em; border-radius: 4px; font-size: 0.85em; white-space: nowrap; }
@media (max-width: 767.98px) {
    .reservation-price-block { width: 100%; }
}
</style>
<!-- Header Start -->
<div class="container-fluid bg-breadcrumb">
    <div class="container text-center py-5" style="max-width: 900px;">
        <h3 class="text-white display-3 mb-4">Réservation</h3>
        <ol class="breadcrumb justify-content-center mb-0">
            <li class="breadcrumb-item"><a href="<?= APP_URL ?>/">Accueil</a></li>
            <li class="breadcrumb-item"><a href="<?= APP_URL ?>/destinations">Destinations</a></li>
            <li class="breadcrumb-item active text-white">Réservation</li>
        </ol>    
    </div>
</div>
<!-- Header End -->

<!-- Reservation Form Start -->
<div class="container-fluid py-5">
    <div class="container py-5">
        <div class="row g-4 align-items-start">
            <!-- Colonne gauche : étapes -->
            <div class="col-lg-8 col-xl-8 order-2 order-lg-1">
                <!-- Progress Steps -->
                <div class="bg-white rounded shadow-sm p-4 mb-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <?php 
                        $step1Completed = ($reservation['step_completed'] ?? 0) >= 1;
                        $step2Completed = ($reservation['step_completed'] ?? 0) >= 2;
                        $step3Completed = ($reservation['step_completed'] ?? 0) >= 3;
                        ?>
                        <div class="step-item text-center flex-fill <?= $step1Completed ? 'active' : '' ?>">
                            <div class="step-number rounded-circle <?= $step1Completed ? 'bg-primary' : 'bg-secondary' ?> text-white d-inline-flex align-items-center justify-content-center mb-2" style="width: 40px; height: 40px;">1</div>
                            <div class="step-label small">Départ & Vol</div>
                        </div>
                        <div class="step-connector flex-fill mx-2" style="height: 2px; background: <?= $step1Completed ? '#7D61D1' : '#ddd' ?>;"></div>
                        <div class="step-item text-center flex-fill <?= $step2Completed ? 'active' : '' ?>">
                            <div class="step-number rounded-circle <?= $step2Completed ? 'bg-primary' : 'bg-secondary' ?> text-white d-inline-flex align-items-center justify-content-center mb-2" style="width: 40px; height: 40px;">2</div>
                            <div class="step-label small">Assurance</div>
                        </div>
                        <div class="step-connector flex-fill mx-2" style="height: 2px; background: <?= $step2Completed ? '#7D61D1' : '#ddd' ?>;"></div>
                        <div class="step-item text-center flex-fill <?= $step3Completed ? 'active' : '' ?>">
                            <div class="step-number rounded-circle <?= $step3Completed ? 'bg-primary' : 'bg-secondary' ?> text-white d-inline-flex align-items-center justify-content-center mb-2" style="width: 40px; height: 40px;">3</div>
                            <div class="step-label small">Identité</div>
                        </div>
                    </div>
                </div>

                <!-- Step 1: Departure, Airport & Flight Selection -->
                <div class="step-content bg-white rounded shadow-sm p-4 mb-4" id="step1" style="display: block;">
                    <h4 class="mb-4">Étape 1 : Choisissez votre départ et votre vol</h4>
                    <p class="text-muted mb-4" id="step1-description">Sélectionnez d'abord votre date de départ, puis votre ville de départ, et enfin votre vol</p>
                    
                    <?php if ($trip['flight_included']): ?>
                        <div class="alert alert-info mb-4">
                            <i class="fa fa-info-circle me-2"></i><strong>Note :</strong> Le vol est inclus dans le prix de base du voyage. Vous pouvez néanmoins choisir un vol spécifique ci-dessous.
                        </div>
                    <?php endif; ?>
                        
                    <!-- 1. Sélection du départ -->
                    <div class="mb-4" id="departures-section" style="display: block;">
                        <label class="form-label fw-bold">1. Choisissez votre date de départ *</label>
                        <div id="departures-list" class="d-flex flex-column gap-3">
                            <?php if (!empty($departures)): ?>
                                <?php foreach ($departures as $departure): ?>
                                    <?php 
                                    $isFull = !$departure['is_active'] || ($departure['available_spots'] ?? 0) <= 0;
                                    ?>
                                    <div class="card border-2 border-secondary departure-card <?= $isFull ? 'opacity-50' : '' ?>" 
                                         data-departure-id="<?= $departure['id'] ?>"
                                         style="cursor: <?= $isFull ? 'not-allowed' : 'pointer' ?>;">
                                        <div class="card-body">
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="departure_id" 
                                                       id="departure_<?= $departure['id'] ?>" 
                                                       value="<?= $departure['id'] ?>" 
                                                       data-price="<?= $departure['price'] ?>"
                                                       <?= $isFull ? 'disabled' : '' ?>>
                                                <label class="form-check-label w-100" for="departure_<?= $departure['id'] ?>" onclick="event.stopPropagation();">
                                                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                                                        <div class="min-width-0">
                                                            <strong><?= date('d/m/Y', strtotime($departure['departure_date'])) ?></strong>
                                                            <?php if ($departure['return_date']): ?>
                                                                <br><small class="text-muted">Retour : <?= date('d/m/Y', strtotime($departure['return_date'])) ?></small>
                                                            <?php endif; ?>
                                                            <?php if ($departure['price']): ?>
                                                                <br><span class="text-primary fw-bold"><?= number_format($departure['price'], 2, ',', ' ') ?> €</span>
                                                            <?php endif; ?>
                                                        </div>
                                                        <?php if ($isFull): ?>
                                                            <span class="badge bg-danger">Complet</span>
                                                        <?php elseif ($departure['is_guaranteed']): ?>
                                                            <span class="badge bg-success">Garanti</span>
                                                        <?php endif; ?>
                                                    </div>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div class="alert alert-warning">
                                    <i class="fa fa-info-circle me-2"></i>Aucun départ disponible pour ce voyage.
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <!-- Départ sélectionné (affiché après sélection) -->
                    <div class="mb-4" id="selected-departure-display" style="display: none;">
                        <div class="card border-primary bg-light">
                            <div class="card-body">
                                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                                    <div class="min-width-0">
                                        <small class="text-muted d-block mb-1">Départ sélectionné :</small>
                                        <strong id="selected-departure-date"></strong>
                                        <span id="selected-departure-return" class="text-muted"></span>
                                        <div class="mt-1">
                                            <span class="text-primary fw-bold" id="selected-departure-price"></span>
                                        </div>
                                    </div>
                                    <button type="button" class="btn btn-sm btn-outline-secondary flex-shrink-0" onclick="changeDeparture()">
                                        <i class="fa fa-edit me-1"></i>Modifier
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- 2. Sélection de la ville/aéroport -->
                    <div class="mb-4" id="airport-selection" style="display: none;">
                        <label class="form-label fw-bold">2. Choisissez votre ville de départ *</label>
                        <div id="airports-list" class="d-flex flex-column gap-3">
                            <div class="alert alert-info">
                                <i class="fa fa-spinner fa-spin me-2"></i>Chargement des villes disponibles...
                            </div>
                        </div>
                    </div>
                    
                    <!-- 3. Sélection du vol -->
                    <div class="mb-4" id="flights-selection" style="display: none;">
                        <label class="form-label fw-bold">3. Choisissez votre vol *</label>
                        <div id="flights-list">
                            <div class="alert alert-info">
                                <i class="fa fa-spinner fa-spin me-2"></i>Chargement des vols disponibles...
                            </div>
                        </div>
                    </div>
                    
                    <input type="hidden" name="departure_id" id="departure_id" value="">
                    <input type="hidden" name="selected_airport" id="selected_airport" value="">
                    
                    <div class="mt-4">
                        <button type="button" class="btn btn-primary rounded-pill px-5" id="continue-step1" onclick="saveStep(1, event)">Continuer</button>
                    </div>
                </div>

                <!-- Step 2: Insurance -->
                <div class="step-content bg-white rounded shadow-sm p-4 mb-4" id="step2" style="display: none;">
                    <h4 class="mb-4">Étape 2 : Ajoutez une assurance</h4>
                    <p class="text-muted mb-4">Protégez votre voyage. Vous ne pourrez plus souscrire après votre réservation.</p>
                    
                    <div class="row g-4">
                        <!-- Option "Sans assurance" -->
                        <div class="col-md-6">
                            <div class="card h-100 border-2 <?= ($reservation['insurance_enabled'] == 0) ? 'border-primary' : 'border-secondary' ?>" style="cursor: pointer;" onclick="selectInsurance(0, 0)">
                                <div class="card-body text-center p-4">
                                    <h5 class="card-title">Sans assurance</h5>
                                    <p class="card-text text-muted">Vous ne souhaitez pas souscrire d'assurance</p>
                                    <div class="form-check d-flex justify-content-center">
                                        <input class="form-check-input" type="radio" name="insurance" id="insurance_no" value="0" <?= ($reservation['insurance_enabled'] == 0) ? 'checked' : '' ?> onchange="updateSummaryInsurance(0)">
                                        <label class="form-check-label ms-2" for="insurance_no">
                                            <strong>0,00 €</strong>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Assurances spécifiques au voyage -->
                        <?php if (!empty($trip_insurances)): ?>
                            <?php foreach ($trip_insurances as $insurance): ?>
                                <?php 
                                $insuranceId = $insurance['id'];
                                $insurancePrice = floatval($insurance['price'] ?? 0);
                                // Vérifier si cette assurance est sélectionnée
                                $isSelected = ($reservation['insurance_enabled'] ?? 0) == 1 && 
                                              abs(floatval($reservation['insurance_price'] ?? 0) - $insurancePrice) < 0.01;
                                $features = !empty($insurance['features']) ? explode("\n", $insurance['features']) : [];
                                ?>
                                <div class="col-md-6">
                                    <div class="card h-100 border-2 <?= $isSelected ? 'border-primary' : 'border-secondary' ?>" style="cursor: pointer;" onclick="selectInsurance(<?= $insuranceId ?>, <?= $insurancePrice ?>)">
                                        <div class="card-body text-center p-4">
                                            <?php if (!empty($insurance['logo_url'])): ?>
                                                <div class="mb-3">
                                                    <img src="<?= htmlspecialchars($insurance['logo_url']) ?>" alt="<?= htmlspecialchars($insurance['name']) ?>" style="max-height: 50px;" onerror="this.style.display='none'">
                                                </div>
                                            <?php endif; ?>
                                            <h5 class="card-title"><?= htmlspecialchars($insurance['name']) ?></h5>
                                            <?php if (!empty($insurance['description'])): ?>
                                                <p class="card-text text-muted small"><?= nl2br(htmlspecialchars($insurance['description'])) ?></p>
                                            <?php endif; ?>
                                            <?php if (!empty($features)): ?>
                                                <ul class="text-start small text-muted">
                                                    <?php foreach ($features as $feature): ?>
                                                        <?php if (trim($feature)): ?>
                                                            <li><?= htmlspecialchars(trim($feature)) ?></li>
                                                        <?php endif; ?>
                                                    <?php endforeach; ?>
                                                </ul>
                                            <?php endif; ?>
                                            <div class="form-check d-flex justify-content-center mt-3">
                                                <input class="form-check-input" type="radio" name="insurance" id="insurance_<?= $insuranceId ?>" value="<?= $insuranceId ?>" data-price="<?= $insurancePrice ?>" <?= $isSelected ? 'checked' : '' ?> onchange="updateSummaryInsurance(<?= $insurancePrice ?>)">
                                                <label class="form-check-label ms-2" for="insurance_<?= $insuranceId ?>">
                                                    <strong>
                                                        <?php if ($insurancePrice > 0): ?>
                                                            <?= number_format($insurancePrice, 2, ',', ' ') ?> €
                                                        <?php else: ?>
                                                            Gratuit
                                                        <?php endif; ?>
                                                    </strong>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                    
                    <div class="mt-4">
                        <button type="button" class="btn btn-outline-secondary rounded-pill px-4 me-2" onclick="previousStep(2)">Précédent</button>
                        <button type="button" class="btn btn-primary rounded-pill px-5" id="continue-step2" onclick="saveStep(2, event)">Continuer</button>
                    </div>
                </div>

                <!-- Step 3: Identity -->
                <div class="step-content bg-white rounded shadow-sm p-4 mb-4" id="step3" style="display: none;">
                    <h4 class="mb-4">Étape 3 : Renseignez votre identité</h4>
                    
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Prénom *</label>
                            <input type="text" name="first_name" id="first_name" class="form-control" value="<?= htmlspecialchars($reservation['passenger_first_name'] ?? $user['first_name'] ?? '') ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Nom *</label>
                            <input type="text" name="last_name" id="last_name" class="form-control" value="<?= htmlspecialchars($reservation['passenger_last_name'] ?? $user['last_name'] ?? '') ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email *</label>
                            <input type="email" name="email" id="email" class="form-control" value="<?= htmlspecialchars($reservation['passenger_email'] ?? $user['email'] ?? '') ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Téléphone *</label>
                            <input type="tel" name="phone" id="phone" class="form-control" value="<?= htmlspecialchars($reservation['passenger_phone'] ?? $user['phone'] ?? '') ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Date de naissance *</label>
                            <input type="date" name="birth_date" id="birth_date" class="form-control" value="<?= htmlspecialchars($reservation['passenger_birth_date'] ?? $user['birth_date'] ?? '') ?>" required>
                        </div>
                    </div>
                    
                    <div class="mt-4">
                        <button type="button" class="btn btn-outline-secondary rounded-pill px-4 me-2" onclick="previousStep(3)">Précédent</button>
                        <button type="button" class="btn btn-primary rounded-pill px-5" onclick="saveStep(3, event)">Continuer</button>
                    </div>
                </div>

                <!-- Step 4: Payment -->
                <div class="step-content bg-white rounded shadow-sm p-4 mb-4" id="step4" style="display: none;">
                    <h4 class="mb-4">Étape 4 : Paiement</h4>
                    
                    <div class="alert alert-info">
                        <h5 class="alert-heading">Paiement par virement bancaire</h5>
                        <p class="mb-2">Pour finaliser votre réservation, veuillez effectuer un virement bancaire aux coordonnées suivantes :</p>
                        <hr>
                        <div class="row">
                            <div class="col-md-6">
                                <p class="mb-1"><strong>Bénéficiaire :</strong></p>
                                <p><?= htmlspecialchars($payment_settings['bank_beneficiary'] ?? 'Copines de Voyage') ?></p>
                                <p class="mb-1"><strong>IBAN :</strong></p>
                                <p><?= htmlspecialchars($payment_settings['bank_iban'] ?? '') ?></p>
                                <p class="mb-1"><strong>BIC :</strong></p>
                                <p><?= htmlspecialchars($payment_settings['bank_bic'] ?? '') ?></p>
                            </div>
                            <div class="col-md-6">
                                <p class="mb-1"><strong>Montant :</strong></p>
                                <p class="h4 text-primary" id="total-amount"><?= number_format($reservation['total_price'], 2, ',', ' ') ?> €</p>
                                <p class="mb-1"><strong>Référence :</strong></p>
                                <p id="transfer-reference">À générer après confirmation</p>
                            </div>
                        </div>
                        <p class="mb-0 small text-muted"><?= htmlspecialchars($payment_settings['payment_instructions'] ?? 'Votre réservation sera confirmée dès réception du virement. Vous recevrez un email de confirmation.') ?></p>
                    </div>
                    
                    <div class="mt-4">
                        <button type="button" class="btn btn-outline-secondary rounded-pill px-4 me-2" onclick="previousStep(4)">Précédent</button>
                        <button type="button" class="btn btn-primary rounded-pill px-5" id="btn-confirm-reservation" onclick="confirmReservation()">Confirmer la réservation</button>
                    </div>
                </div>
            </div>
            
            <!-- Récapitulatif : côte à côte avec les étapes (toujours visible à droite) -->
            <div class="col-lg-4 col-xl-4 order-1 order-lg-2">
                <div class="bg-white rounded shadow-sm p-4 reservation-recap sticky-top" style="top: 100px;">
                    <h5 class="mb-4">Récapitulatif</h5>
                    
                    <div class="mb-3">
                        <h6><?= htmlspecialchars($trip['title']) ?></h6>
                        <p class="small text-muted mb-0"><?= htmlspecialchars($trip['destination']) ?> - <?= $trip['duration_days'] ?> jours</p>
                    </div>
                    
                    <hr>
                    
                    <div class="d-flex justify-content-between mb-2">
                        <span>Prix de base</span>
                        <span id="summary-base-price">0,00 €</span>
                    </div>
                    
                    <div class="d-flex justify-content-between mb-2" id="summary-flight" style="display: none;">
                        <span id="summary-flight-label">Vol</span>
                        <span id="summary-flight-price">0,00 €</span>
                    </div>
                    
                    <div class="d-flex justify-content-between mb-2" id="summary-insurance" style="display: none;">
                        <span>Assurance</span>
                        <span id="summary-insurance-price">0,00 €</span>
                    </div>
                    
                    <div class="d-flex justify-content-between mb-2">
                        <span>Frais de dossier</span>
                        <span>35,00 €</span>
                    </div>
                    
                    <hr>
                    
                    <div class="d-flex justify-content-between">
                        <strong>Total</strong>
                        <strong class="text-primary" id="summary-total">0,00 €</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Reservation Form End -->

<script>
// ============================================================================
// CONSTANTES ET VARIABLES GLOBALES
// ============================================================================

const tripId = <?= json_encode($trip['id']) ?>;
const reservationId = <?= json_encode($reservation['id']) ?>;
const currentStep = <?= json_encode($reservation['step_completed'] ?? 0) ?>;
const flightIncluded = <?= json_encode($trip['flight_included'] ?? false) ?>;
const hasFlightsOrExtras = <?= json_encode($has_flights_or_extras ?? true) ?>;

// Variables pour le récapitulatif
let summaryBasePrice = 0;
let summaryFlightSupplement = 0; // Supplément du vol par rapport au prix de base
let summaryInsurancePrice = 0;

// ============================================================================
// FONCTION PRINCIPALE : SAVE STEP
// ============================================================================

function saveStep(step, event) {
    console.log('=== saveStep appelée avec step:', step);
    
    if (event) {
        event.preventDefault();
        event.stopPropagation();
    }
    
    // Validation avant envoi
    if (!validateStep(step)) {
        return false;
    }
    
    const formData = new FormData();
    formData.append('step', step);
    formData.append('trip_id', tripId);
    formData.append('reservation_id', reservationId);
    
    // Ajouter les données spécifiques à chaque étape
    addStepDataToForm(step, formData);
    
    // Afficher un loader sur le bouton
    const continueButton = showButtonLoader(event);
    
    console.log('Envoi de l\'étape', step, 'avec les données:', Object.fromEntries(formData));
    
    fetch('<?= APP_URL ?>/reservation/save-step', {
        method: 'POST',
        body: formData,
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => handleFetchResponse(response))
    .then(data => {
        hideButtonLoader(continueButton);
        
        if (data && data.success) {
            const nextStep = step < 3 ? step + 1 : 4;
            console.log('Étape sauvegardée avec succès, passage à l\'étape', nextStep);
            
            updateSummaryTotal();
            
            setTimeout(function() {
                showStep(nextStep);
                window.scrollTo({ top: 0, behavior: 'smooth' });
            }, 100);
        } else {
            const errorMessage = data?.message || 'Une erreur est survenue';
            alert('Erreur : ' + errorMessage);
            console.error('Erreur serveur:', data);
        }
    })
    .catch(error => {
        hideButtonLoader(continueButton);
        console.error('Erreur complète:', error);
        alert('Une erreur est survenue : ' + error.message);
    });
    
    return false;
}

// ============================================================================
// VALIDATION DES ÉTAPES
// ============================================================================

function validateStep(step) {
    if (step === 1) {
        const selectedDeparture = document.querySelector('input[name="departure_id"]:checked');
        
        if (!selectedDeparture) {
            alert('Veuillez sélectionner une date de départ');
            return false;
        }
        
        // Si on a des vols/excursions, vérifier la sélection
        if (hasFlightsOrExtras) {
            const selectedExcursion = document.querySelector('input[name="excursion_id"]:checked');
            
            if (!selectedExcursion) {
                // Pas d'excursion sélectionnée, vérifier les vols
                const airportSelection = document.getElementById('airport-selection');
                const airportsList = document.getElementById('airports-list');
                
                if (airportSelection && airportSelection.style.display !== 'none') {
                    const noOptionsMessage = airportsList?.querySelector('.alert-warning');
                    
                    if (!noOptionsMessage || !noOptionsMessage.textContent.includes('Aucune option disponible')) {
                        const selectedAirport = document.querySelector('input[name="departure_airport"]:checked');
                        const selectedFlight = document.querySelector('input[name="flight_id"]:checked');
                        
                        if (!selectedAirport) {
                            alert('Veuillez sélectionner une ville de départ');
                            return false;
                        }
                        if (!selectedFlight) {
                            alert('Veuillez sélectionner un vol');
                            return false;
                        }
                    }
                }
            }
        }
    } else if (step === 3) {
        const firstName = document.getElementById('first_name')?.value?.trim();
        const lastName = document.getElementById('last_name')?.value?.trim();
        const email = document.getElementById('email')?.value?.trim();
        const phone = document.getElementById('phone')?.value?.trim();
        const birthDate = document.getElementById('birth_date')?.value;
        
        if (!firstName || !lastName || !email || !phone) {
            alert('Veuillez remplir tous les champs obligatoires (prénom, nom, email, téléphone).');
            return false;
        }
        if (!birthDate) {
            alert('Veuillez renseigner votre date de naissance.');
            return false;
        }
    }
    
    return true;
}

// ============================================================================
// AJOUT DES DONNÉES AU FORMULAIRE
// ============================================================================

function addStepDataToForm(step, formData) {
    if (step === 1) {
        const selectedDeparture = document.querySelector('input[name="departure_id"]:checked');
        const selectedExcursion = document.querySelector('input[name="excursion_id"]:checked');
        const selectedAirport = document.querySelector('input[name="departure_airport"]:checked');
        const selectedFlight = document.querySelector('input[name="flight_id"]:checked');
        
        if (selectedDeparture) {
            formData.append('departure_id', selectedDeparture.value);
        }
        
        if (selectedExcursion) {
            formData.append('excursion_id', selectedExcursion.value);
        } else {
            if (selectedAirport) {
                formData.append('departure_airport', selectedAirport.value);
            }
            if (selectedFlight) {
                formData.append('flight_id', selectedFlight.value);
            }
        }
    } else if (step === 2) {
        const insuranceValue = document.querySelector('input[name="insurance"]:checked')?.value || '0';
        formData.append('insurance', insuranceValue);
        
        const selectedInsurance = document.querySelector('input[name="insurance"]:checked');
        let insurancePrice = 0;
        if (selectedInsurance && selectedInsurance.value !== '0') {
            insurancePrice = parseFloat(selectedInsurance.getAttribute('data-price')) || 0;
        }
        updateSummaryInsurance(insurancePrice);
    } else if (step === 3) {
        formData.append('first_name', document.getElementById('first_name').value);
        formData.append('last_name', document.getElementById('last_name').value);
        formData.append('email', document.getElementById('email').value);
        formData.append('phone', document.getElementById('phone').value);
        formData.append('birth_date', document.getElementById('birth_date').value);
    }
}

// ============================================================================
// GESTION DES LOADERS
// ============================================================================

function showButtonLoader(event) {
    if (!event || !event.target) return null;
    
    const button = event.target;
    button.dataset.originalText = button.innerHTML;
    button.disabled = true;
    button.innerHTML = '<i class="fa fa-spinner fa-spin me-2"></i>Enregistrement...';
    return button;
}

function hideButtonLoader(button) {
    if (!button) return;
    
    button.disabled = false;
    if (button.dataset.originalText) {
        button.innerHTML = button.dataset.originalText;
    }
}

// ============================================================================
// GESTION DES RÉPONSES FETCH
// ============================================================================

function handleFetchResponse(response) {
    console.log('Réponse reçue, status:', response.status);
    
    if (!response.ok) {
        return response.text().then(text => {
            console.error('Erreur HTTP:', response.status, text);
            throw new Error('Erreur HTTP: ' + response.status);
        });
    }
    
    const contentType = response.headers.get('content-type');
    if (!contentType || !contentType.includes('application/json')) {
        return response.text().then(text => {
            console.error('Réponse non-JSON:', text);
            throw new Error('Réponse invalide du serveur');
        });
    }
    
    return response.json();
}

// ============================================================================
// NAVIGATION ENTRE LES ÉTAPES
// ============================================================================

function showStep(step) {
    console.log('=== showStep appelée avec step:', step);
    
    // Masquer toutes les étapes
    document.querySelectorAll('.step-content').forEach(el => {
        el.style.display = 'none';
    });
    
    // Afficher l'étape demandée
    const stepEl = document.getElementById('step' + step);
    if (stepEl) {
        stepEl.style.display = 'block';
        console.log('✅ Étape affichée:', stepEl.id);
    } else {
        console.error('❌ Élément step' + step + ' non trouvé!');
    }
    
    // Mettre à jour la barre de progression
    updateProgressBar(step);
    
    // Scroll vers le haut
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

function previousStep(step) {
    if (step > 1) {
        showStep(step - 1);
    }
}

function updateProgressBar(currentStepNumber) {
    const stepNumbers = document.querySelectorAll('.step-number');
    const stepConnectors = document.querySelectorAll('.step-connector');
    
    stepNumbers.forEach((stepNumber, index) => {
        const stepNum = index + 1;
        if (stepNum <= currentStepNumber) {
            stepNumber.classList.remove('bg-secondary');
            stepNumber.classList.add('bg-primary');
        } else {
            stepNumber.classList.remove('bg-primary');
            stepNumber.classList.add('bg-secondary');
        }
    });
    
    stepConnectors.forEach((connector, index) => {
        const stepNum = index + 1;
        if (stepNum < currentStepNumber) {
            connector.style.background = '#7D61D1';
        } else {
            connector.style.background = '#ddd';
        }
    });
}

// ============================================================================
// GESTION DES DÉPARTS
// ============================================================================

function selectDeparture(departureId) {
    console.log('selectDeparture appelée avec departureId:', departureId);
    const radio = document.getElementById('departure_' + departureId);
    if (radio && !radio.disabled) {
        radio.checked = true;
        radio.dispatchEvent(new Event('change'));
        handleDepartureSelection(departureId);
    }
}

function handleDepartureSelection(departureId) {
    console.log('=== handleDepartureSelection appelée avec departureId:', departureId);
    
    if (!departureId) {
        console.error('departureId est vide ou undefined');
        return;
    }
    
    const radio = document.getElementById('departure_' + departureId);
    if (!radio) {
        console.error('Radio button non trouvé pour departureId:', departureId);
        return;
    }
    
    radio.checked = true;
    
    // Mettre à jour l'apparence des cartes
    document.querySelectorAll('#departures-list .card').forEach(card => {
        card.classList.remove('border-primary');
        card.classList.add('border-secondary');
    });
    
    const selectedCard = radio.closest('.card');
    if (selectedCard) {
        selectedCard.classList.remove('border-secondary');
        selectedCard.classList.add('border-primary');
    }
    
    // Mettre à jour le champ hidden
    document.getElementById('departure_id').value = departureId;
    
    // Mettre à jour le prix de base dans le récapitulatif
    updateSummaryBasePriceFromDeparture(departureId);
    
    // Afficher le départ sélectionné
    displaySelectedDeparture(selectedCard);
    
    // Masquer la section des départs
    document.getElementById('departures-section').style.display = 'none';
    
    // Charger les options pour ce départ (vols ou excursions)
    loadOptionsForDeparture(departureId);
    
    // Afficher la section appropriée
    document.getElementById('airport-selection').style.display = 'block';
    document.getElementById('flights-selection').style.display = 'none';
}

function displaySelectedDeparture(card) {
    if (!card) return;
    
    const dateElement = card.querySelector('strong');
    const returnElement = card.querySelector('small.text-muted');
    const priceElement = card.querySelector('.text-primary');
    
    const departureDate = dateElement ? dateElement.textContent.trim() : '';
    const returnDate = returnElement ? returnElement.textContent.trim() : '';
    const departurePrice = priceElement ? priceElement.textContent.trim() : '';
    
    const selectedDateEl = document.getElementById('selected-departure-date');
    const selectedReturnEl = document.getElementById('selected-departure-return');
    const selectedPriceEl = document.getElementById('selected-departure-price');
    const selectedDisplayEl = document.getElementById('selected-departure-display');
    
    if (selectedDateEl) selectedDateEl.textContent = departureDate;
    if (selectedReturnEl) selectedReturnEl.textContent = returnDate ? ' - ' + returnDate : '';
    if (selectedPriceEl) selectedPriceEl.textContent = departurePrice;
    if (selectedDisplayEl) selectedDisplayEl.style.display = 'block';
}

function changeDeparture() {
    // Réafficher la section des départs
    document.getElementById('departures-section').style.display = 'block';
    document.getElementById('selected-departure-display').style.display = 'none';
    
    // Masquer les sections des villes et vols
    document.getElementById('airport-selection').style.display = 'none';
    document.getElementById('flights-selection').style.display = 'none';
    
    // Réinitialiser les sélections
    document.getElementById('departure_id').value = '';
    document.getElementById('selected_airport').value = '';
    document.querySelectorAll('input[name="departure_id"]').forEach(radio => radio.checked = false);
    document.querySelectorAll('input[name="departure_airport"]').forEach(radio => radio.checked = false);
    document.querySelectorAll('input[name="flight_id"]').forEach(radio => radio.checked = false);
    
    // Réinitialiser le récapitulatif
    summaryBasePrice = 0;
    summaryFlightSupplement = 0;
    document.getElementById('summary-base-price').textContent = '0,00 €';
    document.getElementById('summary-flight').style.display = 'none';
    updateSummaryTotal();
    
    // Mettre à jour la description
    document.getElementById('step1-description').textContent = 'Sélectionnez d\'abord votre date de départ, puis votre ville de départ, et enfin votre vol';
}

// ============================================================================
// CHARGEMENT DES OPTIONS (VOLS OU EXCURSIONS)
// ============================================================================

function loadOptionsForDeparture(departureId) {
    const airportsList = document.getElementById('airports-list');
    airportsList.innerHTML = '<div class="alert alert-info"><i class="fa fa-spinner fa-spin me-2"></i>Chargement des options disponibles...</div>';
    
    fetch(`<?= APP_URL ?>/api/flights?trip_id=${tripId}&departure_id=${departureId}`)
        .then(response => handleFetchResponse(response))
        .then(items => {
            if (!items || items.length === 0) {
                airportsList.innerHTML = '<div class="alert alert-warning"><i class="fa fa-info-circle me-2"></i>Aucune option disponible pour cette date.</div>';
                return;
            }
            
            const firstItem = items[0];
            const isExcursion = firstItem.type === 'excursion';
            
            if (isExcursion) {
                displayExcursions(items);
            } else {
                displayCities(items);
            }
        })
        .catch(error => {
            console.error('Erreur lors du chargement des options:', error);
            airportsList.innerHTML = '<div class="alert alert-danger"><i class="fa fa-exclamation-triangle me-2"></i>Erreur lors du chargement des options.</div>';
        });
}

function displayExcursions(excursions) {
    const airportsList = document.getElementById('airports-list');
    const description = document.getElementById('step1-description');
    
    if (description) {
        description.textContent = 'Sélectionnez une excursion optionnelle';
    }
    
    airportsList.innerHTML = excursions.map(extra => {
        const extraId = extra.id || 0;
        const extraName = extra.name || '';
        const extraDescription = extra.description || '';
        const extraPrice = parseFloat(extra.price || 0);
        const formattedPrice = extraPrice.toLocaleString('fr-FR', {minimumFractionDigits: 2, maximumFractionDigits: 2});
        const maxParticipants = extra.max_participants || null;
        
        return `
            <div class="card border-2 border-secondary mb-3" 
                 style="cursor: pointer;" 
                 onclick="selectExcursion(${extraId}, ${extraPrice})">
                <div class="card-body py-3">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-start gap-2">
                        <div class="flex-grow-1 min-width-0">
                            <h6 class="mb-2">
                                <i class="fa fa-map-marked-alt me-2 text-primary"></i>
                                <strong class="text-break">${extraName}</strong>
                            </h6>
                            ${extraDescription ? `<p class="text-muted small mb-2 text-break">${extraDescription}</p>` : ''}
                            ${maxParticipants ? `<small class="text-muted"><i class="fa fa-users me-1"></i>Max ${maxParticipants} personnes</small>` : ''}
                        </div>
                        <div class="flex-shrink-0 text-md-end">
                            <div class="bg-light p-2 rounded text-center reservation-price-block">
                                <div class="text-primary fw-bold fs-5 text-nowrap">+${formattedPrice} €</div>
                                <div class="small text-muted">supplément</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        `;
    }).join('');
    
    document.getElementById('flights-selection').style.display = 'none';
}

function displayCities(cities) {
    const airportsList = document.getElementById('airports-list');
    const description = document.getElementById('step1-description');
    
    if (description) {
        description.textContent = 'Sélectionnez votre ville de départ';
    }
    
    airportsList.innerHTML = cities.map(city => {
        const cityName = city.name || city;
        const cityValue = city.value || cityName;
        const cityPrice = city.price !== undefined ? city.price : null;
        const cityId = 'city_' + btoa(cityValue).replace(/[^a-zA-Z0-9]/g, '');
        
        let priceDisplay = '';
        if (cityPrice === null || isNaN(cityPrice)) {
            priceDisplay = '<span class="text-muted small">Prix non disponible</span>';
        } else {
            const formattedPrice = parseFloat(cityPrice).toLocaleString('fr-FR', {minimumFractionDigits: 0, maximumFractionDigits: 0});
            priceDisplay = `<span class="text-primary fw-bold">À partir de ${formattedPrice} €</span>`;
        }
        
        const escapedCityValue = String(cityValue).replace(/'/g, "\\'").replace(/"/g, '&quot;');
        
        return `
            <div class="card border-2 border-secondary mb-2" 
                 style="cursor: pointer;" 
                 onclick="selectCity('${escapedCityValue}')">
                <div class="card-body py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <i class="fa fa-map-marker-alt me-2 text-primary"></i>
                            <strong>${cityName}</strong>
                        </div>
                        <div class="text-end">
                            ${priceDisplay}
                        </div>
                    </div>
                </div>
            </div>
        `;
    }).join('');
}

// ============================================================================
// GESTION DES EXCURSIONS
// ============================================================================

function selectExcursion(excursionId, price) {
    const departureId = document.getElementById('departure_id').value;
    if (!departureId) return;
    
    // Créer un input radio caché pour l'excursion
    let radio = document.getElementById('excursion_' + excursionId);
    if (!radio) {
        radio = document.createElement('input');
        radio.type = 'radio';
        radio.name = 'excursion_id';
        radio.id = 'excursion_' + excursionId;
        radio.value = excursionId;
        radio.style.display = 'none';
        document.body.appendChild(radio);
    }
    radio.checked = true;
    
    // Mettre à jour l'apparence des cartes
    document.querySelectorAll('#airports-list .card').forEach(card => {
        card.classList.remove('border-primary');
        card.classList.add('border-secondary');
    });
    
    const selectedCard = document.querySelector(`[onclick*="selectExcursion(${excursionId}"]`);
    if (selectedCard) {
        selectedCard.classList.remove('border-secondary');
        selectedCard.classList.add('border-primary');
    }
    
    // Mettre à jour le récapitulatif avec le prix de l'excursion
    summaryFlightSupplement = price || 0;
    const flightElement = document.getElementById('summary-flight');
    const flightPriceElement = document.getElementById('summary-flight-price');
    const flightLabelElement = document.getElementById('summary-flight-label');
    
    if (flightElement && flightPriceElement && flightLabelElement) {
        flightElement.style.display = 'flex';
        flightLabelElement.textContent = 'Excursion';
        flightPriceElement.textContent = summaryFlightSupplement.toLocaleString('fr-FR', {minimumFractionDigits: 2, maximumFractionDigits: 2}) + ' €';
    }
    
    // Masquer la section des vols
    document.getElementById('flights-selection').style.display = 'none';
    
    // Mettre à jour la description
    document.getElementById('step1-description').textContent = 'Excursion sélectionnée';
    
    updateSummaryTotal();
}

// ============================================================================
// GESTION DES VILLES ET VOLS
// ============================================================================

function selectCity(cityName) {
    const departureId = document.getElementById('departure_id').value;
    if (!departureId) return;
    
    // Masquer la liste des villes
    document.getElementById('airport-selection').style.display = 'none';
    
    // Afficher la section des vols
    document.getElementById('flights-selection').style.display = 'block';
    document.getElementById('flights-list').innerHTML = '<div class="alert alert-info"><i class="fa fa-spinner fa-spin me-2"></i>Chargement des vols...</div>';
    
    // Charger les vols de cette ville
    loadFlightsForCity(departureId, cityName);
}

function loadFlightsForCity(departureId, cityName) {
    const encodedCity = encodeURIComponent(cityName);
    const url = `<?= APP_URL ?>/api/flights?trip_id=${tripId}&departure_id=${departureId}&airport=${encodedCity}`;
    
    fetch(url)
        .then(response => handleFetchResponse(response))
        .then(flights => {
            const flightsList = document.getElementById('flights-list');
            
            if (!flights || flights.length === 0) {
                flightsList.innerHTML = '<div class="alert alert-warning"><i class="fa fa-info-circle me-2"></i>Aucun vol disponible pour cette ville.</div>';
                return;
            }
            
            document.getElementById('step1-description').textContent = 'Sélectionnez votre vol - ' + cityName;
            
            displayFlights(flights);
        })
        .catch(error => {
            console.error('Erreur lors du chargement des vols:', error);
            document.getElementById('flights-list').innerHTML = '<div class="alert alert-danger"><i class="fa fa-exclamation-triangle me-2"></i>Erreur lors du chargement des vols.</div>';
        });
}

function displayFlights(flights) {
    const flightsList = document.getElementById('flights-list');
    
    const airportLabelMap = {
        'ORY': 'Paris Orly',
        'CDG': 'Paris CDG',
        'TLS': 'Toulouse',
        'NCE': 'Nice',
        'GVA': 'Genève',
        'BRU': 'Bruxelles',
        'BSL': 'Bâle-Mulhouse'
    };
    
    flightsList.innerHTML = flights.map(flight => {
        const flightId = parseInt(flight.id || 0) || 0;
        const flightPrice = parseFloat(flight.price || 0) || 0;
        
        // Afficher le vrai prix du vol (pas un supplément/réduction)
        const formattedPrice = flightPrice.toLocaleString('fr-FR', {minimumFractionDigits: 2, maximumFractionDigits: 2});
        const isSelected = <?= json_encode($reservation['flight_id'] ?? 0) ?> == flightId;
        
        const departureTime = flight.departure_time ? String(flight.departure_time).substring(0, 5) : '--:--';
        const arrivalTime = flight.arrival_time ? String(flight.arrival_time).substring(0, 5) : '--:--';
        const returnTime = flight.return_departure_time ? String(flight.return_departure_time).substring(0, 5) : '--:--';
        const returnArrivalTime = flight.return_arrival_time ? String(flight.return_arrival_time).substring(0, 5) : '--:--';
        
        const airlineName = flight.airline || 'Compagnie';
        const flightNumber = flight.flight_number || '';
        const rawAirport = flight.departure_airport || '';
        const airportLabel = airportLabelMap[rawAirport] || rawAirport;
        const availableSeats = parseInt(flight.available_seats || 0) || 0;
        
        const outboundStops = parseInt(flight.outbound_stops || 0);
        const returnStops = parseInt(flight.return_stops || 0);
        const outboundDuration = flight.outbound_duration || '';
        const returnDuration = flight.return_duration || '';
        
        const outboundStopsText = outboundStops === 0 ? 'direct' : outboundStops + ' escale' + (outboundStops > 1 ? 's' : '');
        const returnStopsText = returnStops === 0 ? 'direct' : returnStops + ' escale' + (returnStops > 1 ? 's' : '');
        
        const departureDate = formatDate(flight.departure_date);
        const arrivalDate = formatDate(flight.arrival_date);
        const returnDate = formatDate(flight.return_date);
        const returnArrivalDate = formatDate(flight.return_arrival_date);
        
        return `
            <div class="card mb-3 border-2 ${isSelected ? 'border-primary' : 'border-secondary'}" 
                 style="cursor: pointer;" 
                 onclick="selectFlight(${flightId}, ${flightPrice}, '${rawAirport}')">
                <div class="card-body">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="flight_id" 
                               id="flight_${flightId}" 
                               value="${flightId}" 
                               data-airport="${rawAirport}"
                               data-price="${flightPrice}"
                               ${isSelected ? 'checked' : ''} 
                               required>
                        <label class="form-check-label w-100" for="flight_${flightId}">
                            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-start gap-2">
                                <div class="flex-grow-1 min-width-0">
                                    <div class="d-flex flex-wrap align-items-center gap-1 mb-2">
                                        <strong class="me-2 text-truncate">${airlineName}</strong>
                                        ${flightNumber ? `<span class="badge bg-secondary">${flightNumber}</span>` : ''}
                                        <span class="badge flight-city-badge">${airportLabel}</span>
                                    </div>
                                    
                                    <!-- Aller -->
                                    <div class="mb-3">
                                        <div class="d-flex align-items-center mb-2">
                                            <i class="fa fa-plane-departure me-2 text-primary"></i>
                                            <strong>Aller</strong>
                                        </div>
                                        <div class="ms-4">
                                            <div class="d-flex flex-wrap align-items-center mb-1 gap-1">
                                                <span class="fw-bold">${departureTime}</span>
                                                <span class="flight-city-badge">${airportLabel}</span>
                                                <span class="text-muted small">${departureDate}</span>
                                            </div>
                                            <div class="text-muted small mb-1">${outboundDuration} • ${outboundStopsText}</div>
                                            <div class="d-flex flex-wrap align-items-center gap-1">
                                                <span class="fw-bold">${arrivalTime}</span>
                                                <span class="flight-city-badge">${flight.arrival_airport || 'Destination'}</span>
                                                <span class="text-muted small">${arrivalDate}</span>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Retour -->
                                    <div class="mb-2">
                                        <div class="d-flex align-items-center mb-2">
                                            <i class="fa fa-plane-arrival me-2 text-success"></i>
                                            <strong>Retour</strong>
                                        </div>
                                        <div class="ms-4">
                                            <div class="d-flex flex-wrap align-items-center mb-1 gap-1">
                                                <span class="fw-bold">${returnTime}</span>
                                                <span class="flight-city-badge">${flight.arrival_airport || 'Destination'}</span>
                                                <span class="text-muted small">${returnDate}</span>
                                            </div>
                                            <div class="text-muted small mb-1">${returnDuration} • ${returnStopsText}</div>
                                            <div class="d-flex flex-wrap align-items-center gap-1">
                                                <span class="fw-bold">${returnArrivalTime}</span>
                                                <span class="flight-city-badge">${airportLabel}</span>
                                                <span class="text-muted small">${returnArrivalDate}</span>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="mt-2">
                                        ${availableSeats > 0 ? 
                                            `<span class="badge bg-success"><i class="fa fa-users me-1"></i>${availableSeats} places disponibles</span>` : 
                                            '<span class="badge bg-danger"><i class="fa fa-exclamation-triangle me-1"></i>Complet</span>'
                                        }
                                    </div>
                                </div>
                                <div class="flex-shrink-0 text-md-end">
                                    <div class="bg-light p-2 rounded text-center reservation-price-block">
                                        <div class="text-primary fw-bold fs-5 text-nowrap">${formattedPrice} €</div>
                                        <div class="small text-muted">Prix du vol</div>
                                    </div>
                                </div>
                            </div>
                        </label>
                    </div>
                </div>
            </div>
        `;
    }).join('');
}

function formatDate(dateStr) {
    if (!dateStr) return 'N/A';
    
    try {
        if (typeof dateStr === 'string' && dateStr.match(/^\d{2}\/\d{2}\/\d{4}$/)) {
            return dateStr.substring(0, 5); // JJ/MM
        }
        
        if (typeof dateStr === 'string' && dateStr.match(/^\d{4}-\d{2}-\d{2}/)) {
            const [datePart] = dateStr.split(' ');
            const [year, month, day] = datePart.split('-');
            return `${day.padStart(2, '0')}/${month.padStart(2, '0')}`;
        }
        
        const date = new Date(dateStr);
        if (!isNaN(date.getTime())) {
            const day = String(date.getDate()).padStart(2, '0');
            const month = String(date.getMonth() + 1).padStart(2, '0');
            return `${day}/${month}`;
        }
        
        return 'N/A';
    } catch (e) {
        console.error('Erreur formatDate:', e, dateStr);
        return 'N/A';
    }
}

function selectFlight(flightId, price, airport) {
    const radio = document.getElementById('flight_' + flightId);
    if (radio) {
        radio.checked = true;
        
        // Mettre à jour l'apparence des cartes
        document.querySelectorAll('#flights-list .card').forEach(card => {
            card.classList.remove('border-primary');
            card.classList.add('border-secondary');
        });
        
        radio.closest('.card').classList.remove('border-secondary');
        radio.closest('.card').classList.add('border-primary');
        
        // Mettre à jour l'aéroport sélectionné
        if (airport) {
            document.getElementById('selected_airport').value = airport;
        }
        
        // Mettre à jour le récapitulatif avec le prix du vol
        updateSummaryFlight(price);
    }
}

// ============================================================================
// GESTION DES ASSURANCES
// ============================================================================

function selectInsurance(insuranceId, price) {
    const radio = document.querySelector('input[name="insurance"][value="' + insuranceId + '"]');
    if (radio) {
        radio.checked = true;
        
        // Mettre à jour le style des cartes
        document.querySelectorAll('#step2 .card').forEach(card => {
            card.classList.remove('border-primary');
            card.classList.add('border-secondary');
        });
        
        radio.closest('.card').classList.remove('border-secondary');
        radio.closest('.card').classList.add('border-primary');
        
        // Mettre à jour le récapitulatif immédiatement
        updateSummaryInsurance(price || 0);
    }
}

// ============================================================================
// MISE À JOUR DU RÉCAPITULATIF
// ============================================================================

function updateSummaryBasePriceFromDeparture(departureId) {
    const selectedRadio = document.querySelector(`input[name="departure_id"][value="${departureId}"]`);
    if (selectedRadio) {
        const newBasePrice = parseFloat(selectedRadio.getAttribute('data-price')) || 0;
        summaryBasePrice = newBasePrice;
        
        const basePriceElement = document.getElementById('summary-base-price');
        if (basePriceElement) {
            basePriceElement.textContent = newBasePrice.toLocaleString('fr-FR', {minimumFractionDigits: 2, maximumFractionDigits: 2}) + ' €';
        }
        
        // Réinitialiser le supplément du vol quand on change de départ
        summaryFlightSupplement = 0;
        const flightElement = document.getElementById('summary-flight');
        if (flightElement) {
            flightElement.style.display = 'none';
        }
        
        updateSummaryTotal();
    }
}

function updateSummaryFlight(price) {
    summaryFlightSupplement = price || 0;
    
    const flightElement = document.getElementById('summary-flight');
    const flightPriceElement = document.getElementById('summary-flight-price');
    const flightLabelElement = document.getElementById('summary-flight-label');
    
    if (flightElement && flightPriceElement && flightLabelElement) {
        flightElement.style.display = 'flex';
        
        if (!flightLabelElement.textContent.includes('Excursion')) {
            flightLabelElement.textContent = 'Vol' + (flightIncluded ? ' (inclus)' : '');
        }
        
        const formattedPrice = Math.abs(summaryFlightSupplement).toLocaleString('fr-FR', {minimumFractionDigits: 2, maximumFractionDigits: 2});
        flightPriceElement.textContent = formattedPrice + ' €';
    }
    
    updateSummaryTotal();
}

function updateSummaryInsurance(price) {
    summaryInsurancePrice = price || 0;
    
    const insuranceElement = document.getElementById('summary-insurance');
    const insurancePriceElement = document.getElementById('summary-insurance-price');
    
    if (insuranceElement && insurancePriceElement) {
        const selectedInsurance = document.querySelector('input[name="insurance"]:checked');
        
        if (selectedInsurance && selectedInsurance.value !== '0') {
            insuranceElement.style.display = 'flex';
            insurancePriceElement.textContent = summaryInsurancePrice.toLocaleString('fr-FR', {minimumFractionDigits: 2, maximumFractionDigits: 2}) + ' €';
        } else {
            insuranceElement.style.display = 'none';
            summaryInsurancePrice = 0;
            insurancePriceElement.textContent = '0,00 €';
        }
    }
    
    updateSummaryTotal();
}

function updateSummaryTotal() {
    // FORMULE CORRIGÉE : Prix de base + Supplément vol + Assurance + Frais de dossier
    const total = summaryBasePrice + summaryFlightSupplement + summaryInsurancePrice + 35;
    
    const totalElement = document.getElementById('summary-total');
    const totalAmountElement = document.getElementById('total-amount');
    
    if (totalElement) {
        totalElement.textContent = total.toLocaleString('fr-FR', {minimumFractionDigits: 2, maximumFractionDigits: 2}) + ' €';
    }
    if (totalAmountElement) {
        totalAmountElement.textContent = total.toLocaleString('fr-FR', {minimumFractionDigits: 2, maximumFractionDigits: 2}) + ' €';
    }
}

// ============================================================================
// CONFIRMATION DE LA RÉSERVATION
// ============================================================================

function confirmReservation() {
    const rid = reservationId != null && reservationId !== '' ? Number(reservationId) : 0;
    if (!rid || rid <= 0) {
        alert('Session de réservation invalide. Veuillez rafraîchir la page et reprendre depuis l\'étape 1.');
        return;
    }
    if (!confirm('Confirmez-vous cette réservation ?')) {
        return;
    }
    
    const formData = new FormData();
    formData.append('reservation_id', rid);
    
    const confirmBtn = document.getElementById('btn-confirm-reservation');
    if (confirmBtn) {
        confirmBtn.disabled = true;
        confirmBtn.innerHTML = '<i class="fa fa-spinner fa-spin me-2"></i>Enregistrement...';
    }
    
    fetch('<?= APP_URL ?>/reservation/confirm', {
        method: 'POST',
        body: formData,
        credentials: 'same-origin',
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(function(response) {
        if (response.redirected) {
            window.location.href = response.url;
            return null;
        }
        const ct = response.headers.get('content-type');
        if (ct && ct.indexOf('application/json') !== -1) {
            return response.json();
        }
        return response.text().then(function(text) {
            throw new Error(text || 'Réponse serveur invalide');
        });
    })
    .then(function(data) {
        if (data === null) return;
        if (data && data.success) {
            window.location.href = '<?= APP_URL ?>/mes-reservations?reservation=' + rid;
        } else {
            throw new Error(data && data.message ? data.message : 'La confirmation a échoué.');
        }
    })
    .catch(function(error) {
        if (confirmBtn) {
            confirmBtn.disabled = false;
            confirmBtn.innerHTML = 'Confirmer la réservation';
        }
        console.error('confirmReservation:', error);
        alert('Impossible de finaliser la réservation : ' + (error.message || 'Veuillez réessayer ou contacter le support.'));
    });
}

// ============================================================================
// INITIALISATION AU CHARGEMENT
// ============================================================================

document.addEventListener('DOMContentLoaded', function() {
    console.log('=== INITIALISATION DE LA PAGE ===');
    console.log('currentStep:', currentStep);
    console.log('hasFlightsOrExtras:', hasFlightsOrExtras);
    console.log('flightIncluded:', flightIncluded);
    console.log('tripId:', tripId);
    console.log('reservationId:', reservationId);
    
    // Vérifier que les fonctions essentielles sont définies
    if (typeof saveStep !== 'function') {
        console.error('ERREUR: saveStep n\'est pas définie!');
        alert('Erreur: La fonction saveStep n\'est pas disponible. Veuillez rafraîchir la page.');
        return;
    }
    
    // Toujours commencer par l'étape 1
    showStep(1);
    
    // Attacher les événements de clic sur les cartes de départ
    document.querySelectorAll('.departure-card').forEach(card => {
        const departureId = card.getAttribute('data-departure-id');
        const isFull = card.classList.contains('opacity-50');
        
        if (!isFull && departureId) {
            card.addEventListener('click', function(e) {
                if (e.target.tagName === 'LABEL' || e.target.tagName === 'INPUT' || e.target.closest('label') || e.target.closest('input')) {
                    return;
                }
                e.preventDefault();
                e.stopPropagation();
                selectDeparture(parseInt(departureId));
            });
        }
    });
    
    // Attacher les événements sur les radio buttons de départ
    document.querySelectorAll('input[name="departure_id"]').forEach(radio => {
        radio.addEventListener('change', function() {
            if (this.checked) {
                handleDepartureSelection(parseInt(this.value));
            }
        });
    });
    
    // Restaurer les valeurs du récapitulatif depuis la base de données
    <?php if (isset($reservation['base_price']) && $reservation['base_price'] > 0): ?>
        summaryBasePrice = <?= floatval($reservation['base_price']) ?>;
        document.getElementById('summary-base-price').textContent = summaryBasePrice.toLocaleString('fr-FR', {minimumFractionDigits: 2, maximumFractionDigits: 2}) + ' €';
    <?php elseif (!empty($departures)): ?>
        <?php $firstDep = $departures[0]; ?>
        summaryBasePrice = <?= floatval($firstDep['price'] ?? 0) ?>;
        document.getElementById('summary-base-price').textContent = summaryBasePrice.toLocaleString('fr-FR', {minimumFractionDigits: 2, maximumFractionDigits: 2}) + ' €';
    <?php endif; ?>
    
    <?php if (isset($reservation['flight_price']) && ($reservation['flight_id'] ?? 0)): ?>
        summaryFlightSupplement = <?= floatval($reservation['flight_price']) ?>;
        const flightElement = document.getElementById('summary-flight');
        const flightPriceElement = document.getElementById('summary-flight-price');
        if (flightElement && flightPriceElement) {
            flightElement.style.display = 'flex';
            flightPriceElement.textContent = Math.abs(summaryFlightSupplement).toLocaleString('fr-FR', {minimumFractionDigits: 2, maximumFractionDigits: 2}) + ' €';
        }
    <?php endif; ?>
    
    <?php if (isset($reservation['insurance_price']) && ($reservation['insurance_price'] ?? 0) > 0): ?>
        summaryInsurancePrice = <?= floatval($reservation['insurance_price']) ?>;
        const insuranceElement = document.getElementById('summary-insurance');
        const insurancePriceElement = document.getElementById('summary-insurance-price');
        if (insuranceElement && insurancePriceElement) {
            insuranceElement.style.display = 'flex';
            insurancePriceElement.textContent = summaryInsurancePrice.toLocaleString('fr-FR', {minimumFractionDigits: 2, maximumFractionDigits: 2}) + ' €';
        }
    <?php endif; ?>
    
    // Mettre à jour le total
    updateSummaryTotal();
    
    console.log('=== INITIALISATION TERMINÉE ===');
});
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>