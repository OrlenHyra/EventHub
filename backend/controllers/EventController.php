<?php

require_once __DIR__ . '/../services/EventService.php';
require_once __DIR__ . '/../services/UserService.php';
require_once __DIR__ . '/../services/EmailService.php';
require_once __DIR__ . '/../models/Event.php';
require_once __DIR__ . '/../models/Payment.php';
require_once __DIR__ . '/../repositories/PayPalLogRepository.php';

class EventController
{
    private EventService $events;
    private UserService $users;

    public function __construct(?EventService $events = null)
    {
        $this->events = $events ?? new EventService();
        $this->users = new UserService();
    }

    public function listEvents(): void
    {
        $this->startSession();
        $filters = [
            'q' => trim($_GET['q'] ?? ''),
            'category' => trim($_GET['category'] ?? ''),
            'paid' => trim($_GET['paid'] ?? ''),
            'date_from' => trim($_GET['date_from'] ?? ''),
            'date_to' => trim($_GET['date_to'] ?? ''),
            'sort' => $_GET['sort'] ?? [],
            'direction' => $_GET['direction'] ?? [],
        ];
        $events = $this->events->listEvents($filters);
        $isAdmin = ($_SESSION['role'] ?? '') === 'admin';
        $logoutPath = $isAdmin ? '../logout.php' : 'logout.php';
        $assetPath = $isAdmin ? '../../assets/css/dashboard.css' : '../assets/css/dashboard.css';
        require __DIR__ . '/../../frontend/views/admin/events.php';
    }

    public function showAdminEvent(): void
    {
        $this->startSession();

        $eventId = (int) ($_GET['id'] ?? 0);
        if ($eventId <= 0) {
            $this->setFlash('error', 'Invalid event.');
            $this->redirect('events.php');
        }

        $event = $this->events->getById($eventId);
        if (!$event) {
            $this->setFlash('error', 'Event not found.');
            $this->redirect('events.php');
        }

        $creatorEmail = '';
        if ($event->created_by) {
            $creator = $this->users->getById((int) $event->created_by);
            $creatorEmail = $creator ? $creator->email : '';
        }

        $participants = $this->events->listParticipants($eventId);
        $participantsWithEmails = [];
        foreach ($participants as $participant) {
            $user = $this->users->getById($participant->user_id);
            $participantsWithEmails[] = [
                'participant' => $participant,
                'email' => $user ? $user->email : ''
            ];
        }

        require __DIR__ . '/../../frontend/views/admin/event_details.php';
    }

    public function showUserEvent(): void
    {
        $this->startSession();

        $eventId = (int) ($_GET['id'] ?? 0);
        if ($eventId <= 0) {
            $this->redirect('events.php');
        }

        $event = $this->events->getById($eventId);
        if (!$event) {
            $this->setFlash('error', 'Event not found.');
            $this->redirect('events.php');
        }
        $userId = (int) ($_SESSION['user_id'] ?? 0);
        $participant = $userId > 0 ? $this->events->getParticipant($eventId, $userId) : null;
        $ticket = $userId > 0 ? $this->events->findTicket($eventId, $userId) : null;
        $hasActiveTicket = $ticket && $ticket->status === 'paid';
        $canJoin = $event && !$hasActiveTicket && $event->available_tickets > 0;
        require __DIR__ . '/../../frontend/views/events/details.php';
    }

    public function listRegisteredEvents(): void
    {
        $this->startSession();

        $userId = (int) ($_SESSION['user_id'] ?? 0);
        if ($userId <= 0) {
            $this->redirect('login.php');
        }

        $events = $this->events->listRegisteredEvents($userId);
        $now = new DateTimeImmutable();
        $upcoming = [];
        $past = [];

        foreach ($events as $event) {
            $eventDateTime = DateTimeImmutable::createFromFormat('Y-m-d H:i:s', $event->event_date . ' ' . $event->event_time);
            if ($eventDateTime && $eventDateTime < $now) {
                $past[] = $event;
            } else {
                $upcoming[] = $event;
            }
        }

        require __DIR__ . '/../../frontend/views/events/registered.php';
    }

    public function joinFreeEvent(): void
    {
        $this->startSession();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('events.php');
        }

        $eventId = (int) ($_POST['event_id'] ?? 0);
        $userId = (int) ($_SESSION['user_id'] ?? 0);
        if ($eventId <= 0 || $userId <= 0) {
            $this->redirect('events.php');
        }

        $event = $this->events->getById($eventId);
        if (!$event) {
            $this->setFlash('error', 'Event not found.');
            $this->redirect('events.php');
        }

        if ((int) $event->is_paid === 1) {
            $this->redirect('event_payment.php?id=' . $eventId);
        }

        $ticket = $this->events->findTicket($eventId, $userId);
        if ($ticket && $ticket->status === 'paid') {
            $this->setFlash('success', 'You are already registered.');
            $this->redirect('event_details.php?id=' . $eventId);
        }

        if (!$this->events->reserveSeat($eventId)) {
            $this->setFlash('error', 'No tickets available.');
            $this->redirect('event_details.php?id=' . $eventId);
        }

