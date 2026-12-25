# TH-STUDY 백엔드 개발 규칙

## 작업 전 기존 구현 확인

- 새 Route, API, Controller, Service, Repository, Request, Resource를 추가하거나 수정하기 전 요청 용어와 가장 가까운 기존 기능을 검색한다.
- 영향 범위에 따라 Route → Middleware/인증 → Controller → FormRequest → Service → Repository/Model → Resource/응답 → 로그·예외 흐름을 실제 코드로 확인한다.
- 프레임워크 기본 관례보다 티에이치스터디의 기존 호출 방식, 컬럼명, 응답 형식, 로그 패턴을 우선한다.
- 계획이 필요한 작업은 참고한 기존 파일과 재사용할 구현 패턴을 계획에 명시한다.
- 신규 또는 변경 기능은 구현 전에 가장 가까운 기존 기능의 실제 Repository, Service, Controller, Request, Resource, Model을 확인하고 메서드명·변수명·PHPDoc·반환 구조·쿼리 작성 방식을 비교한다.
- 기존 구현을 참고할 때는 파일명이나 클래스명만 확인하지 않고, 실제 사용 컬럼·관계·권한·로그·트랜잭션 흐름까지 대조한 뒤 작성한다.
- 여러 기능 또는 여러 파일을 함께 변경하는 경우 작업 시작 전에 요청 범위의 전체 대상 파일을 목록화하고, 대표 파일만 확인한 상태로 전체 구현을 시작하거나 완료 처리하지 않는다.

## 1. 적용 원칙

- 일반적인 Laravel 관례보다 현재 TH-STUDY의 Migration, Model, Route, Service, Repository 구현을 우선한다.
- 기능 구현 전 관련 Migration과 `agent_rules/database_schema.md`를 확인한다. 차이가 있으면 실제 Migration과 현재 코드를 우선한다.
- 이 문서는 현재 반복 사용되는 공통 패턴만 정리한다. 기능 전용 상태값, 이력, 메일 정책은 `board.md`, `note.md`를 따른다.

## 2. 실행 환경

- PHP 8.2 / Laravel 12 / Node 20을 사용한다.
- `composer.json`에는 Laravel, Sanctum, JWT, Swagger, Intervention Image, Web Push 등이 포함되어 있다. 새 패키지 도입 전에는 기존 패키지와 구현 사용처를 먼저 확인한다.

## 3. Route와 Middleware

- Route는 용도별 파일로 분리한다. 기본 web은 `routes/web.php`, 인증은 `routes/auth.php`, 로그인 사용자 기능은 `routes/login.php`, 콘텐츠는 `routes/content.php`, 관리자는 `routes/admin.php`, API/MCP는 `routes/api*.php`와 `routes/mcp.php`를 확인한다.
- `RouteServiceProvider`에서 공통 그룹을 적용한다.
  - 일반 web: `web`
  - 콘텐츠: `web`, `note.slug`
  - 로그인 사용자: `web`, `auth`, `email.verified`
  - 관리자: `web`, `auth`, `email.verified`, `level:admin`, `/admins` prefix, `admins.` name prefix
- `{idx}`는 전역 숫자 패턴이 적용되어 있다. 라우트 파라미터, route name, prefix/group 구조는 유사 기능의 기존 정의를 우선 재사용한다.
- 공통 web middleware에는 CSRF, 세션, 비밀번호 변경 강제, 세션 버전 확인, 접근 로그, Analytics 공유가 포함된다.

## 4. Controller / Service / Repository

- CRUD 도메인은 기본적으로 Controller → Service → Repository로 나눈다.
  - Controller: FormRequest 입력 수신, `validated()`/`safe()` 값 추출, Policy 호출, view/redirect/JSON 응답 조립
  - Service: 도메인 로직, 감사 사용자 정보, 트랜잭션, 로그, Event/Job 호출
  - Repository: Model 생성·수정, 조회·검색·정렬·페이지네이션 쿼리
