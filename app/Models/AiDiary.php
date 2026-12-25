<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * AI 다이어리 기본 정보
 */
class AiDiary extends Base
{
    protected $table = 'th_ai_diaries';

    protected $fillable = [
        'user_idx',
        'title',
        'conversation_identifier',
        'topic',
        'category',
        'summary',
        'create_user_idx',
        'update_user_idx',
        'delete_user_idx',
    ];

    protected $casts = [
        'create_datetime' => 'datetime',
        'update_datetime' => 'datetime',
        'delete_datetime' => 'datetime',
    ];

    /**
     * 다이어리 상세 기록을 조회한다.
     */
    public function details(): HasMany
    {
        return $this->hasMany(AiDiaryDetail::class, 'diary_idx', 'idx');
    }
}
