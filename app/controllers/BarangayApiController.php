<?php
namespace App\Controllers;

use Core\ApiController;
use Core\Database;

class BarangayApiController extends ApiController
{
    /** GET /api/barangays — list all barangays with beneficiary counts */
    public function index(): void
    {
        $this->requireApiAuth();
        $db   = Database::getInstance();
        $stmt = $db->query(
            "SELECT b.id, b.name,
                    COUNT(bn.id) AS beneficiary_count
             FROM barangays b
             LEFT JOIN beneficiaries bn ON bn.barangay = b.name AND bn.deleted_at IS NULL
             GROUP BY b.id, b.name
             ORDER BY b.name"
        );
        $this->success(['barangays' => $stmt->fetchAll()]);
    }

    /** POST /api/barangays — create barangay (admin only) */
    public function store(): void
    {
        $this->requireApiAuth();
        $this->requireRole(['admin']);
        $body = $this->body();
        $name = trim($body['name'] ?? '');
        if ($name === '') $this->error('name is required', 422);

        $db = Database::getInstance();
        $dup = $db->prepare("SELECT id FROM barangays WHERE LOWER(name) = LOWER(?) LIMIT 1");
        $dup->execute([$name]);
        if ($dup->fetch()) $this->error("Barangay \"$name\" already exists", 409);

        $db->prepare("INSERT INTO barangays (name) VALUES (?)")->execute([$name]);
        $this->success(['id' => $db->lastInsertId(), 'name' => $name], 'Barangay added');
    }

    /** PUT /api/barangays/{id} — rename barangay and cascade to beneficiaries (admin only) */
    public function update(int $id): void
    {
        $this->requireApiAuth();
        $this->requireRole(['admin']);
        $body    = $this->body();
        $newName = trim($body['name'] ?? '');
        if ($newName === '') $this->error('name is required', 422);

        $db  = Database::getInstance();
        $row = $db->prepare("SELECT id, name FROM barangays WHERE id = ? LIMIT 1");
        $row->execute([$id]);
        $bar = $row->fetch(\PDO::FETCH_ASSOC);
        if (!$bar) $this->error('Barangay not found', 404);

        $dup = $db->prepare("SELECT id FROM barangays WHERE LOWER(name) = LOWER(?) AND id != ? LIMIT 1");
        $dup->execute([$newName, $id]);
        if ($dup->fetch()) $this->error("Barangay \"$newName\" already exists", 409);

        $db->prepare("UPDATE barangays SET name = ? WHERE id = ?")->execute([$newName, $id]);
        $db->prepare("UPDATE beneficiaries SET barangay = ? WHERE barangay = ?")->execute([$newName, $bar['name']]);

        $this->success(['id' => $id, 'name' => $newName, 'old_name' => $bar['name']], 'Barangay renamed');
    }

    /** DELETE /api/barangays/{id} — delete barangay (admin only, only if no beneficiaries) */
    public function destroy(int $id): void
    {
        $this->requireApiAuth();
        $this->requireRole(['admin']);

        $db  = Database::getInstance();
        $row = $db->prepare("SELECT id, name FROM barangays WHERE id = ? LIMIT 1");
        $row->execute([$id]);
        $bar = $row->fetch(\PDO::FETCH_ASSOC);
        if (!$bar) $this->error('Barangay not found', 404);

        $cnt = $db->prepare("SELECT COUNT(*) FROM beneficiaries WHERE barangay = ? AND deleted_at IS NULL");
        $cnt->execute([$bar['name']]);
        if ((int)$cnt->fetchColumn() > 0) $this->error('Cannot delete a barangay that has beneficiaries. Reassign or archive them first.', 409);

        $db->prepare("DELETE FROM barangays WHERE id = ?")->execute([$id]);
        $this->success([], "Barangay \"{$bar['name']}\" deleted");
    }
}
