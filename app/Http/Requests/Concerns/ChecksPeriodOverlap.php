<?php

declare(strict_types=1);

namespace App\Http\Requests\Concerns;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Validation\Validator;

trait ChecksPeriodOverlap
{
    protected function failIfPeriodOverlaps(Validator $validator, Builder $sameConditions, ?string $from, ?string $to): void
    {
        if ($validator->errors()->isNotEmpty() || ! $from || ! $to) {
            return;
        }

        $conflict = $sameConditions->overlappingPeriod($from, $to)->orderBy('available_from')->first();
        if ($conflict) {
            $validator->errors()->add('available_from', __('The period overlaps with an existing record valid from :from to :to.', [
                'from' => $conflict->available_from->format('d.m.Y'),
                'to' => $conflict->available_to->format('d.m.Y'),
            ]));
        }
    }
}
