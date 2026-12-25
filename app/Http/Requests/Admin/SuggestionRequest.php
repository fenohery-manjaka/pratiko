<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class SuggestionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('admin');
    }

    /**
     * Une suggestion mène à un outil ou à un guide, jamais aux deux.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'tool_id' => ['required', 'integer', 'exists:tools,id'],
            'mechanism' => ['nullable', 'string', 'max:80'],
            'phrase' => ['required', 'string', 'max:160'],
            'target_tool_id' => ['nullable', 'required_without:target_post_id', 'integer', 'exists:tools,id', 'different:tool_id'],
            'target_post_id' => ['nullable', 'prohibits:target_tool_id', 'integer', 'exists:posts,id'],
            'position' => ['required', 'integer', 'min:0', 'max:9999'],
            'is_active' => ['boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'target_tool_id.required_without' => 'Choisis un outil ou un guide vers lequel mener.',
            'target_tool_id.different' => 'Une suggestion ne peut pas mener au même outil.',
            'target_post_id.prohibits' => 'Choisis un outil ou un guide, pas les deux.',
        ];
    }
}
