# 큐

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
```
