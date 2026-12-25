# 티에이치 스터디 - 개발자성장플랫폼

Laravel 기반 개인 개발 플랫폼입니다.  
기록, 운영, 커뮤니케이션 기능을 하나로 묶어 성장 과정을 서비스 형태로 관리합니다.

이 문서는 기능이 커져도 빠르게 구조를 파악할 수 있도록 **핵심 정책과 동작 원리만** 정리합니다.

## 1. 핵심 기능

- 회원가입, 로그인/로그아웃, 이메일 인증
- 비밀번호 찾기(메일 링크), 비밀번호 변경(요청/완료)
- 사용자 계정 관리(내 정보 수정, 탈퇴)
- 공지 게시판(사용자 조회, 관리자 CRUD/공개여부 관리)
- 문의 게시판(사용자 등록/조회, 관리자 상태 관리)
- 비로그인 게스트 문의 접수 및 관리자 처리
- 댓글(일반 게시글 및 운영 답변 흐름)
- 카카오 애드핏 광고 컴포넌트 운영(PC/모바일/슬림/정사각형 분리)
- 메일 발송/수신 로그, 로그인 로그, 게시글 히스토리 로그
- 내부 유입 로그, 전환 로그, 일별 페이지 통계 집계

### 브랜드 슬로건

- 나를 뛰어넘는 개발자
- 나를 뛰어넘는 성장하는 개발자
- 개발을 넘어 브랜드 기획, 디자인, 광고, 애드센스까지 확장하는 개발자

### `home.blade.php` / `intro.blade.php` 역할

- `resources/views/home.blade.php`: 대외 첫인상 랜딩 페이지
- `resources/views/intro.blade.php`: 브랜드 철학과 경험을 서사형으로 전달하는 소개 페이지
- 운영 기준: `home`은 빠른 이해, `intro`는 깊은 공감과 신뢰 형성에 초점

## 2. 기술 스택

- Backend: PHP 8.2, Laravel 12
- API 문서: L5-Swagger 11 + swagger-php(OpenAPI 3.0 속성 기반)
- DB: MySQL, MongoDB(비정형 데이터 학습/정리용)
- Frontend: Blade, Bootstrap 5, jQuery
- Date UI: Flatpickr
- Queue: Database queue
- Realtime(실험): Pusher + Laravel Echo
- Infra: Ubuntu(Nginx + PHP-FPM) self-hosted deploy
- Domain/DNS: Gabia 등록 + Cloudflare 네임서버/DNS/Email Routing
- Study: Python 3, venv, FastAPI, Uvicorn
- MongoDB: 로컬 Windows/macOS + 운영 Ubuntu 22.04 기준으로 문서화하며, macOS는 Homebrew 기반 설치/서비스 관리와 8.3.x 패치 버전 차이를 함께 정리
- MongoDB Use: TH-STUDY에서는 접근 로그, 봇 로그, AI 관련 데이터, 채팅형 데이터처럼 비정형 데이터와 Raw 데이터 정리 용도로 확장 예정

### 유입/전환 분석 구성

- Raw Log: `access_logs`, `bot_access_logs`, `conversion_logs`
- Aggregate: `daily_page_stats`
- Flow: `TrackAccessLog` -> `TrafficAnalyticsService` -> `TrafficLogRepository` / `TrafficStatRepository`
- Rule: `admin` 계정은 유입/전환 수집 제외
- 구글애널리틱스4 Rule: 구글애널리틱스4는 `ShareGoogleAnalytics` 미들웨어에서 제어하며, `GET` 요청 + 허용 경로(`config/analytics.php`) + 제외 대상이 아닌 접근에만 스크립트를 삽입
- 구글애널리틱스4 Skip: `TrafficTrackingGuard` 기준으로 `admin` 계정과 `config('traffic.access_log_excluded_ips')`에 등록된 IP는 구글애널리틱스4/트래픽 수집에서 제외
- Retention: 기본 보존 정책은 `access_logs` 30일, `bot_access_logs` 60일, `conversion_logs` 90일입니다. 다만 본격적인 트래픽이 쌓이기 전까지는 분석 데이터 확보를 우선해 `access_logs`, `bot_access_logs`, `conversion_logs` 모두 1000일 기준으로 길게 보관하고, 상황에 따라서는 삭제 주기를 더 늦추거나 아예 삭제하지 않을 수도 있습니다.
- Config: `.env`에서 `GA4_ENABLED`, `GA4_MEASUREMENT_ID`를 사용하고, 허용 페이지 목록은 `config/analytics.php`의 `allowed_paths`로 관리

## 2.1 FastAPI 학습 메모

FastAPI는 Python 기반 API 개발 흐름을 익히기 위한 별도 학습 주제로 정리합니다.

학습 방향:

- PHP/Laravel 외에 Python 기반 API 프레임워크 흐름을 익히기 위한 확장 학습
- API 서버를 Python 생태계로 다뤄 보면서 향후 인공지능, AI, 데이터 처리 학습으로 이어질 수 있는 기반 확보
- FastAPI의 빠른 개발 속도와 자동 문서화 기능을 통해 API 구조를 직관적으로 이해하는 데 초점

핵심 기준:

- `python3`
- `python3 -m pip`
- `venv`

FastAPI 장점:

- 타입 힌트 기반으로 API 구조를 명확하게 작성 가능
- Swagger UI가 자동 연동되어 문서와 테스트 화면을 바로 확인 가능
- Python 생태계와 연결이 쉬워 AI/ML 확장 학습 방향과도 자연스럽게 이어짐

### 로컬 설치 흐름

```bash
brew install python
python3 --version
```

프로젝트 생성:

```bash
mkdir fastapi-study
cd fastapi-study
```

가상환경:

```bash
python3 -m venv .venv
source .venv/bin/activate
```

패키지 설치:

```bash
python3 -m pip --version
python3 -m pip install fastapi uvicorn
python3 -m pip show fastapi
```

빠른 시작 전체 흐름:

```bash
mkdir fastapi-study
cd fastapi-study
python3 -m venv .venv
source .venv/bin/activate
python3 -m pip install fastapi uvicorn
```

### 기본 소스

`main.py`

```python
from fastapi import FastAPI

app = FastAPI()

@app.get("/")
def home():
    return {"message": "hello world"}
```

### 로컬 실행

```bash
uvicorn main:app --reload
```

확인 주소:

- `http://127.0.0.1:8000`
- `http://127.0.0.1:8000/docs`

문서 확인:

- `http://127.0.0.1:8000/docs` 는 FastAPI가 기본 제공하는 Swagger UI 문서 화면
- 라우트를 추가하면 문서와 테스트 화면이 함께 자동 반영됨
- 학습 초기에는 브라우저에서 바로 요청을 보내 보면서 API 응답 구조를 확인하기 좋음

정리 원칙:

- 설치와 실행은 로컬 기준으로만 정리합니다.
- 운영 배포, 시스템 서비스 등록, DNS, 프록시 같은 민감한 운영 정보는 이 FastAPI 학습 메모 범위에 포함하지 않습니다.

## 2.2 라라벨 스웨거(OpenAPI) API 문서

Laravel API도 OpenAPI 3.0 속성 기반으로 문서화했습니다. `darkaonline/l5-swagger`를 사용하며, 컨트롤러와 전역 명세 클래스에 작성한 속성으로 Swagger UI와 JSON 명세를 생성합니다.

- Swagger UI: `http://127.0.0.1:8000/api/documentation`
- OpenAPI JSON: `http://127.0.0.1:8000/docs`
- 테스트 API: `GET http://127.0.0.1:8000/api/swagger-test`
- 전역 명세: `app/OpenApi/OpenApiSpec.php`
- 엔드포인트 명세 예시: `app/Http/Controllers/Api/SwaggerTestController.php`

### 설정 및 접근 정책

로컬에서는 문서 확인 편의를 위해 자동 생성을 켜고, 운영에서는 기본적으로 Swagger를 비활성화합니다.

```env
# local
L5_SWAGGER_ENABLED=true
L5_SWAGGER_GENERATE_ALWAYS=true

# production
L5_SWAGGER_ENABLED=false
L5_SWAGGER_GENERATE_ALWAYS=false
```

Swagger 관련 경로는 `web` 미들웨어와 `swagger.enabled` 별칭을 공통 적용합니다. 이 별칭은 `app/Http/Middleware/SwaggerEnabled.php`에서 다음 순서로 접근을 제한합니다.

1. `L5_SWAGGER_ENABLED=false`이면 404
2. 비로그인 사용자는 401
3. `users.level`이 `admin`이 아니면 403
4. 활성화된 관리자만 Swagger UI, JSON 명세, 에셋에 접근

운영 환경에서는 Nginx Basic Auth를 추가로 적용해 `/api/documentation`, `/docs` 경로를 웹 서버 단계에서도 보호합니다. 즉, **Basic Auth → Laravel Swagger 권한 검사 → Swagger UI** 순서로 접근을 통제합니다.

### 명세 생성 및 JWT 확인

API 속성을 추가하거나 수정한 뒤 캐시를 비우고 명세를 다시 생성합니다.

```bash
php artisan optimize:clear
php artisan l5-swagger:generate
```

생성된 명세는 `storage/api-docs/api-docs.json`에 저장됩니다. `swagger-test`에는 `bearerAuth` 보안 정의를 연결해 Swagger UI의 자물쇠·Authorize 버튼·Bearer Token 전달을 확인할 수 있으며, 실제 API 인증은 JWT 미들웨어가 수행합니다.

운영에서 명세를 갱신할 때는 생성 후 설정과 라우트 캐시를 다시 만듭니다.

```bash
php artisan optimize:clear
php artisan l5-swagger:generate
php artisan config:cache
php artisan route:cache
```

태그 설명 중복은 `config/l5-swagger.php`의 `default_processors_configuration.augmentTags.withDescription=false` 설정으로 방지합니다.

#### MCP API Swagger 적용 완료

MCP의 개별 조회 도구 10종은 컨트롤러 OpenAPI 속성으로 문서화해 Swagger UI에서 요청·응답 예시와 JWT Bearer 인증을 함께 확인할 수 있습니다.

- 노트 조회: `note-groups`, `note-categories`, `note-topics`, `notes`, `note-tags`
- 관리자 조회: `users`, `access-logs`, `bot-access-logs`, `conversion-logs`, `daily-page-stat-logs`
- 모든 개별 도구는 `POST /api/mcp/tools/*` 경로와 `bearerAuth` 보안 정의를 사용
- 검색 조건, 페이지네이션, 성공 응답 및 `401`·`422` 응답을 명세에 포함

명세 변경 후 `php artisan l5-swagger:generate`로 `storage/api-docs/api-docs.json`을 다시 생성합니다. 로그인·토큰 갱신·로그아웃 등 MCP 인증 API와 일반 서비스 API는 이후 문서화 범위로 관리합니다.

### 프론트 라이브러리 구성(`app.blade.php` 기준)

로딩 기준 파일:
- `resources/views/layouts/app.blade.php`
- `resources/views/partials/head-styles.blade.php`
- `resources/views/partials/head-scripts.blade.php`

사용 중인 라이브러리:
- UI Framework: Bootstrap 5 (`public/css/bootstrap.min.css`, `public/js/bootstrap.bundle.min.js`)
- DOM/이벤트: jQuery 3.7.1 (`public/js/jquery-3.7.1.min.js`)
- Date Picker: Flatpickr (CDN)
- Icon: Bootstrap Icons (CDN)
- Tech Icon: Devicon (CDN)

외부 에셋/아이콘 출처:
- Unsplash: `https://unsplash.com/ko`
- Devicon: `https://devicon.dev/`

### 카카오 애드핏 운영 메모

- 광고 단위 설정은 `config/adfit.php`에서 관리하며, 현재 `pc.rectangle`, `pc.slim`, `mobile.rectangle`, `mobile.slim`, `common.square`를 분리해 사용합니다.
- 공통 광고 마크업은 `resources/views/components/adfit.blade.php`의 `<x-adfit>` 컴포넌트로 통일했습니다.
- 카카오 스크립트는 페이지별 중복 삽입 대신 `resources/views/partials/head-scripts.blade.php`에서 전역 로드합니다.
- 적용 위치는 블로그 목록/상세, 메인, 소개, 공지 목록/상세, 포트폴리오입니다.
- 구현/운영 문서는 `document/카카왜드핏 적용방법.md`에 정리했습니다.

### Google AdSense 운영 메모

- Offerwall은 `googlefc.controlledMessagingFunction`으로 제어하며, 최고관리자와 `config/traffic.php` 지정 IP에서는 `MessageTypeEnum.OFFERWALL`만 제외하고 일반 AdSense 광고는 유지합니다. 관련 구현은 `OfferwallGuard`, `ShareOfferwallSettings`, `layouts/app.blade.php`입니다.

