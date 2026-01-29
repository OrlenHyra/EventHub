<?php
require_once __DIR__ . '/../../backend/middleware/auth.php';
require_once __DIR__ . '/../../backend/controllers/AdminController.php';

require_role('admin');

$controller = new AdminController();
$controller->updateUserRole();
