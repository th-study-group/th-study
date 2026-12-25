<?php

namespace App\Services\Api;

use App\Models\BlogPublication;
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
     * @return BlogPublication
     */
    public function create(array $data): BlogPublication
    {
        $userIdx = (int) Auth::id();

        return DB::transaction(function () use ($data, $userIdx) {
            $publication = BlogPublication::create([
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

            return $publication;
        });
    }
}
