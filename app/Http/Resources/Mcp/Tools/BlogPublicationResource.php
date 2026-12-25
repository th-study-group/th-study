<?php

namespace App\Http\Resources\Mcp\Tools;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * 플랫폼별 포스팅 이력 MCP API 응답 리소스
 */
class BlogPublicationResource extends JsonResource
{
    /**
     * 포스팅 이력 정보를 MCP API 응답 배열로 변환한다.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'blog_publication_idx' => $this->idx,
            'platform' => $this->platform,
            'title' => $this->title,
            'content' => $this->content,
            'category' => $this->category,
            'primary_keyword' => $this->primary_keyword,
            'writing_direction' => $this->writing_direction,
            'trending_keyword_idx' => $this->trending_keyword_idx,
            'diary_detail_idx' => $this->diary_detail_idx,
            'note_idx' => $this->note_idx,
            'written_datetime' => $this->written_datetime?->format('Y-m-d H:i:s'),
            'published_datetime' => $this->published_datetime?->format('Y-m-d H:i:s'),
            'create_user_idx' => $this->create_user_idx,
            'create_datetime' => $this->create_datetime?->format('Y-m-d H:i:s'),
            'delete_datetime' => $this->delete_datetime?->format('Y-m-d H:i:s'),
        ];
    }
}
