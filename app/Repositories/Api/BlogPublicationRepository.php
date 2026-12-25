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
     * 인증 사용자 소유의 포스팅 이력을 조회합니다.
     *
     * @param int $idx 포스팅 이력 IDX
     * @param int $userIdx 인증 사용자 IDX
     * @return BlogPublication 소유권이 확인된 포스팅 이력
     */
    public function findByUser(int $idx, int $userIdx): BlogPublication
    {
        return BlogPublication::query()
            ->where('idx', $idx)
            ->where('user_idx', $userIdx)
            ->firstOrFail();
    }

    /**
     * 포스팅 이력을 수정합니다.
     *
     * @param BlogPublication $model 수정할 포스팅 이력
     * @param array $attributes 수정할 속성
     * @return BlogPublication 수정된 포스팅 이력
     */
    public function update(BlogPublication $model, array $attributes): BlogPublication
    {
        $model->update($attributes);
        return $model->refresh();
    }

    /**
     * 포스팅 이력을 Soft Delete 처리합니다.
     *
     * @param BlogPublication $model 삭제할 포스팅 이력
     * @param int $userIdx 삭제 사용자 IDX
     * @return BlogPublication 삭제된 포스팅 이력
     */
    public function delete(BlogPublication $model, int $userIdx): BlogPublication
    {
        $model->update(['delete_user_idx' => $userIdx, 'delete_datetime' => now()]);
        return $model->refresh();
    }
    /**
     * 블로그 포스팅 이력을 생성한다.
     *
     * @param array $attributes 저장할 포스팅 이력 속성
     * @return BlogPublication
     */
    public function create(array $attributes): BlogPublication
    {
        return BlogPublication::create($attributes);
    }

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
