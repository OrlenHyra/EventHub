<?php
session_start();

$userName = null;
$userRole = null;
$dashboardPath = null;

if (!empty($_SESSION['user_id'])) {
    require_once __DIR__ . '/../backend/services/UserService.php';
    $userService = new UserService();
    $user = $userService->getById((int) $_SESSION['user_id']);

    if ($user) {
        $userName = $user->name ?: $user->email;
        $userRole = $_SESSION['role'] ?? 'user';
        $dashboardPath = ($userRole === 'admin') ? 'admin/users.php' : 'profile.php';
    }
}

require_once __DIR__ . '/../frontend/views/home/index.php';
