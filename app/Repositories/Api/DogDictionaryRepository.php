<?php

namespace App\Repositories\Api;

use App\Models\DogDictionary;
use App\Models\AiAgentJobHistory;
use App\Models\Note;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * 개사전 API 레퍼지토리
 */
class DogDictionaryRepository
{
    /**
     * 개사전 항목을 생성한다.
     *
     * @param array $attributes 저장할 개사전 속성
     * @return DogDictionary
     */
    public function create(array $attributes): DogDictionary
    {
        return DogDictionary::create($attributes);
    }

    /**
     * 개사전 항목을 IDX로 조회한다.
     *
     * @param int $idx 개사전 IDX
     * @return DogDictionary
     */
    public function find(int $idx): DogDictionary
    {
        return DogDictionary::query()
            ->where('idx', $idx)
            ->first() ?? abort(404);
    }

    /**
     * 개사전 항목을 수정한다.
     *
     * @param DogDictionary $dictionary 수정할 개사전 항목
     * @param array $attributes 수정할 개사전 속성
     * @return DogDictionary
     */
    public function update(DogDictionary $dictionary, array $attributes): DogDictionary
    {
        $dictionary->forceFill($attributes)->save();
        return $dictionary->fresh();
    }

    /**
     * 개사전 항목을 Soft Delete 처리한다.
     *
     * @param DogDictionary $dictionary 삭제할 개사전 항목
     * @param int $userIdx 삭제 사용자 IDX
     * @return DogDictionary
     */
    public function delete(DogDictionary $dictionary, int $userIdx): DogDictionary
    {
        $dictionary->forceFill(['delete_user_idx' => $userIdx])->saveQuietly();
        $dictionary->delete();
        return DogDictionary::withTrashed()
            ->where('idx', $dictionary->idx)
            ->first() ?? abort(404);
    }

    /**
     * 개사전 항목과 활성 Note의 연결 상태를 변경한다.
     *
     * @param int $dictionaryIdx 개사전 IDX
     * @param int $noteIdx Note IDX
     * @param bool $unlink 연결 해제 여부
     * @return array{0: DogDictionary, 1: Note}
     */
    public function linkNote(int $dictionaryIdx, int $noteIdx, bool $unlink): array
    {
        $dictionary = $this->find($dictionaryIdx);
        $note = Note::query()
            ->where('use_flag', 1)
            ->where('idx', $noteIdx)
            ->first() ?? abort(404);
        if ($unlink) {
            $dictionary->notes()->detach($note->idx);
        } else {
            $dictionary->notes()->syncWithoutDetaching([$note->idx]);
        }

        return [$dictionary, $note];
    }

    /**
     * 개사전 작업 이력을 생성한다.
     *
     * @param array $attributes 저장할 작업 이력 속성
     * @return AiAgentJobHistory
     */
    public function createHistory(array $attributes): AiAgentJobHistory
    {
        return AiAgentJobHistory::create($attributes);
    }

    /**
     * 개사전 작업 이력을 페이지 단위로 조회한다.
     *
     * @param array $data 조회 조건 및 페이지네이션 정보
     * @return LengthAwarePaginator
     */
    public function paginateHistories(array $data): LengthAwarePaginator
    {
        return AiAgentJobHistory::query()
            ->select([
                'idx',
                'target_table',
                'target_identifier',
                'job_type',
                'agent_name',
                'before_data',
                'after_data',
                'job_reason',
                'request_user_idx',
                'create_datetime',
            ])
            ->when($data['idx'] ?? null, function ($query, $value) {
                return $query
                    ->where('target_table', 'dog_dictionaries')
                    ->whereJsonContains('target_identifier', (int) $value);
            })
            ->latest('idx')
            ->paginate($data['per_page'] ?? 20);
    }

    /**
     * 개사전 항목에 연결된 활성 Note를 페이지 단위로 조회한다.
     *
     * @param array $data 개사전 IDX 및 페이지네이션 정보
     * @return LengthAwarePaginator
     */
    public function paginateNotes(array $data): LengthAwarePaginator
    {
        return $this->find((int) $data['idx'])->notes()
            ->select([
                'notes.idx',
                'notes.group_idx',
                'notes.categories_idx',
                'notes.topic_idx',
                'notes.subject',
                'notes.content',
                'notes.thumbnail_path',
                'notes.create_datetime',
                'notes.create_user_idx',
            ])
            ->with(['group:idx,name', 'category:idx,name', 'topic:idx,name'])
            ->where('notes.use_flag', 1)
            ->orderByDesc('notes.idx')
            ->paginate($data['per_page'] ?? 20);
    }

    /**
     * 활성 Note에 연결된 개사전 항목을 페이지 단위로 조회한다.
     *
     * @param array $data Note IDX 및 페이지네이션 정보
     * @return LengthAwarePaginator
     */
    public function paginateDictionariesByNote(array $data): LengthAwarePaginator
    {
        $note = Note::query()
            ->select(['idx', 'use_flag'])
            ->where('use_flag', 1)
            ->where('idx', $data['note_idx'])
            ->first() ?? abort(404);

        return $note->dogDictionaries()
            ->select([
                'dog_dictionaries.idx',
                'dog_dictionaries.term',
                'dog_dictionaries.meaning',
                'dog_dictionaries.category',
                'dog_dictionaries.comment',
                'dog_dictionaries.create_user_idx',
                'dog_dictionaries.update_user_idx',
                'dog_dictionaries.create_datetime',
                'dog_dictionaries.update_datetime',
            ])
            ->with(['notes:idx,subject'])
            ->orderByDesc('dog_dictionaries.idx')
            ->paginate($data['per_page'] ?? 20);
    }
    /**
     * 개사전 목록을 검색 조건과 페이지 단위로 조회한다.
     *
     * @param array $data 검색 및 페이지네이션 조건
     * @return LengthAwarePaginator
     */
    public function paginateDogDictionaries(array $data): LengthAwarePaginator
    {
        return DogDictionary::query()
            ->select([
                'idx',
                'term',
                'meaning',
                'category',
                'comment',
                'create_user_idx',
                'update_user_idx',
                'create_datetime',
                'update_datetime',
            ])
            ->with([
                'notes:idx,subject',
            ])
            ->when($data['idx'] ?? null, function ($query, $value) {
                $query->where('idx', $value);
            })
            ->when($data['term'] ?? null, function ($query, $value) {
                $query->where('term', 'like', "%{$value}%");
            })
            ->when($data['meaning'] ?? null, function ($query, $value) {
                $query->where('meaning', 'like', "%{$value}%");
            })
            ->when($data['category'] ?? null, function ($query, $value) {
                $query->where('category', 'like', "%{$value}%");
            })
            ->orderByDesc('idx')
            ->paginate($data['per_page'] ?? 20);
    }
}
