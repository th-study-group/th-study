<?php

namespace App\Http\Requests\Mcp\Tools;

use App\Models\BlogPublication;
use App\Models\AiDiaryDetail;
use App\Models\Note;
use App\Models\TrendingKeyword;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\Log;

/**
 * 플랫폼별 포스팅 이력 MCP API 요청 검증 클래스
 */
class BlogPublicationRequest extends FormRequest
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
            'platform' => ['nullable', 'string', 'max:50'],
            'title' => ['nullable', 'string', 'max:255'],
            'content' => ['nullable', 'string'],
            'category' => ['nullable', 'string', 'max:100'],
            'primary_keyword' => ['nullable', 'string', 'max:255'],
            'writing_direction' => ['nullable', 'string'],
            'trending_keyword_idx' => ['nullable', 'integer', 'min:1'],
            'diary_detail_idx' => ['nullable', 'integer', 'min:1'],
            'note_idx' => ['nullable', 'integer', 'min:1'],
            'written_datetime' => ['nullable', 'date'],
            'published_datetime' => ['nullable', 'date'],
            'agent_name' => ['nullable', 'in:chatgpt,claude,gemini'],
            'job_reason' => ['nullable', 'string', 'max:1000'],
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
            'action' => match ($this->route()?->getActionMethod()) {
                'update' => 'update',
                'destroy' => 'destroy',
                default => $this->input('action'),
            },
            'page' => $this->page ?? 1,
            'per_page' => $this->per_page ?? 20,
        ]);
    }

    /**
     * 수정·삭제 대상의 소유권을 검증한다.
     */
    public function withValidator($validator): void
    {
        $validator->after(function ($validator): void {
            if (in_array($this->input('action'), ['update', 'destroy'], true) && $this->filled('idx')) {
                $exists = BlogPublication::query()
                    ->where('idx', (int) $this->input('idx'))
                    ->where('user_idx', (int) $this->user()?->idx)
                    ->exists();

                if (! $exists) {
                    $validator->errors()->add('idx', '요청한 블로그 발행 이력을 찾을 수 없습니다.');
                }
            }

            foreach ([
                'trending_keyword_idx' => [TrendingKeyword::class, '실시간 키워드'],
                'diary_detail_idx' => [AiDiaryDetail::class, 'AI 다이어리 상세'],
                'note_idx' => [Note::class, '노트'],
            ] as $field => [$model, $label]) {
                if ($this->filled($field) && ! $model::query()->where('idx', (int) $this->input($field))->exists()) {
                    $validator->errors()->add($field, "연결할 {$label}를 찾을 수 없습니다.");
                }
            }
        });
    }

    /**
     * 검증 실패를 MCP JSON 응답과 로그로 처리한다.
     */
    protected function failedValidation(Validator $validator): void
    {
        Log::info('Mcp BlogPublication validation failed', [
            'action' => 'validate',
            'model' => 'BlogPublication',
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
            'idx' => '포스팅 이력 IDX',
            'platform' => '플랫폼',
            'title' => '제목',
            'content' => '본문',
            'category' => '분류',
            'primary_keyword' => '핵심 키워드',
            'trending_keyword_idx' => '실시간 키워드 IDX',
            'diary_detail_idx' => 'AI 다이어리 상세 IDX',
            'note_idx' => '노트 IDX',
            'written_datetime' => '작성 일시',
            'published_datetime' => '게시 일시',
            'agent_name' => 'AI 에이전트명',
            'page' => '페이지 번호',
            'per_page' => '페이지당 조회 개수',
        ];
    }
}
