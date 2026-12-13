<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class QuoteRequestForm extends FormRequest
{
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'organization' => ['nullable', 'string', 'max:150'],
            'phone' => ['required', 'string', 'regex:/^\+?[0-9 ]{8,20}$/'],
            'email' => ['nullable', 'email', 'max:150'],
            'event_type' => ['nullable', 'string', 'max:100'],
            'event_date' => ['nullable', 'date', 'after:today'],
            'guests' => ['nullable', 'integer', 'min:1', 'max:5000'],
            'budget' => ['nullable', 'integer', 'min:0'],
            'message' => ['required', 'string', 'max:2000'],
            'website' => ['prohibited'], // honeypot anti-spam
        ];
    }
}
