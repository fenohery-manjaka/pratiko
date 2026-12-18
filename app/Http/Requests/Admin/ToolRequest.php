<?php

namespace App\Http\Requests\Admin;

use App\Models\Tool;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ToolRequest extends FormRequest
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
        $tool = $this->route('tool');

        return [
            'name' => ['required', 'string', 'max:120'],
            'slug' => ['required', 'string', 'max:120', Rules::SLUG, Rule::unique('tools', 'slug')->ignore($tool instanceof Tool ? $tool->id : null)],
            'component_key' => ['required', 'string', Rule::in(array_keys(config('pratiko.tool_components')))],
            'summary' => ['nullable', 'string', 'max:255'],
            'intro_html' => ['nullable', 'string', 'max:200000'],
            'howto_html' => ['nullable', 'string', 'max:100000'],
            'is_published' => ['boolean'],
            'position' => ['required', 'integer', 'min:0', 'max:9999'],
            'faqs' => ['array', 'max:30'],
            'faqs.*.question' => ['required', 'string', 'max:255'],
            'faqs.*.answer_html' => ['required', 'string', 'max:20000'],
            ...Rules::seo(),
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return ['faqs.*.question' => 'question', 'faqs.*.answer_html' => 'réponse', 'component_key' => 'calculateur'];
    }
}
