<?php
/**
 * ONE-TIME script: recalculate age_in_months and z-scores for all assessments.
 * Run once, then DELETE this file.
 */
define('BASE_PATH', dirname(__DIR__));
require_once BASE_PATH . '/app/helpers/ZScoreHelper.php';

use App\Helpers\ZScoreHelper;

try {
    $pdo = new PDO(
        'mysql:host=' . (getenv('DB_HOST') ?: 'localhost') . ';dbname=' . (getenv('DB_NAME') ?: 'nms') . ';charset=utf8mb4',
        getenv('DB_USER') ?: 'root',
        getenv('DB_PASS') ?: ''
    );
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $rows = $pdo->query(
        "SELECT a.id, a.weight_kg, a.height_cm, a.assessment_date,
                b.date_of_birth, b.sex
         FROM assessments a
         JOIN beneficiaries b ON b.id = a.beneficiary_id
         WHERE b.deleted_at IS NULL"
    )->fetchAll(PDO::FETCH_ASSOC);

    $upd = $pdo->prepare(
        "UPDATE assessments SET
            age_in_months           = ?,
            weight_for_age_zscore   = ?,
            nutritional_status      = ?,
            height_for_age_zscore   = ?,
            hfa_status              = ?,
            wflh_zscore             = ?,
            wflh_status             = ?
         WHERE id = ?"
    );

    $updated = 0; $skipped = 0;

    foreach ($rows as $r) {
        $dob  = $r['date_of_birth']   ? new DateTime($r['date_of_birth'])   : null;
        $asmD = $r['assessment_date'] ? new DateTime($r['assessment_date']) : null;

        if (!$dob || !$asmD || $asmD < $dob) { $skipped++; continue; }

        $diff      = $dob->diff($asmD);
        $ageMonths = $diff->y * 12 + $diff->m;

        $weight = $r['weight_kg'] !== null ? (float)$r['weight_kg'] : null;
        $height = $r['height_cm'] !== null ? (float)$r['height_cm'] : null;
        $sex    = strtolower($r['sex'] ?? '') === 'female' ? 'female' : 'male';

        $wfaZ      = ($weight !== null) ? ZScoreHelper::computeWFA($weight, $ageMonths, $sex) : null;
        $wfaStatus = $wfaZ !== null ? ZScoreHelper::classifyWFA($wfaZ) : 'Pending';

        $hfaZ      = ($height !== null) ? ZScoreHelper::computeHFA($height, $ageMonths, $sex) : null;
        $hfaStatus = $hfaZ !== null ? ZScoreHelper::classifyHFA($hfaZ) : null;

        $wflhZ = null; $wflhStatus = null;
        if ($weight !== null && $height !== null) {
            $wflh = ZScoreHelper::computeWFLH($weight, $height, $sex);
            if ($wflh) { $wflhZ = $wflh['zscore']; $wflhStatus = $wflh['status']; }
        }

        $upd->execute([
            $ageMonths,
            $wfaZ  !== null ? round($wfaZ,  3) : null,
            $wfaStatus,
            $hfaZ  !== null ? round($hfaZ,  3) : null,
            $hfaStatus,
            $wflhZ !== null ? round($wflhZ, 3) : null,
            $wflhStatus,
            $r['id'],
        ]);
        $updated++;
    }

    echo "<p style='color:green'>Done. Updated <strong>$updated</strong> assessments. Skipped $skipped (missing DOB or date).</p>";
    echo "<p><strong>DELETE this file (recalc_zscores.php) after running!</strong></p>";

} catch (Exception $e) {
    echo "<p style='color:red'>Error: " . htmlspecialchars($e->getMessage()) . "</p>";
}
