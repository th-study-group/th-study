```mermaid
erDiagram
    DOG_DICTIONARIES {
        bigint idx PK "PK"
        varchar term UK "개사전 변환 대상 명칭"
        varchar meaning "개사전 변환 결과 또는 의미"
        varchar category "자유 입력 카테고리"
        text comment "상세 코멘트"
        bigint create_user_idx "등록자 IDX"
        bigint update_user_idx "수정자 IDX"
        bigint delete_user_idx "삭제자 IDX"
        datetime create_datetime "등록시각"
        datetime update_datetime "수정시각"
        datetime delete_datetime "삭제시각"
    }
    DOG_DICTIONARY_NOTE_MAP {
        bigint dog_dictionary_idx PK "개사전 IDX"
        bigint note_idx PK "노트 IDX"
    }
    NOTES { bigint idx PK varchar subject }
    AI_AGENT_JOB_HISTORIES {
        bigint idx PK "PK"
        varchar target_table "작업 대상 테이블명"
        json target_identifier "작업 대상 식별자 JSON"
        varchar job_type "AI 작업 유형"
        varchar agent_name "실행 AI 에이전트명"
        json before_data "작업 전 데이터 JSON"
        json after_data "작업 후 데이터 JSON"
        text job_reason "작업 사유"
        bigint request_user_idx "nullable; authenticated request user"
        datetime create_datetime "이력 생성시각"
    }
    DOG_DICTIONARIES ||--o{ DOG_DICTIONARY_NOTE_MAP : maps
    NOTES ||--o{ DOG_DICTIONARY_NOTE_MAP : maps
```
