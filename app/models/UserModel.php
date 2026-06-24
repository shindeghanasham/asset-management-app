<?php

require_once APP_PATH . '/models/BaseModel.php';

class UserModel extends BaseModel
{
    // ── Auth ─────────────────────────────────────────────────

    public function findByEmail(string $email): ?array
    {
        return $this->db->fetchOne(
            "SELECT * FROM users WHERE email = ? AND is_active = 1 LIMIT 1",
            [$email]
        );
    }

    public function findById(int $id): ?array
    {
        return $this->db->fetchOne(
            "SELECT u.*, s.employee_id, s.department, s.designation, s.location
             FROM users u
             LEFT JOIN supervisors s ON s.user_id = u.id
             WHERE u.id = ? LIMIT 1",
            [$id]
        );
    }

    public function updateLastLogin(int $id): void
    {
        $this->db->execute(
            "UPDATE users SET last_login = NOW() WHERE id = ?",
            [$id]
        );
    }

    // ── Supervisor list (for admin) ──────────────────────────

    public function getAllSupervisors(): array
    {
        return $this->db->fetchAll(
            "SELECT u.id, u.name, u.email, u.phone, u.is_active, u.last_login,
                    u.created_at, s.employee_id, s.department, s.designation, s.location,
                    COUNT(a.id) AS active_assignments
             FROM users u
             LEFT JOIN supervisors s ON s.user_id = u.id
             LEFT JOIN assignments a ON a.supervisor_id = u.id
                    AND a.status IN ('pending','confirmed','return_requested')
             WHERE u.role = 'supervisor'
             GROUP BY u.id
             ORDER BY u.name"
        );
    }

    public function createSupervisor(array $data): int
    {
        $this->db->beginTransaction();
        try {
            $uid = $this->db->insert(
                "INSERT INTO users (name, email, password, role, phone) VALUES (?, ?, ?, 'supervisor', ?)",
                [$data['name'], $data['email'], password_hash($data['password'], PASSWORD_BCRYPT, ['cost' => BCRYPT_COST]), $data['phone']]
            );
            $this->db->execute(
                "INSERT INTO supervisors (user_id, employee_id, department, designation, location)
                 VALUES (?, ?, ?, ?, ?)",
                [$uid, $data['employee_id'], $data['department'], $data['designation'], $data['location']]
            );
            $this->db->commit();
            return $uid;
        } catch (Exception $e) {
            $this->db->rollback();
            throw $e;
        }
    }

    public function updateSupervisor(int $id, array $data): void
    {
        $this->db->beginTransaction();
        try {
            $this->db->execute(
                "UPDATE users SET name = ?, email = ?, phone = ?, is_active = ? WHERE id = ?",
                [$data['name'], $data['email'], $data['phone'], $data['is_active'], $id]
            );
            if (!empty($data['password'])) {
                $this->db->execute(
                    "UPDATE users SET password = ? WHERE id = ?",
                    [password_hash($data['password'], PASSWORD_BCRYPT, ['cost' => BCRYPT_COST]), $id]
                );
            }
            $this->db->execute(
                "UPDATE supervisors SET employee_id = ?, department = ?, designation = ?, location = ?
                 WHERE user_id = ?",
                [$data['employee_id'], $data['department'], $data['designation'], $data['location'], $id]
            );
            $this->db->commit();
        } catch (Exception $e) {
            $this->db->rollback();
            throw $e;
        }
    }

    public function deleteSupervisor(int $id): bool
    {
        $active = $this->db->fetchColumn(
            "SELECT COUNT(*) FROM assignments WHERE supervisor_id = ? AND status IN ('pending','confirmed','return_requested')",
            [$id]
        );
        if ($active > 0) return false;
        $this->db->execute("DELETE FROM users WHERE id = ? AND role = 'supervisor'", [$id]);
        return true;
    }

    public function updateProfile(int $id, array $data): void
    {
        $this->db->execute(
            "UPDATE users SET name = ?, phone = ? WHERE id = ?",
            [$data['name'], $data['phone'], $id]
        );
        if (!empty($data['password'])) {
            $this->db->execute(
                "UPDATE users SET password = ? WHERE id = ?",
                [password_hash($data['password'], PASSWORD_BCRYPT, ['cost' => BCRYPT_COST]), $id]
            );
        }
    }

    public function setResetToken(string $email, string $token): bool
    {
        $rows = $this->db->execute(
            "UPDATE users SET reset_token = ?, reset_expires = DATE_ADD(NOW(), INTERVAL 1 HOUR)
             WHERE email = ? AND is_active = 1",
            [$token, $email]
        );
        return $rows > 0;
    }

    public function findByResetToken(string $token): ?array
    {
        return $this->db->fetchOne(
            "SELECT * FROM users WHERE reset_token = ? AND reset_expires > NOW() LIMIT 1",
            [$token]
        );
    }

    public function resetPassword(int $id, string $password): void
    {
        $this->db->execute(
            "UPDATE users SET password = ?, reset_token = NULL, reset_expires = NULL WHERE id = ?",
            [password_hash($password, PASSWORD_BCRYPT, ['cost' => BCRYPT_COST]), $id]
        );
    }

    public function emailExists(string $email, ?int $excludeId = null): bool
    {
        if ($excludeId) {
            $count = $this->db->fetchColumn(
                "SELECT COUNT(*) FROM users WHERE email = ? AND id != ?",
                [$email, $excludeId]
            );
        } else {
            $count = $this->db->fetchColumn(
                "SELECT COUNT(*) FROM users WHERE email = ?",
                [$email]
            );
        }
        return (int)$count > 0;
    }
}