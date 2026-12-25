<?php

namespace App\Services\Api;

use App\Models\BlogPublication;
use App\Models\AiAgentJobHistory;
use App\Repositories\Api\BlogPublicationRepository;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * 플랫폼별 포스팅 이력 MCP API 서비스
 */
class BlogPublicationService
{
    /**
     * 포스팅 이력 서비스에 필요한 의존성을 주입받는다.
     */
    public function __construct(
        private readonly BlogPublicationRepository $blogPublicationRepository
    ) {
    }

    /**
     * 인증 사용자의 포스팅 이력을 조회한다.
     *
     * @param array $data 검색 및 페이지네이션 조건
     * @return LengthAwarePaginator
     */
    public function getBlogPublications(array $data): LengthAwarePaginator
    {
        $publications = $this->blogPublicationRepository->paginateBlogPublications($data, (int) Auth::id());

        Log::info('[BlogPublication][MCP] 포스팅 이력 조회 완료', [
            'user_idx' => Auth::id(),
            'parameters' => $data,
            'count' => $publications->count(),
        ]);

        return $publications;
    }

    /**
     * 실제 발행된 포스팅 이력을 등록한다.
     *
     * @param array $data 포스팅 이력 정보
     * @return \App\Models\BlogPublication
     */
    public function create(array $data): BlogPublication
    {
        $userIdx = (int) Auth::id();

        return DB::transaction(function () use ($data, $userIdx) {
            $publication = $this->blogPublicationRepository->create([
                'user_idx' => $userIdx,
                'platform' => $data['platform'],
                'title' => $data['title'],
                'content' => $data['content'],
                'category' => $data['category'] ?? null,
                'primary_keyword' => $data['primary_keyword'] ?? null,
                'writing_direction' => $data['writing_direction'] ?? null,
                'trending_keyword_idx' => $data['trending_keyword_idx'] ?? null,
                'diary_detail_idx' => $data['diary_detail_idx'] ?? null,
                'note_idx' => $data['note_idx'] ?? null,
                'written_datetime' => $data['written_datetime'] ?? null,
                'published_datetime' => $data['published_datetime'] ?? null,
                'create_user_idx' => $userIdx,
            ]);

            Log::info('[BlogPublication][MCP] 포스팅 이력 등록 완료', [
                'publication_idx' => $publication->idx,
                'user_idx' => $userIdx,
            ]);

            $this->history('create', $publication, null, $data);
            return $publication;
        });
    }

    /**
     * 포스팅 발행 이력을 수정하고 작업 이력을 저장합니다.
     *
     * @param array $data 수정 요청 데이터
     * @return BlogPublication 수정된 포스팅 이력
     */
    public function update(array $data): BlogPublication
    {
        $userIdx = (int) Auth::id();
        return DB::transaction(function () use ($data, $userIdx): BlogPublication {
            $publication = $this->blogPublicationRepository->findByUser((int) $data['idx'], $userIdx);
            $before = $publication->toArray();
            $publication = $this->blogPublicationRepository->update($publication, array_merge(
                array_intersect_key($data, array_flip(['platform', 'title', 'content', 'category', 'primary_keyword', 'writing_direction', 'trending_keyword_idx', 'diary_detail_idx', 'note_idx', 'written_datetime', 'published_datetime'])),
                ['update_user_idx' => $userIdx]
            ));
            $this->history('update', $publication, $before, $data);
            return $publication;
        });
    }

    /**
     * 포스팅 발행 이력을 Soft Delete하고 작업 이력을 저장합니다.
     *
     * @param array $data 삭제 요청 데이터
     * @return BlogPublication 삭제된 포스팅 이력
     */
    public function delete(array $data): BlogPublication
    {
        $userIdx = (int) Auth::id();
        return DB::transaction(function () use ($data, $userIdx): BlogPublication {
            $publication = $this->blogPublicationRepository->findByUser((int) $data['idx'], $userIdx);
            $before = $publication->toArray();
            $publication = $this->blogPublicationRepository->delete($publication, $userIdx);
            $this->history('delete', $publication, $before, $data);
            return $publication;
        });
    }

    /**
     * 포스팅 발행 이력의 AI 작업 이력을 저장합니다.
     *
     * @param string $type 작업 유형
     * @param BlogPublication $publication 대상 포스팅 이력
     * @param array|null $before 변경 전 데이터
     * @param array $data 요청 데이터
     */
    private function history(string $type, BlogPublication $publication, ?array $before, array $data): void
    {
        AiAgentJobHistory::create([
            'target_table' => 'th_blog_publications',
            'target_identifier' => ['idx' => $publication->idx],
            'job_type' => $type,
            'agent_name' => $data['agent_name'] ?? null,
            'before_data' => $before,
            'after_data' => $publication->toArray(),
            'job_reason' => $data['job_reason'] ?? null,
            'request_user_idx' => (int) Auth::id(),
            'create_datetime' => now(),
        ]);
    }
}