- AdSense 공통 로더는 `resources/views/layouts/app.blade.php`에서 환경 설정값(`ADSENSE_ID`)이 있을 때만 한 번 로드합니다.
- AdSense 발급자 ID는 `config/services.php`의 `ADSENSE_ID`로, 광고 단위는 `config/adsense.php`의 `units`에서 AdSense 화면의 이름을 키로 관리합니다. 수동 광고는 Controller가 해당 키의 최종 값을 전달해 `resources/views/components/adsense.blade.php`의 `<x-adsense>`로 출력합니다. 디스플레이 광고는 `ad-slot`과 `format`을 사용하며, 인아티클·인피드·멀티플렉스 광고는 AdSense에서 발급한 `data-ad-layout`, `data-ad-layout-key` 등 추가 속성을 함께 전달합니다.
- 공지 상세는 작성자 아래에 `common_top_display` 디스플레이, 기존 AdFit 아래에 `common_content_in_article` 인아티클, 목록 버튼 위에 `common_bottom_multiplex` 멀티플렉스를 출력합니다. 멀티플렉스 뒤의 safe-area 포함 여백으로 하단 앵커가 떠도 마지막 광고를 앵커 위로 스크롤해 볼 수 있게 하며, 앵커 자체의 위치와 노출은 AdSense Auto ads 설정에서 관리합니다.
- 블로그 목록의 상세 모달은 제목·작성일 아래, 본문 위에 `note_modal_top_display` 디스플레이 슬롯을 둡니다. 본문과 관련 글 사이에는 관련 글이 있을 때만 `note_modal_related_in_article` 인아티클 슬롯을 노출하고, 해시태그 바로 아래에는 `note_modal_tags_multiplex` 멀티플렉스 슬롯을 둡니다. 해시태그 아래 슬롯 뒤에는 모달 내부 스크롤 여유를 두어 Auto ads 앵커가 하단에 떠도 광고 전체를 앵커 위로 스크롤해 볼 수 있게 합니다. 앵커의 노출·위치는 사이트 코드가 아닌 AdSense Auto ads 설정에서 관리합니다. 애드센스 전용 래퍼와 `<ins>`에 `width: 100%`를 적용해 flex 레이아웃에서 폭 0으로 축소되지 않게 하고, 커스텀 모달이 열린 뒤 `public/js/blog.js`가 실제 폭을 확인해 0보다 클 때만 한 번 초기화합니다. 광고가 보이지 않으면 콘솔의 `[AdSense][Note Modal]` 로그에서 `offsetWidth`, `offsetHeight`, `data-ad-status`, `data-adsbygoogle-status`로 렌더링·미배정·미초기화 상태를 구분합니다.
- 블로그 목록의 더보기는 사용자 클릭으로 새 글 10건을 받은 경우에만 `blog_load_more_display` 디스플레이 슬롯을 새 묶음의 4~7번째 글 제목 바로 위에 1개 삽입합니다. 기존 슬롯은 갱신하지 않고, 새 `<ins>`가 실제 폭을 확보한 뒤 한 번만 초기화합니다.
- 이 모달의 디스플레이 슬롯은 화면 폭별 가로형 크기를 사용합니다: 모바일은 가용 폭·100px 높이, 500px 이상은 468×60px, 800px 이상은 728×90px입니다. 자동 포맷 속성은 사용하지 않습니다.
- Google이 생성한 iframe, 광고 DOM, 닫기·접기 UI는 사이트 CSS/JavaScript로 수정하지 않습니다.
- iOS Safari/PWA의 광고 레이아웃 점검은 `agent_rules/adsense.md`의 safe-area·viewport·fixed UI 기준을 따릅니다.
- `/portfolio`의 상세 정보는 자동 in-page 광고가 표 셀 레이아웃을 밀어내는 문제를 줄이기 위해 `table` 대신 `dl/dt/dd` 정보 목록으로 구성합니다.
- AdSense 콘솔의 `Excluded areas`는 미리보기에서 Google이 제시한 광고 후보 영역만 제외할 수 있으며, 임의의 표·콘텐츠 블록을 직접 선택하는 기능은 아닙니다.
- 자동광고 위치를 완전히 통제해야 하는 화면은 AdSense 콘솔 `Page exclusions`에 해당 URL을 등록합니다. 앵커/전면광고의 위치와 빈도도 AdSense 콘솔에서 조정합니다.

## 2.2 MCP 연동 메모

심사 DB 분기: 이메일이 `openai`로 시작하거나 `MCP_REVIEW_EMAILS`에 등록된 계정은 OAuth/JWT 로그인 시 `mcp_review` 연결에서 인증하며, 토큰에 `rv` claim을 포함합니다. `McpJwtAuthenticate`는 이 claim이 있는 요청을 심사 DB 사용자로 복원하고, MCP 요청 실행 범위의 기본 DB 연결도 `mcp_review`로 전환합니다. 따라서 Eloquent 모델과 `DB` Facade를 사용하는 모든 MCP Tool이 심사 DB를 조회합니다. 일반 토큰은 기존 기본 DB를 사용합니다. 연결값은 `MCP_REVIEW_DB_HOST`, `MCP_REVIEW_DB_PORT`, `MCP_REVIEW_DB_DATABASE`, `MCP_REVIEW_DB_USERNAME`, `MCP_REVIEW_DB_PASSWORD`로 관리하며 비밀번호는 저장소에 기록하지 않습니다.

서버 설정은 `.env`의 `MCP_REVIEW_DB_*`와 `MCP_REVIEW_EMAILS`만 관리하며, 심사 DB는 운영 데이터와 분리된 별도 DB로 구성합니다. 개사전 Tool의 등록·수정·삭제를 심사계정에서도 수행하므로 심사 DB 사용자에도 해당 DB의 전체 권한이 필요합니다.

TH-Study 안에 ChatGPT/Codex 같은 클라이언트가 붙을 수 있도록 MCP(Model Context Protocol)용 인증 흐름과 툴 호출 구조를 별도로 정리했습니다.

개사전 MCP는 하나의 `action` 필드로 작업을 구분하지 않고 Tool 이름을 기능별로 분리합니다. `dog_dictionary_search`, `dog_dictionary_get`, `dog_dictionary_create`, `dog_dictionary_bulk_create`, `dog_dictionary_update`, `dog_dictionary_delete`, `dog_dictionary_note_link`, `dog_dictionary_note_unlink`, `dog_dictionary_notes_search`, `note_dog_dictionary_search`, `ai_agent_job_history_search`를 `POST /api/mcp`의 `tools/call`에서 호출합니다. 각 Tool은 `levels`와 실제 요청 검증에 따라 접근을 제한하며, 등록·수정·삭제·연결 작업은 `agent_name`과 작업 사유를 포함한 검증·이력 기록을 적용합니다.

### OpenAI MCP 플러그인 ZIP 생성

운영 배포용 ZIP은 현재 서버의 `APP_URL`, MCP OAuth 설정, 심사 테스트 케이스를 바탕으로 생성합니다. OpenAI 등록 패키지의 현재 버전은 `3.0.0`입니다.

```bash
php artisan mcp:plugin-build
```

로컬 HTTP 환경에서만 확인할 때는 `--allow-http`를 사용할 수 있으며, 실제 업로드 전에는 `.env`의 `APP_URL`을 HTTPS 운영 주소로 설정한 뒤 다시 생성합니다. 결과는 `storage/app/openai_plugin/{plugin-name}.zip`이며 `.codex-plugin/plugin.json`, `.mcp.json`, `assets/logo.png`를 포함합니다. 기존 플러그인 앱이 MCP 인증을 관리하는 경우 `.mcp.json`에는 서버 URL만 넣고 `auth` 설정을 중복으로 포함하지 않습니다.

플러그인 메타데이터는 `config/mcp_plugin.php`에서 관리합니다. `name`은 OpenAI에 등록된 Package name인 `th-study`를 유지하고, `display_name`과 `developer`는 사용자에게 표시되는 브랜드명인 `티에이치스터디`를 사용합니다. 표시 이름에 `MCP`를 붙이면 OpenAI 플러그인 심사에서 이름 수정이 요구될 수 있습니다. 필요하면 `MCP_PLUGIN_NAME`, `MCP_PLUGIN_DISPLAY_NAME`, `MCP_PLUGIN_DEVELOPER`, `MCP_PLUGIN_VERSION` 환경변수로 기본값을 덮어쓸 수 있습니다.

로컬 빌드 예:

```bash
php artisan mcp:plugin-build --allow-http
```

OpenAI 업로드용 빌드 전 확인:

```dotenv
APP_URL=https://www.th-study.com
MCP_PLUGIN_NAME=th-study
MCP_PLUGIN_VERSION=3.0.0
MCP_PLUGIN_DISPLAY_NAME=티에이치스터디
MCP_PLUGIN_DEVELOPER=티에이치스터디
```

운영 URL로 설정한 뒤 다음 명령으로 ZIP을 생성합니다.

```bash
php artisan mcp:plugin-build
```

생성된 `storage/app/openai_plugin/th-study.zip`을 OpenAI Plugins 화면에서 기존 `2.0.0` 플러그인의 새 버전으로 업로드합니다. 기존 앱 인증이 설정된 플러그인을 갱신할 때는 ZIP의 `.mcp.json`에 별도 `auth` 덮어쓰기가 없는지 먼저 확인합니다. 업로드 후 포털에 `Version 3.0.0`으로 표시되는지 확인합니다.

구현 목적:

- 기존 웹 서비스 로그인 흐름과 분리된 MCP 전용 인증 경로 제공
- OAuth authorization code + JWT access/refresh token 조합으로 보호 리소스 접근 구성
- 노트/사용자 데이터를 MCP tool 형태로 노출해 AI 클라이언트가 구조적으로 조회 가능하도록 정리
- 공통 설정과 도메인별 파일 목록은 `mcp/tool.json`에서 관리하고, 실제 Tool 정의는 `mcp/tools/*.json`으로 분리

핵심 구성:

- OAuth authorize 화면: `GET /mcp/oauth/authorize`
- OAuth 로그인 처리: `POST /mcp/oauth/login`
- OAuth 토큰 발급: `POST /api/mcp/oauth/token`
- 직접 JWT 로그인: `POST /api/mcp/login`
- JWT refresh: `POST /api/mcp/refresh`
- MCP API 엔드포인트: `GET|POST /api/mcp`
- 개별 툴 엔드포인트:
  - `POST /api/mcp/tools/note-groups`
  - `POST /api/mcp/tools/note-categories`
  - `POST /api/mcp/tools/note-topics`
  - `POST /api/mcp/tools/notes`
  - `POST /api/mcp/tools/note-tags`
  - `POST /api/mcp/tools/users`
  - `POST /api/mcp/tools/access-logs`
  - `POST /api/mcp/tools/bot-access-logs`
  - `POST /api/mcp/tools/conversion-logs`
  - `POST /api/mcp/tools/daily-page-stat-logs`
  - `POST /api/mcp/tools/dog-dictionaries`
  - `POST /api/mcp/tools/dog-dictionaries/store`
  - `POST /api/mcp/tools/dog-dictionaries/bulk-store`
  - `POST /api/mcp/tools/dog-dictionaries/update`
  - `POST /api/mcp/tools/dog-dictionaries/destroy`
  - `POST /api/mcp/tools/dog-dictionaries/link-note`
  - `POST /api/mcp/tools/dog-dictionaries/unlink-note`
  - `POST /api/mcp/tools/dog-dictionaries/history`
  - `POST /api/mcp/tools/dog-dictionaries/notes`
  - `POST /api/mcp/tools/dog-dictionaries/by-note`
- Well-known 메타데이터:
  - `GET /.well-known/oauth-protected-resource`
  - `GET /.well-known/oauth-authorization-server`

인증/보호 구조:

- `config/auth.php`에 `mcp_web`, `mcp_jwt` 가드를 분리해 MCP 인증 흐름을 일반 웹 접근과 분리
- `McpOAuthController`에서 `client_id`, `redirect_uri`, PKCE 파라미터를 검증한 뒤 로그인 화면 제공
- 로그인 성공 시 authorization code를 캐시에 짧은 TTL로 저장하고 redirect URI로 반환
- 토큰 교환 시 `authorization_code` 또는 `refresh_token` grant를 처리해 JWT access token / refresh token 발급
- `McpJwtAuthenticate` 미들웨어에서 Bearer 토큰 존재 여부, `token_type=access`, 이메일 인증 완료 여부와 API 접근 승인 상태를 먼저 검증
- 사용자별 API 접근은 `users.api_access_status`가 `approved`인 경우에만 허용하며, 승인 시각은 `api_access_approved_datetime`에 기록
- MCP 로그인 및 데이터 조회는 `canAccessMcp()` 기준으로 통과시키며, 이메일 인증을 완료하고 API 접근 승인을 받은 사용자만 진행 가능. 실제 조회/실행 가능한 tool 범위는 로그인 계정의 `user.level`과 tool 정의의 `levels` 값으로 한 번 더 구분
- 인증 실패 시 `WWW-Authenticate` 헤더에 protected resource metadata 경로를 포함해 MCP 클라이언트가 재인증 흐름을 찾을 수 있도록 처리

툴 처리 방식:

- `McpApiController`는 `initialize`, `tools/list`, `tools/call` 메서드를 JSON-RPC 형식으로 처리
- `tools/list`와 `tools/call`은 `ToolRunner`의 통합 로더를 사용하며, 각 tool은 `levels` 필드로 허용 계정 레벨을 명시
- `ToolRunner`는 tool 이름으로 정의를 찾은 뒤 로그인 계정의 `user.level`이 `levels`에 포함되는지 확인하고, 허용된 경우에만 내부 서브 요청으로 실제 Laravel 라우트에 전달
- 이 구조 덕분에 MCP 진입점과 실제 비즈니스 로직을 분리하면서도 기존 컨트롤러/서비스 계층을 재사용 가능

현재 연결된 MCP tool:

- `note_group_search`
  - 허용 레벨: `normal`, `admin`
  - 노트 그룹 코드/이름 기준 조회
- `note_category_search`
  - 허용 레벨: `normal`, `admin`
  - 그룹 기준 카테고리 목록 조회
- `note_topic_search`
  - 허용 레벨: `normal`, `admin`
  - 그룹 + 카테고리 기준 주제 조회
- `note_search`
  - 허용 레벨: `normal`, `admin`
  - 노트 IDX, 제목, 그룹, 카테고리, 주제 기준 조회
  - 응답에 연결 작업에 사용할 `note_idx`와 노트 상세 정보를 포함
