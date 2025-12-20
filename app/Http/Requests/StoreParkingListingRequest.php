<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreParkingListingRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // User must be an approved provider
        return $this->user() && 
               $this->user()->provider && 
               $this->user()->provider->isApproved();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $rules = [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:1000'],
            'full_address' => ['required', 'string', 'max:500'],
            'status' => ['required', 'in:active,inactive'],
            'photo' => ['nullable', 'image', 'mimes:jpeg,jpg,png', 'max:2048'],
            
            // Pricing validation
            'pricing.small' => ['required', 'numeric', 'min:0', 'max:999.99'],
            'pricing.medium' => ['required', 'numeric', 'min:0', 'max:999.99'],
            'pricing.large' => ['required', 'numeric', 'min:0', 'max:999.99'],
        ];

        // On update, photo is optional and we don't require all fields
        if ($this->isMethod('patch') || $this->isMethod('put')) {
            $rules['photo'] = ['nullable', 'image', 'mimes:jpeg,jpg,png', 'max:2048'];
        }

        return $rules;
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Please provide a title for your parking space.',
            'description.required' => 'Please provide a description.',
            'full_address.required' => 'Please provide the complete address.',
            'photo.image' => 'The file must be an image.',
            'photo.max' => 'The image size must not exceed 2MB.',
            'pricing.small.required' => 'Hourly rate for small cars is required.',
            'pricing.medium.required' => 'Hourly rate for medium cars is required.',
            'pricing.large.required' => 'Hourly rate for large cars is required.',
            'pricing.*.numeric' => 'Pricing must be a valid number.',
            'pricing.*.min' => 'Pricing cannot be negative.',
        ];
    }

    /**
     * Get custom attributes for validator errors.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'pricing.small' => 'small car hourly rate',
            'pricing.medium' => 'medium car hourly rate',
            'pricing.large' => 'large car hourly rate',
        ];
    }
}
