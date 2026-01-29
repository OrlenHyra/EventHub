<?php

require_once __DIR__ . '/../models/EventParticipant.php';

class EventParticipantRepository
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

    public function findByEventId(int $eventId): array
    {
        $pdo = $this->db();
        $stmt = $pdo->prepare(
            "SELECT * FROM event_participants WHERE event_id = :event_id ORDER BY joined_at DESC"
        );
        $stmt->execute(['event_id' => $eventId]);
        $rows = $stmt->fetchAll();

        $participants = [];
        foreach ($rows as $row) {
            $row = $this->normalizeRow($row);
            if ($row) {
                $participants[] = new EventParticipant($row);
            }
        }

        return $participants;
    }

    public function findByEventAndUser(int $eventId, int $userId): ?EventParticipant
    {
        $pdo = $this->db();
        $stmt = $pdo->prepare(
            "SELECT * FROM event_participants WHERE event_id = :event_id AND user_id = :user_id LIMIT 1"
        );
        $stmt->execute([
            'event_id' => $eventId,
            'user_id' => $userId,
        ]);
        $row = $stmt->fetch();
        $row = $this->normalizeRow($row);

        return $row ? new EventParticipant($row) : null;
    }

    public function create(int $eventId, int $userId, string $status = 'joined'): bool
    {
        $pdo = $this->db();

        // Check if participant already exists
        $existing = $this->findByEventAndUser($eventId, $userId);
        if ($existing) {
            // Update existing participant to 'joined' status
            $stmt = $pdo->prepare(
                "UPDATE event_participants
                 SET status = :status, joined_at = NOW(), left_at = NULL
                 WHERE event_id = :event_id AND user_id = :user_id"
            );
            return $stmt->execute([
                'event_id' => $eventId,
                'user_id' => $userId,
                'status' => $status,
            ]);
        }

        // Insert new participant
        $stmt = $pdo->prepare(
            "INSERT INTO event_participants (event_id, user_id, status)
             VALUES (:event_id, :user_id, :status)"
        );

        return $stmt->execute([
            'event_id' => $eventId,
            'user_id' => $userId,
            'status' => $status,
        ]);
    }

    public function cancelParticipant(int $eventId, int $userId): bool
    {
        $pdo = $this->db();
        $stmt = $pdo->prepare(
            "UPDATE event_participants
             SET status = 'left', left_at = NOW()
             WHERE event_id = :event_id AND user_id = :user_id AND status = 'joined'"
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
