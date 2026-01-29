<?php

require_once __DIR__ . '/../models/Payment.php';

class PaymentRepository
{
    private function db(): PDO
    {
        static $pdo = null;

        if ($pdo instanceof PDO) {
            return $pdo;
        }

        require __DIR__ . '/../config/database.php';

        if (!isset($pdo) || !$pdo instanceof PDO) {
            throw new RuntimeException('Database connection not available.');
        }

        return $pdo;
    }

    public function create(Payment $payment): int
    {
        $pdo = $this->db();
        $stmt = $pdo->prepare(
            "INSERT INTO payments
            (ticket_id, user_id, provider, provider_payment_id, amount, currency, status, request_payload, response_payload)
            VALUES
            (:ticket_id, :user_id, :provider, :provider_payment_id, :amount, :currency, :status, :request_payload, :response_payload)"
        );
        $stmt->execute([
            'ticket_id' => $payment->ticket_id,
            'user_id' => $payment->user_id,
            'provider' => $payment->provider,
            'provider_payment_id' => $payment->provider_payment_id,
            'amount' => $payment->amount,
            'currency' => $payment->currency,
            'status' => $payment->status,
            'request_payload' => $payment->request_payload,
            'response_payload' => $payment->response_payload,
        ]);

        return (int) $pdo->lastInsertId();
    }
}
