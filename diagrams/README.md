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

### VS Code에서 빠르게 확인

VS Code에서 Markdown 파일을 열고 `Ctrl+Shift+V`로 미리보기를 한다. ERD는 화면 너비에 맞춰 강제로 축소하지 않도록 설정되어 있으므로, 큰 다이어그램은 미리보기 영역의 가로·세로 스크롤을 사용한다.

기본 Markdown 미리보기는 Mermaid SVG의 확대·축소와 마우스 드래그 이동을 안정적으로 제공하지 않는다. 따라서 다음 순서로 사용하는 것을 권장한다.

1. 구조를 빠르게 확인할 때는 VS Code 기본 Markdown 미리보기를 사용한다.
2. 전체 ERD를 탐색하거나 특정 테이블을 찾을 때는 Mermaid 미리보기 확장을 사용한다. 확장을 설치한 뒤 명령 팔레트에서 Mermaid 미리보기 명령을 실행하고, 마우스 휠 확대·축소와 드래그 이동을 지원하는지 확인한다.
3. 확장 설치가 제한된 환경에서는 Mermaid Live Editor에 Mermaid 코드 블록의 내용만 붙여 넣어 확대·축소와 이동을 사용한다. 외부 서비스에 스키마를 전송할 수 없는 환경에서는 이 방법을 사용하지 않는다.

### 파일 선택 기준

- `00-overview.md`: 컬럼을 줄인 전체 관계 요약
- `01-full-erd.md`: 전체 테이블과 컬럼을 확인할 때 사용하는 상세 ERD
- `02-auth.md` ~ `07-queue.md`: 업무 영역별로 빠르게 탐색할 때 사용하는 ERD

각 ERD는 읽기 쉬운 세로 배치를 기본으로 하며, 원본 테이블명·컬럼명·타입·PK·UK·논리 관계는 변경하지 않는다. 다크 모드와 라이트 모드의 충돌을 피하기 위해 Mermaid 기본 테마 색상을 강제하지 않는다.

## 작성 및 유지보수 기준

- 실제 테이블명과 컬럼명을 유지한다.
- PK, UK와 논리 참조를 구분한다. 물리 FK는 검증 후 표기한다.
- 점선은 비식별 관계, 실선은 식별 관계를 나타낸다. FK 제약 유무와는 별개다.
- 자료형은 원문 Laravel 타입을 기반으로 Mermaid 호환 표기로 변환한다.
- 스키마 변경 시 전체 및 영역별 ERD를 함께 갱신한다.
- ERD 외 영역은 실제 코드 분석 후 작성한다.

기준: 제공된 Database Schema 문서(mysql, th_ prefix). 실제 DB 및 마이그레이션은 직접 검증하지 않았다. 관계는 원문 관계 요약의 논리 참조이며 물리 FK를 의미하지 않는다. 카디널리티는 컬럼의 null 허용 및 키 정보에 따른 설계상 해석이다. post_histories의 table_name에 따른 참조 대상 분기는 미확인이다. 원문에 명시되지 않은 관계는 생략한다.
