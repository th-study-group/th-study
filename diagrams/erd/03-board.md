# 게시판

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
    th_posts {
        bigIncrements idx PK "not null, default auto increment"
        unsignedBigInteger user_idx "논리 참조; not null, index"
        string_255 title "not null, index"
        longText content "not null"
        string_15 status "not null, default wait, index"
        string_20 post_type "null, default null, index"
        tinyInteger use_flag "not null, default 1"
        unsignedBigInteger create_user_idx "not null"
        unsignedBigInteger update_user_idx "null, default null"
        unsignedBigInteger delete_user_idx "null, default null"
        dateTime create_datetime "not null"
        dateTime update_datetime "null, default null"
        dateTime delete_datetime "null, default null"
    }
    th_comments {
        bigIncrements idx PK "not null, default auto increment"
        unsignedBigInteger user_idx "논리 참조; not null"
        unsignedBigInteger post_idx "논리 참조; not null"
        mediumText content "not null"
        unsignedBigInteger create_user_idx "not null"
        unsignedBigInteger update_user_idx "null, default null"
        unsignedBigInteger delete_user_idx "null, default null"
        dateTime create_datetime "not null"
        dateTime update_datetime "null, default null"
        dateTime delete_datetime "null, default null"
    }
    th_guest_posts {
        bigIncrements idx PK "not null, default auto increment"
        string_255 title "not null, index"
        longText content "not null"
        string_15 status "not null, default wait, index"
        string_20 post_type "null, default null, index"
        unsignedTinyInteger personal_info_agree "not null, default 1"
        unsignedTinyInteger marketing_info_agree "not null, default 0"
        string_20 contact_method "null, default null, index"
        string_50 contact_value "null, default null, index"
        text memo "null, default null"
        ipAddress ip "not null"
        string_512 user_agent "not null"
        string_2048 referer_url "null, default null"
        string_30 writer "not null, index"
        unsignedBigInteger update_user_idx "논리 참조; null, default null"
        unsignedBigInteger delete_user_idx "논리 참조; null, default null"
        dateTime create_datetime "not null"
        dateTime update_datetime "null, default null"
        dateTime delete_datetime "null, default null"
    }
    th_post_histories {
        bigIncrements idx PK "not null, default auto increment"
        unsignedBigInteger post_idx "논리 참조; not null, index"
        ipAddress ip "not null"
        string_512 user_agent "not null"
        string_2048 referer_url "null, default null"
        string_20 job_type "not null, index"
        string_64 table_name "null, default null, index"
        string_15 status "null, default null"
        string_20 post_type "null, default null"
        dateTime create_datetime "not null, index"
        unsignedBigInteger create_user_idx "논리 참조; null, default null"
    }
    th_users {
        bigIncrements idx PK "not null, default auto increment"
        string_80 email UK "not null, unique"
        string_30 name "not null, index"
        string_255 password "not null"
        string_30 nick_name UK "not null, unique"
        date birth_date "not null, index"
        char_1 sex "not null"
        string_11 phone "not null, index"
        string_150 address "null, default null, index"
        unsignedTinyInteger personal_info_agree "not null, default 0"
        unsignedTinyInteger marketing_info_agree "not null, default 0"
        unsignedTinyInteger push_notification_agree "not null, default 0"
        text memo "null, default null"
        string_20 level "null, default nomal"
        ipAddress ip "null, default null"
        string_20 api_access_status "not null, default pending, index"
        dateTime api_access_approved_datetime "null, default null"
        dateTime last_access_datetime "null, default null"
        string_6 email_verify_token "null, default null"
        dateTime email_verify_datetime "null, default null"
        dateTime email_verify_exp_datetime "null, default null"
        tinyInteger change_password_flag "not null, default 0"
        rememberToken remember_token "null, default null"
        unsignedInteger session_version "not null, default 1"
        unsignedBigInteger create_user_idx "null, default null"
        unsignedBigInteger update_user_idx "null, default null"
        unsignedBigInteger delete_user_idx "null, default null"
        dateTime create_datetime "not null"
        dateTime update_datetime "null, default null"
        dateTime delete_datetime "null, default null"
    }
    th_users ||..o{ th_posts : user_idx
    th_users ||..o{ th_comments : user_idx
    th_posts ||..o{ th_comments : post_idx
    th_users |o..o{ th_guest_posts : update_user_idx
    th_users |o..o{ th_guest_posts : delete_user_idx
    th_posts ||..o{ th_post_histories : post_idx
    th_users |o..o{ th_post_histories : create_user_idx
```
