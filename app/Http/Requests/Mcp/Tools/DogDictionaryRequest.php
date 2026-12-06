<?php

namespace App\Http\Requests\Mcp\Tools;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\Log;
use Illuminate\Contracts\Validation\Validator;

/**
 * 개사전 MCP API 요청 검증 클래스
 */
class DogDictionaryRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $readRoutes = [
            'mcp.tools.dog-dictionary.index',
            'mcp.tools.dog-dictionary.show',
            'mcp.tools.dog-dictionary.history',
            'mcp.tools.dog-dictionary.notes',
            'mcp.tools.dog-dictionary.by-note',
        ];

        return in_array($this->route()->getName(), $readRoutes, true)
            || $this->user()?->level === 'admin';
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'idx' => ['nullable', 'integer', 'min:1'],
            'term' => ['nullable', 'string', 'max:100'],
            'meaning' => ['nullable', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:50'],
            'comment' => ['nullable', 'string'],
            'agent_name' => ['nullable', 'string', 'in:chatgpt,claude,gemini'],
            'job_reason' => ['nullable', 'string'],
            'note_idx' => ['nullable', 'integer', 'min:1'],
            'items' => ['nullable', 'array', 'min:1', 'max:100'],
            'items.*.term' => ['required_with:items', 'string', 'max:100'],
            'items.*.meaning' => ['required_with:items', 'string', 'max:255'],
            'items.*.category' => ['nullable', 'string', 'max:50'],
            'items.*.comment' => ['nullable', 'string'],
            'page' => ['nullable', 'integer', 'min:1'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'page' => $this->page ?? 1,
            'per_page' => $this->per_page ?? 20,
        ]);

        if ($this->route('idx') !== null) {
            $this->merge(['idx' => $this->route('idx')]);
        }
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            foreach ($this->requiredFields() as $field) {
                if ($this->isEmpty($this->input($field))) {
                    $validator->errors()->add($field, __('validation.required'));
                }
            }

            if (in_array($this->route()->getName(), [
                'mcp.tools.dog-dictionary.link-note',
                'mcp.tools.dog-dictionary.unlink-note',
            ], true) && $this->isEmpty($this->input('note_idx'))) {
                $validator->errors()->add('note_idx', __('validation.required'));
            }
        });
    }

    protected function failedAuthorization(): void
    {
        throw new HttpResponseException(
            response()->json([
                'success' => false,
                'message' => 'Administrator permission required.',
            ], 403)
        );
    }

    private function isEmpty(mixed $value): bool
    {
        return $value === null || $value === '' || $value === [];
    }

    protected function failedValidation(Validator $validator): void
    {
        Log::info('Mcp DogDictionary validation failed', [
            'route' => $this->route()->getName(),
            'model' => 'DogDictionary',
            'ip' => $this->ip(),
            'user_idx' => $this->user()?->idx,
            'errors' => $validator->errors()->toArray(),
        ]);

        throw new HttpResponseException(
            response()->json([
                'success' => false,
                'message' => '유효성 검사 실패',
                'errors' => $validator->errors(),
            ], 422)
        );
    }

    public function messages(): array
    {
        return [
            'page.integer' => __('validation.mcp.integer'),
            'per_page.integer' => __('validation.mcp.integer'),
            'page.min' => __('validation.mcp.min'),
            'per_page.min' => __('validation.mcp.min'),
            'per_page.max' => __('validation.mcp.max_string'),
        ];
    }

    public function attributes(): array
    {
        return [
            'idx' => '개사전 IDX',
            'term' => '용어',
            'meaning' => '의미',
            'category' => '분류',
            'comment' => '설명',
            'agent_name' => 'AI 에이전트명',
            'job_reason' => '작업 사유',
            'note_idx' => '노트 IDX',
            'note_indices' => '노트 IDX 목록',
            'note_indices.*' => '노트 IDX',
            'items' => '개사전 일괄 등록 항목',
            'items.*.term' => '일괄 등록 용어',
            'items.*.meaning' => '일괄 등록 의미',
            'items.*.category' => '일괄 등록 분류',
            'items.*.comment' => '일괄 등록 설명',
            'page' => '페이지 번호',
            'per_page' => '페이지당 조회 개수',
        ];
    }

    private function requiredFields(): array
    {
        return match ($this->route()->getName()) {
            'mcp.tools.dog-dictionary.show',
            'mcp.tools.dog-dictionary.notes' => ['idx'],
            'mcp.tools.dog-dictionary.by-note' => ['note_idx'],
            'mcp.tools.dog-dictionary.update' => ['idx', 'agent_name'],
            'mcp.tools.dog-dictionary.destroy' => ['idx', 'agent_name'],
            'mcp.tools.dog-dictionary.link-note' => ['idx', 'note_idx', 'agent_name'],
            'mcp.tools.dog-dictionary.unlink-note' => ['idx', 'note_idx', 'agent_name'],
            'mcp.tools.dog-dictionary.store' => ['term', 'meaning', 'agent_name'],
            'mcp.tools.dog-dictionary.bulk-store' => ['items', 'agent_name'],
            default => [],
        };
    }
}
