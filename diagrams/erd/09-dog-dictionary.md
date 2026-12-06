```mermaid
erDiagram
    DOG_DICTIONARIES {
        bigint idx PK
        varchar term UK
        varchar meaning
        varchar category
        text comment
        bigint create_user_idx
        bigint update_user_idx
        bigint delete_user_idx
        datetime create_datetime
        datetime update_datetime
        datetime delete_datetime
    }
    DOG_DICTIONARY_NOTE_MAP {
        bigint dog_dictionary_idx PK
        bigint note_idx PK
    }
    NOTES { bigint idx PK varchar subject }
    AI_AGENT_JOB_HISTORIES {
        bigint idx PK
        varchar target_table
        json target_identifier
        varchar job_type
        varchar agent_name
        json before_data
        json after_data
        text job_reason
        bigint request_user_idx "nullable; authenticated request user"
        datetime create_datetime
    }
    DOG_DICTIONARIES ||--o{ DOG_DICTIONARY_NOTE_MAP : maps
    NOTES ||--o{ DOG_DICTIONARY_NOTE_MAP : maps
```
