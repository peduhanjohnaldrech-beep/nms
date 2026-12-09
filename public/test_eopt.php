<?php
/**
 * Quick diagnostic for EoptExport — DELETE after use.
 */
define('BASE_PATH', dirname(__DIR__));
require_once BASE_PATH . '/config/config.php';
require_once BASE_PATH . '/core/Database.php';
require_once BASE_PATH . '/app/helpers/EoptExport.php';

echo "<pre>\n";
try {
    $cfg = require BASE_PATH . '/config/database.php';
    $pdo = new PDO("mysql:host={$cfg['host']};dbname={$cfg['dbname']};charset={$cfg['charset']}", $cfg['user'], $cfg['pass']);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Use GET params to simulate app request; defaults to all 2026 data (no period/barangay filter)
    $year     = (int)($_GET['year']     ?? 2026);
    $period   = $_GET['period']         ?? '';
    $barangay = $_GET['barangay']       ?? '';

    $cnt = $pdo->prepare(
        "SELECT COUNT(*) FROM assessments a JOIN beneficiaries b ON b.id=a.beneficiary_id
         WHERE b.deleted_at IS NULL AND a.assessment_year = ?"
        . ($period   ? ' AND a.period = ?'    : '')
        . ($barangay ? ' AND b.barangay = ?'  : '')
    );
    $p = [$year];
    if ($period)   $p[] = $period;
    if ($barangay) $p[] = $barangay;
    $cnt->execute($p);
    echo "Using: year=$year period=" . ($period ?: '(all)') . " barangay=" . ($barangay ?: '(all)') . " → " . $cnt->fetchColumn() . " records\n\n";

    $export = new \App\Helpers\EoptExport($year, $period, $barangay);

    $tmp = $export->generate();
    echo "generate() OK — file size: " . number_format(filesize($tmp)) . " bytes\n\n";

    $zip = new ZipArchive();
    $zip->open($tmp);

    $wb   = $zip->getFromName('xl/workbook.xml');
    $rels = $zip->getFromName('xl/_rels/workbook.xml.rels');
    preg_match_all('/Id="([^"]+)"[^>]+Target="([^"]+)"/', $rels, $rm, PREG_SET_ORDER);
    $ridMap = [];
    foreach ($rm as $m) $ridMap[$m[1]] = 'xl/' . $m[2];
    preg_match_all('/<sheet[^>]+name="([^"]+)"[^>]*r:id="([^"]+)"/', $wb, $sm, PREG_SET_ORDER);

    echo "Sheet row counts in output file:\n";
    foreach ($sm as $m) {
        [$name, $rid] = [$m[1], $m[2]];
        if (!isset($ridMap[$rid])) { echo "  $name: NO PATH\n"; continue; }
        $xml = $zip->getFromName($ridMap[$rid]);
        preg_match_all('/<row\b/', $xml, $rr);
        echo "  $name: " . count($rr[0]) . " rows  (" . number_format(strlen($xml)) . " bytes)\n";
    }

    $zip->close();
    unlink($tmp);
} catch (Throwable $e) {
    echo "ERROR: " . $e->getMessage() . "\n" . $e->getTraceAsString();
}
echo "</pre>";
