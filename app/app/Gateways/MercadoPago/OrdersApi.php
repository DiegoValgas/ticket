<?php

namespace App\Gateways\MercadoPago;

use App\Consts\Methods;
use App\Libs\Api;
use Illuminate\Support\Str;
use InvalidArgumentException;

class OrdersApi
{
    public function __construct(private readonly ?Api $api = null)
    {
    }

    /**
     * Creates an order with one or more supported payment methods.
     *
     * Credit card payments must include a Mercado Pago card token.
     *
     * @param array<string, mixed> $order
     */
    public function create(array $order, ?string $idempotencyKey = null): object
    {
        $payments = $order['transactions']['payments'] ?? [];

        if (!is_array($payments) || $payments === []) {
            throw new InvalidArgumentException('At least one payment is required.');
        }

        foreach ($payments as $payment) {
            $paymentMethod = $payment['payment_method'] ?? [];
            $type = $paymentMethod['type'] ?? null;
            $method = is_string($type) ? PaymentMethod::tryFrom($type) : null;

            if ($method === null) {
                throw new InvalidArgumentException('Unsupported payment method type.');
            }

            if ($method === PaymentMethod::CreditCard && empty($paymentMethod['token'])) {
                throw new InvalidArgumentException(
                    'Credit card payments require a Mercado Pago card token.',
                );
            }
        }

        return $this->request(
            Methods::Post,
            '/v1/orders',
            $order,
            $idempotencyKey ?? (string) Str::uuid(),
        );
    }

    /**
     * Retrieves an order and its payment transactions by order ID.
     */
    public function getById(string $orderId): object
    {
        return $this->request(Methods::Get, '/v1/orders/' . rawurlencode($orderId));
    }

    /**
     * Requests a full or partial refund for an order.
     *
     * A full refund uses an empty body. A partial refund supplies `transactions`
     * with the payment transaction ID and refund amount.
     *
     * @param array<string, mixed> $refund
     */
    public function refund(
        string $orderId,
        array $refund = [],
        ?string $idempotencyKey = null,
    ): object {
        if ($refund !== [] && !isset($refund['transactions'])) {
            throw new InvalidArgumentException('Partial refunds require transactions.');
        }

        return $this->request(
            Methods::Post,
            '/v1/orders/' . rawurlencode($orderId) . '/refund',
            $refund,
            $idempotencyKey ?? (string) Str::uuid(),
        );
    }

    /**
     * Sends an authenticated request to the Mercado Pago Orders API.
     *
     * @param array<string, mixed> $body
     */
    private function request(
        Methods $method,
        string $path,
        array $body = [],
        ?string $idempotencyKey = null,
    ): object {
        $accessToken = config('gateway.mercadopago.access_token');

        if (!is_string($accessToken) || $accessToken === '') {
            throw new InvalidArgumentException('Mercado Pago access token is not configured.');
        }

        $api = $this->api ?? new Api();
        $api->setDomain((string) config(
            'gateway.mercadopago.api_url',
            'https://api.mercadopago.com',
        ));
        $api->setPath($path);
        $api->setMethod($method);
        $api->setHeaders([
            'Authorization' => 'Bearer ' . $accessToken,
            'Content-Type' => 'application/json',
            'Accept' => 'application/json',
        ]);

        if ($idempotencyKey !== null) {
            $api->addHeader('X-Idempotency-Key', $idempotencyKey);
        }

        return $api->request($body);
    }
}
