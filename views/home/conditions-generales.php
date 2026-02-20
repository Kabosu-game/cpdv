<?php
$pageTitle = 'Conditions générales - Copines de Voyage';
$pageDescription = 'Consultez les conditions générales de vente de Copines de Voyage. Informations sur les réservations, paiements, annulations et assurances voyage.';
$currentPage = 'conditions';
require_once __DIR__ . '/../layouts/header.php';
?>

<!-- Header Start -->
<div class="container-fluid bg-breadcrumb">
    <div class="container text-center py-5" style="max-width: 900px;">
        <h3 class="text-white display-3 mb-4">Conditions générales</h3>
        <p class="text-white">Les conditions d'utilisation de nos services</p>
        <ol class="breadcrumb justify-content-center mb-0">
            <li class="breadcrumb-item"><a href="<?= APP_URL ?>/">Accueil</a></li>
            <li class="breadcrumb-item active text-white">Conditions générales</li>
        </ol>    
    </div>
</div>
<!-- Header End -->

<!-- Conditions Start -->
<div class="container-fluid py-5">
    <div class="container py-5">
        <div class="row">
            <div class="col-lg-10 mx-auto">
                <div class="bg-white rounded shadow-sm p-5">
                    <div class="mb-4">
                        <h2 class="text-primary mb-3">1. Objet et champ d'application</h2>
                        <p>Les présentes conditions générales de vente (CGV) régissent les relations entre <strong>Copines de Voyage</strong> et toute personne (ci-après "la Cliente") souhaitant effectuer une réservation de voyage via notre site internet.</p>
                        <p>En accédant à notre site et en effectuant une réservation, la Cliente reconnaît avoir pris connaissance des présentes CGV et les accepte sans réserve.</p>
                    </div>

                    <div class="mb-4">
                        <h2 class="text-primary mb-3">2. Services proposés</h2>
                        <p><strong>Copines de Voyage</strong> est une agence de voyage spécialisée dans l'organisation de séjours exclusivement réservés aux femmes. Nous proposons :</p>
                        <ul>
                            <li>Des voyages organisés en groupe de femmes</li>
                            <li>Des destinations variées à travers le monde</li>
                            <li>Des services d'accompagnement et d'organisation</li>
                            <li>Des options personnalisables (vols, assurances, etc.)</li>
                        </ul>
                    </div>

                    <div class="mb-4">
                        <h2 class="text-primary mb-3">3. Réservation et paiement</h2>
                        <h4 class="mb-2">3.1. Processus de réservation</h4>
                        <p>La réservation s'effectue en plusieurs étapes :</p>
                        <ol>
                            <li>Sélection du voyage et de la date de départ</li>
                            <li>Choix des options (vol, assurance)</li>
                            <li>Saisie des informations personnelles</li>
                            <li>Validation et paiement</li>
                        </ol>

                        <h4 class="mb-2 mt-4">3.2. Paiement</h4>
                        <p>Le paiement s'effectue par virement bancaire aux coordonnées suivantes :</p>
                        <div class="bg-light p-3 rounded mb-3">
                            <p class="mb-1"><strong>Bénéficiaire :</strong> Copines de Voyage</p>
                            <p class="mb-1"><strong>IBAN :</strong> FR76 1234 5678 9012 3456 7890 123</p>
                            <p class="mb-0"><strong>BIC :</strong> ABCDFRPP</p>
                        </div>
                        <p>La référence de réservation doit impérativement être mentionnée dans le libellé du virement.</p>
                        <p>La réservation n'est confirmée qu'après réception du paiement intégral.</p>
                    </div>

                    <div class="mb-4">
                        <h2 class="text-primary mb-3">4. Prix</h2>
                        <p>Les prix indiqués sont en euros et comprennent les prestations mentionnées dans la description de chaque voyage. Les prix peuvent varier selon :</p>
                        <ul>
                            <li>La date de départ choisie</li>
                            <li>Les options sélectionnées (vol, assurance)</li>
                            <li>Les fluctuations du marché</li>
                        </ul>
                        <p>Les prix sont garantis à la date de réservation et peuvent être modifiés sans préavis pour les réservations futures.</p>
                    </div>

                    <div class="mb-4">
                        <h2 class="text-primary mb-3">5. Assurance</h2>
                        <p>Une assurance voyage optionnelle est proposée au prix de 100,00 €. Cette assurance couvre :</p>
                        <ul>
                            <li>L'annulation et l'interruption de séjour</li>
                            <li>Les frais médicaux à l'étranger</li>
                            <li>Le rapatriement</li>
                            <li>La responsabilité civile</li>
                        </ul>
                        <p>Les conditions détaillées de l'assurance sont disponibles sur demande.</p>
                    </div>

                    <div class="mb-4">
                        <h2 class="text-primary mb-3">6. Annulation et modification</h2>
                        <h4 class="mb-2">6.1. Annulation par la Cliente</h4>
                        <p>En cas d'annulation par la Cliente, les conditions suivantes s'appliquent :</p>
                        <ul>
                            <li><strong>Plus de 60 jours avant le départ :</strong> Retenue de 30% du montant total</li>
                            <li><strong>Entre 30 et 60 jours avant le départ :</strong> Retenue de 50% du montant total</li>
                            <li><strong>Moins de 30 jours avant le départ :</strong> Aucun remboursement</li>
                        </ul>
                        <p>L'assurance annulation permet d'être remboursée intégralement en cas d'annulation pour motif valable.</p>

                        <h4 class="mb-2 mt-4">6.2. Modification par la Cliente</h4>
                        <p>Toute modification de réservation est soumise à disponibilité et peut entraîner des frais supplémentaires.</p>

                        <h4 class="mb-2 mt-4">6.3. Annulation par Copines de Voyage</h4>
                        <p>En cas d'annulation de notre part, le remboursement intégral sera effectué dans un délai de 14 jours.</p>
                    </div>

                    <div class="mb-4">
                        <h2 class="text-primary mb-3">7. Responsabilité</h2>
                        <p><strong>Copines de Voyage</strong> agit en qualité d'organisateur de voyages. Notre responsabilité est limitée aux prestations que nous organisons directement.</p>
                        <p>Nous ne saurions être tenus responsables :</p>
                        <ul>
                            <li>Des retards ou annulations des transporteurs</li>
                            <li>Des événements indépendants de notre volonté (catastrophes naturelles, grèves, etc.)</li>
                            <li>Des dommages causés par la Cliente ou des tiers</li>
                            <li>De la perte ou du vol d'objets personnels</li>
                        </ul>
                    </div>

                    <div class="mb-4">
                        <h2 class="text-primary mb-3">8. Protection des données personnelles</h2>
                        <p>Conformément à la réglementation en vigueur (RGPD), les données personnelles collectées sont utilisées uniquement pour :</p>
                        <ul>
                            <li>Le traitement de votre réservation</li>
                            <li>La gestion de votre compte</li>
                            <li>L'envoi d'informations relatives à votre voyage</li>
                        </ul>
                        <p>Vous disposez d'un droit d'accès, de rectification et de suppression de vos données personnelles. Pour exercer ce droit, contactez-nous à <a href="mailto:contact@copineenvoyage.com">contact@copineenvoyage.com</a>, via <a href="<?= APP_URL ?>/contact">notre formulaire de contact</a> ou par téléphone au <strong>+33 07 56 83 59 56</strong>.</p>
                    </div>

                    <div class="mb-4">
                        <h2 class="text-primary mb-3">9. Litiges</h2>
                        <p>En cas de litige, les parties s'engagent à rechercher une solution amiable. À défaut, le litige sera soumis aux tribunaux compétents de Paris.</p>
                    </div>

                    <div class="mb-4">
                        <h2 class="text-primary mb-3">10. Acceptation</h2>
                        <p>L'acceptation des présentes conditions générales se matérialise par la validation de votre réservation et le paiement de celle-ci.</p>
                        <p class="text-muted small mt-4">Dernière mise à jour : <?= date('d/m/Y') ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Conditions End -->

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>

