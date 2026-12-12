<?php

namespace App\Controllers;

use Core\Controller;
use Core\Session;
use Core\Database;
use App\Models\Assessment;
use App\Models\Beneficiary;
use App\Helpers\EoptExport;
use App\Helpers\EoptRegion6Export;

class ReportController extends Controller
{
    private function allowedRoles(): array
    {
        return ['admin', 'nutritionist', 'encoder', 'bhw', 'bns'];
    }

    private function resolveBarangay(string $requested): string
    {
        if (in_array(Session::get('user_role'), ['bhw', 'bns'])) {
            return Session::get('user_barangay', '');
        }
        return $requested;
    }

    public function index(): void
    {
        $this->requireAuth();
        $this->requirePermission('reports');
        $this->view('reports/index');
    }

    public function opt(): void
    {
        $this->requireAuth();
        $this->requirePermission('reports');

        $year     = (int)($_GET['year'] ?? date('Y'));
        $barangay = $this->resolveBarangay($_GET['barangay'] ?? '');
        $purok    = $_GET['purok']    ?? '';
        $source   = $_GET['source']   ?? '';
        $dateFrom = $_GET['date_from'] ?? '';
        $dateTo   = $_GET['date_to']   ?? '';

        $beneModel     = new Beneficiary();
        $ageGroupStats = (new Assessment())->getAgeGroupStats($year, '', $barangay);

        $this->view('reports/opt', array_merge(
            ['rows' => $this->getReportData('opt', $year, '', $barangay, $source, $dateFrom, $dateTo, $purok)],
            ['year' => $year, 'period' => '', 'barangay' => $barangay, 'purok' => $purok,
             'source' => $source, 'dateFrom' => $dateFrom, 'dateTo' => $dateTo,
             'isBhw' => in_array(Session::get('user_role'), ['bhw', 'bns']),
             'ageGroupStats' => $ageGroupStats,
             'barangays' => $beneModel->getAllBarangays(),
             'puroks'    => $beneModel->getPuroksByBarangay($barangay)]
        ));
    }

    public function dsp(): void
    {
        $this->requireAuth();
        $this->requirePermission('reports');

        $year     = (int)($_GET['year'] ?? date('Y'));
        $barangay = $this->resolveBarangay($_GET['barangay'] ?? '');
        $purok    = $_GET['purok']    ?? '';
        $source   = $_GET['source']   ?? '';
        $status   = $_GET['status']   ?? '';
        $dateFrom = $_GET['date_from'] ?? '';
        $dateTo   = $_GET['date_to']   ?? '';

        $beneModel = new Beneficiary();
        $this->view('reports/dsp', [
            'rows'      => $this->getReportData('dsp', $year, '', $barangay, $source, $dateFrom, $dateTo, $purok, $status),
            'year'      => $year,
            'barangay'  => $barangay,
            'purok'     => $purok,
            'source'    => $source,
            'status'    => $status,
            'dateFrom'  => $dateFrom,
            'dateTo'    => $dateTo,
            'isBhw'     => in_array(Session::get('user_role'), ['bhw', 'bns']),
            'barangays' => $beneModel->getAllBarangays(),
            'puroks'    => $beneModel->getPuroksByBarangay($barangay),
        ]);
    }

    public function mns(): void
    {
        $this->requireAuth();
        $this->requirePermission('reports');

        $year     = (int)($_GET['year'] ?? date('Y'));
        $round    = $_GET['round']     ?? '';
        $barangay = $this->resolveBarangay($_GET['barangay'] ?? '');
        $purok    = $_GET['purok']     ?? '';
        $source   = $_GET['source']    ?? '';
        $tab      = $_GET['tab']       ?? 'vita';
        $dateFrom = $_GET['date_from'] ?? '';
        $dateTo   = $_GET['date_to']   ?? '';

        $exportType = match($tab) {
            'mnp'     => 'mns_mnp',
            'lns'     => 'mns_lns',
            'monthly' => '',
            default   => 'mns_vita',
        };

        $rows = $tab !== 'monthly'
            ? $this->getReportData($exportType, $year, $round, $barangay, $source, $dateFrom, $dateTo, $purok)
            : [];

        // Monthly log data
        $selectedMonth   = (int)($_GET['month'] ?? date('n'));
        $mnpMonthRecords = [];
        $lnsMonthRecords = [];

        if ($tab === 'monthly') {
            $db     = Database::getInstance();
            $monthPad = str_pad($selectedMonth, 2, '0', STR_PAD_LEFT);

            $mWhere = "m.year = ? AND MONTH(m.date_given) = ?";
            $mParams = [$year, $selectedMonth];
            $lWhere  = "l.year = ? AND MONTH(l.date_given) = ?";
            $lParams = [$year, $selectedMonth];
            if ($barangay) {
                $mWhere .= ' AND b.barangay = ?'; $mParams[] = $barangay;
                $lWhere .= ' AND b.barangay = ?'; $lParams[] = $barangay;
            }

            $stmt = $db->prepare(
                "SELECT m.*, b.last_name, b.first_name, b.barangay, b.date_of_birth
                 FROM mnp_records m JOIN beneficiaries b ON b.id = m.beneficiary_id
                 WHERE $mWhere ORDER BY m.date_given, b.last_name"
            );
            $stmt->execute($mParams);
            $mnpMonthRecords = $stmt->fetchAll();

            $stmt = $db->prepare(
                "SELECT l.*, b.last_name, b.first_name, b.barangay, b.date_of_birth
                 FROM lns_sq_records l JOIN beneficiaries b ON b.id = l.beneficiary_id
                 WHERE $lWhere ORDER BY l.date_given, b.last_name"
            );
            $stmt->execute($lParams);
            $lnsMonthRecords = $stmt->fetchAll();
        }

        // MNS Indicators tab
        $mnsIndicators = [];
        if ($tab === 'indicators') {
            $db     = Database::getInstance();
            $bWhere = ''; $bParams = [];
            if ($barangay) { $bWhere .= ' AND b.barangay = ?'; $bParams[] = $barangay; }

            $refDate = date('Y-m-d');

            // Helper: count eligible beneficiaries by age range
            $eligible = function (int $lo, int $hi) use ($db, $barangay, $bWhere, $bParams, $refDate): int {
                $stmt = $db->prepare(
                    "SELECT COUNT(*) FROM beneficiaries b
                     WHERE b.deleted_at IS NULL AND b.validation_status = 'validated'
                     AND TIMESTAMPDIFF(MONTH, b.date_of_birth, ?) BETWEEN ? AND ?$bWhere"
                );
                $stmt->execute(array_merge([$refDate, $lo, $hi], $bParams));
                return (int)$stmt->fetchColumn();
            };

            // Helper: count distinct beneficiaries in a record table
            $countGiven = function (string $table, string $extra, array $params) use ($db, $bWhere, $bParams, $year): int {
                $stmt = $db->prepare(
                    "SELECT COUNT(DISTINCT t.beneficiary_id) FROM $table t
                     JOIN beneficiaries b ON b.id = t.beneficiary_id
                     WHERE t.year = ?$extra$bWhere"
                );
                $stmt->execute(array_merge([$year], $params, $bParams));
                return (int)$stmt->fetchColumn();
            };

            $mnsIndicators = [
                [
                    'label'     => 'Vitamin A 6–11 mos (100,000 IU, 1 dose)',
                    'given'     => $countGiven('vitamin_a_records', ' AND t.dosage_iu = 100000', []),
                    'eligible'  => $eligible(6, 11),
                ],
                [
                    'label'     => 'Vitamin A 12–59 mos (200,000 IU, 2 doses)',
                    'given'     => (function () use ($db, $year, $bWhere, $bParams): int {
                        $stmt = $db->prepare(
                            "SELECT COUNT(*) FROM (
                                SELECT t.beneficiary_id FROM vitamin_a_records t
                                JOIN beneficiaries b ON b.id = t.beneficiary_id
                                WHERE t.year = ? AND t.dosage_iu = 200000$bWhere
                                GROUP BY t.beneficiary_id HAVING COUNT(*) >= 2
                            ) x"
                        );
                        $stmt->execute(array_merge([$year], $bParams));
                        return (int)$stmt->fetchColumn();
                    })(),
                    'eligible'  => $eligible(12, 59),
                ],
                [
                    'label'     => 'MNP 6–11 mos completed',
                    'given'     => $countGiven('mnp_records', " AND t.age_group = '6-11 months' AND t.completed_routine = 1", []),
                    'eligible'  => $eligible(6, 11),
                ],
                [
                    'label'     => 'MNP 12–23 mos completed',
                    'given'     => $countGiven('mnp_records', " AND t.age_group = '12-23 months' AND t.completed_routine = 1", []),
                    'eligible'  => $eligible(12, 23),
                ],
                [
                    'label'     => 'LNS-SQ 6–11 mos completed',
                    'given'     => $countGiven('lns_sq_records', " AND t.age_group = '6-11 months' AND t.completed_routine = 1", []),
                    'eligible'  => $eligible(6, 11),
                ],
                [
                    'label'     => 'LNS-SQ 12–23 mos completed',
                    'given'     => $countGiven('lns_sq_records', " AND t.age_group = '12-23 months' AND t.completed_routine = 1", []),
                    'eligible'  => $eligible(12, 23),
                ],
            ];
        }

