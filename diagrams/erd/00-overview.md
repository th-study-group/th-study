# 전체 ERD 요약

기준: 제공된 Database Schema 문서(mysql, th_ prefix). 실제 DB 및 마이그레이션은 직접 검증하지 않았다. 관계는 원문 관계 요약의 논리 참조이며 물리 FK를 의미하지 않는다. 카디널리티는 컬럼의 null 허용 및 키 정보에 따른 설계상 해석이다. post_histories의 table_name에 따른 참조 대상 분기는 미확인이다. 원문에 명시되지 않은 관계는 생략한다.

```mermaid
---
config:
  er:
    fontSize: 22
    minEntityWidth: 220
    entityPadding: 12
    diagramPadding: 16
    layoutDirection: TB
    nodeSpacing: 80
    rankSpacing: 100
  useMaxWidth: false
---
erDiagram
    th_users {
        bigIncrements idx PK "not null, default auto increment"
    }
    th_password_reset_tokens {
        string email PK "not null, primary key"
    }
    th_sessions {
        string id PK "not null, primary key"
    }
    th_login_logs {
        unsignedBigInteger idx PK "not null, default auto increment"
    }
    th_mail_logs {
        unsignedBigInteger idx PK "not null, default auto increment"
    }
    th_posts {
        bigIncrements idx PK "not null, default auto increment"
        unsignedBigInteger user_idx "논리 참조; not null, index"
    }
    th_comments {
        bigIncrements idx PK "not null, default auto increment"
        unsignedBigInteger user_idx "논리 참조; not null"
        unsignedBigInteger post_idx "논리 참조; not null"
    }
    th_guest_posts {
        bigIncrements idx PK "not null, default auto increment"
        unsignedBigInteger update_user_idx "논리 참조; null, default null"
        unsignedBigInteger delete_user_idx "논리 참조; null, default null"
    }
    th_post_histories {
        bigIncrements idx PK "not null, default auto increment"
        unsignedBigInteger post_idx "논리 참조; not null, index"
        unsignedBigInteger create_user_idx "논리 참조; null, default null"
    }
    th_note_groups {
        bigIncrements idx PK "not null, default auto increment"
    }
    th_note_categories {
        bigIncrements idx PK "not null, default auto increment"
        unsignedBigInteger group_idx "논리 참조; not null, index"
    }
    th_note_topics {
        bigIncrements idx PK "not null, default auto increment"
        unsignedBigInteger categories_idx "논리 참조; not null, index"
    }
    th_notes {
        bigIncrements idx PK "not null, default auto increment"
        unsignedBigInteger group_idx "논리 참조; not null, index"
        unsignedBigInteger categories_idx "논리 참조; not null, index"
        unsignedBigInteger topic_idx "논리 참조; not null"
    }
    th_note_tags {
        bigIncrements idx PK "not null, default auto increment"
    }
    th_note_tag_map {
        unsignedBigInteger note_idx PK "논리 참조; not null, primary key"
        unsignedBigInteger tag_idx PK "논리 참조; not null, primary key, index"
    }
    th_note_histories {
        bigIncrements idx PK "not null, default auto increment"
        unsignedBigInteger note_idx "논리 참조; not null, index"
    }
    th_web_push_subscriptions {
        bigIncrements idx PK "not null, default auto increment"
        unsignedBigInteger user_idx "논리 참조; not null, index"
    }
    th_web_push_messages {
        bigIncrements idx PK "not null, default auto increment"
        unsignedBigInteger user_idx "논리 참조; not null, index"
    }
    th_access_logs {
        bigIncrements idx PK "not null, default auto increment"
        unsignedBigInteger user_idx "논리 참조; null, default null, index"
    }
    th_bot_access_logs {
        bigIncrements idx PK "not null, default auto increment"
    }
    th_daily_page_stats {
        date stat_date PK "not null, primary key"
        string_255 access_page PK "not null, primary key, index"
        string_20 device_type PK "not null, primary key"
    }
    th_conversion_logs {
        bigIncrements id PK "not null, default auto increment"
        unsignedBigInteger user_idx "논리 참조; null, default null, index"
    }
    th_jobs {
        bigIncrements id PK "not null, default auto increment"
    }
    th_failed_jobs {
        id id PK "not null, default auto increment"
    }
    th_users ||..o{ th_posts : user_idx
    th_users ||..o{ th_comments : user_idx
    th_posts ||..o{ th_comments : post_idx
    th_users |o..o{ th_guest_posts : update_user_idx
    th_users |o..o{ th_guest_posts : delete_user_idx
    th_posts ||..o{ th_post_histories : post_idx
    th_users |o..o{ th_post_histories : create_user_idx
    th_note_groups ||..o{ th_note_categories : group_idx
    th_note_categories ||..o{ th_note_topics : categories_idx
    th_note_groups ||..o{ th_notes : group_idx
    th_note_categories ||..o{ th_notes : categories_idx
    th_note_topics ||..o{ th_notes : topic_idx
    th_notes ||--o{ th_note_tag_map : note_idx
    th_note_tags ||--o{ th_note_tag_map : tag_idx
    th_notes ||..o{ th_note_histories : note_idx
    th_users ||..o{ th_web_push_subscriptions : user_idx
    th_users ||..o{ th_web_push_messages : user_idx
    th_users |o..o{ th_access_logs : user_idx
    th_users |o..o{ th_conversion_logs : user_idx
```
