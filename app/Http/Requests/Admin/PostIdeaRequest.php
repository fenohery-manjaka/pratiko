<?php

namespace App\Http\Requests\Admin;

use App\Enums\PostIdeaStatus;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PostIdeaRequest extends FormRequest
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
            'question' => ['required', 'string', 'max:255'],
            'keyword' => ['nullable', 'string', 'max:120'],
            'tool_id' => ['nullable', 'integer', 'exists:tools,id'],
            'status' => ['required', Rule::enum(PostIdeaStatus::class)],
            'post_id' => ['nullable', 'integer', 'exists:posts,id'],
        ];
    }
}
