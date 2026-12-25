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
        Schema::create('th_ai_diary_details', function (Blueprint $table): void {
            $table->bigIncrements('idx');
            $table->unsignedBigInteger('diary_idx')->index();
            $table->date('conversation_date')->index();
            $table->string('title', 255)->index();
            $table->text('summary')->nullable();
            $table->longText('ideas')->nullable();
            $table->longText('decisions')->nullable();
            $table->longText('result')->nullable();
            $table->longText('next_plan')->nullable();
            $table->string('agent_name', 20)->index();
            $table->unsignedBigInteger('create_user_idx')->index();
            $table->unsignedBigInteger('update_user_idx')->nullable()->index();
            $table->unsignedBigInteger('delete_user_idx')->nullable()->index();
            $table->dateTime('create_datetime')->index();
            $table->dateTime('update_datetime')->nullable();
            $table->dateTime('delete_datetime')->nullable()->index();
        });
    }

    /**
     * AI 다이어리 상세 테이블을 삭제한다.
     */
    public function down(): void
    {
        Schema::dropIfExists('th_ai_diary_details');
    }
};
