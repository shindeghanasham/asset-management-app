<?php

require_once APP_PATH . '/models/BaseModel.php';

class AssignmentModel extends BaseModel
{
    public function getAll(?string $status = null, ?int $supervisorId = null): array
    {
        $sql = "SELECT a.*,
                       d.asset_tag, d.serial_number, d.device_type, d.brand, d.model,
                       u.name AS supervisor_name, u.email AS supervisor_email,
                       s.employee_id, s.department,
                       ab.name AS assigned_by_name
                FROM assignments a
                JOIN devices d ON d.id = a.device_id
                JOIN users u ON u.id = a.supervisor_id
                LEFT JOIN supervisors s ON s.user_id = u.id
                JOIN users ab ON ab.id = a.assigned_by
                WHERE 1=1";
        $params = [];

        if ($status) {
            $sql .= " AND a.status = ?";
            $params[] = $status;
        }
        if ($supervisorId) {
            $sql .= " AND a.supervisor_id = ?";
            $params[] = $supervisorId;
        }

        $sql .= " ORDER BY a.created_at DESC";
        return $this->db->fetchAll($sql, $params);
    }

    public function findById(int $id): ?array
    {
        return $this->db->fetchOne(
            "SELECT a.*,
                    d.asset_tag, d.serial_number, d.device_type, d.brand, d.model, d.qr_code_path,
                    u.name AS supervisor_name, u.email AS supervisor_email, u.phone AS supervisor_phone,
                    s.employee_id, s.department, s.designation, s.location,
                    ab.name AS assigned_by_name
             FROM assignments a
             JOIN devices d ON d.id = a.device_id
             JOIN users u ON u.id = a.supervisor_id
             LEFT JOIN supervisors s ON s.user_id = u.id
             JOIN users ab ON ab.id = a.assigned_by
             WHERE a.id = ? LIMIT 1",
            [$id]
        );
    }

    public function create(array $data): int
    {
        return $this->db->insert(
            "INSERT INTO assignments
             (device_id, supervisor_id, assigned_by, expected_return, purpose, admin_notes, status)
             VALUES (?, ?, ?, ?, ?, ?, 'pending')",
            [
                $data['device_id'], $data['supervisor_id'], $data['assigned_by'],
                $data['expected_return'] ?: null,
                $data['purpose'] ?? null,
                $data['admin_notes'] ?? null,
            ]
        );
    }

    public function updateStatus(int $id, string $status, array $extra = []): void
    {
        $sql    = "UPDATE assignments SET status = ?";
        $params = [$status];

        if ($status === 'confirmed') {
            $sql .= ", confirmed_at = NOW()";
        }
        if ($status === 'return_requested') {
            $sql .= ", return_requested_at = NOW()";
            if (!empty($extra['supervisor_notes'])) {
                $sql .= ", supervisor_notes = ?";
                $params[] = $extra['supervisor_notes'];
            }
        }
        if ($status === 'returned') {
            $sql .= ", actual_return_date = NOW(), returned_to = ?";
            $params[] = $extra['returned_to'] ?? Auth::id();
        }
        if (!empty($extra['admin_notes'])) {
            $sql .= ", admin_notes = ?";
            $params[] = $extra['admin_notes'];
        }

        $sql .= " WHERE id = ?";
        $params[] = $id;

        $this->db->execute($sql, $params);
    }

    public function getActiveBySupervisor(int $supervisorId): array
    {
        return $this->db->fetchAll(
            "SELECT a.*, d.asset_tag, d.device_type, d.brand, d.model, d.serial_number, d.status AS device_status
             FROM assignments a
             JOIN devices d ON d.id = a.device_id
             WHERE a.supervisor_id = ? AND a.status IN ('pending','confirmed','return_requested')
             ORDER BY a.assigned_date DESC",
            [$supervisorId]
        );
    }

    public function getHistoryBySupervisor(int $supervisorId): array
    {
        return $this->db->fetchAll(
            "SELECT a.*, d.asset_tag, d.device_type, d.brand, d.model, d.serial_number
             FROM assignments a
             JOIN devices d ON d.id = a.device_id
             WHERE a.supervisor_id = ?
             ORDER BY a.created_at DESC",
            [$supervisorId]
        );
    }

    public function countByStatus(): array
    {
        $rows = $this->db->fetchAll(
            "SELECT status, COUNT(*) AS cnt FROM assignments GROUP BY status"
        );
        $result = ['pending' => 0, 'confirmed' => 0, 'return_requested' => 0, 'returned' => 0, 'total' => 0];
        foreach ($rows as $row) {
            $result[$row['status']] = (int)$row['cnt'];
            $result['total'] += (int)$row['cnt'];
        }
        return $result;
    }

    public function getRecentActivity(int $limit = 10): array
    {
        return $this->db->fetchAll(
            "SELECT a.*, d.asset_tag, d.device_type, u.name AS supervisor_name
             FROM assignments a
             JOIN devices d ON d.id = a.device_id
             JOIN users u ON u.id = a.supervisor_id
             ORDER BY a.updated_at DESC
             LIMIT ?",
            [$limit]
        );
    }

    public function hasActiveAssignment(int $deviceId): bool
    {
        $c = $this->db->fetchColumn(
            "SELECT COUNT(*) FROM assignments WHERE device_id = ? AND status IN ('pending','confirmed','return_requested')",
            [$deviceId]
        );
        return (int)$c > 0;
    }
}