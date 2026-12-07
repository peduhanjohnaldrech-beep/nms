<?php
namespace App\Controllers;

use Core\ApiController;
use Core\Database;

class DispensingApiController extends ApiController
{
    public function index(): void
    {
        $this->requireApiAuth(); $user = $this->apiUser;
        $db   = Database::getInstance();

        $year    = (int)($_GET['year']    ?? date('Y'));
        $program = $_GET['program']       ?? '';
        $role    = strtolower($user['role'] ?? '');
        $brgy    = in_array($role, ['bhw','encoder']) ? ($user['barangay'] ?? null) : ($_GET['barangay'] ?? null);

        $where  = ['b.deleted_at IS NULL', 'YEAR(d.date_dispensed) = ?'];
        $params = [$year];
        if ($program) { $where[] = 'd.program = ?'; $params[] = $program; }
        if ($brgy)    { $where[] = 'b.barangay = ?'; $params[] = $brgy; }

        try {
            $stmt = $db->prepare(
                "SELECT d.*, b.last_name, b.first_name, b.barangay
                 FROM dispensing_records d
                 JOIN beneficiaries b ON b.id = d.beneficiary_id
                 WHERE " . implode(' AND ', $where) . "
                 ORDER BY d.date_dispensed DESC
                 LIMIT 200"
            );
            $stmt->execute($params);
            $records = $stmt->fetchAll();
            $this->success(['records' => $records, 'year' => $year]);
        } catch (\Throwable $e) {
            $this->success(['records' => [], 'year' => $year, 'note' => $e->getMessage()]);
        }
    }

    public function store(): void
    {
        $this->requireApiAuth(); $user = $this->apiUser;
        $body = $this->body();
        $db   = Database::getInstance();

        $required = ['beneficiary_id', 'program', 'supplement_type', 'date_dispensed'];
        foreach ($required as $f) {
            if (empty($body[$f])) {
                $this->error("$f is required", 422);
                return;
            }
        }

        try {
            $stmt = $db->prepare(
                "INSERT INTO dispensing_records
                    (beneficiary_id, program, supplement_type, quantity, unit, date_dispensed, notes, dispensed_by)
                 VALUES (?,?,?,?,?,?,?,?)"
            );
            $stmt->execute([
                $body['beneficiary_id'],
                $body['program'],
                $body['supplement_type'],
                $body['quantity']      ?? 1,
                $body['unit']          ?? 'piece(s)',
                $body['date_dispensed'],
                $body['notes']         ?? null,
                $user['user_id']       ?? null,
            ]);
            $id = $db->lastInsertId();
            $this->json(['success' => true, 'message' => 'Dispensing record saved', 'data' => ['id' => $id]], 201);
        } catch (\Throwable $e) {
            $this->error('Failed to save: ' . $e->getMessage(), 500);
        }
    }

    public function update(int $id): void
    {
        $this->requireApiAuth();
        $this->requirePermission('dispensing');
        $body = $this->body();
        $db   = Database::getInstance();

        $stmt = $db->prepare('SELECT id FROM dispensing_records WHERE id = ? LIMIT 1');
        $stmt->execute([$id]);
        if (!$stmt->fetch()) $this->error('Record not found', 404);

        $db->prepare(
            "UPDATE dispensing_records SET supplement_type=?, quantity=?, unit=?, date_dispensed=?, notes=? WHERE id=?"
        )->execute([
            $body['supplement_type'] ?? '',
            $body['quantity']        ?? 1,
            $body['unit']            ?? 'piece(s)',
            $body['date_dispensed']  ?? date('Y-m-d'),
            $body['notes']           ?? null,
            $id,
        ]);
        $this->success([], 'Dispensing record updated');
    }

    public function delete(int $id): void
    {
        $this->requireApiAuth();
        $this->requirePermission('dispensing');
        $db = Database::getInstance();

        $stmt = $db->prepare('SELECT id FROM dispensing_records WHERE id = ? LIMIT 1');
        $stmt->execute([$id]);
        if (!$stmt->fetch()) $this->error('Record not found', 404);

        $db->prepare('DELETE FROM dispensing_records WHERE id = ?')->execute([$id]);
        $this->success([], 'Dispensing record deleted');
    }

    public function export(): void
    {
        $this->requireApiAuth(); $user = $this->apiUser;
        $db   = Database::getInstance();

        $year    = (int)($_GET['year']    ?? date('Y'));
        $program = $_GET['program']       ?? '';
        $role    = strtolower($user['role'] ?? '');
        $brgy    = in_array($role, ['bhw','bns']) ? ($user['barangay'] ?? null) : ($_GET['barangay'] ?? null);
        $format  = $_GET['format']        ?? 'csv';

        $where  = ['b.deleted_at IS NULL', 'YEAR(d.date_dispensed) = ?'];
        $params = [$year];
        if ($program) { $where[] = 'd.program = ?'; $params[] = $program; }
        if ($brgy)    { $where[] = 'b.barangay = ?'; $params[] = $brgy; }

        $stmt = $db->prepare(
            "SELECT b.barangay, b.last_name, b.first_name, b.date_of_birth,
                    d.program, d.supplement_type, d.quantity, d.unit, d.date_dispensed, d.notes
             FROM dispensing_records d
             JOIN beneficiaries b ON b.id = d.beneficiary_id
             WHERE " . implode(' AND ', $where) . "
             ORDER BY d.date_dispensed DESC"
        );
        $stmt->execute($params);
        $rows    = $stmt->fetchAll();
        $headers = ['Barangay','Last Name','First Name','DOB','Program','Supplement/Medicine','Quantity','Unit','Date Dispensed','Notes'];
        $filename = 'Dispensing_' . $year . ($program ? "_$program" : '') . ($brgy ? '_' . preg_replace('/[^A-Za-z0-9]/', '_', $brgy) : '');

        if ($format === 'excel' && class_exists('\PhpOffice\PhpSpreadsheet\Spreadsheet')) {
            $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet()->setTitle('Dispensing');
            foreach ($headers as $i => $h) {
                $col = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($i + 1);
                $sheet->setCellValue($col . '1', $h);
                $sheet->getStyle($col . '1')->getFont()->setBold(true);
            }
            foreach ($rows as $ri => $row) {
                $data = [$row['barangay'],$row['last_name'],$row['first_name'],$row['date_of_birth'],$row['program'],$row['supplement_type'],$row['quantity'],$row['unit'],$row['date_dispensed'],$row['notes']];
                foreach ($data as $ci => $val) {
                    $col = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($ci + 1);
                    $sheet->setCellValue($col . ($ri + 2), $val);
                }
            }
            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header("Content-Disposition: attachment; filename=\"{$filename}.xlsx\"");
            header('Cache-Control: max-age=0');
            (new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet))->save('php://output');
            exit;
        }

        header('Content-Type: text/csv; charset=utf-8');
        header("Content-Disposition: attachment; filename=\"{$filename}.csv\"");
        header('Cache-Control: no-cache');
        $out = fopen('php://output', 'w');
        fprintf($out, chr(0xEF).chr(0xBB).chr(0xBF));
        fputcsv($out, $headers);
        foreach ($rows as $row) {
            fputcsv($out, [$row['barangay'],$row['last_name'],$row['first_name'],$row['date_of_birth'],$row['program'],$row['supplement_type'],$row['quantity'],$row['unit'],$row['date_dispensed'],$row['notes']]);
        }
        fclose($out);
        exit;
    }
}