- Repository가 조회한 Model·Collection은 원본 데이터로 유지하고, URL·날짜·표시값·응답 필드처럼 사용 목적에 맞는 형태로 변환해야 할 경우 Service에서 `map()` 등으로 가공한다. 예를 들어 sitemap은 Repository가 공개 노트의 조회만 담당하고, Service가 각 노트를 `loc`, `lastmod` 값으로 조립한다.
- 클래스, 메서드, 조건문, 배열, 쿼리 체이닝 및 여러 실행문은 멀티라인으로 작성한다. 여러 실행문이나 메서드를 한 줄에 압축하지 않는다.
- 단축 클로저 `fn`을 사용하지 않고 명시적인 `function` 클로저를 사용한다.
- 자동 포맷터 실행만으로 구현 완료 처리하지 않는다. 포맷 후에도 기존 유사 구현과 구조·책임·조회 컬럼·응답을 직접 비교한다.
- 구현 후에는 기존 유사 구현과 신규·변경 파일을 다시 직접 비교하여 구조, 책임 분리, PHPDoc, 줄바꿈·들여쓰기, 메서드명, 반환 방식 및 조회 컬럼의 불일치를 수정한 뒤 재검토한다. 테스트 통과만으로 컨벤션 검증을 대체하지 않는다.
- 메서드 호출이나 인자 목록이 길어 한 줄이 과도하게 길어지는 경우 인자별 또는 의미 단위로 줄바꿈한다. 가로 스크롤 없이 호출 구조와 중첩 관계를 읽을 수 있도록 멀티라인 형식을 유지한다.
- MCP Controller는 가장 가까운 기존 Controller의 OpenAPI 형식을 그대로 따른다. 모든 public API 메서드에 OA attribute가 있는지 확인하고, `requestBody`의 입력 프로퍼티와 응답 `success`, `message`, `data`, 페이지네이션 프로퍼티를 실제 응답과 일치하게 작성한다.
- OpenAPI attribute의 클래스·메서드·프로퍼티·응답 구조도 멀티라인과 기존 들여쓰기를 유지한다. 메서드 하나만 작성한 뒤 끝내지 말고 Controller 전체 메서드의 OA 누락과 축약 정의를 함께 점검한다.
- 단순히 원본 Model 또는 Collection을 전달하는 조회에는 불필요한 `map()`을 강제하지 않는다. Controller와 Blade에는 해당 사용처에서 바로 쓸 수 있는 최종 데이터를 전달하며, 가공 책임을 Repository 또는 Blade로 넘기지 않는다.
- Repository 조회 쿼리는 필요한 컬럼만 `select([...])` 또는 명시적인 `select()`로 지정한다. `select *`에 해당하는 전체 컬럼 조회, `select()` 없이 Eloquent Model의 전체 컬럼을 가져오는 ORM 구성, 사용처와 무관하게 Model 전체를 반환하는 조회는 사용하지 않는다.
- 조회 컬럼이 명시되어 있지 않거나 전체 컬럼을 조회하는 기존 Repository를 발견하면 먼저 사용자에게 알린다. 해당 Repository의 Service, Controller, Resource, Blade/API 등 실제 사용처를 확인하여 필요한 컬럼만 식별하고 `select`에 반영한다. 사용처만으로 필요한 컬럼을 확정할 수 없으면 임의로 전체 컬럼을 허용하지 말고 사용자에게 확인을 요청한다.
- Controller가 Blade를 반환할 때는 화면에서 바로 출력할 수 있도록 fallback, 형변환, URL, 날짜, 상태 문구, CSS class, 표시 여부, JSON/Base64 값 등을 최종 형태로 조립한다. Blade에 데이터 가공 책임을 넘기지 않는다.
- Service와 Repository는 생성자 주입을 사용한다.
- 예외도 존재한다. 인증/비밀번호 재설정 등 일부 Controller는 모델 직접 조회나 Job dispatch를 수행하고, API/MCP는 별도 `Services/Api`, `Repositories/Api`, Resource 계층을 사용한다. 유사 기능의 현재 구조를 확인한 뒤 같은 범위에서 따른다.

