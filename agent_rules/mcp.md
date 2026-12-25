# MCP 개발 규칙

## 작업 전 실제 실행 흐름 확인

- MCP 작업은 관련 규칙 확인만으로 완료할 수 없다. 가장 가까운 기존 Tool의 실제 파일과 호출 흐름을 확인한다.
- 기본 확인 순서는 `mcp/tools/*.json` → `mcp/tool.json` 및 `ToolRunner` → `routes/api/mcp.php` → Middleware/인증 → Controller → FormRequest → Service → Repository/Model → Resource/응답 → 로그·예외 처리다.
- 도메인 관계 연결·해제는 가능한 경우 Repository에서 Eloquent 관계 메서드(`attach`, `detach`, `syncWithoutDetaching` 등)를 사용하며, 관계 테이블에 직접 접근하는 `DB::table()`은 필요한 경우에만 사용한다. Repository에는 기능 로그를 두지 않고 업무 로그는 Service에서 기록한다.
- MCP Controller·Service·Repository의 메서드 호출이 길어지는 경우 인자별 또는 의미 단위로 줄바꿈한다. 응답 Resource 생성, Repository 호출, 트랜잭션 내부 호출도 가로 스크롤 없이 읽히는 멀티라인 형식을 사용한다.
- `mcp/tools/*.json`의 Tool 정의는 한 줄로 축약하지 않는다. 각 Tool, `inputSchema`, `properties`, `required`, `annotations`, `x-meta`와 중첩 배열·객체는 의미 단위별로 줄바꿈하고 2칸 들여쓰기를 유지하여 가로 스크롤 없이 검토할 수 있게 작성한다.
- 기존 구현을 수정할 때는 같은 영역의 가장 가까운 기존 코드 형식과 데이터 구조를 먼저 확인하고 그대로 따른다. 함수·Tool·Schema·주석·배열·객체의 한 줄이 길어져 편집기에서 가로 스크롤이 생기면 의미 단위로 줄바꿈한다. 객체의 속성은 각 줄에 분리하고, 짧은 enum 값 배열처럼 읽기 쉬운 항목만 한 줄로 둘 수 있다. 과도한 중첩 들여쓰기는 피하고 기존 JSON Tool과 비슷한 2칸 간격을 사용한다.
- 조회 Tool은 조회 조건·정렬·페이지네이션을, 변경 Tool은 권한·Validation·중복 방지·트랜잭션·작업 이력·실패 시 무결성을 추가로 대조한다.
- 계획이 필요한 작업은 참고한 기존 Tool과 소스 파일, 재사용할 패턴, 실제 API와 Schema의 차이 여부를 계획에 명시한다.
- MCP가 아닌 일반 API·배치·도메인 기능을 포함한 모든 백엔드 변경에도 동일한 기존 구현 분석과 코딩 컨벤션 비교 원칙을 적용한다.

## 1. 목적

이 문서는 TH-STUDY의 MCP Tool, MCP API 및 관련 기능을 개발하거나 수정할 때 적용하는 공통 규칙이다.

MCP 작업에서는 일반적인 MCP 구현 방식을 임의로 적용하지 않는다.

반드시 현재 TH-STUDY의 기존 MCP 구조와 실제 구현을 먼저 확인하고 동일한 패턴을 우선한다.

여러 MCP 기능을 함께 작업할 때는 요청된 기능별 전체 Tool과 관련 계층을 먼저
목록화한다. 노트 MCP는 비교 기준으로 사용하되, 대표 Tool 하나만 비교한 뒤
전체 범위를 완료했다고 판단하지 않는다.


# 2. 작업 전 확인

MCP 관련 작업에서는 작업 계획을 작성하기 전에 다음을 확인한다.

1. `AGENTS.md`
2. `agent_rules/backend.md`
3. `agent_rules/database_schema.md`
4. 기존 MCP Route
5. 기존 MCP Controller / Service / Repository
6. 기존 MCP Tool 정의
7. 기존 인증 및 권한 처리
8. 요청 대상과 유사한 기존 Tool

화면 변경이 포함되는 경우 추가로 다음을 확인한다.

- `agent_rules/frontend.md`

게시판 또는 노트 등 기능별 MCP 작업이면 해당 기능 규칙도 함께 확인한다.

예:

- 게시판 MCP → `agent_rules/board.md`
- 노트 MCP → `agent_rules/note.md`


# 3. 기존 구현 우선

