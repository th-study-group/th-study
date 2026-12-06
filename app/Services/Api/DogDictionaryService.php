<?php

namespace App\Services\Api;

use App\Models\AiAgentJobHistory;
use App\Models\DogDictionary;
use App\Models\Note;
use App\Repositories\Api\DogDictionaryRepository;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

/**
 * 개사전 MCP API 서비스
 *
 * 개사전 CRUD, Note 연결, 작업 이력 및 페이지 조회를 처리한다.
 */
class DogDictionaryService
{
    /**
     * 개사전 서비스를 생성한다.
     */
    public function __construct(
        private readonly DogDictionaryRepository $dogDictionaryRepository
    ) {}

    /**
     * 개사전 목록을 페이지 단위로 조회한다.
     *
     * @param array $data 검색 및 페이지네이션 조건
     */
    public function search(array $data): LengthAwarePaginator
    {
        $dictionaries = $this->dogDictionaryRepository->paginateDogDictionaries($data);

        Log::info('[DogDictionary][MCP] Service 조회 완료', [
            'user_idx' => Auth::id(),
            'parameters' => $data,
            'pagination' => [
                'current_page' => $dictionaries->currentPage(),
                'per_page' => $dictionaries->perPage(),
                'total' => $dictionaries->total(),
                'last_page' => $dictionaries->lastPage(),
            ],
            'count' => $dictionaries->count(),
        ]);

        return $dictionaries;
    }

    /**
     * 개사전 항목을 등록하거나 삭제된 항목을 복구한다.
     *
     * @param array $data 개사전 정보 및 작업 메타데이터
     * @param string $agentName 이력에 기록할 AI 에이전트명
     */
    public function create(array $data, string $agentName): DogDictionary
    {
        return DB::transaction(function () use ($data, $agentName) {
            $dictionary = $this->findOrFailDeletedOrActive($data['term']);
            if ($dictionary?->delete_datetime !== null) {
                $before = $dictionary->toArray();
                $dictionary->forceFill(array_merge($this->attributes($data), ['delete_datetime' => null, 'delete_user_idx' => null, 'update_user_idx' => Auth::id()]))->save();
                $this->history('restore', [$dictionary->idx], $agentName, $before, $dictionary->fresh()->toArray(), $data['job_reason'] ?? null);

                Log::info('[DogDictionary][Restore] 복구 완료', [
                    'user_idx' => Auth::id(),
                    'dog_dictionary_idx' => $dictionary->idx,
                    'agent_name' => $agentName,
                ]);

                return $dictionary->fresh();
            }
            if ($dictionary) {
                throw ValidationException::withMessages(['term' => '활성 개사전 명칭이 이미 존재합니다.']);
            }
            try {
                $dictionary = DogDictionary::create(array_merge($this->attributes($data), ['create_user_idx' => Auth::id()]));
            } catch (UniqueConstraintViolationException $e) {
                throw ValidationException::withMessages(['term' => '개사전 명칭이 중복되었습니다.']);
            }
            $this->history(
                'create',
                [$dictionary->idx],
                $agentName,
                null,
                $dictionary->toArray(),
                $data['job_reason'] ?? null
            );

            Log::info('[DogDictionary][Create] 등록 완료', [
                'user_idx' => Auth::id(),
                'dog_dictionary_idx' => $dictionary->idx,
                'agent_name' => $agentName,
            ]);

            return $dictionary;
        });
    }

