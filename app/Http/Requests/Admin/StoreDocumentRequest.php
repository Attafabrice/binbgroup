<?php

namespace App\Http\Requests\Admin;

use App\Enums\DocumentType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreDocumentRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public static function allowedTypes(): array{
        // le PDF de devis est généré par le système, jamais téléversé
        return array_values(array_filter(array_map(fn ($t) => $t->value, DocumentType::cases()), fn ($v) => $v !== 'devis'));
    }

    public function rules(): array{
        return [
            'title' => ['required', 'string', 'max:255'],
            'type'  => ['required', Rule::in(self::allowedTypes())],
            'file'  => ['required', 'file', 'mimes:pdf,jpg,jpeg,png,webp,docx,xlsx', 'max:20480'],
        ];
    }
}