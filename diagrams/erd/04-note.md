# 노트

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
    th_note_groups {
        bigIncrements idx PK "not null, default auto increment"
        string_20 code "not null, index"
        string_30 name "not null, index"
        unsignedBigInteger create_user_idx "not null, index"
        unsignedBigInteger update_user_idx "null, default null"
        unsignedBigInteger delete_user_idx "null, default null"
        dateTime create_datetime "not null, index"
        dateTime update_datetime "null, default null"
        dateTime delete_datetime "null, default null"
    }
    th_note_categories {
        bigIncrements idx PK "not null, default auto increment"
        unsignedBigInteger group_idx "논리 참조; not null, index"
        string_20 code "not null, index"
        string_30 name "not null, index"
        string_255 memo "not null"
        unsignedBigInteger create_user_idx "not null, index"
        unsignedBigInteger update_user_idx "null, default null"
        unsignedBigInteger delete_user_idx "null, default null"
        dateTime create_datetime "not null, index"
        dateTime update_datetime "null, default null"
        dateTime delete_datetime "null, default null"
    }
    th_note_topics {
        bigIncrements idx PK "not null, default auto increment"
        unsignedBigInteger categories_idx "논리 참조; not null, index"
        string_30 name "not null, index"
        string_255 memo "not null"
        tinyInteger use_flag "not null, default 0"
        unsignedBigInteger create_user_idx "not null, index"
        unsignedBigInteger update_user_idx "null, default null"
        unsignedBigInteger delete_user_idx "null, default null"
        dateTime create_datetime "not null, index"
        dateTime update_datetime "null, default null"
        dateTime delete_datetime "null, default null"
    }
    th_notes {
        bigIncrements idx PK "not null, default auto increment"
        unsignedBigInteger group_idx "논리 참조; not null, index"
        unsignedBigInteger categories_idx "논리 참조; not null, index"
        unsignedBigInteger topic_idx "논리 참조; not null"
        string_20 group_code "not null, index"
        string_20 categories_code "not null, index"
        string_100 subject "not null, index"
        longText content "not null"
        string_500 thumbnail_path "null, default null"
        string_500 og_image_path "null, default null"
        tinyInteger use_flag "not null, default 0"
        string_255 access_page "null, default null, index"
        unsignedBigInteger create_user_idx "not null, index"
        unsignedBigInteger update_user_idx "null, default null"
        unsignedBigInteger delete_user_idx "null, default null"
        dateTime create_datetime "not null, index"
        dateTime update_datetime "null, default null"
        dateTime delete_datetime "null, default null"
    }
    th_note_tags {
        bigIncrements idx PK "not null, default auto increment"
        string_20 name "not null, index"
        unsignedBigInteger create_user_idx "not null, index"
        unsignedBigInteger update_user_idx "null, default null"
        unsignedBigInteger delete_user_idx "null, default null"
        dateTime create_datetime "not null, index"
        dateTime update_datetime "null, default null"
        dateTime delete_datetime "null, default null"
    }
    th_note_tag_map {
        unsignedBigInteger note_idx PK "논리 참조; not null, primary key"
        unsignedBigInteger tag_idx PK "논리 참조; not null, primary key, index"
    }
    th_note_histories {
        bigIncrements idx PK "not null, default auto increment"
        unsignedBigInteger note_idx "논리 참조; not null, index"
        string_20 job_type "not null, index"
        ipAddress ip "not null, index"
        string_512 user_agent "not null"
        string_2048 referer_url "null, default null"
        unsignedBigInteger create_user_idx "null, default null, index"
        dateTime create_datetime "not null, index"
    }
    th_note_groups ||..o{ th_note_categories : group_idx
    th_note_categories ||..o{ th_note_topics : categories_idx
    th_note_groups ||..o{ th_notes : group_idx
    th_note_categories ||..o{ th_notes : categories_idx
    th_note_topics ||..o{ th_notes : topic_idx
    th_notes ||--o{ th_note_tag_map : note_idx
    th_note_tags ||--o{ th_note_tag_map : tag_idx
    th_notes ||..o{ th_note_histories : note_idx
```
