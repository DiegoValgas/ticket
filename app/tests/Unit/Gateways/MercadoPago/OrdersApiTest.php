<?php

namespace Tests\Unit\Gateways\MercadoPago;

use App\Gateways\MercadoPago\OrderStatus;
use App\Gateways\MercadoPago\OrdersApi;
use App\Gateways\MercadoPago\OrderStatusDetail;
use App\Gateways\MercadoPago\PaymentMethod;
use GuzzleHttp\Client;
use Tests\TestCase;
use Illuminate\Support\Str;

class OrdersApiTest extends TestCase
{
    private OrdersApi $order;

    public function __construct(string $name)
    {
        parent::__construct($name);

        $this->order = new OrdersApi();
    }

    public function test_pix_payment(): void
    {
        $order = $this->getOrder();
        $order['transactions']['payments'][] = [
            'amount' => '100.00',
            'payment_method' => [
                'id' => 'pix',
                'type' => PaymentMethod::BankTransfer->value,
            ],
        ];
        $response = $this->order->create($order, Str::random(20));
        $this->assertSame(OrderStatus::ActionRequired->value, $response->status);
        $this->assertSame(OrderStatusDetail::WaitingTransfer->value, $response->status_detail);
        $paymentMethod = $response->transactions->payments[0]->payment_method;
        $this->assertObjectHasProperty('qr_code', $paymentMethod);
    }

    public function test_billet_payment(): void
    {
        $order = $this->getOrder();
        $order['transactions']['payments'][] = [
            'amount' => '100.00',
            'payment_method' => [
                'id' => 'boleto',
                'type' => PaymentMethod::Ticket->value,
            ],
        ];
        $order['payer']['first_name'] = 'Fulano';
        $order['payer']['last_name'] = 'De Tal';
        $order['payer']['address'] = [
            'zip_code' => '01310-100',
            'street_name' => 'Avenida Paulista',
            'street_number' => '1000',
            'neighborhood' => 'Bela Vista',
            'city' => 'São Paulo',
            'state' => 'SP',
        ];
        $order['payer']['identification'] = [
            'type' => 'CPF',
            'number' => '64667073004',
        ];
        $response = $this->order->create($order, Str::random(20));
        $this->assertSame(OrderStatus::ActionRequired->value, $response->status);
        $this->assertSame(OrderStatusDetail::WaitingPayment->value, $response->status_detail);
        $paymentMethod = $response->transactions->payments[0]->payment_method;
        $this->assertObjectHasProperty('barcode_content', $paymentMethod);
    }

    public function test_approved_credit_card(): void
    {
        $cardData = $this->getCardData();
        $order = $this->getOrder();
        $order['transactions']['payments'][] = [
            'amount' => '100.00',
            'payment_method' => [
                'id' => $cardData->id,
                'type' => PaymentMethod::CreditCard->value,
                'token' => $cardData->token,
                'installments' => 1,
            ],
        ];
        $response = $this->order->create($order, Str::random(20));
        $this->assertSame(OrderStatus::Processed->value, $response->status);
        $this->assertSame(OrderStatusDetail::Accredited->value, $response->status_detail);
    }

    public function test_failed_credit_card(): void
    {
        $cardData = $this->getCardData('FUND');
        $order = $this->getOrder();
        $order['transactions']['payments'][] = [
            'amount' => '100.00',
            'payment_method' => [
                'id' => $cardData->id,
                'type' => PaymentMethod::CreditCard->value,
                'token' => $cardData->token,
                'installments' => 1,
            ],
        ];
        $response = $this->order->create($order, Str::random(20));
        $this->assertSame(OrderStatus::Failed->value, $response->data->status);
        $this->assertSame(OrderStatusDetail::Failed->value, $response->data->status_detail);
    }

    public function test_partial_refund(): void
    {
        $cardData = $this->getCardData();
        $order = $this->getOrder();
        $order['transactions']['payments'][] = [
            'amount' => '100.00',
            'payment_method' => [
                'id' => $cardData->id,
                'type' => PaymentMethod::CreditCard->value,
                'token' => $cardData->token,
                'installments' => 1,
            ],
        ];
        $response = $this->order->create($order, Str::random(20));
        sleep(2);
        $refund = $this->order->refund(
            $response->id,
            [
                'transactions' => [
                    [
                        'id' => $response->transactions->payments[0]->id,
                        'amount' => '50.00',
                    ]
                ]
            ],
            Str::random(20)
        );
        $this->assertSame(OrderStatus::Processed->value, $refund->status);
        $this->assertSame(OrderStatusDetail::PartiallyRefunded->value, $refund->status_detail);
    }

    public function test_total_refund(): void
    {
        $cardData = $this->getCardData();
        $order = $this->getOrder();
        $order['transactions']['payments'][] = [
            'amount' => '100.00',
            'payment_method' => [
                'id' => $cardData->id,
                'type' => PaymentMethod::CreditCard->value,
                'token' => $cardData->token,
                'installments' => 1,
            ],
        ];
        $response = $this->order->create($order, Str::random(20));
        sleep(2);
        $refund = $this->order->refund(
            $response->id,
            [],
            Str::random(20)
        );
        $this->assertSame(OrderStatus::Refunded->value, $refund->status);
        $this->assertSame(OrderStatusDetail::Refunded->value, $refund->status_detail);
    }

    private function getCardData(string $status = 'APRO'): object
    {
        $client = new Client();
        $card = [
            'card_number' => '4235647728025682',
            'cardholder' => [
                'name' => $status,
                'identification' => [
                    'type' => 'CNPJ',
                    'number' => '15104976000181'
                ]
            ],
            'security_code' => '123',
            'expiration_month' => 11,
            'expiration_year' => 2032,
        ];
        $method = [
            'url' => 'https://api.mercadopago.com/v1/payment_methods/search?',
            'urlParams' => [
                'public_key' => config('gateway.mercadopago.public_key'),
                'locale' => 'pt-BR',
                'js_version' => '2.0.0',
                'referer' => 'http%3A%2F%2Fboobam.devlocal.com.br',
                'marketplace' => 'NONE',
                'status' => 'active',
                'product_id' => 'BTR2N61O1F60OR8RLSGG',
                'processing_mode' => 'aggregator',
                'bins' => substr($card['card_number'], 0, 8)
            ]
        ];
        $token = [
            'url' => 'https://api.mercadopago.com/v1/card_tokens?',
            'urlParams' => [
                'public_key' => $method['urlParams']['public_key'],
                'locale' => 'pt-BR',
                'js_version' => '2.0.0',
                'referer' => 'http%3A%2F%2Fboobam.devlocal.com.br',
            ]
        ];

        return (object) [
            'id' => json_decode(
                $client->get(
                    $method['url'] . http_build_query($method['urlParams'])
                )->getBody()->getContents()
            )->results[0]->id,
            'token' => json_decode(
                $client->post($token['url'] . http_build_query($token['urlParams']), [
                    'body' => json_encode($card)
                ])->getBody()->getContents()
            )->id,
        ];
    }

    private function getOrder(): array
    {
        return [
            'type' => 'online',
            'processing_mode' => 'automatic',
            'external_reference' => Str::random(20),
            'total_amount' => '100.00',
            'payer' => ['email' => 'test_payer@example.com'],
            'transactions' => ['payments' => []]
        ];
    }
}
