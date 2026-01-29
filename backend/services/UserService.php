<?php

require_once __DIR__ . '/../repositories/UserRepository.php';

class UserService
{
    private UserRepository $users;

    public function __construct(?UserRepository $users = null)
    {
        $this->users = $users ?? new UserRepository();
    }

    public function register(string $email, string $password, ?string $name = null, string $role = 'user'): int
    {
        $user = new User([
            'email' => $email,
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'role' => $role,
            'is_verified' => 0,
            'verification_code' => $this->generateVerificationCode(),
            'name' => $name,
        ]);

        return $this->users->create($user);
    }

    public function verifyEmailByCode(string $code): bool
    {
        return $this->users->verifyByCode($code);
    }

    public function setVerificationCode(int $userId): string
    {
        $code = $this->generateVerificationCode();
        $this->users->setVerificationCode($userId, $code);

        return $code;
    }

    public function clearVerificationCode(int $userId): bool
    {
        return $this->users->clearVerificationCode($userId);
    }

    public function getByEmailAndCode(string $email, string $code): ?User
    {
        return $this->users->findByEmailAndCode($email, $code);
    }

    public function getByEmail(string $email): ?User
    {
        return $this->users->findByEmail($email);
    }

    public function getById(int $id): ?User
    {
        return $this->users->findById($id);
    }

    public function updateProfile(int $id, ?string $name, ?string $profileImage): bool
    {
        return $this->users->updateProfile($id, $name, $profileImage);
    }

    public function updatePassword(int $id, string $newPassword): bool
    {
        $hash = password_hash($newPassword, PASSWORD_DEFAULT);

        return $this->users->updatePassword($id, $hash);
    }

    public function updateRole(int $id, string $role): bool
    {
        return $this->users->updateRole($id, $role);
    }

    public function storeRememberToken(int $userId, string $tokenHash, string $expiresAt): bool
    {
        return $this->users->storeRememberToken($userId, $tokenHash, $expiresAt);
    }

    public function findByRememberToken(string $tokenHash): ?User
    {
        return $this->users->findByRememberToken($tokenHash);
    }

    public function deleteRememberToken(string $tokenHash): bool
    {
        return $this->users->deleteRememberToken($tokenHash);
    }

    public function listUsers(array $filters = []): array
    {
        return $this->users->findAll($filters);
    }

    private function generateVerificationCode(): string
    {
        return str_pad((string) random_int(100000, 999999), 6, '0', STR_PAD_LEFT);
    }
}