- `note_tag_search`
  - 허용 레벨: `normal`, `admin`
  - 해시태그와 노트 분류 조건 기준 조회
- `user_search`
  - 허용 레벨: `admin`
  - 사용자 IDX, 이름, 닉네임, 성별, 등급 등 관리자 전용 조회
- `access_log_search`
  - 허용 레벨: `admin`
  - 사람 유입 로그를 접근일자/기간, 접속기기, 노트 분류, 로그인 사용자 기준으로 조회
- `bot_access_log_search`
  - 허용 레벨: `admin`
  - 봇 유입 로그를 접근일자/기간, 봇 이름, 노트 분류 기준으로 조회
- `conversion_log_search`
  - 허용 레벨: `admin`
  - 전환 로그를 전환일자/기간, 접속기기, 노트 분류, 전환유형 기준으로 조회
- `daily_page_stat_search`
  - 허용 레벨: `admin`
  - 일별 유입/전환 통계를 날짜 범위와 노트 분류 기준으로 조회
- `dog_dictionary_search`
  - 허용 레벨: `normal`, `admin`
  - 개사전 명칭·실제 의미·분류 검색
- `dog_dictionary_get`
  - 허용 레벨: `normal`, `admin`
  - 개사전 IDX 기준 단건 조회
- `dog_dictionary_create`, `dog_dictionary_bulk_create`
  - 허용 레벨: `normal`, `admin`
  - 개사전 단건·다건 등록 및 동일 용어의 복수 의미 지원
- `dog_dictionary_update`, `dog_dictionary_delete`
  - 허용 레벨: `normal`, `admin`
  - 개사전 수정 및 Soft Delete
- `dog_dictionary_note_link`, `dog_dictionary_note_unlink`
  - 허용 레벨: `normal`, `admin`
  - 개사전과 Note의 연결·연결 해제
- `dog_dictionary_notes_search`, `note_dog_dictionary_search`
  - 허용 레벨: `normal`, `admin`
  - 개사전 또는 Note 기준 연결 관계 조회
- `ai_agent_job_history_search`
  - 허용 레벨: `normal`, `admin`
  - 개사전 관련 AI 작업 이력 조회

공통 포인트:

- 공통 설정과 파일 목록은 `mcp/tool.json`, 개별 tool 정의는 `mcp/tools/notes.json`, `mcp/tools/users.json`, `mcp/tools/traffic.json`, `mcp/tools/dog_dictionary.json`에서 관리
- 노트 계열 tool은 공통 pagination 응답(`current_page`, `per_page`, `total`, `last_page`, `has_more`, `next_page`)을 사용
- 트래픽 분석 tool인 `access_log_search`, `bot_access_log_search`, `conversion_log_search`, `daily_page_stat_search`는 모두 관리자 전용으로 분리하고, 사람 유입/봇 유입/전환 로그/일별 집계를 각각 조회할 수 있게 구성
- 실제 실행은 각 MCP 전용 컨트롤러와 `app/Services/Mcp/Tools/*Service.php` 계층으로 분리해 기존 Laravel 구조 안에서 재사용

운영 포인트:

- MCP 관련 로그는 별도 `mcp` 로그 채널로 분리
- OAuth client 정보와 code TTL은 `config/mcp.php` + `.env`에서 관리
- MCP 툴을 늘릴 때는 해당 도메인 파일에 정의를 추가하고 `levels`까지 선언하며, 새 도메인은 `mcp/tool.json`의 `tool_files`에 등록
- 현재 MCP는 노트·사용자·트래픽 조회와 개사전 관리·Note 관계·AI 작업 이력까지 총 21개 tool로 구성되어 있으며, 같은 방식으로 다른 내부 데이터 도구도 계속 추가할 수 있게 설계

OpenAI Apps 심사 반영 핵심:

- 등록 방식은 OAuth `Pre-defined` 기준이며 client id는 `thstudy-chatgpt`
- MCP 서버 URL은 `https://www.th-study.com/api/mcp`, OAuth authorize URL은 `https://www.th-study.com/mcp/oauth/authorize`, token URL은 `https://www.th-study.com/api/mcp/oauth/token`
- 조회 MCP tool은 `readOnlyHint=true`, `openWorldHint=false`, `destructiveHint=false`를 사용하고, 개사전 등록·복구·수정·삭제·연결 해제처럼 데이터를 변경하는 tool은 `readOnlyHint=false`로 구분합니다. 기존 데이터 복구·덮어쓰기·수정·삭제가 가능한 변경 tool은 `destructiveHint=true`로 표시해 `tools/list` 응답에도 동일하게 반영합니다.
- `/.well-known/openai-apps-challenge` 경로로 도메인 인증을 마쳤고, OpenAI Apps MCP 심사를 통과해 ChatGPT 쪽에 반영 완료
- 현재 반영 버전은 `v1.0.0`
- 심사용 계정은 이메일 인증이 완료된 read-only `normal` 계정으로 분리했고, 날씨/계산/일반 대화처럼 무관한 요청에는 MCP tool을 호출하지 않는 네거티브 테스트도 정리
## 3. 디렉터리 빠른 가이드

```text
app/
  Console/                    # 스케줄/통계 집계 Artisan 커맨드
  Events/Listeners/           # 로그인·메일·게시글·노트·푸시 이력 이벤트 처리
  Http/
    Controllers/              # 웹, 관리자, MCP, 툴 엔드포인트 진입점
    Middleware/               # 인증, 권한, 이메일검증, 접근추적, MCP JWT 등 요청 정책
    Requests/                 # 화면/관리자/MCP/API 입력 검증(FormRequest)
    Resources/Mcp/Tools/      # MCP 응답 리소스 포맷
  Jobs/                       # 메일/웹푸시 비동기 작업
  Mail/                       # 서비스 메일 클래스
  Models/                     # 사용자, 게시글, 문의, 노트, 푸시, 트래픽 로그 모델
  Policies/                   # User/Post/Comment/Note 권한 판단
  Providers/                  # Auth, Event, ViewComposer, Pagination 등 서비스 등록
  Repositories/               # DB 조회/저장 캡슐화
  Services/
    Mcp/Tools/                # MCP tool 실행용 서비스
                              # 일반 서비스는 회원, 게시판, 문의, 노트, 푸시, 트래픽 처리
  Support/                    # IP 추출, 에디터 콘텐츠 정리, 트래픽 추적 보조 유틸

routes/
  web.php                     # 홈/정적 페이지
  auth.php                    # 회원가입, 비밀번호 재설정, 인증 흐름
  login.php                   # 로그인 사용자 전용 영역
  user.php                    # 공개 게시판, 문의, 댓글, 게스트 글
  admin.php                   # 관리자 화면
  content.php                 # 블로그·공지·문서·사진·영상·지도 등 콘텐츠 라우트
  mcp.php / api/mcp.php       # MCP OAuth, JWT, JSON-RPC, 개별 tool 라우트
  api.php                     # 일반 API 엔드포인트
  dev.php                     # 로컬 전용 테스트 라우트
  console.php / channels.php  # 콘솔 스케줄, 브로드캐스트 채널

resources/
  views/
    layouts/                  # 공통 레이아웃 및 헤더/푸터
    partials/                 # head script/style, PWA 팝업 등 공통 조각
    users/                    # 회원/인증 화면
    blogs/, notice/, documents/
                              # 노트 기반 콘텐츠 화면
    inquiries/, comments/     # 문의/댓글 화면
    admins/                   # 관리자 화면
    emails/                   # 메일 템플릿
    mcp/                      # MCP 로그인 화면
  js/                         # Vite 진입 스크립트
  css/                        # Vite 스타일 진입점

public/
  js/, css/                   # 실제 사용 중인 프론트 스크립트/스타일
  js/intro/, css/intro/       # 홈/소개/포트폴리오 전용 리소스
  images/                     # OG, 파비콘, 소개, 기본 이미지
  service-worker.js           # PWA 서비스워커
  site.webmanifest            # PWA 메타데이터

database/
  migrations/                 # 스키마 변경 이력
  seeders/                    # 기본 계정, 노트 마스터 데이터 시딩

config/                       # 인증, 게시판, 노트, MCP, 트래픽, 푸시 등 설정
mcp/tool.json                 # MCP 공통 설정 및 도메인 파일 목록
mcp/tools/                    # 도메인별 MCP tool 정의
AGENTS.md                     # 에이전트 공통 작업 절차 및 적용 규칙 안내
agent_rules/                  # 작업 영역별 프로젝트 규칙 문서
document/                     # 운영/업그레이드 메모
tests/                        # Feature / Unit 테스트
docker/                       # PHP, Nginx 개발용 Docker 설정
```

## 4. 요청 처리 원리

기본 흐름은 아래와 같습니다.

1. `Route`가 URL을 컨트롤러로 연결
2. `FormRequest`가 입력 검증
3. `Controller`가 `Service` 호출
4. `Service`가 도메인 규칙 처리
5. `Repository`가 DB 조회/저장 수행
6. 결과를 Blade 또는 JSON으로 응답

핵심 원칙:

- Controller는 얇게 유지
- 도메인 규칙은 Service에 집중
- DB 쿼리는 Repository에 분리

## 5. 라우팅/접근 정책

- 공통 웹: `routes/web.php`
- 인증: `routes/auth.php`
- 로그인 사용자: `routes/login.php`
- 관리자: `routes/admin.php`
- 공개 게시판/게스트문의: `routes/user.php`
- 로컬 개발 테스트: `routes/dev.php` (`local.only` 미들웨어)

관리자 라우트는 `auth + email.verified + level:admin` 정책으로 보호됩니다.

## 6. 게시판 타입 정책

게시판 타입 정책은 `config/board.php`로 중앙 관리합니다.

- `post_type`: 전체 게시판 타입 정의
- `post_type_for_route`: 사용자 URL 노출 대상 타입
- `post_type_excluded`: 권한/정책 제외 타입
- `post_use_flag`: 공개(1)/비공개(0) 라벨
- `status`: 문의 처리 상태(`wait`, `in_progress`, `on_hold`, `completed`)

운영 관점:

- 타입을 추가/변경할 때 `config/board.php`를 기준으로 라우트/뷰/권한을 함께 맞춥니다.
- 관리자에서 게시글 공개 여부(`use_flag`)를 제어합니다.

## 7. 미들웨어/권한 정책

### 미들웨어

- `auth`: 로그인 사용자만 접근
- `email.verified`: 이메일 인증 완료 사용자만 접근
- `level:admin`: 관리자 권한 체크
- `note.slug`: 콘텐츠 slug 유효성 체크
- `local.only`: 로컬 환경/허용 IP에서만 접근
- `ForcePasswordChange`: 비밀번호 변경 강제 대상 유저 제어
- `CheckSessionVersion`: 개인정보 변경 후 세션 불일치 시 재로그인 강제

### Policy

- `UserPolicy`: 사용자 탈퇴 권한
- `PostPolicy`: 게시글 수정/삭제/공개여부 변경 권한
- `CommentPolicy`: 댓글 생성/수정/삭제 권한

핵심 원칙:

- 미들웨어는 "입구 보안"
- Policy는 "행동 권한"

### 실클라이언트 IP 저장 정책

Cloudflare/Nginx 같은 프록시 환경에서도 DB에 실제 사용자 IP가 저장되도록 아래 기준을 적용합니다.

- 공통 추출기: `app/Support/RequestIp.php`
- 추출 우선순위: `CF-Connecting-IP` -> `X-Forwarded-For`(첫 IP) -> `X-Real-IP` -> `request()->ip()`
- 적용 범위(핵심):
  - 로그인: `app/Http/Controllers/LoginController.php`
  - 게시판/문의 히스토리: `app/Http/Controllers/PostController.php`, `app/Http/Controllers/InquiryController.php`
  - 관리자 게시판/문의: `app/Http/Controllers/Admins/PostController.php`, `app/Http/Controllers/Admins/InquiryController.php`
  - 게시판/문의 서비스 로그: `app/Services/PostService.php`, `app/Services/InquiryService.php`
- 프록시 신뢰 설정: `app/Http/Middleware/TrustProxies.php`에서 `protected $proxies = '*';`
- 운영 주의: 외부 프록시를 직접 노출하지 않고, 신뢰 가능한 프록시 계층 뒤에서만 운영합니다.

### 슈퍼어드민 시더 정책

- 기준 파일: `database/seeders/DatabaseSeeder.php`
- 운영(`production`)에서는 `AutoSuperAdminSeeder`를 실행해 슈퍼어드민 계정을 보정합니다.
- 개발/로컬에서는 `EnvSuperAdminSeeder`를 실행해 `.env` 기준으로 슈퍼어드민 계정을 보정합니다.
- 두 시더 모두 이메일 기준 `firstOrNew` 패턴으로 동작해, 같은 계정을 중복 생성하지 않고 갱신합니다.
- 비밀번호/토큰/실계정 값은 문서나 저장소에 기록하지 않고 환경변수로만 관리합니다.

## 8. 메일 시스템

### 8.1 공통 발송 파이프라인

1. 컨트롤러/서비스에서 `SendMailJob` 실행
2. 큐 워커가 메일 발송 수행
3. 발송 직후 `MailSentEvent` 발생
4. `WriteMailLogEventListener`가 `mail_logs` 기록
5. 일부 기능은 메일 링크 진입 시 수신 시각/IP를 업데이트

### 8.2 메일 템플릿 구성

템플릿 경로: `resources/views/emails`

