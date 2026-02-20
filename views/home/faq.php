<?php
$pageTitle = 'FAQ - Questions fréquentes - Copines de Voyage';
$pageDescription = 'Trouvez les réponses à vos questions sur les voyages entre femmes, les réservations, les paiements, les assurances et bien plus encore.';
$currentPage = 'faq';
require_once __DIR__ . '/../layouts/header.php';
?>

<!-- Header Start -->
<div class="container-fluid bg-breadcrumb">
    <div class="container text-center py-5" style="max-width: 900px;">
        <h3 class="text-white display-3 mb-4">FAQ</h3>
        <p class="text-white">Questions fréquemment posées</p>
        <ol class="breadcrumb justify-content-center mb-0">
            <li class="breadcrumb-item"><a href="<?= APP_URL ?>/">Accueil</a></li>
            <li class="breadcrumb-item active text-white">FAQ</li>
        </ol>    
    </div>
</div>
<!-- Header End -->

<!-- FAQ Start -->
<div class="container-fluid py-5">
    <div class="container py-5">
        <div class="row">
            <div class="col-lg-10 mx-auto">
                <div class="text-center mb-5">
                    <h2 class="text-primary mb-3">Questions fréquemment posées</h2>
                    <p class="lead">Trouvez rapidement les réponses à vos questions</p>
                </div>

                <div class="accordion" id="faqAccordion">
                    <!-- Section Réservations -->
                    <div class="mb-4">
                        <h3 class="text-primary mb-3"><i class="fa fa-calendar-check me-2"></i>Réservations</h3>
                        
                        <div class="accordion-item mb-3">
                            <h2 class="accordion-header" id="faq1">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapse1">
                                    Comment réserver un voyage ?
                                </button>
                            </h2>
                            <div id="collapse1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    <p>Pour réserver un voyage, suivez ces étapes simples :</p>
                                    <ol>
                                        <li>Créez un compte ou connectez-vous à votre espace</li>
                                        <li>Parcourez nos destinations et sélectionnez le voyage de votre choix</li>
                                        <li>Choisissez votre date de départ</li>
                                        <li>Ajoutez les options souhaitées (vol, assurance)</li>
                                        <li>Remplissez vos informations personnelles</li>
                                        <li>Effectuez le paiement par virement bancaire</li>
                                    </ol>
                                    <p>Une fois le paiement reçu, vous recevrez une confirmation de réservation par email.</p>
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item mb-3">
                            <h2 class="accordion-header" id="faq2">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse2">
                                    Puis-je réserver pour plusieurs personnes ?
                                </button>
                            </h2>
                            <div id="collapse2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    <p>Oui, vous pouvez réserver pour plusieurs personnes. Chaque voyageuse doit avoir son propre compte et effectuer sa propre réservation. Cela nous permet de mieux gérer les informations de chaque participante et d'assurer une meilleure organisation du voyage.</p>
                                    <p>Si vous voyagez en groupe, vous pouvez mentionner le nom de votre groupe lors de la réservation pour que nous puissions vous placer ensemble dans la mesure du possible.</p>
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item mb-3">
                            <h2 class="accordion-header" id="faq3">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse3">
                                    Combien de temps à l'avance dois-je réserver ?
                                </button>
                            </h2>
                            <div id="collapse3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    <p>Nous recommandons de réserver au moins 2 à 3 mois à l'avance pour garantir votre place et bénéficier des meilleurs tarifs. Cependant, certaines destinations peuvent être réservées jusqu'à 1 mois avant le départ selon les disponibilités.</p>
                                    <p>Pour les départs garantis, vous pouvez réserver jusqu'à quelques semaines avant le départ en fonction des places restantes.</p>
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item mb-3">
                            <h2 class="accordion-header" id="faq4">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse4">
                                    Comment puis-je modifier ma réservation ?
                                </button>
                            </h2>
                            <div id="collapse4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    <p>Pour modifier votre réservation, contactez-nous par téléphone au <strong>+33 07 56 83 59 56</strong> ou via <a href="<?= APP_URL ?>/contact">notre formulaire de contact</a>.</p>
                                    <p>Les modifications sont soumises à disponibilité et peuvent entraîner des frais supplémentaires selon la nature de la modification et le délai avant le départ.</p>
                                    <p>Les modifications de date de départ sont possibles jusqu'à 30 jours avant le départ initial, sous réserve de disponibilité.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Section Paiement -->
                    <div class="mb-4">
                        <h3 class="text-primary mb-3"><i class="fa fa-credit-card me-2"></i>Paiement</h3>
                        
                        <div class="accordion-item mb-3">
                            <h2 class="accordion-header" id="faq5">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse5">
                                    Quels sont les modes de paiement acceptés ?
                                </button>
                            </h2>
                            <div id="collapse5" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    <p>Le paiement s'effectue uniquement par <strong>virement bancaire</strong>. Les coordonnées bancaires vous seront communiquées lors de la finalisation de votre réservation.</p>
                                    <p>N'oubliez pas d'indiquer la référence de réservation dans le libellé du virement pour que nous puissions identifier votre paiement rapidement.</p>
                                    <p>La réservation n'est confirmée qu'après réception du paiement intégral.</p>
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item mb-3">
                            <h2 class="accordion-header" id="faq6">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse6">
                                    Quand dois-je payer ?
                                </button>
                            </h2>
                            <div id="collapse6" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    <p>Le paiement doit être effectué dans les <strong>7 jours suivant la réservation</strong> pour confirmer votre place.</p>
                                    <p>Pour les réservations effectuées moins de 30 jours avant le départ, le paiement doit être effectué immédiatement.</p>
                                    <p>En cas de non-paiement dans les délais, la réservation sera automatiquement annulée.</p>
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item mb-3">
                            <h2 class="accordion-header" id="faq7">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse7">
                                    Puis-je payer en plusieurs fois ?
                                </button>
                            </h2>
                            <div id="collapse7" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    <p>Pour l'instant, nous n'acceptons pas le paiement en plusieurs fois. Le paiement doit être effectué en une seule fois par virement bancaire.</p>
                                    <p>Si vous avez des difficultés de paiement, n'hésitez pas à nous contacter pour discuter d'une solution adaptée à votre situation.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Section Assurance -->
                    <div class="mb-4">
                        <h3 class="text-primary mb-3"><i class="fa fa-shield-alt me-2"></i>Assurance</h3>
                        
                        <div class="accordion-item mb-3">
                            <h2 class="accordion-header" id="faq8">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse8">
                                    L'assurance est-elle obligatoire ?
                                </button>
                            </h2>
                            <div id="collapse8" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    <p>Non, l'assurance voyage n'est pas obligatoire mais <strong>fortement recommandée</strong>. Elle vous protège en cas d'annulation, d'interruption de séjour, de frais médicaux à l'étranger, de rapatriement ou de responsabilité civile.</p>
                                    <p>L'assurance est proposée au prix de <strong>100,00 €</strong> et peut être ajoutée lors de votre réservation.</p>
                                    <p>Nous vous recommandons vivement de souscrire une assurance pour voyager l'esprit tranquille.</p>
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item mb-3">
                            <h2 class="accordion-header" id="faq9">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse9">
                                    Que couvre l'assurance proposée ?
                                </button>
                            </h2>
                            <div id="collapse9" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    <p>L'assurance Mutuaide Assistance couvre :</p>
                                    <ul>
                                        <li><strong>Annulation et interruption de séjour :</strong> Remboursement en cas d'annulation pour motif valable (maladie, décès, etc.)</li>
                                        <li><strong>Frais médicaux à l'étranger :</strong> Prise en charge des soins médicaux pendant le voyage</li>
                                        <li><strong>Rapatriement :</strong> Organisation et prise en charge du rapatriement en cas de nécessité</li>
                                        <li><strong>Responsabilité civile :</strong> Protection en cas de dommages causés à des tiers</li>
                                        <li><strong>Bagages :</strong> Indemnisation en cas de perte ou de vol de bagages</li>
                                    </ul>
                                    <p>Les conditions détaillées vous seront communiquées lors de la souscription.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Section Voyages -->
                    <div class="mb-4">
                        <h3 class="text-primary mb-3"><i class="fa fa-map-marked-alt me-2"></i>Voyages</h3>
                        
                        <div class="accordion-item mb-3">
                            <h2 class="accordion-header" id="faq10">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse10">
                                    Les voyages sont-ils vraiment réservés aux femmes ?
                                </button>
                            </h2>
                            <div id="collapse10" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    <p>Oui, absolument ! <strong>Copines de Voyage</strong> est une agence spécialisée dans les voyages exclusivement réservés aux femmes. Tous nos voyages sont organisés pour des groupes de femmes uniquement.</p>
                                    <p>Cette approche permet de créer une atmosphère de confiance, de sororité et de partage unique, où chaque voyageuse peut se sentir libre et épanouie.</p>
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item mb-3">
                            <h2 class="accordion-header" id="faq11">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse11">
                                    Combien de personnes composent un groupe ?
                                </button>
                            </h2>
                            <div id="collapse11" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    <p>La taille des groupes varie selon les voyages, généralement entre <strong>6 et 12 voyageuses</strong>. Cette taille optimale permet de créer une ambiance conviviale tout en bénéficiant d'une organisation efficace.</p>
                                    <p>Certains voyages peuvent accueillir jusqu'à 15 voyageuses selon la destination et le type de voyage.</p>
                                    <p>Le nombre minimum de voyageuses pour garantir un départ est généralement de 3 à 4 personnes selon les destinations.</p>
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item mb-3">
                            <h2 class="accordion-header" id="faq12">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse12">
                                    Le vol est-il inclus dans le prix ?
                                </button>
                            </h2>
                            <div id="collapse12" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    <p>Cela dépend du voyage. Certains voyages incluent le vol dans le prix, d'autres non. Cette information est clairement indiquée dans la description de chaque voyage.</p>
                                    <p>Si le vol n'est pas inclus, vous pouvez :</p>
                                    <ul>
                                        <li>Réserver votre vol vous-même</li>
                                        <li>Choisir parmi les vols proposés lors de la réservation (avec tarifs du marché)</li>
                                    </ul>
                                    <p>Les prix des vols varient selon la date de départ, l'aéroport de départ et la compagnie aérienne.</p>
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item mb-3">
                            <h2 class="accordion-header" id="faq13">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse13">
                                    Qu'est-ce qu'un "départ garanti" ?
                                </button>
                            </h2>
                            <div id="collapse13" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    <p>Un <strong>départ garanti</strong> signifie que le voyage aura lieu même si le nombre minimum de voyageuses n'est pas atteint. Vous pouvez réserver en toute sérénité, le départ est assuré !</p>
                                    <p>Cette garantie est indiquée clairement sur les dates de départ concernées. C'est l'assurance de partir à la date prévue, peu importe le nombre de réservations.</p>
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item mb-3">
                            <h2 class="accordion-header" id="faq14">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse14">
                                    Y a-t-il un guide accompagnateur ?
                                </button>
                            </h2>
                            <div id="collapse14" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    <p>Oui, tous nos voyages sont accompagnés par un <strong>guide-accompagnateur expérimenté</strong> qui connaît parfaitement la destination. Le guide s'occupe de l'organisation, des transferts, des visites et est disponible pour répondre à toutes vos questions.</p>
                                    <p>Notre guide est également là pour créer une ambiance conviviale et faciliter les échanges entre les voyageuses.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Section Annulation -->
                    <div class="mb-4">
                        <h3 class="text-primary mb-3"><i class="fa fa-times-circle me-2"></i>Annulation</h3>
                        
                        <div class="accordion-item mb-3">
                            <h2 class="accordion-header" id="faq15">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse15">
                                    Puis-je annuler ma réservation ?
                                </button>
                            </h2>
                            <div id="collapse15" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    <p>Oui, vous pouvez annuler votre réservation, mais des frais d'annulation s'appliquent selon le délai :</p>
                                    <ul>
                                        <li><strong>Plus de 60 jours avant le départ :</strong> Retenue de 30% du montant total</li>
                                        <li><strong>Entre 30 et 60 jours avant le départ :</strong> Retenue de 50% du montant total</li>
                                        <li><strong>Moins de 30 jours avant le départ :</strong> Aucun remboursement</li>
                                    </ul>
                                    <p>L'assurance annulation permet d'être remboursée intégralement en cas d'annulation pour motif valable (maladie, décès d'un proche, etc.).</p>
                                    <p>Pour annuler, contactez-nous par email ou téléphone.</p>
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item mb-3">
                            <h2 class="accordion-header" id="faq16">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse16">
                                    Que se passe-t-il si Copines de Voyage annule le voyage ?
                                </button>
                            </h2>
                            <div id="collapse16" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    <p>En cas d'annulation de notre part (force majeure, nombre insuffisant de participants pour un départ non garanti, etc.), vous serez <strong>intégralement remboursée</strong> dans un délai de 14 jours.</p>
                                    <p>Nous vous proposerons également, si possible, une alternative de voyage à une date similaire.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Section Autres questions -->
                    <div class="mb-4">
                        <h3 class="text-primary mb-3"><i class="fa fa-question-circle me-2"></i>Autres questions</h3>
                        
                        <div class="accordion-item mb-3">
                            <h2 class="accordion-header" id="faq17">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse17">
                                    Comment puis-je contacter Copines de Voyage ?
                                </button>
                            </h2>
                            <div id="collapse17" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    <p>Vous pouvez nous contacter :</p>
                                    <ul>
                                        <li><strong>Par email :</strong> <a href="mailto:contact@copineenvoyage.com">contact@copineenvoyage.com</a></li>
                                        <li><strong>Par téléphone :</strong> +33 07 56 83 59 56 (de 9h à 18h, du lundi au vendredi)</li>
                                        <li><strong>Par le formulaire de contact :</strong> <a href="<?= APP_URL ?>/contact">sur notre page contact</a></li>
                                        <li><strong>Par courrier :</strong> 3 Rue des Filles du Calvaire, 75003 Paris, France</li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item mb-3">
                            <h2 class="accordion-header" id="faq18">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse18">
                                    Puis-je voyager seule ?
                                </button>
                            </h2>
                            <div id="collapse18" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    <p>Absolument ! Beaucoup de nos voyageuses partent seules et rencontrent d'autres femmes partageant les mêmes passions. Nos voyages sont conçus pour créer une ambiance conviviale où il est facile de faire connaissance.</p>
                                    <p>Vous pouvez également utiliser notre fonctionnalité de <strong>discussions</strong> pour échanger avec les autres voyageuses avant le départ et créer des liens.</p>
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item mb-3">
                            <h2 class="accordion-header" id="faq19">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse19">
                                    Y a-t-il une limite d'âge ?
                                </button>
                            </h2>
                            <div id="collapse19" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    <p>Non, il n'y a pas de limite d'âge ! Nos voyages sont ouverts à toutes les femmes, quel que soit leur âge. Nous accueillons des voyageuses de tous horizons, ce qui enrichit l'expérience de voyage pour toutes.</p>
                                    <p>Certains voyages peuvent avoir des recommandations d'âge en fonction de l'intensité des activités (randonnées, activités sportives, etc.), mais cela est clairement indiqué dans la description du voyage.</p>
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item mb-3">
                            <h2 class="accordion-header" id="faq20">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse20">
                                    Comment fonctionnent les discussions entre voyageuses ?
                                </button>
                            </h2>
                            <div id="collapse20" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    <p>Les discussions permettent aux voyageuses réservant le même voyage et la même date de départ d'échanger avant le départ. C'est un espace convivial pour :</p>
                                    <ul>
                                        <li>Faire connaissance avec les autres participantes</li>
                                        <li>Poser des questions sur le voyage</li>
                                        <li>Partager des conseils et des astuces</li>
                                        <li>Organiser des activités communes</li>
                                        <li>Créer des liens avant le départ</li>
                                    </ul>
                                    <p>Les discussions sont accessibles depuis votre espace personnel une fois votre réservation confirmée.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section Contact -->
                <div class="bg-light rounded p-5 mt-5 text-center">
                    <h3 class="text-primary mb-3">Vous ne trouvez pas la réponse à votre question ?</h3>
                    <p class="mb-4">Notre équipe est à votre disposition pour répondre à toutes vos questions.</p>
                    <a href="<?= APP_URL ?>/contact" class="btn btn-primary rounded-pill px-5 py-3">
                        <i class="fa fa-envelope me-2"></i>Nous contacter
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- FAQ End -->

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>

