<?php

namespace App\Gateways\MercadoPago;

enum OrderStatusDetail: string
{
    case Created = 'created';
    case Accredited = 'accredited';
    case PartiallyRefunded = 'partially_refunded';
    case InProcess = 'in_process';
    case WaitingPayment = 'waiting_payment';
    case WaitingCapture = 'waiting_capture';
    case WaitingTransfer = 'waiting_transfer';
    case WaitingRetry = 'waiting_retry';
    case Canceled = 'canceled';
    case Expired = 'expired';
    case Settled = 'settled';
    case Reimbursed = 'reimbursed';
    case Failed = 'failed';
    case Refunded = 'refunded';
}
