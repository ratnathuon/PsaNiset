<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateSellerProfileRequest extends FormRequest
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
            'telegram_username' => [
                'nullable',
                'string',
                'max:33',
                'regex:/^@?[A-Za-z][A-Za-z0-9_]{4,31}$/',
            ],
            'telegram_public' => ['sometimes', 'boolean'],
        ];
    }
}