    /**
     * 여러 개사전 항목을 하나의 트랜잭션으로 등록하거나 복구한다.
     *
     * @param array $data 등록 항목 및 작업 메타데이터
     * @param string $agentName 이력에 기록할 AI 에이전트명
     */
    public function bulkCreate(array $data, string $agentName): array
    {
        return DB::transaction(function () use ($data, $agentName) {
            $items = $data['items'];
            $terms = array_column($items, 'term');
            if (count($terms) !== count(array_unique($terms))) {
                throw ValidationException::withMessages(['items' => '요청 내부에 중복된 개사전 명칭이 있습니다.']);
            }
            $created = [];
            foreach ($items as $item) {
                $existing = DogDictionary::withTrashed()->where('term', $item['term'])->lockForUpdate()->first();
                if ($existing && $existing->delete_datetime === null) {
                    throw ValidationException::withMessages(['items' => "활성 명칭이 이미 존재합니다: {$item['term']}"]);
                }
                if ($existing) {
                    $existing->forceFill(array_merge($this->attributes($item), ['delete_datetime' => null, 'delete_user_idx' => null, 'update_user_idx' => Auth::id()]))->save();
                    $created[] = $existing;
                } else {
                    $created[] = DogDictionary::create(array_merge($this->attributes($item), ['create_user_idx' => Auth::id()]));
                }
            }
            $ids = array_map(fn ($item) => $item->idx, $created);
            $this->history(
                'create_bulk',
                $ids,
                $agentName,
                null,
                $created,
                $data['job_reason'] ?? null
            );

            Log::info('[DogDictionary][BulkCreate] 다건 등록 완료', [
                'user_idx' => Auth::id(),
                'dog_dictionary_indices' => $ids,
                'count' => count($ids),
                'agent_name' => $agentName,
            ]);

            return $created;
        });
    }

    /**
     * 기존 개사전 항목을 수정한다.
     *
     * @param array $data 개사전 IDX, 수정 정보 및 작업 메타데이터
     * @param string $agentName 이력에 기록할 AI 에이전트명
     */
    public function update(array $data, string $agentName): DogDictionary
    {
        return DB::transaction(function () use ($data, $agentName) {
            $item = DogDictionary::findOrFail($data['idx']);
            $before = $item->toArray();
            if (isset($data['term']) && DogDictionary::where('term', $data['term'])->where('idx', '!=', $item->idx)->exists()) {
                throw ValidationException::withMessages(['term' => '활성 개사전 명칭이 이미 존재합니다.']);
            }
            $item->forceFill(array_merge($this->attributes($data), ['update_user_idx' => Auth::id()]))->save();
            $this->history('update', [$item->idx], $agentName, $before, $item->fresh()->toArray(), $data['job_reason'] ?? null);

            Log::info('[DogDictionary][Update] 수정 완료', [
                'user_idx' => Auth::id(),
                'dog_dictionary_idx' => $item->idx,
                'agent_name' => $agentName,
            ]);

            return $item->fresh();
        });
    }

    /**
     * 개사전 항목을 소프트 삭제하고 작업 이력을 기록한다.
     *
     * @param array $data 개사전 IDX 및 작업 메타데이터
     * @param string $agentName 이력에 기록할 AI 에이전트명
     */
    public function delete(array $data, string $agentName): void
    {
        DB::transaction(function () use ($data, $agentName) {
            $item = DogDictionary::findOrFail($data['idx']);
            $before = $item->toArray();
            $userIdx = Auth::id();

            // SoftDeletes의 삭제 처리와 분리하여 삭제 사용자 IDX를 먼저 확정한다.
            $item->forceFill(['delete_user_idx' => $userIdx])->saveQuietly();
            $item->delete();

            $after = DogDictionary::withTrashed()->findOrFail($item->idx)->toArray();
            $this->history('delete', [$item->idx], $agentName, $before, $after, $data['job_reason'] ?? null);

            Log::info('[DogDictionary][Delete] 삭제 완료', [
                'user_idx' => $userIdx,
                'dog_dictionary_idx' => $item->idx,
                'agent_name' => $agentName,
            ]);
        });
    }

