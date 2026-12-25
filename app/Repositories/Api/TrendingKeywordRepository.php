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
     * 인증 사용자 소유의 키워드를 조회합니다.
     *
     * @param int $idx 키워드 IDX
     * @param int $userIdx 인증 사용자 IDX
     * @return TrendingKeyword 소유권이 확인된 키워드
     */
    public function findKeywordByUser(int $idx, int $userIdx): TrendingKeyword
    {
        return TrendingKeyword::query()
            ->where('idx', $idx)
            ->where('user_idx', $userIdx)
            ->firstOrFail();
    }

    /**
     * 키워드 조사 그룹을 수정합니다.
     *
     * @param TrendingKeywordGroup $model 수정할 키워드 그룹
     * @param array $attributes 수정할 속성
     * @return TrendingKeywordGroup 수정된 키워드 그룹
     */
    public function updateGroup(TrendingKeywordGroup $model, array $attributes): TrendingKeywordGroup
    {
        $model->update($attributes);
        return $model->refresh();
    }

    /**
     * 추천 키워드를 수정합니다.
     *
     * @param TrendingKeyword $model 수정할 키워드
     * @param array $attributes 수정할 속성
     * @return TrendingKeyword 수정된 키워드
     */
    public function updateKeyword(TrendingKeyword $model, array $attributes): TrendingKeyword
    {
        $model->update($attributes);
        return $model->refresh();
    }

    /**
     * 키워드 조사 그룹을 Soft Delete 처리합니다.
     *
     * @param TrendingKeywordGroup $model 삭제할 키워드 그룹
     * @param int $userIdx 삭제 사용자 IDX
     * @return TrendingKeywordGroup 삭제된 키워드 그룹
     */
    public function deleteGroup(TrendingKeywordGroup $model, int $userIdx): TrendingKeywordGroup
    {
        $model->update(['delete_user_idx' => $userIdx]);
        $model->delete();
        return $model->refresh();
    }

    /**
     * 추천 키워드를 Soft Delete 처리합니다.
     *
     * @param TrendingKeyword $model 삭제할 키워드
     * @param int $userIdx 삭제 사용자 IDX
     * @return TrendingKeyword 삭제된 키워드
     */
    public function deleteKeyword(TrendingKeyword $model, int $userIdx): TrendingKeyword
    {
        $model->update(['delete_user_idx' => $userIdx]);
        $model->delete();
        return $model->refresh();
    }
    /**
     * 실시간 키워드 조사 그룹을 생성한다.
     *
     * @param array $attributes 저장할 조사 그룹 속성
     * @return TrendingKeywordGroup
     */
    public function createGroup(array $attributes): TrendingKeywordGroup
    {
        return TrendingKeywordGroup::create($attributes);
    }

    /**
     * 사용자의 실시간 키워드 조사 그룹을 조회한다.
     *
     * @param int $groupIdx 조사 그룹 IDX
     * @param int $userIdx 사용자 IDX
     * @return TrendingKeywordGroup
     */
    public function findGroupByUser(int $groupIdx, int $userIdx): TrendingKeywordGroup
    {
        return TrendingKeywordGroup::query()
            ->where('idx', $groupIdx)
            ->where('user_idx', $userIdx)
            ->first() ?? abort(404);
    }

    /**
     * 실시간 키워드를 생성한다.
     *
     * @param array $attributes 저장할 키워드 속성
     * @return TrendingKeyword
     */
    public function createKeyword(array $attributes): TrendingKeyword
    {
        return TrendingKeyword::create($attributes);
    }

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
                'update_user_idx',
                'delete_user_idx',
                'create_datetime',
                'update_datetime',
                'delete_datetime',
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
                'expected_traffic',
                'revenue_potential',
                'recommendation_score',
                'selection_reason',
                'core_content',
                'writing_direction',
                'traffic_type',
                'source_info',
                'publication_priority',
                'comment',
                'use_flag',
                'create_user_idx',
                'update_user_idx',
                'delete_user_idx',
                'create_datetime',
                'update_datetime',
                'delete_datetime',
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
