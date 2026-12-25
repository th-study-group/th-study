<?php

namespace App\Services\Api;

use App\Models\TrendingKeyword;
use App\Models\TrendingKeywordGroup;
use App\Models\AiAgentJobHistory;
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
            $group = $this->trendingKeywordRepository->createGroup([
                'user_idx' => $userIdx,
                'research_date' => $data['research_date'],
                'title' => $data['title'],
                'category' => $data['category'] ?? null,
                'summary' => $data['summary'] ?? null,
                'opinion' => $data['opinion'] ?? null,
                'create_user_idx' => $userIdx,
            ]);

            Log::info('[TrendingKeyword][MCP] 조사 그룹 등록 완료', [
                'keyword_group_idx' => $group->idx,
                'user_idx' => $userIdx,
            ]);

            $this->history('create', 'th_trending_keyword_groups', $group->idx, null, $group->toArray(), $data);
            return $group;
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
            $this->trendingKeywordRepository->findGroupByUser(
                (int) $data['keyword_group_idx'],
                $userIdx
            );

            $keyword = $this->trendingKeywordRepository->createKeyword([
                'keyword_group_idx' => $data['keyword_group_idx'],
                'user_idx' => $userIdx,
                'keyword' => $data['keyword'],
                'category' => $data['category'] ?? null,
                'recommended_title' => $data['recommended_title'] ?? null,
                'recommended_rank' => $data['recommended_rank'] ?? null,
                'recommended_platform' => $data['recommended_platform'] ?? null,
                'expected_traffic' => $data['expected_traffic'] ?? null,
                'revenue_potential' => $data['revenue_potential'] ?? null,
                'recommendation_score' => $data['recommendation_score'] ?? null,
                'selection_reason' => $data['selection_reason'] ?? null,
                'core_content' => $data['core_content'] ?? null,
                'writing_direction' => $data['writing_direction'] ?? null,
                'traffic_type' => $data['traffic_type'] ?? null,
                'source_info' => $data['source_info'] ?? null,
                'publication_priority' => $data['publication_priority'] ?? null,
                'comment' => $data['comment'] ?? null,
                'use_flag' => $data['use_flag'] ?? 0,
                'create_user_idx' => $userIdx,
            ]);

            Log::info('[TrendingKeyword][MCP] 키워드 등록 완료', [
                'trending_keyword_idx' => $keyword->idx,
                'keyword_group_idx' => $keyword->keyword_group_idx,
                'user_idx' => $userIdx,
            ]);

            $this->history('create', 'th_trending_keywords', $keyword->idx, null, $keyword->toArray(), $data);
            return $keyword;
        });
    }

    /**
     * 키워드 그룹에 여러 추천 키워드를 하나의 트랜잭션으로 등록합니다.
     *
     * @param array $data 그룹 IDX와 키워드 목록
     * @return array 등록된 키워드 목록
     */
    public function bulkCreateKeywords(array $data): array
    {
        return DB::transaction(function () use ($data): array {
            $created = [];
            foreach ($data['items'] as $item) {
                $created[] = $this->createKeyword(array_merge($item, [
                    'keyword_group_idx' => $data['keyword_group_idx'],
                    'agent_name' => $data['agent_name'] ?? null,
                    'job_reason' => $data['job_reason'] ?? null,
                ]));
            }
            return $created;
        });
    }

    /**
     * 키워드 조사 그룹을 수정하고 작업 이력을 저장합니다.
     *
     * @param array $data 수정 요청 데이터
     * @return TrendingKeywordGroup 수정된 키워드 그룹
     */
    public function updateGroup(array $data): TrendingKeywordGroup
    {
        return DB::transaction(function () use ($data): TrendingKeywordGroup {
            $userIdx = (int) Auth::id();
            $group = $this->trendingKeywordRepository->findGroupByUser((int) $data['idx'], $userIdx);
            $before = $group->toArray();
            $group = $this->trendingKeywordRepository->updateGroup($group, array_merge(
                array_intersect_key($data, array_flip(['research_date', 'title', 'category', 'summary', 'opinion'])),
                ['update_user_idx' => $userIdx]
            ));
            $this->history('update', 'th_trending_keyword_groups', $group->idx, $before, $group->toArray(), $data);
            return $group;
        });
    }

    /**
     * 키워드 조사 그룹을 Soft Delete하고 작업 이력을 저장합니다.
     *
     * @param array $data 삭제 요청 데이터
     * @return TrendingKeywordGroup 삭제된 키워드 그룹
     */
    public function deleteGroup(array $data): TrendingKeywordGroup
    {
        return DB::transaction(function () use ($data): TrendingKeywordGroup {
            $userIdx = (int) Auth::id();
            $group = $this->trendingKeywordRepository->findGroupByUser((int) $data['idx'], $userIdx);
            $before = $group->toArray();
            $group = $this->trendingKeywordRepository->deleteGroup($group, $userIdx);
            $this->history('delete', 'th_trending_keyword_groups', $group->idx, $before, $group->toArray(), $data);
            return $group;
        });
    }

    /**
     * 추천 키워드를 수정하고 작업 이력을 저장합니다.
     *
     * @param array $data 수정 요청 데이터
     * @return TrendingKeyword 수정된 키워드
     */
    public function updateKeyword(array $data): TrendingKeyword
    {
        return DB::transaction(function () use ($data): TrendingKeyword {
            $userIdx = (int) Auth::id();
            $keyword = $this->trendingKeywordRepository->findKeywordByUser((int) $data['idx'], $userIdx);
            $before = $keyword->toArray();
            $keyword = $this->trendingKeywordRepository->updateKeyword($keyword, array_merge(
                array_intersect_key($data, array_flip(['keyword', 'category', 'recommended_title', 'recommended_rank', 'recommended_platform', 'expected_traffic', 'revenue_potential', 'recommendation_score', 'selection_reason', 'core_content', 'writing_direction', 'traffic_type', 'source_info', 'publication_priority', 'comment', 'use_flag'])),
                ['update_user_idx' => $userIdx]
            ));
            $this->history('update', 'th_trending_keywords', $keyword->idx, $before, $keyword->toArray(), $data);
            return $keyword;
        });
    }

    /**
     * 추천 키워드를 Soft Delete하고 작업 이력을 저장합니다.
     *
     * @param array $data 삭제 요청 데이터
     * @return TrendingKeyword 삭제된 키워드
     */
    public function deleteKeyword(array $data): TrendingKeyword
    {
        return DB::transaction(function () use ($data): TrendingKeyword {
            $userIdx = (int) Auth::id();
            $keyword = $this->trendingKeywordRepository->findKeywordByUser((int) $data['idx'], $userIdx);
            $before = $keyword->toArray();
            $keyword = $this->trendingKeywordRepository->deleteKeyword($keyword, $userIdx);
            $this->history('delete', 'th_trending_keywords', $keyword->idx, $before, $keyword->toArray(), $data);
            return $keyword;
        });
    }

    /**
     * 키워드 관련 AI 작업 이력을 저장합니다.
     *
     * @param string $type 작업 유형
     * @param string $table 대상 테이블
     * @param int $idx 대상 레코드 IDX
     * @param array|null $before 변경 전 데이터
     * @param array $after 변경 후 데이터
     * @param array $data 요청 데이터
     */
    private function history(string $type, string $table, int $idx, ?array $before, array $after, array $data): void
    {
        AiAgentJobHistory::create([
            'target_table' => $table,
            'target_identifier' => ['idx' => $idx],
            'job_type' => $type,
            'agent_name' => $data['agent_name'] ?? null,
            'before_data' => $before,
            'after_data' => $after,
            'job_reason' => $data['job_reason'] ?? null,
            'request_user_idx' => (int) Auth::id(),
            'create_datetime' => now(),
        ]);
    }
}
