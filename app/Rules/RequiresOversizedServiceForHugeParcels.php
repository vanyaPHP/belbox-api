<?php

declare(strict_types=1);

namespace App\Rules;

use App\Enums\ServiceType;

class RequiresOversizedServiceForHugeParcels
{
    public static function validate(
        int $length,
        int $width,
        int $height,
        array $services = [],
    ): ?string
    {
        $volume = $length * $width * $height;
        $maxVolume = (int) config('belbox.max_standard_volume_cm3');

        if ($volume <= $maxVolume) {
            return null;
        }

        $hasOversized = collect($services)->contains(
            fn ($service) => is_array($service) && ($service['type'] ?? null) === ServiceType::Oversized->value
        );

        if (! $hasOversized) {
            return "The oversized service is required when parcel volume exceeds {$maxVolume} cm³.";
        }

        return null;
    }
}
