<?php

require_once __DIR__ . '/../services/UserService.php';
require_once __DIR__ . '/../services/EmailService.php';
require_once __DIR__ . '/../repositories/LoginAttemptRepository.php';

class AuthController
{
    private UserService $users;
    private LoginAttemptRepository $loginAttempts;

    public function __construct(?UserService $users = null)
    {
        $this->users = $users ?? new UserService();
        $this->loginAttempts = new LoginAttemptRepository();
    }

    public function login(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            if ($this->attemptRememberLogin()) {
                $this->redirectByRole($_SESSION['role'] ?? null);
            }
            $this->showLogin();
            return;
        }

        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $remember = isset($_POST['remember']);

        if ($email === '' || $password === '') {
            $this->setFlash('error', 'Email and password are required.');
            $this->redirect('login.php');
        }

        if ($this->loginAttempts->isLockedOut($email, 7, 30)) {
            $this->loginAttempts->recordAttempt($email, false);
            $this->setFlash('error', 'Account temporarily locked due to too many failed login attempts. Please try again after 30 minutes.');
            $this->redirect('login.php');
        }

        $user = $this->users->getByEmail($email);

        if (!$user || !password_verify($password, $user->password)) {
            $this->loginAttempts->recordAttempt($email, false, $user ? $user->id : null);
            $this->setFlash('error', 'Invalid credentials.');
            $this->redirect('login.php');
        }

        if ((int) $user->is_verified !== 1) {
            $this->loginAttempts->recordAttempt($email, false, $user->id);
            $this->setFlash('error', 'Please verify your email first.');
            $this->redirect('login.php');
        }

        $this->loginAttempts->clearFailedAttempts($email);

        $this->loginAttempts->recordAttempt($email, true, $user->id);

        $this->establishSession($user);

        if ($remember) {
            $token = bin2hex(random_bytes(32));
            $tokenHash = hash('sha256', $token);
            $expiresAt = date('Y-m-d H:i:s', time() + 60 * 60 * 24 * 30);

            $this->users->storeRememberToken((int) $user->id, $tokenHash, $expiresAt);
            setcookie('remember_token', $token, time() + 60 * 60 * 24 * 30, '/', '', false, true);
        }

