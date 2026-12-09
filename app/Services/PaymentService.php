<?php

namespace App\Services;

use App\Interfaces\PaymentGatewayInterface;

class PaymentService
{
    protected PaymentGatewayInterface $gateway;

    public function __construct(PaymentGatewayInterface $gateway)
    {
        $this->gateway = $gateway;
    }

    public function createPaymentOrder(array $data): array
    {
        return $this->gateway->createOrder($data);
    }

    public function verifyPayment(array $data): bool
    {
        return $this->gateway->verifyPayment($data);
    }
}
