<?php

namespace App\Http\Requests;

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
            'meetup_spot' => ['required', 'string', 'max:180'],
            'meetup_time_slot' => ['required', 'string', 'max:120'],
            'buyer_note' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
