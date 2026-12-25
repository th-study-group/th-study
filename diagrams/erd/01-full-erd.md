# 전체 ERD 상세

기준: 제공된 Database Schema 문서(mysql, th_ prefix). 실제 DB 및 마이그레이션은 직접 검증하지 않았다. 관계는 원문 관계 요약의 논리 참조이며 물리 FK를 의미하지 않는다. 카디널리티는 컬럼의 null 허용 및 키 정보에 따른 설계상 해석이다. post_histories의 table_name에 따른 참조 대상 분기는 미확인이다. 원문에 명시되지 않은 관계는 생략한다.

```mermaid
---
config:
  er:
    fontSize: 18
    minEntityWidth: 190
    entityPadding: 8
    diagramPadding: 24
    layoutDirection: TB
    nodeSpacing: 36
    rankSpacing: 72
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
    th_web_push_subscriptions {
        bigIncrements idx PK "not null, default auto increment"
        unsignedBigInteger user_idx "논리 참조; not null, index"
        string_500 endpoint UK "not null, unique"
        string_100 p256dh "not null"
        string_100 auth "not null"
        string_512 user_agent "not null"
        dateTime last_seen_datetime "null, default null, index"
        dateTime create_datetime "not null"
    }
    th_web_push_messages {
        bigIncrements idx PK "not null, default auto increment"
        unsignedBigInteger user_idx "논리 참조; not null, index"
        string_500 endpoint "not null"
        string_200 title "not null, index"
        text body "not null"
        string_128 click_token "not null"
        string_1024 target_url "not null"
        unsignedTinyInteger success_flag "null, default null"
        json send_error_message "null, default null"
        string_512 user_agent "not null"
        string_64 table_name "not null"
        dateTime send_datetime "not null, index"
        dateTime click_datetime "null, default null"
    }
    th_access_logs {
        bigIncrements idx PK "not null, default auto increment"
        date access_date "not null, composite index"
        dateTime access_datetime "not null"
        string_255 access_page "not null, composite index, index"
        string_255 referer_host "not null, index"
        string_20 device_type "not null, composite index, index"
        string_50 device_brand "null, default null"
        string_100 device_model "null, default null"
        string_50 os "null, default null"
        string_50 browser "null, default null"
        ipAddress ip "not null, index"
        string_2048 referer_url "null, default null"
        string_512 user_agent "not null"
        string_120 session_id "null, default null, index"
        unsignedBigInteger user_idx "논리 참조; null, default null, index"
    }
    th_bot_access_logs {
        bigIncrements idx PK "not null, default auto increment"
        date access_date "not null, composite index"
        dateTime access_datetime "not null"
        string_255 access_page "not null, composite index, index"
        string_255 referer_host "not null, index"
        string_100 bot_name "null, default null, composite index"
        string_2048 referer_url "null, default null"
        string_512 user_agent "not null"
    }
    th_daily_page_stats {
        date stat_date PK "not null, primary key"
        string_255 access_page PK "not null, primary key, index"
        string_20 device_type PK "not null, primary key"
        unsignedInteger total_access_count "not null, default 0"
        unsignedInteger real_access_count "not null, default 0"
        unsignedInteger conversion_count "not null, default 0"
        dateTime create_datetime "not null"
        dateTime update_datetime "null, default null"
    }
    th_conversion_logs {
        bigIncrements id PK "not null, default auto increment"
        date conversion_date "not null, composite index"
        dateTime conversion_datetime "not null"
        string_255 access_page "not null, composite index"
        string_50 conversion_type "not null, index"
        string_1000 target_page "null, default null"
        string_255 referer_host "not null, index"
        string_20 device_type "not null, composite index"
        string_50 device_brand "null, default null"
        string_100 device_model "null, default null"
        string_50 os "null, default null"
        string_50 browser "null, default null"
        ipAddress ip "not null, index"
        string_2048 referer_url "null, default null"
        string_512 user_agent "not null"
        string_120 session_id "null, default null, index"
        unsignedBigInteger user_idx "논리 참조; null, default null, index"
    }
    th_jobs {
        bigIncrements id PK "not null, default auto increment"
        string queue "not null, index"
        longText payload "not null"
        unsignedTinyInteger attempts "not null"
        unsignedInteger reserved_at "null, default null"
        unsignedInteger available_at "not null"
        unsignedInteger created_at "not null"
    }
    th_failed_jobs {
        id id PK "not null, default auto increment"
        string uuid UK "not null, unique"
        text connection "not null"
        text queue "not null"
        longText payload "not null"
        longText exception "not null"
        timestamp failed_at "not null, default CURRENT_TIMESTAMP"
    }
    th_ai_diaries {
        bigIncrements idx PK "PK"
        unsignedBigInteger user_idx "다이어리 소유 사용자 IDX"
        string_255 title "AI 다이어리 제목"
        string_255 conversation_identifier "대화 식별자, nullable"
        string_255 topic "다이어리 주제, nullable"
        string_100 category "다이어리 분류, nullable"
        text summary "다이어리 요약, nullable"
        unsignedBigInteger create_user_idx "등록자 IDX"
        unsignedBigInteger update_user_idx "수정자 IDX, nullable"
        unsignedBigInteger delete_user_idx "삭제자 IDX, nullable"
        dateTime create_datetime "등록시각"
        dateTime update_datetime "수정시각, nullable"
        dateTime delete_datetime "삭제시각, nullable"
    }
    th_ai_diary_details {
        bigIncrements idx PK "PK"
        unsignedBigInteger diary_idx "AI 다이어리 IDX"
        date conversation_date "대화 기록 일자"
        string_255 title "상세 기록 제목"
        text summary "상세 기록 요약, nullable"
        longText ideas "논의된 아이디어, nullable"
        longText decisions "결정 사항, nullable"
        longText result "작업 결과, nullable"
        longText next_plan "다음 작업 계획, nullable"
        string_20 agent_name "기록을 생성한 AI 에이전트명"
        unsignedBigInteger create_user_idx "등록자 IDX"
        unsignedBigInteger update_user_idx "수정자 IDX, nullable"
        unsignedBigInteger delete_user_idx "삭제자 IDX, nullable"
        dateTime create_datetime "등록시각"
        dateTime update_datetime "수정시각, nullable"
        dateTime delete_datetime "삭제시각, nullable"
    }
    th_ai_diary_dog_dictionary_map {
        unsignedBigInteger diary_detail_idx PK "AI 다이어리 상세 IDX"
        unsignedBigInteger dog_dictionary_idx PK "개사전 IDX"
    }
    th_ai_diary_note_map {
        unsignedBigInteger diary_detail_idx PK "AI 다이어리 상세 IDX"
        unsignedBigInteger note_idx PK "연결된 노트 IDX"
        string_20 relation_type PK "노트 연결 역할: reference 또는 result"
    }
    th_trending_keyword_groups {
        bigIncrements idx PK "PK"
        unsignedBigInteger user_idx "조사 소유 사용자 IDX"
        date research_date "키워드 조사 일자"
        string_255 title "키워드 조사 제목"
        string_100 category "조사 분류, nullable"
        text summary "조사 요약, nullable"
        text opinion "조사 의견, nullable"
        unsignedBigInteger create_user_idx "등록자 IDX"
        unsignedBigInteger update_user_idx "수정자 IDX, nullable"
        unsignedBigInteger delete_user_idx "삭제자 IDX, nullable"
        dateTime create_datetime "등록시각"
        dateTime update_datetime "수정시각, nullable"
        dateTime delete_datetime "삭제시각, nullable"
    }
    th_trending_keywords {
        bigIncrements idx PK "PK"
        unsignedBigInteger keyword_group_idx "실시간 키워드 조사 그룹 IDX"
        unsignedBigInteger user_idx "키워드 소유 사용자 IDX"
        string_255 keyword "조사 키워드"
        string_100 category "키워드 분류, nullable"
        string_255 recommended_title "추천 콘텐츠 제목, nullable"
        unsignedInteger recommended_rank "추천 순위, nullable"
        string_50 recommended_platform "추천 게시 플랫폼, nullable"
        string_50 expected_traffic "예상 유입 규모, nullable"
        string_50 revenue_potential "예상 수익 잠재력, nullable"
        decimal recommendation_score "추천 점수, nullable"
        text selection_reason "키워드 선정 이유, nullable"
        longText core_content "콘텐츠 핵심 내용, nullable"
        text writing_direction "콘텐츠 작성 방향, nullable"
        string_100 traffic_type "예상 유입 유형, nullable"
        text source_info "키워드 출처 정보, nullable"
        unsignedInteger publication_priority "콘텐츠 발행 우선순위, nullable"
        text comment "키워드 관련 추가 코멘트, nullable"
        tinyInteger use_flag "사용 여부: 0 미사용, 1 사용"
        unsignedBigInteger create_user_idx "등록자 IDX"
        unsignedBigInteger update_user_idx "수정자 IDX, nullable"
        unsignedBigInteger delete_user_idx "삭제자 IDX, nullable"
        dateTime create_datetime "등록시각"
        dateTime update_datetime "수정시각, nullable"
        dateTime delete_datetime "삭제시각, nullable"
    }
    th_blog_publications {
        bigIncrements idx PK "PK"
        unsignedBigInteger user_idx "콘텐츠 소유 사용자 IDX"
        string_50 platform "게시 플랫폼"
        string_255 title "게시 콘텐츠 제목"
        longText content "게시 콘텐츠 본문"
        string_100 category "콘텐츠 분류, nullable"
        string_255 primary_keyword "주요 키워드, nullable"
        text writing_direction "콘텐츠 작성 방향, nullable"
        unsignedBigInteger trending_keyword_idx "연결된 실시간 키워드 IDX, nullable"
        unsignedBigInteger diary_detail_idx "연결된 AI 다이어리 상세 IDX, nullable"
        unsignedBigInteger note_idx "연결된 노트 IDX, nullable"
        dateTime written_datetime "콘텐츠 작성시각, nullable"
        dateTime published_datetime "콘텐츠 발행시각, nullable"
        unsignedBigInteger create_user_idx "등록자 IDX"
        unsignedBigInteger update_user_idx "수정자 IDX, nullable"
        unsignedBigInteger delete_user_idx "삭제자 IDX, nullable"
        dateTime create_datetime "등록시각"
        dateTime update_datetime "수정시각, nullable"
        dateTime delete_datetime "삭제시각, nullable"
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
    th_users ||..o{ th_ai_diaries : user_idx
    th_ai_diaries ||..o{ th_ai_diary_details : diary_idx
    th_ai_diary_details ||--o{ th_ai_diary_dog_dictionary_map : diary_detail_idx
    th_dog_dictionaries ||--o{ th_ai_diary_dog_dictionary_map : dog_dictionary_idx
    th_ai_diary_details ||--o{ th_ai_diary_note_map : diary_detail_idx
    th_notes ||--o{ th_ai_diary_note_map : note_idx
    th_users ||..o{ th_trending_keyword_groups : user_idx
    th_trending_keyword_groups ||..o{ th_trending_keywords : keyword_group_idx
    th_users ||..o{ th_trending_keywords : user_idx
    th_users ||..o{ th_blog_publications : user_idx
    th_trending_keywords |o..o{ th_blog_publications : trending_keyword_idx
    th_ai_diary_details |o..o{ th_blog_publications : diary_detail_idx
    th_notes |o..o{ th_blog_publications : note_idx
```

개사전 및 AI 공통 작업 이력 상세 구조는 `09-dog-dictionary.md`를 참고합니다.
