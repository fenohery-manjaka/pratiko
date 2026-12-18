<?php

namespace App\Http\Requests\Admin;

use App\Models\Category;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CategoryRequest extends FormRequest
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
        $category = $this->route('category');

        return [
            'name' => ['required', 'string', 'max:120'],
            'slug' => ['required', 'string', 'max:120', Rules::SLUG, Rule::unique('categories', 'slug')->ignore($category instanceof Category ? $category->id : null)],
            'intro_html' => ['nullable', 'string', 'max:100000'],
            'tool_id' => ['nullable', 'integer', 'exists:tools,id'],
            'position' => ['required', 'integer', 'min:0', 'max:9999'],
            ...Rules::seo(),
        ];
    }
}
