<?php

declare(strict_types=1);

namespace App\Http\Requests\System;

use App\Http\Requests\Concerns\ChecksPeriodOverlap;
use App\Models\System\PackageTariff;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class UpdatePackageTariffData extends FormRequest
{
    use ChecksPeriodOverlap;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $packageTariff = $this->packageTariff();
        $availableFrom = $this->input('available_from') ?? $packageTariff?->available_from?->format('Y-m-d');
        $availableTo = $this->input('available_to') ?? $packageTariff?->available_to?->format('Y-m-d');

        return [
            'is_business' => ['nullable', 'boolean'],
            'name' => ['nullable', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'price_cops' => ['nullable', 'integer', 'min:0'],
            'available_from' => ['nullable', 'date', 'date_format:Y-m-d', ...($availableTo ? ["before:$availableTo"] : [])],
            'available_to' => ['nullable', 'date', 'date_format:Y-m-d', ...($availableFrom ? ["after:$availableFrom"] : [])],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator): void {
                $packageTariff = $this->packageTariff();
                if (! $packageTariff) {
                    return;
                }

                $this->failIfPeriodOverlaps(
                    $validator,
                    PackageTariff::query()
                        ->whereKeyNot($packageTariff->id)
                        ->where('is_business', $this->input('is_business') !== null ? $this->boolean('is_business') : $packageTariff->is_business)
                        ->where('name', $this->input('name') ?? $packageTariff->name)
                        ->where('subtitle', $this->input('subtitle') ?? $packageTariff->subtitle),
                    $this->input('available_from') ?? $packageTariff->available_from->format('Y-m-d'),
                    $this->input('available_to') ?? $packageTariff->available_to->format('Y-m-d'),
                );
            },
        ];
    }

    private function packageTariff(): ?PackageTariff
    {
        return once(fn () => PackageTariff::query()->find($this->route('id')));
    }
}
