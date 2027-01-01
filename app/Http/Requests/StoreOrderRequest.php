<?php

namespace App\Http\Requests;

use Carbon\CarbonImmutable;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreOrderRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'listing_ids' => ['required', 'array', 'min:1', 'max:10'],
            'listing_ids.*' => ['required', 'integer', 'distinct', 'exists:listings,id'],
            'meetup_time_slot' => [
                'bail', 'required', 'date_format:Y-m-d\\TH:i',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    try {
                        $time = CarbonImmutable::createFromFormat('!Y-m-d\\TH:i', (string) $value, 'Asia/Phnom_Penh');
                    } catch (\Throwable) {
                        $fail('Choose a valid meetup date and time.');

                        return;
                    }

                    if (! $time || ! $time->isAfter(now('Asia/Phnom_Penh'))) {
                        $fail('Choose a meetup time in the future.');
                    } elseif ($time->isAfter(now('Asia/Phnom_Penh')->addDays(30))) {
                        $fail('Choose a meetup time within the next 30 days.');
                    }
                },
            ],
            'buyer_note' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
