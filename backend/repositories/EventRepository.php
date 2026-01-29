<?php

require_once __DIR__ . '/../models/Event.php';

class EventRepository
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

    public function findAll(array $filters = []): array
    {
        $pdo = $this->db();
        $conditions = [];
        $params = [];

        $search = trim($filters['q'] ?? '');
        if ($search !== '') {
            $conditions[] = "(title LIKE :q_title OR location LIKE :q_location)";
            $params['q_title'] = '%' . $search . '%';
            $params['q_location'] = '%' . $search . '%';
        }

        $category = trim($filters['category'] ?? '');
        if ($category !== '') {
            $conditions[] = "category = :category";
            $params['category'] = $category;
        }

        $paid = $filters['paid'] ?? '';
        if ($paid === '1' || $paid === '0') {
            $conditions[] = "is_paid = :paid";
            $params['paid'] = (int) $paid;
        }

        $dateFrom = trim($filters['date_from'] ?? '');
        if ($dateFrom !== '') {
            $conditions[] = "event_date >= :date_from";
            $params['date_from'] = $dateFrom;
        }

        $dateTo = trim($filters['date_to'] ?? '');
        if ($dateTo !== '') {
            $conditions[] = "event_date <= :date_to";
            $params['date_to'] = $dateTo;
        }

        $allowedSorts = ['event_date', 'event_time', 'title', 'category', 'price', 'created_at'];
        $sorts = $filters['sort'] ?? [];
        $directions = $filters['direction'] ?? [];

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
            $orderParts[] = "event_date DESC";
            $orderParts[] = "event_time DESC";
        }

        $whereSql = $conditions ? 'WHERE ' . implode(' AND ', $conditions) : '';
        $orderSql = implode(', ', $orderParts);
        $stmt = $pdo->prepare("SELECT * FROM events $whereSql ORDER BY $orderSql");
        $stmt->execute($params);
        $rows = $stmt->fetchAll();

        $events = [];
        foreach ($rows as $row) {
            $row = $this->normalizeRow($row);
            if ($row) {
                $events[] = new Event($row);
            }
        }

        return $events;
    }

    public function findById(int $id): ?Event
    {
        $pdo = $this->db();
        $stmt = $pdo->prepare("SELECT * FROM events WHERE id = :id LIMIT 1");
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        $row = $this->normalizeRow($row);

        return $row ? new Event($row) : null;
    }

    public function create(Event $event): int
    {
        $pdo = $this->db();
        $stmt = $pdo->prepare(
            "INSERT INTO events
            (title, category, description, event_date, event_time, location,
             total_tickets, available_tickets, price, is_paid, created_by)
             VALUES
            (:title, :category, :description, :event_date, :event_time, :location,
             :total_tickets, :available_tickets, :price, :is_paid, :created_by)"
        );

        $stmt->execute([
            'title' => $event->title,
            'category' => $event->category,
            'description' => $event->description,
            'event_date' => $event->event_date,
            'event_time' => $event->event_time,
            'location' => $event->location,
            'total_tickets' => $event->total_tickets,
            'available_tickets' => $event->available_tickets,
            'price' => $event->price,
            'is_paid' => $event->is_paid,
            'created_by' => $event->created_by,
        ]);

        return (int) $pdo->lastInsertId();
    }

    public function update(Event $event): bool
    {
        $pdo = $this->db();
        $stmt = $pdo->prepare(
            "UPDATE events SET
                title = :title,
                category = :category,
                description = :description,
                event_date = :event_date,
                event_time = :event_time,
                location = :location,
                total_tickets = :total_tickets,
                available_tickets = :available_tickets,
                price = :price,
                is_paid = :is_paid
             WHERE id = :id"
        );

        return $stmt->execute([
            'id' => $event->id,
            'title' => $event->title,
            'category' => $event->category,
            'description' => $event->description,
            'event_date' => $event->event_date,
            'event_time' => $event->event_time,
            'location' => $event->location,
            'total_tickets' => $event->total_tickets,
            'available_tickets' => $event->available_tickets,
            'price' => $event->price,
            'is_paid' => $event->is_paid,
        ]);
    }

    public function delete(int $id): bool
    {
        $pdo = $this->db();
        $stmt = $pdo->prepare("DELETE FROM events WHERE id = :id");

        return $stmt->execute(['id' => $id]);
    }

    public function decrementAvailableTickets(int $eventId): bool
    {
        $pdo = $this->db();
        $stmt = $pdo->prepare(
            "UPDATE events
             SET available_tickets = available_tickets - 1
             WHERE id = :id AND available_tickets > 0"
        );
        $stmt->execute(['id' => $eventId]);

        return $stmt->rowCount() > 0;
    }

    public function incrementAvailableTickets(int $eventId): bool
    {
        $pdo = $this->db();
        $stmt = $pdo->prepare(
            "UPDATE events
             SET available_tickets = available_tickets + 1
             WHERE id = :id"
        );
        $stmt->execute(['id' => $eventId]);

        return $stmt->rowCount() > 0;
    }

    public function findRegisteredByUser(int $userId): array
    {
        $pdo = $this->db();
        $stmt = $pdo->prepare(
            "SELECT e.*
             FROM events e
             INNER JOIN event_participants ep ON ep.event_id = e.id
             WHERE ep.user_id = :user_id AND ep.status = 'joined'
             ORDER BY e.event_date ASC, e.event_time ASC"
        );
        $stmt->execute(['user_id' => $userId]);
        $rows = $stmt->fetchAll();

        $events = [];
        foreach ($rows as $row) {
            $row = $this->normalizeRow($row);
            if ($row) {
                $events[] = new Event($row);
            }
        }

        return $events;
    }

    private function normalizeRow($row): ?array
    {
        if (!$row || !is_array($row)) {
            return null;
        }

        return array_change_key_case($row, CASE_LOWER);
    }
}
