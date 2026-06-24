<?php

require_once APP_PATH . '/models/BaseModel.php';

class DeviceModel extends BaseModel
{
    public function getAll(?string $status = null, ?string $type = null): array
    {
        $sql    = "SELECT d.*, u.name AS created_by_name
                   FROM devices d
                   JOIN users u ON u.id = d.created_by
                   WHERE 1=1";
        $params = [];

        if ($status) {
            $sql .= " AND d.status = ?";
            $params[] = $status;
        }
        if ($type) {
            $sql .= " AND d.device_type = ?";
            $params[] = $type;
        }

        $sql .= " ORDER BY d.created_at DESC";
        return $this->db->fetchAll($sql, $params);
    }

    public function findById(int $id): ?array
    {
        return $this->db->fetchOne(
            "SELECT d.*, u.name AS created_by_name
             FROM devices d
             JOIN users u ON u.id = d.created_by
             WHERE d.id = ? LIMIT 1",
            [$id]
        );
    }

    public function findBySerialOrTag(string $query): ?array
    {
        return $this->db->fetchOne(
            "SELECT * FROM devices WHERE serial_number = ? OR asset_tag = ? LIMIT 1",
            [$query, $query]
        );
    }

    public function create(array $data): int
    {
        return $this->db->insert(
            "INSERT INTO devices
             (device_type, brand, model, serial_number, asset_tag, purchase_date,
              warranty_expiry, status, condition_notes, created_by)
             VALUES (?, ?, ?, ?, ?, ?, ?, 'available', ?, ?)",
            [
                $data['device_type'], $data['brand'], $data['model'],
                $data['serial_number'], $data['asset_tag'],
                $data['purchase_date'] ?: null,
                $data['warranty_expiry'] ?: null,
                $data['condition_notes'] ?? null,
                $data['created_by'],
            ]
        );
    }

    public function update(int $id, array $data): void
    {
        $this->db->execute(
            "UPDATE devices SET
                device_type = ?, brand = ?, model = ?, serial_number = ?, asset_tag = ?,
                purchase_date = ?, warranty_expiry = ?, condition_notes = ?
             WHERE id = ?",
            [
                $data['device_type'], $data['brand'], $data['model'],
                $data['serial_number'], $data['asset_tag'],
                $data['purchase_date'] ?: null,
                $data['warranty_expiry'] ?: null,
                $data['condition_notes'] ?? null,
                $id,
            ]
        );
    }

    public function updateStatus(int $id, string $status): void
    {
        $this->db->execute(
            "UPDATE devices SET status = ? WHERE id = ?",
            [$status, $id]
        );
    }

    public function updateQRCode(int $id, string $path): void
    {
        $this->db->execute(
            "UPDATE devices SET qr_code_path = ? WHERE id = ?",
            [$path, $id]
        );
    }

    public function delete(int $id): bool
    {
        $assigned = $this->db->fetchColumn(
            "SELECT COUNT(*) FROM assignments WHERE device_id = ? AND status IN ('pending','confirmed','return_requested')",
            [$id]
        );
        if ($assigned > 0) return false;
        $this->db->execute("DELETE FROM devices WHERE id = ?", [$id]);
        return true;
    }

    // ── Statistics ───────────────────────────────────────────

    public function countByStatus(): array
    {
        $rows = $this->db->fetchAll(
            "SELECT status, COUNT(*) AS cnt FROM devices GROUP BY status"
        );
        $result = ['available' => 0, 'assigned' => 0, 'damaged' => 0, 'lost' => 0, 'maintenance' => 0, 'total' => 0];
        foreach ($rows as $row) {
            $result[$row['status']] = (int)$row['cnt'];
            $result['total'] += (int)$row['cnt'];
        }
        return $result;
    }

    public function countByType(): array
    {
        return $this->db->fetchAll(
            "SELECT device_type, COUNT(*) AS cnt, SUM(status='available') AS available,
             SUM(status='assigned') AS assigned
             FROM devices GROUP BY device_type"
        );
    }

    public function getAvailable(): array
    {
        return $this->db->fetchAll(
            "SELECT * FROM devices WHERE status = 'available' ORDER BY device_type, brand, model"
        );
    }

    public function serialExists(string $serial, ?int $excludeId = null): bool
    {
        if ($excludeId) {
            $c = $this->db->fetchColumn("SELECT COUNT(*) FROM devices WHERE serial_number = ? AND id != ?", [$serial, $excludeId]);
        } else {
            $c = $this->db->fetchColumn("SELECT COUNT(*) FROM devices WHERE serial_number = ?", [$serial]);
        }
        return (int)$c > 0;
    }

    public function assetTagExists(string $tag, ?int $excludeId = null): bool
    {
        if ($excludeId) {
            $c = $this->db->fetchColumn("SELECT COUNT(*) FROM devices WHERE asset_tag = ? AND id != ?", [$tag, $excludeId]);
        } else {
            $c = $this->db->fetchColumn("SELECT COUNT(*) FROM devices WHERE asset_tag = ?", [$tag]);
        }
        return (int)$c > 0;
    }

    public function getExpiringWarranty(int $days = 90): array
    {
        return $this->db->fetchAll(
            "SELECT * FROM devices
             WHERE warranty_expiry BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL ? DAY)
             ORDER BY warranty_expiry",
            [$days]
        );
    }
}