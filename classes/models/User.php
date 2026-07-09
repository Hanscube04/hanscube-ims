<?php
/**
 * User Model (OOP: Inheritance, Encapsulation)
 */
class User extends Model {

    protected string $table = 'users';
    protected array  $encryptedFields = ['full_name', 'phone', 'address'];

    // Authentication

    public function authenticate(string $email, string $password): array|false {
        $user = $this->findOne(['email' => $email]);
        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }
        return false;
    }

    public function register(array $data): int {
        if (empty($data['username']) || empty($data['email']) || empty($data['password'])) {
            throw new InvalidArgumentException('Username, email and password are required.');
        }
        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException('Invalid email format.');
        }
        if (strlen($data['password']) < 6) {
            throw new InvalidArgumentException('Password must be at least 6 characters.');
        }
        if ($this->findOne(['email' => $data['email']])) {
            throw new RuntimeException('Email is already registered.');
        }
        if ($this->findOne(['username' => $data['username']])) {
            throw new RuntimeException('Username is already taken.');
        }
        if (empty($data['security_question']) || empty($data['security_answer'])) {
            throw new InvalidArgumentException('Security question and answer are required.');
        }

        $data['password']        = password_hash($data['password'], PASSWORD_DEFAULT);
        $data['security_answer'] = password_hash(strtolower(trim($data['security_answer'])), PASSWORD_DEFAULT);
        $data['role']            = $data['role'] ?? 'user';

        return $this->create($data);
    }

    public function changePassword(int $userId, string $currentPassword, string $newPassword): bool {
        $user = $this->find($userId);
        if (!$user || !password_verify($currentPassword, $user['password'])) {
            throw new RuntimeException('Current password is incorrect.');
        }
        return $this->update($userId, ['password' => password_hash($newPassword, PASSWORD_DEFAULT)]);
    }

    // Password Recovery 

    public function findByEmail(string $email): array|false {
        return $this->findOne(['email' => $email]);
    }

    public function verifySecurityAnswer(int $userId, string $answer): bool {
        $sql = "SELECT security_answer FROM {$this->table} WHERE id = ?";
        $row = $this->db->query($sql, [$userId])->fetch();
        if (!$row) return false;
        return password_verify(strtolower(trim($answer)), $row['security_answer']);
    }

    public function generateResetToken(int $userId): string {
        $token   = bin2hex(random_bytes(32));
        $expires = date('Y-m-d H:i:s', strtotime('+1 hour'));
        $this->update($userId, [
            'reset_token'   => $token,
            'reset_expires' => $expires,
        ]);
        return $token;
    }

    public function findByResetToken(string $token): array|false {
        $sql = "SELECT * FROM {$this->table}
                WHERE reset_token = ?
                AND reset_expires > NOW()";
        $row = $this->db->query($sql, [$token])->fetch();
        return $row ? $this->decryptRow($row) : false;
    }

    public function resetPassword(int $userId, string $newPassword): bool {
        if (strlen($newPassword) < 6) {
            throw new InvalidArgumentException('Password must be at least 6 characters.');
        }
        return $this->update($userId, [
            'password'      => password_hash($newPassword, PASSWORD_DEFAULT),
            'reset_token'   => null,
            'reset_expires' => null,
        ]);
    }

    // Admin User Management 

    public function getAllUsers(): array {
        $sql  = "SELECT id, username, email, full_name, phone, address, role,
                        is_super_admin, created_at
                 FROM {$this->table}
                 ORDER BY created_at DESC";
        $rows = $this->db->query($sql, [])->fetchAll();
        return $this->decryptRows($rows);
    }

    public function countByRole(string $role): int {
        return $this->count(['role' => $role]);
    }

    public function updateUser(int $id, array $data): bool {
        if (!empty($data['email'])) {
            $sql      = "SELECT id FROM {$this->table} WHERE email = ? AND id != ?";
            $existing = $this->db->query($sql, [$data['email'], $id])->fetch();
            if ($existing) {
                throw new RuntimeException('Email is already used by another account.');
            }
        }
        if (!empty($data['username'])) {
            $sql      = "SELECT id FROM {$this->table} WHERE username = ? AND id != ?";
            $existing = $this->db->query($sql, [$data['username'], $id])->fetch();
            if ($existing) {
                throw new RuntimeException('Username is already taken by another account.');
            }
        }
        if (!empty($data['password'])) {
            if (strlen($data['password']) < 6) {
                throw new InvalidArgumentException('Password must be at least 6 characters.');
            }
            $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        } else {
            unset($data['password']);
        }
        return $this->update($id, $data);
    }

    public function deleteUser(int $id): bool {
        $user = $this->find($id);
        if (!$user) {
            throw new RuntimeException('User not found.');
        }

        // Zuia kufuta super admin kabisa
        if (($user['is_super_admin'] ?? 0) == 1) {
            throw new RuntimeException('Cannot delete the super admin account.');
        }

        // Check ya admin inafanywa kwenye Controller - hapa futa moja kwa moja
        $this->db->beginTransaction();
        try {
            $sales = $this->db->query(
                "SELECT id FROM sales WHERE user_id = ?", [$id]
            )->fetchAll();

            foreach ($sales as $sale) {
                $this->db->query(
                    "DELETE FROM sale_items WHERE sale_id = ?", [$sale['id']]
                );
            }

            $this->db->query("DELETE FROM sales WHERE user_id = ?", [$id]);
            $this->db->query("DELETE FROM bookings WHERE user_id = ?", [$id]);
            $this->delete($id);

            $this->db->commit();
            return true;

        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    public function searchUsers(string $keyword): array {
        $sql  = "SELECT id, username, email, full_name, phone, role,
                        is_super_admin, created_at
                 FROM {$this->table}
                 WHERE username LIKE ? OR email LIKE ?
                 ORDER BY created_at DESC";
        $kw   = '%' . $keyword . '%';
        $rows = $this->db->query($sql, [$kw, $kw])->fetchAll();
        return $this->decryptRows($rows);
    }
}