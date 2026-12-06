# TH-STUDY 프론트엔드 개발 규칙

## 작업 전 기존 구현 확인

- 화면을 수정하기 전 대상 Blade와 가장 가까운 목록·상세·폼의 Blade, CSS, JavaScript 호출 흐름을 실제로 확인한다.
- 기존 공통 컴포넌트와 helper가 있으면 입력 조건, 빈 상태, 오류 처리, 반응형 동작을 확인한 뒤 재사용한다.
- 계획이 필요한 작업은 참고한 파일과 적용할 UI·상호작용 패턴을 계획에 명시한다.

## 1. 적용 원칙

- 현재 Blade, public CSS/JS, Bootstrap 5 구현을 우선한다.
- 기능 전용 UI 규칙은 `board.md`, `note.md`에 유지한다. 이 문서는 Layout, Blade, 폼, 목록, 공통 JS처럼 여러 화면에서 쓰이는 패턴만 다룬다.
- Bootstrap 5를 우선 사용하되, 이미 존재하는 `board.css`, `blog.css`, `intro/*` 등 프로젝트 CSS와 충돌하지 않게 확장한다.

## 2. Layout과 Blade 구조

- 일반 화면은 `@extends('layouts.app')`을 사용한다.
- `layouts.app`은 header, menu, note sidebar, footer, back-to-top, splash, PWA popup을 include하고 `@yield('content')`로 본문을 렌더링한다.
- 페이지 제목은 `@section('title', '...')`로 설정한다. SEO/OG 값이 필요한 화면은 Layout에 있는 `meta_*`, `og_*` section을 사용한다.
- 페이지별 stylesheet/script 외부 파일은 `@push('styles')`, `@push('scripts')`로 추가한다. Layout의 `@stack()` 위치를 따른다.
- 화면별 동작은 `@section('script')` inline script로도 구현되어 있다. 기존 화면을 수정할 때는 해당 화면의 방식과 기능 복잡도를 기준으로 유지한다.
- Blade는 Controller 또는 Service에서 완성해 전달한 값을 출력하는 역할에 집중한다. Blade에서는 `{{ $value }}` 형태의 값 출력과 `@if`/`@else`, `@foreach`/`@forelse` 같은 단순 조건·반복만 사용한다.
- Blade 안에 `@php` 블록을 작성하지 않는다. 형변환, `data_get()`, null fallback, 삼항연산자, URL 조립, 문자열 결합·정규화, 상태값·표시 문구·CSS class 변환, 이미지 여부 판단, 날짜 포맷, JSON/Base64 변환 등의 PHP 로직은 Controller 또는 Service에서 처리한다.
- Blade에 전달하는 view data는 별도 가공 없이 바로 출력하거나 단순 조건식에 사용할 수 있는 최종 형태여야 한다. 예를 들어 total은 `{{ $total }}`, URL은 `{{ $showUrl }}`, 상태 class는 `{{ $visibilityClass }}`처럼 출력한다.
- 기존 Blade에 PHP 가공 로직이 있더라도 새 작업에서 그대로 복사하지 않는다. 수정 범위와 관련된 로직은 백엔드 계층으로 이동하고, 범위를 크게 넓혀야 한다면 계획에 별도로 명시한다.

## 3. 공통 자산과 CSS / JS 파일

- 공통 자산은 `partials/head-styles.blade.php`, `partials/head-scripts.blade.php`에서 관리한다.
- Bootstrap 5, jQuery, `common.js`, PWA script, Toast UI Editor, Flatpickr가 실제 공통 자산으로 로드된다.
- 공통 스타일은 `public/css/common.css` 등, 기능별 스타일은 `board.css`, `blog.css`, `intro/*.css`처럼 분리되어 있다. 기능 전용 스타일은 기존 파일이 있으면 그 파일에 추가한다.
- `<style>` 태그는 blog 목록, readme, MCP 로그인 등 일부 화면에 존재한다. 따라서 전면 금지하지 않으며, 공통화 가능한 스타일 또는 규모 있는 기능 스타일은 기존 CSS 파일로 분리할지 먼저 검토한다.
- Vue/React 사용처는 현재 확인되지 않았다. Blade + public JS/jQuery 방식을 기본 전제로 한다.

