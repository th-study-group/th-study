<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * AI 다이어리 상세와 개사전의 연결 테이블을 생성한다.
     */
    public function up(): void
    {
        Schema::create('ai_diary_dog_dictionary_map', function (Blueprint $table): void {
            $table->comment('AI 다이어리 상세와 개사전을 연결하는 테이블');
            $table->unsignedBigInteger('diary_detail_idx')->comment('AI 다이어리 상세 IDX');
            $table->unsignedBigInteger('dog_dictionary_idx')->comment('개사전 IDX');
            $table->primary(['diary_detail_idx', 'dog_dictionary_idx']);
            $table->index('dog_dictionary_idx');
        });
    }

    /**
     * AI 다이어리 상세와 개사전의 연결 테이블을 삭제한다.
     */
    public function down(): void
    {
        Schema::dropIfExists('ai_diary_dog_dictionary_map');
    }
};
