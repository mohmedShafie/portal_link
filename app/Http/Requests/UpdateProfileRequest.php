<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateProfileRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $this->merge([
            'links' => collect($this->input('links', []))->filter(fn (array $link): bool => filled($link['label'] ?? null) || filled($link['url'] ?? null))->values()->all(),
            'contacts' => collect($this->input('contacts', []))->filter(fn (array $contact): bool => filled($contact['label'] ?? null) || filled($contact['value'] ?? null))->values()->all(),
        ]);
    }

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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'], 'bio' => ['nullable', 'string', 'max:2000'],
            'public_email' => ['nullable', 'email', 'max:255'], 'phone' => ['nullable', 'string', 'max:50'],
            'whatsapp' => ['nullable', 'string', 'max:50'], 'address' => ['nullable', 'string', 'max:1000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'links' => ['nullable', 'array', 'max:10'], 'links.*.label' => ['required', 'string', 'max:50'], 'links.*.url' => ['required', 'url:http,https', 'max:500'],
            'contacts' => ['nullable', 'array', 'max:15'], 'contacts.*.label' => ['required', 'string', 'max:50'],
            'contacts.*.value' => ['required', 'string', 'max:255'], 'contacts.*.type' => ['required', 'in:phone,whatsapp,email,address,other'],
            'fields' => ['nullable', 'array'], 'fields.*' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
