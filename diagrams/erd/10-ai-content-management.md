# AI 콘텐츠 관리 ERD

현재 Migration에 반영된 AI 다이어리·실시간 키워드·포스팅 이력의 업무 영역 ERD입니다. 아래 7개 테이블의 테이블 설명과 컬럼 설명은 DB 코멘트와 일치합니다.

- `th_ai_diaries`: 사용자별 AI 다이어리 기본 정보를 저장하는 테이블
- `th_ai_diary_details`: AI 다이어리의 날짜별 상세 기록을 저장하는 테이블
- `th_ai_diary_dog_dictionary_map`: AI 다이어리 상세와 개사전을 연결하는 테이블
- `th_ai_diary_note_map`: AI 다이어리 상세와 역할별 노트 연결을 저장하는 테이블
- `th_trending_keyword_groups`: 실시간 키워드 조사별 기본 정보를 저장하는 테이블
- `th_trending_keywords`: 실시간 키워드별 추천 및 작성 정보를 저장하는 테이블
- `th_blog_publications`: 플랫폼별 블로그 발행 콘텐츠와 상태를 저장하는 테이블

```mermaid
erDiagram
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
