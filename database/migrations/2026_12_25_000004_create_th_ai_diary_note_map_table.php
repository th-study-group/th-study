<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * AI 다이어리 상세와 노트의 역할별 연결 테이블을 생성한다.
     */
    public function up(): void
    {
        Schema::create('th_ai_diary_note_map', function (Blueprint $table): void {
            $table->unsignedBigInteger('diary_detail_idx');
            $table->unsignedBigInteger('note_idx');
            $table->string('relation_type', 20);
            $table->primary(['diary_detail_idx', 'note_idx', 'relation_type']);
            $table->index('note_idx');
        });
    }

    /**
     * AI 다이어리 상세와 노트의 연결 테이블을 삭제한다.
     */
    public function down(): void
    {
        Schema::dropIfExists('th_ai_diary_note_map');
    }
};
