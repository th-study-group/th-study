<?php
namespace App\Repositories\Api;
use App\Models\BlogPublication;
use Illuminate\Pagination\LengthAwarePaginator;
/**
 * 플랫폼별 포스팅 이력 API 레포지토리
 */
class BlogPublicationRepository
{
    /**
     * 포스팅 이력을 검색 조건과 페이지 단위로 조회한다.
     */
    public function paginateBlogPublications(array $data, int $userIdx): LengthAwarePaginator
    {
        return BlogPublication::query()
            ->select([
                'idx',
                'user_idx',
                'platform',
                'title',
                'content',
                'category',
                'primary_keyword',
                'writing_direction',
                'trending_keyword_idx',
                'diary_detail_idx',
                'note_idx',
                'written_datetime',
                'published_datetime',
                'create_user_idx',
                'create_datetime',
            ])
            ->where('user_idx', $userIdx)
            ->when($data['idx'] ?? null, function ($query, $value) {
                return $query->where('idx', $value);
            })
            ->when($data['platform'] ?? null, function ($query, $value) {
                return $query->where('platform', $value);
            })
            ->when($data['title'] ?? null, function ($query, $value) {
                return $query->where('title', 'like', "%{$value}%");
            })
            ->when($data['trending_keyword_idx'] ?? null, function ($query, $value) {
                return $query->where('trending_keyword_idx', $value);
            })
            ->when($data['diary_detail_idx'] ?? null, function ($query, $value) {
                return $query->where('diary_detail_idx', $value);
            })
            ->orderByDesc('idx')
            ->paginate($data['per_page'] ?? 20);
    }
}
