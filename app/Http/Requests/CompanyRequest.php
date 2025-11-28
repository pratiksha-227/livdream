<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CompanyRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $rules = [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'address' => 'nullable|string|max:500',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'website' => 'nullable|url|max:255',
        ];

        // Add logo validation if it's being uploaded
        if ($this->hasFile('logo')) {
            $rules['logo'] = 'image|mimes:jpeg,png,jpg,gif|max:2048'; // 2MB max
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
            'name.required' => 'Company name is required',
            'name.max' => 'Company name cannot exceed 255 characters',
            'description.string' => 'Description must be text',
            'address.max' => 'Address cannot exceed 500 characters',
            'phone.max' => 'Phone number cannot exceed 20 characters',
            'email.email' => 'Please enter a valid email address',
            'email.max' => 'Email cannot exceed 255 characters',
            'website.url' => 'Please enter a valid website URL',
            'website.max' => 'Website URL cannot exceed 255 characters',
            'logo.image' => 'The file must be an image',
            'logo.mimes' => 'The image must be a file of type: jpeg, png, jpg, gif',
            'logo.max' => 'The image size must not exceed 2MB',
        ];
    }
} 