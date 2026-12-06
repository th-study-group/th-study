<?php

namespace App\Repositories\Api;

use App\Models\DogDictionary;
use Illuminate\Pagination\LengthAwarePaginator;

class DogDictionaryRepository
{
    public function paginateDogDictionaries(array $data): LengthAwarePaginator
    {
        return DogDictionary::query()
            ->with('notes:idx,subject')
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