## 4. Bootstrap Layout과 반응형

- Layout 본문은 `container-fluid`, `row`, Bootstrap grid를 사용한다. 관리자·게시판 중심 화면은 `col-12 col-lg-8 mx-auto` 구성이 반복된다.
- Header와 side menu는 desktop/mobile을 분리한다. desktop에는 `d-none d-lg-*`, mobile에는 navbar/offcanvas를 사용한다.
- 목록 테이블의 모바일 대응은 `table-responsive`보다 `board-table-wrap`과 공통 JS의 가로 드래그 처리를 주로 사용한다.
- board 계열에서 모바일 숨김은 `board-col-hidden`, 말줄임은 `board-ellipsis`/`board-ellipsis-mobile`, 줄바꿈 방지는 `text-nowrap`를 사용한다. 이 클래스는 board 계열 UI에 한정해 사용한다.

## 5. 목록 / 상세 / 폼 UI

- board 계열 목록은 대체로 `board-card` → 제목/검색 영역 → `board-table-wrap` + Bootstrap table → `board-pagination` 순서다.
- 목록은 `@forelse`/`@empty`로 빈 상태를 출력하고, `{{ $items->links() }}`를 pagination nav 안에 렌더링한다. 빈 상태에서는 빈 행만 남기지 말고, 목록 도메인에 맞는 안내 문구(예: `등록된 공지 내역이 없습니다.`)를 테이블의 모든 표시 열에 걸쳐 중앙에 표시한다. 반응형으로 열을 숨기는 테이블은 기존 `updateEmptyRowColspan()`을 사용해 안내 문구의 `colspan`을 표시 열 수와 맞춘다.
- 상세 화면은 Bootstrap spacing, `form-label`, `bg-light`, `rounded-3` 등을 조합해 읽기 전용 필드를 구성한다.
- 등록/수정은 공용 Blade를 쓰는 기능이 있다. 유사 기능이 이미 공용 Blade라면 mode 변수와 action/method 분기로 같은 구조를 유지한다.
- 버튼은 Bootstrap `btn` 계열을 사용하고, 상태는 `badge`와 기존 도메인 class(`use-flag` 등)를 함께 사용한다.

## 6. Form / Validation Message

- Blade form에는 `@csrf`를 사용하고 PUT/PATCH/DELETE는 필요한 `@method()`를 추가한다.
- 기존 입력값은 `old('field', $model->field ?? '')` 형태로 유지한다.
- 필드 오류는 `@error('field')`, `is-invalid`, `invalid-feedback`을 조합해 표시하는 패턴이 많다.
- 검색·등록/수정 화면에는 `$errors->any()` alert가 사용되며, 성공 메시지는 주로 `session('status')` alert로 표시한다.
- form label은 `form-label`, 보조 설명은 `small text-secondary` 조합이 반복된다.

## 7. JavaScript / AJAX

- 일반 이벤트 바인딩은 jQuery `$(function () {})`와 `.on('click', ...)`가 주류다.
- AJAX는 `common.js`의 `window.requestAjax()` 래퍼를 우선 사용한다. URL, method, data, `X-CSRF-TOKEN`, success/error callback을 기존 호출 형태에 맞춰 전달한다.
- 공통 `requestAjax()`는 loading UI를 연동한다. 새 AJAX에서 별도 loading 구현을 만들기 전 기존 래퍼 사용 가능 여부를 확인한다.
- 저장 form은 화면별 `isSubmitting` 상태와 submit button disable로 중복 제출을 막는 구현이 있다. 유사한 저장 form에는 기존 패턴을 따른다.
- 삭제·공개 여부 변경 등 위험한 동작은 기존 화면처럼 `confirm()` 후 AJAX 또는 form submit을 수행한다.
- `common.js`에는 loading modal, table 가로 드래그, 날짜 선택기, offcanvas/overlay 정리, 공유 기능이 있다. 같은 동작은 새 중복 구현보다 기존 helper 사용을 우선 검토한다.
- 공통 맨 위로 버튼은 `common.js`의 거리 기반 애니메이션을 사용하고, `prefers-reduced-motion` 환경에서는 즉시 이동한다.

