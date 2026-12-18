<?php

namespace App\Http\Requests\Admin;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('admin');
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $user = $this->route('user');
        $ignore = $user instanceof User ? $user->id : null;

        return [
            'name' => ['required', 'string', 'max:120'],
            'slug' => ['required', 'string', 'max:120', Rules::SLUG, Rule::unique('users', 'slug')->ignore($ignore)],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique('users', 'email')->ignore($ignore)],
            'role' => ['required', Rule::enum(Role::class)],
            'bio' => ['nullable', 'string', 'max:2000'],
            'avatar_media_id' => ['nullable', 'integer', 'exists:media,id'],
            'links' => ['array', 'max:6'],
            'links.*.label' => ['required', 'string', 'max:60'],
            'links.*.url' => ['required', 'url:https,http', 'max:255'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return ['links.*.label' => 'libellé du lien', 'links.*.url' => 'adresse du lien', 'role' => 'rôle', 'bio' => 'biographie'];
    }
}
