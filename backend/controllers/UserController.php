<?php

require_once __DIR__ . '/../services/UserService.php';

class UserController
{
    private UserService $users;

    public function __construct(?UserService $users = null)
    {
        $this->users = $users ?? new UserService();
    }

    public function profile(): void
    {
        $this->startSession();

        $userId = (int) ($_SESSION['user_id'] ?? 0);
        if ($userId <= 0) {
            $this->redirect('login.php');
        }

        $user = $this->users->getById($userId);
        if (!$user) {
            $this->redirect('login.php');
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            require __DIR__ . '/../../frontend/views/profile/profile.php';
            return;
        }

        $nameInput = trim($_POST['name'] ?? '');
        $name = $nameInput !== '' ? $nameInput : $user->name;
        $profileImage = $user->profile_image;

        $removeImage = isset($_POST['remove_image']) && $_POST['remove_image'] === '1';
        if ($removeImage && $profileImage) {
            $this->deleteProfileImage($profileImage);
            $profileImage = null;
        }

        if (!empty($_FILES['profile_image']) && $_FILES['profile_image']['error'] !== UPLOAD_ERR_NO_FILE) {
            $upload = $this->handleProfileUpload($_FILES['profile_image']);
            if ($upload['error']) {
                $this->setFlash('error', $upload['error']);
                $this->redirect('profile.php');
            }
            if ($profileImage) {
                $this->deleteProfileImage($profileImage);
            }
            $profileImage = $upload['path'];
        }

        $updated = $this->users->updateProfile($userId, $name, $profileImage);
        if ($updated) {
            $this->setFlash('success', 'Profile updated.');
            $this->redirect('profile.php');
        }

        $this->setFlash('error', 'Failed to update profile.');
        $this->redirect('profile.php');
    }

    private function handleProfileUpload(array $file): array
    {
        if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
            return ['error' => 'Upload failed.', 'path' => null];
        }

        $maxBytes = 2 * 1024 * 1024;
        if (($file['size'] ?? 0) > $maxBytes) {
            return ['error' => 'Image must be under 2MB.', 'path' => null];
        }

        $allowed = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/gif' => 'gif',
        ];
        $mime = mime_content_type($file['tmp_name']);
        if (!isset($allowed[$mime])) {
            return ['error' => 'Only JPG, PNG, or GIF images are allowed.', 'path' => null];
        }

        $ext = $allowed[$mime];
        $filename = 'profile_' . uniqid('', true) . '.' . $ext;
        $targetDir = __DIR__ . '/../../uploads/profiles';
        $targetPath = $targetDir . '/' . $filename;

        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0775, true);
        }

        if (!move_uploaded_file($file['tmp_name'], $targetPath)) {
            return ['error' => 'Failed to save image.', 'path' => null];
        }

        return ['error' => null, 'path' => 'uploads/profiles/' . $filename];
    }

    private function deleteProfileImage(string $path): void
    {
        if (strpos($path, 'uploads/profiles/') !== 0) {
            return;
        }

        $fullPath = __DIR__ . '/../../' . $path;
        if (is_file($fullPath)) {
            unlink($fullPath);
        }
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
}
