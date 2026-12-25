<?php

namespace App\Models;

/**
 * 플랫폼별 포스팅 발행 이력
 */
class BlogPublication extends Base
{
    protected $table = 'th_blog_publications';

    protected $fillable = [
        'user_idx',
        'platform',
        'title',
        'content',
        'category',
        'primary_keyword',
        'writing_direction',
        'trending_keyword_idx',
        'diary_detail_idx',
        'note_idx',
        'written_datetime',
        'published_datetime',
        'create_user_idx',
        'update_user_idx',
        'delete_user_idx',
    ];

    protected $casts = [
        'written_datetime' => 'datetime',
        'published_datetime' => 'datetime',
        'create_datetime' => 'datetime',
        'update_datetime' => 'datetime',
        'delete_datetime' => 'datetime',
    ];
}
