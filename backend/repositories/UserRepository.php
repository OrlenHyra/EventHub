<?php

require_once __DIR__ . '/../models/User.php';

class UserRepository
{
    private function db(): PDO
    {
        static $pdo = null;

        if ($pdo instanceof PDO) {
            return $pdo;
        }

        require __DIR__ . '/../config/database.php';

        if (!isset($pdo) || !$pdo instanceof PDO) {
            throw new RuntimeException('Database connection not available.');
        }

        return $pdo;
    }

    public function create(User $user): int
    {
        $pdo = $this->db();

        $stmt = $pdo->prepare(
            "INSERT INTO users (email, password, role, is_verified, verification_code, name, profile_image)
             VALUES (:email, :password, :role, :is_verified, :verification_code, :name, :profile_image)"
        );

        $stmt->execute([
            'email' => $user->email,
            'password' => $user->password,
            'role' => $user->role,
            'is_verified' => $user->is_verified,
            'verification_code' => $user->verification_code,
            'name' => $user->name,
            'profile_image' => $user->profile_image,
        ]);

        return (int) $pdo->lastInsertId();
    }

    public function findByEmail(string $email): ?User
    {
        $pdo = $this->db();

        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = :email LIMIT 1");
        $stmt->execute(['email' => $email]);
        $row = $stmt->fetch();

        $row = $this->normalizeRow($row);
        if (!$row) {
            return null;
        }

        $user = new User($row);

        return $user;
    }

    public function findById(int $id): ?User
    {
        $pdo = $this->db();

        $stmt = $pdo->prepare("SELECT * FROM users WHERE id = :id LIMIT 1");
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();

        $row = $this->normalizeRow($row);

        return $row ? new User($row) : null;
    }

    public function markVerified(int $id): bool
    {
        $pdo = $this->db();

        $stmt = $pdo->prepare(
            "UPDATE users SET is_verified = 1, verification_code = NULL WHERE id = :id"
        );

        return $stmt->execute(['id' => $id]);
    }

    public function verifyByCode(string $code): bool
    {
        $pdo = $this->db();

        $stmt = $pdo->prepare(
            "UPDATE users SET is_verified = 1, verification_code = NULL
             WHERE verification_code = :code AND is_verified = 0"
        );

        $stmt->execute(['code' => $code]);

        return $stmt->rowCount() > 0;
    }

    public function setVerificationCode(int $userId, string $code): bool
    {
        $pdo = $this->db();

        $stmt = $pdo->prepare(
            "UPDATE users SET verification_code = :code WHERE id = :id"
        );

        return $stmt->execute([
            'id' => $userId,
            'code' => $code,
        ]);
    }

    public function clearVerificationCode(int $userId): bool
    {
        $pdo = $this->db();

        $stmt = $pdo->prepare(
            "UPDATE users SET verification_code = NULL WHERE id = :id"
        );

        return $stmt->execute(['id' => $userId]);
    }

    public function findByEmailAndCode(string $email, string $code): ?User
    {
        $pdo = $this->db();

        $stmt = $pdo->prepare(
            "SELECT * FROM users WHERE email = :email AND verification_code = :code LIMIT 1"
        );
        $stmt->execute([
            'email' => $email,
            'code' => $code,
        ]);
        $row = $stmt->fetch();

        $row = $this->normalizeRow($row);

        return $row ? new User($row) : null;
    }

    public function updateProfile(int $id, ?string $name, ?string $profileImage): bool
    {
        $pdo = $this->db();

        $stmt = $pdo->prepare(
            "UPDATE users SET name = :name, profile_image = :profile_image WHERE id = :id"
        );

        return $stmt->execute([
            'id' => $id,
            'name' => $name,
            'profile_image' => $profileImage,
        ]);
    }

    public function updatePassword(int $id, string $passwordHash): bool
    {
        $pdo = $this->db();

        $stmt = $pdo->prepare("UPDATE users SET password = :password WHERE id = :id");

        return $stmt->execute([
            'id' => $id,
            'password' => $passwordHash,
        ]);
    }

    public function updateRole(int $id, string $role): bool
    {
        $pdo = $this->db();

        $stmt = $pdo->prepare("UPDATE users SET role = :role WHERE id = :id");

        return $stmt->execute([
            'id' => $id,
            'role' => $role,
        ]);
    }

