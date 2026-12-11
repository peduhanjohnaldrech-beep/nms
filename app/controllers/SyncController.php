<?php
namespace App\Controllers;

use Core\ApiController;
use Core\Database;
use App\Models\Assessment;
use App\Models\Beneficiary;

/**
 * Offline sync endpoints for the Flutter mobile app.
 *
 * GET  /api/sync/pull  — Download all data for offline use
 * POST /api/sync/push  — Upload records created offline
 */
class SyncController extends ApiController
{
    /**
     * GET /api/sync/pull
     * Returns all data needed for offline work.
     * Query: ?since=2024-01-01T00:00:00 (optional, for incremental sync)
     */
    public function pull(): void
    {
        $this->requireApiAuth();

        $since    = $_GET['since'] ?? null;
        $barangay = ($this->isBhw() || $this->isBns()) ? $this->userBarangay() : ($_GET['barangay'] ?? null);

        $db = Database::getInstance();

        // --- Beneficiaries ---
        $bWhere  = ['b.deleted_at IS NULL'];
        $bParams = [];
        if ($barangay) {
            $bWhere[]  = 'b.barangay = ?';
            $bParams[] = $barangay;
        }
        if ($since) {
            $bWhere[]  = 'b.updated_at > ?';
            $bParams[] = $since;
        }
        $bClause = implode(' AND ', $bWhere);
        $stmt = $db->prepare("SELECT * FROM beneficiaries b WHERE $bClause ORDER BY b.id");
        $stmt->execute($bParams);
        $beneficiaries = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        // Collect beneficiary IDs for assessment filtering
        $beneIds = array_column($beneficiaries, 'id');

        // --- Assessments ---
        // Pull assessments for recently-updated beneficiaries OR assessments
        // updated since last sync (covers validation status changes).
        $assessments = [];
        if ($since) {
            $aWhere  = [];
            $aParams = [];
            if ($beneIds) {
                $placeholders = implode(',', array_fill(0, count($beneIds), '?'));
                $aWhere[]  = "a.beneficiary_id IN ($placeholders)";
                $aParams   = array_merge($aParams, $beneIds);
            }
            $aWhere[]  = '(a.created_at > ? OR a.validated_at > ?)';
            $aParams[] = $since;
            $aParams[] = $since;
            $aClause   = implode(' OR ', $aWhere);
            $stmt = $db->prepare("SELECT * FROM assessments a WHERE ($aClause) ORDER BY a.id");
            $stmt->execute($aParams);
            $assessments = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        } elseif ($beneIds) {
            $placeholders = implode(',', array_fill(0, count($beneIds), '?'));
            $stmt = $db->prepare("SELECT * FROM assessments a WHERE a.beneficiary_id IN ($placeholders) ORDER BY a.id");
            $stmt->execute($beneIds);
            $assessments = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        }

        // --- Programs (static reference data) ---
        $programs = [];
        try {
            $stmt = $db->prepare("SELECT id, name, code, description FROM programs ORDER BY name");
            $stmt->execute();
            $programs = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        } catch (\Throwable $e) {
            // programs table may not exist yet — return empty list
        }

        // --- Barangay list ---
        $stmt = $db->prepare("SELECT DISTINCT barangay FROM beneficiaries WHERE deleted_at IS NULL ORDER BY barangay");
        $stmt->execute();
        $barangays = array_column($stmt->fetchAll(\PDO::FETCH_ASSOC), 'barangay');

        $this->success([
            'synced_at'     => date('Y-m-d H:i:s'),
            'beneficiaries' => $beneficiaries,
            'assessments'   => $assessments,
            'programs'      => $programs,
            'barangays'     => $barangays,
        ]);
    }

