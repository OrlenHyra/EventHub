<?php

class PayPalLogRepository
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

    public function logTransaction(
        int $userId,
        int $eventId,
        string $orderId,
        string $status,
        ?string $payload = null,
        ?float $amount = null
    ): int {
        $pdo = $this->db();
        $ipAddress = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
        $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? 'unknown';

        $stmt = $pdo->prepare(
            "INSERT INTO paypal_logs (user_id, event_id, order_id, status, amount, payload, ip_address, user_agent, created_at)
             VALUES (:user_id, :event_id, :order_id, :status, :amount, :payload, :ip_address, :user_agent, NOW())"
        );

        $stmt->execute([
            'user_id' => $userId,
            'event_id' => $eventId,
            'order_id' => $orderId,
            'status' => $status,
            'amount' => $amount,
            'payload' => $payload,
            'ip_address' => $ipAddress,
            'user_agent' => $userAgent,
        ]);

        return (int) $pdo->lastInsertId();
    }

    public function findByOrderId(string $orderId): ?array
    {
        $pdo = $this->db();
        $stmt = $pdo->prepare(
            "SELECT * FROM paypal_logs WHERE order_id = :order_id ORDER BY created_at DESC LIMIT 1"
        );
        $stmt->execute(['order_id' => $orderId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row ?: null;
    }

    public function findByUserId(int $userId): array
    {
        $pdo = $this->db();
        $stmt = $pdo->prepare(
            "SELECT * FROM paypal_logs WHERE user_id = :user_id ORDER BY created_at DESC"
        );
        $stmt->execute(['user_id' => $userId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }

    public function findByEventId(int $eventId): array
    {
        $pdo = $this->db();
        $stmt = $pdo->prepare(
            "SELECT * FROM paypal_logs WHERE event_id = :event_id ORDER BY created_at DESC"
        );
        $stmt->execute(['event_id' => $eventId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }
}