    public function storeRememberToken(int $userId, string $tokenHash, string $expiresAt): bool
    {
        $pdo = $this->db();

        $stmt = $pdo->prepare(
            "INSERT INTO remember_tokens (user_id, token_hash, expires_at)
             VALUES (:user_id, :token_hash, :expires_at)"
        );

        return $stmt->execute([
            'user_id' => $userId,
            'token_hash' => $tokenHash,
            'expires_at' => $expiresAt,
        ]);
    }

    public function findByRememberToken(string $tokenHash): ?User
    {
        $pdo = $this->db();

        $stmt = $pdo->prepare(
            "SELECT u.* FROM users u
             INNER JOIN remember_tokens rt ON rt.user_id = u.id
             WHERE rt.token_hash = :token_hash AND rt.expires_at > NOW()
             LIMIT 1"
        );

        $stmt->execute(['token_hash' => $tokenHash]);
        $row = $stmt->fetch();

        $row = $this->normalizeRow($row);

        return $row ? new User($row) : null;
    }

    public function findAll(array $filters = []): array
    {
        $pdo = $this->db();
        $conditions = [];
        $params = [];

        $search = trim($filters['q'] ?? '');
        if ($search !== '') {
            $conditions[] = "(email LIKE :q_email OR `NAME` LIKE :q_name)";
            $params['q_email'] = '%' . $search . '%';
            $params['q_name'] = '%' . $search . '%';
        }

        $role = $filters['role'] ?? '';
        if (in_array($role, ['user', 'admin'], true)) {
            $conditions[] = "role = :role";
            $params['role'] = $role;
        }

        $verified = $filters['verified'] ?? '';
        if ($verified === '1' || $verified === '0') {
            $conditions[] = "is_verified = :verified";
            $params['verified'] = (int) $verified;
        }

        $createdFrom = trim($filters['created_from'] ?? '');
        if ($createdFrom !== '') {
            $conditions[] = "DATE(created_at) >= :created_from";
            $params['created_from'] = $createdFrom;
        }

        $createdTo = trim($filters['created_to'] ?? '');
        if ($createdTo !== '') {
            $conditions[] = "DATE(created_at) <= :created_to";
            $params['created_to'] = $createdTo;
        }

        $allowedSorts = ['created_at', 'email', 'role', 'is_verified', 'NAME'];
        $sorts = $filters['sort'] ?? ['created_at'];
        $directions = $filters['direction'] ?? ['DESC'];

        if (!is_array($sorts)) {
            $sorts = [$sorts];
        }
        if (!is_array($directions)) {
            $directions = [$directions];
        }

        $orderParts = [];
        $max = min(count($sorts), count($directions));
        for ($i = 0; $i < $max; $i++) {
            $sort = $sorts[$i];
            $direction = strtoupper($directions[$i]);
            if (!in_array($sort, $allowedSorts, true)) {
                continue;
            }
            if (!in_array($direction, ['ASC', 'DESC'], true)) {
                $direction = 'DESC';
            }
            $orderParts[] = "$sort $direction";
        }

        if (empty($orderParts)) {
            $orderParts[] = "created_at DESC";
        }

        $whereSql = $conditions ? 'WHERE ' . implode(' AND ', $conditions) : '';
        $orderSql = implode(', ', $orderParts);
        $stmt = $pdo->prepare("SELECT * FROM users $whereSql ORDER BY $orderSql");
        $stmt->execute($params);
        $rows = $stmt->fetchAll();

        $users = [];
        foreach ($rows as $row) {
            $row = $this->normalizeRow($row);
            if ($row) {
                $users[] = new User($row);
            }
        }

        return $users;
    }

    private function normalizeRow($row): ?array
    {
        if (!$row || !is_array($row)) {
            return null;
        }

        return array_change_key_case($row, CASE_LOWER);
    }

    public function deleteRememberToken(string $tokenHash): bool
    {
        $pdo = $this->db();

        $stmt = $pdo->prepare("DELETE FROM remember_tokens WHERE token_hash = :token_hash");

        return $stmt->execute(['token_hash' => $tokenHash]);
    }
}
