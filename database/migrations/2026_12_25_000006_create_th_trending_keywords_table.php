<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * 실시간 키워드 상세 테이블을 생성한다.
     */
    public function up(): void
    {
        Schema::create('th_trending_keywords', function (Blueprint $table): void {
            $table->bigIncrements('idx');
            $table->unsignedBigInteger('keyword_group_idx')->index();
            $table->unsignedBigInteger('user_idx')->index();
            $table->string('keyword', 255)->index();
            $table->string('category', 100)->nullable()->index();
            $table->string('recommended_title', 255)->nullable();
            $table->unsignedInteger('recommended_rank')->nullable()->index();
            $table->string('recommended_platform', 50)->nullable()->index();
            $table->string('expected_traffic', 50)->nullable();
            $table->string('revenue_potential', 50)->nullable();
            $table->decimal('recommendation_score', 5, 2)->nullable();
            $table->text('selection_reason')->nullable();
            $table->longText('core_content')->nullable();
            $table->text('writing_direction')->nullable();
            $table->string('traffic_type', 100)->nullable();
            $table->text('source_info')->nullable();
            $table->unsignedInteger('publication_priority')->nullable()->index();
            $table->text('comment')->nullable();
            $table->tinyInteger('use_flag')->default(0)->index();
            $table->unsignedBigInteger('create_user_idx')->index();
            $table->unsignedBigInteger('update_user_idx')->nullable()->index();
            $table->unsignedBigInteger('delete_user_idx')->nullable()->index();
            $table->dateTime('create_datetime')->index();
            $table->dateTime('update_datetime')->nullable();
            $table->dateTime('delete_datetime')->nullable()->index();
        });
    }

    /**
     * 실시간 키워드 상세 테이블을 삭제한다.
     */
    public function down(): void
    {
        Schema::dropIfExists('th_trending_keywords');
    }
};
