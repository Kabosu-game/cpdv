<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Database.php';

$db = Database::getInstance()->getConnection();

echo "Structure de la table flights :\n";
$stmt = $db->prepare('DESCRIBE flights');
$stmt->execute();
foreach ($stmt->fetchAll() as $row) {
    echo sprintf("%-20s %-20s %s\n", $row['Field'], $row['Type'], $row['Null']);
}