새로운 MCP Tool을 만들기 전에 기존 Tool 중 유사한 구현을 먼저 찾는다.

다음 항목을 확인한다.

- Tool name
- description
- URL
- HTTP Method
- levels
- x-meta
- inputSchema
- Controller
- Service
- Repository
- Response 구조
- 인증/권한
- Validation
- Logging
- Pagination

- MCP API 전용 로그와 Controller/Service의 기능 로그는 서로 대체하지 않는다. 요청 진입·Tool dispatch·권한 거부·Validation 실패·성공·예외 및 변경 이력의 기존 기록 방식을 유지한다.

기존 패턴과 다른 구조가 필요한 경우 임의로 변경하지 않고 작업 계획에 이유를 명시한다.

구현 완료 전 대상 전체 파일을 다시 검토하여 누락된 Tool, Route, Controller, Request,
Service, Repository, Resource, Model, Migration, 문서 및 테스트가 없는지 확인한다.
기존 구현과 일치하지 않는 코드가 발견되면 수정 후 같은 비교를 반복한다. 기능이
동작하거나 테스트가 통과해도 기존 프로젝트의 구조와 컨벤션을 지키지 않으면 완료로
보고하지 않는다.

Tool 계층의 PHP 코드도 프로젝트 공통 컨벤션을 따른다. 클래스·메서드·배열·쿼리는 멀티라인으로 작성하고 `fn` 대신 `function` 클로저를 사용한다.
- MCP Controller의 모든 public Tool 메서드는 기존 Note MCP Controller와 같은 OpenAPI attribute 구조를 사용한다. OA가 없는 메서드를 남기지 않으며, 입력 `requestBody`, 응답 `content`, `success`, `message`, `data` 및 페이지네이션 프로퍼티를 실제 API 응답과 대조한다.
- OA 정의도 포맷터 결과만 믿지 말고 Controller 전체를 대상으로 프로퍼티 누락, 축약된 한 줄 정의, 들여쓰기 불일치를 확인한다.


# 4. Tool 기본 구조

현재 프로젝트에서 사용하는 Tool 정의 구조를 따른다.

기본적으로 다음 항목을 확인한다.

```json
{
  "name": "blog_search",
  "description": "블로그 게시글 조회",
  "url": "/api/mcp/tools/blog-search",
  "method": "POST",
  "levels": [
    "admin"
  ],
  "x-meta": {},
  "inputSchema": {}
}
```

실제 작업에서는 기존 Tool 정의를 확인하여 현재 프로젝트 구조와 일치시킨다.


# 5. Tool name

Tool name은 기존 프로젝트 네이밍 규칙을 따른다.

새로운 이름이 필요한 경우 명확하고 짧게 작성한다.

기본적으로 snake_case를 사용한다.

예:

```text
blog_search
note_search
member_search
```

동일하거나 유사한 역할의 기존 Tool이 존재하면 새로운 Tool을 중복 생성하지 않는다.


# 6. description

description은 GPT가 Tool의 용도를 판단할 수 있도록 작성한다.

다음 내용을 짧고 명확하게 포함한다.

- 무엇을 조회하거나 처리하는 Tool인지
- 주요 검색 또는 처리 대상

모호한 설명을 사용하지 않는다.

나쁜 예:

```text
조회
```

좋은 예:

```text
블로그 게시글을 제목, 상태, 작성일 기준으로 조회합니다.
```

## Schema property 설명

- 새 Tool을 추가하거나 기존 Tool Schema를 수정할 때 같은 도메인의 기존 Tool을 먼저 확인하고, `inputSchema`와 `outputSchema`의 구조·표현·상세 수준을 일관되게 맞춘다.
- `inputSchema.properties`와 `outputSchema.properties`의 모든 프로퍼티에 `description`을 작성한다. `items.properties` 등 중첩된 객체의 프로퍼티도 빠뜨리지 않는다.
- 입력 설명에는 값의 의미, 검색 방식(정확히 일치·포함 등), 필수 여부, 기본값·허용 범위 및 다른 필드와 함께 써야 하는 조건을 실제 Request/Service 동작에 맞게 적는다.
- 출력 설명에는 반환 데이터의 의미와 형식, nullable 여부 및 페이지네이션 정보를 실제 Resource와 응답 구조에 맞게 적는다. `success`, `message`, `data`, `pagination`도 각각 설명한다.
- 설명을 위해 API가 지원하지 않는 제약이나 응답 필드를 Schema에 추가하지 않는다. 기존 설명을 복사할 때는 대상 Tool의 실제 입력·응답과 일치하는지 확인한다.
- 구현 완료 전 대상 Tool 전체의 입력·출력 Schema를 재귀적으로 확인하여 설명 누락과 실제 Backend 불일치가 없는지 검증한다.


