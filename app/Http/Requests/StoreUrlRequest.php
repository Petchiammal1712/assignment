<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreUrlRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'original_url' => ['required', 'url', 'max:2048'],
            // optional custom alias (letters/numbers/-/_), 4–16 chars
            'custom_alias' => ['nullable','regex:/^[A-Za-z0-9_-]{4,16}$/']
        ];
    }

    public function messages(): array
    {
        return [
            'original_url.required' => 'Please enter a URL.',
            'original_url.url' => 'Please enter a valid URL (including http/https).',
            'custom_alias.regex' => 'Alias must be 4–16 chars (letters, numbers, - or _).',
        ];
    }
}
