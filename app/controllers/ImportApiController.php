<?php
namespace App\Controllers;

use Core\ApiController;
use App\Models\Import;

class ImportApiController extends ApiController
{
    public function upload(): void
    {
        $this->requireApiAuth();

        // Admin always has access; others need the 'import' permission
        $role = strtolower($this->apiUser['role'] ?? '');
        if ($role !== 'admin') {
            $perms = json_decode($this->apiUser['permissions'] ?? '[]', true) ?? [];
            if (!in_array('import', $perms)) {
                $this->error('You do not have permission to import data.', 403);
            }
        }

        if (empty($_FILES['excel_file']['name'])) {
            $this->error('No file uploaded.', 400);
        }

        $file = $_FILES['excel_file'];
        $ext  = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

        if (!in_array($ext, ['xlsx', 'xls'])) {
            $this->error('Only .xlsx and .xls files are accepted.', 422);
        }

        if ($file['error'] !== UPLOAD_ERR_OK) {
            $this->error('File upload failed. Code: ' . $file['error'], 400);
        }

        $filename = 'import_mobile_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
        $filepath = UPLOAD_PATH . '/' . $filename;

        if (!move_uploaded_file($file['tmp_name'], $filepath)) {
            $this->error('Failed to save uploaded file.', 500);
        }

        $model  = new Import();
        $result = $model->processExcel($filepath);

        if (!empty($result['errors'])) {
            @unlink($filepath);
            $this->error(implode('; ', $result['errors']), 422);
        }

        $total   = count($result['rows']);
        $valid   = array_values(array_filter($result['rows'], fn($r) => $r['error'] === null));
        $skipped = $total - count($valid);

        try {
            $imported = $model->executeImport(
                $valid,
                (int) $this->apiUser['user_id'],
                $file['name'],
                null,
                null,
                'Mobile'
            );

            @unlink($filepath);

            $this->success([
                'imported' => $imported['success'],
                'skipped'  => $skipped,
                'errors'   => array_slice($imported['errors'], 0, 20),
            ], "Import complete: {$imported['success']} record(s) imported.");
        } catch (\Exception $e) {
            @unlink($filepath);
            $this->error('Import failed: ' . $e->getMessage(), 500);
        }
    }
}
