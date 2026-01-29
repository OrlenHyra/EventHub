<?php
require_once __DIR__ . '/../backend/middleware/auth.php';
require_once __DIR__ . '/../backend/controllers/EventController.php';

require_any_role(['admin', 'user']);

$controller = new EventController();
$controller->listEvents();
