<?php

namespace App\Http\Controllers;

use App\Models\PaymentTransaction;
use App\Models\ServiceRequest;
use App\Services\MidtransService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    public function __construct(private MidtransService $midtransService) {}

    public function create(ServiceRequest $serviceRequest): JsonResponse
    {
        abort_unless(auth()->id() === $serviceRequest->customer_id, 403);
        abort_unless(config('services.midtrans.server_key') && config('services.midtrans.client_key'), 422, 'Midtrans belum dikonfigurasi.');

        $serviceRequest->loadMissing(['customer', 'userAddress']);
        $orderId = $serviceRequest->midtrans_order_id ?: 'TUKANGIN-REQ-'.$serviceRequest->id.'-'.now()->format('YmdHis');

        $transaction = $this->midtransService->createTransaction($serviceRequest, $orderId);

        $serviceRequest->update([
            'midtrans_order_id' => $orderId,
            'snap_token' => $transaction['token'],
            'snap_redirect_url' => $transaction['redirect_url'],
        ]);

        PaymentTransaction::query()->updateOrCreate(
            ['order_id' => $orderId],
            [
                'service_request_id' => $serviceRequest->id,
                'user_id' => $serviceRequest->customer_id,
                'amount' => $serviceRequest->budget_estimate ?: 10000,
                'status' => PaymentTransaction::STATUS_PENDING,
                'payment_type' => $serviceRequest->payment_method,
                'payload' => $transaction,
            ],
        );

        return response()->json($transaction);
    }

    public function notification(Request $request): Response
    {
        $notification = $this->midtransService->handleNotification();
        $orderId = (string) $notification->order_id;
        $transactionStatus = (string) $notification->transaction_status;
        $paymentStatus = $this->midtransService->mapPaymentStatus($transactionStatus, $notification->fraud_status ?? null);

        $paymentTransaction = PaymentTransaction::query()->where('order_id', $orderId)->firstOrFail();
        $paymentTransaction->loadMissing('serviceRequest');

        $paymentTransaction->update([
            'status' => $paymentStatus,
            'payment_type' => $notification->payment_type ?? $paymentTransaction->payment_type,
            'transaction_id' => $notification->transaction_id ?? $paymentTransaction->transaction_id,
            'payload' => $request->all(),
        ]);

        $paymentTransaction->serviceRequest->update([
            'payment_status' => $paymentStatus === PaymentTransaction::STATUS_PAID
                ? ServiceRequest::PAYMENT_STATUS_PAID
                : ($paymentStatus === PaymentTransaction::STATUS_FAILED ? ServiceRequest::PAYMENT_STATUS_FAILED : ServiceRequest::PAYMENT_STATUS_PENDING),
        ]);

        Log::info('Midtrans notification received.', [
            'order_id' => $orderId,
            'transaction_status' => $transactionStatus,
            'mapped_status' => $paymentStatus,
        ]);

        return response('OK', 200);
    }
}
