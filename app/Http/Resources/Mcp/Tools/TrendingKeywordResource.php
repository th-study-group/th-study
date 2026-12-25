<?php

namespace App\Http\Resources\Mcp\Tools;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * 실시간 키워드 MCP API 응답 리소스
 */
class TrendingKeywordResource extends JsonResource
{
    /**
     * 실시간 키워드 정보를 MCP API 응답 배열로 변환한다.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'trending_keyword_idx' => $this->idx,
            'keyword_group_idx' => $this->keyword_group_idx,
            'keyword' => $this->keyword,
            'category' => $this->category,
            'recommended_title' => $this->recommended_title,
            'recommended_rank' => $this->recommended_rank,
            'recommended_platform' => $this->recommended_platform,
            'recommendation_score' => $this->recommendation_score,
            'publication_priority' => $this->publication_priority,
            'use_flag' => $this->use_flag,
            'create_datetime' => $this->create_datetime?->format('Y-m-d H:i:s'),
            'delete_datetime' => $this->delete_datetime?->format('Y-m-d H:i:s'),
        ];
    }
}
