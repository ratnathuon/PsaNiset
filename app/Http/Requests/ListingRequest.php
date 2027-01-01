<?php

namespace App\Http\Requests;

use App\Models\Listing;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ListingRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $listing = $this->route('listing');

        return $this->user() !== null
            && (! $listing instanceof Listing || $listing->user_id === $this->user()->id);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $listing = $this->route('listing');
        $listingId = $listing instanceof Listing ? $listing->id : 0;

        return [
            'intent' => ['required', Rule::in(['draft', 'publish'])],
            'title' => ['required', 'string', 'max:180'],
            'description' => ['required', 'string', 'max:5000'],
            'type' => ['required', Rule::in(Listing::TYPES)],
            'swap_wanted' => [Rule::requiredIf($this->input('type') === 'swap'), 'nullable', 'string', 'max:500'],
            'category' => ['required', Rule::in(array_keys(Listing::CATEGORIES))],
            'condition' => ['required', Rule::in(Listing::CONDITIONS)],
            'price' => [
                'nullable',
                Rule::requiredIf($this->input('type') === 'sale'),
                'numeric',
                'min:0.01',
                'max:999999999.99',
                Rule::when($this->input('currency') === 'USD', ['decimal:0,2']),
                Rule::when($this->input('currency') === 'KHR', ['integer']),
            ],
            'currency' => ['required', Rule::in(['USD', 'KHR'])],
            'retail_note' => ['nullable', 'string', 'max:120'],
            'campus_code' => ['required', Rule::in(array_keys(Listing::CAMPUSES))],
            'pickup_spot' => ['required', 'string', 'max:180'],
            'pickup_tip' => ['nullable', 'string', 'max:1000'],
            'images' => [Rule::requiredIf($listing === null), 'nullable', 'array', 'max:5'],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'remove_photos' => ['nullable', 'array'],
            'remove_photos.*' => [
                'integer',
                'distinct',
                Rule::exists('listing_photos', 'id')->where('listing_id', $listingId),
            ],
        ];
    }

    /**
     * Get custom validation attributes for listing fields.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'swap_wanted' => 'what you want in exchange',
            'campus_code' => 'campus',
            'pickup_spot' => 'public pickup spot',
            'images.*' => 'listing photo',
        ];
    }
}
