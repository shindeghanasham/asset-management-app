<?php

require_once APP_PATH . '/models/BaseModel.php';

class ReportModel extends BaseModel
{
    public function getAll(?string $type = null, ?string $status = null): array
    {
        $sql    = "SELECT r.*,
                          d.asset_tag, d.device_type, d.brand, d.model, d.serial_number,
                          u.name AS reported_by_name,
                          rv.name AS reviewed_by_name
                   FROM reports r
                   JOIN devices d ON d.id = r.device_id
                   JOIN users u ON u.id = r.reported_by
                   LEFT JOIN users rv ON rv.id = r.reviewed_by
                   WHERE 1=1";
        $params = [];

        if ($type) {
            $sql .= " AND r.report_type = ?";
            $params[] = $type;
        }
        if ($status) {
            $sql .= " AND r.status = ?";
            $params[] = $status;
        }

        $sql .= " ORDER BY r.created_at DESC";
        return $this->db->fetchAll($sql, $params);
    }

    public function findById(int $id): ?array
    {
        return $this->db->fetchOne(
            "SELECT r.*,
                    d.asset_tag, d.device_type, d.brand, d.model, d.serial_number,
                    u.name AS reported_by_name,
                    a.assigned_date
             FROM reports r
             JOIN devices d ON d.id = r.device_id
             JOIN users u ON u.id = r.reported_by
             JOIN assignments a ON a.id = r.assignment_id
             WHERE r.id = ? LIMIT 1",
            [$id]
        );
    }

    public function create(array $data): int
    {
        return $this->db->insert(
            "INSERT INTO reports (assignment_id, device_id, reported_by, report_type, description, evidence_path)
             VALUES (?, ?, ?, ?, ?, ?)",
            [
                $data['assignment_id'], $data['device_id'], $data['reported_by'],
                $data['report_type'], $data['description'],
                $data['evidence_path'] ?? null,
            ]
        );
    }

    public function review(int $id, string $status, string $remarks, int $reviewedBy): void
    {
        $this->db->execute(
            "UPDATE reports SET status = ?, admin_remarks = ?, reviewed_by = ?, reviewed_at = NOW()
             WHERE id = ?",
            [$status, $remarks, $reviewedBy, $id]
        );
    }

    public function countByType(): array
    {
        $rows = $this->db->fetchAll(
            "SELECT report_type, COUNT(*) AS cnt FROM reports GROUP BY report_type"
        );
        $result = ['damaged' => 0, 'lost' => 0];
        foreach ($rows as $row) {
            $result[$row['report_type']] = (int)$row['cnt'];
        }
        return $result;
    }

    // ── Report Data for Export ───────────────────────────────

    public function getDeviceReport(): array
    {
        return $this->db->fetchAll(
            "SELECT d.asset_tag, d.device_type, d.brand, d.model, d.serial_number,
                    d.status, d.purchase_date, d.warranty_expiry,
                    u.name AS assigned_to,
                    a.assigned_date, a.expected_return
             FROM devices d
             LEFT JOIN assignments a ON a.device_id = d.id AND a.status IN ('confirmed','pending')
             LEFT JOIN users u ON u.id = a.supervisor_id
             ORDER BY d.device_type, d.brand"
        );
    }

    public function getAssignmentReport(?string $from = null, ?string $to = null): array
    {
        $sql    = "SELECT a.id, a.assigned_date, a.actual_return_date, a.status,
                          d.asset_tag, d.device_type, d.brand, d.model,
                          u.name AS supervisor_name, s.employee_id, s.department,
                          ab.name AS assigned_by
                   FROM assignments a
                   JOIN devices d ON d.id = a.device_id
                   JOIN users u ON u.id = a.supervisor_id
                   LEFT JOIN supervisors s ON s.user_id = u.id
                   JOIN users ab ON ab.id = a.assigned_by
                   WHERE 1=1";
        $params = [];

        if ($from) { $sql .= " AND DATE(a.assigned_date) >= ?"; $params[] = $from; }
        if ($to)   { $sql .= " AND DATE(a.assigned_date) <= ?"; $params[] = $to; }

        $sql .= " ORDER BY a.assigned_date DESC";
        return $this->db->fetchAll($sql, $params);
    }
}