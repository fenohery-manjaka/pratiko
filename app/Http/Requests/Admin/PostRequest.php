<?php

namespace App\Http\Requests\Admin;

use App\Enums\PostStatus;
use App\Enums\PostType;
use App\Models\Post;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PostRequest extends FormRequest
{
    public function authorize(): bool
    {
        $post = $this->route('post');

        return $post instanceof Post
            ? $this->user()->can('update', $post)
            : $this->user()->can('create', Post::class);
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $post = $this->route('post');

        return [
            'type' => ['required', Rule::enum(PostType::class)],
            'title' => ['required', 'string', 'max:200'],
            'slug' => ['required', 'string', 'max:160', Rules::SLUG, Rule::unique('posts', 'slug')->ignore($post instanceof Post ? $post->id : null)],
            'excerpt' => ['nullable', 'string', 'max:300'],
            'body_html' => ['required', 'string', 'max:500000'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'tool_id' => ['nullable', 'integer', 'exists:tools,id'],
            'cover_media_id' => ['nullable', 'integer', 'exists:media,id'],
            'status' => ['required', Rule::enum(PostStatus::class)],
            'canonical_url' => ['nullable', 'url:https,http', 'max:255'],
            'noindex' => ['boolean'],
            ...Rules::seo(),
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'title' => 'titre',
            'body_html' => 'contenu',
            'category_id' => 'catégorie',
            'excerpt' => 'résumé',
            'canonical_url' => 'URL canonique',
            'seo_title' => 'titre SEO',
            'seo_description' => 'description SEO',
        ];
    }
}