# 7. levels

Tool 접근 권한은 기존 인증 및 회원 권한 구조를 확인한 뒤 설정한다.

예:

```json
{
  "levels": [
    "admin"
  ]
}
```

필요하지 않은 권한을 임의로 추가하지 않는다.

기존 Middleware, 인증 구조 및 사용자 Level 정의와 일치해야 한다.


# 8. x-meta

`x-meta`는 GPT의 Tool 선택과 결과 이해를 돕는 보조 정보로 사용한다.

현재 프로젝트에서 사용하는 항목을 우선한다.

주요 항목:

- domain
- keywords
- comment
- fieldLabels

예:

```json
{
  "domain": "blogs",
  "keywords": [
    "블로그",
    "게시글",
    "글검색"
  ],
  "comment": "블로그 게시글을 조회합니다.",
  "fieldLabels": {
    "title": "제목",
    "status": "상태"
  }
}
```

불필요한 메타데이터를 임의로 추가하지 않는다.


# 9. inputSchema

`inputSchema`는 GPT가 자연어 요청을 실제 API 요청 JSON으로 변환할 때 사용하는 계약이다.

Schema는 가능한 단순하게 유지한다.

기본 구조:

```json
{
  "type": "object",
  "properties": {},
  "required": []
}
```

필드 정의에는 다음 내용을 명확하게 작성한다.

- 입력 타입
- 검색 의미
- 필요한 경우 검색 연산자
- 값 형식
- 필요한 경우 간단한 예시

GPT가 필드 의미를 추측해야 하는 Schema를 만들지 않는다.


# 10. 검색 필드

검색 필드는 실제 Repository 또는 Query에서 지원하는 조건만 정의한다.

Schema에만 존재하고 Backend에서 처리하지 않는 검색 조건을 추가하지 않는다.

반대로 Backend에서 지원하지만 GPT가 사용할 수 없는 조건이 필요한 경우 Tool Schema 반영 여부를 검토한다.

대표적인 검색 표현:

- 정확히 일치 → `=`
- 포함 → `LIKE`
- 제외 → `NOT LIKE`
- 여러 값 → `IN`
- 여러 값 제외 → `NOT IN`
- 최소값 → `>=`
- 최대값 → `<=`
- 범위 → `BETWEEN` 또는 from/to
- NULL 여부 → `IS NULL` / `IS NOT NULL`

필드 이름과 실제 동작이 일치해야 한다.


# 11. 문자열 검색

포함 검색 필드는 description에서 포함 검색임을 명확하게 표시한다.

예:

```json
{
  "title": {
    "type": "string",
    "description": "게시글 제목 포함 검색(LIKE). 예: 라라벨"
  }
}
```

정확히 일치하는 상태값 등은 가능한 경우 enum을 사용한다.

예:

```json
{
  "status": {
    "type": "string",
    "enum": [
      "published",
      "draft"
    ],
    "description": "게시글 상태 정확히 일치 검색(=)"
  }
}
```

enum 값은 실제 코드와 DB에서 허용하는 값을 확인한 뒤 정의한다.


# 12. 범위 검색

날짜와 숫자 범위는 의미가 명확한 필드명을 사용한다.

예:

```text
created_at_from
created_at_to

view_count_min
view_count_max
```

description에 다음을 명시한다.

- 비교 방향
- 입력 형식
- 필요한 경우 예시

날짜 형식은 기존 API가 실제 지원하는 형식을 따른다.


# 13. 배열 검색

여러 값 검색에는 array를 사용한다.

예:

```json
{
  "status_in": {
    "type": "array",
    "items": {
      "type": "string"
    },
    "description": "여러 상태 중 하나라도 일치(IN)"
  }
}
```

실제 Backend가 IN 검색을 지원하는 경우에만 Schema에 추가한다.


# 14. NULL 검색

NULL 여부를 검색해야 하는 경우 의미가 명확한 boolean 필드를 우선 검토한다.

예:

```json
{
  "is_deleted": {
    "type": "boolean",
    "description": "삭제 여부. false는 삭제되지 않은 데이터, true는 삭제된 데이터"
  }
}
```

