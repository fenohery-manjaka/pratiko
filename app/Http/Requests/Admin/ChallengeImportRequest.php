<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\UploadedFile;

class ChallengeImportRequest extends FormRequest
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
        return [
            'sheets' => ['required', 'array', 'max:'.config('challenges.import_max_files')],
            'sheets.*' => ['required', 'file', 'extensions:md,txt', 'mimetypes:text/plain,text/markdown,text/html,text/x-php,application/octet-stream', 'max:'.config('challenges.sheet_max_kilobytes')],
        ];
    }

    /**
     * @return array<string, string> Contenu des fiches, par nom de fichier.
     */
    public function sheets(): array
    {
        $sheets = [];

        /** @var UploadedFile $file */
        foreach ($this->validated('sheets') as $file) {
            $sheets[$file->getClientOriginalName()] = (string) $file->get();
        }

        return $sheets;
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return ['sheets' => 'fiches', 'sheets.*' => 'fiche'];
    }
}
