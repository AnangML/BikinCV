<?php

declare(strict_types=1);

namespace App\Http\Requests\Cv;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

final class RefineCvTextRequest extends FormRequest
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
        $limits = config('cv_ai.limits', []);
        $maxFields = max(1, (int) ($limits['max_fields_per_operation'] ?? 30));
        $maxFieldChars = max(1, (int) ($limits['max_field_chars'] ?? 1000));

        return [
            'language' => ['required', 'string', 'in:id,en'],
            'targets' => ['required', 'array', 'min:1', 'max:'.$maxFields],
            'targets.*.key' => [
                'required',
                'string',
                'max:100',
                'distinct',
                'regex:/^(?:personal\.summary|experiences\.\d+\.bullets\.\d+|projects\.\d+\.description|trainings\.\d+\.description)$/',
            ],
            'targets.*.text' => [
                'required',
                'string',
                'max:'.$maxFieldChars,
                function (string $attribute, mixed $value, Closure $fail): void {
                    if (! is_string($value) || trim($value) === '') {
                        $fail('Teks target tidak boleh kosong.');
                    }
                },
            ],
        ];
    }

    /**
     * @return array<int, Closure>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->isNotEmpty()) {
                    return;
                }

                $targets = $this->input('targets', []);
                if (! is_array($targets)) {
                    return;
                }

                $totalChars = 0;
                foreach ($targets as $target) {
                    if (is_array($target) && is_string($target['text'] ?? null)) {
                        $totalChars += mb_strlen($target['text'], 'UTF-8');
                    }
                }

                $maxChars = max(1, (int) config('cv_ai.limits.max_chars_per_operation', 6000));
                if ($totalChars > $maxChars) {
                    $validator->errors()->add(
                        'targets',
                        'Total teks melebihi batas '.$maxChars.' karakter per permintaan.',
                    );
                }
            },
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'language.required' => 'Bahasa dokumen wajib dipilih.',
            'language.in' => 'Bahasa dokumen tidak didukung.',
            'targets.required' => 'Pilih setidaknya satu teks untuk dikoreksi.',
            'targets.array' => 'Format target koreksi tidak valid.',
            'targets.min' => 'Pilih setidaknya satu teks untuk dikoreksi.',
            'targets.max' => 'Terlalu banyak field dalam satu permintaan.',
            'targets.*.key.required' => 'Kunci target wajib diisi.',
            'targets.*.key.regex' => 'Field target tidak didukung.',
            'targets.*.key.distinct' => 'Target yang sama tidak boleh dikirim dua kali.',
            'targets.*.text.required' => 'Teks target wajib diisi.',
            'targets.*.text.max' => 'Satu field maksimal :max karakter.',
        ];
    }
}
