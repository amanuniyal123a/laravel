<?php

namespace App\Interfaces;

interface PaymentGatewayInterface
{
    public function createOrder(array $data): array;

    public function verifyPayment(array $data): bool;
}
