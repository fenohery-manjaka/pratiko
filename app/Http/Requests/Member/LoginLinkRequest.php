<?php

namespace App\Http\Requests\Member;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class LoginLinkRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['email' => mb_strtolower(trim($this->string('email')->toString()))]);
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'email' => ['required', 'email', 'max:255'],
            'newsletter' => ['nullable', 'boolean'],
            'outil' => ['nullable', 'string', 'max:120'],
            'website' => ['nullable', 'max:255'],
        ];
    }

    /**
     * Champ piège invisible : un robot le remplit, un humain non.
     */
    public function isSpam(): bool
    {
        return $this->filled('website');
    }
}
