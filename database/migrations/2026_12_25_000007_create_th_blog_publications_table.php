<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * 플랫폼별 포스팅 이력 테이블을 생성한다.
     */
    public function up(): void
    {
        Schema::create('th_blog_publications', function (Blueprint $table): void {
            $table->bigIncrements('idx');
            $table->unsignedBigInteger('user_idx')->index();
            $table->string('platform', 50)->index();
            $table->string('title', 255)->index();
            $table->longText('content');
            $table->string('category', 100)->nullable()->index();
            $table->string('primary_keyword', 255)->nullable()->index();
            $table->text('writing_direction')->nullable();
            $table->unsignedBigInteger('trending_keyword_idx')->nullable()->index();
            $table->unsignedBigInteger('diary_detail_idx')->nullable()->index();
            $table->unsignedBigInteger('note_idx')->nullable()->index();
            $table->dateTime('written_datetime')->nullable()->index();
            $table->dateTime('published_datetime')->nullable()->index();
            $table->unsignedBigInteger('create_user_idx')->index();
            $table->unsignedBigInteger('update_user_idx')->nullable()->index();
            $table->unsignedBigInteger('delete_user_idx')->nullable()->index();
            $table->dateTime('create_datetime')->index();
            $table->dateTime('update_datetime')->nullable();
            $table->dateTime('delete_datetime')->nullable()->index();
        });
    }

    /**
     * 플랫폼별 포스팅 이력 테이블을 삭제한다.
     */
    public function down(): void
    {
        Schema::dropIfExists('th_blog_publications');
    }
};
