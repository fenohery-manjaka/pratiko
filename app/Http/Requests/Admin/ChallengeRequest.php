<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ChallengeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('admin');
    }

    /**
     * Le contenu de la fiche est vérifié par ChallengeSheetParser.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return ['source' => ['required', 'string', 'max:'.config('challenges.sheet_max_kilobytes') * 1024]];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return ['source' => 'fiche'];
    }
}