- `verify_code.blade.php`: 회원가입 이메일 인증
- `reset_password.blade.php`: 비밀번호 재설정 링크
- `password_change_request.blade.php`: 비밀번호 변경 요청 안내
- `password_change_complete.blade.php`: 비밀번호 변경 완료 안내
- `withdrawal_notice.blade.php`: 회원탈퇴 완료 안내
- `inquiry_created.blade.php`: 문의 등록 알림(관리자)
- `inquiry_answered.blade.php`: 문의 답변 알림(작성자)

### 8.3 메일 발송 시나리오

- 회원가입 후 이메일 인증 메일 발송
- 계정찾기(비밀번호 찾기) 요청 시 재설정 메일 발송
- 비밀번호 변경 요청/완료 시 안내 메일 발송
- 회원탈퇴 완료 시 안내 메일 발송
- 문의 등록 시 관리자 알림 메일 발송
- 댓글(답변) 등록 시 작성자 알림 메일 발송

### 8.4 메일 로그 정책

`mail_logs`에 아래 정보를 기록합니다.

- 메일 종류(`kind`)
- 수신 이메일(`email`)
- 토큰(`token`, 필요 시)
- 발송 시각(`send_datetime`)
- 수신 확인 시각/아이피(`receive_datetime`, `receive_ip`)

운영자는 발송 이력과 링크 도달 이력을 분리해서 추적할 수 있습니다.

### 8.4.1 도메인 메일 주소 / Cloudflare Email Routing

도메인 메일 주소는 "실제 기업 메일 서버 운영"이 아니라, Cloudflare Email Routing 기반 전달 주소로 사용합니다.

1. 도메인/DNS 구조
- 도메인 등록기관은 가비아를 사용합니다.
- 권한 네임서버는 Cloudflare로 위임합니다.
- 현재 기준 네임서버는 `earl.ns.cloudflare.com`, `maeve.ns.cloudflare.com` 입니다.

2. 전달 주소 구조
- 공개 대표 주소는 `admin@th-study.com` 입니다.
- Cloudflare Email Routing이 위 주소로 들어온 메일을 예시 전달 주소인 `inbox@example.com` 으로 전달하는 방식으로 운영할 수 있습니다.
- 이 구조는 브랜드용 주소 노출, 개인정보 보호, 무료 운영 목적에 적합합니다.

3. 앱에서의 사용 위치
- 사용자 문의 링크는 `mailto:admin@th-study.com` 형태로 사용합니다.
- 웹 푸시 VAPID subject 식별자도 같은 주소를 기준으로 사용합니다.
- `.env`에는 `VAPID_SUBJECT=admin@th-study.com` 값을 두고, `config/services.php`에서 최종적으로 `mailto:admin@th-study.com` 형태로 조립합니다.

4. 주의점
- `MAIL_FROM_ADDRESS=admin@th-study.com` 설정만으로 Laravel 서버 메일 발송이 완성되는 것은 아닙니다.
- `mailto:` 링크와 Cloudflare 전달 주소는 "받는 주소/식별자" 용도이고, Laravel Mail 자동 발송은 별도의 SMTP 또는 메일 발송 서비스 구성이 필요합니다.
- 즉, 현재 구조는 "연락받기"와 "VAPID 식별"에는 충분하지만, "서버가 admin@th-study.com 으로 직접 발송"하려면 발신 도메인 인증까지 별도로 준비해야 합니다.

### 8.5 PWA 설치부터 푸시 동작 흐름

웹 푸시는 설치/구독/발송/클릭 추적까지 한 흐름으로 동작합니다.

1. PWA 설치
- 브라우저에서 사이트를 설치(PWA)하면 서비스워커가 활성화됩니다.
- 설치 앱과 일반 브라우저 탭은 저장소/세션 컨텍스트가 다를 수 있습니다.

2. 로그인 시 자동 구독 동기화
- `public/js/pwa_push.js`의 `autoSyncOnLogin()`이 실행됩니다.
- 구독이 있으면 `/push/exists`로 서버 존재 여부를 확인하고, 없으면 재등록합니다.
- 구독이 없고 권한이 허용된 경우 `subscribeAndSave()`로 새 구독을 만들고 서버(`/push/subscribe`)에 저장합니다.
- `/push/ping`은 로그인 직후 첫 페이지에서만 최근접속시각 갱신 용도로 1회 호출합니다.

2-1. 앱 푸시 허용 팝업(Standalone 앱 전용)
- `public/js/pwa_push.js`의 `openNativePushPermissionPrompt()`가 실행됩니다.
- 로그인 상태 + 홈화면 추가로 실행된 PWA 컨텍스트(standalone)에서만 팝업을 노출합니다.
- 허용 버튼 클릭 시 `Notification.requestPermission()` 호출 후 구독 생성/저장을 진행합니다.

2-2. OS별 푸시 알림 설정 위치(사용자 안내용)
- iOS: `설정 > 알림 > 티에이치스터디(PWA 앱명)`에서 알림 허용/배너/사운드 설정
- Android(Chrome PWA): `설정 > 앱 > TH Study(또는 브라우저 앱) > 알림`에서 허용/차단
- Android(브라우저 권한): `Chrome > 사이트 설정 > 알림 > th-study.com`에서 허용/차단
- 최초 PWA 실행 시 허용을 놓친 경우 위 경로에서 수동으로 다시 켤 수 있습니다.

3. 구독 유지/정리 정책
- 활성 구독은 `web_push_subscriptions`에 저장됩니다.
- 계정은 디바이스별 다중 구독을 유지합니다(웹/앱/브라우저별 endpoint 공존).
- 로그아웃 시에는 현재 디바이스 endpoint 해제를 우선 시도하고, 다른 디바이스 구독은 유지합니다.
- 회원탈퇴 시에는 해당 사용자의 구독을 서버에서 전체 삭제합니다.

4. 푸시 발송
- 서비스 레이어에서 `PushService::sendToUser()`를 호출합니다.
- 대상 사용자별 `SendWebPushJob`이 큐에 등록되고, Job에서 실제 웹푸시를 전송합니다.
- 발송 이력은 `web_push_messages`에 기록되며, `success_flag(1/0)`와 `send_error_message(JSON)`에 전송 결과를 남깁니다.

5. 클릭 추적 및 이동
- 푸시 payload URL은 `/push/open/{click_token}` 형태로 전달됩니다.
- 클릭 시 `click_datetime`이 기록되고, `target_url`로 리다이렉트됩니다.
- 로그인 만료 시에는 로그인 후 intended 경로로 복귀합니다.

5-1. Standalone PWA 링크/이미지 예외 처리
- 일반 웹은 기존 브라우저 동작(`target="_blank"`, 새 탭/새 창)을 유지합니다.
- 동일 출처의 일반 페이지 링크는 웹과 standalone PWA 모두 `common.js` 전역 로딩을 표시합니다. 해시·UI 토글·새 탭·다운로드·외부 링크·이미지 미리보기는 페이지 이동이 아니므로 제외합니다.
- 홈화면 설치 PWA(`standalone`)에서는 외부 URL 클릭 시 바로 새 창을 열지 않고 안내 모달을 먼저 노출합니다.
- 외부 URL 모달은 `복사`/`열기`만 제공해 iOS PWA에서 닫기 UI가 없는 문제를 완화합니다.
- 이미지 파일 URL 및 본문 이미지 클릭은 앱 내부 이미지 미리보기 모달로 처리합니다.
- PWA 전용 스크립트/마크업/스타일은 `public/js/pwa.js`, `resources/views/partials/pwa-popup.blade.php`, `public/css/pwa-modal.css`로 분리합니다.

6. iPhone 캐시 대응(운영 반영 안정화)
- iOS Safari/PWA는 JS/Service Worker 캐시가 강하게 남을 수 있어, 정적 에셋 버전 파라미터를 적용합니다.
- `resources/views/partials/head-scripts.blade.php`와 `resources/views/partials/head-styles.blade.php`에서 `filemtime(...)` 기반 `?v=`를 사용합니다.
- `resources/views/layouts/app.blade.php`의 서비스워커 등록 URL에도 `?v=`를 붙이고 `reg.update()`를 호출합니다.
- 배포 시 `php artisan optimize:clear`를 실행해 서버 캐시를 정리합니다.

### 8.6 검색엔진 최적화(SEO) 운영

검색엔진 크롤링과 색인 기준도 코드로 관리합니다.

1. Sitemap 동적 생성
- `spatie/laravel-sitemap` 패키지를 도입해 `/sitemap.xml` 요청 시 동적으로 XML을 생성합니다.
- `SitemapController`는 `SitemapService`에 XML 생성을 위임합니다. 정적 URL은 `config/sitemap.php`에서, 공개 블로그 상세 URL은 `NoteRepository::getSitemapBlogs()`에서 조회해 조립합니다.
- 상세 URL은 `/blogs/{categories_code}/{idx}/show` 형식이며, 공개 글(`use_flag = 1`)만 포함합니다. `lastmod`는 `update_datetime`을 우선하고 없으면 `create_datetime`을 사용합니다.
- sitemap XML은 `ContentCacheService`로 24시간 캐시합니다. 블로그 등록·수정·삭제·공개 전환이 커밋되면 `blog` 캐시 버전을 증가시켜 다음 요청에서 홈 최신글과 sitemap을 함께 새로 생성합니다.
- 현재 등록 대상은 메인, 소개, 공지 목록, 블로그 전체/활성 카테고리, 공개 블로그 상세, 포트폴리오입니다.

2. robots.txt 동적 응답
- 정적 `public/robots.txt`를 제거하고 `routes/web.php`에서 `/robots.txt`를 동적으로 응답합니다.
- 응답 본문은 `resources/views/robots.blade.php`로 관리하고, 헤더는 `text/plain`으로 명시합니다.
- 크롤링 허용 경로는 열고, 관리자/대시보드/회원/문의/푸시/비밀번호 재설정 관련 경로는 차단합니다.

3. URL/카테고리 정합성
- 블로그 URL은 `config/note.php` 기준으로 `/blogs/develop`, `/blogs/life`, `/blogs/economy`를 사용합니다.
- 노출 라벨도 기존 `음식`에서 `맛집`으로 정리해 메뉴명과 SEO 표현을 맞췄습니다.

4. Canonical과 대표 도메인 정책
- 기준 도메인은 `https://www.th-study.com`입니다. 운영 `.env`의 `APP_URL`도 같은 값으로 유지하고, Nginx에서 apex 도메인을 동일한 path/query의 www 주소로 301 이동합니다.
- 공통 레이아웃 `resources/views/layouts/app.blade.php`는 자식 화면이 `canonical_url` section을 정의한 경우에만 `<link rel="canonical">`을 출력합니다.
- 현재 canonical 적용 범위는 `resources/views/blogs/index.blade.php`와 `resources/views/blogs/show.blade.php`, 즉 블로그 전체·카테고리 목록과 블로그 상세 페이지입니다. 다른 메뉴에는 아직 전역 canonical을 적용하지 않았습니다.
- `NoteController`에서 canonical URL을 완성해 Blade로 전달합니다. Blade에서는 URL을 조립하거나 query 정책을 판단하지 않고 전달받은 값만 출력합니다.
- 블로그 목록의 검색어·주제 필터 query는 대표 URL에서 제거합니다. 검색·필터가 없는 2페이지 이상은 `page` query를 유지하고, 상세 페이지에 붙은 추적용 query는 제거합니다.
- 블로그 목록은 `og:type=website`, 상세는 `og:type=article`을 유지하며 `og:url`과 canonical이 같은 대표 URL을 가리키게 합니다.

블로그 외 공개 메뉴에 canonical이 필요할 때는 다음 순서로 확장합니다.

1. 공개 색인 대상인지 확인합니다.
2. 검색·정렬·필터·페이지네이션 query 중 어떤 값을 대표 URL에 유지할지 결정합니다.
3. 중복 경로와 과거 URL의 301 정책을 확인합니다.
4. sitemap 등록과 robots 차단 여부, `og:url` 정책을 함께 확인합니다.
5. 적용 메뉴가 적으면 기존 Controller 방식의 명시적 canonical을 우선 검토하고, 적용 메뉴가 많아지면 공통 Canonical Service와 View Composer 방식의 중앙화를 검토합니다.
6. 분석 내용과 수정 범위를 먼저 사용자에게 보고하고, 명시적인 `진행` 승인 후 구현합니다.

검증할 때는 JavaScript 실행 여부와 관계없이 응답 HTML에 canonical 태그가 정확히 하나만 있는지 확인합니다. 또한 기준 도메인, path/query, `og:url`, apex → www 301, sitemap 및 robots 영향을 함께 점검합니다.

5. 네이버 서치어드바이저 등록
- 네이버 서치어드바이저에 사이트를 등록해 국내 검색엔진 수집 채널도 별도로 확보했습니다.
- 소유권 확인용 웹마스터 메타 코드는 `resources/views/layouts/app.blade.php`의 `<head>`에 넣어 전체 페이지 공통으로 반영하고, Git으로 함께 버전 관리합니다.
- 애드센스 크롤러 인증용 `ads.txt`는 `public/ads.txt`에 두고 공개 루트(`/ads.txt`)로 제공해 검증 상태를 유지합니다.
- 이렇게 두면 운영 중 검증 코드 변경 이력도 코드 변경 이력과 같이 추적할 수 있습니다.
- 운영 기준은 `/robots.txt`, `/sitemap.xml` 같은 공개 크롤링 기준 URL을 함께 유지하는 것입니다.
- 검색 유입 점검 시에는 Google 계열 색인과 별개로 네이버 수집 상태도 같이 확인합니다.

