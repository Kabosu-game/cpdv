<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Database.php';

$db = Database::getInstance()->getConnection();
$search = $argv[1] ?? 'Finlande';

$stmt = $db->prepare("SELECT id, title FROM trips WHERE title LIKE ?");
$stmt->execute(['%' . $search . '%']);

foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $r) {
    echo "ID: {$r['id']} | {$r['title']}\n";
}
