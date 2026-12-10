<?php

declare(strict_types=1);

namespace App\Services\Shared;

use App\Enums\ParcelStatus;

final readonly class ParcelStatusTransitionService
{
    private const array TRANSITIONS_MATRIX = [
        ParcelStatus::Created->value => [
            ParcelStatus::Rejected->value,
            ParcelStatus::ReadyToAccept->value,
        ],
        ParcelStatus::Rejected->value => [],
        ParcelStatus::ReadyToAccept->value => [
            ParcelStatus::AcceptedAtStartPoint->value,
        ],
        ParcelStatus::AcceptedAtStartPoint->value => [
            ParcelStatus::ShippedFromStartPoint->value,
            ParcelStatus::Lost->value,
        ],
        ParcelStatus::ShippedFromStartPoint->value => [
            ParcelStatus::AcceptedAtWarehouse->value,
            ParcelStatus::AcceptedAtTempPoint->value,
            ParcelStatus::AcceptedAtFinishPoint->value,
            ParcelStatus::Lost->value,
        ],
        ParcelStatus::AcceptedAtWarehouse->value => [
            ParcelStatus::ShippedFromWarehouse->value,
            ParcelStatus::Lost->value,
        ],
        ParcelStatus::ShippedFromWarehouse->value => [
            ParcelStatus::AcceptedAtWarehouse->value,
            ParcelStatus::AcceptedAtTempPoint->value,
            ParcelStatus::AcceptedAtFinishPoint->value,
            ParcelStatus::Lost->value,
        ],
        ParcelStatus::AcceptedAtTempPoint->value => [
            ParcelStatus::ShippedFromTempPoint->value,
            ParcelStatus::Lost->value,
        ],
        ParcelStatus::ShippedFromTempPoint->value => [
            ParcelStatus::AcceptedAtWarehouse->value,
            ParcelStatus::AcceptedAtTempPoint->value,
            ParcelStatus::AcceptedAtFinishPoint->value,
            ParcelStatus::Lost->value,
        ],
        ParcelStatus::AcceptedAtFinishPoint->value => [
            ParcelStatus::IssuedToCourier->value,
            ParcelStatus::IssuedToReceiver->value,
            ParcelStatus::DeclinedByReceiver->value,
            ParcelStatus::Lost->value,
        ],
        ParcelStatus::IssuedToCourier->value => [
            ParcelStatus::IssuedToReceiver->value,
            ParcelStatus::DeclinedByReceiver->value,
            ParcelStatus::Lost->value,
        ],
        ParcelStatus::IssuedToReceiver->value => [],
        ParcelStatus::DeclinedByReceiver->value => [
            ParcelStatus::AcceptedAtFinishPoint->value,
            ParcelStatus::Lost->value,
        ],
        ParcelStatus::Lost->value => [
            ParcelStatus::AcceptedAtStartPoint->value,
            ParcelStatus::AcceptedAtWarehouse->value,
            ParcelStatus::AcceptedAtTempPoint->value,
            ParcelStatus::AcceptedAtFinishPoint->value,
        ],
    ];

    private function canTransit(ParcelStatus $from, ParcelStatus $to): bool
    {
        return in_array($to->value, self::TRANSITIONS_MATRIX[$from->value]);
    }

    public function transit(ParcelStatus $from, ParcelStatus $to): void
    {
        if (! $this->canTransit($from, $to)) {
            throw new \DomainException(
                "Parcel status transition from {$from->value} to {$to->value} is not allowed",
            );
        }
    }
}
