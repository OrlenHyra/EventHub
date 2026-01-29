<?php
require_once __DIR__ . '/../../backend/middleware/auth.php';
require_once __DIR__ . '/../../backend/controllers/EventController.php';

require_role('admin');

$controller = new EventController();
$controller->showAdminEvent();
