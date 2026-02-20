<?php
$pageTitle = 'À propos - Copines de Voyage';
$pageDescription = 'Découvrez l\'histoire et la mission de Copines de Voyage, agence de voyages spécialisée dans les voyages entre femmes. Plus de 40 000 voyageuses déjà parties avec nous !';
$currentPage = 'about';
require_once __DIR__ . '/../layouts/header.php';
?>

<!-- Header Start -->
<div class="container-fluid bg-breadcrumb">
    <div class="container text-center py-5" style="max-width: 900px;">
        <h3 class="text-white display-3 mb-4">À propos de nous</h3>
        <ol class="breadcrumb justify-content-center mb-0">
            <li class="breadcrumb-item"><a href="<?= APP_URL ?>/">Accueil</a></li>
            <li class="breadcrumb-item active text-white">À propos</li>
        </ol>    
    </div>
</div>
<!-- Header End -->

<!-- About Start -->
<div class="container-fluid about py-5">
    <div class="container py-5">
        <div class="row g-5 align-items-center">
            <div class="col-lg-5">
                <div class="h-100">
                    <img src="<?= APP_URL ?>/img/DSC_08630_aca4eb6d33.jpg" class="img-fluid w-100 h-100" alt="Copines de Voyage" style="border-radius: 10px;">
                </div>
            </div>
            <div class="col-lg-7" style="background: linear-gradient(rgba(255, 255, 255, .8), rgba(255, 255, 255, .8)), url(<?= APP_URL ?>/img/about-img-1.png);">
                <h5 class="section-about-title pe-3">Notre histoire</h5>
                <h1 class="mb-4">Bienvenue chez <span class="text-primary">Copines de Voyage</span></h1>
                <p class="mb-4">Copines de Voyage est née d'une simple constatation : de nombreuses femmes rêvent de voyager seules, d'explorer le monde et de vivre des aventures inoubliables, mais hésitent à partir seule par peur ou par manque de compagnons de voyage.</p>
                <p class="mb-4">Notre mission est de permettre à toutes les femmes de réaliser leurs rêves de voyage en leur offrant la possibilité de partir seule tout en rejoignant un groupe de femmes partageant les mêmes aspirations. Nous créons des expériences de voyage authentiques, sécurisées et enrichissantes dans plus de 80 destinations à travers le monde.</p>
                <div class="row gy-2 gx-4 mb-4">
                    <div class="col-sm-6">
                        <p class="mb-0"><i class="fa fa-arrow-right text-primary me-2"></i>Plus de 40 000 voyageuses</p>
                    </div>
                    <div class="col-sm-6">
                        <p class="mb-0"><i class="fa fa-arrow-right text-primary me-2"></i>Plus de 80 destinations</p>
                    </div>
                    <div class="col-sm-6">
                        <p class="mb-0"><i class="fa fa-arrow-right text-primary me-2"></i>Communauté de 1 160 000 membres</p>
                    </div>
                    <div class="col-sm-6">
                        <p class="mb-0"><i class="fa fa-arrow-right text-primary me-2"></i>Note moyenne de 4.7/5</p>
                    </div>
                    <div class="col-sm-6">
                        <p class="mb-0"><i class="fa fa-arrow-right text-primary me-2"></i>Guides francophones</p>
                    </div>
                    <div class="col-sm-6">
                        <p class="mb-0"><i class="fa fa-arrow-right text-primary me-2"></i>Assistance 24h/7j</p>
                    </div>
                </div>
                <a class="btn btn-primary rounded-pill py-3 px-5 mt-2" href="<?= APP_URL ?>/destinations">Découvrir nos voyages</a>
            </div>
        </div>
    </div>
</div>
<!-- About End -->

