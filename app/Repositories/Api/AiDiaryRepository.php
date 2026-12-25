<?php

namespace App\Repositories\Api;

use App\Models\AiDiary;
use App\Models\AiDiaryDetail;
use App\Models\AiAgentJobHistory;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * AI 다이어리 API 레포지토리
 */
class AiDiaryRepository
{
    /**
     * 인증 사용자의 AI 일기 관련 작업 이력을 페이지 단위로 조회합니다.
     *
     * @param array $data 조회 조건 및 페이지 정보
     * @param int $userIdx 인증 사용자 IDX
     * @return LengthAwarePaginator
     */
    public function paginateHistories(array $data, int $userIdx): LengthAwarePaginator
    {
        return AiAgentJobHistory::query()
            ->where('request_user_idx', $userIdx)
            ->when($data['target_table'] ?? null, function ($query, $value): void {
                $query->where('target_table', $value);
            })
            ->when($data['target_idx'] ?? null, function ($query, $value) use ($data): void {
                if (($data['target_table'] ?? null) === 'dog_dictionaries') {
                    $query->whereJsonContains('target_identifier', (int) $value);
                    return;
                }

                $query->whereJsonContains('target_identifier', ['idx' => (int) $value]);
            })
            ->orderByDesc('idx')
            ->paginate($data['per_page'] ?? 20);
    }
    /**
     * AI 일기 기본 기록을 수정합니다.
     *
     * @param AiDiary $diary 수정할 AI 일기
     * @param array $attributes 수정할 속성
     * @return AiDiary 수정된 AI 일기
     */
    public function updateDiary(AiDiary $diary, array $attributes): AiDiary
    {
        $diary->update($attributes);
        return $diary->refresh();
    }

    /**
     * AI 일기 기본 기록을 Soft Delete 처리합니다.
     *
     * @param AiDiary $diary 삭제할 AI 일기
     * @param int $userIdx 삭제 사용자 IDX
     * @return AiDiary 삭제된 AI 일기
     */
    public function deleteDiary(AiDiary $diary, int $userIdx): AiDiary
    {
        $diary->update(['delete_user_idx' => $userIdx]);
        $diary->delete();
        return $diary->refresh();
    }

    /**
     * 인증 사용자 소유의 AI 일기 상세를 조회합니다.
     *
     * @param int $detailIdx AI 일기 상세 IDX
     * @param int $userIdx 인증 사용자 IDX
     * @return AiDiaryDetail 소유권이 확인된 AI 일기 상세
     */
    public function findDetailByUser(int $detailIdx, int $userIdx): AiDiaryDetail
    {
        return AiDiaryDetail::query()
            ->where('idx', $detailIdx)
            ->whereHas('diary', function ($query) use ($userIdx): void {
                $query->where('user_idx', $userIdx);
            })
            ->firstOrFail();
    }

    /**
     * 삭제된 다이어리의 상세도 소유권을 확인하여 조회합니다.
     *
     * @param int $detailIdx AI 일기 상세 IDX
     * @param int $userIdx 인증 사용자 IDX
     * @return AiDiaryDetail 소유권이 확인된 AI 일기 상세
     */
    public function findDetailByUserForDelete(int $detailIdx, int $userIdx): AiDiaryDetail
    {
        return AiDiaryDetail::query()
            ->where('idx', $detailIdx)
            ->whereHas('diary', function ($query) use ($userIdx): void {
                $query->withTrashed()->where('user_idx', $userIdx);
            })
            ->firstOrFail();
    }

    /**
     * AI 일기 상세 기록을 수정합니다.
     *
     * @param AiDiaryDetail $detail 수정할 상세 기록
     * @param array $attributes 수정할 속성
     * @return AiDiaryDetail 수정된 AI 일기 상세
     */
    public function updateDetail(AiDiaryDetail $detail, array $attributes): AiDiaryDetail
    {
        $detail->update($attributes);
        return $detail->refresh();
    }

    /**
     * AI 일기 상세 기록을 Soft Delete 처리합니다.
     *
     * @param AiDiaryDetail $detail 삭제할 상세 기록
     * @param int $userIdx 삭제 사용자 IDX
     * @return AiDiaryDetail 삭제된 AI 일기 상세
     */
    public function deleteDetail(AiDiaryDetail $detail, int $userIdx): AiDiaryDetail
    {
        $detail->update(['delete_user_idx' => $userIdx]);
        $detail->delete();
        return $detail->refresh();
    }

