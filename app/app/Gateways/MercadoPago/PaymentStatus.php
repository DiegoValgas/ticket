<?php

namespace App\Gateways\MercadoPago;

enum PaymentStatus: string
{
    case Processed = 'processed';
    case Processing = 'processing';
    case ActionRequired = 'action_required';
    case Canceled = 'canceled';
    case Failed = 'failed';
    case Refunded = 'refunded';
    case ChargedBack = 'charged_back';
}
