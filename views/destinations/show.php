<?php
require_once __DIR__ . '/../../app/Models/Trip.php';

$tripModel = new Trip();
$pageTitle = htmlspecialchars($trip['title'] ?? '');
$pageDescription = htmlspecialchars($trip['short_description'] ?? $trip['title'] ?? '');
$currentPage = 'destinations';
require_once __DIR__ . '/../layouts/header.php';
?>

<!-- Header Start -->
<div class="container-fluid bg-breadcrumb">
    <div class="container text-center py-5" style="max-width: 900px;">
        <h3 class="text-white display-3 mb-4"><?= htmlspecialchars($trip['title'] ?? '') ?></h3>
        <ol class="breadcrumb justify-content-center mb-0">
            <li class="breadcrumb-item"><a href="<?= APP_URL ?>/">Accueil</a></li>
            <li class="breadcrumb-item"><a href="<?= APP_URL ?>/destinations">Destinations</a></li>
            <li class="breadcrumb-item active text-white"><?= htmlspecialchars($trip['title'] ?? '') ?></li>
        </ol>    
    </div>
</div>
<!-- Header End -->

<!-- Trip Detail Start -->
<div class="container-fluid py-5 px-0">
    <div class="container-fluid px-4 px-md-5">
        <!-- Titre -->
        <div class="mb-4">
            <h1 class="display-4 fw-bold"><?= htmlspecialchars($trip['title'] ?? '') ?></h1>
        </div>
        
        <!-- Galerie d'images - Pleine largeur -->
        <div class="bg-white rounded shadow-sm p-4 mb-4">
            <?php if (!empty($gallery_images)): ?>
                <!-- Version Desktop : 1 grande image à gauche + 3 petites à droite -->
                <div class="trip-gallery-desktop d-none d-lg-block mb-4">
                    <div class="row g-3">
            <div class="col-lg-8">
                            <div class="gallery-main-image position-relative overflow-hidden rounded" style="height: 500px;">
                                <?php 
                                $mainImageUrl = $gallery_images[0]['image_url'];
                                if (strpos($mainImageUrl, 'http') === 0) {
                                    // URL absolue
                                } elseif (strpos($mainImageUrl, '/') === 0) {
                                    $mainImageUrl = APP_URL . $mainImageUrl;
                                } else {
                                    $mainImageUrl = APP_URL . '/' . $mainImageUrl;
                                }
                                // Cache-busting avec ID unique
                                $mainImageUrl .= '?v=' . $gallery_images[0]['id'] . '&t=' . time();
                                ?>
                                <img src="<?= htmlspecialchars($mainImageUrl ?? '') ?>" 
                                     class="img-fluid w-100 h-100" 
                                     style="object-fit: cover; transition: transform 0.3s;" 
                                     alt="<?= htmlspecialchars($gallery_images[0]['alt_text'] ?: ($trip['title'] ?? '')) ?>"
                                     onerror="console.error('Image error:', this.src); this.src='<?= APP_URL ?>/img/blog-1.jpg'"
                                     onmouseover="this.style.transform='scale(1.05)'"
                                     onmouseout="this.style.transform='scale(1)'">
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="d-flex flex-column position-relative rounded" style="height: 500px; overflow: hidden;">
                                <?php 
                                // Calculer la hauteur : 500px / 3 = 166.67px par image (bouton intégré dans la dernière)
                                $imageHeight = 500 / 3;
                                $smallImages = array_slice($gallery_images, 1, 3);
                                $actualIndex = 1;
                                foreach ($smallImages as $idx => $galleryImg): 
                                    $isLast = ($idx === 2);
                                ?>
                                    <div class="gallery-small-image position-relative overflow-hidden<?= $idx === 0 ? ' rounded-top' : '' ?><?= $idx === 1 ? ' rounded-0' : '' ?><?= $isLast ? ' rounded-bottom' : '' ?>" 
                                         style="cursor: pointer; height: <?= round($imageHeight, 2) ?>px; flex-shrink: 0;<?= $idx < 2 ? ' border-bottom: 2px solid #fff;' : '' ?>" 
                                         data-bs-toggle="modal" data-bs-target="#galleryModal" data-image-index="<?= $actualIndex ?>">
                                        <?php 
                                        $smallImageUrl = $galleryImg['image_url'];
                                        if (strpos($smallImageUrl, 'http') === 0) {
                                            // URL absolue
                                        } elseif (strpos($smallImageUrl, '/') === 0) {
                                            $smallImageUrl = APP_URL . $smallImageUrl;
                                        } else {
                                            $smallImageUrl = APP_URL . '/' . $smallImageUrl;
                                        }
                                        // Cache-busting avec ID unique
                                        $smallImageUrl .= '?v=' . $galleryImg['id'] . '&t=' . time();
                                        ?>
                                        <img src="<?= htmlspecialchars($smallImageUrl) ?>"
                                             data-image-id="<?= $galleryImg['id'] ?>"
                                             data-image-url="<?= htmlspecialchars($galleryImg['image_url'] ?? '') ?>" 
                                             class="img-fluid w-100 h-100" 
                                             style="object-fit: cover; transition: transform 0.3s;" 
                                             alt="<?= htmlspecialchars($galleryImg['alt_text'] ?: ($trip['title'] ?? '')) ?>"
                                             onerror="console.error('Image error:', this.src); this.src='<?= APP_URL ?>/img/blog-1.jpg'"
                                             onmouseover="this.style.transform='scale(1.05)'"
                                             onmouseout="this.style.transform='scale(1)'">
                                        
                                        <?php if ($isLast): ?>
                                            <!-- Bouton intégré en overlay sur la dernière image -->
                                            <div class="position-absolute bottom-0 start-0 end-0 p-2" style="background: linear-gradient(to top, rgba(0,0,0,0.7) 0%, rgba(0,0,0,0.5) 50%, transparent 100%);">
                                                <button type="button" class="btn btn-primary w-100 border-0 shadow-sm" 
                                                        data-bs-toggle="modal" data-bs-target="#galleryModal" 
                                                        onclick="event.stopPropagation();"
                                                        style="height: 45px; font-weight: 600; font-size: 0.9rem;">
                                                    <i class="fa fa-images me-2"></i>Voir toutes les photos (<?= count($gallery_images) ?>)
                                                </button>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                <?php 
                                    $actualIndex++;
                                endforeach; 
                                ?>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Version Mobile : 1 image + bouton -->
                <div class="trip-gallery-mobile d-lg-none mb-4">
                    <div class="position-relative overflow-hidden rounded mb-3" style="height: 300px;">
                        <?php 
                        $mobileImageUrl = $gallery_images[0]['image_url'];
                        if (strpos($mobileImageUrl, 'http') === 0) {
                            // URL absolue
                        } elseif (strpos($mobileImageUrl, '/') === 0) {
                            $mobileImageUrl = APP_URL . $mobileImageUrl;
                        } else {
                            $mobileImageUrl = APP_URL . '/' . $mobileImageUrl;
                        }
                        // Cache-busting avec ID unique
                        $mobileImageUrl .= '?v=' . $gallery_images[0]['id'] . '&t=' . time();
                        ?>
                        <img src="<?= htmlspecialchars($mobileImageUrl ?? '') ?>" 
                             class="img-fluid w-100 h-100" 
                             style="object-fit: cover;" 
                             alt="<?= htmlspecialchars($gallery_images[0]['alt_text'] ?: $trip['title']) ?>"
                             onerror="console.error('Image error:', this.src); this.src='<?= APP_URL ?>/img/blog-1.jpg'">
                    </div>
                    <button type="button" class="btn btn-primary w-100" 
                            data-bs-toggle="modal" data-bs-target="#galleryModal" 
                            style="height: 50px; font-weight: 600;">
                        <i class="fa fa-images me-2"></i>Voir toutes les photos (<?= count($gallery_images) ?>)
                    </button>
                </div>
            <?php else: ?>
                <!-- Si pas de galerie, afficher l'image principale -->
                <img src="<?= APP_URL ?>/<?= htmlspecialchars($trip['image_url'] ?? 'img/blog-1.jpg') ?>" 
                     class="img-fluid rounded mb-4 w-100" alt="<?= htmlspecialchars($trip['title'] ?? '') ?>">
            <?php endif; ?>
                    
                    <!-- Informations sous la galerie -->
                    <div class="trip-info-cards mt-4">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="info-card p-3 border rounded text-center">
                                    <i class="fa fa-users text-primary fs-4 mb-2"></i>
                                    <p class="mb-0 fw-bold">Groupe de <?= $trip['min_travelers'] ?> à <?= $trip['max_travelers'] ?> personnes</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info-card p-3 border rounded text-center">
                                    <i class="fa fa-moon text-primary fs-4 mb-2"></i>
                                    <p class="mb-0 fw-bold">
                                        <?php 
                                        if (!empty($trip['duration_custom'])) {
                                            echo htmlspecialchars($trip['duration_custom'] ?? '');
                                        } else {
                                            echo $trip['duration_days'] . ' nuits sur place';
                                        }
                                        ?>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
        </div>
        
        <!-- Pays - Pleine largeur -->
        <?php if (!empty($countries)): ?>
            <div class="bg-white rounded shadow-sm p-4 mb-4">
                <h5 class="mb-3">
                    <i class="fa fa-map-marker-alt text-primary me-2"></i>
                    <?= count($countries) > 1 ? 'Pays' : 'Pays' ?>
                </h5>
                <div class="d-flex flex-wrap gap-2">
                    <?php foreach ($countries as $country): ?>
                        <span class="badge px-3 py-2" style="background-color: #0d6efd; color: #ffffff; font-weight: 500;">
                            <i class="fa fa-flag me-1"></i>
                            <?= htmlspecialchars($country) ?>
                        </span>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
        
        <!-- Collection - Pleine largeur -->
        <?php if (!empty($categories)): ?>
            <div class="bg-white rounded shadow-sm p-4 mb-4">
                <h5 class="mb-3">Collection</h5>
                <div class="d-flex flex-wrap gap-2">
                    <?php foreach ($categories as $category): ?>
                        <a href="<?= APP_URL ?>/collections/<?= htmlspecialchars($category['slug'] ?? '') ?>" 
                           class="badge bg-primary text-white px-3 py-2 text-decoration-none">
                            <?php if (!empty($category['icon'])): ?>
                                <i class="fa <?= htmlspecialchars($category['icon']) ?> me-1"></i>
                            <?php endif; ?>
                            <?= htmlspecialchars($category['name'] ?? '') ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
        
        <!-- Description avec bloc réservation à droite -->
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="bg-white rounded shadow-sm p-4">
                    <?php if (!empty($trip['description'])): ?>
                        <div class="mb-4">
                            <h4>Description</h4>
                            <div class="trip-description">
                                <?= $trip['description'] ?>
                            </div>
                        </div>
                    <?php endif; ?>
                    
                    <?php if (!empty($options)): ?>
                        <div class="mb-4">
                            <h4>Ce qui est inclus</h4>
                            <div class="row g-3">
                                <?php foreach ($options as $option): ?>
                                    <div class="col-md-6">
                                        <div class="d-flex align-items-start">
                                            <i class="fa <?= htmlspecialchars($option['icon'] ?? 'fa-check') ?> text-primary me-2 mt-1"></i>
                                            <div>
                                                <strong><?= htmlspecialchars($option['name'] ?? '') ?></strong>
                                                <?php if (!empty($option['description'])): ?>
                                                    <p class="mb-0 small text-muted"><?= htmlspecialchars($option['description'] ?? '') ?></p>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($city_prices_by_departure ?? [])): ?>
                        <div class="mb-4">
                            <h4>Villes de départ</h4>

                            <div class="accordion" id="cityPricesAccordion">
                                <?php foreach (($departures ?? []) as $departure): ?>
                                    <?php
                                    $departureId = intval($departure['id'] ?? 0);
                                    $cityPrices = ($city_prices_by_departure[$departureId] ?? []);
                                    if (empty($cityPrices)) {
                                        continue;
                                    }
                                    $headingId = 'cityPricesHeading_' . $departureId;
                                    $collapseId = 'cityPricesCollapse_' . $departureId;
                                    ?>

                                    <div class="accordion-item">
                                        <h2 class="accordion-header" id="<?= htmlspecialchars($headingId) ?>">
                                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#<?= htmlspecialchars($collapseId) ?>" aria-expanded="false" aria-controls="<?= htmlspecialchars($collapseId) ?>">
                                                Départ du <?= date('d/m/Y', strtotime($departure['departure_date'])) ?>
                                            </button>
                                        </h2>
                                        <div id="<?= htmlspecialchars($collapseId) ?>" class="accordion-collapse collapse" aria-labelledby="<?= htmlspecialchars($headingId) ?>" data-bs-parent="#cityPricesAccordion">
                                            <div class="accordion-body">
                                                <div class="list-group">
                                                    <?php foreach ($cityPrices as $row): ?>
                                                        <div class="list-group-item d-flex justify-content-between align-items-center">
                                                            <div class="fw-bold"><?= htmlspecialchars($row['city_name'] ?? '') ?></div>
                                                            <div class="text-muted">À partir de <strong><?= number_format(floatval($row['total_price'] ?? 0), 0, ',', ' ') ?> €</strong></div>
                                                        </div>
                                                    <?php endforeach; ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($flights_by_departure ?? [])): ?>
                        <div class="mb-4">
                            <h4>Vols</h4>

                            <div class="accordion" id="flightsAccordion">
                                <?php foreach (($departures ?? []) as $idx => $departure): ?>
                                    <?php
                                    $departureId = intval($departure['id'] ?? 0);
                                    $citiesFlights = ($flights_by_departure[$departureId] ?? []);
                                    if (empty($citiesFlights)) {
                                        continue;
                                    }
                                    $headingId = 'flightHeading_' . $departureId;
                                    $collapseId = 'flightCollapse_' . $departureId;
                                    ?>

                                    <div class="accordion-item">
                                        <h2 class="accordion-header" id="<?= htmlspecialchars($headingId) ?>">
                                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#<?= htmlspecialchars($collapseId) ?>" aria-expanded="false" aria-controls="<?= htmlspecialchars($collapseId) ?>">
                                                Départ du <?= date('d/m/Y', strtotime($departure['departure_date'])) ?>
                                            </button>
                                        </h2>
                                        <div id="<?= htmlspecialchars($collapseId) ?>" class="accordion-collapse collapse" aria-labelledby="<?= htmlspecialchars($headingId) ?>" data-bs-parent="#flightsAccordion">
                                            <div class="accordion-body">
                                                <?php foreach ($citiesFlights as $cityName => $cityFlights): ?>
                                                    <div class="mb-3">
                                                        <div class="d-flex justify-content-between align-items-center">
                                                            <h6 class="mb-1 text-primary"><?= htmlspecialchars($cityName) ?></h6>
                                                            <?php
                                                            $prices = array_filter(array_map(function($f) {
                                                                return isset($f['price']) ? floatval($f['price']) : null;
                                                            }, $cityFlights), function($v) {
                                                                return $v !== null;
                                                            });
                                                            $minPrice = !empty($prices) ? min($prices) : null;
                                                            ?>
                                                            <?php if ($minPrice !== null): ?>
                                                                <small class="text-muted">À partir de <strong><?= number_format($minPrice, 0, ',', ' ') ?> €</strong></small>
                                                            <?php endif; ?>
                                                        </div>

                                                        <div class="table-responsive">
                                                            <table class="table table-sm align-middle mb-0">
                                                                <thead>
                                                                    <tr>
                                                                        <th>Compagnie</th>
                                                                        <th>Aller</th>
                                                                        <th>Retour</th>
                                                                        <th class="text-end">Supplément</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    <?php foreach ($cityFlights as $flight): ?>
                                                                        <tr>
                                                                            <td><?= htmlspecialchars($flight['airline'] ?? '') ?></td>
                                                                            <td>
                                                                                <?= htmlspecialchars($flight['departure_airport'] ?? '') ?> → <?= htmlspecialchars($flight['arrival_airport'] ?? '') ?>
                                                                                <?php if (!empty($flight['departure_date'])): ?>
                                                                                    <br><small class="text-muted"><?= date('d/m/Y', strtotime($flight['departure_date'])) ?> <?= !empty($flight['departure_time']) ? date('H:i', strtotime($flight['departure_time'])) : '' ?></small>
                                                                                <?php endif; ?>
                                                                            </td>
                                                                            <td>
                                                                                <?= htmlspecialchars($flight['arrival_airport'] ?? '') ?> → <?= htmlspecialchars($flight['departure_airport'] ?? '') ?>
                                                                                <?php
                                                                                $returnDate = $flight['return_departure_date'] ?? ($flight['return_date'] ?? null);
                                                                                $returnTime = $flight['return_departure_time'] ?? null;
                                                                                ?>
                                                                                <?php if (!empty($returnDate)): ?>
                                                                                    <br><small class="text-muted"><?= date('d/m/Y', strtotime($returnDate)) ?> <?= !empty($returnTime) ? date('H:i', strtotime($returnTime)) : '' ?></small>
                                                                                <?php endif; ?>
                                                                            </td>
                                                                            <td class="text-end fw-bold text-success"><?= number_format(floatval($flight['price'] ?? 0), 0, ',', ' ') ?> €</td>
                                                                        </tr>
                                                                    <?php endforeach; ?>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                <?php endforeach; ?>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Bloc Réserver ce voyage à droite -->
            <div class="col-lg-4">
                <div class="bg-white rounded shadow-sm p-4 sticky-top" style="top: 100px;">
                    <h4 class="mb-4">Réserver ce voyage</h4>
                    
                    <div class="mb-4">
                        <h3 class="text-primary mb-2">À partir de <?= number_format($trip['price_from'], 0, ',', ' ') ?> €</h3>
                        <p class="text-muted small">Par personne</p>
                    </div>
                    
                    <?php if (!empty($departures)): ?>
                        <div class="mb-4">
                            <h5>Dates de départ disponibles</h5>
                            <div class="list-group">
                                <?php foreach (array_slice($departures, 0, 5) as $departure): ?>
                                    <div class="list-group-item">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div class="flex-grow-1">
                                                <strong><?= date('d/m/Y', strtotime($departure['departure_date'])) ?></strong>
                                                <?php if ($departure['is_guaranteed']): ?>
                                                    <span class="badge bg-success ms-2">Garanti</span>
                                                <?php endif; ?>
                                                <p class="mb-0 small text-muted"><?= $departure['available_spots'] ?> places disponibles</p>
                                                <?php if (isset($user) && $user): ?>
                                                    <?php 
                                                    // Récupérer le numéro WhatsApp dynamique
                                                    $whatsapp_number = '33780938395'; // Valeur par défaut
                                                    try {
                                                        require_once __DIR__ . '/../../app/Models/Setting.php';
                                                        $setting = new Setting();
                                                        $whatsapp_number = $setting->get('whatsapp_number', '33780938395');
                                                    } catch (Exception $e) {
                                                        // Utiliser la valeur par défaut en cas d'erreur
                                                    }
                                                    ?>
                                                    <a href="<?= 'https://wa.me/' . $whatsapp_number . '?text=' . rawurlencode('Bonjour, je suis intéressée par le voyage ' . ($trip['title'] ?? '')) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-success mt-2">
                                                        <i class="fa fa-whatsapp me-1"></i>Discuter
                                                    </a>
                                                <?php endif; ?>
                                            </div>
                                            <?php if ($departure['price']): ?>
                                                <span class="text-primary fw-bold ms-2"><?= number_format($departure['price'], 0, ',', ' ') ?> €</span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                    
                    <?php if (isset($user) && $user): ?>
                        <a href="<?= APP_URL ?>/reservation?trip=<?= $trip['id'] ?>" class="btn btn-primary w-100 py-3 rounded-pill mb-2">
                            <i class="fa fa-calendar-check me-2"></i>Réserver maintenant
                        </a>
                    <?php else: ?>
                        <a href="<?= APP_URL ?>/reservation?trip=<?= $trip['id'] ?>" class="btn btn-primary w-100 py-3 rounded-pill mb-2">
                            <i class="fa fa-user-plus me-2"></i>S'inscrire pour réserver
                        </a>
                    <?php endif; ?>
                    
                    <?php if (isset($user) && $user): ?>
                        <?php 
                        // Récupérer le numéro WhatsApp dynamique
                        $whatsapp_number = '33780938395'; // Valeur par défaut
                        try {
                            require_once __DIR__ . '/../../app/Models/Setting.php';
                            $setting = new Setting();
                            $whatsapp_number = $setting->get('whatsapp_number', '33780938395');
                        } catch (Exception $e) {
                            // Utiliser la valeur par défaut en cas d'erreur
                        }
                        ?>
                        <a href="<?= 'https://wa.me/' . $whatsapp_number . '?text=' . rawurlencode('Bonjour, je suis intéressée par le voyage ' . ($trip['title'] ?? '')) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-outline-success w-100 py-3 rounded-pill mb-2">
                            <i class="fa fa-whatsapp me-2"></i>Discuter
                        </a>
                        <button id="favorite-btn" class="btn <?= ($is_favorite ?? false) ? 'btn-danger' : 'btn-outline-primary' ?> w-100 py-3 rounded-pill" onclick="toggleFavorite(<?= $trip['id'] ?>)">
                            <i class="fa fa-heart<?= ($is_favorite ?? false) ? '' : '-o' ?> me-2"></i>
                            <span id="favorite-text"><?= ($is_favorite ?? false) ? 'Retirer des favoris' : 'Ajouter aux favoris' ?></span>
                        </button>
                    <?php else: ?>
                        <?php 
                        // Récupérer le numéro WhatsApp dynamique
                        $whatsapp_number = '33780938395'; // Valeur par défaut
                        try {
                            require_once __DIR__ . '/../../app/Models/Setting.php';
                            $setting = new Setting();
                            $whatsapp_number = $setting->get('whatsapp_number', '33780938395');
                        } catch (Exception $e) {
                            // Utiliser la valeur par défaut en cas d'erreur
                        }
                        ?>
                        <a href="<?= 'https://wa.me/' . $whatsapp_number . '?text=' . rawurlencode('Bonjour, je suis intéressée par le voyage ' . ($trip['title'] ?? '')) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-outline-success w-100 py-3 rounded-pill mb-2">
                            <i class="fa fa-whatsapp me-2"></i>Discuter
                        </a>
                        <a href="<?= APP_URL ?>/connexion" class="btn btn-outline-primary w-100 py-3 rounded-pill">
                            <i class="fa fa-heart-o me-2"></i>Ajouter aux favoris
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
            </div>
