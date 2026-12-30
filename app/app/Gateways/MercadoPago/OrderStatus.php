<?php

namespace App\Gateways\MercadoPago;

enum OrderStatus: string
{
    case Created = 'created';
    case Processing = 'processing';
    case Processed = 'processed';
    case ActionRequired = 'action_required';
    case Canceled = 'canceled';
    case Expired = 'expired';
    case Failed = 'failed';
    case Refunded = 'refunded';
    case ChargedBack = 'charged_back';
}
