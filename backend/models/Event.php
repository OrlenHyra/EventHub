<?php

class Event
{
    public ?int $id = null;
    public string $title = '';
    public string $category = 'General';
    public ?string $description = null;
    public string $event_date = '';
    public string $event_time = '';
    public string $location = '';
    public int $total_tickets = 0;
    public int $available_tickets = 0;
    public float $price = 0.0;
    public int $is_paid = 0;
    public int $created_by = 0;
    public ?string $created_at = null;
    public ?string $updated_at = null;

    public function __construct(array $data = [])
    {
        $this->id = isset($data['id']) ? (int) $data['id'] : null;
        $this->title = $data['title'] ?? $this->title;
        $this->category = $data['category'] ?? $this->category;
        $this->description = $data['description'] ?? $this->description;
        $this->event_date = $data['event_date'] ?? $this->event_date;
        $this->event_time = $data['event_time'] ?? $this->event_time;
        $this->location = $data['location'] ?? $this->location;
        $this->total_tickets = isset($data['total_tickets']) ? (int) $data['total_tickets'] : $this->total_tickets;
        $this->available_tickets = isset($data['available_tickets']) ? (int) $data['available_tickets'] : $this->available_tickets;
        $this->price = isset($data['price']) ? (float) $data['price'] : $this->price;
        $this->is_paid = isset($data['is_paid']) ? (int) $data['is_paid'] : $this->is_paid;
        $this->created_by = isset($data['created_by']) ? (int) $data['created_by'] : $this->created_by;
        $this->created_at = $data['created_at'] ?? $this->created_at;
        $this->updated_at = $data['updated_at'] ?? $this->updated_at;
    }
}