    /**
     * 개사전 항목과 활성 Note를 연결하거나 연결 해제한다.
     *
     * @param array $data 개사전 IDX, Note IDX 및 작업 메타데이터
     * @param string $agentName 이력에 기록할 AI 에이전트명
     * @param bool $unlink 기존 연결을 해제할지 여부
     */
    public function link(array $data, string $agentName, bool $unlink = false): void
    {
        DB::transaction(function () use ($data, $agentName, $unlink) {
            $dictionary = DogDictionary::findOrFail($data['idx']);
            $note = Note::where('use_flag', 1)->findOrFail($data['note_idx']);
            if ($unlink) {
                DB::table('dog_dictionary_note_map')->where($this->map($dictionary->idx, $note->idx))->delete();
            } else {
                DB::table('dog_dictionary_note_map')->insertOrIgnore($this->map($dictionary->idx, $note->idx));
            }
            $this->history($unlink ? 'note_unlink' : 'note_link', [$dictionary->idx], $agentName, null, ['note_idx' => $note->idx], $data['job_reason'] ?? null);

            Log::info('[DogDictionary][Note] 노트 연결 작업 완료', [
                'user_idx' => Auth::id(),
                'dog_dictionary_idx' => $dictionary->idx,
                'note_idx' => $note->idx,
                'job_type' => $unlink ? 'note_unlink' : 'note_link',
                'agent_name' => $agentName,
            ]);
        });
    }

    /**
     * 개사전 항목의 AI 작업 이력을 페이지 단위로 조회한다.
     *
     * @param array $data 선택적 개사전 IDX 및 페이지네이션 조건
     */
    public function histories(array $data): LengthAwarePaginator
    {
        $histories = AiAgentJobHistory::query()
            ->when($data['idx'] ?? null, function ($query, $value) {
                $query->where('target_table', 'dog_dictionaries')
                    ->whereJsonContains('target_identifier', (int) $value);
            })
            ->latest('idx')
            ->paginate($data['per_page'] ?? 20);

        Log::info('[DogDictionary][History] 이력 조회 완료', [
            'user_idx' => Auth::id(),
            'parameters' => $data,
            'pagination' => [
                'current_page' => $histories->currentPage(),
                'per_page' => $histories->perPage(),
                'total' => $histories->total(),
                'last_page' => $histories->lastPage(),
            ],
            'count' => $histories->count(),
        ]);

        return $histories;
    }

    /**
     * 개사전 항목에 연결된 활성 Note 목록을 조회한다.
     *
     * @param array $data 개사전 IDX 및 페이지네이션 조건
     */
    public function notes(array $data): LengthAwarePaginator
    {
        return DogDictionary::findOrFail($data['idx'])
            ->notes()
            ->where('notes.use_flag', 1)
            ->orderByDesc('notes.idx')
            ->paginate($data['per_page'] ?? 20);
    }

    /**
     * 활성 Note에 연결된 개사전 항목 목록을 조회한다.
     *
     * @param array $data Note IDX 및 페이지네이션 조건
     */
    public function dictionariesByNote(array $data): LengthAwarePaginator
    {
        return Note::where('use_flag', 1)
            ->findOrFail($data['note_idx'])
            ->dogDictionaries()
            ->orderByDesc('dog_dictionaries.idx')
            ->paginate($data['per_page'] ?? 20);
    }

    /**
     * 개사전 저장에 허용된 모델 속성만 추출한다.
     */
    private function attributes(array $data): array
    {
        return array_intersect_key($data, array_flip(['term', 'meaning', 'category', 'comment']));
    }

    /**
     * 개사전과 Note 연결 정보의 저장 배열을 생성한다.
     */
    private function map(int $dictionaryIdx, int $noteIdx): array
    {
        return ['dog_dictionary_idx' => $dictionaryIdx, 'note_idx' => $noteIdx];
    }

    /**
     * 행 잠금을 유지하면서 활성 또는 소프트 삭제된 항목을 조회한다.
     */
    private function findOrFailDeletedOrActive(string $term): ?DogDictionary
    {
        return DogDictionary::withTrashed()->where('term', $term)->lockForUpdate()->first();
    }

    /**
     * 공통 AI 작업 이력 테이블에 개사전 작업을 저장한다.
     */
    private function history(string $type, array $ids, ?string $agent, mixed $before, mixed $after, ?string $reason): void
    {
        AiAgentJobHistory::create([
            'target_table' => 'dog_dictionaries',
            'target_identifier' => $ids,
            'job_type' => $type,
            'agent_name' => $agent,
            'before_data' => $before,
            'after_data' => $after,
            'job_reason' => $reason,
            'request_user_idx' => Auth::id(),
            'create_datetime' => now(),
        ]);
    }
}