<!-- Mission & Values Start -->
<div class="container-fluid bg-light py-5">
    <div class="container py-5">
        <div class="mx-auto text-center mb-5" style="max-width: 900px;">
            <h5 class="section-title px-3">Notre mission</h5>
            <h1 class="mb-4">Pourquoi Copines de Voyage ?</h1>
            <p class="mb-0">Nous croyons que chaque femme mérite de vivre des aventures extraordinaires, de découvrir de nouvelles cultures et de créer des souvenirs inoubliables, même en voyageant seule.</p>
        </div>
        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <div class="service-content-inner d-flex flex-column align-items-center bg-white border border-primary rounded p-4 text-center h-100">
                    <div class="service-icon p-4">
                        <i class="fa fa-heart fa-4x text-primary"></i>
                    </div>
                    <div class="service-content">
                        <h5 class="mb-3">Voyages 100% féminins</h5>
                        <p class="mb-0">Nous proposons exclusivement des voyages entre femmes pour créer un environnement bienveillant et sécurisé où chaque voyageuse peut s'épanouir pleinement.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="service-content-inner d-flex flex-column align-items-center bg-white border border-primary rounded p-4 text-center h-100">
                    <div class="service-icon p-4">
                        <i class="fa fa-users fa-4x text-primary"></i>
                    </div>
                    <div class="service-content">
                        <h5 class="mb-3">Petits groupes</h5>
                        <p class="mb-0">Nos groupes de 3 à 12 personnes maximum favorisent la convivialité, les échanges authentiques et permettent une expérience de voyage personnalisée.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="service-content-inner d-flex flex-column align-items-center bg-white border border-primary rounded p-4 text-center h-100">
                    <div class="service-icon p-4">
                        <i class="fa fa-comments fa-4x text-primary"></i>
                    </div>
                    <div class="service-content">
                        <h5 class="mb-3">Échanges avant le départ</h5>
                        <p class="mb-0">Notre plateforme vous permet d'échanger avec vos futures copines de voyage avant même de réserver, créant ainsi des liens dès le départ.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="service-content-inner d-flex flex-column align-items-center bg-white border border-primary rounded p-4 text-center h-100">
                    <div class="service-icon p-4">
                        <i class="fa fa-globe fa-4x text-primary"></i>
                    </div>
                    <div class="service-content">
                        <h5 class="mb-3">Guides francophones</h5>
                        <p class="mb-0">Tous nos voyages sont accompagnés par des guides locaux francophones passionnés qui partagent leur connaissance approfondie de la destination.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="service-content-inner d-flex flex-column align-items-center bg-white border border-primary rounded p-4 text-center h-100">
                    <div class="service-icon p-4">
                        <i class="fa fa-shield-alt fa-4x text-primary"></i>
                    </div>
                    <div class="service-content">
                        <h5 class="mb-3">Sécurité et confiance</h5>
                        <p class="mb-0">Votre sécurité est notre priorité. Nous sélectionnons soigneusement nos partenaires locaux et offrons une assistance 24h/7j à destination.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="service-content-inner d-flex flex-column align-items-center bg-white border border-primary rounded p-4 text-center h-100">
                    <div class="service-icon p-4">
                        <i class="fa fa-handshake fa-4x text-primary"></i>
                    </div>
                    <div class="service-content">
                        <h5 class="mb-3">Communauté solidaire</h5>
                        <p class="mb-0">Rejoignez une communauté de plus d'un million de femmes qui partagent la même passion pour le voyage et l'aventure.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Mission & Values End -->

<!-- Team Start -->
<div class="container-fluid py-5">
    <div class="container py-5">
        <div class="mx-auto text-center mb-5" style="max-width: 900px;">
            <h5 class="section-title px-3">Notre équipe</h5>
            <h1 class="mb-4">Rencontrez notre équipe</h1>
            <p class="mb-0">Une équipe passionnée et dévouée à votre service pour vous offrir les meilleures expériences de voyage.</p>
        </div>
        <div class="row g-4 justify-content-center">
            <div class="col-lg-4 col-md-6">
                <div class="bg-white rounded p-4 text-center shadow-sm h-100">
                    <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 120px; height: 120px;">
                        <i class="fa fa-user fa-4x"></i>
                    </div>
                    <h4 class="mb-2">Élodie</h4>
                    <p class="text-primary mb-3">Fondatrice & Directrice</p>
                    <p class="mb-0">Passionnée de voyages et entrepreneure dans l'âme, Élodie a créé Copines de Voyage pour permettre à toutes les femmes de réaliser leurs rêves d'aventure.</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="bg-white rounded p-4 text-center shadow-sm h-100">
                    <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 120px; height: 120px;">
                        <i class="fa fa-user fa-4x"></i>
                    </div>
                    <h4 class="mb-2">Samantha</h4>
                    <p class="text-primary mb-3">Responsable Destinations</p>
                    <p class="mb-0">Samantha sélectionne avec soin chaque destination et s'assure que tous nos voyages offrent des expériences authentiques et mémorables.</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="bg-white rounded p-4 text-center shadow-sm h-100">
                    <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 120px; height: 120px;">
                        <i class="fa fa-user fa-4x"></i>
                    </div>
                    <h4 class="mb-2">Laurane</h4>
                    <p class="text-primary mb-3">Conseillère Voyages</p>
                    <p class="mb-0">Laurane est là pour vous accompagner dans le choix de votre voyage et répondre à toutes vos questions avec bienveillance et professionnalisme.</p>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Team End -->

<!-- Contact Info Start -->
<div class="container-fluid bg-light py-5">
    <div class="container py-5">
        <div class="row g-5">
            <div class="col-lg-4">
                <div class="bg-white rounded p-4 text-center h-100 shadow-sm">
                    <i class="fa fa-map-marker-alt fa-3x text-primary mb-3"></i>
                    <h4 class="text-primary mb-3">Notre adresse</h4>
                    <p class="mb-0">3 Rue des Filles du Calvaire<br>75003 Paris, France</p>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="bg-white rounded p-4 text-center h-100 shadow-sm">
                    <i class="fa fa-phone-alt fa-3x text-primary mb-3"></i>
                    <h4 class="text-primary mb-3">Téléphone</h4>
                    <p class="mb-0">+33 07 56 83 59 56</p>
                    <p class="mb-0 small text-muted">De 9h à 18h du lundi au vendredi</p>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="bg-white rounded p-4 text-center h-100 shadow-sm">
                    <i class="fa fa-envelope-open fa-3x text-primary mb-3"></i>
                    <h4 class="text-primary mb-3">Email</h4>
                    <p class="mb-0"><a href="mailto:contact@copineenvoyage.com">contact@copineenvoyage.com</a></p>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Contact Info End -->

<?php require_once __DIR__ . '/../components/testimonials.php'; ?>
<?php require_once __DIR__ . '/../components/faq.php'; ?>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>

