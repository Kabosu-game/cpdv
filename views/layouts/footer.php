<?php
// S'assurer que APP_URL est défini
if (!defined('APP_URL')) {
    require_once __DIR__ . '/../../config/database.php';
}

// Récupérer les settings dynamiques
$contact_phone = '';
$contact_address = '';
$contact_email = 'contact@copineenvoyage.com';
$whatsapp_number = '';

try {
    require_once __DIR__ . '/../../app/Models/Setting.php';
    $setting = new Setting();
    $contact_phone = $setting->get('contact_phone', '(+33) 07 56 83 59 56');
    $contact_address = $setting->get('contact_address', '');
    $contact_email = $setting->get('contact_email', 'contact@copineenvoyage.com');
    $whatsapp_number = $setting->get('whatsapp_number', '33780938395');
} catch (Exception $e) {
    // En cas d'erreur, utiliser les valeurs par défaut
    $contact_phone = '(+33) 07 56 83 59 56';
    $whatsapp_number = '33780938395';
}
?>
    <!-- Footer Start -->
    <div class="container-fluid footer py-5">
        <div class="container py-5">
            <div class="row g-5">
                <div class="col-md-6 col-lg-6 col-xl-3">
                    <div class="footer-item d-flex flex-column">
                        <h4 class="mb-4 text-white">Contact</h4>
                        <?php if (!empty($contact_phone)): ?>
                            <a href="tel:<?php echo str_replace([' ', '(', ')', '-'], '', $contact_phone); ?>"><i class="fas fa-phone me-2"></i> <?= htmlspecialchars($contact_phone) ?></a>
                        <?php endif; ?>
                        <a href=""><i class="fas fa-clock me-2"></i> De 9h à 18h du lundi au vendredi</a>
                        <a href="mailto:<?= htmlspecialchars($contact_email) ?>" class="mb-3"><i class="fas fa-envelope me-2"></i> <?= htmlspecialchars($contact_email) ?></a>
                        <a href="<?= APP_URL ?>/contact" class="mb-3"><i class="fas fa-paper-plane me-2"></i> Formulaire de contact</a>
                        <?php if (!empty($contact_address)): ?>
                            <a href=""><i class="fas fa-map-marker-alt me-2"></i> <?= htmlspecialchars($contact_address) ?></a>
                        <?php endif; ?>
                        <div class="d-flex align-items-center">
                            <i class="fas fa-share fa-2x text-white me-2"></i>
                            <a class="btn-square btn btn-primary rounded-circle mx-1" href=""><i class="fab fa-facebook-f"></i></a>
                            <a class="btn-square btn btn-primary rounded-circle mx-1" href=""><i class="fab fa-twitter"></i></a>
                            <a class="btn-square btn btn-primary rounded-circle mx-1" href=""><i class="fab fa-instagram"></i></a>
                            <a class="btn-square btn btn-primary rounded-circle mx-1" href=""><i class="fab fa-linkedin-in"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-6 col-xl-3">
                    <div class="footer-item d-flex flex-column">
                        <h4 class="mb-4 text-white">Destinations</h4>
                        <a href="<?= APP_URL ?>/destinations"><i class="fas fa-angle-right me-2"></i> Toutes nos destinations</a>
                        <a href=""><i class="fas fa-angle-right me-2"></i> Last Minute</a>
                        <a href=""><i class="fas fa-angle-right me-2"></i> Nouveautés</a>
                        <a href=""><i class="fas fa-angle-right me-2"></i> Croisières</a>
                        <a href=""><i class="fas fa-angle-right me-2"></i> Départs garantis</a>
                    </div>
                </div>
                <div class="col-md-6 col-lg-6 col-xl-3">
                    <div class="footer-item d-flex flex-column">
                        <h4 class="mb-4 text-white">Infos utiles</h4>
                        <a href="<?= APP_URL ?>/a-propos"><i class="fas fa-angle-right me-2"></i> À propos</a>
                        <a href="<?= APP_URL ?>/faq"><i class="fas fa-angle-right me-2"></i> FAQ</a>
                        <a href=""><i class="fas fa-angle-right me-2"></i> Assurance voyage</a>
                        <a href="<?= APP_URL ?>/conditions-generales"><i class="fas fa-angle-right me-2"></i> Conditions générales</a>
                        <a href="<?= APP_URL ?>/politique-de-confidentialite"><i class="fas fa-angle-right me-2"></i> Politique de confidentialité</a>
                        <a href="<?= APP_URL ?>/charte"><i class="fas fa-angle-right me-2"></i> Charte de la bonne copine</a>
                    </div>
                </div>
                <div class="col-md-6 col-lg-6 col-xl-3">
                    <div class="footer-item">
                        <h4 class="text-white mb-3">Payments</h4>
                        <div class="footer-bank-card">
                            <a href="#" class="text-white me-2"><i class="fab fa-cc-amex fa-2x"></i></a>
                            <a href="#" class="text-white me-2"><i class="fab fa-cc-visa fa-2x"></i></a>
                            <a href="#" class="text-white me-2"><i class="fas fa-credit-card fa-2x"></i></a>
                            <a href="#" class="text-white me-2"><i class="fab fa-cc-mastercard fa-2x"></i></a>
                            <a href="#" class="text-white me-2"><i class="fab fa-cc-paypal fa-2x"></i></a>
                            <a href="#" class="text-white"><i class="fab fa-cc-discover fa-2x"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Footer End -->
    
    <!-- Copyright Start -->
    <div class="container-fluid copyright text-body py-4">
        <div class="container">
            <div class="row g-4 align-items-center">
                <div class="col-md-6 text-center text-md-end mb-md-0">
                    <i class="fas fa-copyright me-2"></i><a class="text-white" href="<?= APP_URL ?>/">Copines de Voyage</a>, Tous droits réservés.
                </div>
                <div class="col-md-6 text-center text-md-start">
                    <span class="text-white">Pourquoi rejoindre les 1 160 000 Copines ?</span>
                </div>
            </div>
        </div>
    </div>
    <!-- Copyright End -->

    <!-- Back to Top -->
    <a href="#" class="btn btn-primary btn-primary-outline-0 btn-md-square back-to-top"><i class="fa fa-arrow-up"></i></a>   

    <!-- JavaScript Libraries -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?= APP_URL ?>/lib/easing/easing.min.js"></script>
    <script src="<?= APP_URL ?>/lib/waypoints/waypoints.min.js"></script>
    
    <!-- Template Javascript -->
    <script src="<?= APP_URL ?>/js/main.js"></script>
</body>
</html>

