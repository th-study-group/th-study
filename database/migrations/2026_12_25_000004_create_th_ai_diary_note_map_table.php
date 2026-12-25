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
        Schema::create('ai_diary_note_map', function (Blueprint $table): void {
            $table->comment('AI 다이어리 상세와 역할별 노트 연결을 저장하는 테이블');
            $table->unsignedBigInteger('diary_detail_idx')->comment('AI 다이어리 상세 IDX');
            $table->unsignedBigInteger('note_idx')->comment('연결된 노트 IDX');
            $table->string('relation_type', 20)->comment('노트 연결 역할: reference 또는 result');
            $table->primary(['diary_detail_idx', 'note_idx', 'relation_type']);
            $table->index('note_idx');
        });
    }

    /**
     * AI 다이어리 상세와 노트의 연결 테이블을 삭제한다.
     */
    public function down(): void
    {
        Schema::dropIfExists('ai_diary_note_map');
    }
};
