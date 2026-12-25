<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * AI 다이어리 상세와 개사전의 연결 정보
 */
class AiDiaryDogDictionaryMap extends Model
{
    protected $table = 'th_ai_diary_dog_dictionary_map';

    public $timestamps = false;

    public $incrementing = false;

    protected $guarded = [];
}
