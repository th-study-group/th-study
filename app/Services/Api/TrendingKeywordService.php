<?php

namespace App\Services\Api;

use App\Models\TrendingKeyword;
use App\Models\TrendingKeywordGroup;
use App\Repositories\Api\TrendingKeywordRepository;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * 실시간 키워드 MCP API 서비스
 */
class TrendingKeywordService
{
    /**
     * 실시간 키워드 서비스에 필요한 의존성을 주입받는다.
     */
    public function __construct(
        private readonly TrendingKeywordRepository $trendingKeywordRepository
    ) {
    }

    /**
     * 키워드 조사 기본 목록을 조회한다.
     *
     * @param array $data 검색 및 페이지네이션 조건
     * @return LengthAwarePaginator
     */
    public function getTrendingKeywordGroups(array $data): LengthAwarePaginator
    {
        $groups = $this->trendingKeywordRepository->paginateTrendingKeywordGroups($data, (int) Auth::id());

        Log::info('[TrendingKeyword][MCP] 조사 목록 조회 완료', [
            'user_idx' => Auth::id(),
            'parameters' => $data,
            'count' => $groups->count(),
        ]);

        return $groups;
    }

    /**
     * 개별 키워드 목록을 조회한다.
     *
     * @param array $data 검색 및 페이지네이션 조건
     * @return LengthAwarePaginator
     */
    public function getTrendingKeywords(array $data): LengthAwarePaginator
    {
        $keywords = $this->trendingKeywordRepository->paginateTrendingKeywords($data, (int) Auth::id());

        Log::info('[TrendingKeyword][MCP] 키워드 목록 조회 완료', [
            'user_idx' => Auth::id(),
            'parameters' => $data,
            'count' => $keywords->count(),
        ]);

        return $keywords;
    }

    /**
     * 키워드 조사 기본 정보를 등록한다.
     *
     * @param array $data 조사 기본 정보
     * @return TrendingKeywordGroup
     */
    public function createGroup(array $data): TrendingKeywordGroup
    {
        $userIdx = (int) Auth::id();

        return DB::transaction(function () use ($data, $userIdx) {
            return TrendingKeywordGroup::create([
                'user_idx' => $userIdx,
                'research_date' => $data['research_date'],
                'title' => $data['title'],
                'category' => $data['category'] ?? null,
                'summary' => $data['summary'] ?? null,
                'opinion' => $data['opinion'] ?? null,
                'create_user_idx' => $userIdx,
            ]);
        });
    }

    /**
     * 개별 키워드 결과를 등록한다.
     *
     * @param array $data 키워드 상세 정보
     * @return TrendingKeyword
     */
    public function createKeyword(array $data): TrendingKeyword
    {
        $userIdx = (int) Auth::id();

        return DB::transaction(function () use ($data, $userIdx) {
            TrendingKeywordGroup::query()
                ->where('idx', $data['keyword_group_idx'])
                ->where('user_idx', $userIdx)
                ->firstOrFail();

            return TrendingKeyword::create([
                'keyword_group_idx' => $data['keyword_group_idx'],
                'user_idx' => $userIdx,
                'keyword' => $data['keyword'],
                'category' => $data['category'] ?? null,
                'recommended_title' => $data['recommended_title'] ?? null,
                'recommended_rank' => $data['recommended_rank'] ?? null,
                'recommended_platform' => $data['recommended_platform'] ?? null,
                'recommendation_score' => $data['recommendation_score'] ?? null,
                'publication_priority' => $data['publication_priority'] ?? null,
                'use_flag' => $data['use_flag'] ?? 0,
                'create_user_idx' => $userIdx,
            ]);
        });
    }
}
