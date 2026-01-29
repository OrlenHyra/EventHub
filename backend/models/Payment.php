<?php

class Payment
{
    public ?int $id = null;
    public int $ticket_id = 0;
    public int $user_id = 0;
    public string $provider = '';
    public ?string $provider_payment_id = null;
    public float $amount = 0.0;
    public string $currency = 'USD';
    public string $status = 'initiated';
    public ?string $request_payload = null;
    public ?string $response_payload = null;
    public ?string $created_at = null;
    public ?string $updated_at = null;

    public function __construct(array $data = [])
    {
        $this->id = isset($data['id']) ? (int) $data['id'] : null;
        $this->ticket_id = isset($data['ticket_id']) ? (int) $data['ticket_id'] : $this->ticket_id;
        $this->user_id = isset($data['user_id']) ? (int) $data['user_id'] : $this->user_id;
        $this->provider = $data['provider'] ?? $this->provider;
        $this->provider_payment_id = $data['provider_payment_id'] ?? $this->provider_payment_id;
        $this->amount = isset($data['amount']) ? (float) $data['amount'] : $this->amount;
        $this->currency = $data['currency'] ?? $this->currency;
        $this->status = $data['status'] ?? $this->status;
        $this->request_payload = $data['request_payload'] ?? $this->request_payload;
        $this->response_payload = $data['response_payload'] ?? $this->response_payload;
        $this->created_at = $data['created_at'] ?? $this->created_at;
        $this->updated_at = $data['updated_at'] ?? $this->updated_at;
    }
}
