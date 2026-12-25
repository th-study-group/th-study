<?php

namespace App\Http\Resources\Mcp\Tools;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * AI 다이어리 상세 정보의 MCP API 응답 리소스
 */
class AiDiaryDetailResource extends JsonResource
{
    /**
     * AI 다이어리 상세 정보를 MCP API 응답 배열로 변환한다.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'ai_diary_detail_idx' => $this->idx,
            // 기존 클라이언트 호환을 위해 부모 다이어리 FK alias를 유지한다.
            'ai_diary_idx' => $this->diary_idx,
            'diary_idx' => $this->diary_idx,
            'title' => $this->title,
            'summary' => $this->summary,
            'conversation_date' => $this->conversation_date?->format('Y-m-d'),
            'ideas' => $this->ideas,
            'decisions' => $this->decisions,
            'result' => $this->result,
            'next_plan' => $this->next_plan,
            'agent_name' => $this->agent_name,
            'create_user_idx' => $this->create_user_idx,
            'update_user_idx' => $this->update_user_idx,
            // DATETIME 형식은 유지하고 애플리케이션 시간대로 변환한다.
            'create_datetime' => $this->create_datetime?->copy()
                ->setTimezone(config('app.timezone'))
                ->format('Y-m-d H:i:s'),
            'update_datetime' => $this->update_datetime?->copy()
                ->setTimezone(config('app.timezone'))
                ->format('Y-m-d H:i:s'),
            'delete_datetime' => $this->delete_datetime?->copy()
                ->setTimezone(config('app.timezone'))
                ->format('Y-m-d H:i:s'),
            'dog_dictionaries' => $this->whenLoaded('dogDictionaries', function () {
                return $this->dogDictionaries->map(function ($dictionary): array {
                    return [
                        'dog_dictionary_idx' => $dictionary->idx,
                        'term' => $dictionary->term,
                        'meaning' => $dictionary->meaning,
                    ];
                });
            }),
            'notes' => $this->whenLoaded('notes', function () {
                return $this->notes->map(function ($note): array {
                    return [
                        'note_idx' => $note->idx,
                        'subject' => $note->subject,
                        'relation_type' => $note->pivot->relation_type,
                    ];
                });
            }),
        ];
    }
}