## 8. 이미지와 기능 전용 UI

- 노트 목록은 `thumbnail_path`가 없을 때 `images/no_image.png`를 기본 이미지로 사용한다.
- 노트 등록/수정은 파일 input, 기존 이미지 정보, AJAX 썸네일 삭제, Toast UI Editor를 사용한다. 이는 노트 전용 구현이므로 다른 화면에 공통 규칙으로 강제하지 않는다.
- 블로그 목록/상세의 AJAX 더 보기·상세 modal은 `blog.js`와 관련 Blade의 기존 payload 형식을 따른다.

## 9. 접근성

- 공통 화면에는 `aria-label`, `aria-expanded`, `aria-controls`, `role="alert"`, table `scope="col"`, modal의 `aria-*` 속성이 사용된다.
- 새 버튼, collapse, modal, table을 추가할 때는 같은 Bootstrap 접근성 속성과 label 패턴을 적용할 수 있는지 확인한다.
- 현재 전 화면에 동일한 접근성 구현이 적용된 것은 아니므로, 확인되지 않은 별도 표준을 강제 규칙으로 추가하지 않는다.

## 10. PWA / BFCache 페이지 복원 상태

- PWA에서 스와이프로 이전 페이지로 돌아갈 때 페이지가 새로 로드되지 않고 BFCache에서 복원될 수 있으므로, 목록 화면의 이동 상태를 확인한다.
- 목록에서 중복 이동 방지를 위해 `*NavigationStarted` 플래그를 사용하는 경우 `pageshow` 이벤트에서 해당 플래그를 `false`로 초기화한다.
- 목록 → 상세/수정 → PWA 스와이프 뒤로가기 → 다른 행 클릭 흐름을 반드시 테스트한다.
- 목록의 상세/수정 이동은 `data-href`와 JavaScript만 사용하는 방식보다 실제 `<a href>` 링크를 기본 이동 수단으로 사용한다.
- 테이블 row 전체 클릭이 필요한 경우에는 제목 영역에 실제 링크를 두고, row 클릭은 보조 이동 방식으로 구현한다. 링크 클릭이 row 클릭 핸들러와 중복 실행되지 않도록 중첩 interactive 요소를 제외한다.
- 링크 스타일을 기존 화면과 동일하게 유지해야 하는 경우 `text-decoration-none`만 사용하지 않는다. 밑줄 제거와 글자색은 별도 속성이므로 필요한 경우 `text-dark` 등 색상 클래스를 함께 지정한다.
- JavaScript로 row 이동을 보조할 때는 `role="link"`, `tabindex="0"`, Enter/Space 키보드 동작을 적용하고, `window.location.assign()` 호출 전 중복 이동을 방지한다.
- 이동 직전에 `window.hideLoading({ force: true })`를 호출할 때는 함수 존재 여부를 확인한다. 로딩 모달이나 블로커가 페이지 이동을 가리지 않도록 한다.
- standalone PWA에서는 PWA splash와 공통 초기 loading modal을 중복 표시하지 않는다. 초기 화면을 담당하는 UI가 터치 입력을 불필요하게 차단하지 않는지 확인한다.
- 목록 화면의 이동은 일반 웹 브라우저와 standalone PWA에서 각각 첫 클릭, 빠른 연속 클릭, 링크 직접 클릭, row 빈 영역 클릭, 뒤로가기 복원 후 재클릭을 테스트한다.

