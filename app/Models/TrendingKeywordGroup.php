<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * 실시간 키워드 조사 기본 정보
 */
class TrendingKeywordGroup extends Base
{
    protected $table = 'th_trending_keyword_groups';

    protected $fillable = [
        'user_idx',
        'research_date',
        'title',
        'category',
        'summary',
        'opinion',
        'create_user_idx',
        'update_user_idx',
        'delete_user_idx',
    ];

    protected $casts = [
        'research_date' => 'date',
        'create_datetime' => 'datetime',
        'update_datetime' => 'datetime',
        'delete_datetime' => 'datetime',
    ];

    /**
     * 조사에 포함된 키워드 결과를 조회한다.
     */
    public function keywords(): HasMany
    {
        return $this->hasMany(TrendingKeyword::class, 'keyword_group_idx', 'idx');
    }
}