        $this->redirectByRole($user->role);
    }

    public function register(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->showRegister();
            return;
        }

        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $name = trim($_POST['name'] ?? '');

        if ($email === '' || $password === '') {
            $this->setFlash('error', 'Email and password are required.');
            $this->redirect('register.php');
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->setFlash('error', 'Please enter a valid email.');
            $this->redirect('register.php');
        }

        if ($this->users->getByEmail($email)) {
            $this->setFlash('error', 'Email already registered.');
            $this->redirect('register.php');
        }

        $userId = $this->users->register($email, $password, $name !== '' ? $name : null);

        if ($userId <= 0) {
            $this->setFlash('error', 'Registration failed.');
            $this->redirect('register.php');
        }

        $user = $this->users->getById($userId);
        if (!$user) {
            $this->setFlash('error', 'Registration failed.');
            $this->redirect('register.php');
        }

        $emailService = new EmailService();
        $emailSent = $emailService->sendVerificationEmail(
            $user->email,
            $user->name ?? $user->email,
            $user->verification_code
        );

        if ($emailSent) {
            $this->startSession();
            $_SESSION['pending_verification_email'] = $user->email;
            $_SESSION['verification_mode'] = 'register';
            $this->setFlash('success', 'Account created! Please check your email for the verification code.');
            $this->redirect('verify.php');
        } else {
            $this->setFlash('error', 'Account created but failed to send verification email. Please contact support.');
            $this->redirect('register.php');
        }
    }

    public function verify(): void
    {
        $this->startSession();
        $mode = $_SESSION['verification_mode'] ?? ($_GET['mode'] ?? 'register');
        if (!in_array($mode, ['register', 'reset'], true)) {
            $mode = 'register';
        }
        $_SESSION['verification_mode'] = $mode;

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->showVerify();
            return;
        }

        $code = trim($_POST['code'] ?? '');

        if ($code === '') {
            $this->setFlash(
                'error',
                $mode === 'reset'
                    ? 'Please enter the reset code.'
                    : 'Please enter the verification code.'
            );
            $this->redirect($mode === 'reset' ? 'verify.php?mode=reset' : 'verify.php');
        }

        if (strlen($code) !== 6 || !ctype_digit($code)) {
            $this->setFlash(
                'error',
                $mode === 'reset'
                    ? 'Reset code must be 6 digits.'
                    : 'Verification code must be 6 digits.'
            );
            $this->redirect($mode === 'reset' ? 'verify.php?mode=reset' : 'verify.php');
        }

        if ($mode === 'reset') {
            $email = trim($_SESSION['pending_reset_email'] ?? ($_POST['email'] ?? ''));

            if ($email === '') {
                $this->setFlash('error', 'Please enter your email.');
                $this->redirect('verify.php?mode=reset');
            }

            $user = $this->users->getByEmailAndCode($email, $code);

            if (!$user) {
                $this->setFlash('error', 'Invalid or expired reset code.');
                $this->redirect('verify.php?mode=reset');
            }

            $_SESSION['password_reset_user_id'] = $user->id;
            unset($_SESSION['pending_reset_email'], $_SESSION['verification_mode']);
            $this->redirect('reset_password.php');
        }

        if ($this->users->verifyEmailByCode($code)) {
            unset($_SESSION['pending_verification_email'], $_SESSION['verification_mode']);
            $this->setFlash('success', 'Email verified successfully! You can now log in.');
            $this->redirect('login.php');
        }

        $this->setFlash('error', 'Invalid or expired verification code. Please try again.');
        $this->redirect('verify.php');
    }

    public function forgotPassword(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->showForgotPassword();
            return;
        }

        $email = trim($_POST['email'] ?? '');

        if ($email === '') {
            $this->setFlash('error', 'Email is required.');
            $this->redirect('forgot_password.php');
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->setFlash('error', 'Please enter a valid email.');
            $this->redirect('forgot_password.php');
        }

        $user = $this->users->getByEmail($email);

        if ($user) {
            $code = $this->users->setVerificationCode((int) $user->id);
            $emailService = new EmailService();
            $emailSent = $emailService->sendPasswordResetEmail(
                $user->email,
                $user->name ?? $user->email,
                $code
            );

            if ($emailSent) {
                $this->startSession();
                $_SESSION['pending_reset_email'] = $user->email;
                $_SESSION['verification_mode'] = 'reset';
                $this->setFlash('success', 'Reset code sent. Please check your email.');
                $this->redirect('verify.php?mode=reset');
            }
        }

        $this->setFlash('success', 'If an account exists, a reset code has been sent.');
        $_SESSION['verification_mode'] = 'reset';
        $this->redirect('verify.php?mode=reset');
    }

    public function resetPassword(): void
    {
        $this->startSession();

        if (!isset($_SESSION['password_reset_user_id'])) {
            $this->setFlash('error', 'Please verify your reset code first.');
            $this->redirect('forgot_password.php');
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->showResetPassword();
            return;
        }

        $password = $_POST['password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        if ($password === '' || $confirmPassword === '') {
            $this->setFlash('error', 'Password and confirmation are required.');
            $this->redirect('reset_password.php');
        }

        if ($password !== $confirmPassword) {
            $this->setFlash('error', 'Passwords do not match.');
            $this->redirect('reset_password.php');
        }

        if (strlen($password) < 6) {
            $this->setFlash('error', 'Password must be at least 6 characters.');
            $this->redirect('reset_password.php');
        }

        $userId = (int) $_SESSION['password_reset_user_id'];
        $updated = $this->users->updatePassword($userId, $password);

        if ($updated) {
            $this->users->clearVerificationCode($userId);
            unset($_SESSION['password_reset_user_id']);
            $this->setFlash('success', 'Password updated successfully. You can log in now.');
            $this->redirect('login.php');
        }

        $this->setFlash('error', 'Failed to update password. Please try again.');
        $this->redirect('reset_password.php');
    }

    private function showVerify(): void
    {
        require __DIR__ . '/../../frontend/views/auth/verify.php';
    }

    private function showForgotPassword(): void
    {
        require __DIR__ . '/../../frontend/views/auth/forgot_password.php';
    }

    private function showResetPassword(): void
    {
        require __DIR__ . '/../../frontend/views/auth/reset_password.php';
    }

    public function logout(): void
    {
        $this->startSession();

        if (!empty($_COOKIE['remember_token'])) {
            $tokenHash = hash('sha256', $_COOKIE['remember_token']);
            $this->users->deleteRememberToken($tokenHash);
            setcookie('remember_token', '', time() - 3600, '/', '', false, true);
        }

        $_SESSION = [];
        session_destroy();

        $this->redirect('login.php');
    }

    private function showLogin(): void
    {
        require __DIR__ . '/../../frontend/views/auth/login.php';
    }

    private function showRegister(): void
    {
        require __DIR__ . '/../../frontend/views/auth/register.php';
    }

    private function attemptRememberLogin(): bool
    {
        if (empty($_COOKIE['remember_token'])) {
            return false;
        }

        $tokenHash = hash('sha256', $_COOKIE['remember_token']);
        $user = $this->users->findByRememberToken($tokenHash);

        if (!$user || (int) $user->is_verified !== 1) {
            $this->users->deleteRememberToken($tokenHash);
            setcookie('remember_token', '', time() - 3600, '/', '', false, true);
            return false;
        }

        $this->establishSession($user);
        return true;
    }

    private function establishSession(User $user): void
    {
        $this->startSession();
        $_SESSION['user_id'] = $user->id;
        $_SESSION['role'] = $user->role;
        $_SESSION['email'] = $user->email;
        $_SESSION['last_activity'] = time();
    }

    private function redirectByRole(?string $role): void
    {
        if ($role === 'admin') {
            $this->redirect('admin/users.php');
        }

        $this->redirect('profile.php');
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