        $beneModel = new Beneficiary();
        $this->view('reports/mns', [
            'rows'            => $rows,
            'year'            => $year,
            'round'           => $round,
            'barangay'        => $barangay,
            'purok'           => $purok,
            'source'          => $source,
            'dateFrom'        => $dateFrom,
            'dateTo'          => $dateTo,
            'tab'             => $tab,
            'exportType'      => $exportType,
            'isBhw'           => in_array(Session::get('user_role'), ['bhw', 'bns']),
            'selectedMonth'   => $selectedMonth,
            'mnpMonthRecords' => $mnpMonthRecords,
            'lnsMonthRecords' => $lnsMonthRecords,
            'mnsIndicators'   => $mnsIndicators,
            'barangays'       => $beneModel->getAllBarangays(),
            'puroks'          => $beneModel->getPuroksByBarangay($barangay),
        ]);
    }

    public function outcome(): void
    {
        $this->requireAuth();
        $this->requirePermission('reports');

        $year     = (int)($_GET['year'] ?? date('Y'));
        $barangay = $this->resolveBarangay($_GET['barangay'] ?? '');
        $purok    = $_GET['purok'] ?? '';

        $db     = Database::getInstance();
        $where  = ['pe.program = \'DSP\'', 'pe.cycle_year = ?'];
        $params = [$year];
        if ($barangay) { $where[] = 'b.barangay = ?'; $params[] = $barangay; }
        if ($purok)    { $where[] = 'LOWER(b.purok_zone) = LOWER(?)'; $params[] = $purok; }

        $stmt = $db->prepare(
            "SELECT pe.*, b.last_name, b.first_name, b.barangay, b.date_of_birth, b.id AS beneficiary_id,
                    (SELECT dm.weight_kg FROM dsp_monitoring dm
                     WHERE dm.enrollment_id = pe.id AND dm.validation_status = 'validated'
                       AND dm.weight_kg IS NOT NULL
                     ORDER BY dm.monitoring_date DESC LIMIT 1) AS latest_weight_kg,
                    (SELECT dm.monitoring_date FROM dsp_monitoring dm
                     WHERE dm.enrollment_id = pe.id AND dm.validation_status = 'validated'
                       AND dm.weight_kg IS NOT NULL
                     ORDER BY dm.monitoring_date DESC LIMIT 1) AS latest_assessment_date
             FROM program_enrollments pe JOIN beneficiaries b ON b.id = pe.beneficiary_id
             WHERE b.validation_status = 'validated' AND " . implode(' AND ', $where) . " ORDER BY b.barangay, b.last_name"
        );
        $stmt->execute($params);
        $rows = $stmt->fetchAll();

        $beneModel = new Beneficiary();
        $this->view('reports/outcome', [
            'rows'      => $rows,
            'year'      => $year,
            'barangay'  => $barangay,
            'purok'     => $purok,
            'barangays' => $beneModel->getAllBarangays(),
            'puroks'    => $beneModel->getPuroksByBarangay($barangay),
            'isBhw'     => in_array(Session::get('user_role'), ['bhw', 'bns']),
        ]);
    }

    public function comparison(): void
    {
        $this->requireAuth();
        $this->requirePermission('reports');

        $curYear  = (int)date('Y');
        $yearA    = (int)($_GET['year_a'] ?? $curYear - 1);
        $yearB    = (int)($_GET['year_b'] ?? $curYear);
        $barangay = $this->resolveBarangay($_GET['barangay'] ?? '');
        $purok    = $_GET['purok'] ?? '';
        $db       = Database::getInstance();

        $bWhere = '';
        $bParams = [];
        if ($barangay) { $bWhere .= ' AND b.barangay = ?'; $bParams[] = $barangay; }
        if ($purok)    { $bWhere .= ' AND LOWER(b.purok_zone) = LOWER(?)'; $bParams[] = $purok; }

        $bnsFilter = Beneficiary::BNS_SUBMITTED_FILTER;

        $stmt = $db->prepare(
            "SELECT b.barangay, a.assessment_year, a.nutritional_status, COUNT(*) as cnt
             FROM assessments a JOIN beneficiaries b ON b.id = a.beneficiary_id
             WHERE b.deleted_at IS NULL AND b.validation_status = 'validated' AND $bnsFilter
               AND a.assessment_year IN (?,?)" . $bWhere . "
             GROUP BY b.barangay, a.assessment_year, a.nutritional_status
             ORDER BY b.barangay, a.assessment_year"
        );
        $stmt->execute(array_merge([$yearA, $yearB], $bParams));

        $raw = [];
        foreach ($stmt->fetchAll() as $r) {
            $raw[$r['barangay']][(int)$r['assessment_year']][$r['nutritional_status']] = (int)$r['cnt'];
        }

        $allBarangays = array_keys($raw);
        sort($allBarangays);

        $rows = [];
        foreach ($allBarangays as $bar) {
            $a = $raw[$bar][$yearA] ?? [];
            $b = $raw[$bar][$yearB] ?? [];
            $aTotal  = array_sum($a);
            $bTotal  = array_sum($b);
            $aMalnut = ($a['SUW'] ?? 0) + ($a['UW'] ?? 0);
            $bMalnut = ($b['SUW'] ?? 0) + ($b['UW'] ?? 0);
            $aRate   = $aTotal > 0 ? round($aMalnut / $aTotal * 100, 1) : null;
            $bRate   = $bTotal > 0 ? round($bMalnut / $bTotal * 100, 1) : null;
            $rows[] = [
                'barangay' => $bar,
                'a'        => $a, 'aTotal' => $aTotal, 'aMalnut' => $aMalnut, 'aRate' => $aRate,
                'b'        => $b, 'bTotal' => $bTotal, 'bMalnut' => $bMalnut, 'bRate' => $bRate,
                'change'   => ($aRate !== null && $bRate !== null) ? round($bRate - $aRate, 1) : null,
            ];
        }

        $beneModel = new Beneficiary();
        $barangays = $beneModel->getAllBarangays();
        $puroks    = $beneModel->getPuroksByBarangay($barangay);
        $this->view('reports/comparison', compact('rows', 'yearA', 'yearB', 'barangay', 'purok', 'barangays', 'puroks'));
    }

    public function summary(): void
    {
        $this->requireAuth();
        $this->requirePermission('reports');

        $year     = (int)($_GET['year']   ?? date('Y'));
        $period   = $_GET['period']       ?? '';
        $barangay = $this->resolveBarangay($_GET['barangay'] ?? '');
        $purok    = $_GET['purok']        ?? '';

        // Serve from cache if available (15-min TTL)
        $cacheKey     = \ReportCache::key('summary', (string)$year, $period, $barangay, $purok);
        $cachedPayload = \ReportCache::get($cacheKey);
        if ($cachedPayload !== null) {
            $beneModel = new Beneficiary();
            $this->view('reports/summary', array_merge($cachedPayload, [
                'year'      => $year,
                'period'    => $period,
                'barangay'  => $barangay,
                'purok'     => $purok,
                'barangays' => $beneModel->getAllBarangays(),
            ]));
            return;
        }

        $db       = Database::getInstance();

        $bWhere  = '';
        $bParams = [];
        if ($barangay) { $bWhere .= ' AND b.barangay = ?';              $bParams[] = $barangay; }
        if ($purok)    { $bWhere .= ' AND LOWER(b.purok_zone) = LOWER(?)'; $bParams[] = $purok; }

        // Total active (0-59 months) beneficiaries per barangay/purok
        $tWhere  = '';
        $tParams = [];
        if ($barangay) { $tWhere .= ' AND barangay = ?';              $tParams[] = $barangay; }
        if ($purok)    { $tWhere .= ' AND LOWER(purok_zone) = LOWER(?)'; $tParams[] = $purok; }

        $bnsFilterNoAlias = Beneficiary::BNS_SUBMITTED_FILTER_NO_ALIAS;
        $stmt = $db->prepare(
            "SELECT barangay, COUNT(*) AS total
             FROM beneficiaries
             WHERE deleted_at IS NULL
               AND validation_status = 'validated'
               AND $bnsFilterNoAlias
               AND date_of_birth <= '{$year}-12-31'
               AND date_of_birth >= DATE_SUB('{$year}-01-01', INTERVAL 59 MONTH)"
            . $tWhere .
            " GROUP BY barangay ORDER BY barangay"
        );
        $stmt->execute($tParams);
        $totalByBar = [];
        foreach ($stmt->fetchAll() as $r) $totalByBar[$r['barangay']] = (int)$r['total'];

        // Status counts using latest assessment per child (one row per child per year/period)
        $pWhere  = $bWhere . " AND a.assessment_year = ?";
        $pParams = array_merge($bParams, [$year]);
        if ($period) { $pWhere .= ' AND a.period = ?'; $pParams[] = $period; }
        $bnsFilter = Beneficiary::BNS_SUBMITTED_FILTER;

        // Correlated subquery ensures only the latest assessment per child is counted,
        // so suw + uw + normal == distinct weighed children (no double-counting across periods)
        $latestSub = $period
            ? "AND a.id = (SELECT id FROM assessments a2 WHERE a2.beneficiary_id = a.beneficiary_id AND a2.assessment_year = a.assessment_year AND a2.period = a.period ORDER BY a2.assessment_date DESC LIMIT 1)"
            : "AND a.id = (SELECT id FROM assessments a2 WHERE a2.beneficiary_id = a.beneficiary_id AND a2.assessment_year = a.assessment_year ORDER BY a2.assessment_date DESC LIMIT 1)";

        $stmt = $db->prepare(
            "SELECT b.barangay, a.nutritional_status, COUNT(*) AS cnt
             FROM assessments a JOIN beneficiaries b ON b.id = a.beneficiary_id
             WHERE b.deleted_at IS NULL
               AND b.validation_status = 'validated'
               AND $bnsFilter
               AND a.validation_status = 'validated'$pWhere
               $latestSub
             GROUP BY b.barangay, a.nutritional_status ORDER BY b.barangay"
        );
        $stmt->execute($pParams);
        $statusByBar = [];
        foreach ($stmt->fetchAll() as $r) {
            $statusByBar[$r['barangay']][$r['nutritional_status']] = (int)$r['cnt'];
        }

        // Distinct weighed children per barangay (should now equal sum of statusByBar counts)
        $stmt = $db->prepare(
            "SELECT b.barangay, COUNT(DISTINCT a.beneficiary_id) AS cnt
             FROM assessments a JOIN beneficiaries b ON b.id = a.beneficiary_id
             WHERE b.deleted_at IS NULL
               AND b.validation_status = 'validated'
               AND $bnsFilter
               AND a.validation_status = 'validated'$pWhere
             GROUP BY b.barangay"
        );
        $stmt->execute($pParams);
        $weighedByBar = [];
        foreach ($stmt->fetchAll() as $r) $weighedByBar[$r['barangay']] = (int)$r['cnt'];

        // DSP active enrollments per barangay
        $stmt = $db->prepare(
            "SELECT b.barangay, COUNT(*) AS cnt
             FROM program_enrollments pe JOIN beneficiaries b ON b.id = pe.beneficiary_id
             WHERE pe.program = 'DSP' AND pe.status = 'Active'" . $bWhere .
            " GROUP BY b.barangay"
        );
        $stmt->execute($bParams);
        $dspByBar = [];
        foreach ($stmt->fetchAll() as $r) $dspByBar[$r['barangay']] = (int)$r['cnt'];

        // Vitamin A coverage per barangay for the year
        $stmt = $db->prepare(
            "SELECT b.barangay, COUNT(DISTINCT v.beneficiary_id) AS cnt
             FROM vitamin_a_records v JOIN beneficiaries b ON b.id = v.beneficiary_id
             WHERE v.year = ?" . $bWhere .
            " GROUP BY b.barangay"
        );
        $stmt->execute(array_merge([$year], $bParams));
        $vitaByBar = [];
        foreach ($stmt->fetchAll() as $r) $vitaByBar[$r['barangay']] = (int)$r['cnt'];

        // Build summary rows
        $allBarangays = array_unique(array_merge(
            array_keys($totalByBar), array_keys($statusByBar),
            array_keys($dspByBar), array_keys($vitaByBar)
        ));
        sort($allBarangays);

        $summaryRows = [];
        foreach ($allBarangays as $bar) {
            $total    = $totalByBar[$bar] ?? 0;
            $statuses = $statusByBar[$bar] ?? [];
            $assessed = array_sum($statuses);
            $weighed  = $weighedByBar[$bar] ?? 0;
            $suw      = $statuses['SUW']    ?? 0;
            $uw       = $statuses['UW']     ?? 0;
            $normal   = $statuses['Normal'] ?? 0;
            $malnourished = $suw + $uw;
            $summaryRows[] = [
                'barangay'      => $bar,
                'total'         => $total,
                'assessed'      => $weighed,
                'coverage_pct'  => $total > 0 ? min(100, round($weighed / $total * 100, 1)) : 0,
                'suw'           => $suw,
                'uw'            => $uw,
                'normal'        => $normal,
                'malnourished'  => $malnourished,
                'malnut_rate'   => $weighed > 0 ? round($malnourished / $weighed * 100, 1) : 0,
                'dsp_active'    => $dspByBar[$bar] ?? 0,
                'vita_covered'  => $vitaByBar[$bar] ?? 0,
            ];
        }

        $beneModel = new Beneficiary();
        // Cache the computed rows (exclude barangays/puroks � those are cheap lookups)
        \ReportCache::set($cacheKey, ['summaryRows' => $summaryRows,
            'puroks' => $beneModel->getPuroksByBarangay($barangay)]);
        $this->view('reports/summary', [
            'summaryRows' => $summaryRows,
            'year'        => $year,
            'period'      => $period,
            'barangay'    => $barangay,
            'purok'       => $purok,
            'barangays'   => $beneModel->getAllBarangays(),
            'puroks'      => $beneModel->getPuroksByBarangay($barangay),
        ]);
    }

    public function distribution(): void
    {
        $this->requireAuth();
        $this->requirePermission('reports');
        $this->view('reports/distribution');
    }

    public function dispensing(): void
    {
        $this->requireAuth();
        $this->requirePermission('reports');

        $db       = Database::getInstance();
        $year     = (int)($_GET['year']     ?? date('Y'));
        $barangay = $this->resolveBarangay($_GET['barangay'] ?? '');
        $program  = $_GET['program'] ?? '';

        // Build WHERE for dispensing_records
        $drWhere  = "b.deleted_at IS NULL AND YEAR(dr.date_dispensed) = ?";
        $drParams = [$year];
        if ($barangay) { $drWhere .= " AND b.barangay = ?"; $drParams[] = $barangay; }
        if ($program)  { $drWhere .= " AND dr.program = ?"; $drParams[] = $program; }

        // MNP/LNS conditions
        $mnsWhere  = "b.deleted_at IS NULL AND YEAR(x.date_given) = ?";
        $mnsParams = [$year];
        if ($barangay) { $mnsWhere .= " AND b.barangay = ?"; $mnsParams[] = $barangay; }

        $includeMns = !$program || $program === 'MNS';

        // Summary by supplement type
        $sql = "SELECT program, supplement_type,
                       COUNT(*) AS records,
                       COUNT(DISTINCT beneficiary_id) AS beneficiaries
                FROM (
                    SELECT dr.program, dr.supplement_type, dr.beneficiary_id
                    FROM dispensing_records dr
                    JOIN beneficiaries b ON b.id = dr.beneficiary_id
                    WHERE $drWhere";

        if ($includeMns) {
            $sql .= "
                    UNION ALL
                    SELECT 'MNS', 'MNP (Micronutrient Powder)', x.beneficiary_id
                    FROM mnp_records x JOIN beneficiaries b ON b.id = x.beneficiary_id
                    WHERE $mnsWhere
                    UNION ALL
                    SELECT 'MNS', 'LNS-SQ (Lipid-based Nutrient Supplement)', x.beneficiary_id
                    FROM lns_sq_records x JOIN beneficiaries b ON b.id = x.beneficiary_id
                    WHERE $mnsWhere";
            $allParams = array_merge($drParams, $mnsParams, $mnsParams);
        } else {
            $allParams = $drParams;
        }

        $sql .= ") t GROUP BY program, supplement_type ORDER BY program, records DESC";
        $stmt = $db->prepare($sql);
        $stmt->execute($allParams);
        $summary = $stmt->fetchAll();

        // Barangay coverage per supplement
        $sql2 = "SELECT supplement_type, COUNT(DISTINCT b.barangay) AS barangays
                 FROM dispensing_records dr
                 JOIN beneficiaries b ON b.id = dr.beneficiary_id
                 WHERE $drWhere GROUP BY supplement_type";
        $stmt2 = $db->prepare($sql2);
        $stmt2->execute($drParams);
        $coverage = [];
        foreach ($stmt2->fetchAll() as $r) {
            $coverage[$r['supplement_type']] = $r['barangays'];
        }

        $barangays = (new Beneficiary())->getAllBarangays();

        $this->view('reports/dispensing', compact('summary', 'coverage', 'year', 'barangay', 'program', 'barangays'));
    }

    public function exportEopt(): void
    {
        $this->requireAuth();
        $this->requirePermission('reports');
        ini_set('memory_limit', '512M');

        if (!class_exists('\PhpOffice\PhpSpreadsheet\IOFactory')) {
            Session::flash('error', 'PhpSpreadsheet is not available.');
            $this->redirect('/reports/opt');
        }

        $tpl = BASE_PATH . '/storage/templates/eopt_slim.xlsx';
        if (!file_exists($tpl)) {
            Session::flash('error', 'eOPT template file not found. Please upload it to storage/templates/.');
            $this->redirect('/reports/opt');
        }

        $year     = (int)($_GET['year']     ?? date('Y'));
        $period   = $_GET['period']          ?? '';
        $barangay = $this->resolveBarangay($_GET['barangay'] ?? '');

        try {
            $export = new EoptExport($year, $period, $barangay);
            $tmp    = $export->generate();
        } catch (\Throwable $e) {
            Session::flash('error', 'eOPT export failed: ' . $e->getMessage());
            $this->redirect('/reports/opt');
        }

        $suffix   = $year . ($period ? '_' . $period : '') . ($barangay ? '_' . preg_replace('/[^A-Za-z0-9]/', '_', $barangay) : '');
        $filename = 'eOPT_' . $suffix . '.xlsx';

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Cache-Control: max-age=0');
        header('Content-Length: ' . filesize($tmp));

        readfile($tmp);
        unlink($tmp);
        exit;
    }

    public function exportEoptRegion6(): void
    {
        $this->requireAuth();
        $this->requirePermission('reports');
        ini_set('memory_limit', '512M');

        $tpl = BASE_PATH . '/storage/templates/eopt_region6.xltx';
        if (!file_exists($tpl)) {
            Session::flash('error', 'Region6 eOPT template not found. Please upload it to storage/templates/.');
            $this->redirect('/reports/opt');
        }

        $year     = (int)($_GET['year']     ?? date('Y'));
        $period   = $_GET['period']          ?? '';
        $barangay = $this->resolveBarangay($_GET['barangay'] ?? '');

        try {
            $export = new EoptRegion6Export($year, $period, $barangay);
            $tmp    = $export->generate();
        } catch (\Throwable $e) {
            Session::flash('error', 'Region6 eOPT export failed: ' . $e->getMessage());
            $this->redirect('/reports/opt');
        }

        $suffix   = $year . ($period ? '_' . $period : '') . ($barangay ? '_' . preg_replace('/[^A-Za-z0-9]/', '_', $barangay) : '');
        $filename = 'eOPT_Region6_' . $suffix . '.xlsx';

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Cache-Control: max-age=0');
        header('Content-Length: ' . filesize($tmp));

        readfile($tmp);
        unlink($tmp);
        exit;
    }

    public function export(): void
    {
        $this->requireAuth();
        $this->requirePermission('reports');

        $type     = $_GET['type']    ?? 'opt';
        $format   = $_GET['format']  ?? 'csv';
        $year     = (int)($_GET['year'] ?? date('Y'));
        $period   = $_GET['period']   ?? '';
        $barangay = $this->resolveBarangay($_GET['barangay'] ?? '');
        $source   = $_GET['source']   ?? '';
        $dateFrom = $_GET['date_from'] ?? '';
        $dateTo   = $_GET['date_to']   ?? '';

        // Monthly MNS log has its own export handler
        if ($type === 'mns_monthly') {
            $this->exportMonthlyExcel($year, $barangay, (int)($_GET['month'] ?? 0));
            return;
        }

        $rows     = $this->getReportData($type, $year, $period, $barangay, $source, $dateFrom, $dateTo);
        $headers  = $this->getCsvHeaders($type);
        $filenamePrefix = match($type) {
            'opt'       => 'OPT_OperationTimbang',
            'dsp'       => 'DSP_DietarySupplementation',
            'dsp_ready' => 'DSP_ReadyToDischarge',
            'mns_vita'  => 'MNS_VitaminA',
            'mns_mnp'   => 'MNS_MNP',
            'mns_lns'   => 'MNS_LNSSQ',
            default     => strtoupper($type),
        };
        $filename = $filenamePrefix . "_report_{$year}";

        if ($format === 'excel') {
            $this->exportExcel($rows, $headers, $type, $filename);
            return;
        }

        if ($format === 'pdf') {
            $this->exportPdf($rows, $headers, $type, $filename, $year, $period, $barangay);
            return;
        }

        // Default: CSV
        header('Content-Type: text/csv; charset=utf-8');
        header("Content-Disposition: attachment; filename=\"{$filename}.csv\"");
        header('Cache-Control: no-cache, no-store, must-revalidate');
        $out = fopen('php://output', 'w');
        fputcsv($out, $headers);
        foreach ($rows as $row) {
            fputcsv($out, $this->mapRowForCsv($row, $type));
        }
        fclose($out);
        exit;
    }

    private function exportExcel(array $rows, array $headers, string $type, string $filename): void
    {
        if (!class_exists('\PhpOffice\PhpSpreadsheet\Spreadsheet')) {
            Session::flash('error', 'PhpSpreadsheet is not available.');
            $this->redirect('/reports');
        }

        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet       = $spreadsheet->getActiveSheet();
        $sheet->setTitle(strtoupper($type));

        $colCount = count($headers);
        $lastCol  = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colCount);

        // Header row styling
        foreach ($headers as $col => $header) {
            $colLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($col + 1);
            $cell      = $colLetter . '1';
            $sheet->setCellValue($cell, $header);
            $style = $sheet->getStyle($cell);
            $style->getFont()->setBold(true)->setSize(10)->getColor()->setRGB('FFFFFF');
            $style->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('1E40AF');
            $style->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER)->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER)->setWrapText(true);
            $style->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN)->getColor()->setRGB('FFFFFF');
        }
        $sheet->getRowDimension(1)->setRowHeight(28);

        // Data rows
        foreach ($rows as $rowIdx => $row) {
            $excelRow = $rowIdx + 2;
            $rowData  = $this->mapRowForExcel($row, $type);
            $isEven   = $rowIdx % 2 === 0;

            foreach ($rowData as $colIdx => $value) {
                $colLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colIdx + 1);
                $cell      = $colLetter . $excelRow;
                $sheet->setCellValue($cell, $value);
                $style = $sheet->getStyle($cell);
                $style->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB($isEven ? 'F0F4FF' : 'FFFFFF');
                $style->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN)->getColor()->setRGB('D1D5DB');
                $style->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
            }
            $sheet->getRowDimension($excelRow)->setRowHeight(18);
        }

        // Auto-size columns
        foreach (range(1, $colCount) as $col) {
            $sheet->getColumnDimensionByColumn($col)->setAutoSize(true);
        }

        // Freeze header row
        $sheet->freezePane('A2');

        // Auto-filter
        $sheet->setAutoFilter("A1:{$lastCol}1");

        while (ob_get_level()) ob_end_clean();

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header("Content-Disposition: attachment; filename=\"{$filename}.xlsx\"");
        header('Cache-Control: max-age=0');

        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }

    private function formatDate(string $date): string
    {
        return $date ? date('F j, Y', strtotime($date)) : '';
    }

    private function mapRowForExcel(array $row, string $type): array
    {
        return match($type) {
            'opt' => [
                $row['barangay'], $row['last_name'], $row['first_name'],
                $this->formatDate($row['date_of_birth']),
                $row['sex'], $row['age_in_months'],
                $row['weight_kg'], $row['height_cm'] ?? '',
                $row['weight_for_age_zscore'] ?? '', $row['nutritional_status'],
                $row['height_for_age_zscore'] ?? '', $row['hfa_status'] ?? '',
                $row['wflh_zscore'] ?? '', $row['wflh_status'] ?? '',
                $row['muac_cm'] ?? '', $row['period'], $row['assessment_year'],
            ],
            'dsp' => [
                $row['barangay'], $row['last_name'], $row['first_name'],
                $this->formatDate($row['date_of_birth']),
                $this->formatDate($row['enrollment_date']),
                $row['intervention_type'] ?? '',
                $row['pre_weight_kg'] ?? '',
                $row['post_weight_kg'] ?? '',
                (isset($row['pre_weight_kg'], $row['post_weight_kg']) && $row['pre_weight_kg'] > 0 && $row['post_weight_kg'] > 0)
                    ? round($row['post_weight_kg'] - $row['pre_weight_kg'], 2) : '',
                $row['status'],
                $this->formatDate($row['end_date'] ?? ''),
                $row['cycle_year'],
            ],
            'dsp_ready' => [
                $row['barangay'], $row['last_name'], $row['first_name'],
                $this->formatDate($row['date_of_birth']),
                'Cycle ' . $row['cycle_number'],
                $row['intervention_type'] ?? '',
                $this->formatDate($row['enrollment_date']),
                $row['nutritional_status'],
                $row['wflh_status'] ?? 'Normal',
                $this->formatDate($row['assessment_date']),
            ],
            'mns_vita' => [
                $row['barangay'], $row['last_name'], $row['first_name'],
                $this->formatDate($row['date_of_birth']),
                $this->formatDate($row['distribution_date']),
                $row['round'], $row['year'], $row['dosage_iu'],
                $row['capsule_color'], $row['administered_by'] ?? '',
            ],
            'mns_mnp' => [
                $row['barangay'], $row['last_name'], $row['first_name'],
                $this->formatDate($row['date_of_birth']),
                $this->formatDate($row['date_given']),
                $row['year'], $row['age_group'],
                $row['completed_routine'] ? 'Yes' : 'No',
            ],
            'mns_lns' => [
                $row['barangay'], $row['last_name'], $row['first_name'],
                $this->formatDate($row['date_of_birth']),
                $this->formatDate($row['date_given']),
                $row['year'], $row['age_group'],
                $row['completed_routine'] ? 'Yes' : 'No',
            ],
            default => [],
        };
    }

    private function exportPdf(array $rows, array $headers, string $type, string $filename, int $year, string $period, string $barangay): void
    {
        ini_set('memory_limit', '1G');
        ini_set('max_execution_time', '180');
        if (!class_exists('\Dompdf\Dompdf')) {
            Session::flash('error', 'Dompdf is not available.');
            $this->redirect('/reports');
        }

        $typeLabel = match($type) {
            'opt'       => 'Operation Timbang Plus (OPT)',
            'dsp'       => 'Dietary Supplementation Program (DSP)',
            'dsp_ready' => 'DSP — Ready to Discharge',
            'mns_vita'  => 'Vitamin A Distribution',
            'mns_mnp'   => 'MNP (Micronutrient Powder)',
            'mns_lns'   => 'LNS-SQ (Lipid-based Nutrient Supplement)',
            default     => strtoupper($type),
        };
        $title = $typeLabel . ' Report — ' . $year . ($period ? " ($period)" : '') . ($barangay ? " — $barangay" : '');

        $html = '<html><head><style>
            body{font-family:DejaVu Sans,sans-serif;font-size:8px;}
            h2{font-size:11px;margin:0 0 4px;}
            p{font-size:7px;margin:0 0 4px;}
            table{width:100%;border-collapse:collapse;}
            th{background:#1d4ed8;color:#fff;padding:3px 4px;text-align:left;font-size:8px;}
            td{padding:2px 4px;border-bottom:1px solid #ccc;font-size:8px;}
        </style></head><body>';
        $html .= '<h2>' . htmlspecialchars($title) . '</h2>';
        $html .= '<p>Generated: ' . date('F j, Y H:i') . ' | Total: ' . count($rows) . ' records</p>';
        $html .= '<table><tr>';
        foreach ($headers as $h) {
            $html .= '<th>' . htmlspecialchars($h) . '</th>';
        }
        $html .= '</tr>';
        foreach ($rows as $row) {
            $html .= '<tr>';
            foreach ($this->mapRowForCsv($row, $type) as $cell) {
                $html .= '<td>' . htmlspecialchars((string)$cell) . '</td>';
            }
            $html .= '</tr>';
        }
        $html .= '</table></body></html>';

        // Clear any buffered output so PDF headers are sent cleanly
        while (ob_get_level()) ob_end_clean();

        $dompdf = new \Dompdf\Dompdf([
            'defaultPaperSize'        => 'legal',
            'defaultPaperOrientation' => 'landscape',
            'isHtml5ParserEnabled'    => true,
            'isRemoteEnabled'         => false,
        ]);
        $dompdf->loadHtml($html);
        $dompdf->render();
        $dompdf->stream($filename . '.pdf', ['Attachment' => true]);
        exit;
    }

    private function getReportData(string $type, int $year, string $period, string $barangay, string $source = '', string $dateFrom = '', string $dateTo = '', string $purok = '', string $status = ''): array
    {
        $db        = Database::getInstance();
        $bnsFilter = Beneficiary::BNS_SUBMITTED_FILTER;

        if ($type === 'opt') {
            if ($dateFrom && $dateTo) {
                $params = [$dateFrom, $dateTo]; $where = 'a.assessment_date BETWEEN ? AND ?';
            } else {
                $params = [$year]; $where = 'a.assessment_year = ?';
                if ($period) { $where .= ' AND a.period = ?'; $params[] = $period; }
            }
            if ($barangay) { $where .= ' AND b.barangay = ?';   $params[] = $barangay; }
            if ($purok)    { $where .= ' AND LOWER(b.purok_zone) = LOWER(?)'; $params[] = $purok; }
            if ($source)   { $where .= ' AND b.source = ?';     $params[] = $source; }
            $stmt = $db->prepare(
                "SELECT a.*, b.last_name, b.first_name, b.middle_name, b.barangay, b.sex, b.date_of_birth
                 FROM assessments a JOIN beneficiaries b ON b.id = a.beneficiary_id
                 WHERE b.deleted_at IS NULL AND b.validation_status = 'validated' AND $bnsFilter AND $where
                   AND a.id = (
                       SELECT id FROM assessments a2
                       WHERE a2.beneficiary_id = a.beneficiary_id
                         AND a2.assessment_year = a.assessment_year
                       ORDER BY a2.assessment_date DESC LIMIT 1
                   )
                 ORDER BY b.barangay, b.last_name"
            );
            $stmt->execute($params);
            return $stmt->fetchAll();
        }

        if ($type === 'dsp') {
            if ($dateFrom && $dateTo) {
                $params = [$dateFrom, $dateTo]; $where = 'pe.enrollment_date BETWEEN ? AND ?';
            } else {
                $params = [$year]; $where = 'pe.cycle_year = ?';
            }
            if ($barangay) { $where .= ' AND b.barangay = ?';   $params[] = $barangay; }
            if ($purok)    { $where .= ' AND LOWER(b.purok_zone) = LOWER(?)'; $params[] = $purok; }
            if ($source)   { $where .= ' AND b.source = ?';     $params[] = $source; }
            if (in_array($status, ['Active', 'Completed', 'Dropped'])) { $where .= ' AND pe.status = ?'; $params[] = $status; }
            $stmt = $db->prepare(
                "SELECT pe.*, b.last_name, b.first_name, b.barangay, b.date_of_birth
                 FROM program_enrollments pe JOIN beneficiaries b ON b.id = pe.beneficiary_id
                 WHERE pe.program = 'DSP' AND b.validation_status = 'validated' AND $bnsFilter AND $where ORDER BY b.barangay, b.last_name"
            );
            $stmt->execute($params);
            return $stmt->fetchAll();
        }

        if ($type === 'dsp_ready') {
            $params = []; $where = '';
            if ($barangay) { $where = ' AND b.barangay = ?'; $params[] = $barangay; }
            $stmt = $db->prepare(
                "SELECT pe.*,
                        (SELECT COUNT(*) FROM program_enrollments pe2
                         WHERE pe2.beneficiary_id = pe.beneficiary_id AND pe2.program = 'DSP' AND pe2.id <= pe.id) AS cycle_number,
                        b.last_name, b.first_name, b.barangay, b.date_of_birth,
                        a.nutritional_status, a.wflh_status, a.assessment_date, a.weight_kg
                 FROM program_enrollments pe
                 JOIN beneficiaries b ON b.id = pe.beneficiary_id
                 JOIN assessments a ON a.id = (
                     SELECT id FROM assessments WHERE beneficiary_id = pe.beneficiary_id
                     ORDER BY assessment_date DESC LIMIT 1
                 )
                 WHERE pe.program = 'DSP' AND pe.status = 'Active'
                 AND b.validation_status = 'validated' AND $bnsFilter
                 AND a.nutritional_status NOT IN ('SUW', 'UW')
                 AND (a.wflh_status IS NULL OR a.wflh_status NOT IN ('SW', 'MW'))
                 $where
                 ORDER BY b.barangay, b.last_name"
            );
            $stmt->execute($params);
            return $stmt->fetchAll();
        }

        if ($type === 'mns_vita') {
            if ($dateFrom && $dateTo) {
                $params = [$dateFrom, $dateTo]; $where = 'v.distribution_date BETWEEN ? AND ?';
            } else {
                $params = [$year]; $where = 'v.year = ?';
                if ($period) { $where .= ' AND v.round = ?'; $params[] = $period; }
            }
            if ($barangay) { $where .= ' AND b.barangay = ?'; $params[] = $barangay; }
            if ($source)   { $where .= ' AND b.source = ?';   $params[] = $source; }
            $stmt = $db->prepare(
                "SELECT v.*, b.last_name, b.first_name, b.barangay, b.date_of_birth
                 FROM vitamin_a_records v JOIN beneficiaries b ON b.id = v.beneficiary_id
                 WHERE b.validation_status = 'validated' AND $bnsFilter AND $where ORDER BY b.barangay, b.last_name"
            );
            $stmt->execute($params);
            return $stmt->fetchAll();
        }

        if ($type === 'mns_mnp') {
            if ($dateFrom && $dateTo) {
                $params = [$dateFrom, $dateTo]; $where = 'm.date_given BETWEEN ? AND ?';
            } else {
                $params = [$year]; $where = 'm.year = ?';
            }
            if ($barangay) { $where .= ' AND b.barangay = ?'; $params[] = $barangay; }
            if ($source)   { $where .= ' AND b.source = ?';   $params[] = $source; }
            $stmt = $db->prepare(
                "SELECT m.*, b.last_name, b.first_name, b.barangay, b.date_of_birth
                 FROM mnp_records m JOIN beneficiaries b ON b.id = m.beneficiary_id
                 WHERE b.validation_status = 'validated' AND $bnsFilter AND $where ORDER BY b.barangay, b.last_name"
            );
            $stmt->execute($params);
            return $stmt->fetchAll();
        }

        if ($type === 'mns_lns') {
            if ($dateFrom && $dateTo) {
                $params = [$dateFrom, $dateTo]; $where = 'l.date_given BETWEEN ? AND ?';
            } else {
                $params = [$year]; $where = 'l.year = ?';
            }
            if ($barangay) { $where .= ' AND b.barangay = ?'; $params[] = $barangay; }
            if ($source)   { $where .= ' AND b.source = ?';   $params[] = $source; }
            $stmt = $db->prepare(
                "SELECT l.*, b.last_name, b.first_name, b.barangay, b.date_of_birth
                 FROM lns_sq_records l JOIN beneficiaries b ON b.id = l.beneficiary_id
                 WHERE b.validation_status = 'validated' AND $bnsFilter AND $where ORDER BY b.barangay, b.last_name"
            );
            $stmt->execute($params);
            return $stmt->fetchAll();
        }

        return [];
    }

    private function getCsvHeaders(string $type): array
    {
        return match($type) {
            'opt' => ['Barangay','Last Name','First Name','DOB','Sex','Age (mo)','Weight (kg)','Height (cm)','WFA Z-Score','WFA Status','HFA Z-Score','HFA Status','WFL/H Z-Score','WFL/H Status','MUAC (cm)','Period','Year'],
            'dsp' => ['Barangay','Last Name','First Name','DOB','Enrollment Date','Intervention Type','Pre-Weight (kg)','Post-Weight (kg)','Weight Gain (kg)','Status','End Date','Year'],
            'dsp_ready' => ['Barangay','Last Name','First Name','DOB','Cycle','Intervention','Enrollment Date','WFA Status','WFL/H Status','Last Assessment Date'],
            'mns_vita' => ['Barangay','Last Name','First Name','DOB','Distribution Date','Round','Year','Dosage (IU)','Capsule Color','Administered By'],
            'mns_mnp'  => ['Barangay','Last Name','First Name','DOB','Date Given','Year','Age Group','Routine Completed'],
            'mns_lns'  => ['Barangay','Last Name','First Name','DOB','Date Given','Year','Age Group','Routine Completed'],
            default => [],
        };
    }

    private function mapRowForCsv(array $row, string $type): array
    {
        return match($type) {
            'opt' => [$row['barangay'],$row['last_name'],$row['first_name'],$this->formatDate($row['date_of_birth']),$row['sex'],$row['age_in_months'],$row['weight_kg'],$row['height_cm']??'',$row['weight_for_age_zscore']??'',$row['nutritional_status'],$row['height_for_age_zscore']??'',$row['hfa_status']??'',$row['wflh_zscore']??'',$row['wflh_status']??'',$row['muac_cm']??'',$row['period'],$row['assessment_year']],
            'dsp' => [
                $row['barangay'], $row['last_name'], $row['first_name'],
                $this->formatDate($row['date_of_birth']),
                $this->formatDate($row['enrollment_date']),
                $row['intervention_type'] ?? '',
                $row['pre_weight_kg'] ?? '',
                $row['post_weight_kg'] ?? '',
                (isset($row['pre_weight_kg'], $row['post_weight_kg']) && $row['pre_weight_kg'] > 0 && $row['post_weight_kg'] > 0)
                    ? round($row['post_weight_kg'] - $row['pre_weight_kg'], 2) : '',
                $row['status'],
                $this->formatDate($row['end_date'] ?? ''),
                $row['cycle_year'],
            ],
            'dsp_ready' => [
                $row['barangay'], $row['last_name'], $row['first_name'],
                $this->formatDate($row['date_of_birth']),
                'Cycle ' . $row['cycle_number'],
                $row['intervention_type'] ?? '',
                $this->formatDate($row['enrollment_date']),
                $row['nutritional_status'],
                $row['wflh_status'] ?? 'Normal',
                $this->formatDate($row['assessment_date']),
            ],
            'mns_vita' => [$row['barangay'],$row['last_name'],$row['first_name'],$this->formatDate($row['date_of_birth']),$this->formatDate($row['distribution_date']),$row['round'],$row['year'],$row['dosage_iu'],$row['capsule_color'],$row['administered_by']??''],
            'mns_mnp'  => [$row['barangay'],$row['last_name'],$row['first_name'],$this->formatDate($row['date_of_birth']),$this->formatDate($row['date_given']),$row['year'],$row['age_group'],$row['completed_routine'] ? 'Yes' : 'No'],
            'mns_lns'  => [$row['barangay'],$row['last_name'],$row['first_name'],$this->formatDate($row['date_of_birth']),$this->formatDate($row['date_given']),$row['year'],$row['age_group'],$row['completed_routine'] ? 'Yes' : 'No'],
            default => [],
        };
    }

    private function exportMonthlyExcel(int $year, string $barangay, int $month = 0): void
    {
        if (!class_exists('\PhpOffice\PhpSpreadsheet\Spreadsheet')) {
            Session::flash('error', 'PhpSpreadsheet is not available.');
            $this->redirect('/reports');
        }

        $db         = Database::getInstance();
        $monthNames = ['','January','February','March','April','May','June','July','August','September','October','November','December'];
        $monthLabel = $month > 0 ? $monthNames[$month] . ' ' . $year : (string)$year;
        $monthPad   = $month > 0 ? str_pad($month, 2, '0', STR_PAD_LEFT) : null;

        $mWhere = 'm.year = ?'; $mParams = [$year];
        $lWhere = 'l.year = ?'; $lParams = [$year];
        if ($monthPad) {
            $mWhere .= " AND MONTH(m.date_given) = ?"; $mParams[] = $month;
            $lWhere .= " AND MONTH(l.date_given) = ?"; $lParams[] = $month;
        }
        if ($barangay) {
            $mWhere .= ' AND b.barangay = ?'; $mParams[] = $barangay;
            $lWhere .= ' AND b.barangay = ?'; $lParams[] = $barangay;
        }

        $stmt = $db->prepare(
            "SELECT m.*, b.last_name, b.first_name, b.barangay, b.date_of_birth
             FROM mnp_records m JOIN beneficiaries b ON b.id = m.beneficiary_id
             WHERE $mWhere ORDER BY m.date_given, b.last_name"
        );
        $stmt->execute($mParams);
        $mnpRecords = $stmt->fetchAll();

        $stmt = $db->prepare(
            "SELECT l.*, b.last_name, b.first_name, b.barangay, b.date_of_birth
             FROM lns_sq_records l JOIN beneficiaries b ON b.id = l.beneficiary_id
             WHERE $lWhere ORDER BY l.date_given, b.last_name"
        );
        $stmt->execute($lParams);
        $lnsRecords = $stmt->fetchAll();

        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $white = 'FFFFFF'; $gray = 'F0F4FF';

        $styleHeader = function($sheet, string $range, string $bgColor) use ($white) {
            $style = $sheet->getStyle($range);
            $style->getFont()->setBold(true)->setSize(10)->getColor()->setRGB($white);
            $style->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB($bgColor);
            $style->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER)->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
            $style->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN)->getColor()->setRGB($white);
        };

        $writeRows = function($sheet, array $records) use ($gray, $white) {
            foreach ($records as $idx => $r) {
                $row = $idx + 2;
                $sheet->setCellValue('A' . $row, $r['barangay']);
                $sheet->setCellValue('B' . $row, $r['last_name']);
                $sheet->setCellValue('C' . $row, $r['first_name']);
                $sheet->setCellValue('D' . $row, $this->formatDate($r['date_of_birth']));
                $sheet->setCellValue('E' . $row, $this->formatDate($r['date_given']));
                $sheet->setCellValue('F' . $row, $r['age_group']);
                $sheet->setCellValue('G' . $row, $r['completed_routine'] ? 'Yes' : 'No');
                $bg = $idx % 2 === 0 ? $gray : $white;
                $sheet->getStyle("A{$row}:G{$row}")->getFill()
                    ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB($bg);
                $sheet->getStyle("A{$row}:G{$row}")->getBorders()->getAllBorders()
                    ->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN)->getColor()->setRGB('D1D5DB');
                $sheet->getRowDimension($row)->setRowHeight(16);
            }
            foreach (range(1, 7) as $col) $sheet->getColumnDimensionByColumn($col)->setAutoSize(true);
            $sheet->setAutoFilter('A1:G1');
            $sheet->freezePane('A2');
        };

        $detailHeaders = ['Barangay', 'Last Name', 'First Name', 'DOB', 'Date Given', 'Age Group', 'Completed'];

        // ── Sheet 1: MNP ──
        $sheet1 = $spreadsheet->getActiveSheet()->setTitle('MNP');
        foreach ($detailHeaders as $i => $h) {
            $sheet1->setCellValue(\PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($i + 1) . '1', $h);
        }
        $styleHeader($sheet1, 'A1:G1', 'D97706');
        $sheet1->getRowDimension(1)->setRowHeight(20);
        $writeRows($sheet1, $mnpRecords);

        // ── Sheet 2: LNS-SQ ──
        $sheet2 = $spreadsheet->createSheet()->setTitle('LNS-SQ');
        foreach ($detailHeaders as $i => $h) {
            $sheet2->setCellValue(\PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($i + 1) . '1', $h);
        }
        $styleHeader($sheet2, 'A1:G1', '166534');
        $sheet2->getRowDimension(1)->setRowHeight(20);
        $writeRows($sheet2, $lnsRecords);

        $spreadsheet->setActiveSheetIndex(0);

        $filename = 'MNS_' . str_replace(' ', '_', $monthLabel) . ($barangay ? '_' . preg_replace('/[^A-Za-z0-9]/', '_', $barangay) : '');
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header("Content-Disposition: attachment; filename=\"{$filename}.xlsx\"");
        header('Cache-Control: max-age=0');
        (new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet))->save('php://output');
        exit;
    }
}
