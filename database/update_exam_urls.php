<?php
// database/update_exam_urls.php — Replace retired *.ntaonline.in URLs with active official *.nta.nic.in portals
require_once dirname(__DIR__) . '/includes/db.php';

$stmtNeet = $pdo->prepare("UPDATE examination SET official_url = ? WHERE code = 'NEET-UG' OR official_url LIKE '%neet.ntaonline.in%'");
$stmtNeet->execute(['https://neet.nta.nic.in']);

$stmtCuet = $pdo->prepare("UPDATE examination SET official_url = ? WHERE code = 'CUET-UG' OR official_url LIKE '%cuetug.ntaonline.in%'");
$stmtCuet->execute(['https://cuet.nta.nic.in']);

echo "Updated examination URLs successfully:\n";
$rows = $pdo->query("SELECT id, code, title, official_url FROM examination ORDER BY id ASC")->fetchAll(PDO::FETCH_ASSOC);
foreach ($rows as $r) {
    echo "[{$r['id']}] {$r['code']} => {$r['official_url']}\n";
}