## 5. Validation과 권한

- 입력 검증은 `app/Http/Requests`의 FormRequest를 우선 사용한다.
- 다수의 FormRequest는 `failedValidation()`에서 `Log::info()`로 action, model, ip, user_idx, errors를 남긴 뒤 `back()->withErrors()->withInput()`으로 되돌린다.
- FormRequest의 `authorize()` 구현 여부는 현재 혼재되어 있다. 해당 Request와 Controller/Policy 호출 위치를 함께 확인하고 기존 흐름을 유지한다.
- 권한은 `AuthServiceProvider`에 등록한 `User`, `Post`, `Comment`, `Note` Policy를 사용한다. Controller에서는 `$this->authorize()` 또는 사용자 `can()` 확인이 사용된다.
- 관리자/인증/이메일 인증 같은 진입 권한은 route middleware와 Policy를 함께 사용한다.

## 6. Database / Model Convention

- MySQL 연결에는 `th_` table prefix가 설정되어 있다. Migration과 Model의 table name은 prefix를 제외한 이름을 사용한다.
- 일반 업무 테이블의 기본 PK는 대체로 `idx` bigint auto increment다. 사용자 참조와 감사 정보는 `user_idx`, `create_user_idx`, `update_user_idx`, `delete_user_idx`를 사용한다.
- 일반 업무 테이블의 시각 컬럼은 `create_datetime`, `update_datetime`, `delete_datetime`이다. Laravel의 `created_at`/`updated_at`를 임의로 추가하지 않는다.
- `Post`, `Comment`, `GuestPost`, Note 계열처럼 감사·삭제 컬럼을 가진 모델은 `Base`를 상속한다.
  - `Base`는 primary key `idx`, `$timestamps = false`, SoftDeletes, 생성/수정 시각 자동 설정을 제공한다.
  - 삭제 시각은 SoftDeletes가 `delete_datetime`을 사용한다.
- 로그, 통계, push, history, mapping 모델과 `User`는 Base를 상속하지 않는 경우가 있다. 이들은 실제 Model의 `$table`, `$primaryKey`, `$timestamps`, casts, 복합키 처리 등을 그대로 따른다.
- Laravel 인프라 테이블(`jobs`, `failed_jobs`, `sessions`, `password_reset_tokens`)에는 `id`, `user_id`, `created_at` 등이 공존한다. 업무 테이블 규칙을 일괄 적용하지 않는다.

## 7. CRUD 감사 정보와 삭제

- 생성 시 필요한 경우 `create_user_idx`, 수정 시 `update_user_idx`, 삭제 시 `delete_user_idx`를 현재 사용자 idx로 기록한다.
- Base 계열 삭제는 보통 삭제 사용자 정보를 먼저 저장한 뒤 `$model->delete()`로 Soft Delete 한다.
- 인증 사용자 취득은 `Auth::id()`, `auth()->id()`, `$request->user()`가 공존한다. 변경하는 기존 코드의 방식을 유지한다.
- `use_flag` 표현은 도메인별로 다르다. Post는 `0/1`, Note는 Model accessor를 통한 `Y/N` 표현을 사용하므로 서로 변환 규칙을 강제하지 않는다.

## 8. Query / Relation / Pagination

- 일반 조회는 Eloquent를 사용한다. 화면 또는 응답에서 관계를 사용할 때 Repository에서 `with()`로 eager loading 한다.
- 관계 조건 검색에는 `whereHas()`, 선택 조건에는 `when()`, 목록 정렬에는 주로 `orderByDesc('idx')`를 사용한다.
- 집계·업서트 성격의 traffic 처리에는 Query Builder의 `DB::table()`, `selectRaw()`, `upsert()`가 사용된다.
- 목록은 `paginate()`를 사용하고 Controller에서 `$paginator->appends($filters)`로 검색 조건을 유지하는 흐름이 반복된다.
- 페이지 크기는 도메인별로 다르다. 게시판 계열은 보통 20, 노트는 10을 사용한다. 전역 고정값으로 통일하지 않는다.
- `PaginationServiceProvider`와 `config/pagination.php`가 full/simple pagination view를 설정한다. 현재 애플리케이션 코드에는 `simplePaginate()` 사용처가 없다.