### 공통 링크 전역 로딩

- 일반 웹과 standalone PWA의 동일 출처 페이지 링크 이동은 `common.js`의 공통 전역 로딩을 사용한다. 해시, Bootstrap 토글, 새 탭, 다운로드, 외부·특수 프로토콜, PWA 이미지 미리보기 링크는 제외하고, BFCache `pageshow`에서 이동 상태와 로딩을 초기화한다.

## 11. SEO Canonical 출력

- 공통 `layouts.app`은 자식 화면이 `canonical_url` section을 제공할 때 canonical 태그를 출력한다. 현재 실제 적용 화면은 블로그 목록과 블로그 상세다.
- Blade에서 도메인, path, query를 조합하거나 canonical 정책을 판단하지 않는다. Controller 또는 관련 백엔드 계층에서 완성한 URL을 section에 값으로 전달한다.
- canonical과 `og:url`은 서로 다른 대표 URL을 가리키지 않도록 함께 확인한다. 목록 페이지의 `og:type`과 상세 페이지의 메타 정책도 기존 화면 기준을 유지한다.
- 블로그 외 새 메뉴에 canonical을 추가하는 요청은 해당 화면만 임의로 수정하지 않는다. 백엔드 canonical 정책과 sitemap·robots 범위를 먼저 분석하고 사용자에게 계획을 보고한 뒤 `진행` 승인을 받아 작업한다.
- 향후 적용 메뉴가 많아지면 공통 레이아웃에 URL 생성 로직을 넣는 방식이 아니라, 백엔드 공통 Service/View Composer가 완성한 값을 레이아웃에서 출력하는 구조를 검토한다.

## 공통 복사 기능

- 화면별 복사 UI는 각 Blade에 두되, 실제 클립보드 처리와 복사 완료 상태 변경은 `public/js/common.js`의 `initCopyButtons(selector, options)`를 사용한다.
- 일반 텍스트는 버튼의 `data-copy-text`, 대상 요소의 텍스트는 `data-copy-target`으로 연결하고, 화면마다 `navigator.clipboard`나 `execCommand('copy')`를 별도로 구현하지 않는다.
- 블로그 목록 모달·상세의 주소 복사, 관리자 유입현황의 IP 복사, 포트폴리오 코드 복사는 같은 helper를 사용한다. 유입경로는 원문 URL이 있을 때 접근페이지와 같은 새 탭 이동 링크로 표시하고 복사 대상으로 만들지 않는다.
- 주소 복사처럼 복사 후 전환 기록이 필요한 화면만 `options` callback 또는 기록 설정을 사용하며, 단순 텍스트 복사에서 전환 로그를 발생시키지 않는다.
- 복사 성공 알림은 클립보드 저장 직후 공통 helper에서 `주소가 복사되었습니다.`로 즉시 표시한다. 전환 기록은 별도 후속 처리이므로 성공 알림을 지연·누락시키거나 전환 기록 실패를 복사 실패로 표시하지 않는다.
- 사용자가 버튼·아이콘을 눌러 복사, 저장, 상태 변경 등 결과를 기대하는 동작은 성공·실패를 `alert()` 등 즉시 확인 가능한 피드백으로 표시한다. 삭제, 로그아웃, 공개 상태 변경처럼 되돌리기 어렵거나 의도가 중요한 동작은 실행 전에 `confirm()`으로 확인한다.
- 동적으로 렌더링되는 모달 버튼은 공통 helper의 위임 이벤트가 유지되도록 기존 초기화 위치와 selector를 확인한다.
- 같은 이동 의미의 링크 아이콘은 화면마다 다른 아이콘 라이브러리를 섞지 않는다. 기존 접근페이지의 인라인 외부 이동 SVG와 크기·stroke를 그대로 재사용한다. 복사 버튼도 테두리 없는 아이콘 버튼으로 두고 `aria-label`과 `title`을 제공한다.
