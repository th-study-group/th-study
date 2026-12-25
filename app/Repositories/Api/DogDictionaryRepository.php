<?php

namespace App\Repositories\Api;

use App\Models\DogDictionary;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * 개사전 API 레퍼지토리
 */
class DogDictionaryRepository
{
    /**
     * 개사전 목록을 검색 조건과 페이지 단위로 조회한다.
     *
     * @param array $data 검색 및 페이지네이션 조건
     * @return LengthAwarePaginator
     */
    public function paginateDogDictionaries(array $data): LengthAwarePaginator
    {
        return DogDictionary::query()
            ->select([
                'idx',
                'term',
                'meaning',
                'category',
                'comment',
                'create_user_idx',
                'update_user_idx',
                'create_datetime',
                'update_datetime',
            ])
            ->with([
                'notes:idx,subject',
            ])
            ->when($data['idx'] ?? null, function ($query, $value) {
                $query->where('idx', $value);
            })
            ->when($data['term'] ?? null, function ($query, $value) {
                $query->where('term', 'like', "%{$value}%");
            })
            ->when($data['meaning'] ?? null, function ($query, $value) {
                $query->where('meaning', 'like', "%{$value}%");
            })
            ->when($data['category'] ?? null, function ($query, $value) {
                $query->where('category', 'like', "%{$value}%");
            })
            ->orderByDesc('idx')
            ->paginate($data['per_page'] ?? 20);
    }
}
