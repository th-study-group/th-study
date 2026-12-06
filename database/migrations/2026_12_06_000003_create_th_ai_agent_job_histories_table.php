<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ai_agent_job_histories', function (Blueprint $table) {
            $table->bigIncrements('idx');
            $table->string('target_table', 64);
            $table->json('target_identifier');
            $table->string('job_type', 30);
            $table->string('agent_name', 20)->nullable();
            $table->json('before_data')->nullable();
            $table->json('after_data')->nullable();
            $table->text('job_reason')->nullable();
            $table->unsignedBigInteger('request_user_idx')->nullable();
            $table->dateTime('create_datetime');
            $table->index(['target_table', 'job_type']);
            $table->index('agent_name');
            $table->index('request_user_idx');
            $table->index('create_datetime');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ai_agent_job_histories');
    }
};
