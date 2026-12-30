# Módulo Mercado Pago

SDK interno para a Orders API do Mercado Pago, sob `App\Gateways\MercadoPago`.
O cliente usa a API de pagamentos online (Checkout Transparente) para cartão, PIX,
boleto e reembolsos. Checkout Pro usa um fluxo de redirecionamento distinto.

## Regras
- Requisições usam a classe `App\Libs\Api` e a URL base `https://api.mercadopago.com`.
- O token privado fica no backend na configuração `gateway.mercadopago.access_token`.
- Criações de order e reembolsos enviam `X-Idempotency-Key`; o cliente gera UUIDs
  quando o chamador não fornece uma chave.
- Pagamentos com cartão de crédito devem enviar o token de cartão recebido no
  `payment_method.token`.
- A criação de PIX e boleto retorna uma order em `action_required` enquanto aguarda
  ação/pagamento do comprador.
- Reembolso total envia um objeto JSON vazio; reembolso parcial inclui o ID da
  transação de pagamento e o valor em `transactions`.

## Operações do SDK

`OrdersApi` recebe o payload completo da order e oferece estas operações:

- `create($order, $idempotencyKey)` cria pagamento com cartão, PIX ou boleto.
  `transactions.payments` deve conter ao menos um pagamento com `amount` e
  `payment_method`; use os valores de `PaymentMethod` para seu `type`. O SDK
  valida o tipo e exige token em pagamentos com cartão.
- `getById($orderId)` consulta a order pelo ID e retorna também as transações
  associadas presentes na resposta.
- `refund($orderId, $refund, $idempotencyKey)` solicita reembolso total ou parcial.

O payload de criação deve definir os campos comuns da order, incluindo
`type=online`, `processing_mode`, `external_reference`, `total_amount` e
`transactions.payments[0].amount`. Para PIX e boleto, inclua o e-mail do pagador;
para boleto, inclua também sua identificação. O `total_amount` deve corresponder
ao valor da transação.

## Configuração

Defina `MP_PUBLIC_KEY` e `MP_ACCESS_TOKEN` no ambiente Laravel. A chave pública é
destinada à geração do token de cartão no cliente; o access token é usado apenas
no servidor. `MP_API_URL` é opcional e permite substituir o endpoint em testes.

## Status

`OrderStatus` e `PaymentStatus` refletem os status da Orders API: `created`,
`processing`, `action_required`, `processed`, `canceled`, `expired`, `failed`,
`refunded` e `charged_back`. O Mercado Pago também retorna `status_detail`, que
deve ser mantido ao interpretar estados específicos como `waiting_payment` ou
`partially_refunded`.

`PaymentMethod` define os tipos aceitos pelo SDK: `credit_card`, `bank_transfer`
e `ticket`.