    /**
     * POST /api/sync/push
     * Upload records created offline.
     *
     * Body:
     * {
     *   "beneficiaries": [ { ...fields, "local_id": "uuid" }, ... ],
     *   "assessments":   [ { ...fields, "local_id": "uuid", "local_beneficiary_id": "uuid" }, ... ]
     * }
     *
     * Returns mapping of local_id → server_id for client to update its local DB.
     */
    public function push(): void
    {
        $this->requireApiAuth();
        $this->requireRole(['encoder', 'nutritionist', 'bhw', 'bns', 'midwife']);

        $body        = $this->body();
        $newBeneficiaries = $body['beneficiaries'] ?? [];
        $newAssessments   = $body['assessments'] ?? [];

        $db = Database::getInstance();
        $db->beginTransaction();

        $idMap   = [];   // local_id => server_id (beneficiaries)
        $results = ['created' => [], 'failed' => [], 'conflicts' => []];

        // --- Process new beneficiaries ---
        foreach ($newBeneficiaries as $item) {
            $localId = $item['local_id'] ?? null;
            try {
                // Idempotency: if this local_id was already pushed, return the existing server id
                if ($localId) {
                    $chk = $db->prepare('SELECT id FROM beneficiaries WHERE local_id = ? LIMIT 1');
                    $chk->execute([$localId]);
                    $existingId = $chk->fetchColumn();
                    if ($existingId) {
                        $idMap[$localId] = (int)$existingId;
                        $results['created'][] = ['type' => 'beneficiary', 'local_id' => $localId, 'server_id' => (int)$existingId];
                        continue;
                    }
                }

                // Block beneficiaries over 59 months old
                $dob = $item['date_of_birth'] ?? null;
                if ($dob) {
                    $dobDate     = new \DateTime($dob);
                    $now         = new \DateTime();
                    $ageInMonths = ($now->format('Y') - $dobDate->format('Y')) * 12 + ($now->format('n') - $dobDate->format('n'));
                    if ($ageInMonths > 59) {
                        $results['failed'][] = ['type' => 'beneficiary', 'local_id' => $localId, 'error' => 'Beneficiary is over 59 months old'];
                        continue;
                    }
                }

                $model = new Beneficiary();

                // BHW/BNS barangay restriction
                $barangay = $item['barangay'] ?? null;
                if ($this->isBhw() || $this->isBns()) $barangay = $this->userBarangay();

                $serverId = $model->insert([
                    'local_id'                 => $localId,
                    'last_name'                => trim($item['last_name'] ?? ''),
                    'first_name'               => trim($item['first_name'] ?? ''),
                    'middle_name'              => $item['middle_name'] ?? null,
                    'suffix'                   => $item['suffix'] ?? null,
                    'date_of_birth'            => $item['date_of_birth'] ?? null,
                    'sex'                      => $item['sex'] ?? null,
                    'place_of_birth'           => $item['place_of_birth'] ?? null,
                    'barangay'                 => $barangay,
                    'purok_zone'               => $item['purok_zone'] ?? null,
                    'household_no'             => $item['household_no'] ?? null,
                    'mother_name'              => $item['mother_name'] ?? null,
                    'father_name'              => $item['father_name'] ?? null,
                    'guardian_name'            => $item['guardian_name'] ?? null,
                    'contact_number'           => $item['contact_number'] ?? null,
                    'income_classification'    => $item['income_classification'] ?? null,
                    'philhealth_status'        => $item['philhealth_status'] ?? null,
                    'is_4ps_member'            => (int)($item['is_4ps_member'] ?? 0),
                    'is_pwd_household'         => (int)($item['is_pwd_household'] ?? 0),
                    'is_indigenous_people'     => (int)($item['is_indigenous_people'] ?? 0),
                    'source'                   => 'Mobile',
                    'validation_status'        => $this->isFieldWorker() ? 'pending' : 'validated',
                    'created_by'               => $this->userId(),
                ]);

                if ($localId) $idMap[$localId] = $serverId;
                $results['created'][] = ['type' => 'beneficiary', 'local_id' => $localId, 'server_id' => $serverId];
            } catch (\Throwable $e) {
                error_log('[SyncController::push] beneficiary local_id=' . $localId . ' — ' . $e->getMessage());
                $results['failed'][] = ['type' => 'beneficiary', 'local_id' => $localId, 'error' => $e->getMessage()];
            }
        }

        // --- Process new assessments ---
        foreach ($newAssessments as $item) {
            $localId = $item['local_id'] ?? null;
            try {
                // Idempotency: if this local_id was already pushed, return the existing server id
                if ($localId) {
                    $chk = $db->prepare('SELECT id FROM assessments WHERE local_id = ? LIMIT 1');
                    $chk->execute([$localId]);
                    $existingId = $chk->fetchColumn();
                    if ($existingId) {
                        $results['created'][] = ['type' => 'assessment', 'local_id' => $localId, 'server_id' => (int)$existingId];
                        continue;
                    }
                }

                // Resolve beneficiary_id: may be a local_id that was just created
                $beneficiaryId = $item['beneficiary_id'] ?? null;
                $localBeneId   = $item['local_beneficiary_id'] ?? null;
                if ($localBeneId && isset($idMap[$localBeneId])) {
                    $beneficiaryId = $idMap[$localBeneId];
                }

                if (!$beneficiaryId) {
                    throw new \RuntimeException('beneficiary_id could not be resolved');
                }

                // Conflict: an assessment already exists for this beneficiary/period/year
                $dupChk = $db->prepare('SELECT id FROM assessments WHERE beneficiary_id = ? AND period = ? AND assessment_year = ? LIMIT 1');
                $dupChk->execute([$beneficiaryId, $item['period'] ?? 'January', (int)($item['assessment_year'] ?? date('Y'))]);
                $dupId = $dupChk->fetchColumn();
                if ($dupId) {
                    // Still mark as synced (map to existing record) so it won't retry endlessly
                    $results['created'][]   = ['type' => 'assessment', 'local_id' => $localId, 'server_id' => (int)$dupId];
                    $results['conflicts'][] = ['type' => 'assessment', 'local_id' => $localId, 'server_id' => (int)$dupId,
                                               'reason' => 'A ' . ($item['assessment_year'] ?? date('Y')) . ' assessment already exists for this child.'];
                    continue;
                }

                // Verify beneficiary exists and get sex + dob for z-score calc
                $stmt = $db->prepare('SELECT barangay, sex, date_of_birth, validation_status FROM beneficiaries WHERE id = ? AND deleted_at IS NULL');
                $stmt->execute([$beneficiaryId]);
                $bene = $stmt->fetch(\PDO::FETCH_ASSOC);
                if (!$bene) throw new \RuntimeException('Beneficiary not found');
                if ($this->isBhw() && $bene['barangay'] !== $this->userBarangay())
                    throw new \RuntimeException('Access denied');

                $assessDate  = $item['assessment_date'] ?? date('Y-m-d');
                $ageInMonths = isset($item['age_in_months'])
                    ? (int)$item['age_in_months']
                    : \DateHelper::ageInMonths($bene['date_of_birth'], $assessDate);

                $model    = new Assessment();
                $serverId = $model->createWithZScore([
                    'local_id'          => $localId,
                    'beneficiary_id'    => (int)$beneficiaryId,
                    'sex'               => $item['sex'] ?? $bene['sex'],
                    'age_in_months'     => $ageInMonths,
                    'assessment_date'   => $assessDate,
                    'weight_kg'         => (float)($item['weight_kg'] ?? 0),
                    'height_cm'         => isset($item['height_cm']) ? (float)$item['height_cm'] : null,
                    'muac_cm'           => isset($item['muac_cm']) ? (float)$item['muac_cm'] : null,
                    'period'            => $item['period'] ?? 'January',
                    'assessment_year'   => (int)($item['assessment_year'] ?? date('Y')),
                    'assessed_by'       => $item['assessed_by'] ?? $this->apiUser['full_name'],
                    'remarks'           => $item['remarks'] ?? null,
                    'created_by'        => $this->userId(),
                    'validation_status' => $this->isFieldWorker() ? 'pending' : 'validated',
                    'validated_by'      => $this->isFieldWorker() ? null : $this->userId(),
                    'validated_at'      => $this->isFieldWorker() ? null : date('Y-m-d H:i:s'),
                    'check_outliers'    => false,
                ]);

                $results['created'][] = ['type' => 'assessment', 'local_id' => $localId, 'server_id' => $serverId];
            } catch (\Throwable $e) {
                error_log('[SyncController::push] assessment local_id=' . $localId . ' — ' . $e->getMessage());
                $results['failed'][] = ['type' => 'assessment', 'local_id' => $localId, 'error' => $e->getMessage()];
            }
        }

        $db->commit();

        // Auto-backup: silently creates a daily backup in database/backups/
        try { \BackupScheduler::maybeBackup(); } catch (\Throwable $_) {}

        $created_b = count(array_filter($results['created'], fn($r) => $r['type'] === 'beneficiary'));
        $created_a = count(array_filter($results['created'], fn($r) => $r['type'] === 'assessment'));
        if ($created_b > 0 || $created_a > 0) {
            $this->logActivity('sync_push', "Synced $created_b beneficiar" . ($created_b === 1 ? 'y' : 'ies') . ", $created_a assessment" . ($created_a === 1 ? '' : 's'));
        }

        $this->success([
            'id_map'  => (object)$idMap,   // always encode as {} even when empty
            'results' => $results,
        ], 'Sync complete');
    }
}
