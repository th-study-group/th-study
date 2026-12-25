<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * AI 다이어리 상세 기록
 */
class AiDiaryDetail extends Base
{
    protected $table = 'th_ai_diary_details';

    protected $fillable = [
        'diary_idx',
        'conversation_date',
        'title',
        'summary',
        'ideas',
        'decisions',
        'result',
        'next_plan',
        'agent_name',
        'create_user_idx',
        'update_user_idx',
        'delete_user_idx',
    ];

    protected $casts = [
        'conversation_date' => 'date',
        'create_datetime' => 'datetime',
        'update_datetime' => 'datetime',
        'delete_datetime' => 'datetime',
    ];

    /**
     * 상위 AI 다이어리를 조회한다.
     */
    public function diary(): BelongsTo
    {
        return $this->belongsTo(AiDiary::class, 'diary_idx', 'idx');
    }

    /**
     * 연결된 노트를 조회한다.
     */
    public function notes(): BelongsToMany
    {
        return $this->belongsToMany(
            Note::class,
            'th_ai_diary_note_map',
            'diary_detail_idx',
            'note_idx',
            'idx',
            'idx'
        )->withPivot('relation_type');
    }

    /**
     * 연결된 개사전 항목을 조회한다.
     */
    public function dogDictionaries(): BelongsToMany
    {
        return $this->belongsToMany(
            DogDictionary::class,
            'th_ai_diary_dog_dictionary_map',
            'diary_detail_idx',
            'dog_dictionary_idx',
            'idx',
            'idx'
        );
    }
}
