<?php

namespace App\Repositories\Api;

use App\Models\AiDiary;
use App\Models\AiDiaryDetail;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * AI 다이어리 API 레포지토리
 */
class AiDiaryRepository
{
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
