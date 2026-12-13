<?php
namespace App\Services;

final class PayMongoGateway
{
    private function call(string $method, string $path, ?array $body = null): array
    {
        $ch = curl_init(config('payment.base_url') . $path);
        curl_setopt_array($ch, [
            CURLOPT_CUSTOMREQUEST  => $method,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_USERPWD        => config('payment.secret_key') . ':',
            CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
            CURLOPT_POSTFIELDS     => $body ? json_encode($body) : null,
        ]);
        $res = json_decode((string)curl_exec($ch), true) ?? [];
        curl_close($ch);
        if (isset($res['errors'])) throw new \RuntimeException($res['errors'][0]['detail'] ?? 'Gateway error');
        return $res;
    }

    public function createCheckout(string $code, float $amount, string $description): array
    {
        $res = $this->call('POST', '/checkout_sessions', ['data' => ['attributes' => [
            'payment_method_types' => ['gcash'],
            'line_items' => [[
                'name' => $description, 'quantity' => 1, 'currency' => 'PHP', 'amount' => (int)round($amount * 100),
            ]],
            'reference_number' => $code,
            'success_url' => url("/reservations/$code/paid"),
            'cancel_url'  => url("/reservations/$code"),
        ]]]);
        return ['id' => $res['data']['id'], 'url' => $res['data']['attributes']['checkout_url']];
    }

    public function refund(string $paymentRef, float $amount, string $reason = 'requested_by_customer'): array
    {
        $res = $this->call('POST', '/refunds', ['data' => ['attributes' => [
            'payment_id' => $paymentRef, 'amount' => (int)round($amount * 100), 'reason' => $reason,
        ]]]);
        return ['id' => $res['data']['id'], 'status' => $res['data']['attributes']['status']];
    }

    public function verifyWebhook(string $payload, string $header): bool
    {
        parse_str(str_replace(',', '&', $header), $p);
        $sig = $p['li'] ?? $p['te'] ?? '';
        $calc = hash_hmac('sha256', ($p['t'] ?? '') . '.' . $payload, (string)config('payment.webhook_secret'));
        return $sig !== '' && hash_equals($calc, $sig);
    }
}
