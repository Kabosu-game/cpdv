<?php
$pageTitle = 'Contact';
$pageDescription = 'Contactez Copines de Voyage pour toute question sur nos voyages entre femmes';
$currentPage = 'contact';
require_once __DIR__ . '/../layouts/header.php';
?>

<!-- Header Start -->
<div class="container-fluid bg-breadcrumb">
    <div class="container text-center py-5" style="max-width: 900px;">
        <h3 class="text-white display-3 mb-4">Contactez-nous</h3>
        <ol class="breadcrumb justify-content-center mb-0">
            <li class="breadcrumb-item"><a href="<?= APP_URL ?>/">Accueil</a></li>
            <li class="breadcrumb-item active text-white">Contact</li>
        </ol>    
    </div>
</div>
<!-- Header End -->

<!-- Contact Start -->
<div class="container-fluid contact bg-light py-5">
    <div class="container py-5">
        <div class="mx-auto text-center mb-5" style="max-width: 900px;">
            <h5 class="section-title px-3">Contactez-nous</h5>
            <h1 class="mb-0">Nous sommes là pour vous aider</h1>
            <p class="mb-0 mt-3">Notre équipe est à votre disposition pour répondre à toutes vos questions sur nos voyages entre femmes. N'hésitez pas à nous contacter !</p>
        </div>
        <div class="row g-5 align-items-start">
            <div class="col-lg-4">
                <div class="bg-white rounded p-4 shadow-sm h-100">
                    <div class="text-center mb-4">
                        <i class="fa fa-map-marker-alt fa-3x text-primary mb-3"></i>
                        <h4 class="text-primary mb-3">Notre adresse</h4>
                        <p class="mb-0">3 Rue des Filles du Calvaire<br>75003 Paris, France</p>
                    </div>
                    <div class="text-center mb-4">
                        <i class="fa fa-phone-alt fa-3x text-primary mb-3"></i>
                        <h4 class="text-primary mb-3">Téléphone</h4>
                        <p class="mb-0">+33 07 56 83 59 56</p>
                        <p class="mb-0 small text-muted">De 9h à 18h du lundi au vendredi</p>
                    </div>
                   
                    <div class="text-center">
                        <i class="fa fa-envelope-open fa-3x text-primary mb-3"></i>
                        <h4 class="text-primary mb-3">Email</h4>
                        <p class="mb-0"><a href="mailto:contact@copineenvoyage.com">contact@copineenvoyage.com</a></p>
                    </div>
                </div>
            </div>
            <div class="col-lg-8">
                <div class="bg-white rounded p-4 shadow-sm">
                    <h2 class="mb-3">Envoyez-nous un message</h2>
                    <p class="mb-4">Remplissez le formulaire ci-dessous et notre équipe vous répondra dans les plus brefs délais. Nous sommes là pour vous accompagner dans le choix de votre prochain voyage !</p>
                    <form method="POST" action="<?= APP_URL ?>/contact">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control border-0" id="name" name="name" placeholder="Votre nom" required>
                                    <label for="name">Votre nom *</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="email" class="form-control border-0" id="email" name="email" placeholder="Votre email" required>
                                    <label for="email">Votre email *</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="tel" class="form-control border-0" id="phone" name="phone" placeholder="Votre téléphone">
                                    <label for="phone">Votre téléphone</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <select class="form-select border-0" id="subject" name="subject" required>
                                        <option value="">Sélectionnez un sujet</option>
                                        <option value="info">Demande d'information</option>
                                        <option value="reservation">Réservation</option>
                                        <option value="annulation">Annulation</option>
                                        <option value="autre">Autre</option>
                                    </select>
                                    <label for="subject">Sujet *</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-floating">
                                    <textarea class="form-control border-0" placeholder="Laissez un message ici" id="message" name="message" style="height: 160px" required></textarea>
                                    <label for="message">Votre message *</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="consent" name="consent" required>
                                    <label class="form-check-label" for="consent">
                                        J'accepte que mes données soient utilisées pour me recontacter. *
                                    </label>
                                </div>
                            </div>
                            <div class="col-12">
                                <button class="btn btn-primary w-100 py-3" type="submit">Envoyer le message</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="col-12 mt-5">
                <div class="bg-white rounded p-4 shadow-sm">
                    <h3 class="mb-4 text-center">Où nous trouver</h3>
                    <div class="rounded">
                        <iframe class="rounded w-100" 
                        style="height: 450px;" 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2624.1234567890123!2d2.3612!3d48.8606!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x47e66e1f06e2b70f%3A0x40b82c3688c9460!2s3%20Rue%20des%20Filles%20du%20Calvaire%2C%2075003%20Paris!5e0!3m2!1sfr!2sfr!4v1234567890123!5m2!1sfr!2sfr" 
                        loading="lazy" 
                        referrerpolicy="no-referrer-when-downgrade"
                        allowfullscreen></iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Contact End -->

<!-- Info Boxes Start -->
<div class="container-fluid py-5">
    <div class="container py-5">
        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <div class="bg-white rounded p-4 text-center shadow-sm h-100">
                    <i class="fa fa-clock fa-3x text-primary mb-3"></i>
                    <h4 class="mb-3">Horaires d'ouverture</h4>
                    <p class="mb-2"><strong>Lundi - Vendredi :</strong></p>
                    <p class="mb-2">9h00 - 18h00</p>
                    <p class="mb-0"><strong>Week-end :</strong> Fermé</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="bg-white rounded p-4 text-center shadow-sm h-100">
                    <i class="fa fa-headset fa-3x text-primary mb-3"></i>
                    <h4 class="mb-3">Assistance 24/7</h4>
                    <p class="mb-2">En cas d'urgence pendant votre voyage, notre équipe est disponible 24h/24 et 7j/7 pour vous assister.</p>
                    <p class="mb-0 text-primary"><strong>+33 07 56 83 59 56</strong></p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="bg-white rounded p-4 text-center shadow-sm h-100">
                    <i class="fa fa-comments fa-3x text-primary mb-3"></i>
                    <h4 class="mb-3">Réponse rapide</h4>
                    <p class="mb-2">Nous nous engageons à répondre à toutes vos demandes dans un délai de 24 à 48 heures ouvrées.</p>
                    <p class="mb-0">Notre équipe vous répond avec plaisir !</p>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Info Boxes End -->

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>

