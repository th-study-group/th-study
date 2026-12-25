<?php

namespace App\Http\Requests\Mcp\Tools;

use App\Models\TrendingKeyword;
use App\Models\TrendingKeywordGroup;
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
            'idx' => ['nullable', 'required_if:action,group_update,group_destroy,keyword_update,keyword_destroy', 'integer', 'min:1'],
            'keyword_group_idx' => ['nullable', 'required_if:action,keyword_store,keyword_bulk_store', 'integer', 'min:1'],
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
            'use_flag' => ['nullable', 'integer', 'in:0,1'],
            'items' => ['nullable', 'array', 'min:1', 'max:100'],
            'items.*.keyword' => ['required_with:items', 'string', 'max:255'],
            'items.*.category' => ['nullable', 'string', 'max:100'],
            'items.*.recommended_title' => ['nullable', 'string', 'max:255'],
            'items.*.recommended_rank' => ['nullable', 'integer', 'min:1'],
            'items.*.recommended_platform' => ['nullable', 'string', 'max:50'],
            'items.*.expected_traffic' => ['nullable', 'string', 'max:50'],
            'items.*.revenue_potential' => ['nullable', 'string', 'max:50'],
            'items.*.recommendation_score' => ['nullable', 'numeric', 'between:0,100'],
            'items.*.selection_reason' => ['nullable', 'string'],
            'items.*.core_content' => ['nullable', 'string'],
            'items.*.writing_direction' => ['nullable', 'string'],
            'items.*.traffic_type' => ['nullable', 'string', 'max:100'],
            'items.*.source_info' => ['nullable', 'string'],
            'items.*.publication_priority' => ['nullable', 'integer', 'min:1'],
            'items.*.comment' => ['nullable', 'string'],
            'items.*.use_flag' => ['nullable', 'integer', 'in:0,1'],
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
        $action = match ($this->route()?->getActionMethod()) {
            'updateGroup' => 'group_update',
            'destroyGroup' => 'group_destroy',
            'storeKeyword' => 'keyword_store',
            'bulkStoreKeyword' => 'keyword_bulk_store',
            'updateKeyword' => 'keyword_update',
            'destroyKeyword' => 'keyword_destroy',
            default => $this->input('action'),
        };

        $this->merge([
            'action' => $action,
            'page' => $this->page ?? 1,
            'per_page' => $this->per_page ?? 20,
        ]);
    }

    /**
     * 변경 대상과 상위 그룹의 소유권을 검증한다.
     */
    public function withValidator($validator): void
    {
        $validator->after(function ($validator): void {
            $action = $this->input('action');
            $userIdx = (int) $this->user()?->idx;

            if (in_array($action, ['group_update', 'group_destroy'], true) && $this->filled('idx')) {
                $exists = TrendingKeywordGroup::query()
                    ->where('idx', (int) $this->input('idx'))
                    ->where('user_idx', $userIdx)
                    ->exists();

                if (! $exists) {
                    $validator->errors()->add('idx', '요청한 키워드 조사 그룹을 찾을 수 없습니다.');
                }
            }

            if (in_array($action, ['keyword_update', 'keyword_destroy'], true) && $this->filled('idx')) {
                $exists = TrendingKeyword::query()
                    ->where('idx', (int) $this->input('idx'))
                    ->where('user_idx', $userIdx)
                    ->exists();

                if (! $exists) {
                    $validator->errors()->add('idx', '요청한 키워드를 찾을 수 없습니다.');
                }
            }

            if (in_array($action, ['keyword_store', 'keyword_bulk_store'], true) && $this->filled('keyword_group_idx')) {
                $exists = TrendingKeywordGroup::query()
                    ->where('idx', (int) $this->input('keyword_group_idx'))
                    ->where('user_idx', $userIdx)
                    ->exists();

                if (! $exists) {
                    $validator->errors()->add('keyword_group_idx', '키워드를 등록할 조사 그룹을 찾을 수 없습니다.');
                }
            }
        });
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
