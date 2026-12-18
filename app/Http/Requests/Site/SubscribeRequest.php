<?php

namespace App\Http\Requests\Site;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class SubscribeRequest extends FormRequest
{
    public const array SOURCES = ['home', 'article', 'tool', 'site'];

    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'email' => mb_strtolower(trim((string) $this->input('email'))),
            'source' => in_array($this->input('source'), self::SOURCES, true) ? $this->input('source') : 'site',
        ]);
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'email' => ['required', 'email', 'max:255'],
            'consent' => ['accepted'],
            'source' => ['required', 'string'],
            'website' => ['nullable', 'max:255'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return ['consent.accepted' => 'Coche la case pour accepter de recevoir les e-mails.'];
    }

    /**
     * Champ piège invisible : un robot le remplit, un humain non.
     */
    public function isSpam(): bool
    {
        return $this->filled('website');
    }
}
