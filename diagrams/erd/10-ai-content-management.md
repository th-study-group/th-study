# AI 콘텐츠 관리 ERD

현재 Migration에 반영된 AI 다이어리·실시간 키워드·포스팅 이력의 업무 영역 ERD입니다.

```mermaid
erDiagram
    th_ai_diaries ||..o{ th_ai_diary_details : diary_idx
    th_ai_diary_details ||--o{ th_ai_diary_note_map : diary_detail_idx
    th_notes ||--o{ th_ai_diary_note_map : note_idx
    th_ai_diary_details ||--o{ th_ai_diary_dog_dictionary_map : diary_detail_idx
    th_dog_dictionaries ||--o{ th_ai_diary_dog_dictionary_map : dog_dictionary_idx
    th_trending_keyword_groups ||..o{ th_trending_keywords : keyword_group_idx
    th_trending_keywords |o..o{ th_blog_publications : trending_keyword_idx
    th_ai_diary_details |o..o{ th_blog_publications : diary_detail_idx
    th_notes |o..o{ th_blog_publications : note_idx
```

`th_ai_diary_note_map`의 `relation_type`은 `reference`와 `result`를 구분하며, 동일 노트의 두 역할을 동시에 허용합니다.
