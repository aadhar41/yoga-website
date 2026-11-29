<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateSettingsRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return (bool) $this->user();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'settings' => ['required', 'array'],
            'settings.contact.phone' => ['nullable', 'string', 'max:40'],
            'settings.contact.business_email' => ['nullable', 'email', 'max:190'],
            'settings.contact.whatsapp' => ['nullable', 'string', 'max:40'],
            'settings.social.instagram' => ['nullable', 'string', 'max:255'],
            'settings.social.facebook' => ['nullable', 'string', 'max:255'],
            'settings.social.youtube' => ['nullable', 'string', 'max:255'],
            'settings.venue.map_url' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
