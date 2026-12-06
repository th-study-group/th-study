# TH-STUDY 공통 검증 규칙

## 1. 목적

이 문서는 테스트 명령 목록이 아니라 기능 변경 후 기존 구현과 개발 규칙을 실제로 준수했는지 확인하는 공통 검증 기준이다. 작업 범위에 해당하는 항목만 확인하고, 확인하지 않은 항목은 성공으로 보고하지 않는다.

## 2. 결과 구분

검증 결과는 다음 중 하나로 기록한다.

- **통과**: 확인 명령, 테스트, 코드 검토 또는 실행 결과로 근거가 있음
- **실패**: 기대 결과와 다르거나 오류가 발생함
- **미검증**: 환경·권한·도구 부족 등으로 확인하지 못함
- **해당 없음**: 작업 범위와 직접 관련이 없음

각 결과에는 확인한 파일, 명령, 테스트명 또는 실행 경로를 함께 기록한다.

## 3. 공통 확인

- 관련 `AGENTS.md`, `CLAUDE.md`, `agent_rules`를 확인했는가
- 가장 가까운 기존 구현을 실제 내용까지 확인하고 동일한 패턴을 적용했는가
- 변경 범위가 계획·승인 범위를 벗어나지 않았는가
- `git diff`와 `git diff --check`를 확인했는가
- 테스트 실패나 미실행 검증을 숨기지 않았는가

## 4. 백엔드·API

- Route, Middleware, 인증·권한, Controller, Request, Service, Repository, Model, Resource/응답 연결
- 정상 입력과 필수값 누락·형식 오류·권한 거부·대상 없음·예외 응답
- 기존 로그, Validation 실패 로그, 예외 처리 및 상태 코드
- 다건 처리·중복 방지·트랜잭션·작업 이력·데이터 무결성

## 5. 프런트엔드

- Blade 전달값과 실제 HTML 출력
- 정상·빈 결과·Validation 오류·권한별 UI
- JavaScript 이벤트, AJAX 성공·실패, 공통 helper 호출 조건
- Bootstrap 반응형, 모바일/PWA 및 기존 화면 회귀

## 6. MCP

- Tool JSON 유효성, `mcp/tool.json` 로딩, Tool name·URL·Method·levels
- `annotations`, `inputSchema`, `outputSchema`, `x-meta`와 실제 Backend 정합성
- ToolRunner → Route → Controller → Request → Service → Repository/Resource 흐름
- 조회 조건·정렬·페이지네이션의 실제 지원 여부
- 등록·수정·삭제·연결 Tool의 권한, 중복, 다건 처리, Rollback, 작업 이력
- MCP 전용 API 로그와 기능별 Service 로그
- 일반 계정과 심사 DB 계정의 인증·권한·Tool 조회 분리

## 7. 데이터베이스·문서

- Migration, Model, Repository, `agent_rules/database_schema.md`의 정합성
- DB 변경이 있으면 전체 ERD와 영향받은 업무 영역 ERD 동기화
- 기능 변경이면 README, 포트폴리오, 관련 규칙 문서의 반영 필요 여부
- 문서 경로, 내부 참조, 개인 환경 절대경로 및 오래된 파일명

## 8. 보고 형식

완료 보고에는 작업 범위에 해당하는 검증 항목별로 `통과 / 실패 / 미검증 / 해당 없음`과 근거를 적는다. 실제 실행하지 않은 브라우저·외부 서비스·운영 데이터 검증은 통과로 표시하지 않는다.
