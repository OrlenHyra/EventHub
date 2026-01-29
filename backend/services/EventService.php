<?php

require_once __DIR__ . '/../repositories/EventRepository.php';
require_once __DIR__ . '/../repositories/EventParticipantRepository.php';
require_once __DIR__ . '/../repositories/TicketRepository.php';
require_once __DIR__ . '/../repositories/PaymentRepository.php';

class EventService
{
    private EventRepository $events;
    private EventParticipantRepository $participants;
    private TicketRepository $tickets;
    private PaymentRepository $payments;

    public function __construct(?EventRepository $events = null)
    {
        $this->events = $events ?? new EventRepository();
        $this->participants = new EventParticipantRepository();
        $this->tickets = new TicketRepository();
        $this->payments = new PaymentRepository();
    }

    public function listEvents(array $filters = []): array
    {
        return $this->events->findAll($filters);
    }

    public function getById(int $id): ?Event
    {
        return $this->events->findById($id);
    }

    public function create(Event $event): int
    {
        return $this->events->create($event);
    }

    public function update(Event $event): bool
    {
        return $this->events->update($event);
    }

    public function delete(int $id): bool
    {
        return $this->events->delete($id);
    }

    public function listParticipants(int $eventId): array
    {
        return $this->participants->findByEventId($eventId);
    }

    public function getParticipant(int $eventId, int $userId): ?EventParticipant
    {
        return $this->participants->findByEventAndUser($eventId, $userId);
    }

    public function createParticipant(int $eventId, int $userId): bool
    {
        return $this->participants->create($eventId, $userId);
    }

    public function findTicket(int $eventId, int $userId): ?Ticket
    {
        return $this->tickets->findByEventAndUser($eventId, $userId);
    }

    public function createTicket(int $eventId, int $userId, float $unitPrice, int $quantity, string $status): int
    {
        return $this->tickets->createTicket($eventId, $userId, $quantity, $unitPrice, $status);
    }

    public function reserveSeat(int $eventId): bool
    {
        return $this->events->decrementAvailableTickets($eventId);
    }

    public function releaseSeat(int $eventId): bool
    {
        return $this->events->incrementAvailableTickets($eventId);
    }

    public function cancelParticipant(int $eventId, int $userId): bool
    {
        return $this->participants->cancelParticipant($eventId, $userId);
    }

    public function cancelTicket(int $eventId, int $userId): bool
    {
        return $this->tickets->cancelTicket($eventId, $userId);
    }

    public function createPayment(Payment $payment): int
    {
        return $this->payments->create($payment);
    }

    public function listRegisteredEvents(int $userId): array
    {
        return $this->events->findRegisteredByUser($userId);
    }
}
