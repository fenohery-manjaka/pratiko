<?php

namespace App\Http\Requests\Settings;

use App\Concerns\PasswordValidationRules;
use App\Enums\Role;
use App\Models\User;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class ProfileDeleteRequest extends FormRequest
{
    use PasswordValidationRules;

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'password' => $this->currentPasswordRules(),
        ];
    }

    /**
     * Un auteur garde ses articles publiés, et le site garde au moins un administrateur
     * (l'inscription publique est fermée).
     *
     * @return array<int, callable(Validator): void>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                /** @var User $user */
                $user = $this->user();

                if ($user->posts()->exists()) {
                    $validator->errors()->add('password', 'Ce compte a écrit des articles : demande à un administrateur de les attribuer à un autre auteur avant de le supprimer.');
                } elseif ($user->isAdmin() && User::query()->where('role', Role::Admin)->count() === 1) {
                    $validator->errors()->add('password', 'Tu es le seul administrateur : crée un autre administrateur avant de supprimer ce compte.');
                }
            },
        ];
    }
}
