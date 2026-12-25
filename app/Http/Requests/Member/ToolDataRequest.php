<?php

namespace App\Http\Requests\Member;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ToolDataRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'revision' => ['required', 'integer', 'min:0'],
            'donnees' => ['required', 'array', function (string $attribute, mixed $value, Closure $fail): void {
                if (strlen((string) json_encode($value)) > config('members.tool_data_max_kilobytes') * 1024) {
                    $fail('Cette sauvegarde est trop lourde.');
                }
            }],
            'resume' => ['nullable', 'string', 'max:160'],
        ];
    }
}
