<?php

function require_auth(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    if (!empty($_SESSION['last_activity'])) {
        $timeoutSeconds = 15 * 60;
        $timeElapsed = time() - (int) $_SESSION['last_activity'];

        if ($timeElapsed > $timeoutSeconds) {
            $_SESSION = [];
            session_destroy();

            $scriptPath = $_SERVER['SCRIPT_NAME'] ?? '';
            $loginPath = (strpos($scriptPath, '/admin/') !== false) ? '../login.php' : 'login.php';
            header('Location: ' . $loginPath);
            exit;
        }
    }

    if (empty($_SESSION['user_id'])) {
        $scriptPath = $_SERVER['SCRIPT_NAME'] ?? '';
        $loginPath = (strpos($scriptPath, '/admin/') !== false) ? '../login.php' : 'login.php';
        header('Location: ' . $loginPath);
        exit;
    }

    $_SESSION['last_activity'] = time();
}

function require_role(string $role): void
{
    require_auth();

    if (empty($_SESSION['role']) || $_SESSION['role'] !== $role) {
        $scriptPath = $_SERVER['SCRIPT_NAME'] ?? '';
        $indexPath = (strpos($scriptPath, '/admin/') !== false) ? '../index.php' : 'index.php';
        header('Location: ' . $indexPath);
        exit;
    }
}

function require_any_role(array $roles): void
{
    require_auth();

    $role = $_SESSION['role'] ?? '';
    if (!in_array($role, $roles, true)) {
        $scriptPath = $_SERVER['SCRIPT_NAME'] ?? '';
        $indexPath = (strpos($scriptPath, '/admin/') !== false) ? '../index.php' : 'index.php';
        header('Location: ' . $indexPath);
        exit;
    }
}
