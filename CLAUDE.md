
# CLAUDE.md

@AGENTS.md

## Claude Code 작업 규칙

- AGENTS.md의 모든 규칙을 TH-STUDY 프로젝트의 최상위 작업 지침으로 적용한다.
- AGENTS.md에서 Codex를 지칭하는 표현은 Claude Code에도 동일하게 적용한다.
- 사용자 요청을 받으면 관련 규칙과 기존 구현을 먼저 확인한다.
- 작업 계획을 작성하고 사용자의 명시적인 승인을 기다린다.
- 사용자가 정확히 `진행`이라고 입력하기 전에는 파일 생성, 수정, 삭제 및 데이터베이스 변경을 하지 않는다.
- 승인받은 작업 범위만 수정한다.
- agent_rules/ 문서는 작업에 해당하는 문서만 선택적으로 읽는다.
- Migration 변경 시 database_schema.md를 반드시 동기화한다.
- 기능 변경 시 README.md, agent_rules/ 및 포트폴리오 문서의 반영 필요 여부를 확인한다.
- 작업 완료 후 테스트, Git diff, 영향 범위를 검증하고 결과를 보고한다.
- 사용자 요청 없이 Git commit, Git push 및 운영 데이터 변경을 하지 않는다.
