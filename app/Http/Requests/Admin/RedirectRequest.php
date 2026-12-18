<?php

namespace App\Http\Requests\Admin;

use App\Models\Redirect;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RedirectRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('admin');
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'from_path' => Redirect::normalizePath((string) $this->input('from_path')),
            'to_path' => Redirect::normalizePath((string) $this->input('to_path')),
        ]);
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $redirect = $this->route('redirect');

        return [
            'from_path' => ['required', 'string', 'max:255', 'not_in:/', Rule::unique('redirects', 'from_path')->ignore($redirect instanceof Redirect ? $redirect->id : null)],
            'to_path' => ['required', 'string', 'max:255', 'different:from_path'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return ['from_path' => 'ancienne adresse', 'to_path' => 'nouvelle adresse'];
    }
}
