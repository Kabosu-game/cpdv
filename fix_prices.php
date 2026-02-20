<?php
// Script pour corriger les conversions de prix
$content = file_get_contents('app/Controllers/AdminController.php');

// Remplacer toutes les occurrences de floatval($_POST['price']) par floatval(str_replace(',', '.', $_POST['price']))
$content = preg_replace(
    '/floatval\(\$_POST\[\'price\'\]\)/',
    'floatval(str_replace(\',\', \'.\', $_POST[\'price\']))',
    $content
);

// Remplacer aussi pour les autres variables de prix
$content = preg_replace(
    '/floatval\(\$flight\[\'price\'\]\)/',
    'floatval(str_replace(\',\', \'.\', $flight[\'price\']))',
    $content
);

file_put_contents('app/Controllers/AdminController.php', $content);
echo "Corrections appliquées aux conversions de prix.\n";
?>