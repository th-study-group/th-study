<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * 실시간 키워드 조사 상세 결과
 */
class TrendingKeyword extends Base
{
    protected $table = 'th_trending_keywords';

    protected $fillable = [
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
    ];

    protected $casts = [
        'recommendation_score' => 'decimal:2',
        'use_flag' => 'integer',
        'create_datetime' => 'datetime',
        'update_datetime' => 'datetime',
        'delete_datetime' => 'datetime',
    ];

    /**
     * 키워드가 포함된 조사 기본 정보를 조회한다.
     */
    public function group(): BelongsTo
    {
        return $this->belongsTo(TrendingKeywordGroup::class, 'keyword_group_idx', 'idx');
    }
}
