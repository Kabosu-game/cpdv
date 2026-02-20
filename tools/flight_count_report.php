<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Database.php';

$db = Database::getInstance()->getConnection();

echo "=== RAPPORT DE COMPTAGE DES VOLS - COPINES DE VOYAGE ===\n";
echo "Site: https://www.copinesdevoyage.com/\n";
echo "Date: " . date('d/m/Y H:i') . "\n";
echo "========================================\n\n";

// Total des vols actifs
$stmt = $db->query("SELECT COUNT(*) as total FROM flights WHERE is_active = 1");
$total = $stmt->fetch(PDO::FETCH_ASSOC);
echo "📊 TOTAL DES VOLS ACTIFS: " . number_format($total['total'], 0, ',', ' ') . " vols\n\n";

// Répartition par compagnie
$stmt2 = $db->query("SELECT airline, COUNT(*) as count FROM flights WHERE is_active = 1 GROUP BY airline ORDER BY count DESC");
echo "✈️  RÉPARTITION PAR COMPAGNIE AÉRIENNE:\n";
foreach ($stmt2->fetchAll(PDO::FETCH_ASSOC) as $row) {
    $percentage = ($row['count'] / $total['total']) * 100;
    echo "   • {$row['airline']}: " . number_format($row['count'], 0, ',', ' ') . " vols (" . round($percentage, 1) . "%)\n";
}

// Vols par zone géographique
echo "\n🌍 RÉPARTITION PAR ZONE GÉOGRAPHIQUE:\n";

// Europe (vols vers destinations européennes)
$stmt3 = $db->query("SELECT COUNT(*) as europe FROM flights f 
                    JOIN trips t ON f.trip_id = t.id 
                    WHERE f.is_active = 1 AND (
                        f.arrival_airport IN ('RIX', 'HEL', 'ARN', 'CPH', 'OSL', 'VNO', 'TLL', 'RVR', 'BRU', 'GVA', 'BSL', 'CDG', 'LYS', 'MRS', 'TLS', 'NCE', 'BOD', 'NTE')
                        OR t.title LIKE '%Europe%' OR t.title LIKE '%Balte%' OR t.title LIKE '%Finlande%'
                    )");
$europe = $stmt3->fetch(PDO::FETCH_ASSOC);

// Long-courrier
$stmt4 = $db->query("SELECT COUNT(*) as longhaul FROM flights f 
                    JOIN trips t ON f.trip_id = t.id 
                    WHERE f.is_active = 1 AND (
                        f.arrival_airport IN ('CPT', 'JNB', 'NBO', 'DKR', 'CMN', 'CAI', 'TNR', 'NOS', 'MRU', 'RUN', 'PTP', 'SDQ', 'JFK', 'LAX', 'SFO', 'DXB', 'DOH', 'BKK', 'HKG', 'NRT', 'SYD')
                    )");
$longhaul = $stmt4->fetch(PDO::FETCH_ASSOC);

echo "   • Europe & Baltes: " . number_format($europe['europe'], 0, ',', ' ') . " vols (" . round(($europe['europe']/$total['total'])*100, 1) . "%)\n";
echo "   • Long-courrier: " . number_format($longhaul['longhaul'], 0, ',', ' ') . " vols (" . round(($longhaul['longhaul']/$total['total'])*100, 1) . "%)\n";

// Vols avec escales vs directs
echo "\n🔄 TYPE DE VOL:\n";
$stmt5 = $db->query("SELECT 
                    SUM(CASE WHEN outbound_stops = 0 THEN 1 ELSE 0 END) as direct,
                    SUM(CASE WHEN outbound_stops > 0 THEN 1 ELSE 0 END) as with_stops
                    FROM flights WHERE is_active = 1");
$types = $stmt5->fetch(PDO::FETCH_ASSOC);

echo "   • Vols directs: " . number_format($types['direct'], 0, ',', ' ') . " vols (" . round(($types['direct']/$total['total'])*100, 1) . "%)\n";
echo "   • Vols avec escale(s): " . number_format($types['with_stops'], 0, ',', ' ') . " vols (" . round(($types['with_stops']/$total['total'])*100, 1) . "%)\n";

// Statistiques par période
echo "\n📅 RÉPARTITION PAR PÉRIODE:\n";
$stmt6 = $db->query("SELECT 
                    SUM(CASE WHEN departure_date BETWEEN '2026-01-01' AND '2026-03-31' THEN 1 ELSE 0 END) as winter,
                    SUM(CASE WHEN departure_date BETWEEN '2026-04-01' AND '2026-06-30' THEN 1 ELSE 0 END) as spring,
                    SUM(CASE WHEN departure_date BETWEEN '2026-07-01' AND '2026-09-30' THEN 1 ELSE 0 END) as summer,
                    SUM(CASE WHEN departure_date BETWEEN '2026-10-01' AND '2026-12-31' THEN 1 ELSE 0 END) as autumn
                    FROM flights WHERE is_active = 1");
$seasons = $stmt6->fetch(PDO::FETCH_ASSOC);

echo "   • Hiver (jan-mar): " . number_format($seasons['winter'], 0, ',', ' ') . " vols\n";
echo "   • Printemps (avr-juin): " . number_format($seasons['spring'], 0, ',', ' ') . " vols\n";
echo "   • Été (juil-sep): " . number_format($seasons['summer'], 0, ',', ' ') . " vols\n";
echo "   • Automne (oct-déc): " . number_format($seasons['autumn'], 0, ',', ' ') . " vols\n";

echo "\n" . str_repeat("=", 50) . "\n";
echo "🎯 RÉSUMÉ: " . number_format($total['total'], 0, ',', ' ') . " vols disponibles sur https://www.copinesdevoyage.com/\n";
echo "📈 Mise à jour en temps réel - " . date('d/m/Y à H:i') . "\n";
echo str_repeat("=", 50) . "\n";