6. 내부 유입 수집/집계 구조
- 외부 유입 점검(네이버/구글)과 별개로, 내부에서는 방문 raw 로그를 `access_logs`(사용자), `bot_access_logs`(봇)로 분리 저장합니다.
- 전환 raw 로그는 `conversion_logs`에 저장하며, 블로그 외부 링크는 `/outbound?url=...&conversion_type=outbound` 경유로 기록합니다.
- 유입 집계는 `daily_page_stats`에 일자/페이지/디바이스 단위로 누적합니다.
- 일 집계(`stats:aggregate-daily`)는 `total_access_count`, `real_access_count`와 함께 `conversion_count`도 병합 업데이트합니다.
- 계층 분리는 `TrackAccessLog`(수집 진입) -> `TrafficAnalyticsService`(오케스트레이션) -> `TrafficLogRepository`/`TrafficStatRepository`(저장/집계) 구조로 운영합니다.
- `user.level = admin`은 공통 규칙(`TrafficTrackingGuard`)으로 유입/전환 모두 수집에서 제외합니다.
- 전환 타입은 `config/traffic.php`의 `traffic.conversion_types`를 기준으로 FormRequest + Service 이중 검증으로 관리합니다.
- 현재 일 단위 집계(`stats:aggregate-daily`)를 기준으로 두고, 월/연 집계는 같은 서비스/레퍼지토리 계층에 확장 가능한 형태로 설계했습니다.
- 로그 정리(`logs:cleanup`)는 매일 실행됩니다. 기본 정책은 `access_logs` 30일, `bot_access_logs` 60일, `conversion_logs` 90일 정리이며, 현재 운영 기준은 트래픽 데이터 축적을 위해 `access_logs` 1000일, `bot_access_logs` 1000일, `conversion_logs` 1000일입니다. 추후 트래픽 규모와 분석 필요도에 따라 로그 전체의 삭제 주기를 더 늦추거나 미삭제로 전환할 수 있습니다.
- 초기 운영 단계라 로그를 빠르게 비우기보다 유입/전환 데이터를 충분히 쌓아 분석하는 쪽을 우선했고, 트래픽 증가 시 보관 주기는 다시 조정할 수 있게 두었습니다.

7. 운영 주의점
- `APP_URL`이 비어 있거나 끝 슬래시가 잘못 들어가면 `Sitemap`/`robots.txt`의 절대 URL이 깨질 수 있습니다.
- 새 공개 페이지를 추가하면 `config/sitemap.php` 등록과 `robots.txt` 허용 정책을 함께 검토해야 합니다.
- 블로그 외 공개 페이지에 canonical이 필요하면 현재 블로그 범위를 바로 전역으로 확대하지 말고, 페이지별 query와 중복 URL 정책을 검토한 뒤 승인된 범위에서 적용합니다.
- `config/sitemap.php`처럼 정적 sitemap 설정만 바꾸는 배포는 기존 sitemap 캐시가 최대 24시간 남을 수 있으므로, 배포 절차에서 관련 캐시를 비우거나 다음 캐시 재생성 시점을 고려합니다.
- 웹마스터 인증 코드는 레이아웃 공통 `<head>`에 둘 때 누락 가능성이 줄어들고, 단일 페이지 하드코딩보다 운영 안정성이 높습니다.

## 9. 데이터 모델 핵심

- `users`: 회원
- `posts`: 게시글/문의
- `comments`: 댓글
- `guest_posts`: 비로그인 문의
- `post_histories`: 게시글 작업 이력
- `login_logs`: 로그인 시도 로그
- `mail_logs`: 메일 발송/수신 로그
- `web_push_subscriptions`: 디바이스별 웹 푸시 구독
- `web_push_messages`: 푸시 발송/클릭/성공여부 이력
- `access_logs`, `bot_access_logs`: 내부 유입 raw 로그(사용자/봇 분리)
- `conversion_logs`: 내부 전환 raw 로그(페이지/디바이스/타입/타겟 URL)
- `daily_page_stats`: 일별 페이지 통계(`total_access_count`, `real_access_count`, `conversion_count`)
- `jobs`, `failed_jobs`, `sessions`, `password_reset_tokens`: 큐/세션/복구

### 9.1 설계 다이어그램

Mermaid 기반 설계 문서는 [`diagrams/`](diagrams/)에서 별도로 관리합니다.
현재는 24개 테이블을 기준으로 전체 데이터베이스 관계와 사용자·인증, 게시판, 노트, 웹푸시, 유입·전환, 큐 영역의 ERD를 작성해 두었으며, 각 문서는 실제 스키마의 테이블명·컬럼명과 논리 관계를 기준으로 관리합니다.

- 전체 ERD 및 영역별 ERD: [`diagrams/erd/`](diagrams/erd/)
- 문서 목록과 작성 기준: [`diagrams/README.md`](diagrams/README.md)
- VS Code에서는 Markdown 미리보기(`Ctrl+Shift+V`)로 Mermaid 다이어그램을 확인할 수 있습니다.
- 아키텍처, 업무 흐름, 시퀀스, 클래스, 상태 다이어그램은 문서가 실제로 작성된 범위에 한해 추가합니다.

DB 스키마가 변경되면 `agent_rules/database_schema.md`, `diagrams/erd/01-full-erd.md`, 그리고 변경된 테이블·관계가 포함된 업무 영역별 ERD를 함께 검토하고 갱신합니다.

## 10. 로컬 실행

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

큐 사용 시:

```bash
php artisan queue:work
```

프론트 자산(개발):

```bash
npm install
npm run dev
```

프론트 자산(운영 배포용 빌드):

```bash
npm install
npm run build
```

## 11. Docker 실행 개요

`docker-compose.yml` 기준 서비스:

- `app` (php-fpm)
- `queue` (queue worker)
- `nginx`
- `mysql`
- `mongodb`
- `node` (vite dev server)

## 12. 인프라 구축 핵심 (개발환경 중심)

아래는 인프라 문서에서 **개발환경 구축에 직접 필요한 내용만** 압축한 체크리스트입니다.

### 12.1 로컬 Docker 개발환경

목표: 로컬에서 `app + nginx + mysql + mongodb + node + queue`를 분리 실행

1. 준비
- Docker Desktop 실행
- `docker -v`, `docker compose version` 확인

2. 환경 파일
- `.env_docker` 사용
- 핵심: `APP_ENV=docker`
- DB는 컨테이너 서비스명 기준(`DB_HOST=mysql`)

3. 부트스트랩 분기
- `bootstrap/app.php`에서 Docker 환경일 때 `.env_docker` 로드하도록 구성

4. 컨테이너 경로 규칙
- 프로젝트 마운트 경로를 `/var/www`로 통일
- nginx root는 `/var/www/public`

5. 처음 구성(최초 1회 또는 Dockerfile/compose 변경 시)
```bash
docker compose down -v
docker compose up -d --build
docker compose ps
```

6. 초기화(최초 1회)
```bash
docker exec -it th-app php artisan key:generate --force
docker exec -it th-app php artisan migrate

# 슈퍼어드민 보정(환경별 택1)
docker exec -it th-app php artisan db:seed --class=EnvSuperAdminSeeder --force
# docker exec -it th-app php artisan db:seed --class=AutoSuperAdminSeeder --force

# 노트 코드/마스터 데이터 동기화(config/seeders/note.php 기준)
docker exec -it th-app php artisan db:seed --class=NoteMasterSeeder --force
```

7. 평상시 시작/종료/재시작
```bash
# 시작
docker compose up -d

# 종료
docker compose down

# 재시작
docker compose restart

# 상태 확인
docker compose ps
```

8. 접속 포트(기본 예시)
- Web: `http://localhost:8080`
- Vite: `http://localhost:5173`
- MySQL: `127.0.0.1:3307`
- MongoDB: `127.0.0.1:27018`
- MongoDB 컨테이너 내부 포트: `27017`

9. MongoDB 버전 / 로그인 기준
- Docker 이미지 버전: `mongo:8.3.3`
- 루트 계정: `root`
- 인증 데이터베이스: `admin`
- 호스트 접속 포트: `127.0.0.1:27018`

```bash
# 컨테이너 안으로 들어가서 접속
docker exec -it th-mongodb mongosh -u [사용자명] -p '[비밀번호]' --authenticationDatabase admin

# 호스트에서 바로 접속
mongosh "mongodb://[사용자명]:[비밀번호]@127.0.0.1:27018/admin?authSource=admin"
```

### 12.2 서버 기본 구성(운영/스테이징 공통 뼈대)

운영 서버 기준:
- AWS Lightsail (Ubuntu 22.04 LTS)
- SSH Key 기반 접속

접속 기본 명령(예시):
```bash
# 키 권한(최초 1회)
chmod 400 /path/to/lightsail-key.pem

# Lightsail 서버 접속
ssh -i /path/to/lightsail-key.pem ubuntu@<LIGHTSAIL_STATIC_IP>
```

참고:
- 실제 IP/키 파일명은 문서에 직접 기록하지 않고 로컬/사내 비공개 문서에서 관리합니다.
- 운영 계정은 일반적으로 `ubuntu`를 사용합니다.

권장 최소 흐름:

1. Ubuntu LTS + 고정 IP + 22/80/443 오픈
2. Nginx, PHP-FPM(8.2 계열), MySQL(8 계열), Node/npm 설치
3. 가비아 등록 도메인의 네임서버를 Cloudflare(`earl.ns.cloudflare.com`, `maeve.ns.cloudflare.com`)로 위임
4. Cloudflare DNS에서 운영 도메인 A/CNAME/메일 관련 레코드 관리
5. 타임존 `Asia/Seoul` 통일
6. 프로젝트 배포 디렉터리 고정(예: `/var/www/th-study`)
7. Nginx 서버블록 + HTTPS(Let’s Encrypt) 적용
8. Queue 워커 상시 실행(systemd 서비스)

프론트 자산 모드 구분:
- 개발: `npm run dev` (HMR/개발용)
- 운영: `npm run build` (정적 빌드 결과 배포)

### 12.3 SSL(운영 필수)

운영 서버는 HTTPS를 기본으로 사용합니다.

1. Certbot 설치
```bash
sudo apt update
sudo apt install -y certbot python3-certbot-nginx
```

2. 인증서 발급 + Nginx 자동 설정
```bash
sudo certbot --nginx -d example.com -d www.example.com
```

3. 자동 갱신 점검
```bash
sudo certbot renew --dry-run
```

참고:
- 도메인 A 레코드가 서버 고정 IP를 가리켜야 발급됩니다.
- 운영 시 80/443 포트가 열려 있어야 합니다.

### 12.4 메모리 안정화(소형 인스턴스 필수)

소형 서버(특히 1~2GB)에서는 스왑 설정이 사실상 필수입니다.

```bash
sudo fallocate -l 2G /swapfile
sudo chmod 600 /swapfile
sudo mkswap /swapfile
sudo swapon /swapfile
echo '/swapfile none swap sw 0 0' | sudo tee -a /etc/fstab
free -h
```

추가 권장:
- PHP-FPM 워커 수를 서버 메모리에 맞게 제한
- 로그 파일 주기 정리(디스크 급증 방지)

### 12.5 CI/CD 핵심 (Self-hosted Runner 방식)

이 프로젝트는 서버에서 직접 작업을 수행하는 self-hosted runner 방식이 적합합니다.

핵심 흐름:

1. 서버에 GitHub Actions runner 설치/서비스 등록
2. 서버에서 GitHub 접근 가능한 SSH 인증키 구성
3. 원격 저장소 URL을 SSH 방식으로 사용
4. `main` push 시 `.github/workflows/deploy.yml` 배포 워크플로우 실행:
   - 코드 동기화
   - `composer install --no-dev`
   - `php artisan optimize:clear`, `php artisan config:cache`, `php artisan route:cache`, `php artisan view:cache`
   - `php artisan migrate --force`
   - `php artisan db:seed --class=NoteMasterSeeder --force` (노트 마스터 동기화)
   - 웹서버 reload (`php8.2-fpm`, `nginx`)
   - `php artisan queue:restart`

수동 실행 명령어(슈퍼어드민/노트 마스터):

```bash
# 개발/로컬: .env(SUPERADMIN_EMAIL, SUPERADMIN_PASSWORD) 기준 슈퍼어드민 보정
php artisan db:seed --class=EnvSuperAdminSeeder --force

# 운영: SUPERADMIN_EMAIL 기준 슈퍼어드민 보정(비밀번호 랜덤 생성, 콘솔 출력)야
php artisan db:seed --class=AutoSuperAdminSeeder --force

# 노트 코드/마스터 데이터 동기화(config/seeders/note.php 기준)
php artisan db:seed --class=NoteMasterSeeder --force
```

노트 마스터 시더 운영 규칙:
- 시더 데이터는 `config/seeders/note.php`에서 관리
- 실행 방식은 `updateOrCreate` 기반으로 중복 insert 없이 upsert 형태 동기화
- `groups`, `categories`, `topics`를 코드 기반(`group_code`, `category_code`)으로 연결

주의:
- 자동배포 스크립트에 민감정보 직접 하드코딩 금지
- 실제 키/토큰/계정값은 반드시 환경변수 또는 서버 비밀 저장소로 관리

### 12.6 DB / 업로드 파일 백업 운영안

권장 구조:
- DB 풀백업(일 1회)
- DB 증분(binlog, 시간 단위)
- 업로드 파일 백업(일 1회)
- 보관주기: 14일 후 자동삭제

핵심 원칙:
- 백업 계정 분리
- 백업 비밀번호는 별도 권한 파일로 관리
- MySQL 원본 binlog를 수동 삭제하지 않기
- 업로드 파일은 `storage/app/public` 전체를 tar.gz로 백업