        $this->events->createParticipant($eventId, $userId);
        $ticketId = $this->events->createTicket($eventId, $userId, 0.0, 1, 'paid');

        $user = $this->users->getById($userId);
        if ($ticketId > 0 && $user) {
            $ticket = $this->events->findTicket($eventId, $userId);
            if ($ticket) {
                $emailService = new EmailService();
                $emailService->sendTicketEmail($user->email, $user->name ?? $user->email, $event, $ticket);
            }
        }

        $this->setFlash('success', 'You are registered. Ticket sent to your email.');
        $this->redirect('event_details.php?id=' . $eventId);
    }

    public function showPaymentForm(): void
    {
        $this->startSession();

        $eventId = (int) ($_GET['id'] ?? 0);
        if ($eventId <= 0) {
            $this->redirect('events.php');
        }

        $event = $this->events->getById($eventId);
        if (!$event || (int) $event->is_paid !== 1) {
            $this->redirect('event_details.php?id=' . $eventId);
        }

        require __DIR__ . '/../../frontend/views/events/payment.php';
    }

    public function completePayment(): void
    {
        $this->startSession();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('events.php');
        }

        $eventId = (int) ($_POST['event_id'] ?? 0);
        $userId = (int) ($_SESSION['user_id'] ?? 0);
        if ($eventId <= 0 || $userId <= 0) {
            $this->redirect('events.php');
        }

        $event = $this->events->getById($eventId);
        if (!$event) {
            $this->setFlash('error', 'Event not found.');
            $this->redirect('events.php');
        }

        $ticket = $this->events->findTicket($eventId, $userId);
        if ($ticket && $ticket->status === 'paid') {
            $this->setFlash('success', 'You are already registered.');
            $this->redirect('event_details.php?id=' . $eventId);
        }

        if (!$this->events->reserveSeat($eventId)) {
            $this->setFlash('error', 'No tickets available.');
            $this->redirect('event_details.php?id=' . $eventId);
        }

        $this->finalizePaidRegistration($event, $userId, 'manual', null, null);
    }

    public function completePaypalPayment(string $orderId): void
    {
        $this->startSession();

        $eventId = (int) ($_POST['event_id'] ?? 0);
        $userId = (int) ($_SESSION['user_id'] ?? 0);
        if ($eventId <= 0 || $userId <= 0 || $orderId === '') {
            $this->redirect('events.php');
        }

        $event = $this->events->getById($eventId);
        if (!$event) {
            $this->setFlash('error', 'Event not found.');
            $this->redirect('events.php');
        }

        $ticket = $this->events->findTicket($eventId, $userId);
        if ($ticket && $ticket->status === 'paid') {
            $this->setFlash('success', 'You are already registered.');
            $this->redirect('event_details.php?id=' . $eventId);
        }

        if (!$this->events->reserveSeat($eventId)) {
            $this->setFlash('error', 'No tickets available.');
            $this->redirect('event_details.php?id=' . $eventId);
        }

        $paypalLogs = new PayPalLogRepository();
        $payload = json_encode(['order_id' => $orderId], JSON_UNESCAPED_SLASHES);
        $paypalLogs->logTransaction($userId, $eventId, $orderId, 'completed', $payload, (float) $event->price);

        $this->finalizePaidRegistration($event, $userId, 'paypal_sandbox', $orderId, $payload);
    }

    public function leaveEvent(): void
    {
        $this->startSession();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('events.php');
        }

        $eventId = (int) ($_POST['event_id'] ?? 0);
        $userId = (int) ($_SESSION['user_id'] ?? 0);
        if ($eventId <= 0 || $userId <= 0) {
            $this->redirect('events.php');
        }

        $event = $this->events->getById($eventId);
        if (!$event) {
            $this->setFlash('error', 'Event not found.');
            $this->redirect('events.php');
        }

        $participant = $this->events->getParticipant($eventId, $userId);
        if (!$participant || $participant->status !== 'joined') {
            $this->setFlash('error', 'You are not registered for this event.');
            $this->redirect('event_details.php?id=' . $eventId);
        }

        $cancelled = $this->events->cancelParticipant($eventId, $userId);

        if ($cancelled) {
            $this->events->cancelTicket($eventId, $userId);
            $this->events->releaseSeat($eventId);
            $this->setFlash('success', 'You have left the event.');
            $this->redirect('event_details.php?id=' . $eventId);
        }

        $this->setFlash('error', 'Failed to leave event.');
        $this->redirect('event_details.php?id=' . $eventId);
    }

    public function createEvent(): void
    {
        $this->startSession();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $event = null;
            $formAction = 'event_create.php';
            require __DIR__ . '/../../frontend/views/admin/event_form.php';
            return;
        }

        $event = $this->buildEventFromRequest();
        if (!$event) {
            $this->redirect('event_create.php');
        }

        $event->created_by = (int) ($_SESSION['user_id'] ?? 0);
        $eventId = $this->events->create($event);

        if ($eventId > 0) {
            $this->setFlash('success', 'Event created successfully.');
            $this->redirect('events.php');
        }

        $this->setFlash('error', 'Failed to create event.');
        $this->redirect('event_create.php');
    }

    public function editEvent(): void
    {
        $this->startSession();

        $eventId = (int) ($_GET['id'] ?? ($_POST['id'] ?? 0));
        if ($eventId <= 0) {
            $this->setFlash('error', 'Invalid event.');
            $this->redirect('events.php');
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $event = $this->events->getById($eventId);
            if (!$event) {
                $this->setFlash('error', 'Event not found.');
                $this->redirect('events.php');
            }

            $formAction = 'event_edit.php?id=' . $eventId;
            require __DIR__ . '/../../frontend/views/admin/event_form.php';
            return;
        }

        $event = $this->buildEventFromRequest();
        if (!$event) {
            $this->redirect('event_edit.php?id=' . $eventId);
        }

        $event->id = $eventId;
        $updated = $this->events->update($event);

        if ($updated) {
            $this->setFlash('success', 'Event updated.');
            $this->redirect('events.php');
        }

        $this->setFlash('error', 'Failed to update event.');
        $this->redirect('event_edit.php?id=' . $eventId);
    }

    public function deleteEvent(): void
    {
        $this->startSession();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('events.php');
        }

        $eventId = (int) ($_POST['id'] ?? 0);
        if ($eventId <= 0) {
            $this->setFlash('error', 'Invalid event.');
            $this->redirect('events.php');
        }

        $deleted = $this->events->delete($eventId);
        if ($deleted) {
            $this->setFlash('success', 'Event deleted.');
            $this->redirect('events.php');
        }

        $this->setFlash('error', 'Failed to delete event.');
        $this->redirect('events.php');
    }

    private function buildEventFromRequest(): ?Event
    {
        $title = trim($_POST['title'] ?? '');
        $category = trim($_POST['category'] ?? 'General');
        $description = trim($_POST['description'] ?? '');
        $eventDate = trim($_POST['event_date'] ?? '');
        $eventTime = trim($_POST['event_time'] ?? '');
        $location = trim($_POST['location'] ?? '');
        $totalTickets = (int) ($_POST['total_tickets'] ?? 0);
        $availableTickets = (int) ($_POST['available_tickets'] ?? 0);
        $isPaid = isset($_POST['is_paid']) ? (int) $_POST['is_paid'] : 0;
        $price = (float) ($_POST['price'] ?? 0);

        if ($title === '' || $eventDate === '' || $eventTime === '' || $location === '') {
            $this->setFlash('error', 'Title, date, time, and location are required.');
            return null;
        }

        if ($totalTickets < 0 || $availableTickets < 0 || $availableTickets > $totalTickets) {
            $this->setFlash('error', 'Ticket counts are invalid.');
            return null;
        }

        if ($isPaid === 0) {
            $price = 0;
        }

        $event = new Event([
            'title' => $title,
            'category' => $category !== '' ? $category : 'General',
            'description' => $description !== '' ? $description : null,
            'event_date' => $eventDate,
            'event_time' => $eventTime,
            'location' => $location,
            'total_tickets' => $totalTickets,
            'available_tickets' => $availableTickets,
            'price' => $price,
            'is_paid' => $isPaid ? 1 : 0,
        ]);

        return $event;
    }

    private function startSession(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    private function setFlash(string $key, string $message): void
    {
        $this->startSession();
        $_SESSION['flash'][$key] = $message;
    }

    private function redirect(string $path): void
    {
        header('Location: ' . $path);
        exit;
    }

    private function finalizePaidRegistration(Event $event, int $userId, string $provider, ?string $providerPaymentId, ?string $requestPayload): void
    {
        $eventId = (int) $event->id;

        $participantCreated = $this->events->createParticipant($eventId, $userId);
        if (!$participantCreated) {
            $this->events->releaseSeat($eventId);
            $this->setFlash('error', 'Failed to register for event. Please try again.');
            $this->redirect('event_details.php?id=' . $eventId);
            return;
        }

        $ticketId = $this->events->createTicket($eventId, $userId, (float) $event->price, 1, 'paid');
        if ($ticketId <= 0) {
            $this->events->cancelParticipant($eventId, $userId);
            $this->events->releaseSeat($eventId);
            $this->setFlash('error', 'Failed to create ticket. Please try again.');
            $this->redirect('event_details.php?id=' . $eventId);
            return;
        }

        $payment = new Payment([
            'ticket_id' => $ticketId,
            'user_id' => $userId,
            'provider' => $provider,
            'provider_payment_id' => $providerPaymentId,
            'amount' => (float) $event->price,
            'currency' => 'USD',
            'status' => 'succeeded',
            'request_payload' => $requestPayload,
            'response_payload' => null,
        ]);
        $this->events->createPayment($payment);

        $user = $this->users->getById($userId);
        if ($user) {
            $ticket = $this->events->findTicket($eventId, $userId);
            if ($ticket) {
                $emailService = new EmailService();
                $emailService->sendTicketEmail($user->email, $user->name ?? $user->email, $event, $ticket);
            }
        }

        $this->setFlash('success', 'Payment completed. Ticket sent to your email.');
        $this->redirect('event_details.php?id=' . $eventId);
    }
}
