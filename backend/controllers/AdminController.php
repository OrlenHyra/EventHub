<?php

require_once __DIR__ . '/../services/UserService.php';

class AdminController
{
    private UserService $users;

    public function __construct(?UserService $users = null)
    {
        $this->users = $users ?? new UserService();
    }

    public function listUsers(): void
    {
        $filters = [
            'q' => trim($_GET['q'] ?? ''),
            'role' => trim($_GET['role'] ?? ''),
            'verified' => trim($_GET['verified'] ?? ''),
            'created_from' => trim($_GET['created_from'] ?? ''),
            'created_to' => trim($_GET['created_to'] ?? ''),
            'sort' => $_GET['sort'] ?? [],
            'direction' => $_GET['direction'] ?? [],
        ];
        $users = $this->users->listUsers($filters);
        require __DIR__ . '/../../frontend/views/admin/users.php';
    }

    public function updateUserRole(): void
    {
        $this->startSession();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('admin/users.php');
        }

        $userId = (int) ($_POST['user_id'] ?? 0);
        $role = trim($_POST['role'] ?? '');

        if ($userId <= 0) {
            $this->setFlash('error', 'Invalid user.');
            $this->redirect('admin/users.php');
        }

        if (!in_array($role, ['user', 'admin'], true)) {
            $this->setFlash('error', 'Invalid role.');
            $this->redirect('admin/users.php');
        }

        $user = $this->users->getById($userId);
        if (!$user) {
            $this->setFlash('error', 'User not found.');
            $this->redirect('admin/users.php');
        }

        if ($user->role === 'admin') {
            $this->setFlash('error', 'You cannot change the role of an admin.');
            $this->redirect('admin/users.php');
        }

        if ($user->role === $role) {
            $this->setFlash('success', 'No role change needed.');
            $this->redirect('admin/users.php');
        }

        $updated = $this->users->updateRole($userId, $role);

        if ($updated) {
            $this->setFlash('success', 'User role updated.');
            $this->redirect('admin/users.php');
        }

        $this->setFlash('error', 'Failed to update role.');
        $this->redirect('admin/users.php');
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
        header('Location: ../' . ltrim($path, '/'));
        exit;
    }
}
