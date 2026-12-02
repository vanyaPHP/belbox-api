<?php

declare(strict_types=1);

namespace App\Enums;

enum ParcelStatus: string
{
    // Initial Statuses from parcel application to parcel
    case Created = 'created';
    case Rejected = 'rejected';
    case ReadyToAccept = 'ready_to_accept';

    // Start Point Statuses
    case AcceptedAtStartPoint = 'accepted_at_start_point';

    // Finish Point Statuses
    case AcceptedAtFinishPoint = 'accepted_at_finish_point';
    case IssuedToCourier = 'issued_to_courier';
    case DeclinedByReceiver = 'declined_by_receiver';
    case IssuedToReceiver = 'issued_to_receiver';

    // Standalone Status (can be marked as lost any time before issued_to_receiver)
    case Lost = 'lost';

    public function description(): string
    {
        return match ($this) {
            self::Created => 'Parcel created',
            self::Rejected => 'Parcel has been rejected due to overload',
            self::ReadyToAccept => 'Parcel is ready-to-accept at start location',

            self::AcceptedAtStartPoint => 'Parcel is accepted at start location',

            self::AcceptedAtFinishPoint => 'Parcel is accepted at finish location',
            self::IssuedToCourier => 'Parcel is issued to courier',
            self::DeclinedByReceiver => 'Parcel\'s been declined by receiver',
            self::IssuedToReceiver => 'Parcel\'s been issued to receiver',

            self::Lost => 'Parcel\'s been lost',
        };
    }
}
