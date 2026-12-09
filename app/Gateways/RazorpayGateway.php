<?php

namespace App\Gateways;

use App\Interfaces\PaymentGatewayInterface;
use Razorpay\Api\Api;

class RazorpayGateway implements PaymentGatewayInterface
{
    protected Api $razorpay;

    public function __construct()
    {
        $this->razorpay = new Api(
            config('services.razorpay.key'),
            config('services.razorpay.secret')
        );
    }

    public function createOrder(array $data): array
    {
        $order = $this->razorpay->order->create([
            'amount'   => $data['amount'],
            'currency' => $data['currency'] ?? 'INR',
            'receipt'  => $data['receipt'],
        ]);

        return $order->toArray();
    }

    public function verifyPayment(array $data): bool
    {
        try {
            $this->razorpay->utility->verifyPaymentSignature([
                'razorpay_order_id'   => $data['order_id'],
                'razorpay_payment_id' => $data['payment_id'],
                'razorpay_signature'  => $data['signature'],
            ]);

            return true;

        } catch (\Throwable $e) {
            return false;
        }
    }
}
