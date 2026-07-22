<?php

declare(strict_types=1);

namespace Varsite\Media\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class StoreMediaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // autoryzacja przez politykę w kontrolerze
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            // mimetypes: walidacja REALNEGO typu (finfo), nie rozszerzenia
            'file' => [
                'required', 'file',
                'max:'.(int) config('media.max_upload_kb'),
                'mimetypes:'.implode(',', (array) config('media.allowed_mimes')),
            ],
            'alt' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'tags' => ['nullable', 'array'],
            'tags.*' => ['string', 'max:50'],
        ];
    }
}
