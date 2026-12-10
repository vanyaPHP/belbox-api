<?php

declare(strict_types=1);

namespace App\Http\Requests\Routing;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Carbon;

class AvailabilityRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'start_date' => ['required', 'date_format:Y-m-d H:i:s'],
            'end_date' => ['required', 'date_format:Y-m-d H:i:s', 'after_or_equal:start_date'],
            'search' => ['sometimes', 'string']
        ];
    }

    public function getDateTimeRange(): array
    {
        $input = $this->validated();

        return [
            'start_date' => Carbon::createFromFormat('Y-m-d H:i:s', $input['start_date']),
            'end_date' => Carbon::createFromFormat('Y-m-d H:i:s', $input['end_date']),
        ];
    }
}
