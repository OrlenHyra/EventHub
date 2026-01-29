<?php

class EventParticipant
{
    public ?int $id = null;
    public int $event_id = 0;
    public int $user_id = 0;
    public string $status = 'joined';
    public ?string $joined_at = null;
    public ?string $left_at = null;

    public function __construct(array $data = [])
    {
        $this->id = isset($data['id']) ? (int) $data['id'] : null;
        $this->event_id = isset($data['event_id']) ? (int) $data['event_id'] : $this->event_id;
        $this->user_id = isset($data['user_id']) ? (int) $data['user_id'] : $this->user_id;
        $this->status = $data['status'] ?? $this->status;
        $this->joined_at = $data['joined_at'] ?? $this->joined_at;
        $this->left_at = $data['left_at'] ?? $this->left_at;
    }
}
