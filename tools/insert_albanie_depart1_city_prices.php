<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Database.php';

$db = Database::getInstance()->getConnection();

$tripId = 104;
$tripDepartureDate = '2026-07-04';

$stmt = $db->prepare("SELECT id, departure_date, return_date, price FROM trip_departures WHERE trip_id = ? AND departure_date = ? LIMIT 1");
$stmt->execute([$tripId, $tripDepartureDate]);
$departure = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$departure) {
    fwrite(STDERR, "Departure not found for trip_id={$tripId} departure_date={$tripDepartureDate}\n");
    exit(1);
}

$departureId = intval($departure['id']);

$db->exec("CREATE TABLE IF NOT EXISTS trip_departure_city_prices (
    id INT AUTO_INCREMENT PRIMARY KEY,
    trip_id INT NOT NULL,
    trip_departure_id INT NOT NULL,
    city_name VARCHAR(100) NOT NULL,
    total_price DECIMAL(10, 2) NOT NULL,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uniq_departure_city (trip_departure_id, city_name),
    INDEX idx_trip_id (trip_id),
    INDEX idx_trip_departure_id (trip_departure_id),
    INDEX idx_active (is_active)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

$rows = [
    ['city_name' => 'Paris', 'total_price' => 1710],
    ['city_name' => 'Marseille', 'total_price' => 1710],
    ['city_name' => 'Lyon', 'total_price' => 1710],
    ['city_name' => 'Bordeaux', 'total_price' => 1710],
    ['city_name' => 'Bâle-Mûlhouse', 'total_price' => 1710],
    ['city_name' => 'Nantes', 'total_price' => 1710],
    ['city_name' => 'Bruxelles', 'total_price' => 2005],
    ['city_name' => 'Nice', 'total_price' => 2010],
    ['city_name' => 'Genève', 'total_price' => 2055],
    ['city_name' => 'Toulouse', 'total_price' => 2055],
];

$db->beginTransaction();
try {
    $stmt = $db->prepare("INSERT INTO trip_departure_city_prices (trip_id, trip_departure_id, city_name, total_price, is_active)
        VALUES (?, ?, ?, ?, 1)
        ON DUPLICATE KEY UPDATE total_price = VALUES(total_price), is_active = VALUES(is_active)");

    $inserted = 0;
    foreach ($rows as $row) {
        $stmt->execute([$tripId, $departureId, $row['city_name'], $row['total_price']]);
        $inserted++;
    }

    $db->commit();
    echo "OK. trip_id={$tripId} trip_departure_id={$departureId} cities_upserted={$inserted}\n";
} catch (Throwable $e) {
    $db->rollBack();
    fwrite(STDERR, "Insert failed: " . $e->getMessage() . "\n");
    exit(1);
}
