<?php

declare(strict_types=1);

namespace App\Models\Concerns;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;

trait HasAvailabilityPeriod
{
    public function scopeActiveOn(Builder $query, CarbonInterface|string $date): Builder
    {
        return $query->whereDate('available_from', '<=', $date)
            ->whereDate('available_to', '>=', $date);
    }

    public function scopeOverlappingPeriod(Builder $query, string $from, string $to): Builder
    {
        return $query->whereDate('available_from', '<=', $to)
            ->whereDate('available_to', '>=', $from);
    }
}
