<?php
$pageTitle = $trip ? 'Modifier le voyage' : 'Nouveau voyage';
$currentPage = 'admin-trips';
require_once __DIR__ . '/layouts/header.php';
?>

<div class="container-fluid p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><?= $trip ? 'Modifier le voyage' : 'Nouveau voyage' ?></h2>
        <a href="<?= APP_URL ?>/admin/trips" class="btn btn-outline-secondary">
            <i class="fa fa-arrow-left me-1"></i>Retour
        </a>
    </div>

    <form method="POST" action="<?= APP_URL ?>/admin/trip-form<?= $trip ? '?id=' . $trip['id'] : '' ?>" enctype="multipart/form-data">
        <input type="hidden" name="trip_id" value="<?= $trip['id'] ?? '' ?>">
        <input type="hidden" name="flights_data" id="flightsData" value="">
        
        <div class="row">
            <div class="col-lg-8">
                <?php if ($trip): ?>
                <!-- Section Départs et Vols -->
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-white">
                        <h5 class="mb-0">Départs et Vols</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="mb-0">Gestion des départs</h6>
                            <div>
                                <button type="button" class="btn btn-sm btn-success me-2" id="saveAllFlightsBtn">
                                    <i class="fa fa-save me-1"></i>Enregistrer vols
                                </button>
                                <button type="button" class="btn btn-sm btn-primary" id="addDepartureBtn">
                                    <i class="fa fa-plus me-1"></i>Ajouter un départ
                                </button>
                            </div>
                        </div>
                        
                        <div id="departuresContainer" style="max-height: 800px; overflow-y: auto;">
                            <?php if (!empty($tripDepartures)): ?>
                                <?php foreach ($tripDepartures as $departure): ?>
                                    <div class="departure-item mb-4 p-3 border rounded bg-light" data-id="<?= $departure['id'] ?>">
                                        <!-- En-tête du départ -->
                                        <div class="d-flex justify-content-between align-items-center mb-3">
                                            <div>
                                                <h6 class="mb-1">
                                                    <i class="fa fa-calendar me-2 text-primary"></i>
                                                    Départ du <?= date('d/m/Y', strtotime($departure['departure_date'])) ?>
                                                    <?php if ($departure['return_date']): ?>
                                                        - Retour du <?= date('d/m/Y', strtotime($departure['return_date'])) ?>
                                                    <?php endif; ?>
                                                </h6>
                                                <div class="text-muted small">
                                                    Prix du départ: <strong><?= number_format($departure['price'] ?? 0, 2, ',', ' ') ?> €</strong>
                                                    | Places: <?= $departure['available_spots'] ?? 12 ?>
                                                    <?php if ($departure['is_guaranteed']): ?>
                                                        <span class="badge bg-success ms-2">Garanti</span>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                            <div class="d-flex gap-2">
                                                <button type="button" class="btn btn-sm btn-outline-primary edit-departure" data-id="<?= $departure['id'] ?>">
                                                    <i class="fa fa-edit"></i>
                                                </button>
                                                <button type="button" class="btn btn-sm btn-danger remove-departure" data-id="<?= $departure['id'] ?>">
                                                    <i class="fa fa-times"></i>
                                                </button>
                                            </div>
                                        </div>
                                        
                                        <!-- Formulaire d'édition du départ (masqué par défaut) -->
                                        <div class="departure-edit-form mb-3" style="display: none;" data-id="<?= $departure['id'] ?>">
                                            <div class="row g-2">
                                                <div class="col-md-3">
                                                    <label class="form-label small">Date de départ</label>
                                                    <input type="date" class="form-control form-control-sm departure-date" 
                                                           value="<?= $departure['departure_date'] ?>" data-id="<?= $departure['id'] ?>">
                                                </div>
                                                <div class="col-md-3">
                                                    <label class="form-label small">Date de retour</label>
                                                    <input type="date" class="form-control form-control-sm departure-return-date" 
                                                           value="<?= $departure['return_date'] ?? '' ?>" data-id="<?= $departure['id'] ?>">
                                                </div>
                                                <div class="col-md-2">
                                                    <label class="form-label small">Prix (€)</label>
                                                    <input type="number" class="form-control form-control-sm departure-price" 
                                                           step="0.01" value="<?= $departure['price'] ?? '' ?>" data-id="<?= $departure['id'] ?>">
                                                </div>
                                                <div class="col-md-2">
                                                    <label class="form-label small">Places</label>
                                                    <input type="number" class="form-control form-control-sm departure-spots" 
                                                           value="<?= $departure['available_spots'] ?? 12 ?>" data-id="<?= $departure['id'] ?>">
                                                </div>
                                                <div class="col-md-2 d-flex align-items-end">
                                                    <div class="form-check">
                                                        <input class="form-check-input departure-guaranteed" type="checkbox" 
                                                               <?= ($departure['is_guaranteed'] ?? 0) ? 'checked' : '' ?> data-id="<?= $departure['id'] ?>">
                                                        <label class="form-check-label small">Garanti</label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <!-- Vols par ville pour ce départ -->
                                        <div class="departure-flights" data-departure-id="<?= $departure['id'] ?>">
                                            <h6 class="mb-2">
                                                <i class="fa fa-plane me-2 text-info"></i>
                                                Vols disponibles
                                                <button type="button" class="btn btn-sm btn-outline-success ms-2 add-flight-to-departure" 
                                                        data-departure-id="<?= $departure['id'] ?>" data-departure-date="<?= $departure['departure_date'] ?>">
                                                    <i class="fa fa-plus"></i> Ajouter un vol
                                                </button>
                                            </h6>
                                            
                                            <?php
                                            // Récupérer les vols pour ce départ
                                            $departureFlights = array_filter($tripFlights, function($flight) use ($departure) {
                                                return $flight['departure_date'] == date('Y-m-d', strtotime($departure['departure_date'] . ' -1 day')) ||
                                                       $flight['departure_date'] == $departure['departure_date'];
                                            });
                                            ?>
                                            
                                            <?php if (!empty($departureFlights)): ?>
                                                <?php
                                                // Grouper les vols par ville
                                                $flightsByCity = [];
                                                foreach ($departureFlights as $flight) {
                                                    // Extraire le nom de la ville depuis "Ville (CODE)"
                                                    if (preg_match('/^([^(]+)\s*\(/', $flight['departure_airport'], $matches)) {
                                                        $cityName = trim($matches[1]);
                                                    } else {
                                                        $cityName = $flight['departure_airport'];
                                                    }
                                                    $flightsByCity[$cityName][] = $flight;
                                                }
                                                ?>
                                                
                                                <?php foreach ($flightsByCity as $cityName => $cityFlights): ?>
                                                    <div class="city-flights mb-3 p-2 border-start border-primary border-3 bg-white">
                                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                                            <h6 class="mb-0 text-primary">
                                                                <i class="fa fa-map-marker me-2"></i>
                                                                <?= htmlspecialchars($cityName) ?>
                                                                <span class="badge bg-primary ms-2">
                                                                    <?= count($cityFlights) ?> vol<?= count($cityFlights) > 1 ? 's' : '' ?>
                                                                </span>
                                                            </h6>
                                                            <div class="text-muted small">
                                                                À partir de <strong><?= number_format(min(array_column($cityFlights, 'price')), 2, ',', ' ') ?> €</strong>
                                                            </div>
                                                        </div>
                                                        
                                                        <div class="flights-list">
                                                            <?php foreach ($cityFlights as $flight): ?>
                                                                <div class="flight-item mb-2 p-2 border rounded bg-light" data-id="<?= $flight['id'] ?>">
                                                                    <!-- Champs cachés avec les données originales pour la sauvegarde -->
                                                                    <input type="hidden" class="flight-original-departure-airport" value="<?= htmlspecialchars($flight['departure_airport']) ?>">
                                                                    <input type="hidden" class="flight-original-arrival-airport" value="<?= htmlspecialchars($flight['arrival_airport'] ?? '') ?>">
                                                                    <input type="hidden" class="flight-original-departure-date" value="<?= $flight['departure_date'] ?>">
                                                                    <input type="hidden" class="flight-original-return-date" value="<?= $flight['return_date'] ?? '' ?>">
                                                                    <input type="hidden" class="flight-original-departure-time" value="<?= substr($flight['departure_time'] ?? '10:00:00', 0, 5) ?>">
                                                                    <input type="hidden" class="flight-original-return-departure-time" value="<?= substr($flight['return_departure_time'] ?? '15:00:00', 0, 5) ?>">
                                                                    <input type="hidden" class="flight-original-return-arrival-time" value="<?= substr($flight['return_arrival_time'] ?? '16:00:00', 0, 5) ?>">
                                                                    <input type="hidden" class="flight-original-price" value="<?= $flight['price'] ?? 0 ?>">
                                                                    <input type="hidden" class="flight-original-airline" value="<?= htmlspecialchars($flight['airline'] ?? '') ?>">
                                                                    <input type="hidden" class="flight-original-flight-number" value="<?= htmlspecialchars($flight['flight_number'] ?? '') ?>">
                                                                    <input type="hidden" class="flight-original-seats" value="<?= $flight['available_seats'] ?? 20 ?>">
                                                                    
                                                                    <!-- Affichage en lecture seule -->
                                                                    <div class="flight-display">
                                                                        <div class="d-flex justify-content-between align-items-start">
                                                                            <div class="flex-grow-1">
                                                                                <div class="row g-1">
                                                                                    <div class="col-md-3">
                                                                                        <small class="text-muted d-block">
                                                                                            <i class="fa fa-plane-departure me-1"></i>
                                                                                            <strong>Aller:</strong>
                                                                                        </small>
                                                                                        <small class="d-block">
                                                                                            <?= htmlspecialchars($flight['departure_airport']) ?><br>
                                                                                            <?= date('d/m/Y', strtotime($flight['departure_date'])) ?> 
                                                                                            à <?= substr($flight['departure_time'] ?? '10:00', 0, 5) ?>
                                                                                        </small>
                                                                                    </div>
                                                                                    <div class="col-md-3">
                                                                                        <small class="text-muted d-block">
                                                                                            <i class="fa fa-plane-arrival me-1"></i>
                                                                                            <strong>Retour:</strong>
                                                                                        </small>
                                                                                        <small class="d-block">
                                                                                            <?= htmlspecialchars($flight['arrival_airport'] ?? 'Destination') ?><br>
                                                                                            <?= $flight['return_date'] ? date('d/m/Y', strtotime($flight['return_date'])) : 'N/A' ?> 
                                                                                            à <?= substr($flight['return_departure_time'] ?? '15:00', 0, 5) ?>
                                                                                        </small>
                                                                                    </div>
                                                                                    <div class="col-md-2">
                                                                                        <small class="text-muted d-block">
                                                                                            <i class="fa fa-building me-1"></i>
                                                                                            <strong>Compagnie:</strong>
                                                                                        </small>
                                                                                        <small class="d-block">
                                                                                            <?= htmlspecialchars($flight['airline'] ?? 'N/A') ?>
                                                                                        </small>
                                                                                    </div>
                                                                                    <div class="col-md-2">
                                                                                        <small class="text-muted d-block">
                                                                                            <i class="fa fa-hashtag me-1"></i>
                                                                                            <strong>Vol:</strong>
                                                                                        </small>
                                                                                        <small class="d-block">
                                                                                            <?= htmlspecialchars($flight['flight_number'] ?? 'N/A') ?>
                                                                                        </small>
                                                                                    </div>
                                                                                    <div class="col-md-2">
                                                                                        <small class="text-muted d-block">
                                                                                            <i class="fa fa-euro-sign me-1"></i>
                                                                                            <strong>Prix:</strong>
                                                                                        </small>
                                                                                        <small class="d-block fw-bold text-success" title="Cliquez sur 'Modifier' pour changer le prix">
                                                                                            <?= number_format($flight['price'] ?? 0, 2, ',', ' ') ?> €
                                                                                            <i class="fa fa-edit ms-1 text-muted small" style="font-size: 10px;"></i>
                                                                                        </small>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <div class="ms-2">
                                                                                <button type="button" class="btn btn-sm btn-outline-warning edit-flight" data-id="<?= $flight['id'] ?>">
                                                                                    <i class="fa fa-edit"></i>
                                                                                </button>
                                                                                <button type="button" class="btn btn-sm btn-outline-danger remove-flight" data-id="<?= $flight['id'] ?>">
                                                                                    <i class="fa fa-times"></i>
                                                                                </button>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    
                                                                    <!-- Formulaire d'édition (caché par défaut) -->
                                                                    <div class="flight-edit" style="display: none;">
                                                                        <div class="d-flex justify-content-between align-items-start">
                                                                            <div class="flex-grow-1">
                                                                                <div class="row g-1 mb-2">
                                                                                    <div class="col-md-3">
                                                                                        <label class="form-label small">Ville/Aéroport</label>
                                                                                        <input type="text" class="form-control form-control-sm flight-departure-airport" name="flight_departure_airport[]" 
                                                                                               value="<?= htmlspecialchars($flight['departure_airport']) ?>" data-id="<?= $flight['id'] ?>">
                                                                                    </div>
                                                                                    <div class="col-md-2">
                                                                                        <label class="form-label small">Date aller</label>
                                                                                        <input type="date" class="form-control form-control-sm flight-departure-date" name="flight_departure_date[]" 
                                                                                               value="<?= $flight['departure_date'] ?>" data-id="<?= $flight['id'] ?>">
                                                                                    </div>
                                                                                    <div class="col-md-1">
                                                                                        <label class="form-label small">Heure aller</label>
                                                                                        <input type="time" class="form-control form-control-sm flight-departure-time" name="flight_departure_time[]" 
                                                                                               value="<?= substr($flight['departure_time'] ?? '10:00:00', 0, 5) ?>" data-id="<?= $flight['id'] ?>">
                                                                                    </div>
                                                                                    <div class="col-md-2">
                                                                                        <label class="form-label small">Prix (€)</label>
                                                                                        <input type="number" class="form-control form-control-sm flight-price" name="flight_price[]" step="0.01" 
                                                                                               value="<?= $flight['price'] ?? 0 ?>" data-id="<?= $flight['id'] ?>">
                                                                                    </div>
                                                                                    <div class="col-md-2">
                                                                                        <label class="form-label small">Compagnie</label>
                                                                                        <input type="text" class="form-control form-control-sm flight-airline" name="flight_airline[]" 
                                                                                               value="<?= htmlspecialchars($flight['airline'] ?? '') ?>" data-id="<?= $flight['id'] ?>">
                                                                                    </div>
                                                                                    <div class="col-md-2">
                                                                                        <label class="form-label small">N° vol</label>
                                                                                        <input type="text" class="form-control form-control-sm flight-number" name="flight_number[]" 
                                                                                               value="<?= htmlspecialchars($flight['flight_number'] ?? '') ?>" data-id="<?= $flight['id'] ?>">
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row g-1">
                                                                                    <div class="col-md-3">
                                                                                        <label class="form-label small">Aéroport retour</label>
                                                                                        <input type="text" class="form-control form-control-sm flight-return-airport" name="flight_return_airport[]" 
                                                                                               value="<?= htmlspecialchars($flight['arrival_airport'] ?? 'Destination') ?>" data-id="<?= $flight['id'] ?>">
                                                                                    </div>
                                                                                    <div class="col-md-2">
                                                                                        <label class="form-label small">Date retour</label>
                                                                                        <input type="date" class="form-control form-control-sm flight-return-date" name="flight_return_date[]" 
                                                                                               value="<?= $flight['return_date'] ?? '' ?>" data-id="<?= $flight['id'] ?>">
                                                                                    </div>
                                                                                    <div class="col-md-1">
                                                                                        <label class="form-label small">Heure retour</label>
                                                                                        <input type="time" class="form-control form-control-sm flight-return-time" name="flight_return_time[]" 
                                                                                               value="<?= substr($flight['return_departure_time'] ?? '15:00:00', 0, 5) ?>" data-id="<?= $flight['id'] ?>">
                                                                                    </div>
                                                                                    <div class="col-md-1">
                                                                                        <label class="form-label small">Arrivée retour</label>
                                                                                        <input type="time" class="form-control form-control-sm flight-return-arrival-time" name="flight_return_arrival_time[]" 
                                                                                               value="<?= substr($flight['return_arrival_time'] ?? '17:00:00', 0, 5) ?>" data-id="<?= $flight['id'] ?>">
                                                                                    </div>
                                                                                    <div class="col-md-2">
                                                                                        <label class="form-label small">N° vol retour</label>
                                                                                        <input type="text" class="form-control form-control-sm flight-return-number" name="flight_return_number[]" 
                                                                                               value="" data-id="<?= $flight['id'] ?>">
                                                                                    </div>
                                                                                    <div class="col-md-2">
                                                                                        <label class="form-label small">Places</label>
                                                                                                <input type="number" name="flight_seats[]" class="form-control form-control-sm flight-seats" 
                                                                                                    value="<?= max(1, intval($flight['available_seats'] ?? 20)) ?>" min="1" data-id="<?= $flight['id'] ?>">
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <div class="ms-2">
                                                                                <button type="button" class="btn btn-sm btn-success save-flight" data-id="<?= $flight['id'] ?>">
                                                                                    <i class="fa fa-save"></i>
                                                                                </button>
                                                                                <button type="button" class="btn btn-sm btn-secondary cancel-edit" data-id="<?= $flight['id'] ?>">
                                                                                    <i class="fa fa-times"></i>
                                                                                </button>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            <?php endforeach; ?>
                                                        </div>
                                                    </div>
                                                <?php endforeach; ?>
                                            <?php else: ?>
                                                <div class="text-center text-muted py-3">
                                                    <i class="fa fa-plane fa-2x mb-2"></i>
                                                    <p>Aucun vol configuré pour ce départ</p>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div class="text-center text-muted py-5">
                                    <i class="fa fa-calendar fa-3x mb-3"></i>
                                    <h6>Aucun départ configuré</h6>
                                    <p>Cliquez sur "Ajouter un départ" pour commencer</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
                
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-white">
                        <h5 class="mb-0">Informations générales</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Titre du voyage *</label>
                            <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($trip['title'] ?? '') ?>" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Destination *</label>
                            <input type="text" name="destination" class="form-control" value="<?= htmlspecialchars($trip['destination'] ?? '') ?>" required>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Continent</label>
                                <select name="continent" class="form-select" id="continentSelect">
                                    <option value="">Sélectionner un continent</option>
                                    <?php foreach ($continents as $continent): ?>
                                        <option value="<?= htmlspecialchars($continent['name']) ?>" 
                                            <?= (isset($trip['continent']) && $trip['continent'] === $continent['name']) ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($continent['name']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Pays (sélection multiple possible) *</label>
                                <select name="countries[]" class="form-select" id="countrySelect" multiple size="5">
                                    <?php 
                                    $selectedContinent = $trip['continent'] ?? '';
                                    $tripCountriesArray = $tripCountries ?? [];
                                    foreach ($countries as $country): 
                                        if (empty($selectedContinent) || $country['continent_name'] === $selectedContinent):
                                            $isSelected = in_array($country['name'], $tripCountriesArray);
                                    ?>
                                        <option value="<?= htmlspecialchars($country['name']) ?>" 
                                            <?= $isSelected ? 'selected' : '' ?>
                                            data-continent="<?= htmlspecialchars($country['continent_name']) ?>">
                                            <?= htmlspecialchars($country['name']) ?>
                                        </option>
                                    <?php 
                                        endif;
                                    endforeach; 
                                    ?>
                                </select>
                                <small class="form-text text-muted">
                                    <i class="fa fa-info-circle me-1"></i>
                                    Maintenez <kbd>Ctrl</kbd> (Windows) ou <kbd>Cmd</kbd> (Mac) pour sélectionner plusieurs pays
                                </small>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Description courte</label>
                            <textarea name="short_description" class="form-control" rows="3"><?= htmlspecialchars($trip['short_description'] ?? '') ?></textarea>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Description complète</label>
                            <div id="descriptionEditor" style="min-height: 300px;"><?= htmlspecialchars_decode($trip['description'] ?? '') ?></div>
                            <textarea name="description" id="descriptionTextarea" style="display: none;"><?= htmlspecialchars($trip['description'] ?? '') ?></textarea>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Image principale</label>
                            <input type="file" name="main_image" class="form-control" accept="image/*">
                            <?php if (!empty($trip['image_url'])): ?>
                                <div class="mt-2">
                                    <small class="text-muted">Image actuelle : </small>
                                    <?php 
                                    // Résoudre correctement le chemin de l'image
                                    $mainImageUrl = $trip['image_url'];
                                    if (strpos($mainImageUrl, 'http') === 0) {
                                        // URL absolue, utiliser tel quel
                                    } elseif (strpos($mainImageUrl, '/') === 0) {
                                        // Chemin root-relative, ajouter APP_URL
                                        $mainImageUrl = APP_URL . $mainImageUrl;
                                    } else {
                                        // Chemin relatif, ajouter APP_URL avec /
                                        $mainImageUrl = APP_URL . '/' . $mainImageUrl;
                                    }
                                    ?>
                                    <img src="<?= htmlspecialchars($mainImageUrl) ?>?v=<?= time() ?>" 
                                         alt="Image actuelle" 
                                         style="max-width: 200px; max-height: 150px; object-fit: cover; border-radius: 4px;" 
                                         class="mt-1"
                                         onerror="console.error('Main image error:', this.src); this.src='<?= APP_URL ?>/img/blog-1.jpg'">
                                    <input type="hidden" name="current_main_image" value="<?= htmlspecialchars($trip['image_url']) ?>">
                                </div>
                            <?php endif; ?>
                            <small class="text-muted d-block mt-1">Formats acceptés : JPG, PNG, GIF, WEBP (max 5MB)</small>
                        </div>
                    </div>
                </div>

                <!-- Galerie d'images -->
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-white">
                        <h5 class="mb-0">Galerie d'images</h5>
                    </div>
                    <div class="card-body">
                        <!-- Upload multiple d'images -->
                        <div class="mb-3">
                            <label class="form-label">Importer plusieurs images</label>
                            <input type="file" name="gallery_files[]" id="galleryFilesInput" class="form-control" accept="image/*" multiple>
                            <div id="fileCountDisplay" class="mt-2" style="display: none;">
                                <span class="badge bg-primary">
                                    <i class="fa fa-image me-1"></i>
                                    <span id="fileCount">0</span> image(s) sélectionnée(s)
                                </span>
                            </div>
                            <small class="text-muted d-block mt-1">Vous pouvez sélectionner plusieurs images à la fois (Ctrl+clic ou Cmd+clic). Formats acceptés : JPG, PNG, GIF, WEBP (max 5MB par image)</small>
                        </div>
                        
                        <hr class="my-4">
                        
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="mb-0">Images de la galerie</h6>
                            <button type="button" class="btn btn-sm btn-outline-primary" id="addGalleryImage">
                                <i class="fa fa-plus me-1"></i>Ajouter une image individuelle
                            </button>
                        </div>
                        
                        <div id="galleryContainer">
                            <?php if (!empty($tripImages)): ?>
                                <?php foreach ($tripImages as $index => $img): ?>
                                    <div class="gallery-item mb-3 p-3 border rounded" data-index="<?= $index ?>">
                                        <div class="row align-items-center">
                                            <div class="col-md-5">
                                                <label class="form-label small">Image</label>
                                                <input type="file" name="gallery_images[<?= $index ?>][file]" class="form-control form-control-sm" accept="image/*">
                                                <input type="hidden" name="gallery_images[<?= $index ?>][current_url]" value="<?= htmlspecialchars($img['image_url']) ?>">
                                                <?php if (!empty($img['image_url'])): ?>
                                                    <?php 
                                                    // Résoudre correctement le chemin de l'image
                                                    $galleryImageUrl = $img['image_url'];
                                                    if (strpos($galleryImageUrl, 'http') === 0) {
                                                        // URL absolue, utiliser tel quel
                                                    } elseif (strpos($galleryImageUrl, '/') === 0) {
                                                        // Chemin root-relative, ajouter APP_URL
                                                        $galleryImageUrl = APP_URL . $galleryImageUrl;
                                                    } else {
                                                        // Chemin relatif, ajouter APP_URL avec /
                                                        $galleryImageUrl = APP_URL . '/' . $galleryImageUrl;
                                                    }
                                                    ?>
                                                    <img src="<?= htmlspecialchars($galleryImageUrl) ?>?v=<?= time() ?>&id=<?= $img['id'] ?>" 
                                                         alt="Image actuelle (ID: <?= $img['id'] ?>)" 
                                                         style="max-width: 100px; max-height: 80px; object-fit: cover; border-radius: 4px; margin-top: 5px;" 
                                                         class="d-block"
                                                         data-image-id="<?= $img['id'] ?>"
                                                         data-image-url="<?= htmlspecialchars($img['image_url']) ?>"
                                                         onerror="console.error('Image error - ID: <?= $img['id'] ?>, URL: <?= htmlspecialchars($img['image_url']) ?>'); this.src='<?= APP_URL ?>/img/blog-1.jpg'">
                                                <?php endif; ?>
                                            </div>
                                            <div class="col-md-5">
                                                <label class="form-label small">Texte alternatif</label>
                                                <input type="text" name="gallery_images[<?= $index ?>][alt]" class="form-control form-control-sm" 
                                                       value="<?= htmlspecialchars($img['alt_text']) ?>" placeholder="Description">
                                            </div>
                                            <div class="col-md-2">
                                                <label class="form-label small d-block">&nbsp;</label>
                                                <button type="button" class="btn btn-sm btn-danger remove-gallery-item" title="Supprimer">
                                                    <i class="fa fa-times"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                        <small class="d-block text-muted mt-2">Les images seront affichées dans une galerie stylée sur la page de détails du voyage</small>
                    </div>
                </div>

                <!-- Gestion des assurances du voyage (prix par voyage) -->
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="mb-0"><i class="fa fa-shield-alt text-success me-2"></i>Prix des assurances pour ce voyage</h5>
                            <p class="small text-muted mb-0 mt-1">Modifiez les assurances et leurs prix proposés pour ce voyage. Enregistrez le voyage pour appliquer les changements.</p>
                        </div>
                        <button type="button" class="btn btn-sm btn-primary" id="addInsuranceBtn" <?= !$trip ? 'disabled' : '' ?>>
                            <i class="fa fa-plus me-1"></i>Ajouter une assurance
                        </button>
                    </div>
                    <div class="card-body">
                        <?php if (!$trip): ?>
                            <p class="text-muted mb-0"><i class="fa fa-info-circle me-2"></i>Veuillez d'abord créer le voyage avant d'ajouter des assurances.</p>
                        <?php else: ?>
                            <div id="insurancesContainer">
                                <?php if (!empty($tripInsurances)): ?>
                                    <?php foreach ($tripInsurances as $insIndex => $insurance): ?>
                                        <div class="insurance-item card mb-3 p-3" data-id="<?= $insurance['id'] ?>">
                                            <input type="hidden" name="insurances[<?= $insIndex ?>][id]" value="<?= (int)$insurance['id'] ?>">
                                            <div class="row align-items-start">
                                                <div class="col-md-8">
                                                    <div class="row">
                                                        <div class="col-md-6 mb-2">
                                                            <label class="form-label small mb-1">Nom</label>
                                                            <input type="text" name="insurances[<?= $insIndex ?>][name]" class="form-control form-control-sm insurance-name" 
                                                                   value="<?= htmlspecialchars($insurance['name']) ?>" placeholder="Nom de l'assurance">
                                                        </div>
                                                        <div class="col-md-6 mb-2">
                                                            <label class="form-label small mb-1">Prix (€)</label>
                                                            <input type="number" name="insurances[<?= $insIndex ?>][price]" class="form-control form-control-sm insurance-price" 
                                                                   value="<?= htmlspecialchars($insurance['price'] ?? '0') ?>" step="0.01" min="0" placeholder="0.00">
                                                        </div>
                                                        <div class="col-md-12 mb-2">
                                                            <label class="form-label small mb-1">Description</label>
                                                            <textarea name="insurances[<?= $insIndex ?>][description]" class="form-control form-control-sm insurance-description" rows="2" 
                                                                      placeholder="Description courte"><?= htmlspecialchars($insurance['description'] ?? '') ?></textarea>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="d-flex gap-2 justify-content-end">
                                                        <button type="button" class="btn btn-sm btn-success save-insurance" data-id="<?= $insurance['id'] ?>" title="Enregistrer maintenant">
                                                            <i class="fa fa-save"></i>
                                                        </button>
                                                        <button type="button" class="btn btn-sm btn-danger delete-insurance" data-id="<?= $insurance['id'] ?>" title="Supprimer">
                                                            <i class="fa fa-trash"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <p class="text-muted">Aucune assurance pour ce voyage. Cliquez sur "Ajouter une assurance" pour en créer une, puis enregistrez le voyage.</p>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-white">
                        <h5 class="mb-0">Détails du voyage</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Prix de départ (€) *</label>
                                <input type="number" name="price_from" class="form-control" step="0.01" value="<?= $trip['price_from'] ?? 0 ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Durée (jours) *</label>
                                <input type="number" name="duration_days" class="form-control" value="<?= $trip['duration_days'] ?? 0 ?>" required>
                                <small class="text-muted">Nombre de jours du voyage</small>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Durée personnalisée (affichage)</label>
                                <input type="text" name="duration_custom" class="form-control" value="<?= htmlspecialchars($trip['duration_custom'] ?? '') ?>" placeholder="Ex: De 5 à 7 nuits sur place">
                                <small class="text-muted">Texte personnalisé pour l'affichage (laissé vide pour utiliser "X jours" ou "X nuits")</small>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Voyageuses min</label>
                                <input type="number" name="min_travelers" class="form-control" value="<?= $trip['min_travelers'] ?? 3 ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Voyageuses max</label>
                                <input type="number" name="max_travelers" class="form-control" value="<?= $trip['max_travelers'] ?? 12 ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Note (0-5)</label>
                                <input type="number" name="rating" class="form-control" step="0.1" min="0" max="5" value="<?= $trip['rating'] ?? 4.5 ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nombre de voyageuses</label>
                                <input type="number" name="travelers_count" class="form-control" value="<?= $trip['travelers_count'] ?? 0 ?>">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-white">
                        <h5 class="mb-0">Options</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="flight_included" id="flight_included" value="1" <?= ($trip['flight_included'] ?? 0) ? 'checked' : '' ?>>
                                <label class="form-check-label" for="flight_included">Vol inclus</label>
                            </div>
                        </div>
                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="guaranteed_departure" id="guaranteed_departure" value="1" <?= ($trip['guaranteed_departure'] ?? 0) ? 'checked' : '' ?>>
                                <label class="form-check-label" for="guaranteed_departure">Départ garanti</label>
                            </div>
                        </div>
                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" <?= ($trip['is_active'] ?? 1) ? 'checked' : '' ?>>
                                <label class="form-check-label" for="is_active">Actif</label>
                            </div>
                        </div>
                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="is_featured" id="is_featured" value="1" <?= (($trip['is_featured'] ?? $trip['featured'] ?? 0)) ? 'checked' : '' ?>>
                                <label class="form-check-label" for="is_featured">Mise en avant</label>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-white">
                        <h5 class="mb-0">Catégories</h5>
                    </div>
                    <div class="card-body">
                        <?php foreach ($categories as $category): ?>
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" name="categories[]" value="<?= $category['id'] ?>" id="cat_<?= $category['id'] ?>"
                                    <?php
                                    if ($trip) {
                                        require_once __DIR__ . '/../../app/Models/Trip.php';
                                        $tripModel = new Trip();
                                        $tripCategories = $tripModel->getCategories($trip['id']);
                                        foreach ($tripCategories as $tc) {
                                            if ($tc['id'] == $category['id']) {
                                                echo 'checked';
                                                break;
                                            }
                                        }
                                    }
                                    ?>>
                                <label class="form-check-label" for="cat_<?= $category['id'] ?>">
                                    <?php if (!empty($category['icon'])): ?>
                                        <i class="fa <?= htmlspecialchars($category['icon']) ?> me-2"></i>
                                    <?php endif; ?>
                                    <?= htmlspecialchars($category['name'] ?? '') ?>
                                </label>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary rounded-pill">
                        <i class="fa fa-save me-2"></i>Enregistrer
                    </button>
                    <a href="<?= APP_URL ?>/admin/trips" class="btn btn-outline-secondary rounded-pill">
                        <i class="fa fa-times me-2"></i>Annuler
                    </a>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    let galleryIndex = <?= count($tripImages ?? []) ?>;
    let insuranceNextIndex = <?= count($tripInsurances ?? []) ?>;
    
    // Exposer pour l'ajout d'assurances
    window.insuranceNextIndex = function() { return insuranceNextIndex++; };
    
    // DEBUG: Log les données du formulaire avant soumission
    const form = document.querySelector('form');
    if (form) {
        form.addEventListener('submit', function(e) {
            const formData = new FormData(this);
            const insurancesData = {};
            
            // Extraire les données des assurances
            for (let [key, value] of formData.entries()) {
                if (key.startsWith('insurances[')) {
                    console.log('FORM DATA:', key, '=', value);
                }
            }
            
            console.log('=== FORMULAIRE SOUMIS ===');
            console.log('Nombre d\'assurances dans le formulaire:', 
                Array.from(formData.entries()).filter(([k]) => k.startsWith('insurances[')).length);
        });
    }
    
    // Filtrer les pays selon le continent sélectionné
    const continentSelect = document.getElementById('continentSelect');
    const countrySelect = document.getElementById('countrySelect');
    
    if (continentSelect && countrySelect) {
        continentSelect.addEventListener('change', function() {
            const selectedContinent = this.value;
            const options = countrySelect.querySelectorAll('option');
            
            // Réinitialiser la sélection (pour select multiple)
            Array.from(countrySelect.options).forEach(option => {
                option.selected = false;
            });
            
            options.forEach(option => {
                if (option.value === '') {
                    option.style.display = 'block';
                } else {
                    const optionContinent = option.getAttribute('data-continent');
                    if (selectedContinent === '' || optionContinent === selectedContinent) {
                        option.style.display = 'block';
                    } else {
                        option.style.display = 'none';
                        // Désélectionner les options cachées
                        option.selected = false;
                    }
                }
            });
        });
    }
    
    // Afficher le nombre de fichiers sélectionnés pour l'upload multiple
    const galleryFilesInput = document.getElementById('galleryFilesInput');
    const fileCountDisplay = document.getElementById('fileCountDisplay');
    const fileCountSpan = document.getElementById('fileCount');
    
    if (galleryFilesInput && fileCountDisplay && fileCountSpan) {
        galleryFilesInput.addEventListener('change', function() {
            const fileCount = this.files.length;
            if (fileCount > 0) {
                fileCountSpan.textContent = fileCount;
                fileCountDisplay.style.display = 'block';
            } else {
                fileCountDisplay.style.display = 'none';
            }
        });
    }
    
    // Gérer l'ajout d'images à la galerie
    const addGalleryBtn = document.getElementById('addGalleryImage');
    const galleryContainer = document.getElementById('galleryContainer');
    
    if (addGalleryBtn && galleryContainer) {
        addGalleryBtn.addEventListener('click', function() {
            const galleryItem = document.createElement('div');
            galleryItem.className = 'gallery-item mb-3 p-3 border rounded';
            galleryItem.setAttribute('data-index', galleryIndex);
            galleryItem.innerHTML = `
                <div class="row align-items-center">
                    <div class="col-md-5">
                        <label class="form-label small">Image</label>
                        <input type="file" name="gallery_images[${galleryIndex}][file]" class="form-control form-control-sm" accept="image/*">
                    </div>
                    <div class="col-md-5">
                        <label class="form-label small">Texte alternatif</label>
                        <input type="text" name="gallery_images[${galleryIndex}][alt]" class="form-control form-control-sm" 
                               placeholder="Description">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small d-block">&nbsp;</label>
                        <button type="button" class="btn btn-sm btn-danger remove-gallery-item" title="Supprimer">
                            <i class="fa fa-times"></i>
                        </button>
                    </div>
                </div>
            `;
            galleryContainer.appendChild(galleryItem);
            galleryIndex++;
            
            // Ajouter l'événement de suppression
            galleryItem.querySelector('.remove-gallery-item').addEventListener('click', function() {
                galleryItem.remove();
            });
        });
    }
    
    // Gérer la suppression des images existantes
    document.querySelectorAll('.remove-gallery-item').forEach(btn => {
        btn.addEventListener('click', function() {
            this.closest('.gallery-item').remove();
        });
    });
    
    // Gestion des assurances
    

    

    
    // Fonction pour configurer les événements d'un vol

    
    // Renuméroter les vols
    
});
</script>

