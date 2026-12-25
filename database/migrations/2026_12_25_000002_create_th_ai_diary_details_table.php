<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * AI 다이어리 상세 테이블을 생성한다.
     */
    public function up(): void
    {
        Schema::create('ai_diary_details', function (Blueprint $table): void {
            $table->comment('AI 다이어리의 날짜별 상세 기록을 저장하는 테이블');
            $table->bigIncrements('idx')->comment('PK');
            $table->unsignedBigInteger('diary_idx')->comment('AI 다이어리 IDX')->index();
            $table->date('conversation_date')->comment('대화 기록 일자')->index();
            $table->string('title', 255)->comment('상세 기록 제목')->index();
            $table->text('summary')->nullable()->comment('상세 기록 요약');
            $table->longText('ideas')->nullable()->comment('논의된 아이디어');
            $table->longText('decisions')->nullable()->comment('결정 사항');
            $table->longText('result')->nullable()->comment('작업 결과');
            $table->longText('next_plan')->nullable()->comment('다음 작업 계획');
            $table->string('agent_name', 20)->comment('기록을 생성한 AI 에이전트명')->index();
            $table->unsignedBigInteger('create_user_idx')->comment('등록자 IDX')->index();
            $table->unsignedBigInteger('update_user_idx')->nullable()->comment('수정자 IDX')->index();
            $table->unsignedBigInteger('delete_user_idx')->nullable()->comment('삭제자 IDX')->index();
            $table->dateTime('create_datetime')->comment('등록시각')->index();
            $table->dateTime('update_datetime')->nullable()->comment('수정시각');
            $table->dateTime('delete_datetime')->nullable()->comment('삭제시각')->index();
        });
    }

    /**
     * AI 다이어리 상세 테이블을 삭제한다.
     */
    public function down(): void
    {
        Schema::dropIfExists('ai_diary_details');
    }
};
