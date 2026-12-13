<?php
namespace App\Controllers;

use App\Services\{PayMongoGateway, PaymentService};
use Core\{Controller, Request, Response};

final class WebhookController extends Controller
{
    public function paymongo(Request $r): Response
    {
        $payload = file_get_contents('php://input');
        if (!(new PayMongoGateway())->verifyWebhook($payload, $_SERVER['HTTP_PAYMONGO_SIGNATURE'] ?? '')) {
            return new Response('Invalid signature', 400);
        }
        $event = json_decode($payload, true)['data']['attributes'] ?? [];
        $type  = $event['type'] ?? '';
        $data  = $event['data']['attributes'] ?? [];
        $payments = new PaymentService();

        if ($type === 'checkout_session.payment.paid') {
            $payments->markPaid($event['data']['id'], $data['payments'][0]['id'] ?? '');
        }

        return new Response('ok');
    }
}
