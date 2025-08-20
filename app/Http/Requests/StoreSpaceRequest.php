<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class StoreSpaceRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return Auth::check() && Auth::user()->can('create-spaces');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => [
                'required',
                'string',
                'max:255',
                'min:3',
                'regex:/^[a-zA-Z0-9\s\-_.,()]+$/' // Allow alphanumeric, spaces, and common punctuation
            ],
            'description' => [
                'required',
                'string',
                'min:10',
                'max:2000'
            ],
            'price_per_hour' => [
                'required',
                'numeric',
                'min:0.01',
                'max:9999.99',
                'decimal:0,2'
            ],
            'capacity' => [
                'required',
                'integer',
                'min:1',
                'max:500'
            ],
            'type' => [
                'required',
                'string',
                'in:meeting room,workspace,office,desk,conference hall,study room'
            ],
            'cover_image' => [
                'nullable',
                'image',
                'mimes:jpeg,png,jpg,gif,webp',
                'max:10240', // 10MB
                'dimensions:min_width=300,min_height=200,max_width=4000,max_height=3000'
            ],
            'features' => [
                'nullable',
                'array',
                'max:20'
            ],
            'features.*' => [
                'integer',
                'exists:features,id'
            ],
            'is_available' => [
                'boolean'
            ]
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'title.regex' => 'The title may only contain letters, numbers, spaces, and common punctuation.',
            'description.min' => 'The description must be at least 10 characters.',
            'price_per_hour.decimal' => 'The price must have at most 2 decimal places.',
            'capacity.max' => 'The capacity cannot exceed 500 people.',
            'cover_image.dimensions' => 'The image must be at least 300x200 pixels and no larger than 4000x3000 pixels.',
            'features.max' => 'You can select a maximum of 20 features.',
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_available' => $this->boolean('is_available'),
        ]);
    }
}
