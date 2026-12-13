<?php
namespace App\Enums;

enum ReservationStatus: string
{
    case PendingPayment = 'pending_payment';
    case Pending        = 'pending';
    case Confirmed      = 'confirmed';
    case Rejected       = 'rejected';
    case Cancelled      = 'cancelled';
    case Completed      = 'completed';
}
