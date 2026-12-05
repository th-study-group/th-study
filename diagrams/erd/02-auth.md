# 사용자 및 인증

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
    th_password_reset_tokens {
        string email PK "not null, primary key"
        string token "not null"
        timestamp created_at "null, default null"
    }
    th_sessions {
        string id PK "not null, primary key"
        foreignId user_id "null, default null, index"
        string_45 ip_address "null, default null"
        text user_agent "null, default null"
        longText payload "not null"
        integer last_activity "not null, index"
    }
    th_login_logs {
        unsignedBigInteger idx PK "not null, default auto increment"
        string_80 email "not null, index"
        ipAddress ip "not null, index"
        string_20 login_provider "not null, default local"
        dateTime access_datetime "not null, index"
        unsignedBigInteger access_user_idx "null, default null, index"
        string_512 user_agent "not null"
        unsignedTinyInteger success_flag "not null"
    }
    th_mail_logs {
        unsignedBigInteger idx PK "not null, default auto increment"
        string_80 email "not null, index"
        string_20 kind "not null, index"
        string_255 token "null, default null, index"
        dateTime send_datetime "not null, index"
        unsignedBigInteger sender "null, default null"
        dateTime receive_datetime "null, default null"
        ipAddress receive_ip "null, default null"
    }
```
