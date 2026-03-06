<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class UpdateAlertPreferencesRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'alert_email' => ['boolean'],
            'alert_whatsapp' => ['boolean'],
            'alert_telegram' => ['boolean'],
            'alert_sms' => ['boolean'],
            'alert_web' => ['boolean'],
            'whatsapp_number' => ['nullable', 'string', 'max:20'],
            'telegram_chat_id' => ['nullable', 'string', 'max:50'],
            'watched_dimensions' => ['nullable', 'array'],
            'watched_dimensions.*' => ['string'],
            'watched_committees' => ['nullable', 'array'],
            'watched_committees.*' => ['integer', 'exists:committees,id'],
            'watched_mp_ids' => ['nullable', 'array'],
            'watched_mp_ids.*' => ['integer', 'exists:mps,id'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'alert_email' => $this->boolean('alert_email'),
            'alert_whatsapp' => $this->boolean('alert_whatsapp'),
            'alert_telegram' => $this->boolean('alert_telegram'),
            'alert_sms' => $this->boolean('alert_sms'),
            'alert_web' => $this->boolean('alert_web'),
        ]);
    }
}
