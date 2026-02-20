<?php
$pageTitle = 'Conditions du Parrainage';
$pageDescription = 'Conditions générales du programme de parrainage Copines de Voyage';
$currentPage = 'conditions-parrainage';
require_once __DIR__ . '/../layouts/header.php';
?>

<!-- Header Start -->
<div class="container-fluid bg-breadcrumb">
    <div class="container text-center py-5" style="max-width: 900px;">
        <h3 class="text-white display-3 mb-4">Conditions du Parrainage</h3>
    </div>
</div>
<!-- Header End -->

<!-- Conditions Start -->
<div class="container-fluid py-5">
    <div class="container py-5">
        <div class="row">
            <div class="col-lg-10 mx-auto">
                <div class="bg-white rounded shadow-sm p-5">
                    <div class="alert alert-success mb-4">
                        <h4 class="alert-heading"><i class="fa fa-gift me-2"></i>Grâce au parrainage, vous allez pouvoir gagner 75 € par filleule qui réserve son 1er voyage.</h4>
                        <p class="mb-0">Le parrainage permet à la marraine de bénéficier de remise d'une valeur de <strong>75 €</strong> et de <strong>35 €</strong> pour ses filleules sous réserve du respect des conditions suivantes :</p>
                    </div>
                    
                    <div class="alert alert-warning mb-4">
                        <h5 class="alert-heading"><i class="fa fa-exclamation-triangle me-2"></i>ATTENTION :</h5>
                        <ul class="mb-0">
                            <li>Les remises parrainage sont valables <strong>6 mois</strong> sur le site.</li>
                            <li>Les remises parrainage sont cumulables entre elles dans la limite de <strong>150 € par réservation</strong>.</li>
                        </ul>
                    </div>

                    <div class="mb-4">
                        <h5 class="text-primary mb-3">Les règles d'attribution de la remise parrainage</h5>
                        <p class="mb-3">Les 3 règles simples à respecter pour recevoir une remise parrainage Copines de Voyage sont les suivantes :</p>
                        <ol>
                            <li class="mb-2">La filleule doit s'inscrire sur le site de <strong>www.copinesdevoyage.com</strong> grâce au lien partagé par la marraine.</li>
                            <li class="mb-2">La filleule doit faire une <strong>première réservation</strong> sur le site.</li>
                            <li class="mb-2">La remise est attribuée à la marraine uniquement pour la <strong>1ère réservation de voyage</strong> de sa filleule.</li>
                        </ol>
                    </div>

                    <div class="mb-4">
                        <h5 class="text-primary mb-3">Vous avez une remise parrainage ?</h5>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="border rounded p-3 h-100 bg-light">
                                    <h6 class="text-primary mb-3"><i class="fa fa-user-friends me-2"></i>Marraine :</h6>
                                    <p class="mb-0">La remise parrainage est créditée automatiquement sur le compte membre de la marraine, après la réservation de la première commande de la filleule et une fois le séjour confirmé, sous réserve de non-annulation de la commande de cette dernière.</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="border rounded p-3 h-100 bg-light">
                                    <h6 class="text-primary mb-3"><i class="fa fa-user me-2"></i>Filleule :</h6>
                                    <p class="mb-0">La remise de la filleule est créditée automatiquement sur le compte de la filleule lors de son inscription comme membre sur Copines de Voyage.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <h5 class="text-primary mb-3">Comment partager votre lien de parrainage ?</h5>
                        <p>Vous connaissez des amies qui pourraient aimer Copines de Voyage ?</p>
                        <p>Renseignez l'email des copines que vous souhaitez parrainer ou partagez leur le lien via facebook ou sms.</p>
                        <p class="text-muted mt-3"><strong>Important :</strong> Le lien de parrainage doit être utilisé par la personne que vous parrainez lors de son inscription. Si elle s'inscrit sans utiliser votre lien, elle ne sera pas considérée comme votre filleule.</p>
                    </div>

                    <div class="mb-4">
                        <h5 class="text-primary mb-3">Utilisation des remises</h5>
                        <ul>
                            <li>Les remises sont applicables sur tous les voyages proposés par Copines de Voyage.</li>
                            <li>Les remises parrainage sont cumulables entre elles dans la limite de 150 € par réservation.</li>
                            <li>Les remises ne peuvent pas être converties en espèces.</li>
                            <li>Les remises sont valables pendant 6 mois à compter de leur attribution.</li>
                        </ul>
                    </div>

                    <div class="mb-4">
                        <h5 class="text-primary mb-3">Limitations et restrictions</h5>
                        <ul>
                            <li>Chaque utilisateur peut parrainer un nombre illimité d'amies.</li>
                            <li>Chaque filleule ne peut bénéficier que d'une seule remise de bienvenue.</li>
                            <li>Le programme de parrainage ne peut pas être utilisé de manière frauduleuse ou abusive.</li>
                            <li>Copines de Voyage se réserve le droit de suspendre ou d'annuler toute remise en cas de fraude ou d'abus.</li>
                        </ul>
                    </div>

                    <div class="mb-4">
                        <h5 class="text-primary mb-3">Modification et résiliation</h5>
                        <p>Copines de Voyage se réserve le droit de modifier, suspendre ou résilier le programme de parrainage à tout moment, avec ou sans préavis. Les modifications seront communiquées aux utilisateurs concernés.</p>
                    </div>

                    <div class="mb-4">
                        <h5 class="text-primary mb-3">Contact</h5>
                        <p>Pour toute question concernant le programme de parrainage, vous pouvez nous contacter à :</p>
                        <p>
                            <strong>Email :</strong> <a href="mailto:contact@copineenvoyage.com">contact@copineenvoyage.com</a><br>
                            <strong>Ou via notre</strong> <a href="<?= APP_URL ?>/contact">formulaire de contact</a>
                        </p>
                    </div>

                    <div class="alert alert-info mt-4">
                        <i class="fa fa-info-circle me-2"></i>
                        <strong>Note :</strong> Ces conditions peuvent être modifiées à tout moment. Nous vous recommandons de consulter régulièrement cette page pour prendre connaissance des éventuelles mises à jour.
                    </div>

                    <div class="text-center mt-5">
                        <a href="<?= APP_URL ?>/inviter-mes-amies" class="btn btn-primary rounded-pill px-5">
                            <i class="fa fa-user-plus me-2"></i>Inviter mes amies
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Conditions End -->

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>

