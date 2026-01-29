<?php

require_once __DIR__ . '/../models/Ticket.php';

class TicketRepository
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

    public function createTicket(int $eventId, int $userId, int $quantity, float $unitPrice, string $status): int
    {
        $pdo = $this->db();
        $totalPrice = $quantity * $unitPrice;
        $stmt = $pdo->prepare(
            "INSERT INTO tickets (event_id, user_id, quantity, unit_price, total_price, status)
             VALUES (:event_id, :user_id, :quantity, :unit_price, :total_price, :status)"
        );

        $success = $stmt->execute([
            'event_id' => $eventId,
            'user_id' => $userId,
            'quantity' => $quantity,
            'unit_price' => $unitPrice,
            'total_price' => $totalPrice,
            'status' => $status,
        ]);

        if (!$success) {
            return 0;
        }

        return (int) $pdo->lastInsertId();
    }

    public function findByEventAndUser(int $eventId, int $userId): ?Ticket
    {
        $pdo = $this->db();
        $stmt = $pdo->prepare(
            "SELECT * FROM tickets WHERE event_id = :event_id AND user_id = :user_id ORDER BY created_at DESC LIMIT 1"
        );
        $stmt->execute([
            'event_id' => $eventId,
            'user_id' => $userId,
        ]);
        $row = $stmt->fetch();
        $row = $this->normalizeRow($row);

        return $row ? new Ticket($row) : null;
    }

    public function cancelTicket(int $eventId, int $userId): bool
    {
        $pdo = $this->db();
        $stmt = $pdo->prepare(
            "UPDATE tickets
             SET status = 'cancelled'
             WHERE event_id = :event_id AND user_id = :user_id AND status IN ('paid', 'pending')"
        );

        return $stmt->execute([
            'event_id' => $eventId,
            'user_id' => $userId,
        ]);
    }

    private function normalizeRow($row): ?array
    {
        if (!$row || !is_array($row)) {
            return null;
        }

        return array_change_key_case($row, CASE_LOWER);
    }
}
