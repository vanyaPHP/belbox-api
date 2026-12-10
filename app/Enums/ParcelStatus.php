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
    case ShippedFromStartPoint = 'shipped_from_start_point';

    // Warehouse Point Statuses
    case AcceptedAtWarehouse = 'accepted_at_warehouse';
    case ShippedFromWarehouse = 'shipped_from_warehouse';

    // Temporary Point Statuses
    case AcceptedAtTempPoint = 'accepted_at_temp_point';
    case ShippedFromTempPoint = 'shipped_from_temp_point';

    // Finish Point Statuses
    case AcceptedAtFinishPoint = 'accepted_at_finish_point';
    case IssuedToCourier = 'issued_to_courier';
    case DeclinedByReceiver = 'declined_by_receiver';
    case IssuedToReceiver = 'issued_to_receiver';

    // Standalone Status (can be marked as lost any time before issued_to_receiver)
    case Lost = 'lost';

    public static function readyToShipStatuses(): array
    {
        return [
            self::AcceptedAtStartPoint,
            self::AcceptedAtWarehouse,
            self::AcceptedAtTempPoint,
        ];
    }

    public function description(): string
    {
        return match ($this) {
            self::Created => 'Parcel created',
            self::Rejected => 'Parcel has been rejected due to overload',
            self::ReadyToAccept => 'Parcel is ready-to-accept at start location',

            self::AcceptedAtStartPoint => 'Parcel is accepted at start location',
            self::ShippedFromStartPoint => 'Parcel is shipped from start location',

            self::AcceptedAtWarehouse => 'Parcel is accepted at sorting warehouse',
            self::ShippedFromWarehouse => 'Parcel is shipped from sorting warehouse',

            self::AcceptedAtTempPoint => 'Parcel is accepted at temporary location',
            self::ShippedFromTempPoint => 'Parcel is shipped from temporary location',

            self::AcceptedAtFinishPoint => 'Parcel is accepted at finish location',
            self::IssuedToCourier => 'Parcel is issued to courier',
            self::DeclinedByReceiver => 'Parcel\'s been declined by receiver',
            self::IssuedToReceiver => 'Parcel\'s been issued to receiver',

            self::Lost => 'Parcel\'s been lost',
        };
    }
}
