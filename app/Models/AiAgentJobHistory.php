<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AiAgentJobHistory extends Model
{
    protected $table = 'ai_agent_job_histories';

    protected $primaryKey = 'idx';

    public $timestamps = false;

    protected $fillable = [
        'target_table',
        'target_identifier',
        'job_type',
        'agent_name',
        'before_data',
        'after_data',
        'job_reason',
        'request_user_idx',
        'create_datetime',
    ];

    protected $casts = [
        'target_identifier' => 'array',
        'before_data' => 'array',
        'after_data' => 'array',
        'create_datetime' => 'datetime',
    ];
}