운영 경로:
- DB 풀백업: `/backup/mysql/full`
- DB 증분백업(binlog): `/backup/mysql/binlog`
- 업로드 파일 백업: `/backup/laravel_files`
- 프로젝트 루트: `/var/www/th-study`

#### FileZilla 다운로드용 백업 사본

`/backup` 하위 백업은 root 권한으로 생성될 수 있어, `ubuntu` 계정으로 SFTP(FileZilla) 접속할 때 바로 접근하지 못할 수 있습니다.
다운로드가 필요하면 원본 백업은 유지한 채 `/home/ubuntu`에 사본을 만들고 소유자를 `ubuntu`로 변경합니다.

```bash
# MySQL 풀백업 사본 생성 및 FileZilla 접근 권한 부여
sudo cp -a /backup/mysql/full /home/ubuntu/
sudo chown -R ubuntu:ubuntu /home/ubuntu/full

# Laravel 파일 백업 사본 생성 및 FileZilla 접근 권한 부여
sudo cp -a /backup/laravel_files /home/ubuntu/
sudo chown -R ubuntu:ubuntu /home/ubuntu/laravel_files
```

FileZilla에서는 `ubuntu` 계정으로 접속한 뒤 `/home/ubuntu/full`, `/home/ubuntu/laravel_files` 경로에서 백업 사본을 내려받습니다.

백업 용량 확인:

```bash
sudo du -sh /backup

sudo du -sh /backup/mysql/full
sudo du -sh /backup/mysql/binlog
sudo du -sh /backup/laravel_files
```

파일 백업 스크립트:
- `/usr/local/bin/laravel_file_backup.sh`
- `/usr/local/bin/laravel_file_backup_cleanup.sh`

파일 백업 실행 확인 스크립트:
- `sudo grep CRON /var/log/syslog | grep laravel_file_backup`

크론 예시:

```bash
# 매일 03:30 라라벨 업로드 전체 백업
30 3 * * * /usr/local/bin/laravel_file_backup.sh

# 매일 04:50 라라벨 업로드 백업 중 14일 지난 파일 삭제
50 4 * * * /usr/local/bin/laravel_file_backup_cleanup.sh
```

테스트 명령어:

```bash
sudo /usr/local/bin/laravel_file_backup.sh
sudo sh /usr/local/bin/laravel_file_backup.sh

sudo /usr/local/bin/laravel_file_backup_cleanup.sh
sudo sh /usr/local/bin/laravel_file_backup_cleanup.sh

ls -lh /backup/laravel_files
```

복구 기본:
1. 최신 DB 풀백업 복원
2. 해당 시점 이후 binlog 순차 적용
3. 필요한 경우 `/backup/laravel_files`의 업로드 압축본 해제 후 파일 복원

### 12.7 빠른 점검 명령어

```bash
php artisan about --only=environment,drivers
php artisan migrate:status
sudo systemctl status php8.2-fpm
sudo systemctl status nginx
sudo systemctl status th-study-queue
```

이 명령들로 서버 기본 동작 여부를 빠르게 확인할 수 있습니다.

### 12.8 운영 경로 기준(최소 공유용)

운영/복구 대응 속도를 위해 아래 경로는 README에 유지합니다.

- 앱 루트: `/var/www/th-study`
- Nginx 로그: `/var/log/nginx/access.log`, `/var/log/nginx/error.log`
- Laravel 로그: `/var/www/th-study/storage/logs`
- DB 풀백업: `/backup/mysql/full`
- DB 증분백업(binlog): `/backup/mysql/binlog`
- 업로드 파일 백업: `/backup/laravel_files`

백업 정책(예시):
- 풀백업: 일 1회
- 증분백업: 시간 단위
- 업로드 파일 백업: 일 1회
- 보관주기: 14일

복구 순서(요약):
1. 최신 풀백업 복원
2. 해당 시점 이후 binlog 순차 적용

### 12.8.1 공통 에러 화면 커스텀

- 웹 요청 기준 `404`, `419`, `429`, `500`, `503` 상태코드는 공통 에러 화면으로 렌더링
- JSON/API 응답은 기존 Laravel 응답 형식을 유지
- `APP_DEBUG=true`인 로컬 개발환경에서는 비 HTTP 예외의 `500` 디버그 화면을 유지

관련 파일:
- 예외 분기: `app/Exceptions/Handler.php`
- 공통 뷰: `resources/views/errors/minimal.blade.php`

화면 구성:
- 상태코드 숫자를 크게 노출
- 한글 제목/짧은 안내 문구 제공
- `메인으로 가기` 버튼으로 홈 복귀 가능

### 12.9 GitHub 조직관리 가이드

프로젝트를 개인 저장소에서 조직(Organization) 기반으로 운영할 때의 최소 절차입니다.

1. 조직 생성
- GitHub 우상단 프로필 → `Your organizations` → `New organization` → `Free`
- 예시 조직명: `th-study-group`

2. 저장소를 조직으로 이전
- 대상 저장소 → `Settings` → `Danger Zone` → `Transfer ownership`
- 새 Owner를 조직명으로 지정

3. 멤버 초대
- 조직 페이지 → `People` → `Invite member`
- 초대된 사용자는 메일/알림에서 `Join` 완료 필요

4. 팀(Team) 구성(선택)
- 조직 페이지 → `Teams` → `New team`
- 예: Backend / Frontend / Ops
- 팀 단위로 저장소 권한 부여

5. 권한 기준(권장)
- `Read`: 코드 조회/clone
- `Write`: push/PR 작업
- `Admin`: 저장소 설정 관리
- `Owner`: 조직 전체 관리

운영 권장:
- 실서버 계정은 최소권한 원칙(가능하면 `Read`)
- 저장소 설정 변경 권한은 소수 인원만 유지

6. 서버 연동용 토큰(PAT) 발급
- 경로: GitHub `Settings` → `Developer settings` → `Fine-grained tokens`
- 권장 설정:
  - Repository access: `Only select repositories` (대상 저장소만 선택)
  - Permissions: `Contents: Read-only` (서버 pull만 필요 시)
  - 필요 시에만 `Read and write` 부여

중요:
- `Contents` 권한이 없으면 clone/pull 실패(403)
- 토큰은 생성 시 1회만 확인 가능하므로 즉시 안전한 곳에 보관

7. 서버에서 저장소 접근 방식
- HTTPS + PAT 또는 SSH Key 중 하나로 통일
- 자동배포 환경(CI/CD)은 SSH 방식 또는 self-hosted runner 권장

8. 브랜치 보호(권장)
- 저장소 → `Settings` → `Branches` → `Add rule`
- `main` 보호 예시:
  - force push 금지
  - PR 리뷰 후 머지
  - 필요 시 status check 필수화

9. 운영 보안 체크
- PAT/SSH 개인키를 README, 코드, 스크립트에 직접 기록하지 않기
- 배포 토큰 만료 주기 관리
- 퇴사/권한 변경 시 즉시 토큰 폐기 및 팀 권한 정리

## 13. 운영 보안 가이드

- `.env` 및 민감한 키/토큰/패스워드는 저장소에 커밋하지 않습니다.
- README에는 실제 운영 계정, 실제 도메인 내부정보, 비밀키를 기록하지 않습니다.
- 로컬 개발용 라우트(`_dev/*`)는 운영에서 노출되지 않도록 환경 정책을 유지합니다.
- 메일/로그는 운영 추적용으로만 활용하고 개인정보 최소 수집 원칙을 지킵니다.

## 14. 기능 확장 시 체크리스트

기능 추가 시 아래 순서로 보면 소스 탐색이 빠릅니다.

1. `routes/*`에서 엔드포인트 위치 확인
2. 대응 `Controller` 확인
3. `Request` 검증 규칙 확인
4. `Service` 도메인 규칙 확인
5. `Repository`/`Model` DB 처리 확인
6. `Policy`/`Middleware` 접근 정책 확인
7. `views/*` 화면 및 `emails/*` 템플릿 확인

이 순서를 기준으로 보면 기능이 커져도 추적 경로가 안정적으로 유지됩니다.

## 15. 홈/인트로 퍼블리싱 가이드

향후 퍼블리싱 업데이트 시 아래 기준을 유지하면 브랜드 일관성을 지키기 쉽습니다.

### 15.1 페이지 역할 분리

- `home`: 서비스 핵심 요약, 신뢰 요소, CTA, 문의 전환
- `intro`: 섹션 전환 기반 스토리텔링, 약력/철학/확장 방향 강조

### 15.2 콘텐츠 구조 참고

- `home` 주요 블록
  - Hero(브랜드 키메시지 + 주요 CTA)
  - About(프로젝트 존재 이유)
  - Highlights/Keywords(핵심 가치)
  - Slogan/Why(브랜드 톤 강화)
  - Stats/Roadmap(운영 관점 미래 계획)
  - Profile/Stack(신뢰 근거)
  - Contact Modal + Guest Inquiry(전환 지점)
- `intro` 주요 블록
  - Hero(타이핑 슬로건)
  - 소개, 약력, 사회공헌, PHP, AI, 수익, 문의
  - 우측 Dot Navigation + 섹션별 이미지/태그/액션 버튼

### 15.3 스타일 시스템 참고

- `public/css/intro/home.css`
  - 다크 톤 그라디언트 배경 + 강조 색상(`--accent`, `--accent2`)
  - 카드/칩/버튼 컴포넌트 중심 구성
  - `reveal` 클래스로 섹션 등장 연출
- `public/css/intro/intro.css`
  - 풀스크린 섹션 전환, Dot Nav, Hero 배경 패럴랙스
  - 태그/액션 버튼/리스트의 일관된 시각 규칙
  - 모바일/접근성(`prefers-reduced-motion`) 대응 포함

### 15.4 인터랙션 구현 참고

- `public/js/intro/home.js`
  - 앵커 스무스 스크롤
  - `IntersectionObserver` 기반 reveal 애니메이션
- `public/js/intro/intro.js`
  - 섹션 전환(휠/터치/키보드)
  - 타이핑 효과(`나를 뛰어넘는 개발자`)
  - 이미지/배경 패럴랙스
  - 내장 SVG 아이콘 동적 주입

### 15.5 브랜드 이미지/자산 운영 가이드

- 홈 핵심 이미지: `public/images/main_logo.png`, `public/images/extension_logo.png`, `public/images/intro_project_img.jpg`
- 소개 섹션 이미지: `public/images/intro/*.avif`
- 외부 소스 참고: Unsplash(`https://unsplash.com/ko`), Devicon(`https://devicon.dev/`)
- 업데이트 권장 방식
  - 새 이미지 추가 시 기존 명명 규칙(`intro/001.avif` 형태) 유지
  - 텍스트 변경 시 슬로건/키워드/CTA를 함께 조정
  - 섹션 삭제/추가 시 `home.js`, `intro.js`의 앵커/네비게이션 동작 동시 점검
  - 문구는 "성장 + 확장 + 운영" 3축을 유지

## 16. 마무리 한 줄

티에이치스터디그룹은 하나의 사이트가 아니라, 개발자로서의 성장 과정을 담는 플랫폼이다.

## 17. 블로그 서비스 개발 작업 기록 (2026-02-26 기준)

아래 내용은 블로그 서비스 기능 관련으로 채팅 작업을 통해 반영된 실제 변경 이력입니다.

### 17.1 화면/라우팅/폼 처리

- 블로그 글 작성 화면: `resources/views/blogs/create.blade.php`
- 저장 action은 컨트롤러에서 전달한 `formAction`만 사용하도록 고정
- 저장 버튼 클릭 시 프론트 검증 추가
  - 제목 미입력: 알림 + 제목 포커스
  - 주제 미선택: 알림 + 주제 포커스
  - 내용 미입력: 알림 + 에디터 포커스
  - 정상 입력: `#form-note` submit
- 상단 에러 UI를 `inquiries/create`와 동일한 `alert alert-warning + badge` 형태로 통일
- 필드별 백엔드 에러 출력 영역 추가
  - `subject`, `topic`, `content`, `thumbnail_path`, `tags`
  - `is-invalid`, `@error`, `old()` 적용

### 17.2 주제(Topic) 조회 구조 개선

- 구조: Controller -> Service -> Repository
- 추가 파일
  - `app/Repositories/NoteTopicRepository.php`
  - `app/Services/NoteService.php`
- `with(['category.group'])` 관계 조회 적용
- 조회 조건
  - `use_flag = 1`
  - 라우트 `group/slug`와 일치하는 group/category만
- 그룹 코드 매핑 처리
  - URL 그룹(`blogs`) -> DB 그룹코드(`blog`)
  - `config('note.group')` 기반으로 변환 후 조회

### 17.3 권한/검증(FormRequest + Policy)

- FormRequest 추가: `app/Http/Requests/Notes/StoreNoteRequest.php`
- Policy 추가: `app/Policies/NotePolicy.php`
  - 조회는 허용
  - 작성/수정/삭제/공개여부 변경은 `user.level = admin`만 허용
- Policy 등록: `app/Providers/AuthServiceProvider.php`

검증 규칙(저장 전):
- `subject`: required|string|min:5|max:100
- `topic`: required|integer|exists(note_topics.idx, use_flag=1, delete_datetime null)
- `content`: required|string|min:10
- `thumbnail_path`: nullable|image|mimes:jpg,jpeg,png|max:51200(50MB)
- `tags`: nullable|string
  - 최대 10개
  - 각 태그 최대 20자
- 추가 after 검증
  - 선택한 topic이 현재 group/category에 실제 속하는지 검증

검증 메시지 관리:
- FormRequest 내부 `messages()` 제거
- `resources/lang/ko/validation.php`의 `custom`/`attributes`로 이전

### 17.4 블로그 글 저장/이동 흐름