실제 Soft Delete 및 삭제 컬럼 구조는 `agent_rules/database_schema.md`와 Model을 확인한다.


# 15. 정렬

정렬 기능이 필요한 경우 Backend에서 허용하는 컬럼만 사용할 수 있도록 제한한다.

가능하면 `sort_by`는 실제 허용 컬럼을 enum으로 정의한다.

`sort_dir`은 다음 값으로 제한한다.

```json
{
  "sort_dir": {
    "type": "string",
    "enum": [
      "asc",
      "desc"
    ]
  }
}
```

사용자가 전달한 컬럼명을 그대로 SQL 정렬에 사용하지 않는다.


# 16. 페이지네이션

목록 Tool은 기존 MCP 구현에서 페이지네이션을 사용하는지 먼저 확인한다.

사용하는 경우 일반적으로 다음 필드를 사용한다.

```text
page
per_page
```

기본값과 최대값은 실제 Backend Validation 및 기존 MCP 구현을 따른다.

Schema와 실제 API의 제한값이 다르지 않도록 한다.


# 17. Database 연계

MCP Tool이 DB 데이터를 조회하거나 변경하면 반드시 다음을 함께 확인한다.

- `agent_rules/database_schema.md`
- 관련 Model
- 관련 Migration
- 관련 Repository

Laravel 기본 convention을 추측하지 않는다.

예:

```text
id
created_at
user_id
```

등을 당연히 존재한다고 가정하지 않는다.

TH-STUDY의 실제 PK, 사용자 참조 컬럼, datetime 및 Soft Delete 구조를 확인한다.


# 18. Backend 연계

MCP API 구현은 `agent_rules/backend.md`의 공통 규칙을 따른다.

기존 MCP에 별도 Service / Repository / Resource 구조가 존재하면 해당 구조를 우선한다.

일반 웹 CRUD 구조를 MCP에 그대로 복사하지 않는다.

MCP의 기존 Response 구조, 인증 방식, Validation 및 Error 처리를 확인한다.


# 19. 자연어 요청 기준

Tool Schema는 사용자가 자연어로 요청했을 때 GPT가 적절한 JSON을 만들 수 있도록 작성한다.

예:

사용자:

```text
라라벨 관련 블로그 글 찾아줘
```

Tool 요청:

```json
{
  "title": "라라벨"
}
```

사용자:

```text
최근 공개 글 보여줘
```

Tool 요청 예:

```json
{
  "status": "published",
  "sort_by": "created_at",
  "sort_dir": "desc"
}
```

단, 예시는 실제 Tool이 해당 필드를 지원하는 경우에만 작성한다.


# 20. Tool Schema 작성 원칙

Tool Schema 작성 시 다음 원칙을 따른다.

1. Schema는 가능한 단순하게 유지한다.
2. GPT가 이해하기 쉬운 필드명을 사용한다.
3. description은 짧고 구체적으로 작성한다.
4. 실제 Backend에서 지원하는 조건만 노출한다.
5. enum은 실제 허용값을 확인한다.
6. 검색 연산자의 의미가 필드명과 description에서 명확해야 한다.
7. 불필요한 검색 옵션을 한 Tool에 과도하게 추가하지 않는다.
8. 기존 Tool과 중복되는 기능을 만들지 않는다.
9. 기존 MCP 응답 구조와 인증 구조를 유지한다.
10. Schema와 Backend 구현이 서로 다른 상태로 남지 않도록 한다.

## 20.1 조회 Tool과 변경 Tool

- 조회 Tool에는 실제 Repository가 지원하는 검색 조건과 필요한 경우에만 페이지네이션을 노출한다. 단건 조회·변경·연결 작업에 불필요한 `page`·`per_page`를 추가하지 않는다.
- 등록·수정·삭제·연결 Tool은 조회 Tool과 구분되는 이름, description, `annotations`를 사용한다. `readOnlyHint`와 `destructiveHint`는 실제 동작과 일치해야 한다.
- 변경 입력은 실제 FormRequest의 필수값·허용값·최대 길이·배열 구조와 일치해야 한다. Schema에만 존재하는 필드나 Backend에서 처리하지 않는 조건을 노출하지 않는다.
- 다건 처리는 기존 구현의 최대 건수, 중복 처리 방식, 전체 성공/전체 Rollback 여부를 확인하고 description과 테스트에 명시한다.
- 변경 결과에는 실제 Resource/응답 구조만 정의한다. 작업 이력은 공통 AI 작업 이력으로 임의 대체하지 않으며 기존 MCP API 로그도 유지한다.

