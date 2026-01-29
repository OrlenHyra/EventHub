<?php

class LoginAttemptRepository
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

    public function recordAttempt(string $email, bool $success, ?int $userId = null): void
    {
        $pdo = $this->db();
        $ipAddress = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
        $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? 'unknown';

        $stmt = $pdo->prepare(
            "INSERT INTO login_attempts (email, user_id, success, ip_address, user_agent, attempted_at)
             VALUES (:email, :user_id, :success, :ip_address, :user_agent, NOW())"
        );

        $stmt->execute([
            'email' => $email,
            'user_id' => $userId,
            'success' => $success ? 1 : 0,
            'ip_address' => $ipAddress,
            'user_agent' => $userAgent,
        ]);
    }

    public function getFailedAttemptCount(string $email, int $minutes = 30): int
    {
        $pdo = $this->db();
        $stmt = $pdo->prepare(
            "SELECT COUNT(*) as count
             FROM login_attempts
             WHERE email = :email
               AND success = 0
               AND attempted_at >= DATE_SUB(NOW(), INTERVAL :minutes MINUTE)"
        );

        $stmt->execute([
            'email' => $email,
            'minutes' => $minutes,
        ]);

        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return (int) ($result['count'] ?? 0);
    }

    public function clearFailedAttempts(string $email): void
    {
        $pdo = $this->db();
        $stmt = $pdo->prepare(
            "DELETE FROM login_attempts 
             WHERE email = :email AND success = 0"
        );
        $stmt->execute(['email' => $email]);
    }

    public function isLockedOut(string $email, int $maxAttempts = 7, int $lockoutMinutes = 30): bool
    {
        $failedCount = $this->getFailedAttemptCount($email, $lockoutMinutes);
        return $failedCount >= $maxAttempts;
    }
}