- 컨트롤러 `store()`는 정상 입력 시 `show`로 이동
  - `to_route("{$group}.show", ['slug' => $slug, 'idx' => $note->idx])`
- 성공 안내 문구("입력값 검증...") 제거
- 라우트 default 의존 제거
  - `group`은 라우트명(`blogs.store`)에서 파싱해 사용

### 17.5 썸네일 업로드 처리

- 구현 위치: `app/Services/NoteService.php`
- 라이브러리: `intervention/image` v3
- 처리 규칙
  - EXIF 회전 보정(`orient`)
  - 가로 1600px 초과 시 축소(`scaleDown(width: 1600)`)
  - PNG는 PNG 유지
  - JPEG 계열은 JPG(quality 80)
- 저장 위치/규칙
  - disk: `public`
  - 경로: `storage/app/public/{YYYYMM}/{YmdHis}.{ext}`
  - 파일명은 원본명/UUID 대신 서버에서 생성한 시간값(`YmdHis`)을 사용
  - 같은 초에 업로드가 겹치면 `_{nn}` 접미사로 충돌 방지
- 업로드 필드명 통일: `thumbnail_path`

### 17.6 해시태그 저장 처리

- 프론트
  - 파일: `public/js/blog.js`
  - 태그 관리 함수 분리(전역 태그 배열 제거)
  - 입력 규칙: Enter/`,`로 추가, 중복 방지, 최대 10개
  - 한글 조합 입력 대응(composition 이벤트)
  - hidden `tags`에 콤마 문자열 동기화
- 백엔드
  - 노트 생성 시 태그 파싱 -> 저장
  - 추가 파일
    - `app/Repositories/NoteTagRepository.php`
    - `app/Repositories/NoteTagMapRepository.php`
  - 처리
    - `note_tags`: 이름 기준 조회/생성(soft delete 복구 포함)
    - `note_tag_map`: `insertOrIgnore`로 매핑 저장

### 17.7 히스토리(Event 기반) 적용

- 이벤트 추가: `app/Events/NoteHistoryEvent.php`
- 리스너 추가: `app/Listeners/WriteNoteHistoryEventListener.php`
- 이벤트 등록: `app/Providers/EventServiceProvider.php`
- 노트 생성 시 `job_type = 등록` 기록
  - 기록 필드: `note_idx`, `job_type`, `ip`, `user_agent`, `referer_url`, `create_user_idx`
- 불일치 케이스 로그 추가
  - topic/group/category 불일치 시 warning 로그 남김

### 17.8 업로드 실패 원인 분석 및 php.ini 조정

증상:
- 로그: `thumbnail_path => 업로드에 실패했습니다.(uploaded)`

원인:
- 로컬 PHP 업로드 제한이 낮음
  - `upload_max_filesize = 2M`
  - `post_max_size = 8M`

조치:
- 로컬 Homebrew PHP 설정 파일 수정
  - 파일: `/opt/homebrew/etc/php/8.2/php.ini`
  - 변경:
    - `upload_max_filesize = 50M`
    - `post_max_size = 50M`
- 반영 확인: `php -i`에서 50M 확인

참고:
- Docker 설정(`docker/php/conf.d/zz-custom.ini`)은 이미 50M 상태
- 실사용 서버 종류에 따라 PHP-FPM/웹서버 재시작 필요

### 17.9 관련 핵심 파일 목록

- 컨트롤러: `app/Http/Controllers/NoteController.php`
- 요청검증: `app/Http/Requests/Notes/StoreNoteRequest.php`
- 서비스: `app/Services/NoteService.php`
- 레퍼지토리:
  - `app/Repositories/NoteRepository.php`
  - `app/Repositories/NoteTopicRepository.php`
  - `app/Repositories/NoteTagRepository.php`
  - `app/Repositories/NoteTagMapRepository.php`
- 권한: `app/Policies/NotePolicy.php`
- 이벤트/리스너:
  - `app/Events/NoteHistoryEvent.php`
  - `app/Listeners/WriteNoteHistoryEventListener.php`
- 라우트: `routes/content.php`
- 화면/스크립트:
  - `resources/views/blogs/create.blade.php`
  - `resources/views/blogs/show.blade.php`
  - `public/js/blog.js`
  - `public/js/toast_ui_editor.js`
  - `public/css/blog.css`
- 언어 메시지: `resources/lang/ko/validation.php`

### 17.10 홈 최신 블로그 캐시

- 홈의 최신 블로그 5건은 `ContentCacheService`를 통해 60분 캐시합니다.
- 캐시 키는 `content:blog:home:public:v{version}:limit:5` 형식으로 생성합니다. 버전을 키에 포함해 캐시를 안전하게 교체합니다.
- 대상은 공개된(`use_flag = 1`) 블로그 그룹 글이며, 최신 등록일·IDX 순으로 조회합니다.
- 블로그 글 등록·수정·삭제·공개 여부 변경이 트랜잭션에 정상 반영된 뒤 캐시 버전을 증가시킵니다. 다음 홈 요청은 새 버전 키로 최신 데이터를 생성하며, 이전 버전 캐시는 TTL 만료 후 정리됩니다.
- 노트 목록·상세 조회는 별도 서버 캐시 없이 DB에서 조회하며, OG 이미지는 수정 시각 기반 `v` 파라미터로 브라우저 캐시를 갱신합니다.
- sitemap XML도 같은 `blog` 공개 캐시 버전을 사용하되, `context=sitemap`, `limit=all`, TTL 24시간으로 별도 저장합니다. 따라서 블로그 변경 후 다음 sitemap 요청은 최신 공개 상세 URL과 `lastmod`를 포함해 다시 생성됩니다.

### 17.11 content 저장/출력 전환 (Markdown -> HTML)

- 에디터 동기화 전환
  - `public/js/toast_ui_editor.js`
  - `editor.getMarkdown()` -> `editor.getHTML()`로 변경
- 저장 정책
  - 블로그 글 저장 전 `content`를 서버에서 sanitize 후 DB 저장
  - 허용 태그 중심(`p, br, strong, b, em, i, u, s, h1~h6, ul, ol, li, blockquote, pre, code, a`)
  - 위험 태그/속성 제거(`script/style/iframe/object/embed`, `on*` 이벤트 속성)
  - `a[href]`의 `javascript:`/`data:` 차단
- 상세 출력 정책(기존 데이터 호환)
  - `content`가 HTML 패턴이면 sanitize 후 그대로 렌더
  - 기존 Markdown 패턴이면 `Str::markdown(..., safe 옵션)` 변환 후 렌더
  - 최종 출력은 `resources/views/blogs/show.blade.php`에서 `{!! $contentHtml !!}` 단일 경로 사용
- 입력 검증 보강
  - HTML 태그 제거 후 순수 텍스트 길이 기준 10자 이상 검증
  - `<p><br></p>` 같은 의미 없는 입력 통과 방지

### 17.12 Toast UI Editor 링크 삽입 및 상세 반영 기준

- 적용 파일
  - `public/css/toast-editor-helper.css`
  - `resources/views/partials/head-styles.blade.php`
  - `public/js/blog.js`
  - `resources/views/blogs/show.blade.php`
- 반영 방식
  - 상세 본문 래퍼인 `.blog-show-content`, 목록 팝업 본문 래퍼인 `.blog-detail-content` 하위 링크 스타일을 `toast-editor-helper.css`에서 공통 처리
  - 에디터에서 링크를 넣고 저장하면 단독 상세와 목록 팝업 상세에 같은 HTML/CSS 규칙이 적용됨
  - 외부 링크는 `public/js/blog.js`의 공통 후처리에서 `target="_blank"`와 `rel="noopener noreferrer"`를 자동 부여
- 링크 표시 규칙
  - 일반 문장 안 링크: 보라색 텍스트 링크로 표시
  - 문단 안에 링크 하나만 있는 경우: pill 형태 버튼처럼 자동 표시
  - 외부 링크(`target="_blank"`)는 `↗` 아이콘이 뒤에 자동 추가
- Markdown 탭 입력 기준
  - 일반 링크: `[예시링크](https://example.com)`
  - 버튼형 링크: 링크만 한 줄에 단독으로 입력
  - 예시:

```md
본문 안에서 [예시링크](https://example.com) 를 함께 사용할 수 있습니다.

[예시링크](https://example.com)
```

- WYSIWYG 탭 입력 기준
  - 링크로 만들 텍스트 선택
  - 상단 툴바의 링크 아이콘 클릭
  - URL 입력 후 적용
  - 버튼형 링크를 원하면 링크만 단독 문단으로 작성
- 운영 메모
  - 버튼형 스타일은 `.blog-show-content p > a:only-child`, `.blog-detail-content p > a:only-child` 조건으로 동작하므로 링크 앞뒤에 다른 텍스트가 있으면 일반 링크로 보임
  - `resources/views/blogs/show.blade.php`에서는 `initBlogDetailContentEnhancements()`로 단독 상세 초기화를 호출하고, 목록 팝업은 `public/js/blog.js`에서 본문 주입 직후 같은 공통 함수를 재사용함
  - 링크 스타일 수정은 `public/css/toast-editor-helper.css`만 변경하면 상세보기 전체에 공통 반영됨

## 18. 블로그 목록/상세 고도화 작업 기록 (2026-02-27 기준)

### 18.1 목록 조회 구조(초기 진입 + AJAX 공용화)

- 목록 조회 로직을 서비스 단에서 공용화하고, 컨트롤러는 화면 진입과 AJAX 응답이 같은 데이터 빌더를 공유하도록 정리
- 첫 진입은 SSR 기준으로 렌더링하고, 이후 더보기/검색은 AJAX로 동일 응답 구조를 재사용
- 기본 페이지 크기는 10건으로 고정, 버튼 기반 스크롤 페이징에서 10건씩 추가 로드
- 목록 AJAX 응답에 `items`, `pagination`, `filters`를 포함해 프론트 상태 동기화 단순화

### 18.2 목록 검색 검증(FormRequest)

- 목록 검색 쿼리 검증을 FormRequest로 이관
- 적용 파일: `app/Http/Requests/Notes/IndexNoteRequest.php`
- 검증 대상: `search_select_type`, `search_keyword`, `page`
- 컨트롤러 `index()`는 `IndexNoteRequest` 기반으로만 목록 처리

### 18.3 라우팅/카테고리 정책 정비

- `/blogs` 접근 시 블로그 그룹 전체 카테고리 글 조회
- `/blogs/{slug}` 접근 시 해당 카테고리 글만 조회
- 라우트 그룹명(`blogs`)과 DB 그룹 코드(`blog`) 차이는 `config/note.php`의 `group` 매핑으로 해소
- slug가 실제 카테고리 코드와 불일치하면 404 처리
- 목록 타이틀은 카테고리별 동적 표기(`개발 글`, `여행 글`), 전체는 `전체 글`

### 18.4 목록 카드 UX 개선

- 목록 시간 표기를 절대시각에서 상대시간으로 변경(예: `3분 전`, `1시간 전`)
- 썸네일 미등록 글은 기본 이미지(`public/images/no_image.png`) 노출
- 카드 내 `더보기`는 링크(`<a>`) 대신 버튼 + 스크립트 이동으로 통일
- 모바일/PC에서 시간과 더보기 버튼 라인 정렬 보정

### 18.5 목록 팝업 상세(AJAX)

- 목록 아이템 클릭 시 팝업 상세를 AJAX로 조회
- 목록 조회 API는 목록 데이터만 반환하고, 상세는 별도 상세 API 호출로 분리
- 팝업 열림 시 배경 블러/오버레이가 헤더 포함 전체 영역에 적용되도록 z-index 및 DOM 위치 조정
- 공통 AJAX 모듈(`requestAjax`) 사용으로 로딩바 노출 일관성 확보(목록 조회/더보기/상세/삭제/공개설정)

### 18.6 팝업 액션 정책

- 수정: 상세 페이지(수정 폼)로 이동
- 삭제: 팝업 내 confirm 후 AJAX soft delete 처리, 성공 시 목록 카드/카운트 즉시 갱신
- 공개설정: 팝업에서 즉시 토글 처리(AJAX)
- 권한/상태에 따라 수정/삭제 버튼 표시 조건을 동적으로 재계산

### 18.7 권한/노출 정책 보강

- 카테고리 화면에서는 admin 권한이 아닌 경우 상단/하단 작성하기 버튼 비노출
- 목록/상세 조회 모두 admin이 아니면 `use_flag = Y` 글만 노출하고, 비공개 글 상세 접근은 404 처리
- 삭제는 admin만 가능하며, 공개중(`Y`)인 글은 바로 삭제하지 않고 비공개(`N`) 상태에서만 삭제 허용
- 공개상태 변경 직후 목록 팝업 액션 버튼 상태(수정/삭제)가 즉시 반영되도록 클라이언트 상태 갱신

### 18.8 상세 페이지 메타/OG 상속 구조

- 레이아웃 메타 태그를 `@yield(..., 기본값)` 구조로 변경해 페이지별 override 지원
- 적용 파일: `resources/views/layouts/app.blade.php`
- 상세 페이지(`resources/views/blogs/show.blade.php`)는 제목/설명/이미지를 게시글 기준으로 override
- `og:image`는 `og_image_path`가 있으면 해당 URL을 사용하고, 없으면 썸네일 URL, 둘 다 없으면 기본 OG 이미지(`images/og/001.png`)를 사용

### 18.9 운영 로그 보강

- 블로그 서비스에서 목록 조회/단건 조회 로그 추가(`Log::info`)
- 로그 필수 필드로 `ip` 포함 여부 점검 및 일관성 유지
- 히스토리 테이블 기록과 별개로 운영 추적 로그를 동일 패턴으로 보강
- 프록시 환경에서는 `app/Support/RequestIp.php`로 실클라이언트 IP를 우선 추출해 저장

