<?php
require_once __DIR__ . '/../backend/middleware/auth.php';
require_once __DIR__ . '/../backend/controllers/UserController.php';

require_role('user');

$controller = new UserController();
$controller->profile();