<!-- Quill Editor - Éditeur de texte riche -->
<link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
<script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>
<style>
    #descriptionEditor {
        min-height: 300px;
        background: white;
    }
    .ql-container {
        font-size: 14px;
        font-family: Arial, sans-serif;
    }
    .ql-editor {
        min-height: 300px;
    }
</style>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Créer l'éditeur Quill
    var quill = new Quill('#descriptionEditor', {
        theme: 'snow',
        modules: {
            toolbar: [
                [{ 'header': [1, 2, 3, 4, 5, 6, false] }],
                ['bold', 'italic', 'underline', 'strike'],
                [{ 'color': [] }, { 'background': [] }],
                [{ 'list': 'ordered'}, { 'list': 'bullet' }],
                [{ 'align': [] }],
                ['link', 'image'],
                ['clean']
            ]
        },
        placeholder: 'Rédigez votre description complète ici...'
    });
    
    // Fonction pour nettoyer et formater le texte collé
    function cleanPastedText(html) {
        if (!html) return '';
        
        // Créer un élément temporaire pour parser le HTML
        var tempDiv = document.createElement('div');
        tempDiv.innerHTML = html;
        
        // Supprimer les scripts et styles dangereux
        var scripts = tempDiv.querySelectorAll('script, style, iframe, object, embed');
        scripts.forEach(function(el) { el.remove(); });
        
        // Nettoyer tous les éléments
        var elements = tempDiv.querySelectorAll('*');
        elements.forEach(function(el) {
            // Supprimer tous les styles inline (on gardera seulement le formatage de base)
            el.removeAttribute('style');
            
            // Supprimer les classes indésirables
            el.removeAttribute('class');
            el.removeAttribute('id');
            
            // Garder seulement les attributs essentiels
            var allowedAttrs = ['href', 'src', 'alt', 'title', 'target', 'rel'];
            Array.from(el.attributes).forEach(function(attr) {
                if (!allowedAttrs.includes(attr.name)) {
                    el.removeAttribute(attr.name);
                }
            });
            
            // Convertir les balises de formatage en balises simples
            var tagName = el.tagName.toLowerCase();
            if (tagName === 'b' || tagName === 'strong') {
                el.outerHTML = '<strong>' + el.innerHTML + '</strong>';
            } else if (tagName === 'i' || tagName === 'em') {
                el.outerHTML = '<em>' + el.innerHTML + '</em>';
            } else if (tagName === 'u') {
                el.outerHTML = '<u>' + el.innerHTML + '</u>';
            }
        });
        
        var cleanedHtml = tempDiv.innerHTML;
        
        // Normaliser les sauts de ligne multiples
        cleanedHtml = cleanedHtml.replace(/(<br\s*\/?>){3,}/gi, '<br><br>');
        cleanedHtml = cleanedHtml.replace(/(<br\s*\/?>){2}/gi, '</p><p>');
        
        // Convertir les <div> en <p>
        cleanedHtml = cleanedHtml.replace(/<div>/gi, '<p>');
        cleanedHtml = cleanedHtml.replace(/<\/div>/gi, '</p>');
        
        // S'assurer que le contenu est dans des paragraphes
        if (!cleanedHtml.trim().match(/^<[a-z]/i)) {
            cleanedHtml = '<p>' + cleanedHtml + '</p>';
        }
        
        // Nettoyer les paragraphes vides
        cleanedHtml = cleanedHtml.replace(/<p>\s*<\/p>/gi, '');
        cleanedHtml = cleanedHtml.replace(/<p><\/p>/gi, '');
        cleanedHtml = cleanedHtml.replace(/<p>\s*<br\s*\/?>\s*<\/p>/gi, '');
        
        // Normaliser les espaces multiples (mais garder les espaces dans le HTML)
        cleanedHtml = cleanedHtml.replace(/\s{3,}/g, ' ');
        
        // Supprimer les balises vides
        cleanedHtml = cleanedHtml.replace(/<(\w+)[^>]*>\s*<\/\1>/gi, '');
        
        return cleanedHtml;
    }
    
    // Gérer le collage de texte HTML
    quill.clipboard.addMatcher(Node.ELEMENT_NODE, function(node, delta) {
        // Nettoyer le HTML collé
        var tempDiv = document.createElement('div');
        tempDiv.appendChild(node.cloneNode(true));
        var cleanedHtml = cleanPastedText(tempDiv.innerHTML);
        
        // Créer un nouveau delta avec le contenu nettoyé
        var tempQuill = new Quill(document.createElement('div'));
        tempQuill.clipboard.dangerouslyPasteHTML(cleanedHtml);
        return tempQuill.getContents();
    });
    
    // Gérer le collage de texte brut
    quill.clipboard.addMatcher(Node.TEXT_NODE, function(node, delta) {
        var text = node.data;
        
        // Si c'est un texte brut avec des sauts de ligne, les convertir en paragraphes
        if (text.includes('\n') && text.length > 50) {
            var lines = text.split('\n');
            var ops = [];
            
            lines.forEach(function(line, index) {
                var trimmedLine = line.trim();
                if (trimmedLine) {
                    // Si la ligne est courte et en majuscules, c'est peut-être un titre
                    if (trimmedLine.length < 100 && trimmedLine === trimmedLine.toUpperCase() && trimmedLine.length > 3) {
                        ops.push({ insert: trimmedLine, attributes: { bold: true } });
                    } else {
                        ops.push({ insert: trimmedLine });
                    }
                    
                    if (index < lines.length - 1) {
                        ops.push({ insert: '\n' });
                    }
                } else if (index < lines.length - 1 && lines[index + 1].trim()) {
                    // Ligne vide entre deux paragraphes
                    ops.push({ insert: '\n' });
                }
            });
            
            return { ops: ops };
        }
        
        return delta;
    });
    
    // Synchroniser le contenu avec le textarea caché pour la soumission du formulaire
    var textarea = document.getElementById('descriptionTextarea');
    var form = document.querySelector('form[method="POST"]');
    
    if (form && textarea) {
        // Mettre à jour le textarea avant la soumission du formulaire
        form.addEventListener('submit', function(e) {
            textarea.value = quill.root.innerHTML;

            // Collecter les données des vols et les mettre dans le champ caché
            const flightsData = collectAllFlightsData();
            console.log('Collected flights data:', flightsData);

            // Vérifier si des prix ont été modifiés
            let priceModified = false;
            flightsData.forEach(flight => {
                if (flight.price && parseFloat(flight.price) > 0) {
                    priceModified = true;
                }
            });

            if (priceModified) {
                console.log('Prix détectés dans les vols');
            }

            document.getElementById('flightsData').value = JSON.stringify(flightsData);
        });
        // Mettre à jour aussi lors des changements (optionnel)
        quill.on('text-change', function() {
            textarea.value = quill.root.innerHTML;
        });
    }
    
    // Intercepter le collage et formater automatiquement
    quill.root.addEventListener('paste', function(e) {
        e.preventDefault();
        
        var clipboardData = e.clipboardData || window.clipboardData;
        var pastedData = clipboardData.getData('text/html') || clipboardData.getData('text/plain');
        
        if (pastedData) {
            // Nettoyer le HTML collé
            var cleanedHtml = cleanPastedText(pastedData);
            
            // Insérer le contenu nettoyé dans l'éditeur
            var range = quill.getSelection(true);
            if (range) {
                quill.clipboard.dangerouslyPasteHTML(range.index, cleanedHtml);
                // Déplacer le curseur après le contenu collé
                var length = quill.getLength();
                quill.setSelection(length);
            }
        }
    });
    
    // ========== GESTION DES DÉPARTS ==========
    <?php if ($trip): ?>
    const addDepartureBtn = document.getElementById('addDepartureBtn');
    const departuresContainer = document.getElementById('departuresContainer');
    
    // Fonction pour collecter toutes les données des vols
    function collectAllFlightsData() {
        const flights = [];

        // Collecter TOUS les éléments de vol (existants et nouveaux)
        const flightItems = document.querySelectorAll('.flight-item');

        flightItems.forEach((flightItem) => {
            let flightData = {};
            const flightId = flightItem.getAttribute('data-id') || 'unknown';

            // Pour les nouveaux vols (data-id="new") ou les vols en mode édition
            const departureAirportEl = flightItem.querySelector('.flight-departure-airport');
            if (departureAirportEl) {
                // Mode édition - récupérer depuis les champs de formulaire
                flightData = {
                    departure_airport: departureAirportEl.value || '',
                    arrival_airport: flightItem.querySelector('.flight-return-airport')?.value || '',
                    departure_date: flightItem.querySelector('.flight-departure-date')?.value || '',
                    return_date: flightItem.querySelector('.flight-return-date')?.value || '',
                    departure_time: flightItem.querySelector('.flight-departure-time')?.value || '',
                    return_departure_time: flightItem.querySelector('.flight-return-time')?.value || '',
                    return_arrival_time: flightItem.querySelector('.flight-return-arrival-time')?.value || '',
                    price: flightItem.querySelector('.flight-price')?.value || '',
                    airline: flightItem.querySelector('.flight-airline')?.value || '',
                    flight_number: flightItem.querySelector('.flight-number')?.value || '',
                    available_seats: flightItem.querySelector('.flight-seats')?.value || '20',
                    is_active: 1
                };
                console.log(`Flight ${flightId} (EDIT MODE): price = ${flightData.price}`);
            } else {
                // Mode lecture seule - récupérer depuis les champs cachés
                flightData = {
                    departure_airport: flightItem.querySelector('.flight-original-departure-airport')?.value || '',
                    arrival_airport: flightItem.querySelector('.flight-original-arrival-airport')?.value || '',
                    departure_date: flightItem.querySelector('.flight-original-departure-date')?.value || '',
                    return_date: flightItem.querySelector('.flight-original-return-date')?.value || '',
                    departure_time: flightItem.querySelector('.flight-original-departure-time')?.value || '',
                    return_departure_time: flightItem.querySelector('.flight-original-return-departure-time')?.value || '',
                    return_arrival_time: flightItem.querySelector('.flight-original-return-arrival-time')?.value || '',
                    price: flightItem.querySelector('.flight-original-price')?.value || '',
                    airline: flightItem.querySelector('.flight-original-airline')?.value || '',
                    flight_number: flightItem.querySelector('.flight-original-flight-number')?.value || '',
                    available_seats: flightItem.querySelector('.flight-original-seats')?.value || '20',
                    is_active: 1
                };
                console.log(`Flight ${flightId} (READ-ONLY MODE): price = ${flightData.price}`);
            }

            // N'ajouter que si la date de départ n'est pas vide
            if (flightData.departure_date && flightData.departure_date.trim() !== '') {
                flights.push(flightData);
            }
        });

        return flights;
    }
    
    // Ajouter un nouveau départ
    if (addDepartureBtn && departuresContainer) {
        addDepartureBtn.addEventListener('click', function() {
            const newDepartureHtml = `
                <div class="departure-item mb-3 p-3 border rounded" data-id="new">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <strong>Nouveau départ</strong>
                                <div class="d-flex gap-2">
                                    <button type="button" class="btn btn-sm btn-primary force-save-departure" data-id="new">
                                        Enregistrer
                                    </button>
                                    <button type="button" class="btn btn-sm btn-success save-and-add-departure" data-id="new">
                                        <i class="fa fa-save me-1"></i> Enregistrer et ajouter villes/vols
                                    </button>
                                    <button type="button" class="btn btn-sm btn-danger remove-departure" data-id="new">
                                        <i class="fa fa-times"></i>
                                    </button>
                                </div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small">Date de départ</label>
                        <input type="date" class="form-control form-control-sm departure-date" data-id="new">
                    </div>
                    <div class="mb-2">
                        <label class="form-label small">Date de retour</label>
                        <input type="date" class="form-control form-control-sm departure-return-date" data-id="new">
                    </div>
                    <div class="mb-2">
                        <label class="form-label small">Prix (€)</label>
                        <input type="number" class="form-control form-control-sm departure-price" step="0.01" data-id="new">
                    </div>
                    <div class="mb-2">
                        <label class="form-label small">Places disponibles</label>
                        <input type="number" class="form-control form-control-sm departure-spots" value="12" data-id="new">
                    </div>
                    <div class="form-check">
                        <input class="form-check-input departure-guaranteed" type="checkbox" data-id="new">
                        <label class="form-check-label small">Départ garanti</label>
                    </div>
                </div>
            `;
            departuresContainer.insertAdjacentHTML('beforeend', newDepartureHtml);
            setupDepartureEvents(departuresContainer.lastElementChild);
        });
    }
    
    // Configurer les événements pour un départ
    function setupDepartureEvents(departureItem) {
        const departureId = departureItem.getAttribute('data-id');
        
        // Bouton d'édition du départ
        const editBtn = departureItem.querySelector('.edit-departure');
        if (editBtn) {
            editBtn.addEventListener('click', function() {
                const editForm = departureItem.querySelector('.departure-edit-form');
                if (editForm.style.display === 'none') {
                    editForm.style.display = 'block';
                    this.innerHTML = '<i class="fa fa-save"></i>';
                    this.classList.remove('btn-outline-primary');
                    this.classList.add('btn-success');
                } else {
                    // Sauvegarder
                    if (departureId === 'new') {
                        saveNewDeparture(departureItem);
                    } else {
                        updateDeparture(departureId);
                    }
                    editForm.style.display = 'none';
                    this.innerHTML = '<i class="fa fa-edit"></i>';
                    this.classList.remove('btn-success');
                    this.classList.add('btn-outline-primary');
                }
            });
        }
        
        // Sauvegarder automatiquement lors des modifications (uniquement si le formulaire est visible)
        const inputs = departureItem.querySelectorAll('.departure-edit-form input');
        inputs.forEach(input => {
            input.addEventListener('change', function() {
                const editForm = departureItem.querySelector('.departure-edit-form');
                if (editForm.style.display !== 'none') {
                    if (departureId === 'new') {
                        saveNewDeparture(departureItem);
                    } else {
                        updateDeparture(departureId);
                    }
                }
            });
        });
        
        // Supprimer
        const removeBtn = departureItem.querySelector('.remove-departure');
        if (removeBtn) {
            removeBtn.addEventListener('click', function() {
                if (departureId === 'new') {
                    departureItem.remove();
                } else {
                    deleteDeparture(departureId, departureItem);
                }
            });
        }

        // Bouton Enregistrer et ajouter villes/vols (pour nouveaux départs)
        const saveAndAddBtn = departureItem.querySelector('.save-and-add-departure');
        if (saveAndAddBtn) {
            saveAndAddBtn.addEventListener('click', function() {
                // Empêcher plusieurs clics
                saveAndAddBtn.disabled = true;
                const originalHtml = saveAndAddBtn.innerHTML;
                saveAndAddBtn.innerHTML = '<i class="fa fa-spinner fa-spin me-1"></i> Enregistrement...';

                // Valider la date de départ avant d'envoyer
                const dateInput = departureItem.querySelector('.departure-date');
                const departureDateValue = dateInput?.value || '';
                if (!departureDateValue) {
                    alert('Veuillez saisir la date de départ avant d\'enregistrer.');
                    dateInput?.focus();
                    saveAndAddBtn.disabled = false;
                    saveAndAddBtn.innerHTML = originalHtml;
                    return;
                }

                // Enregistrer le départ puis ouvrir l'UI d'ajout
                saveDepartureAjax(departureItem)
                .then(newId => {
                    // Mettre à jour l'attribut data-id et les boutons
                    departureItem.setAttribute('data-id', newId);
                    // Réactiver le bouton et restaurer le texte
                    saveAndAddBtn.disabled = false;
                    saveAndAddBtn.innerHTML = originalHtml;
                    // Appeler la création d'un vol (ou ouvrir la gestion des villes)
                    addFlightToDeparture(newId, departureDateValue);
                    // Optionnel: scroller vers le bloc de départ
                    departureItem.scrollIntoView({ behavior: 'smooth', block: 'center' });
                })
                .catch(err => {
                    console.error('Erreur sauvegarde départ:', err);
                    alert('Impossible d\'enregistrer le départ : ' + (err.message || err));
                    saveAndAddBtn.disabled = false;
                    saveAndAddBtn.innerHTML = originalHtml;
                });
            });
        }

        // Bouton minimaliste "Enregistrer" (force save)
        const forceSaveBtn = departureItem.querySelector('.force-save-departure');
        if (forceSaveBtn) {
            forceSaveBtn.addEventListener('click', function() {
                forceSaveBtn.disabled = true;
                const originalHtml = forceSaveBtn.innerHTML;
                forceSaveBtn.innerHTML = '<i class="fa fa-spinner fa-spin me-1"></i> Sauvegarde...';

                const dateInput = departureItem.querySelector('.departure-date');
                const departureDateValue = dateInput?.value || '';
                if (!departureDateValue) {
                    alert('Veuillez saisir la date de départ avant d\'enregistrer.');
                    dateInput?.focus();
                    forceSaveBtn.disabled = false;
                    forceSaveBtn.innerHTML = originalHtml;
                    return;
                }

                if (departureId === 'new') {
                    // nouvel enregistrement
                    saveDepartureAjax(departureItem)
                    .then(newId => {
                        // forcer le reload pour afficher l'élément sauvegardé
                        location.reload();
                    })
                    .catch(err => {
                        console.error('Erreur force save:', err);
                        alert('Impossible d\'enregistrer le départ : ' + (err.message || err));
                        forceSaveBtn.disabled = false;
                        forceSaveBtn.innerHTML = originalHtml;
                    });
                } else {
                    // mise à jour sur élément existant
                    updateDeparture(departureId)
                    .then(() => {
                        location.reload();
                    })
                    .catch(err => {
                        console.error('Erreur update départ:', err);
                        alert('Impossible de mettre à jour le départ : ' + (err.message || err));
                        forceSaveBtn.disabled = false;
                        forceSaveBtn.innerHTML = originalHtml;
                    });
                }
            });
        }
        
        // Bouton ajouter vol à ce départ
        const addFlightBtn = departureItem.querySelector('.add-flight-to-departure');
        if (addFlightBtn) {
            addFlightBtn.addEventListener('click', function() {
                console.log('setupDepartureEvents: add-flight clicked for departureId=', departureId, 'button data-departure-id=', this.getAttribute('data-departure-id'));
                const departureDate = this.getAttribute('data-departure-date');
                addFlightToDeparture(departureId, departureDate);
            });
        }
    }
    
    // Sauvegarder un nouveau départ
    function saveNewDeparture(departureItem) {
        const formData = new FormData();
        formData.append('trip_id', tripId);
        formData.append('departure_date', departureItem.querySelector('.departure-date').value);
        formData.append('return_date', departureItem.querySelector('.departure-return-date').value || '');
        formData.append('price', departureItem.querySelector('.departure-price').value || '');
        formData.append('available_spots', departureItem.querySelector('.departure-spots').value || 12);
        formData.append('is_guaranteed', departureItem.querySelector('.departure-guaranteed').checked ? '1' : '0');
        
        fetch('<?= APP_URL ?>/admin/departure-add', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                departureItem.setAttribute('data-id', data.id);
                const depStrong = departureItem.querySelector('strong');
                if (depStrong) depStrong.textContent = 'Départ #' + data.id;
                departureItem.querySelectorAll('input').forEach(input => {
                    input.setAttribute('data-id', data.id);
                });
                const removeDepBtn = departureItem.querySelector('.remove-departure');
                if (removeDepBtn) removeDepBtn.setAttribute('data-id', data.id);
            } else {
                alert('Erreur: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Erreur:', error);
            alert('Erreur lors de la sauvegarde');
        });
    }
    
    // Mettre à jour un départ
    function updateDeparture(departureId) {
        const departureItem = document.querySelector(`.departure-item[data-id="${departureId}"]`);
        if (!departureItem) return;
        
        const formData = new FormData();
        formData.append('departure_id', departureId);
        formData.append('departure_date', departureItem.querySelector('.departure-date').value);
        formData.append('return_date', departureItem.querySelector('.departure-return-date').value || '');
        formData.append('price', departureItem.querySelector('.departure-price').value || '');
        formData.append('available_spots', departureItem.querySelector('.departure-spots').value || 12);
        formData.append('is_guaranteed', departureItem.querySelector('.departure-guaranteed').checked ? '1' : '0');
        
        return fetch('<?= APP_URL ?>/admin/departure-update', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (!data.success) {
                alert('Erreur: ' + data.message);
                throw new Error(data.message || 'Erreur mise à jour');
            }
            return data;
        })
        .catch(error => {
            console.error('Erreur:', error);
            alert('Erreur lors de la mise à jour');
            throw error;
        });
    }
    
    // Supprimer un départ
    function deleteDeparture(departureId, departureItem) {
        if (!confirm('Êtes-vous sûr de vouloir supprimer ce départ ?')) {
            return;
        }
        
        const formData = new FormData();
        formData.append('departure_id', departureId);
        
        fetch('<?= APP_URL ?>/admin/departure-delete-ajax', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                departureItem.remove();
            } else {
                alert('Erreur: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Erreur:', error);
            alert('Erreur lors de la suppression');
        });
    }
    
    // Configurer les événements pour les départs existants
    document.querySelectorAll('.departure-item').forEach(departureItem => {
        setupDepartureEvents(departureItem);
    });
    
    // ========== GESTION DES VOLS ==========
    // Identifiant du voyage (utilisé par les appels AJAX)
    const tripId = <?= json_encode($trip['id'] ?? 0) ?>;
    
    // Bouton enregistrer tous les vols
    const saveAllFlightsBtn = document.getElementById('saveAllFlightsBtn');
    if (saveAllFlightsBtn) {
        saveAllFlightsBtn.addEventListener('click', function() {
            console.log('Save All Flights button clicked');
            saveAllFlights();
        });
    }
    
    // Fonction pour enregistrer tous les vols
    function saveAllFlights() {
        console.log('=== SAVE ALL FLIGHTS STARTED ===');

        // Collecter tous les vols (pas seulement les nouveaux)
        const allFlightsData = collectAllFlightsData();
        console.log('All flights data to save:', allFlightsData);

        if (allFlightsData.length === 0) {
            alert('Aucun vol à enregistrer.');
            return;
        }

        // Envoyer tous les vols au serveur pour sauvegarde forcée
        fetch('<?= APP_URL ?>/admin/trip-save-flights', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                trip_id: tripId,
                flights: allFlightsData
            })
        })
        .then(response => response.json())
        .then(data => {
            console.log('Save flights response:', data);
            if (data.success) {
                alert(`Vol(s) enregistré(s) avec succès !`);
                location.reload();
            } else {
                alert('Erreur lors de la sauvegarde: ' + (data.message || 'Erreur inconnue'));
            }
        })
        .catch(error => {
            console.error('Save flights error:', error);
            alert('Erreur réseau lors de la sauvegarde des vols.');
        });
    }
    
    // Version forcée de saveNewFlight sans vérifications
    function saveNewFlightForced(flightItem) {
        return new Promise((resolve, reject) => {
            const formData = new FormData();
            formData.append('trip_id', tripId || 0); // Allow 0 for new trips
            const departureAirportEl = flightItem.querySelector('.flight-departure-airport');
            const arrivalAirportEl = flightItem.querySelector('.flight-return-airport');
            const departureDateEl = flightItem.querySelector('.flight-departure-date');
            const returnDateEl = flightItem.querySelector('.flight-return-date');
            const departureTimeEl = flightItem.querySelector('.flight-departure-time');
            const returnDepartureTimeEl = flightItem.querySelector('.flight-return-time');
            const returnArrivalTimeEl = flightItem.querySelector('.flight-return-arrival-time');
            const priceEl = flightItem.querySelector('.flight-price');
            const airlineEl = flightItem.querySelector('.flight-airline');
            const flightNumberEl = flightItem.querySelector('.flight-number');
            const seatsEl = flightItem.querySelector('.flight-seats');
    
            formData.append('departure_airport', departureAirportEl?.value || '');
            formData.append('arrival_airport', arrivalAirportEl?.value || '');
            formData.append('departure_date', departureDateEl?.value || '');
            formData.append('return_date', returnDateEl?.value || '');
            formData.append('departure_time', departureTimeEl?.value || '');
            formData.append('return_departure_time', returnDepartureTimeEl?.value || '');
            formData.append('return_arrival_time', returnArrivalTimeEl?.value || '');
            formData.append('price', priceEl?.value || '');
            formData.append('airline', airlineEl?.value || '');
            formData.append('flight_number', flightNumberEl?.value || '');
            formData.append('available_seats', seatsEl?.value || 20);
            formData.append('is_active', 1);
    
            fetch('<?= APP_URL ?>/admin/flight-add', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    resolve();
                } else {
                    reject();
                }
            })
            .catch(() => reject());
        });
    }
    function addFlightToDeparture(departureId, departureDate) {
        if (tripId === 0) {
            alert('Veuillez d\'abord enregistrer le voyage avant d\'ajouter des vols.');
            return;
        }
        // Helper pour vérifier date valide
        function isValidDateObj(d) {
            return d instanceof Date && !isNaN(d.getTime());
        }

        function formatDateYYYYMMDD(d) {
            const yyyy = d.getFullYear();
            const mm = String(d.getMonth() + 1).padStart(2, '0');
            const dd = String(d.getDate()).padStart(2, '0');
            return `${yyyy}-${mm}-${dd}`;
        }

        let depDateObj = null;
        if (departureDate) {
            depDateObj = new Date(departureDate);
        }

        // Si la date passée est invalide, tenter de la récupérer depuis le DOM (le départ enregistré)
        if (!isValidDateObj(depDateObj)) {
            const depItem = document.querySelector(`.departure-item[data-id="${departureId}"]`);
            const domDate = depItem?.querySelector('.departure-date')?.value || '';
            if (domDate) depDateObj = new Date(domDate);
        }

        // Si toujours invalide, tomber sur la date d'aujourd'hui
        if (!isValidDateObj(depDateObj)) {
            depDateObj = new Date();
        }

        // Date du vol = jour précédant le départ
        const flightDepartureDate = new Date(depDateObj);
        flightDepartureDate.setDate(flightDepartureDate.getDate() - 1);
        const formattedFlightDate = formatDateYYYYMMDD(flightDepartureDate);

        // Calculer la date de retour : utiliser la valeur du DOM si disponible
        let returnDateObj = null;
        const depItemForReturn = document.querySelector(`.departure-item[data-id="${departureId}"]`);
        const domReturn = depItemForReturn?.querySelector('.departure-return-date')?.value || '';
        if (domReturn) {
            returnDateObj = new Date(domReturn);
        }
        if (!isValidDateObj(returnDateObj)) {
            // fallback : departure + 7 jours
            returnDateObj = new Date(depDateObj);
            returnDateObj.setDate(returnDateObj.getDate() + 7);
        }
        const formattedReturnDate = formatDateYYYYMMDD(returnDateObj);
        
        const newFlightHtml = `
            <div class="flight-item mb-2 p-2 border rounded bg-light" data-id="new">
                <div class="d-flex justify-content-between align-items-start">
                    <div class="flex-grow-1">
                        <div class="row g-1 mb-2">
                            <div class="col-md-3">
                                                <label class="form-label small">Ville/Aéroport</label>
                                                <input type="text" name="flight_departure_airport[]" class="form-control form-control-sm flight-departure-airport" placeholder="ex: Paris (CDG)" data-id="new">
                                            </div>
                            <div class="col-md-2">
                                <label class="form-label small">Date aller</label>
                                <input type="date" name="flight_departure_date[]" class="form-control form-control-sm flight-departure-date" value="${formattedFlightDate}" data-id="new">
                            </div>
                            <div class="col-md-1">
                                <label class="form-label small">Heure aller</label>
                                <input type="time" name="flight_departure_time[]" class="form-control form-control-sm flight-departure-time" value="10:00" data-id="new">
                            </div>
                            <div class="col-md-2">
                                <label class="form-label small">Prix (€)</label>
                                <input type="number" name="flight_price[]" class="form-control form-control-sm flight-price" step="0.01" data-id="new">
                            </div>
                            <div class="col-md-2">
                                <label class="form-label small">Compagnie</label>
                                <input type="text" name="flight_airline[]" class="form-control form-control-sm flight-airline" placeholder="Air France" data-id="new">
                            </div>
                            <div class="col-md-2">
                                <label class="form-label small">N° vol</label>
                                <input type="text" name="flight_number[]" class="form-control form-control-sm flight-number" placeholder="AF123" data-id="new">
                            </div>
                        </div>
                        <div class="row g-1">
                            <div class="col-md-3">
                                <label class="form-label small">Aéroport retour</label>
                                <input type="text" name="flight_return_airport[]" class="form-control form-control-sm flight-return-airport" placeholder="ex: Destination" value="Destination" data-id="new">
                            </div>
                            <div class="col-md-2">
                                <label class="form-label small">Date retour</label>
                                <input type="date" name="flight_return_date[]" class="form-control form-control-sm flight-return-date" value="${formattedReturnDate}" data-id="new">
                            </div>
                            <div class="col-md-1">
                                <label class="form-label small">Heure retour</label>
                                <input type="time" name="flight_return_time[]" class="form-control form-control-sm flight-return-time" value="15:00" data-id="new">
                            </div>
                            <div class="col-md-2">
                                <label class="form-label small">Heure arrivée retour</label>
                                <input type="time" name="flight_return_arrival_time[]" class="form-control form-control-sm flight-return-arrival-time" value="17:00" data-id="new">
                            </div>
                            <div class="col-md-2">
                                <label class="form-label small">N° vol retour</label>
                                <input type="text" name="flight_return_number[]" class="form-control form-control-sm flight-return-number" placeholder="AF456" data-id="new">
                            </div>
                            <div class="col-md-2">
                                <label class="form-label small">Places disponibles</label>
                                <input type="number" name="flight_seats[]" class="form-control form-control-sm flight-seats" value="20" min="1" data-id="new">
                            </div>
                        </div>
                    </div>
                    <div class="ms-2">
                        <button type="button" class="btn btn-sm btn-success save-flight" data-id="new">
                            <i class="fa fa-save"></i>
                        </button>
                        <button type="button" class="btn btn-sm btn-danger cancel-flight" data-id="new">
                            <i class="fa fa-times"></i>
                        </button>
                    </div>
                </div>
            </div>
        `;
        
        // Trouver le conteneur des vols pour ce départ
        const departureFlights = document.querySelector(`.departure-flights[data-departure-id="${departureId}"]`);
        if (departureFlights) {
            let flightsList = departureFlights.querySelector('.flights-list');
            // Si aucun conteneur de liste de vols n'existe (cas 'Aucun vol configuré'), le créer
            if (!flightsList) {
                // Retirer le message 'Aucun vol configuré pour ce départ' s'il existe
                const placeholder = departureFlights.querySelector('.text-center.text-muted');
                if (placeholder) placeholder.remove();

                flightsList = document.createElement('div');
                flightsList.className = 'flights-list';
                // Insérer le conteneur au bas de la section des vols
                departureFlights.appendChild(flightsList);
            }
            // Insérer le nouveau vol en tête de liste
            flightsList.insertAdjacentHTML('afterbegin', newFlightHtml);
            // Configurer les événements sur le nouvel élément
            setupFlightEvents(flightsList.firstElementChild);
        }
    }
    
    // Configurer les événements pour un vol
    function setupFlightEvents(flightItem) {
        const flightId = flightItem.getAttribute('data-id');
        
        // Bouton sauvegarder
        const saveBtn = flightItem.querySelector('.save-flight');
        if (saveBtn) {
            saveBtn.addEventListener('click', function() {
                if (flightId === 'new') {
                    saveNewFlight(flightItem);
                } else {
                    updateFlight(flightId);
                }
            });
        }
        
        // Bouton annuler
        const cancelBtn = flightItem.querySelector('.cancel-flight');
        if (cancelBtn) {
            cancelBtn.addEventListener('click', function() {
                flightItem.remove();
            });
        }
        
        // Bouton annuler édition
        const cancelEditBtn = flightItem.querySelector('.cancel-edit');
        if (cancelEditBtn) {
            cancelEditBtn.addEventListener('click', function() {
                // Revenir au mode affichage
                const displayDiv = flightItem.querySelector('.flight-display');
                const editDiv = flightItem.querySelector('.flight-edit');
                if (displayDiv && editDiv) {
                    displayDiv.style.display = 'block';
                    editDiv.style.display = 'none';
                }
            });
        }
        
        // Bouton modifier
        const editBtn = flightItem.querySelector('.edit-flight');
        if (editBtn) {
            editBtn.addEventListener('click', function() {
                // Basculer en mode édition
                const displayDiv = flightItem.querySelector('.flight-display');
                const editDiv = flightItem.querySelector('.flight-edit');
                if (displayDiv && editDiv) {
                    displayDiv.style.display = 'none';
                    editDiv.style.display = 'block';
                }
            });
        }
        
        // Bouton supprimer
        const removeBtn = flightItem.querySelector('.remove-flight');
        if (removeBtn) {
            removeBtn.addEventListener('click', function() {
                if (flightId === 'new') {
                    flightItem.remove();
                } else {
                    deleteFlight(flightId, flightItem);
                }
            });
        }
    }
    
    // Sauvegarder un nouveau vol
    function saveNewFlight(flightItem) {
        if (tripId === 0) {
            alert('Veuillez d\'abord enregistrer le voyage avant d\'ajouter des vols.');
            return;
        }
        const formData = new FormData();
        formData.append('trip_id', tripId);
        const departureAirportEl = flightItem.querySelector('.flight-departure-airport');
        const arrivalAirportEl = flightItem.querySelector('.flight-return-airport');
        const departureDateEl = flightItem.querySelector('.flight-departure-date');
        const returnDateEl = flightItem.querySelector('.flight-return-date');
        const departureTimeEl = flightItem.querySelector('.flight-departure-time');
        const returnDepartureTimeEl = flightItem.querySelector('.flight-return-time');
        const returnArrivalTimeEl = flightItem.querySelector('.flight-return-arrival-time');
        const priceEl = flightItem.querySelector('.flight-price');
        const airlineEl = flightItem.querySelector('.flight-airline');
        const flightNumberEl = flightItem.querySelector('.flight-number');
        const seatsEl = flightItem.querySelector('.flight-seats');

        if (!departureAirportEl) {
            console.error('saveNewFlight: departure airport input not found', flightItem);
            alert('Champ "Ville/Aéroport" manquant. Impossible d\'enregistrer le vol.');
            return;
        }

        formData.append('departure_airport', departureAirportEl?.value || '');
        formData.append('arrival_airport', arrivalAirportEl?.value || '');
        // if departure date missing, try to get from parent departure button data
        let departureDateValue = departureDateEl?.value || '';
        if (!departureDateValue) {
            const parentDepId = flightItem.closest('.departure-flights')?.getAttribute('data-departure-id') || flightItem.closest('.departure-item')?.getAttribute('data-id');
            const btn = document.querySelector(`.add-flight-to-departure[data-departure-id="${parentDepId}"]`);
            const dataDate = btn?.getAttribute('data-departure-date') || '';
            if (dataDate) departureDateValue = dataDate;
        }
        formData.append('departure_date', departureDateValue || '');
        formData.append('return_date', returnDateEl?.value || '');
        formData.append('departure_time', departureTimeEl?.value || '');
        formData.append('return_departure_time', returnDepartureTimeEl?.value || '');
        formData.append('return_arrival_time', returnArrivalTimeEl?.value || '');
        formData.append('price', priceEl?.value || '');
        formData.append('airline', airlineEl?.value || '');
        formData.append('flight_number', flightNumberEl?.value || '');
        formData.append('available_seats', seatsEl?.value || 20);
        // try to detect the linked departure id and include it for debugging/processing
        const linkedDepartureId = flightItem.closest('.departure-flights')?.getAttribute('data-departure-id') || flightItem.closest('.departure-item')?.getAttribute('data-id');
        if (linkedDepartureId) {
            formData.append('departure_id', linkedDepartureId);
        }

        // Debug: log formData content
        for (const pair of formData.entries()) {
            console.log('saveNewFlight formData', pair[0], pair[1]);
        }
        formData.append('is_active', 1);
        
        fetch('<?= APP_URL ?>/admin/flight-add', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            console.log('saveNewFlight response', data);
            if (data.success) {
                // Recharger la page pour afficher le nouveau vol
                location.reload();
            } else {
                alert('Erreur: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Erreur:', error);
            alert('Erreur lors de la sauvegarde du vol');
        });
    }
    
    // Supprimer un vol
    function deleteFlight(flightId, flightItem) {
        if (!confirm('Êtes-vous sûr de vouloir supprimer ce vol ?')) {
            return;
        }
        
        const formData = new FormData();
        formData.append('flight_id', flightId);
        
        fetch('<?= APP_URL ?>/admin/flight-delete-ajax', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                flightItem.remove();
            } else {
                alert('Erreur: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Erreur:', error);
            alert('Erreur lors de la suppression');
        });
    }
    
    // Mettre à jour un vol existant
    function updateFlight(flightId) {
        const flightItem = document.querySelector(`.flight-item[data-id="${flightId}"]`);
        if (!flightItem) return;
        
        const formData = new FormData();
        formData.append('flight_id', flightId);
        formData.append('departure_airport', flightItem.querySelector('.flight-departure-airport').value);
        formData.append('arrival_airport', flightItem.querySelector('.flight-return-airport')?.value || 'Destination');
        formData.append('departure_date', flightItem.querySelector('.flight-departure-date').value);
        formData.append('return_date', flightItem.querySelector('.flight-return-date')?.value || null);
        formData.append('departure_time', flightItem.querySelector('.flight-departure-time').value);
        formData.append('return_departure_time', flightItem.querySelector('.flight-return-time')?.value || null);
        formData.append('return_arrival_time', flightItem.querySelector('.flight-return-arrival-time')?.value || null);
        formData.append('price', flightItem.querySelector('.flight-price').value);
        formData.append('airline', flightItem.querySelector('.flight-airline').value);
        formData.append('flight_number', flightItem.querySelector('.flight-number').value);
        formData.append('return_flight_number', flightItem.querySelector('.flight-return-number')?.value || null);
        formData.append('available_seats', flightItem.querySelector('.flight-seats')?.value || 20);
        
        fetch('<?= APP_URL ?>/admin/flight-update-ajax', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Recharger la page pour afficher les changements
                location.reload();
            } else {
                alert('Erreur: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Erreur:', error);
            alert('Erreur lors de la mise à jour');
        });
    }
    
    // Configurer les événements pour les vols existants
    document.querySelectorAll('.flight-item').forEach(flightItem => {
        setupFlightEvents(flightItem);
    });

    // Sauvegarde d'un départ via AJAX (retourne une Promise qui résout l'ID du départ)
    function saveDepartureAjax(departureItem) {
        return new Promise((resolve, reject) => {
            try {
                if (tripId === 0) {
                    reject(new Error('Veuillez d\'abord enregistrer le voyage avant d\'ajouter des départs.'));
                    return;
                }
                console.log('saveDepartureAjax: called for item', departureItem);
                const formData = new FormData();
                formData.append('trip_id', tripId);
                // Récupérer champs depuis le formulaire d'édition du départ
                formData.append('departure_date', departureItem.querySelector('.departure-date')?.value || '');
                formData.append('return_date', departureItem.querySelector('.departure-return-date')?.value || '');
                formData.append('price', departureItem.querySelector('.departure-price')?.value || '');
                formData.append('available_spots', departureItem.querySelector('.departure-spots')?.value || 12);
                if (departureItem.querySelector('.departure-guaranteed')?.checked) {
                    formData.append('is_guaranteed', 1);
                }
                // Debug: lister les valeurs
                for (const pair of formData.entries()) {
                    console.log('saveDepartureAjax formData', pair[0], pair[1]);
                }

                fetch('<?= APP_URL ?>/admin/departure-add', {
                    method: 'POST',
                    body: formData
                })
                .then(r => {
                    // Si la réponse n'est pas JSON, afficher le texte pour debugging
                    const ct = r.headers.get('content-type') || '';
                    if (!ct.includes('application/json')) {
                        return r.text().then(text => { throw new Error('Réponse non JSON: ' + text); });
                    }
                    return r.json();
                })
                .then(json => {
                    console.log('saveDepartureAjax: response', json);
                    if (json.success && json.id) {
                        // Mettre à jour l'attribut data-id du bloc de départ
                        departureItem.setAttribute('data-id', json.id);
                        // Mettre à jour les boutons d'ajout de vol pour utiliser ce nouvel ID
                        const addBtns = departureItem.querySelectorAll('.add-flight-to-departure');
                        const depDateVal = departureItem.querySelector('.departure-date')?.value || '';
                        addBtns.forEach(b => {
                            b.setAttribute('data-departure-id', json.id);
                            b.setAttribute('data-departure-date', depDateVal);
                        });
                        console.log('saveDepartureAjax: updated add-flight buttons with id and date', json.id, depDateVal);
                        resolve(json.id);
                    } else {
                        reject(json.message || 'Erreur enregistrement départ');
                    }
                })
                .catch(err => {
                    console.error('saveDepartureAjax fetch error:', err);
                    reject(err);
                });
            } catch (e) {
                reject(e);
            }
        });
    }

    // Événements pour les boutons "Ajouter un vol" dans chaque départ
    document.querySelectorAll('.add-flight-to-departure').forEach(btn => {
        btn.addEventListener('click', function() {
            console.log('global handler: add-flight clicked, data-departure-id=', this.getAttribute('data-departure-id'), 'data-departure-date=', this.getAttribute('data-departure-date'));
            const departureId = this.getAttribute('data-departure-id');
            const departureDate = this.getAttribute('data-departure-date') || '';

            if (!departureId || departureId === 'new' || departureId === '') {
                // Trouver le bloc de formulaire d'édition du départ le plus proche
                const departureItem = this.closest('.departure-item') || this.closest('.departure-edit-form');
                if (!departureItem) {
                    alert('Impossible de trouver le départ à enregistrer');
                    return;
                }

                // Enregistrer le départ puis ajouter le vol
                saveDepartureAjax(departureItem)
                .then(newId => {
                    addFlightToDeparture(newId, departureDate);
                })
                .catch(err => {
                    console.error('Erreur sauvegarde départ:', err);
                    alert('Impossible d\'enregistrer le départ : ' + (err.message || err));
                });
            } else {
                // Déjà enregistré : ajout direct du vol
                addFlightToDeparture(departureId, departureDate);
            }
        });
    });

    // ========== GESTION DES VOLS (INLINE) - ANCIEN CODE ==========
    const addFlightBtnInline = document.getElementById('addFlightBtnInline');
    const flightsContainerInline = document.getElementById('flightsContainerInline');
    
    // Ajouter un nouveau vol
    if (addFlightBtnInline && flightsContainerInline) {
        addFlightBtnInline.addEventListener('click', function() {
            const newFlightHtml = `
                <div class="flight-item-inline mb-3 p-3 border rounded" data-id="new">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <strong>Nouveau vol</strong>
                        <button type="button" class="btn btn-sm btn-danger remove-flight-inline" data-id="new">
                            <i class="fa fa-times"></i>
                        </button>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small">Aéroport départ</label>
                        <input type="text" class="form-control form-control-sm flight-departure-airport" data-id="new">
                    </div>
                    <div class="mb-2">
                        <label class="form-label small">Aéroport arrivée</label>
                        <input type="text" class="form-control form-control-sm flight-arrival-airport" data-id="new">
                    </div>
                    <div class="mb-2">
                        <label class="form-label small">Date départ</label>
                        <input type="date" class="form-control form-control-sm flight-departure-date" data-id="new">
                    </div>
                    <div class="mb-2">
                        <label class="form-label small">Heure départ</label>
                        <input type="time" class="form-control form-control-sm flight-departure-time" data-id="new">
                    </div>
                    <div class="mb-2">
                        <label class="form-label small">Prix (€)</label>
                        <input type="number" class="form-control form-control-sm flight-price" step="0.01" data-id="new">
                    </div>
                    <div class="mb-2">
                        <label class="form-label small">Compagnie</label>
                        <input type="text" class="form-control form-control-sm flight-airline" data-id="new">
                    </div>
                </div>
            `;
            flightsContainerInline.insertAdjacentHTML('beforeend', newFlightHtml);
            setupFlightInlineEvents(flightsContainerInline.lastElementChild);
        });
    }
    
    // Configurer les événements pour un vol
    function setupFlightInlineEvents(flightItem) {
        const flightId = flightItem.getAttribute('data-id');
        
        // Sauvegarder automatiquement lors des modifications
        const inputs = flightItem.querySelectorAll('input');
        inputs.forEach(input => {
            input.addEventListener('change', function() {
                if (flightId === 'new') {
                    saveNewFlight(flightItem);
                } else {
                    updateFlight(flightId);
                }
            });
        });
        
        // Supprimer
        const removeBtn = flightItem.querySelector('.remove-flight-inline');
        if (removeBtn) {
            removeBtn.addEventListener('click', function() {
                if (flightId === 'new') {
                    flightItem.remove();
                } else {
                    deleteFlight(flightId, flightItem);
                }
            });
        }
    }
    
    // Sauvegarder un nouveau vol
    function saveNewFlight(flightItem) {
        if (tripId === 0) {
            alert('Veuillez d\'abord enregistrer le voyage avant d\'ajouter des vols.');
            return;
        }
        const formData = new FormData();
        formData.append('trip_id', tripId);
        const departureAirportEl = flightItem.querySelector('.flight-departure-airport');
        const arrivalAirportEl = flightItem.querySelector('.flight-arrival-airport');
        const departureDateEl = flightItem.querySelector('.flight-departure-date');
        const departureTimeEl = flightItem.querySelector('.flight-departure-time');
        const priceEl = flightItem.querySelector('.flight-price');
        const airlineEl = flightItem.querySelector('.flight-airline');

        if (!departureAirportEl) {
            console.error('saveNewFlight (inline): departure airport input not found', flightItem);
            alert('Champ "Aéroport départ" manquant. Impossible d\'enregistrer le vol.');
            return;
        }

        // inline variant: prefill departure_date if missing from button data
        let departureDateValue = departureDateEl?.value || '';
        if (!departureDateValue) {
            const parentDepId = flightItem.closest('.departure-flights')?.getAttribute('data-departure-id') || flightItem.closest('.departure-item')?.getAttribute('data-id');
            const btn = document.querySelector(`.add-flight-to-departure[data-departure-id="${parentDepId}"]`);
            const dataDate = btn?.getAttribute('data-departure-date') || '';
            if (dataDate) departureDateValue = dataDate;
        }

        formData.append('departure_airport', departureAirportEl?.value || '');
        formData.append('arrival_airport', arrivalAirportEl?.value || '');
        formData.append('departure_date', departureDateValue || '');
        formData.append('departure_time', departureTimeEl?.value || '');
        formData.append('price', priceEl?.value || '0');
        formData.append('airline', airlineEl?.value || '');

        const linkedDepartureIdInline = flightItem.closest('.departure-flights')?.getAttribute('data-departure-id') || flightItem.closest('.departure-item')?.getAttribute('data-id');
        if (linkedDepartureIdInline) formData.append('departure_id', linkedDepartureIdInline);

        for (const pair of formData.entries()) {
            console.log('saveNewFlight (inline) formData', pair[0], pair[1]);
        }
        
        fetch('<?= APP_URL ?>/admin/flight-add', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                flightItem.setAttribute('data-id', data.id);
                const flightStrong = flightItem.querySelector('strong');
                if (flightStrong) flightStrong.textContent = 'Vol #' + data.id;
                flightItem.querySelectorAll('input').forEach(input => {
                    input.setAttribute('data-id', data.id);
                });
                const removeFlightInlineBtn = flightItem.querySelector('.remove-flight-inline');
                if (removeFlightInlineBtn) removeFlightInlineBtn.setAttribute('data-id', data.id);
            } else {
                alert('Erreur: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Erreur:', error);
            alert('Erreur lors de la sauvegarde');
        });
    }
    
    // Mettre à jour un vol
    function updateFlight(flightId) {
        const flightItem = document.querySelector(`.flight-item-inline[data-id="${flightId}"]`);
        if (!flightItem) return;
        
        const formData = new FormData();
        formData.append('flight_id', flightId);
        formData.append('departure_airport', flightItem.querySelector('.flight-departure-airport').value);
        formData.append('arrival_airport', flightItem.querySelector('.flight-arrival-airport').value);
        formData.append('departure_date', flightItem.querySelector('.flight-departure-date').value);
        formData.append('departure_time', flightItem.querySelector('.flight-departure-time').value || '');
        formData.append('price', flightItem.querySelector('.flight-price').value || '0');
        formData.append('airline', flightItem.querySelector('.flight-airline').value || '');
        
        fetch('<?= APP_URL ?>/admin/flight-update', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (!data.success) {
                alert('Erreur: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Erreur:', error);
            alert('Erreur lors de la mise à jour');
        });
    }
    
    // Supprimer un vol
    function deleteFlight(flightId, flightItem) {
        if (!confirm('Êtes-vous sûr de vouloir supprimer ce vol ?')) {
            return;
        }
        
        const formData = new FormData();
        formData.append('flight_id', flightId);
        
        fetch('<?= APP_URL ?>/admin/flight-delete-ajax', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                flightItem.remove();
            } else {
                alert('Erreur: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Erreur:', error);
            alert('Erreur lors de la suppression');
        });
    }
    
    // Configurer les événements pour les vols existants
    document.querySelectorAll('.flight-item-inline').forEach(flightItem => {
        setupFlightInlineEvents(flightItem);
    });
    
    // ===== GESTION DES ASSURANCES =====
    const addInsuranceBtn = document.getElementById('addInsuranceBtn');
    const insurancesContainer = document.getElementById('insurancesContainer');
    
    if (addInsuranceBtn && insurancesContainer && tripId) {
        addInsuranceBtn.addEventListener('click', function() {
            const idx = window.insuranceNextIndex ? window.insuranceNextIndex() : insuranceNextIndex++;
            const newInsuranceHtml = `
                <div class="insurance-item card mb-3 p-3 new-insurance">
                    <input type="hidden" name="insurances[${idx}][id]" value="">
                    <div class="row align-items-start">
                        <div class="col-md-8">
                            <div class="row">
                                <div class="col-md-6 mb-2">
                                    <label class="form-label small mb-1">Nom</label>
                                    <input type="text" name="insurances[${idx}][name]" class="form-control form-control-sm insurance-name" 
                                           placeholder="Nom de l'assurance">
                                </div>
                                <div class="col-md-6 mb-2">
                                    <label class="form-label small mb-1">Prix (€)</label>
                                    <input type="number" name="insurances[${idx}][price]" class="form-control form-control-sm insurance-price" 
                                           value="0" step="0.01" min="0" placeholder="0.00">
                                </div>
                                <div class="col-md-12 mb-2">
                                    <label class="form-label small mb-1">Description</label>
                                    <textarea name="insurances[${idx}][description]" class="form-control form-control-sm insurance-description" rows="2" 
                                              placeholder="Description courte"></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="d-flex gap-2 justify-content-end">
                                <button type="button" class="btn btn-sm btn-success create-insurance" title="Créer">
                                    <i class="fa fa-check"></i>
                                </button>
                                <button type="button" class="btn btn-sm btn-secondary cancel-insurance" title="Annuler">
                                    <i class="fa fa-times"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            `;
            insurancesContainer.insertAdjacentHTML('beforeend', newInsuranceHtml);
            setupInsuranceEvents();
        });
    }
    
    // Configurer les événements des assurances (existantes et nouvelles)
    function setupInsuranceEvents() {
        // Boutons de sauvegarde
        document.querySelectorAll('.save-insurance').forEach(btn => {
            btn.removeEventListener('click', null);
            btn.addEventListener('click', function() {
                const insuranceItem = this.closest('.insurance-item');
                const insuranceId = this.getAttribute('data-id');
                const name = insuranceItem.querySelector('.insurance-name').value.trim();
                const price = insuranceItem.querySelector('.insurance-price').value.trim();
                const description = insuranceItem.querySelector('.insurance-description').value.trim();
                
                if (!name) {
                    alert('Veuillez entrer un nom pour l\'assurance');
                    return;
                }
                
                const formData = new FormData();
                formData.append('action', 'update_insurance');
                formData.append('trip_id', tripId);
                formData.append('insurance_id', insuranceId);
                formData.append('name', name);
                formData.append('price', price);
                formData.append('description', description);
                
                fetch('<?= APP_URL ?>/admin/insurance-save', {
                    method: 'POST',
                    body: formData
                })
                .then(response => {
                    if (!response.ok) {
                        throw new Error(`HTTP ${response.status}: ${response.statusText}`);
                    }
                    return response.text().then(text => {
                        console.log('Response text:', text);
                        try {
                            return JSON.parse(text);
                        } catch (e) {
                            console.error('Failed to parse JSON:', text);
                            throw new Error('Invalid JSON response: ' + text);
                        }
                    });
                })
                .then(data => {
                    if (data.success) {
                        alert('✓ Assurance mise à jour');
                        location.reload();
                    } else {
                        alert('Erreur: ' + (data.message || 'Impossible de mettre à jour'));
                    }
                })
                .catch(error => {
                    console.error('Erreur détaillée:', error);
                    alert('Erreur lors de la mise à jour: ' + error.message);
                });
            });
        });
        
        // Boutons de création (nouvelles assurances)
        document.querySelectorAll('.create-insurance').forEach(btn => {
            btn.removeEventListener('click', null);
            btn.addEventListener('click', function() {
                const insuranceItem = this.closest('.insurance-item');
                const name = insuranceItem.querySelector('.insurance-name').value.trim();
                const price = insuranceItem.querySelector('.insurance-price').value.trim();
                const description = insuranceItem.querySelector('.insurance-description').value.trim();
                
                if (!name) {
                    alert('Veuillez entrer un nom pour l\'assurance');
                    return;
                }
                
                const formData = new FormData();
                formData.append('action', 'create_insurance');
                formData.append('trip_id', tripId);
                formData.append('name', name);
                formData.append('price', price);
                formData.append('description', description);
                
                fetch('<?= APP_URL ?>/admin/insurance-save', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('✓ Assurance créée');
                        location.reload();
                    } else {
                        alert('Erreur: ' + (data.message || 'Impossible de créer'));
                    }
                })
                .catch(error => {
                    console.error('Erreur:', error);
                    alert('Erreur lors de la création');
                });
            });
        });
        
        // Boutons de suppression
        document.querySelectorAll('.delete-insurance').forEach(btn => {
            btn.removeEventListener('click', null);
            btn.addEventListener('click', function() {
                if (!confirm('Êtes-vous sûr de vouloir supprimer cette assurance?')) {
                    return;
                }
                
                const insuranceId = this.getAttribute('data-id');
                const formData = new FormData();
                formData.append('action', 'delete_insurance');
                formData.append('trip_id', tripId);
                formData.append('insurance_id', insuranceId);
                
                fetch('<?= APP_URL ?>/admin/insurance-save', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('✓ Assurance supprimée');
                        location.reload();
                    } else {
                        alert('Erreur: ' + (data.message || 'Impossible de supprimer'));
                    }
                })
                .catch(error => {
                    console.error('Erreur:', error);
                    alert('Erreur lors de la suppression');
                });
            });
        });
        
        // Boutons d'annulation (nouvelles assurances)
        document.querySelectorAll('.cancel-insurance').forEach(btn => {
            btn.removeEventListener('click', null);
            btn.addEventListener('click', function() {
                this.closest('.insurance-item').remove();
            });
        });
    }
    
    // Initialiser les événements au chargement
    setupInsuranceEvents();
    
    <?php endif; ?>
});
</script>

<?php require_once __DIR__ . '/layouts/footer.php'; ?>