### 18.10 수정 폼/편집 UX 보강

- 등록/수정 화면은 `resources/views/blogs/create.blade.php` 단일 뷰를 재사용
- 수정 진입 시 기존 썸네일 파일명/보기 URL/기존 태그를 preload 해 편집 컨텍스트 유지
- 수정 화면에서는 공개여부(`usg_flag`) 라디오를 별도로 노출하고, 등록 시 기본 비공개로 시작
- 기존 썸네일 삭제와 개별 태그 삭제는 각각 AJAX 엔드포인트로 처리해 전체 폼 제출 없이 즉시 반영

### 18.11 태그/리소스 정리 정책

- 태그 입력은 `#`, `,`, 중복 공백을 정규화해 저장하고, 중복 태그는 클라이언트에서 즉시 차단
- 태그 삭제/글 수정/글 삭제 후 더 이상 연결이 없는 orphan 태그는 soft delete 처리
- 동일 태그명이 다시 사용되면 `withTrashed()` 조회 후 restore 방식으로 재사용
- 글 삭제 시 썸네일 파일, 태그 매핑, orphan 태그 정리를 트랜잭션 안에서 함께 처리

### 18.12 관련 핵심 파일

- 컨트롤러: `app/Http/Controllers/NoteController.php`
- 서비스: `app/Services/NoteService.php`
- 요청검증: `app/Http/Requests/Notes/IndexNoteRequest.php`
- 요청검증(등록/수정): `app/Http/Requests/Notes/StoreNoteRequest.php`, `app/Http/Requests/Notes/UpdateNoteRequest.php`
- 레포지토리: `app/Repositories/NoteRepository.php`
- 태그 레포지토리: `app/Repositories/NoteTagRepository.php`, `app/Repositories/NoteTagMapRepository.php`
- 정책/콘텐츠 처리: `app/Policies/NotePolicy.php`, `app/Support/EditorContentProcessor.php`
- 목록 화면: `resources/views/blogs/index.blade.php`
- 상세 화면: `resources/views/blogs/show.blade.php`
- 등록/수정 화면: `resources/views/blogs/create.blade.php`
- 레이아웃: `resources/views/layouts/app.blade.php`
- 스크립트: `public/js/blog.js`
- 스타일: `public/css/blog.css`

## 19. 에이전트 작업 규칙

프로젝트 루트의 `AGENTS.md`는 모든 에이전트가 작업 전에 확인하는 공통 안내 문서입니다.
요청 내용을 분석한 뒤 해당하는 `agent_rules/` 규칙 문서를 읽고, 작업 계획과 영향 범위를 확인한 후 구현합니다.

### 19.1 적용 순서

1. 루트 `AGENTS.md`에서 공통 작업 절차와 적용 기준을 확인합니다.
2. 작업 영역에 맞는 `agent_rules/*.md` 문서를 확인합니다.
3. 여러 영역에 걸친 작업은 관련 규칙을 모두 적용하며, 기능별 규칙이 공통 규칙보다 우선합니다.
4. 공통 규칙은 현재 Migration, 코드, Blade/CSS/JS에서 확인한 패턴을 기준으로 적용하며, 혼재된 구현을 임의로 하나의 방식으로 통일하지 않습니다.

### 19.2 현재 규칙 파일

- `agent_rules/backend.md`
  - PHP/Laravel 환경, Route/Middleware, Controller-Service-Repository, FormRequest/Policy, DB·Model, 트랜잭션·이력·Queue 규칙

- `agent_rules/frontend.md`
  - Blade/Layout, Bootstrap 5, 공통 CSS/JS, 목록·폼·반응형 UI, jQuery/AJAX 규칙

- `agent_rules/mcp.md`
  - MCP Tool/API, OAuth/JWT 인증, Tool 정의, 권한, Validation, Logging, Pagination 규칙

- `agent_rules/board.md`
  - 게시판 CRUD, 권한, 히스토리, 로그, 페이징, 메일 규칙

- `agent_rules/note.md`
  - 노트 메뉴 구조, 라우팅, 권한, 썸네일, 해시태그, 히스토리 규칙

- `agent_rules/adsense.md`
  - AdSense 로더, 자동광고, iOS PWA safe-area, 광고 DOM 비개입, 콘솔 기반 배치 제어 및 검증 규칙

### 19.3 공통 상단 이동

- 맨 위로 버튼은 스크롤 거리에 따라 0.7~1.6초 동안 이동하며, 동작 줄이기 설정에서는 즉시 이동합니다.

## 라라벨 크론탭 등록(통계 집계)

### 서버 크론 등록 (Ubuntu)

```bash
crontab -e
```

추가:

```bash
* * * * * cd /[프로젝트경로] && php artisan schedule:run >> /dev/null 2>&1
```

예시:

```bash
* * * * * cd /var/www/th-study && php artisan schedule:run >> /dev/null 2>&1
```

### 수동 실행 방법

```bash
# 오늘 집계
php artisan stats:aggregate-daily

# 전날 집계 (Ubuntu)
php artisan stats:aggregate-daily $(date -d "yesterday" +%F)

# 전날 집계 (직접 입력 예시: YYYY-MM-DD 권장)
php artisan stats:aggregate-daily 2026-03-01

# 스케줄 트리거 수동 실행
php artisan schedule:run
```

집계 기준:
- `stats:aggregate-daily`는 `access_logs` + `conversion_logs`를 병합해 `daily_page_stats.conversion_count`까지 함께 반영합니다.

### 서버에서 크론 실행 로그 확인

```bash
# 1) cron 데몬 로그 실시간 확인
sudo journalctl -u cron -f

# 2) syslog에서 CRON 실행 이력 확인
sudo grep CRON /var/log/syslog | tail -n 100

# 3) Laravel 애플리케이션 로그 확인
tail -f /var/www/th-study/storage/logs/app.log
# 또는
tail -f /var/www/th-study/storage/logs/laravel.log

# 4) 스케줄 커맨드 출력 로그(일자별 파일)
tail -f /var/www/th-study/storage/logs/schedule-stats-$(date +%F).log
tail -f /var/www/th-study/storage/logs/schedule-logs-cleanup-$(date +%F).log
```

### 스케줄 출력 파일 정책

- `stats:aggregate-daily` 출력: `storage/logs/schedule-stats-YYYY-MM-DD.log`
- `logs:cleanup` 출력: `storage/logs/schedule-logs-cleanup-YYYY-MM-DD.log`
- 앱 로그 파일은 서버 설정에 따라 `app.log` 또는 `laravel.log`를 사용합니다.
- 날짜 인자는 `YYYY-MM-DD` 형식을 권장합니다. (예: `2026-03-01`)
## OG 이미지 확장 메모

- 노트 생성/수정 시에는 일반 썸네일만 먼저 저장하고, 공유용 OG 이미지는 `NoteImageProcessingJob`으로 큐에 분리합니다.
- OG 이미지 Job은 DB 트랜잭션 커밋 후 `afterCommit()`으로 등록되어, 롤백된 데이터 기준으로 이미지가 생성되지 않도록 처리합니다.
- Job 내부에서는 현재 `thumbnail_path`와 Job의 원본 경로를 비교해 오래된 Job이 최신 이미지를 덮어쓰지 않도록 막습니다.
- OG 이미지 생성은 `Intervention Image` + `ImageManager::gd()`를 사용하며, 성공 후에만 `og_image_path`를 갱신하고 이전 OG 파일을 정리합니다.
- `gd` 확장은 공유용/썸네일 생성에 필요하므로 `php.ini`에서 활성화 여부를 확인해야 합니다.
- `orient()`로 사진 방향 보정을 하므로 `exif` 확장도 같이 활성화해 두면 모바일/휴대폰 사진 업로드 시 원본 방향을 더 안정적으로 적용할 수 있습니다.

## 개사전 MCP

티에이치스터디 개사전은 `dog_dictionaries`와 노트 매핑을 통해 개인 용어와 관련 노트를 관리합니다. MCP API는 `POST /api/mcp/tools/dog-dictionaries` 계열 엔드포인트로 검색·단건 조회·등록·수정·삭제·노트 연결·작업 이력 조회를 제공합니다. 변경 작업은 관리자 권한과 검증된 `agent_name`이 필요하고, 다건 등록은 전체 트랜잭션으로 처리됩니다. `term`은 일반 인덱스를 사용하므로 하나의 명칭을 여러 의미로 등록할 수 있으며, 작업 이력에는 실제 DB 컬럼인 `request_user_idx`로 요청 사용자를 기록합니다.

### AI 콘텐츠 관리 MCP

AI 다이어리·실시간 키워드·플랫폼별 포스팅 이력은 MCP Controller, FormRequest, Resource, Service, Repository 계층으로 분리되어 있습니다. AI 다이어리는 사용자 소유 기본·상세 기록으로 나뉘고, 실시간 키워드는 조사 그룹과 개별 결과로 분리하며, 포스팅 이력은 플랫폼별 발행 데이터를 관리합니다.

DB 연결의 `th_` prefix는 실제 물리 테이블명에 한 번 적용합니다. Migration과 Model 및 pivot 이름에는 prefix를 포함하지 않으며, 작업 이력의 `target_table` 값에는 실제 `th_...` 테이블명을 저장합니다.

- Controller는 검증된 요청을 Service에 전달하고 Resource 기반 응답과 페이지네이션을 조립합니다.
- Service는 사용자 식별, 트랜잭션, 업무 로그와 흐름만 담당하며 직접 Model을 조회·생성하지 않습니다.
- Repository는 필요한 컬럼을 `select([...])`로 명시하고, 필요한 관계만 `with()`로 조회하며 저장·조회 DB 로직을 담당합니다.
- 실시간 키워드 그룹과 상세 결과는 별도 Resource로 응답합니다. 그룹은 `trending_keyword_group_idx`를 PK로, 상세는 `trending_keyword_idx`를 PK와 `keyword_group_idx`를 부모 FK로 반환합니다. 그룹 응답은 조사 일자·제목·분류·요약·의견을 포함하고, 상세 응답은 예상 유입·수익 잠재력·선정 이유·핵심 콘텐츠·작성 방향·유입 유형·출처·코멘트 등 추천 정보를 포함합니다. 단건 변경과 일괄 등록 응답도 해당 Resource를 사용하며, 기존 그룹 ID alias `trending_keyword_idx`는 호환용으로 유지합니다.
- 그룹과 상세 Resource의 감사 사용자 IDX 및 `*_datetime` 필드는 같은 이름과 애플리케이션 시간대의 `Y-m-d H:i:s` 형식을 사용합니다. 그룹 `research_date`는 `Y-m-d` 날짜 전용 값입니다. 선택 입력 필드의 값이 없으면 응답에 null을 포함합니다.
- 요청 단계에서 대상 존재 여부와 소유권을 먼저 검증하고 Repository도 소유권 조건을 포함해 조회합니다. 삭제된 상위 다이어리 아래의 상세 삭제는 삭제 전용 조회에서 `withTrashed()`를 적용해 상위 다이어리 소유권을 확인합니다.
- 수정·삭제와 자식 등록은 요청 단계에서 대상 존재 여부 및 인증 사용자 소유권을 확인합니다. 대상이 없거나 소유하지 않은 경우 내부 예외를 노출하지 않고 `success: false`, HTTP 422와 대상별 한글 검증 오류를 반환합니다.
- 삭제 감사 사용자 IDX를 저장한 뒤 Model의 `delete()`를 호출해 `delete_datetime`을 Soft Delete가 기록합니다. 삭제 Tool 응답의 Resource에도 삭제 시각을 포함합니다.
- 기본 다이어리 응답은 기본 필드만 반환하고 `ai_diary_idx`를 기본 레코드 PK로 사용합니다. 상세 응답은 `ai_diary_detail_idx`를 상세 PK, `diary_idx`를 상위 다이어리 FK로 사용하며, `ai_diary_idx`도 같은 부모 FK를 가리키는 기존 호환 alias입니다. 기본 다이어리에는 저장되지 않는 `agent_name`을 반환하지 않습니다.
- `conversation_date`는 `YYYY-MM-DD` 날짜 전용 값이며, `*_datetime`은 기존 `Y-m-d H:i:s` 형식을 유지하고 애플리케이션 시간대를 적용합니다. 공통 AI 작업 이력 Tool은 요청 사용자 기준으로 필터 없는 전체 이력, `target_table` 기준 도메인 전체 이력, `target_table`과 `target_idx` 기준 특정 대상 이력을 페이지 단위로 조회합니다. 도메인 간 PK 중복을 막기 위해 `target_idx` 단독 입력은 허용하지 않습니다. 이력 테이블을 직접 조회하므로 삭제된 원본의 이력도 유지됩니다. 개사전 이력의 기존 `target_table` 값 `dog_dictionaries`와 배열형 대상 식별자를 유지합니다.
- 관련 구현은 `app/Http/Controllers/Mcp/Tools`, `app/Http/Requests/Mcp/Tools`, `app/Http/Resources/Mcp/Tools`, `app/Services/Api`, `app/Repositories/Api`에서 확인할 수 있습니다.

AI 콘텐츠 변경 작업은 다이어리·키워드·포스팅 이력의 소유권을 인증 사용자 기준으로 확인하고, 변경 전·후 상태를 공통 `ai_agent_job_histories`에 기록합니다. MCP Tool 정의는 `mcp/tools/ai_content.json`에 분리하며, Tool JSON·Route·Controller·Request·Service·Repository·Resource의 정합성을 함께 유지합니다.