</div>
<!-- Trip Detail End -->

<script>
const tripId = <?= $trip['id'] ?>;
const isFavorite = <?= ($is_favorite ?? false) ? 'true' : 'false' ?>;

function toggleFavorite(tripId) {
    const btn = document.getElementById('favorite-btn');
    const text = document.getElementById('favorite-text');
    const icon = btn.querySelector('i');
    
    // Désactiver le bouton pendant la requête
    btn.disabled = true;
    const originalHtml = btn.innerHTML;
    btn.innerHTML = '<i class="fa fa-spinner fa-spin me-2"></i>Chargement...';
    
    const formData = new FormData();
    formData.append('trip_id', tripId);
    
    fetch('<?= APP_URL ?>/api/favorites/toggle', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        btn.disabled = false;
        
        if (data.success) {
            // Mettre à jour l'apparence du bouton
            if (data.is_favorite) {
                btn.classList.remove('btn-outline-primary');
                btn.classList.add('btn-danger');
                icon.classList.remove('fa-heart-o');
                icon.classList.add('fa-heart');
                text.textContent = 'Retirer des favoris';
            } else {
                btn.classList.remove('btn-danger');
                btn.classList.add('btn-outline-primary');
                icon.classList.remove('fa-heart');
                icon.classList.add('fa-heart-o');
                text.textContent = 'Ajouter aux favoris';
            }
            
            // Afficher un message de succès
            showNotification(data.message, 'success');
        } else {
            showNotification(data.message || 'Une erreur est survenue', 'error');
            btn.innerHTML = originalHtml;
        }
    })
    .catch(error => {
        btn.disabled = false;
        btn.innerHTML = originalHtml;
        console.error('Error:', error);
        showNotification('Une erreur est survenue', 'error');
    });
}

