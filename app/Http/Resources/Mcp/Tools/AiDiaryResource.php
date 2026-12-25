<?php

namespace App\Http\Resources\Mcp\Tools;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * AI 다이어리 MCP API 응답 리소스
 */
class AiDiaryResource extends JsonResource
{
    /**
     * AI 다이어리 정보를 MCP API 응답 배열로 변환한다.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'ai_diary_idx' => $this->idx,
            'diary_idx' => $this->diary_idx,
            'title' => $this->title,
            'conversation_identifier' => $this->conversation_identifier,
            'topic' => $this->topic,
            'category' => $this->category,
            'summary' => $this->summary,
            'conversation_date' => $this->conversation_date?->format('Y-m-d'),
            'ideas' => $this->ideas,
            'decisions' => $this->decisions,
            'result' => $this->result,
            'next_plan' => $this->next_plan,
            'agent_name' => $this->agent_name,
            'create_user_idx' => $this->create_user_idx,
            'update_user_idx' => $this->update_user_idx,
            'create_datetime' => $this->create_datetime?->format('Y-m-d H:i:s'),
            'update_datetime' => $this->update_datetime?->format('Y-m-d H:i:s'),
            'delete_datetime' => $this->delete_datetime?->format('Y-m-d H:i:s'),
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
