<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * AI 다이어리 상세와 노트의 연결 정보
 */
class AiDiaryNoteMap extends Model
{
    protected $table = 'ai_diary_note_map';

    public $timestamps = false;

    public $incrementing = false;

    protected $guarded = [];
}