## 9. Transaction / Log / Exception

- 기존 공통 로그와 기능별 로그를 대체하거나 생략하지 않는다. 입력 진입, 성공, 검증 실패, 권한 거부, 예외 및 데이터 변경 이력을 작업 특성에 맞게 기록한다.
- 예외 처리는 가까운 기존 기능의 응답 형식과 상태 코드를 따른다. 단순히 `try/catch`를 추가해 원래 오류와 로그를 숨기지 않는다.
- 다건 변경, 중복 방지, 연결 변경 또는 여러 테이블을 함께 갱신하는 작업은 기존 트랜잭션 패턴과 작업 이력 저장 여부를 확인한다.

- 등록·수정·삭제처럼 여러 DB 변경, 감사 정보, 태그/매핑, 이력이 함께 발생하는 Service 작업은 `DB::transaction()`을 사용한다.
- 트랜잭션 이후에만 수행해야 하는 파일 삭제는 `DB::afterCommit()`을 사용한다.
- 주요 Service 흐름은 `Log::info('[Domain][Action] ...', context)`로 기록한다. context에는 해당 도메인의 idx, user_idx, ip 등 추적에 필요한 값을 포함한다.
- 실패 또는 비정상 흐름에는 `Log::warning()` 또는 `Log::error()`가 사용된다. 확인한 정상 흐름 로그는 사용자 식별자·대상 idx·IP 중심이며 비밀번호나 token 원문은 기록하지 않는다. 다만 일부 예외 처리에는 exception message가 기록되므로 민감정보 로그 정책을 별도 공통 규칙으로 단정하지 않는다.
- try/catch는 GuestPost, 회원·비밀번호, MCP 등 일부 흐름에서 사용되지만 모든 CRUD에 공통 적용되어 있지는 않다. 유사 기능의 예외·응답 흐름을 우선한다.

## 10. Event / Queue / File

- Post와 Note 이력은 Service에서 Event를 발행하고 Listener가 history table에 저장한다. Event-Listener 매핑은 `EventServiceProvider`에 명시한다.
- 메일·웹 푸시·노트 이미지 후처리는 `ShouldQueue` Job으로 구현되어 있다. 기존 `SendMailJob`, `SendWebPushJob`, `NoteImageProcessingJob` 사용처를 우선 확인한다.
- 노트 썸네일은 `Storage::disk('public')`을 사용하며 업로드·실제 파일 삭제·후처리 Job이 노트 도메인에 구현되어 있다. 다른 기능에 그대로 일반화하지 않는다.

## 11. Response와 테스트

- 일반 웹 성공 흐름은 `to_route()` 또는 `redirect()->with('status', ...)`를 주로 사용한다.
- AJAX는 `response()->json()`으로 기능에 필요한 값과 `message`를 반환한다. JSON 공통 envelope는 현재 모든 API에 통일되어 있지 않다.
- MCP/API 응답은 해당 Controller, Resource, OpenAPI 정의의 기존 형식을 따른다.
- 현재 tests는 Laravel 기본 예제 수준이며 도메인별 테스트 패턴은 정립되어 있지 않다. 새 테스트 구조를 임의로 규칙화하지 않는다.

## 11.1 AI 콘텐츠 변경 작업

