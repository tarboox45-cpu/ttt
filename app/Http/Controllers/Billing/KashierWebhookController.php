<?php

namespace App\Http\Controllers\Billing;

use App\Enums\PaymentStatus;
use App\Http\Controllers\Controller;
use App\Jobs\HandlePaidInvoiceJob;
use App\Models\Payment;
use App\Services\Billing\KashierGateway;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class KashierWebhookController extends Controller
{
    public function __invoke(Request $request)
    {
        $gateway = app(KashierGateway::class);
        $settings = app(\App\Extensions\PaymentGateways\Kashier\KashierSettings::class);

        if (!empty($settings->webhook_token)) {
            $token = (string) $request->query('token');
            if (!hash_equals((string) $settings->webhook_token, $token)) {
                return response('Invalid token', 401);
            }
        }

        $payload = $request->json()->all();
        if (empty($payload) || !isset($payload['data']) || !is_array($payload['data'])) {
            return response('Invalid payload', 400);
        }

        $data = $payload['data'];
        $event = strtolower((string) ($payload['event'] ?? ''));

        $receivedSignature = (string) $request->header('x-kashier-signature');
        if ($receivedSignature === '') {
            return response('Missing signature', 400);
        }

        $signatureKeys = $data['signatureKeys'] ?? [];
        if (!is_array($signatureKeys) || empty($signatureKeys)) {
            return response('Missing signatureKeys', 400);
        }

        sort($signatureKeys, SORT_STRING);

        $toSign = [];
        foreach ($signatureKeys as $key) {
            if (array_key_exists($key, $data)) {
                $toSign[$key] = is_scalar($data[$key]) ? (string) $data[$key] : json_encode($data[$key]);
            }
        }

        $queryString = http_build_query($toSign, '', '&', PHP_QUERY_RFC3986);
        $calculatedSignature = hash_hmac('sha256', $queryString, $gateway->resolveApiKey(), false);

        if (!hash_equals($receivedSignature, $calculatedSignature)) {
            Log::warning('Kashier webhook invalid signature', [
                'queryString' => $queryString,
                'received' => $receivedSignature,
                'calculated' => $calculatedSignature,
            ]);
            return response('Invalid signature', 400);
        }

        $merchantOrderId = (string) ($data['merchantOrderId'] ?? $data['order'] ?? $data['orderId'] ?? '');
        if ($merchantOrderId === '') {
            return response('Missing merchantOrderId', 400);
        }

        $payment = Payment::find($merchantOrderId);
        if (!$payment) {
            Log::warning('Kashier webhook: payment not found', [
                'merchantOrderId' => $merchantOrderId,
                'event' => $event,
            ]);
            return response('OK', 200);
        }

        if ($payment->status === PaymentStatus::PAID) {
            return response('OK', 200);
        }

        $status = strtoupper((string) ($data['status'] ?? ''));
        $transactionId = (string) ($data['transactionId'] ?? $data['kashierOrderId'] ?? '');

        $newStatus = null;
        if (in_array($event, ['pay', 'capture'], true) && $status === 'SUCCESS') {
            $newStatus = PaymentStatus::PAID;
        } elseif ($event === 'authorize' && $status === 'SUCCESS') {
            $newStatus = PaymentStatus::PROCESSING;
        } elseif ($event === 'void' && $status === 'SUCCESS') {
            $newStatus = PaymentStatus::CANCELED;
        } elseif ($status !== '' && $status !== 'SUCCESS') {
            $newStatus = PaymentStatus::CANCELED;
        }

        if ($transactionId !== '') {
            $payment->gateway_transaction_id = $transactionId;
        }

        if ($newStatus) {
            $payment->status = $newStatus;
        }

        $payment->save();

        if ($payment->status === PaymentStatus::PAID) {
            HandlePaidInvoiceJob::dispatch($payment->id);
        }

        return response('OK', 200);
    }
}
