<?php
/**
 * Debug script for eOPT export — DELETE after use.
 */
define('BASE_PATH', dirname(__DIR__));
require_once BASE_PATH . '/app/helpers/ZScoreHelper.php';

$src = BASE_PATH . '/storage/templates/eopt_slim.xlsx';

echo "<h2>1. Template file</h2>";
echo "Path: $src<br>";
echo "Exists: " . (file_exists($src) ? 'YES' : '<b style="color:red">NO</b>') . "<br>";
echo "Size: " . (file_exists($src) ? number_format(filesize($src)) . ' bytes' : 'N/A') . "<br>";

if (!file_exists($src)) { echo "<p style='color:red'>Template missing — cannot continue.</p>"; exit; }

$tmp = tempnam(sys_get_temp_dir(), 'eopt_') . '.xlsx';
copy($src, $tmp);

$zip = new ZipArchive();
$r = $zip->open($tmp);
echo "<h2>2. ZipArchive open</h2>";
echo "Result: " . ($r === true ? 'OK' : "<b style='color:red'>FAILED ($r)</b>") . "<br>";
if ($r !== true) exit;
echo "Entries in ZIP: " . $zip->numFiles . "<br>";

echo "<h2>3. getSheetFileMap (before any addFromString)</h2>";

$wbXml   = $zip->getFromName('xl/workbook.xml');
$relsXml = $zip->getFromName('xl/_rels/workbook.xml.rels');

echo "workbook.xml length: " . (is_string($wbXml) ? strlen($wbXml) : '<b style="color:red">FALSE</b>') . "<br>";
echo "workbook.xml.rels length: " . (is_string($relsXml) ? strlen($relsXml) : '<b style="color:red">FALSE</b>') . "<br>";

preg_match_all('/Id="([^"]+)"[^>]+Target="([^"]+)"/', $relsXml ?: '', $rm, PREG_SET_ORDER);
$ridToPath = [];
foreach ($rm as $m) $ridToPath[$m[1]] = 'xl/' . $m[2];

echo "<br>Rels rId→path (" . count($ridToPath) . "):<br><pre>";
foreach ($ridToPath as $rid => $path) echo "  $rid => $path\n";
echo "</pre>";

preg_match_all('/<sheet\s[^>]*name="([^"]+)"[^>]*r:id="([^"]+)"/', $wbXml ?: '', $sm, PREG_SET_ORDER);
if (empty($sm)) {
    preg_match_all('/<sheet\s[^>]*r:id="([^"]+)"[^>]*name="([^"]+)"/', $wbXml ?: '', $sm2, PREG_SET_ORDER);
    $sm = array_map(fn($m) => [$m[0], $m[2], $m[1]], $sm2);
}
$sheetMap = [];
foreach ($sm as $m) {
    $name = $m[1]; $rid = $m[2];
    if (isset($ridToPath[$rid])) $sheetMap[$name] = $ridToPath[$rid];
}

echo "Sheet map (" . count($sheetMap) . " sheets):<br><pre>";
foreach ($sheetMap as $name => $path) echo "  '$name' => '$path'\n";
echo "</pre>";

echo "<h2>4. xmlCache (reading all sheets before any write)</h2>";
$xmlCache = [];
foreach ($sheetMap as $path) {
    $data = $zip->getFromName($path);
    if ($data !== false) {
        $xmlCache[$path] = $data;
        echo "  CACHED: $path (" . strlen($data) . " bytes)<br>";
    } else {
        echo "  <b style='color:red'>FAILED to read: $path</b><br>";
    }
}

echo "<h2>5. Simulate addFromString then getFromName</h2>";
// Simulate what generate() does: add workbook.xml first, then try to read a sheet
$zip->addFromString('xl/workbook.xml', $wbXml ?: '', ZipArchive::FL_OVERWRITE);
$testSheet = reset($sheetMap); // first sheet path
if ($testSheet) {
    $after = $zip->getFromName($testSheet);
    echo "After addFromString('xl/workbook.xml'), getFromName('$testSheet') = "
       . (is_string($after) ? strlen($after) . ' bytes (OK)' : '<b style="color:red">FALSE — ZipArchive bug confirmed</b>') . "<br>";
}

echo "<h2>6. Data check</h2>";
try {
    $pdo = new PDO(
        'mysql:host=localhost;dbname=nms;charset=utf8mb4',
        'root', ''
    );
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $count = $pdo->query("SELECT COUNT(*) FROM assessments a JOIN beneficiaries b ON b.id=a.beneficiary_id WHERE b.deleted_at IS NULL")->fetchColumn();
    echo "Total assessments: $count<br>";

    $sample = $pdo->query("SELECT a.age_in_months, a.nutritional_status, a.hfa_status, a.wflh_status, b.sex FROM assessments a JOIN beneficiaries b ON b.id=a.beneficiary_id WHERE b.deleted_at IS NULL LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);
    echo "<pre>";
    foreach ($sample as $r) print_r($r);
    echo "</pre>";
} catch (Exception $e) {
    echo "<b style='color:red'>DB error: " . htmlspecialchars($e->getMessage()) . "</b><br>";
}

$zip->close();
unlink($tmp);
echo "<hr><b>Done. DELETE debug_eopt.php after use.</b>";
