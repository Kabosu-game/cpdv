<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Database.php';

$db = Database::getInstance()->getConnection();

$stmt = $db->prepare('SELECT id, title FROM trips WHERE title LIKE ?');
$stmt->execute(['%Copenhague%']);

foreach ($stmt->fetchAll() as $r) {
    echo sprintf('ID: %d - %s\n', $r['id'], $r['title']);
}
