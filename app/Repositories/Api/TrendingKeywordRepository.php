<?php
namespace App\Repositories\Api;

use App\Models\TrendingKeywordGroup;
use App\Models\TrendingKeyword;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * 실시간 키워드 API 레포지토리
 */
class TrendingKeywordRepository
{
    /**
     * 실시간 키워드 조사 기본 목록을 검색 조건과 페이지 단위로 조회한다.
     *
     * @param array $data 검색 및 페이지네이션 조건
     * @param int $userIdx 인증 사용자 IDX
     * @return LengthAwarePaginator
     */
    public function paginateTrendingKeywordGroups(array $data, int $userIdx): LengthAwarePaginator
    {
        $perPage = $data['per_page'] ?? 20;

        return TrendingKeywordGroup::query()
            ->select([
                'idx',
                'user_idx',
                'research_date',
                'title',
                'category',
                'summary',
                'opinion',
                'create_user_idx',
                'create_datetime',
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
     * 실시간 키워드 상세 목록을 검색 조건과 페이지 단위로 조회한다.
     *
     * @param array $data 검색 및 페이지네이션 조건
     * @param int $userIdx 인증 사용자 IDX
     * @return LengthAwarePaginator
     */
    public function paginateTrendingKeywords(array $data, int $userIdx): LengthAwarePaginator
    {
        $perPage = $data['per_page'] ?? 20;

        return TrendingKeyword::query()
            ->select([
                'idx',
                'keyword_group_idx',
                'user_idx',
                'keyword',
                'category',
                'recommended_title',
                'recommended_rank',
                'recommended_platform',
                'recommendation_score',
                'publication_priority',
                'use_flag',
                'create_datetime',
            ])
            ->where('user_idx', $userIdx)
            ->when($data['keyword_group_idx'] ?? null, function ($query, $value) {
                return $query->where('keyword_group_idx', $value);
            })
            ->when($data['keyword'] ?? null, function ($query, $value) {
                return $query->where('keyword', 'like', "%{$value}%");
            })
            ->orderByDesc('idx')
            ->paginate($perPage);
    }
}
