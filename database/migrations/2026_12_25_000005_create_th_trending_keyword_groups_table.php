<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * 실시간 키워드 조사 기본 테이블을 생성한다.
     */
    public function up(): void
    {
        Schema::create('th_trending_keyword_groups', function (Blueprint $table): void {
            $table->bigIncrements('idx');
            $table->unsignedBigInteger('user_idx')->index();
            $table->date('research_date')->index();
            $table->string('title', 255)->index();
            $table->string('category', 100)->nullable()->index();
            $table->text('summary')->nullable();
            $table->text('opinion')->nullable();
            $table->unsignedBigInteger('create_user_idx')->index();
            $table->unsignedBigInteger('update_user_idx')->nullable()->index();
            $table->unsignedBigInteger('delete_user_idx')->nullable()->index();
            $table->dateTime('create_datetime')->index();
            $table->dateTime('update_datetime')->nullable();
            $table->dateTime('delete_datetime')->nullable()->index();
        });
    }

    /**
     * 실시간 키워드 조사 기본 테이블을 삭제한다.
     */
    public function down(): void
    {
        Schema::dropIfExists('th_trending_keyword_groups');
    }
};
