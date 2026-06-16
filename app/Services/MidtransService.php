<?php

namespace App\Services;

use App\Models\PaymentTransaction;
use App\Models\ServiceRequest;
use Midtrans\Config;
use Midtrans\Notification;
use Midtrans\Snap;

class MidtransService
{
    public function __construct()
    {
        Config::$serverKey = (string) config('services.midtrans.server_key');
        Config::$clientKey = (string) config('services.midtrans.client_key');
        Config::$isProduction = (bool) config('services.midtrans.is_production', false);
        Config::$isSanitized = (bool) config('services.midtrans.is_sanitized', true);
        Config::$is3ds = (bool) config('services.midtrans.is_3ds', true);
    }

    /**
     * @return array{token: string, redirect_url: string}
     */
    public function createTransaction(ServiceRequest $serviceRequest, string $orderId): array
    {
        $customer = $serviceRequest->customer;
        $address = $serviceRequest->userAddress;

        $payload = [
            'transaction_details' => [
                    'order_id' => $orderId,
                'gross_amount' => $serviceRequest->budget_estimate ?: 10000,
            ],
            'customer_details' => [
                'first_name' => $customer->name,
                'email' => $customer->email,
                'phone' => $customer->phone_number,
                'billing_address' => $address === null ? null : [
                    'first_name' => $address->recipient_name,
                    'phone' => $address->phone_number,
                    'address' => $address->full_address,
                    'city' => $address->city,
                    'postal_code' => $address->postal_code,
                    'country_code' => 'IDN',
                ],
            ],
            'item_details' => [[
                'id' => 'service-request-'.$serviceRequest->id,
                'price' => $serviceRequest->budget_estimate ?: 10000,
                'quantity' => 1,
                'name' => $serviceRequest->title,
            ]],
        ];

        $transaction = Snap::createTransaction($payload);

        return [
            'token' => $transaction->token,
            'redirect_url' => $transaction->redirect_url,
        ];
    }

    public function handleNotification(): Notification
    {
        return new Notification();
    }

    public function mapPaymentStatus(string $transactionStatus, ?string $fraudStatus = null): string
    {
        if (in_array($transactionStatus, ['capture', 'settlement'], true) && ($fraudStatus === null || $fraudStatus === 'accept')) {
            return PaymentTransaction::STATUS_PAID;
        }

        if (in_array($transactionStatus, ['deny', 'cancel', 'expire', 'failure'], true)) {
            return PaymentTransaction::STATUS_FAILED;
        }

        return PaymentTransaction::STATUS_PENDING;
    }
}