- AI 다이어리, 실시간 키워드, 블로그 발행 이력의 변경 요청은 Controller에서 직접 Model/DB를 조회하지 않고 `Service → Repository` 흐름으로 처리한다.
- 등록·수정·Soft Delete·매핑 변경은 데이터 변경과 `ai_agent_job_histories` 기록을 같은 `DB::transaction()` 안에서 처리한다.
- 작업 이력에는 `target_table`, `target_identifier`, `job_type`, `agent_name`, `before_data`, `after_data`, `job_reason`, `request_user_idx`, `create_datetime`을 기록한다.
- Service와 Repository의 메서드는 기존 Note·개사전 구현과 같은 멀티라인 PHPDoc 형식을 사용하며, 축약 한 줄 메서드와 `fn` 클로저를 사용하지 않는다.

## 12. 운영 Nginx 설정과 검증

- 운영 Nginx 설정은 `/etc/nginx/sites-available/th-study`와 `/etc/nginx/sites-enabled/th-study`의 활성화 상태를 함께 확인한다. 로컬 개발용 Docker Nginx 설정은 사용자가 별도로 요청하지 않는 한 수정하지 않는다.
- 기준 도메인이 `https://www.th-study.com`인 경우 HTTP의 apex/www는 HTTPS www로 이동하고, HTTPS apex는 HTTPS www로 이동하며, 실제 Laravel 서비스 블록의 `server_name`에는 `www.th-study.com`만 둔다.
- 기존 서버 블록에 새 블록을 무조건 추가하지 않는다. `sudo nginx -T`로 전체 활성 설정을 확인하고 동일한 listen 주소에서 `th-study.com` 또는 `www.th-study.com`이 중복 선언되지 않도록 최종 구성을 검토한다.
- 설정 변경 후에는 반드시 `sudo nginx -t`가 성공한 뒤 `sudo systemctl reload nginx`를 실행한다. 문법 검증이 실패하면 reload하지 않는다.
- 반영 후 HTTP apex와 HTTPS apex가 정확히 `301`인지, `Location`이 동일한 path/query를 포함한 HTTPS www인지, HTTPS www가 정상 응답하는지 각각 확인한다.
- `curl`의 리다이렉트 추적 결과에서 apex 요청이 불필요한 다단계 이동 없이 한 번의 리다이렉트로 www에 도달하는지 확인한다.
- Cloudflare 등 프록시를 사용하는 운영 환경에서는 Nginx 검사 성공만으로 완료 처리하지 않는다. 외부 도메인의 실제 상태 코드, `Location`, 최종 URL까지 확인한 뒤 결과를 보고한다.

## 13. SEO Canonical 정책

- 현재 canonical 적용 범위는 블로그 전체·카테고리 목록과 블로그 상세 페이지다. `NoteController`가 `APP_URL` 기준의 완성된 canonical URL을 만들고 블로그 Blade에 전달한다.
- 목록 검색어와 주제 필터 query는 canonical에서 제거한다. 필터가 없는 순수 페이지네이션은 2페이지부터 `page` query를 유지하고, 상세 페이지의 query는 canonical에서 제거한다.
- 블로그 외 공개 메뉴에 canonical을 자동으로 추가하지 않는다. 요청이 들어오면 해당 메뉴의 공개 여부, 검색·필터 query, 페이지네이션, 중복 URL, sitemap, robots, `og:url` 정책과 공통화 필요성을 먼저 확인한다.
- 블로그 외 범위의 canonical 구현은 분석 결과와 수정 대상, 중앙화 구조 도입 여부를 계획으로 보고하고 사용자가 명시적으로 `진행`이라고 승인한 뒤에만 작업한다.
- canonical 대상이 여러 메뉴로 확대되면 공통 Service와 View Composer 등 중앙 생성 구조를 우선 검토한다. 다만 현재 블로그 구현을 승인 없이 전역 구조로 변경하지 않는다.
- canonical URL 조립과 query 정책은 백엔드에서 처리한다. Blade에는 바로 출력할 수 있는 최종 URL만 전달한다.
- 구현 후 기준 도메인, path/query 정책, 페이지당 canonical 1개, `og:url` 충돌 여부, apex → www 301, sitemap·robots 영향을 함께 검증한다.
