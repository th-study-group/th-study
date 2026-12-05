# TH-Study 설계 다이어그램

Mermaid 기반 설계 문서를 관리한다. 설치·배포·운영 매뉴얼은 기존 document 폴더에서 관리한다.

## 폴더 구성

| 폴더 | 목적 |
|---|---|
| `architecture/` | 시스템 및 인프라 구조 |
| `erd/` | 데이터베이스 관계도 |
| `flowchart/` | 업무 및 기능 흐름 |
| `sequence/` | API 및 서비스 호출 순서 |
| `class/` | 클래스 관계 |
| `state/` | 상태 전이 |
| `gantt/` | 개발 일정 |
| `gitgraph/` | Git 브랜치 전략 |

## ERD 문서

- [00-overview](erd/00-overview.md)
- [01-full-erd](erd/01-full-erd.md)
- [02-auth](erd/02-auth.md)
- [03-board](erd/03-board.md)
- [04-note](erd/04-note.md)
- [05-web-push](erd/05-web-push.md)
- [06-analytics](erd/06-analytics.md)
- [07-queue](erd/07-queue.md)

## 열람 방법

VS Code에서 Markdown 파일을 열고 Ctrl+Shift+V로 미리보기한다. Mermaid가 표시되지 않으면 지원 버전 또는 Mermaid Markdown 미리보기 확장을 확인한다.

## 작성 및 유지보수 기준

- 실제 테이블명과 컬럼명을 유지한다.
- PK, UK와 논리 참조를 구분한다. 물리 FK는 검증 후 표기한다.
- 점선은 비식별 관계, 실선은 식별 관계를 나타낸다. FK 제약 유무와는 별개다.
- 자료형은 원문 Laravel 타입을 기반으로 Mermaid 호환 표기로 변환한다.
- 스키마 변경 시 전체 및 영역별 ERD를 함께 갱신한다.
- ERD 외 영역은 실제 코드 분석 후 작성한다.

기준: 제공된 Database Schema 문서(mysql, th_ prefix). 실제 DB 및 마이그레이션은 직접 검증하지 않았다. 관계는 원문 관계 요약의 논리 참조이며 물리 FK를 의미하지 않는다. 카디널리티는 컬럼의 null 허용 및 키 정보에 따른 설계상 해석이다. post_histories의 table_name에 따른 참조 대상 분기는 미확인이다. 원문에 명시되지 않은 관계는 생략한다.
