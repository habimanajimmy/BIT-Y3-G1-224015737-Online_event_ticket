<?php
class User
{
    public function __construct(private PDO $db) {}

    public function findByEmail(string $email): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(string $username, string $email, string $password, string $role = 'attendee'): array
    {
        if ($this->findByEmail($email)) return ['ok' => false, 'error' => 'Email already registered.'];
        $stmt = $this->db->prepare('SELECT user_id FROM users WHERE username = ? LIMIT 1');
        $stmt->execute([$username]);
        if ($stmt->fetch()) return ['ok' => false, 'error' => 'Username already taken.'];

        $stmt = $this->db->prepare('INSERT INTO users (username,email,password_hash,role) VALUES (?,?,?,?)');
        $stmt->execute([$username, $email, password_hash($password, PASSWORD_DEFAULT), $role]);
        return ['ok' => true, 'id' => (int)$this->db->lastInsertId()];
    }

    public function verify(string $email, string $password): ?array
    {
        $user = $this->findByEmail($email);
        return $user && password_verify($password, $user['password_hash']) ? $user : null;
    }

    public function findById(int $userId): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE user_id = ? LIMIT 1');
        $stmt->execute([$userId]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function updateUsername(int $userId, string $username): array
    {
        $stmt = $this->db->prepare('SELECT user_id FROM users WHERE username = ? AND user_id <> ? LIMIT 1');
        $stmt->execute([$username, $userId]);
        if ($stmt->fetch()) return ['ok' => false, 'error' => 'Username already taken.'];

        $stmt = $this->db->prepare('UPDATE users SET username = ? WHERE user_id = ?');
        $stmt->execute([$username, $userId]);
        return ['ok' => true];
    }

    public function deleteAccount(int $userId): bool
    {
        $this->db->beginTransaction();
        try {
            $user = $this->findById($userId);
            if (!$user) {
                $this->db->rollBack();
                return false;
            }

            $stmt = $this->db->prepare('DELETE FROM tickets WHERE LOWER(attendee_email) = LOWER(?)');
            $stmt->execute([$user['email']]);
            $stmt = $this->db->prepare('DELETE FROM users WHERE user_id = ?');
            $stmt->execute([$userId]);

            $this->db->commit();
            return true;
        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }
}
