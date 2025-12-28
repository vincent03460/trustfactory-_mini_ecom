<?php

namespace App\Enum;

enum OrderStatus: string
{
    case PENDING = 'pending';
    case PROCESSING = 'processing';
    case SHIPPED = 'shipped';
    case DELIVERED = 'delivered';
    case CANCELLED = 'cancelled';
    case RETURNED = 'returned';
    case REFUNDED = 'refunded';
    case FAILED = 'failed';
    case REFUND_FAILED = 'refund_failed';
    case REFUND_PROCESSING = 'refund_processing';
}