function showNotification(message, type) {
    // Créer une notification simple
    const notification = document.createElement('div');
    notification.className = `alert alert-${type === 'success' ? 'success' : 'danger'} alert-dismissible fade show position-fixed`;
    notification.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
    notification.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    document.body.appendChild(notification);
    
    // Retirer après 3 secondes
    setTimeout(() => {
        notification.remove();
    }, 3000);
}
</script>


<!-- Gallery Modal -->
<?php if (!empty($gallery_images)): ?>
<div class="modal fade" id="galleryModal" tabindex="-1" aria-labelledby="galleryModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content bg-dark border-0">
            <div class="modal-header border-0">
                <h5 class="modal-title text-white" id="galleryModalLabel">Galerie photos</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
            <div class="modal-body p-0">
                <div id="galleryCarousel" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-inner">
                        <?php foreach ($gallery_images as $index => $galleryImg): ?>
                            <div class="carousel-item <?= $index === 0 ? 'active' : '' ?>">
                                <?php 
                                $modalImageUrl = $galleryImg['image_url'];
                                if (strpos($modalImageUrl, 'http') === 0) {
                                    // URL absolue
                                } elseif (strpos($modalImageUrl, '/') === 0) {
                                    $modalImageUrl = APP_URL . $modalImageUrl;
                                } else {
                                    $modalImageUrl = APP_URL . '/' . $modalImageUrl;
                                }
                                // Cache-busting avec ID unique pour chaque image
                                $modalImageUrl .= '?v=' . $galleryImg['id'] . '&idx=' . $index . '&t=' . time();
                                ?>
                                <img src="<?= htmlspecialchars($modalImageUrl ?? '') ?>"
                                     data-image-id="<?= $galleryImg['id'] ?>"
                                     data-image-index="<?= $index ?>"
                                     class="d-block w-100" 
                                     style="max-height: 80vh; object-fit: contain;" 
                                     alt="<?= htmlspecialchars($trip['title'] ?? '') ?>"
                                     onerror="console.error('Image error:', this.src); this.src='<?= APP_URL ?>/img/blog-1.jpg'">
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <?php if (count($gallery_images) > 1): ?>
                        <button class="carousel-control-prev" type="button" data-bs-target="#galleryCarousel" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Précédent</span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#galleryCarousel" data-bs-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Suivant</span>
                        </button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Debug: Vérifier toutes les images chargées
    console.log('=== DEBUG GALERIE ===');
    const allImages = document.querySelectorAll('#galleryCarousel img');
    console.log('Nombre d\'images dans le carousel:', allImages.length);
    allImages.forEach((img, idx) => {
        console.log(`Image ${idx}:`, {
            src: img.src,
            id: img.getAttribute('data-image-id'),
            index: img.getAttribute('data-image-index')
        });
    });
    
    // Ouvrir le modal à l'image sélectionnée
    const galleryModal = document.getElementById('galleryModal');
    if (galleryModal) {
        galleryModal.addEventListener('show.bs.modal', function(event) {
            const button = event.relatedTarget;
            const imageIndex = parseInt(button.getAttribute('data-image-index') || 0);
            console.log('Ouverture modal à l\'index:', imageIndex);
            const carousel = galleryModal.querySelector('#galleryCarousel');
            if (carousel) {
                const carouselInstance = bootstrap.Carousel.getInstance(carousel) || new bootstrap.Carousel(carousel);
                carouselInstance.to(imageIndex);
            }
        });
    }
    
    // Vérifier les images de la galerie principale
    const gallerySmallImages = document.querySelectorAll('.gallery-small-image img');
    console.log('Images petites galeries:', gallerySmallImages.length);
    gallerySmallImages.forEach((img, idx) => {
        console.log(`Petite image ${idx}:`, {
            src: img.src,
            id: img.getAttribute('data-image-id'),
            url: img.getAttribute('data-image-url')
        });
    });
});
</script>
<?php endif; ?>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>



