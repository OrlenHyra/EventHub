<?php

class User
{
    public ?int $id = null;
    public string $email = '';
    public string $password = '';
    public string $role = 'user';
    public int $is_verified = 0;
    public ?string $verification_code = null;
    public ?string $name = null;
    public ?string $profile_image = null;
    public ?string $created_at = null;
    public ?string $updated_at = null;

    public function __construct(array $data = [])
    {
        $this->id = isset($data['id']) ? (int) $data['id'] : null;
        $this->email = $data['email'] ?? $this->email;
        $this->password = $data['password'] ?? $this->password;
        $this->role = $data['role'] ?? $this->role;
        $this->is_verified = isset($data['is_verified']) ? (int) $data['is_verified'] : $this->is_verified;
        $this->verification_code = $data['verification_code'] ?? $this->verification_code;
        $this->name = $data['name'] ?? $this->name;
        $this->profile_image = $data['profile_image'] ?? $this->profile_image;
        $this->created_at = $data['created_at'] ?? $this->created_at;
        $this->updated_at = $data['updated_at'] ?? $this->updated_at;
    }
}
