<?php
require_once __DIR__ . '/../backend/middleware/auth.php';
require_once __DIR__ . '/../backend/controllers/EventController.php';

require_role('user');

$controller = new EventController();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $raw = file_get_contents('php://input');
    $data = json_decode($raw ?? '', true);
    if (is_array($data) && !empty($data['orderID'])) {
        $_POST['event_id'] = $data['event_id'] ?? $_POST['event_id'] ?? null;
        $controller->completePaypalPayment((string) $data['orderID']);
        return;
    }

    $controller->completePayment();
    return;
}

$controller->showPaymentForm();
