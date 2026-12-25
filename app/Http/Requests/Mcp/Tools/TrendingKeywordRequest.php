<?php

namespace App\Http\Requests\Mcp\Tools;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\Log;

/**
 * 실시간 키워드 MCP API 요청 검증 클래스
 */
class TrendingKeywordRequest extends FormRequest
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
            'idx' => ['nullable', 'integer', 'min:1'],
            'keyword_group_idx' => ['nullable', 'integer', 'min:1'],
            'job_reason' => ['nullable', 'string', 'max:1000'],
            'research_date' => ['nullable', 'date'],
            'title' => ['nullable', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:100'],
            'summary' => ['nullable', 'string'],
            'opinion' => ['nullable', 'string'],
            'keyword' => ['nullable', 'string', 'max:255'],
            'recommended_title' => ['nullable', 'string', 'max:255'],
            'recommended_rank' => ['nullable', 'integer', 'min:1'],
            'recommended_platform' => ['nullable', 'string', 'max:50'],
            'expected_traffic' => ['nullable', 'string', 'max:50'],
            'revenue_potential' => ['nullable', 'string', 'max:50'],
            'recommendation_score' => ['nullable', 'numeric', 'between:0,100'],
            'selection_reason' => ['nullable', 'string'],
            'core_content' => ['nullable', 'string'],
            'writing_direction' => ['nullable', 'string'],
            'traffic_type' => ['nullable', 'string', 'max:100'],
            'source_info' => ['nullable', 'string'],
            'publication_priority' => ['nullable', 'integer', 'min:1'],
            'comment' => ['nullable', 'string'],
            'use_flag' => ['nullable', 'in:0,1,Y,N'],
            'items' => ['nullable', 'array', 'min:1', 'max:100'],
            'items.*.keyword' => ['required_with:items', 'string', 'max:255'],
            'agent_name' => ['nullable', 'in:chatgpt,claude,gemini'],
            'page' => ['nullable', 'integer', 'min:1'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],
        ];
    }

    /**
     * 페이지네이션 기본값을 요청에 적용한다.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'page' => $this->page ?? 1,
            'per_page' => $this->per_page ?? 20,
        ]);
    }

    /**
     * 검증 실패를 MCP JSON 응답과 로그로 처리한다.
     */
    protected function failedValidation(Validator $validator): void
    {
        Log::info('Mcp TrendingKeyword validation failed', [
            'action' => 'validate',
            'model' => 'TrendingKeyword',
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
            'idx' => '키워드 IDX',
            'keyword_group_idx' => '키워드 조사 IDX',
            'research_date' => '조사 일자',
            'title' => '조사 제목',
            'category' => '분류',
            'keyword' => '키워드',
            'agent_name' => 'AI 에이전트명',
            'items' => '키워드 항목 목록',
            'items.*.keyword' => '키워드 항목',
            'page' => '페이지 번호',
            'per_page' => '페이지당 조회 개수',
        ];
    }
}