    /**
     * AI 일기 상세와 개사전을 연결합니다.
     *
     * @param AiDiaryDetail $detail AI 일기 상세
     * @param int $dictionaryIdx 개사전 IDX
     */
    public function syncDictionary(AiDiaryDetail $detail, int $dictionaryIdx): void
    {
        $detail->dogDictionaries()->syncWithoutDetaching([$dictionaryIdx]);
    }

    /**
     * AI 일기 상세와 개사전의 연결을 해제합니다.
     *
     * @param AiDiaryDetail $detail AI 일기 상세
     * @param int $dictionaryIdx 개사전 IDX
     */
    public function detachDictionary(AiDiaryDetail $detail, int $dictionaryIdx): void
    {
        $detail->dogDictionaries()->detach($dictionaryIdx);
    }

    /**
     * AI 일기 상세와 노트를 관계 유형별로 연결합니다.
     *
     * @param AiDiaryDetail $detail AI 일기 상세
     * @param int $noteIdx 노트 IDX
     * @param string $relationType 노트 관계 유형
     */
    public function syncNote(AiDiaryDetail $detail, int $noteIdx, string $relationType): void
    {
        $detail->notes()->syncWithoutDetaching([$noteIdx => ['relation_type' => $relationType]]);
    }

    /**
     * AI 일기 상세와 노트의 관계 유형별 연결을 해제합니다.
     *
     * @param AiDiaryDetail $detail AI 일기 상세
     * @param int $noteIdx 노트 IDX
     * @param string $relationType 노트 관계 유형
     */
    public function detachNote(AiDiaryDetail $detail, int $noteIdx, string $relationType): void
    {
        $detail->notes()->wherePivot('relation_type', $relationType)->detach($noteIdx);
    }
    /**
     * AI 다이어리를 생성한다.
     *
     * @param array $attributes 저장할 AI 다이어리 속성
     * @return AiDiary
     */
    public function createDiary(array $attributes): AiDiary
    {
        return AiDiary::create($attributes);
    }

    /**
     * 사용자의 AI 다이어리를 IDX로 조회한다.
     *
     * @param int $diaryIdx AI 다이어리 IDX
     * @param int $userIdx 사용자 IDX
     * @return AiDiary
     */
    public function findDiaryByUser(int $diaryIdx, int $userIdx): AiDiary
    {
        return AiDiary::query()
            ->where('idx', $diaryIdx)
            ->where('user_idx', $userIdx)
            ->first() ?? abort(404);
    }

    /**
     * AI 다이어리 상세를 생성한다.
     *
     * @param array $attributes 저장할 AI 다이어리 상세 속성
     * @return AiDiaryDetail
     */
    public function createDetail(array $attributes): AiDiaryDetail
    {
        return AiDiaryDetail::create($attributes);
    }

    /**
     * 인증 사용자의 AI 다이어리 목록을 조회한다.
     */
    public function paginateAiDiaries(array $data, int $userIdx): LengthAwarePaginator
    {
        $perPage = $data['per_page'] ?? 20;

        return AiDiary::query()
            ->select([
                'idx',
                'user_idx',
                'title',
                'conversation_identifier',
                'topic',
                'category',
                'summary',
                'create_user_idx',
                'update_user_idx',
                'create_datetime',
                'update_datetime',
            ])
            ->where('user_idx', $userIdx)
            ->when($data['idx'] ?? null, function ($query, $value) {
                return $query->where('idx', $value);
            })
            ->when($data['title'] ?? null, function ($query, $value) {
                return $query->where('title', 'like', "%{$value}%");
            })
            ->orderByDesc('idx')
            ->paginate($perPage);
    }

    /**
     * 인증 사용자의 AI 다이어리 상세 목록을 조회한다.
     *
     * @param array $data 검색 및 페이지네이션 조건
     * @param int $userIdx 인증 사용자 IDX
     * @return LengthAwarePaginator
     */
    public function paginateAiDiaryDetails(array $data, int $userIdx): LengthAwarePaginator
    {
        $perPage = $data['per_page'] ?? 20;

        return AiDiaryDetail::query()
            ->select([
                'idx',
                'diary_idx',
                'conversation_date',
                'title',
                'summary',
                'ideas',
                'decisions',
                'result',
                'next_plan',
                'agent_name',
                'create_user_idx',
                'update_user_idx',
                'create_datetime',
                'update_datetime',
            ])
            ->whereHas('diary', function ($query) use ($userIdx) {
                return $query->where('user_idx', $userIdx);
            })
            ->when($data['diary_idx'] ?? null, function ($query, $value) {
                return $query->where('diary_idx', $value);
            })
            ->when($data['idx'] ?? null, function ($query, $value) {
                return $query->where('idx', $value);
            })
            ->orderByDesc('idx')
            ->paginate($perPage);
    }
}
