<?php

class Ticket
{
    public ?int $id = null;
    public int $event_id = 0;
    public int $user_id = 0;
    public int $quantity = 1;
    public float $unit_price = 0.0;
    public float $total_price = 0.0;
    public string $status = 'pending';
    public ?string $created_at = null;
    public ?string $updated_at = null;

    public function __construct(array $data = [])
    {
        $this->id = isset($data['id']) ? (int) $data['id'] : null;
        $this->event_id = isset($data['event_id']) ? (int) $data['event_id'] : $this->event_id;
        $this->user_id = isset($data['user_id']) ? (int) $data['user_id'] : $this->user_id;
        $this->quantity = isset($data['quantity']) ? (int) $data['quantity'] : $this->quantity;
        $this->unit_price = isset($data['unit_price']) ? (float) $data['unit_price'] : $this->unit_price;
        $this->total_price = isset($data['total_price']) ? (float) $data['total_price'] : $this->total_price;
        $this->status = $data['status'] ?? $this->status;
        $this->created_at = $data['created_at'] ?? $this->created_at;
        $this->updated_at = $data['updated_at'] ?? $this->updated_at;
    }
}