## 20.2 Schema 필드 정합성

- `annotations`, `inputSchema`, `outputSchema`, `x-meta`는 Tool JSON의 실제 구조와 Backend 응답을 함께 확인한다.
- `x-meta`의 `domain`, `keywords`, `comment`, `fieldLabels`, 관련 Tool 흐름은 실제 Tool의 목적과 일치하게 작성한다.
- Tool JSON을 수정하면 `mcp/tool.json`의 로딩 목록, Route 이름·URL·Method, 권한 levels, 자연어 요청 예시를 함께 대조한다.

## 20.3 AI 콘텐츠 Tool 구성

- `mcp/tools/ai_content.json`은 AI 다이어리, 실시간 키워드, 블로그 발행 이력 Tool을 관리하며 JSON은 2칸 들여쓰기와 멀티라인 형식을 유지한다.
- AI 다이어리 기본 응답과 상세 응답은 별도 Resource를 사용한다. 기본 PK는 `ai_diary_idx`, 상세 PK는 `ai_diary_detail_idx`, 상위 기본 다이어리를 가리키는 FK는 `diary_idx`로 표현한다. 상세의 `ai_diary_idx`는 상세 PK alias가 아니라 `diary_idx`와 같은 부모 FK의 기존 호환 alias다. 기존 응답 필드를 제거하거나 바꿀 때는 MCP 클라이언트 호환성을 확인하고, 유지하는 alias는 Tool 설명과 outputSchema에 표시한다.
- 실시간 키워드 그룹과 상세 결과도 별도 Resource를 사용한다. 그룹 PK는 `trending_keyword_group_idx`, 상세 PK는 `trending_keyword_idx`, 상세의 부모 그룹 FK는 `keyword_group_idx`로 구분한다. 그룹 조회와 그룹 CRUD에는 그룹 Resource를, 상세 조회·CRUD·Bulk Store에는 상세 Resource를 일관되게 적용한다. Resource 필드에 필요한 Repository `select()` 컬럼, Controller OpenAPI 응답 스키마, Tool `outputSchema`와 description을 함께 맞춘다. 기존 호환 alias를 유지하면 실제 PK/FK 의미를 설명에 명시한다.
- `agent_name`은 상세 기록에만 반환한다. 기본 다이어리 등록·수정 요청의 `agent_name`은 공통 작업 이력의 실행 에이전트 정보로 취급하며 기본 레코드 필드로 응답하지 않는다.
- `conversation_date`는 날짜 전용 `YYYY-MM-DD`로, `*_datetime`은 기존 `Y-m-d H:i:s` 문자열과 애플리케이션 시간대를 사용한다. 공통 AI 작업 이력 조회는 필터가 없으면 요청 사용자 전체, `target_table`만 있으면 해당 도메인 전체, 두 조건이 있으면 특정 대상 이력을 조회한다. `target_idx` 단독 입력은 도메인 간 PK 중복을 막기 위해 허용하지 않는다. 개사전 작업 이력은 기존 `target_table` 값 `dog_dictionaries`와 배열형 `target_identifier` 식별 규칙을 유지한다.
- 조회 Tool과 변경 Tool은 이름·description·`annotations`를 분리한다. 변경 Tool의 `readOnlyHint`와 `destructiveHint`는 실제 Route 동작과 일치해야 한다.
- AI 콘텐츠 변경 Tool은 FormRequest의 허용 필드, 필수값, `agent_name`, 매핑 관계 유형과 실제 Controller 응답을 기준으로 `inputSchema`를 작성한다.
- Tool JSON에 Tool을 추가한 뒤 `ToolRunner::listTools()` 로딩, `routes/api/mcp.php` 연결, Controller OpenAPI 정의와 실제 응답을 함께 확인한다.
- Soft Delete는 감사 사용자 IDX를 먼저 저장한 뒤 Model의 `delete()`를 호출한다. `delete_datetime`을 mass assignment로 직접 저장하지 않는다.
- 자식 상세 삭제에서 상위 데이터가 이미 Soft Delete됐을 수 있으면 삭제 전용 소유권 조회에서만 `withTrashed()`를 적용한다. 일반 수정·조회 경로까지 삭제된 상위 데이터를 허용하지 않는다.
- 삭제 Tool이 삭제된 Model을 반환하면 Resource에 `delete_datetime`을 포함해 호출 결과에서 기록된 시각을 확인할 수 있게 한다.
- AI 콘텐츠 변경 Tool은 요청한 IDX가 없거나 인증 사용자 소유가 아니면 Service의 `firstOrFail()`/404까지 진행하지 않도록 FormRequest에서 대상과 소유권을 확인하고, `success: false`, HTTP 422와 대상별 한글 메시지로 응답한다. 자식 생성·매핑은 상위 대상도 먼저 검증한다.


