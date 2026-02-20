<?php
$pageTitle = 'Politique de confidentialité - Copines de Voyage';
$pageDescription = 'Consultez la politique de confidentialité de Copines de Voyage. Informations sur la collecte, l\'utilisation et la protection de vos données personnelles.';
$currentPage = 'politique-confidentialite';
require_once __DIR__ . '/../layouts/header.php';
?>

<!-- Header Start -->
<div class="container-fluid bg-breadcrumb">
    <div class="container text-center py-5" style="max-width: 900px;">
        <h3 class="text-white display-3 mb-4">Politique de confidentialité</h3>
        <ol class="breadcrumb justify-content-center mb-0">
            <li class="breadcrumb-item"><a href="<?= APP_URL ?>/">Accueil</a></li>
            <li class="breadcrumb-item active text-white">Politique de confidentialité</li>
        </ol>    
    </div>
</div>
<!-- Header End -->

<!-- Politique de confidentialité Start -->
<div class="container-fluid py-5">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="bg-white rounded shadow-sm p-5">
                    <div class="mb-4">
                        <p class="text-muted mb-4"><strong>Dernière mise à jour :</strong> <?= date('d/m/Y') ?></p>
                        
                        <p>La présente politique de confidentialité décrit la manière dont <strong>Copines de Voyage</strong> collecte, utilise et protège vos données personnelles lorsque vous utilisez notre site internet et nos services.</p>
                        
                        <p>En utilisant notre site, vous acceptez les pratiques décrites dans cette politique de confidentialité.</p>
                    </div>

                    <div class="mb-4">
                        <h4 class="mb-3">1. Responsable du traitement</h4>
                        <p>Le responsable du traitement de vos données personnelles est :</p>
                        <ul>
                            <li><strong>Copines de Voyage</strong></li>
                            <li>3 Rue des Filles du Calvaire, 75003 Paris, France</li>
                            <li>Téléphone : (+33) 07 56 83 59 56</li>
                        </ul>
                    </div>

                    <div class="mb-4">
                        <h4 class="mb-3">2. Données collectées</h4>
                        <p>Nous collectons les données personnelles suivantes :</p>
                        
                        <h5 class="mt-3 mb-2">2.1. Données d'identification</h5>
                        <ul>
                            <li>Nom et prénom</li>
                            <li>Adresse email</li>
                            <li>Numéro de téléphone</li>
                            <li>Date de naissance</li>
                            <li>Ville et pays de résidence</li>
                        </ul>
                        
                        <h5 class="mt-3 mb-2">2.2. Données de navigation</h5>
                        <ul>
                            <li>Adresse IP</li>
                            <li>Type de navigateur</li>
                            <li>Pages visitées</li>
                            <li>Date et heure de connexion</li>
                            <li>Cookies et technologies similaires</li>
                        </ul>
                        
                        <h5 class="mt-3 mb-2">2.3. Données de réservation</h5>
                        <ul>
                            <li>Informations sur vos réservations de voyage</li>
                            <li>Préférences de voyage</li>
                            <li>Historique des transactions</li>
                        </ul>
                    </div>

                    <div class="mb-4">
                        <h4 class="mb-3">3. Finalités du traitement</h4>
                        <p>Vos données personnelles sont utilisées pour :</p>
                        <ul>
                            <li>Gérer votre compte utilisateur</li>
                            <li>Traiter vos réservations de voyage</li>
                            <li>Vous envoyer des confirmations et informations relatives à vos réservations</li>
                            <li>Améliorer nos services et votre expérience utilisateur</li>
                            <li>Vous contacter concernant nos offres et promotions (avec votre consentement)</li>
                            <li>Respecter nos obligations légales et réglementaires</li>
                            <li>Assurer la sécurité de notre site et prévenir la fraude</li>
                        </ul>
                    </div>

                    <div class="mb-4">
                        <h4 class="mb-3">4. Base légale du traitement</h4>
                        <p>Le traitement de vos données personnelles est fondé sur :</p>
                        <ul>
                            <li><strong>L'exécution d'un contrat :</strong> pour la gestion de vos réservations</li>
                            <li><strong>Votre consentement :</strong> pour l'envoi de communications marketing</li>
                            <li><strong>L'intérêt légitime :</strong> pour l'amélioration de nos services et la sécurité</li>
                            <li><strong>Les obligations légales :</strong> pour la conservation de certaines données</li>
                        </ul>
                    </div>

                    <div class="mb-4">
                        <h4 class="mb-3">5. Conservation des données</h4>
                        <p>Nous conservons vos données personnelles :</p>
                        <ul>
                            <li><strong>Données de compte :</strong> pendant la durée de votre compte, puis 3 ans après sa fermeture</li>
                            <li><strong>Données de réservation :</strong> 10 ans conformément aux obligations comptables</li>
                            <li><strong>Données de navigation :</strong> 13 mois maximum</li>
                            <li><strong>Données marketing :</strong> jusqu'à votre désinscription ou 3 ans après le dernier contact</li>
                        </ul>
                    </div>

                    <div class="mb-4">
                        <h4 class="mb-3">6. Partage des données</h4>
                        <p>Vos données peuvent être partagées avec :</p>
                        <ul>
                            <li><strong>Prestataires de services :</strong> hébergement, paiement, envoi d'emails</li>
                            <li><strong>Partenaires de voyage :</strong> pour l'organisation de vos séjours</li>
                            <li><strong>Autorités compétentes :</strong> en cas d'obligation légale</li>
                        </ul>
                        <p class="mt-3">Nous ne vendons jamais vos données personnelles à des tiers.</p>
                    </div>

                    <div class="mb-4">
                        <h4 class="mb-3">7. Vos droits</h4>
                        <p>Conformément au RGPD, vous disposez des droits suivants :</p>
                        <ul>
                            <li><strong>Droit d'accès :</strong> obtenir une copie de vos données personnelles</li>
                            <li><strong>Droit de rectification :</strong> corriger vos données inexactes</li>
                            <li><strong>Droit à l'effacement :</strong> supprimer vos données dans certains cas</li>
                            <li><strong>Droit à la limitation :</strong> limiter le traitement de vos données</li>
                            <li><strong>Droit à la portabilité :</strong> récupérer vos données dans un format structuré</li>
                            <li><strong>Droit d'opposition :</strong> vous opposer au traitement de vos données</li>
                            <li><strong>Droit de retrait du consentement :</strong> retirer votre consentement à tout moment</li>
                        </ul>
                        <p class="mt-3">Pour exercer ces droits, contactez-nous à l'adresse indiquée ci-dessus ou via notre <a href="<?= APP_URL ?>/contact">formulaire de contact</a>.</p>
                    </div>

                    <div class="mb-4">
                        <h4 class="mb-3">8. Cookies</h4>
                        <p>Notre site utilise des cookies pour :</p>
                        <ul>
                            <li>Assurer le bon fonctionnement du site</li>
                            <li>Mémoriser vos préférences</li>
                            <li>Analyser l'utilisation du site</li>
                            <li>Personnaliser votre expérience</li>
                        </ul>
                        <p class="mt-3">Vous pouvez gérer vos préférences de cookies dans les paramètres de votre navigateur.</p>
                    </div>

                    <div class="mb-4">
                        <h4 class="mb-3">9. Sécurité des données</h4>
                        <p>Nous mettons en œuvre des mesures techniques et organisationnelles appropriées pour protéger vos données personnelles contre :</p>
                        <ul>
                            <li>L'accès non autorisé</li>
                            <li>La perte ou la destruction accidentelle</li>
                            <li>L'utilisation frauduleuse</li>
                        </ul>
                        <p class="mt-3">Cependant, aucune méthode de transmission sur Internet n'est totalement sécurisée.</p>
                    </div>

                    <div class="mb-4">
                        <h4 class="mb-3">10. Transferts internationaux</h4>
                        <p>Vos données peuvent être transférées et stockées dans des pays situés en dehors de l'Union Européenne. Dans ce cas, nous nous assurons que des garanties appropriées sont en place pour protéger vos données.</p>
                    </div>

                    <div class="mb-4">
                        <h4 class="mb-3">11. Modifications de la politique</h4>
                        <p>Nous nous réservons le droit de modifier cette politique de confidentialité à tout moment. Les modifications seront publiées sur cette page avec une mise à jour de la date de dernière modification.</p>
                    </div>

                    <div class="mb-4">
                        <h4 class="mb-3">12. Réclamation</h4>
                        <p>Si vous estimez que vos droits ne sont pas respectés, vous pouvez introduire une réclamation auprès de la Commission Nationale de l'Informatique et des Libertés (CNIL) :</p>
                        <ul>
                            <li><strong>CNIL</strong></li>
                            <li>3 Place de Fontenoy - TSA 80715</li>
                            <li>75334 Paris Cedex 07</li>
                            <li>Site web : <a href="https://www.cnil.fr" target="_blank">www.cnil.fr</a></li>
                        </ul>
                    </div>

                    <div class="mb-4">
                        <h4 class="mb-3">13. Contact</h4>
                        <p>Pour toute question concernant cette politique de confidentialité ou vos données personnelles, vous pouvez nous contacter :</p>
                        <ul>
                            <li>Par email : <a href="mailto:contact@copineenvoyage.com">contact@copineenvoyage.com</a> ou via notre <a href="<?= APP_URL ?>/contact">formulaire de contact</a></li>
                            <li>Par téléphone : (+33) 07 56 83 59 56</li>
                            <li>Par courrier : 3 Rue des Filles du Calvaire, 75003 Paris, France</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Politique de confidentialité End -->

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>

