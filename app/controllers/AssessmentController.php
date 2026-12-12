<?php

namespace App\Controllers;

use Core\Controller;
use Core\Session;
use Core\Database;
use App\Models\Assessment;
use App\Models\Beneficiary;
use App\Models\ProgramEnrollment;

class AssessmentController extends Controller
{
    private Assessment $model;

    public function __construct()
    {
        $this->model = new Assessment();
    }

    public function create(): void
    {
        $this->requireAuth();
        $this->requirePermission('assessments');

        $bid              = (int)($_GET['bid'] ?? $_POST['beneficiary_id'] ?? 0);
        $beneficiaryModel = new Beneficiary();
        $beneficiary      = $bid ? $beneficiaryModel->findById($bid) : null;

        if ($this->isPost()) {
            $this->validateCsrf();

            $bid         = (int)($_POST['beneficiary_id'] ?? 0);
            $beneficiary = $beneficiaryModel->findById($bid);

            if (!$beneficiary) {
                Session::flash('error', 'Beneficiary not found.');
                $this->redirect('/assessments/create');
                return;
            }

            $assessmentDate = trim($_POST['assessment_date'] ?? date('Y-m-d'));
            $ageMonths      = \DateHelper::ageInMonths($beneficiary['date_of_birth'], $assessmentDate);
            $period         = (int)date('n', strtotime($assessmentDate)) <= 6 ? 'January' : 'July';
            $year           = (int)date('Y', strtotime($assessmentDate));

            $weightKg = (float)($_POST['weight_kg'] ?? 0);
            if ($weightKg <= 0) {
                Session::flash('error', 'Weight is required.');
                $this->view('assessments/create', ['beneficiary' => $beneficiary]);
                return;
            }

            // Block duplicate assessment for same beneficiary/year (OPT is once a year)
            $dupStmt = Database::getInstance()->prepare(
                "SELECT assessment_date FROM assessments WHERE beneficiary_id = ? AND assessment_year = ?"
            );
            $dupStmt->execute([$bid, $year]);
            if ($dupStmt->fetch()) {
                Session::flash('error', "A <strong>$year</strong> assessment already exists for this beneficiary. Only one assessment per year is allowed.");
                $this->redirect("/assessments/create?beneficiary_id={$bid}");
            }

            $role             = strtolower(Session::get('user_role'));
            $needsValidation  = false;

            $assessmentId = $this->model->createWithZScore([
                'beneficiary_id'    => $bid,
                'assessment_date'   => $assessmentDate,
                'age_in_months'     => $ageMonths,
                'weight_kg'         => $weightKg,
                'height_cm'         => !empty($_POST['height_cm']) ? (float)$_POST['height_cm'] : null,
                'muac_cm'           => !empty($_POST['muac_cm'])   ? (float)$_POST['muac_cm']   : null,
                'sex'               => $beneficiary['sex'],
                'period'            => $period,
                'assessment_year'   => $year,
                'assessed_by'       => trim($_POST['assessed_by'] ?? ''),
                'remarks'           => trim($_POST['remarks'] ?? ''),
                'validation_status' => $needsValidation ? 'pending' : 'validated',
                'validated_by'      => $needsValidation ? null : Session::get('user_id'),
                'validated_at'      => $needsValidation ? null : date('Y-m-d H:i:s'),
                'created_by'        => Session::get('user_id'),
            ]);

            $saved = $this->model->findById($assessmentId);
            $parts = [sprintf('WFA: %s (Z=%s)', $saved['nutritional_status'], number_format($saved['weight_for_age_zscore'] ?? 0, 2))];
            if (!empty($saved['hfa_status']))  $parts[] = sprintf('HFA: %s (Z=%s)', $saved['hfa_status'],  number_format($saved['height_for_age_zscore'] ?? 0, 2));
            if (!empty($saved['wflh_status'])) $parts[] = sprintf('WFL/H: %s (Z=%s)', $saved['wflh_status'], number_format($saved['wflh_zscore'] ?? 0, 2));

            \ActivityLog::log('assessment_create', "Assessment recorded for beneficiary ID $bid ({$saved['nutritional_status']})");
            \ReportCache::invalidate(); // new data ï¿½ bust cached report results

            if ($needsValidation) {
                Session::flash('success', 'Assessment submitted and awaiting midwife validation. ' . implode(' | ', $parts));
            } else {
                $flashMsg = 'Assessment recorded. ' . implode(' | ', $parts);
                $enrollmentModel = new ProgramEnrollment();
                $autoEnrolled    = $enrollmentModel->autoEnrollDSP((int)$saved['id']);
                if ($autoEnrolled) {
                    $flashMsg .= ' — <strong class=”text-warning”>Child auto-enrolled in DSP.</strong>';
                } else {
                    $activeDsp = $enrollmentModel->getActiveDSPEnrollment($bid);
                    if ($activeDsp) {
                        $newWfa  = $saved['nutritional_status'] ?? '';
                        $newWflh = $saved['wflh_status'] ?? '';
                        if (!in_array($newWfa, ['SUW', 'UW']) && !in_array($newWflh, ['SW', 'MW'])) {
                            $flashMsg .= ' — <strong class=”text-success”>This child\'s nutritional status is now Normal. '
                                . 'Consider discharging them from DSP.</strong>';
                        }
                    }
                }
                Session::flash('success', $flashMsg);
            }
            $this->redirect("/beneficiaries/{$bid}");
        }

        $lastAssessment     = null;
        $existingThisPeriod = null;
        if ($beneficiary) {
            $db    = Database::getInstance();
            $stmt  = $db->prepare("SELECT * FROM assessments WHERE beneficiary_id = ? ORDER BY assessment_date DESC LIMIT 1");
            $stmt->execute([$bid]);
            $lastAssessment = $stmt->fetch() ?: null;

            $stmt2     = $db->prepare("SELECT assessment_date FROM assessments WHERE beneficiary_id = ? AND assessment_year = ?");
            $stmt2->execute([$bid, (int)date('Y')]);
            $existingThisPeriod = $stmt2->fetch() ?: null;
        }

        $allBeneficiaries = $beneficiary ? [] : $beneficiaryModel->search('', '', 1, 99999)['rows'];

        $alreadyAssessedIds = [];
        if (!$beneficiary) {
            $stmt3 = Database::getInstance()->prepare(
                "SELECT DISTINCT beneficiary_id FROM assessments WHERE assessment_year = ?"
            );
            $stmt3->execute([(int)date('Y')]);
            $alreadyAssessedIds = array_fill_keys(array_column($stmt3->fetchAll(), 'beneficiary_id'), true);
            $allBeneficiaries = array_values(array_filter($allBeneficiaries, fn($b) => !isset($alreadyAssessedIds[$b['id']])));
        }

        $this->view('assessments/create', [
            'beneficiary'        => $beneficiary,
            'allBeneficiaries'   => $allBeneficiaries,
            'alreadyAssessedIds' => $alreadyAssessedIds,
            'lastAssessment'     => $lastAssessment,
            'existingThisPeriod' => $existingThisPeriod,
        ]);
    }

    public function delete(string $id): void
    {
        $this->requireAuth();
        $this->requirePermission('assessments');
        if (!$this->isPost()) { $this->redirect('/beneficiaries'); }
        $this->validateCsrf();

        $assessment = $this->model->findById((int)$id);
        if (!$assessment) {
            $this->redirect('/beneficiaries');
        }

        $bid = $assessment['beneficiary_id'];
        $this->model->delete((int)$id);
        \ActivityLog::log('assessment_delete', "Deleted assessment ID $id for beneficiary ID $bid");
        Session::flash('success', 'Assessment deleted.');
        $this->redirect("/beneficiaries/{$bid}");
    }
}