# MCP 심사 DB 분기

- `MCP_REVIEW_EMAILS`에 등록된 계정은 OAuth/JWT 로그인 시 `mcp_review` 연결에서 인증한다.
- 심사 토큰에는 `rv` claim을 넣고, `McpJwtAuthenticate`에서 해당 요청만 심사 DB 사용자로 복원한다.
- 일반 토큰은 기본 `DB_*` 연결을 사용하며, 요청 전체의 기본 DB 연결을 변경하지 않는다.
- 심사 DB 연결은 `MCP_REVIEW_DB_HOST`, `MCP_REVIEW_DB_PORT`, `MCP_REVIEW_DB_DATABASE`, `MCP_REVIEW_DB_USERNAME`, `MCP_REVIEW_DB_PASSWORD`로 관리한다.
- 심사 DB는 운영 데이터와 분리된 별도 환경으로 구성한다. 개사전 관리 Tool의 등록·수정·삭제를 심사계정에서도 수행하므로 심사 DB 사용자에게 해당 DB의 전체 권한이 필요할 수 있다. 실제 비밀번호와 운영 계정 정보는 코드·문서·Git에 기록하지 않는다.
- 심사 DB 분기 변경 시 일반 계정과 심사 계정의 OAuth, JWT refresh, MCP Tool 조회를 각각 검증한다.

# 21. MCP 작업 계획

MCP 관련 작업 계획에는 일반 작업 계획 외에 다음 내용을 포함한다.

- 수정 또는 생성할 Tool
- Tool name
- URL / Method
- 필요한 levels
- inputSchema 변경 여부
- Backend 변경 여부
- Database 영향 여부
- 기존 Tool 재사용 가능 여부
- 자연어 요청 예시
- 예상 Tool 요청 JSON
- 테스트 방법

신규 Tool이라면 기존 유사 Tool과 어떤 부분을 재사용하는지도 설명한다.


# 22. MCP 테스트

MCP Tool 변경 후 가능한 범위에서 다음을 검증한다.

1. Tool 정의 JSON 유효성
2. inputSchema 유효성
3. Route 연결
4. 인증 및 levels
5. Validation
6. Controller / Service / Repository 연결
7. 검색 조건
8. 정렬
9. 페이지네이션
10. Response 구조
11. 자연어 요청에 대응하는 Tool 입력 예시

12. 변경 Tool의 권한 거부·필수값 누락·중복·부분 실패·트랜잭션 Rollback·작업 이력
13. MCP 전용 로그와 기능 Service 로그의 기록 여부
14. 심사 DB와 일반 DB의 인증·Tool 조회 분리

Schema만 수정하고 실제 Backend 동작과 맞는지 확인하지 않은 상태로 완료 처리하지 않는다.


# 23. 금지 사항

다음 행동을 하지 않는다.

- 기존 MCP 구조를 확인하지 않고 신규 Tool 생성
- 실제 DB 컬럼을 확인하지 않고 Schema 필드 생성
- Backend에서 지원하지 않는 검색 연산자 노출
- 사용자 입력을 그대로 SQL 컬럼이나 정렬 기준으로 사용
- 실제 허용값을 확인하지 않은 enum 작성
- 기존 Tool과 동일한 기능의 Tool 중복 생성
- 필요 이상으로 거대한 inputSchema 작성
- MCP와 일반 웹 API 구조가 같다고 가정
- 기존 인증/권한 구조를 무시한 levels 설정
- Schema 변경 후 Backend 정합성 확인 생략


# 24. 핵심 원칙

MCP 작업은 다음 순서를 따른다.

**기존 Tool 확인 → 관련 규칙 확인 → Backend/DB 확인 → Schema 설계 → 작업 계획 → 승인 → 구현 → MCP 테스트**

Tool 정의는 GPT가 이해하기 쉬워야 하지만,
항상 실제 TH-STUDY Backend 구현과 일치해야 한다.
