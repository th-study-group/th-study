<?php

namespace App\Http\Requests\Mcp\Tools;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\Log;

/**
 * AI 다이어리 MCP API 요청 검증 클래스
 */
class AiDiaryRequest extends FormRequest
{
    /**
     * 인증된 MCP 요청인지 확인한다.
     */
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * 요청 값 검증 규칙을 반환한다.
     *
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'idx' => ['nullable', 'required_if:action,update,destroy', 'integer', 'min:1'],
            'diary_idx' => ['nullable', 'required_if:action,detail_store', 'integer', 'min:1'],
            'diary_detail_idx' => ['nullable', 'required_if:action,map,unmap', 'integer', 'min:1'],
            'title' => ['nullable', 'required_if:action,store,detail_store', 'string', 'max:255'],
            'conversation_identifier' => ['nullable', 'string', 'max:255'],
            'topic' => ['nullable', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:100'],
            'summary' => ['nullable', 'string'],
            'conversation_date' => ['nullable', 'required_if:action,detail_store', 'date'],
            'ideas' => ['nullable', 'string'],
            'decisions' => ['nullable', 'string'],
            'result' => ['nullable', 'string'],
            'next_plan' => ['nullable', 'string'],
            'agent_name' => ['nullable', 'required_if:action,detail_store', 'in:chatgpt,claude,gemini'],
            'note_idx' => ['nullable', 'integer', 'min:1'],
            'dog_dictionary_idx' => ['nullable', 'integer', 'min:1'],
            'relation_type' => ['nullable', 'in:reference,result'],
            'page' => ['nullable', 'integer', 'min:1'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],
            'action' => ['nullable', 'in:store,update,destroy,detail_store,detail_update,detail_destroy,map,unmap'],
            'job_reason' => ['nullable', 'string', 'max:1000'],
        ];
    }

    /**
     * 페이지네이션 기본값을 요청에 적용한다.
     */
    protected function prepareForValidation(): void
    {
        $action = match (true) {
            $this->is('*/tools/ai-diaries/store') => 'store',
            $this->is('*/tools/ai-diaries/update') => 'update',
            $this->is('*/tools/ai-diaries/destroy') => 'destroy',
            $this->is('*/tools/ai-diary-details/store') => 'detail_store',
            $this->is('*/tools/ai-diary-details/update') => 'detail_update',
            $this->is('*/tools/ai-diary-details/destroy') => 'detail_destroy',
            $this->is('*/tools/ai-diary-details/map') => 'map',
            $this->is('*/tools/ai-diary-details/unmap') => 'unmap',
            default => $this->input('action'),
        };

        $this->merge([
            'action' => $action,
            'page' => $this->page ?? 1,
            'per_page' => $this->per_page ?? 20,
        ]);
    }

    /**
     * 검증 실패를 MCP JSON 응답과 로그로 처리한다.
     */
    protected function failedValidation(Validator $validator): void
    {
        Log::info('Mcp AiDiary validation failed', [
            'action' => 'validate',
            'model' => 'AiDiary',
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

    /**
     * 검증 오류 메시지를 반환한다.
     */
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

    /**
     * 검증 필드의 한글 이름을 반환한다.
     */
    public function attributes(): array
    {
        return [
            'idx' => 'AI 다이어리 IDX',
            'diary_idx' => 'AI 다이어리 IDX',
            'title' => '제목',
            'conversation_identifier' => '대화 식별자',
            'topic' => '주제',
            'category' => '분류',
            'summary' => '요약',
            'conversation_date' => '대화 일자',
            'agent_name' => 'AI 에이전트명',
            'note_idx' => '노트 IDX',
            'dog_dictionary_idx' => '개사전 IDX',
            'relation_type' => '노트 연결 역할',
            'page' => '페이지 번호',
            'per_page' => '페이지당 조회 개수',
        ];
    }
}
