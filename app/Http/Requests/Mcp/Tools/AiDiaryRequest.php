<?php

namespace App\Http\Requests\Mcp\Tools;

use App\Models\AiDiary;
use App\Models\AiDiaryDetail;
use App\Models\DogDictionary;
use App\Models\Note;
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
            'idx' => ['nullable', 'required_if:action,update,destroy,detail_update,detail_destroy', 'integer', 'min:1'],
            'target_table' => ['nullable', 'required_with:target_idx', 'in:th_ai_diaries,th_ai_diary_details,dog_dictionaries,th_trending_keyword_groups,th_trending_keywords,th_blog_publications'],
            'target_idx' => ['nullable', 'required_with:target_table', 'integer', 'min:1'],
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
        $action = match ($this->route()?->getActionMethod()) {
            'store' => 'store',
            'update' => 'update',
            'destroy' => 'destroy',
            'storeDetail' => 'detail_store',
            'updateDetail' => 'detail_update',
            'destroyDetail' => 'detail_destroy',
            'map' => 'map',
            'unmap' => 'unmap',
            default => $this->input('action'),
        };

        $this->merge([
            'action' => $action,
            'page' => $this->page ?? 1,
            'per_page' => $this->per_page ?? 20,
        ]);
    }

    /**
     * 삭제 대상 소유권과 매핑 대상 조합을 추가 검증한다.
     */
    public function withValidator($validator): void
    {
        $validator->after(function ($validator): void {
            $action = $this->input('action');
            $userIdx = (int) $this->user()?->idx;

            if (in_array($action, ['update', 'destroy'], true) && $this->filled('idx')) {
                $exists = AiDiary::query()
                    ->where('idx', (int) $this->input('idx'))
                    ->where('user_idx', $userIdx)
                    ->exists();

                if (! $exists) {
                    $validator->errors()->add('idx', '요청한 AI 다이어리를 찾을 수 없습니다.');
                }
            }

            if ($action === 'detail_store' && $this->filled('diary_idx')) {
                $exists = AiDiary::query()
                    ->where('idx', (int) $this->input('diary_idx'))
                    ->where('user_idx', $userIdx)
                    ->exists();

                if (! $exists) {
                    $validator->errors()->add('diary_idx', '상세 기록을 등록할 AI 다이어리를 찾을 수 없습니다.');
                }
            }

            if (in_array($action, ['detail_update', 'detail_destroy', 'map', 'unmap'], true)) {
                $detailIdx = $action === 'map' || $action === 'unmap'
                    ? $this->input('diary_detail_idx')
                    : $this->input('idx');

                if ($detailIdx && ! $this->ownedDetailExists((int) $detailIdx, $userIdx, $action === 'detail_destroy')) {
                    $field = $action === 'map' || $action === 'unmap' ? 'diary_detail_idx' : 'idx';
                    $validator->errors()->add($field, '요청한 AI 다이어리 상세를 찾을 수 없습니다.');
                }
            }

            if (! in_array($this->input('action'), ['map', 'unmap'], true)) {
                return;
            }

            $hasDictionary = $this->filled('dog_dictionary_idx');
            $hasNote = $this->filled('note_idx');

            if ($hasDictionary === $hasNote) {
                $validator->errors()->add('dog_dictionary_idx', '개사전 또는 노트 중 하나만 지정해야 합니다.');
            }

            if ($hasNote && ! $this->filled('relation_type')) {
                $validator->errors()->add('relation_type', '노트 연결 역할을 지정해야 합니다.');
            }

            if ($hasDictionary && $this->filled('relation_type')) {
                $validator->errors()->add('relation_type', '개사전 매핑에는 노트 연결 역할을 사용할 수 없습니다.');
            }

            if ($hasDictionary && $this->filled('dog_dictionary_idx')) {
                $exists = DogDictionary::query()
                    ->where('idx', (int) $this->input('dog_dictionary_idx'))
                    ->exists();

                if (! $exists) {
                    $validator->errors()->add('dog_dictionary_idx', '요청한 개사전 항목을 찾을 수 없습니다.');
                }
            }

            if ($hasNote && $this->filled('note_idx')) {
                $exists = Note::query()
                    ->where('idx', (int) $this->input('note_idx'))
                    ->exists();

                if (! $exists) {
                    $validator->errors()->add('note_idx', '요청한 노트를 찾을 수 없습니다.');
                }
            }

            if ($this->input('action') === 'unmap' && $hasDictionary && $this->filled('diary_detail_idx')) {
                $mappingExists = AiDiaryDetail::query()
                    ->where('idx', (int) $this->input('diary_detail_idx'))
                    ->whereHas('dogDictionaries', function ($query): void {
                        $query->where('dog_dictionaries.idx', (int) $this->input('dog_dictionary_idx'));
                    })
                    ->exists();

                if (! $mappingExists) {
                    $validator->errors()->add('dog_dictionary_idx', '해제할 개사전 연결을 찾을 수 없습니다.');
                }
            }

            if ($this->input('action') === 'unmap' && $hasNote && $this->filled('diary_detail_idx')) {
                $mappingExists = AiDiaryDetail::query()
                    ->where('idx', (int) $this->input('diary_detail_idx'))
                    ->whereHas('notes', function ($query): void {
                        $query->where('notes.idx', (int) $this->input('note_idx'))
                            ->wherePivot('relation_type', $this->input('relation_type'));
                    })
                    ->exists();

                if (! $mappingExists) {
                    $validator->errors()->add('note_idx', '해제할 노트 연결을 찾을 수 없습니다.');
                }
            }
        });
    }

    /**
     * 인증 사용자가 소유한 상세 기록인지 확인한다.
     */
    private function ownedDetailExists(int $detailIdx, int $userIdx, bool $includeDeletedDiary): bool
    {
        return AiDiaryDetail::query()
            ->where('idx', $detailIdx)
            ->whereHas('diary', function ($query) use ($userIdx, $includeDeletedDiary): void {
                if ($includeDeletedDiary) {
                    $query->withTrashed();
                }

                $query->where('user_idx', $userIdx);
            })
            ->exists();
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
