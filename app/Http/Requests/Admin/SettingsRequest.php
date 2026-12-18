<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class SettingsRequest extends FormRequest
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
        $rules = [
            'site_name' => ['required', 'string', 'max:40'],
            'site_tagline' => ['required', 'string', 'max:120'],
            'site_description' => ['required', 'string', 'max:155'],
            'publisher_name' => ['required', 'string', 'max:80'],
            'contact_email' => ['required', 'email', 'max:255'],
            'adsense_client' => ['nullable', 'regex:/^ca-pub-\d{10,20}$/'],
            'adsense_slots' => ['array:'.implode(',', array_keys(config('pratiko.settings.adsense_slots')))],
            'ads_txt' => ['nullable', 'string', 'max:5000'],
            'search_console_verification' => ['nullable', 'string', 'max:100', 'regex:/^[A-Za-z0-9_-]+$/'],
            'umami_script_url' => ['nullable', 'url:https', 'max:255'],
            'umami_website_id' => ['nullable', 'uuid'],
        ];

        foreach (array_keys(config('pratiko.settings.adsense_slots')) as $slot) {
            $rules["adsense_slots.{$slot}"] = ['nullable', 'regex:/^\d{6,20}$/'];
        }

        return $rules;
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'adsense_client.regex' => 'L\'identifiant AdSense ressemble à « ca-pub-1234567890123456 ».',
            'adsense_slots.*.regex' => 'Un emplacement AdSense est un nombre (data-ad-slot).',
        ];
    }
}
