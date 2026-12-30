<?php

namespace App\Gateways\MercadoPago;

enum PaymentMethod: string
{
    case CreditCard = 'credit_card';
    case BankTransfer = 'bank_transfer';
    case Ticket = 'ticket';
}
