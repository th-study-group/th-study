<?php

namespace App\Http\Controllers;

use App\Http\Requests\Notes\DestroyNoteRequest;
use App\Http\Requests\Notes\DestroyNoteTagRequest;
use App\Http\Requests\Notes\DestroyNoteThumbnailRequest;
use App\Http\Requests\Notes\IndexNoteRequest;
use App\Http\Requests\Notes\StoreNoteRequest;
use App\Http\Requests\Notes\UpdateNoteRequest;
use App\Http\Requests\Notes\UpdateNoteUseFlagRequest;
use App\Models\Note;
use App\Services\NoteService;
use App\Support\EditorContentProcessor;
use Illuminate\Support\Str;
use Carbon\CarbonInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

/**
 * 노트(블로그) 컨트롤러
 */
class NoteController extends Controller
{
    public function __construct(
        private NoteService $noteService,
        private EditorContentProcessor $editorContentProcessor
    ) {}

    /**
     * 글 목록 
     *
     * @param Request $request
     * @param string|null $slug
     * 
     * @return View
     */
    public function index(IndexNoteRequest $request, ?string $slug = null)
    {
        $noteGroup = $request->route('group');
        $resolvedSlug = trim($slug ?? '');
        $categoryConfig = config("note.{$noteGroup}", []);
        $categoryCodes = is_array($categoryConfig) ? array_keys($categoryConfig) : [];

        if ($resolvedSlug === $noteGroup) {
            $resolvedSlug = '';
        }

        if ($resolvedSlug !== '' && ! in_array($resolvedSlug, $categoryCodes, true)) {
            abort(404);
        }

        $categoryTitle = (string) data_get($categoryConfig, "{$resolvedSlug}.title", '');
        $listTitle = $resolvedSlug !== '' && $categoryTitle !== '' ? "{$categoryTitle} 글" : '전체 글';
        $listDescription = $resolvedSlug !== ''
            ? (string) config("note.{$noteGroup}.{$resolvedSlug}.description", '')
            : (string) config("note.default_descriptions.{$noteGroup}", '');
        $selectedTopic = trim((string) $request->query('search_topic', $request->query('topic', '')));
        $categoryItems = $this->noteService->getNoteCategories($noteGroup)
            ->map(function ($category): array {
                return [
                    'code' => (string) ($category->code ?? ''),
                    'name' => (string) ($category->name ?? ''),
                ];
            })
            ->values()
            ->all();

        $filters = [
            'search_select_type' => (string) $request->query('search_select_type', 'title'),
            'search_keyword' => trim((string) $request->query('search_keyword', '')),
            'search_topic' => $selectedTopic,
        ];
        $notes = $this->noteService->getNotes(
            $noteGroup,
            $resolvedSlug !== '' ? $resolvedSlug : null,
            $filters,
            10
        );

        if ($request->ajax()) {
            return response()->json($this->buildNoteListResponse($noteGroup, $resolvedSlug, $notes, $filters));
        }

        $initialPayload = $this->buildNoteListResponse($noteGroup, $resolvedSlug, $notes, $filters);

        $categoryTitles = collect($categoryConfig)
            ->pluck('title')
            ->filter(static fn ($title): bool => is_string($title) && trim($title) !== '')
            ->values()
            ->all();
        $seoTitle = $resolvedSlug !== '' && $categoryTitle !== ''
            ? "{$categoryTitle} 블로그"
            : implode('·', $categoryTitles) . ' 블로그';
        $canonicalPath = route("{$noteGroup}.index", ['slug' => $resolvedSlug], false);
        $hasSearchFilter = $filters['search_keyword'] !== '' || $filters['search_topic'] !== '';

        if (! $hasSearchFilter && $notes->currentPage() > 1) {
            $canonicalPath .= '?page=' . $notes->currentPage();
        }

        $canonicalUrl = $this->buildCanonicalUrl($canonicalPath);

        $writeUrl = route("{$noteGroup}.create.blank");
        if ($resolvedSlug !== '') {
            $writeUrl = route("{$noteGroup}.create", ['slug' => $resolvedSlug]);
        }

        $listUrl = route("{$noteGroup}.index", ['slug' => $resolvedSlug]);
        $canManageVisibility = Auth::check() && Auth::user()?->level === 'admin';
        $initialItems = $initialPayload['items'];
        $initialTotal = $initialPayload['pagination']['total'];
        $encodedCategoryItems = base64_encode((string) json_encode(
            $categoryItems,
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
        ));
        $encodedInitialPayload = base64_encode((string) json_encode(
            $initialPayload,
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
        ));

        return view("{$noteGroup}.index", [
            'slug' => $resolvedSlug,
            'listTitle' => $listTitle,
            'listDescription' => $listDescription,
            'seoTitle' => $seoTitle,
            'seoDescription' => $listDescription,
            'ogTitle' => config('app.name') . ' ' . $seoTitle,
            'canonicalUrl' => $canonicalUrl,
            'hasListDescription' => $listDescription !== '',
            'listUrl' => $listUrl,
            'writeUrl' => $writeUrl,
            'initialItems' => $initialItems,
            'initialTotal' => $initialTotal,
            'encodedCategoryItems' => $encodedCategoryItems,
            'encodedInitialPayload' => $encodedInitialPayload,
            'filterBaseUrl' => url($noteGroup),
            'topicsByCategoryUrl' => route("{$noteGroup}.topics.category"),
            'csrfToken' => csrf_token(),
            'canManageVisibility' => $canManageVisibility,
            'canManageVisibilityJavascript' => $canManageVisibility ? 'true' : 'false',
            'searchSelectType' => $filters['search_select_type'],
            'searchKeyword' => $filters['search_keyword'],
            'selectedTopic' => $selectedTopic,
            'blogCssUrl' => $this->buildVersionedAssetUrl('css/blog.css'),
            'blogJsUrl' => $this->buildVersionedAssetUrl('js/blog.js'),
            'adfitPcRectangleUnit' => config('adfit.pc.rectangle.unit'),
            'adfitPcRectangleWidth' => config('adfit.pc.rectangle.width'),
            'adfitPcRectangleHeight' => config('adfit.pc.rectangle.height'),
            'adfitMobileRectangleUnit' => config('adfit.mobile.rectangle.unit'),
            'adfitMobileRectangleWidth' => config('adfit.mobile.rectangle.width'),
            'adfitMobileRectangleHeight' => config('adfit.mobile.rectangle.height'),
            'adfitCommonSquareUnit' => config('adfit.common.square.unit'),
            'adfitCommonSquareWidth' => config('adfit.common.square.width'),
            'adfitCommonSquareHeight' => config('adfit.common.square.height'),
            'adsenseNoteModalTopDisplayAdSlot' => config('adsense.units.note_modal_top_display.ad_slot'),
            'adsenseNoteModalTopDisplayFormat' => config('adsense.units.note_modal_top_display.format'),
            'adsenseNoteModalTopDisplayFullWidthResponsive' => config('adsense.units.note_modal_top_display.full_width_responsive'),
            'adsenseNoteModalRelatedInArticleAdSlot' => config('adsense.units.note_modal_related_in_article.ad_slot'),
            'adsenseNoteModalRelatedInArticleFormat' => config('adsense.units.note_modal_related_in_article.format'),
            'adsenseNoteModalRelatedInArticleLayout' => config('adsense.units.note_modal_related_in_article.layout'),
            'adsenseNoteModalTagsMultiplexAdSlot' => config('adsense.units.note_modal_tags_multiplex.ad_slot'),
            'adsenseNoteModalTagsMultiplexFormat' => config('adsense.units.note_modal_tags_multiplex.format'),
            'adsenseClientId' => config('services.adsense.id'),
            'adsenseBlogLoadMoreDisplayEnabled' => (bool) config('services.adsense.id'),
            'adsenseBlogLoadMoreDisplayAdSlot' => config('adsense.units.blog_load_more_display.ad_slot'),
        ]);
    }

    /**
     * 카테고리별 주제 목록 JSON 조회
     */
    public function getTopicsByCategory(Request $request)
    {
        $noteGroup = (string) $request->route('group');
        $categoryCode = trim((string) $request->query('category', ''));

        if ($categoryCode === '') {
            return response()->json([
                'topics' => [],
            ]);
        }

        $topics = $this->noteService->getNoteTopics($noteGroup, $categoryCode)
            ->map(function ($topic): array {
                return [
                    'idx' => (int) ($topic->idx ?? 0),
                    'name' => (string) ($topic->name ?? ''),
                ];
            })
            ->values()
            ->all();

        return response()->json([
            'topics' => $topics,
        ]);
    }

    /**
     * 상세내역 
     *
     * @param Request $request
     * @param string $slug
     * @param string $idx
     * 
     * @return View 
     */
    public function show(Request $request, string $slug, string $idx)
    {
        $noteGroup = $request->route('group');
        $note = $this->noteService->getNoteDetail($noteGroup, $slug, $idx);

        $relatedNotes = $this->noteService->getLatestRelatedNotes(
            $noteGroup,
            $slug,
            $note->idx,
            $note->topic_idx,
            5
        );
        $contentHtml = $this->noteService->toRenderableHtml($note->content ?? '');
        
        $metaTitle = $note->subject ?? '상세내역';
        $plainContent = trim(preg_replace('/\s+/u', ' ', strip_tags($contentHtml)));
        $metaDescription = $plainContent !== '' ? Str::limit($plainContent, 160) : '상세내역';
        // OG 이미지 URL은 서비스에서 생성하고, 캐시 우회를 위한 v 파라미터까지 포함해서 받습니다.
        $metaImage = $this->noteService->buildMetaImageUrl($note);
        $relatedNoteItems = $this->buildRelatedNoteItems($noteGroup, $slug, $relatedNotes);
        $canonicalUrl = $this->buildCanonicalUrl(route("{$noteGroup}.show", [
            'slug' => $slug,
            'idx' => $note->idx,
        ], false));
        $useFlag = (string) ($note->use_flag ?? 'N');
        $isPublic = $useFlag === 'Y';
        $tagNames = ($note->tags ?? collect())
            ->pluck('name')
            ->filter()
            ->unique()
            ->values()
            ->all();
        $listUrl = route("{$noteGroup}.index", ['slug' => $slug]);

        if ($request->ajax()) {
            return response()->json(
                $this->buildNoteDetailResponse(
                    $request,
                    $noteGroup,
                    $slug,
                    $note,
                    $contentHtml,
                    $relatedNoteItems
                )
            );
        }

        return view("{$noteGroup}.show", [
            'note' => $note,
            'relatedNotes' => $relatedNoteItems,
            'contentHtml' => $contentHtml,
            'hasThumbnail' => ! empty($note->thumbnail_path),
            'thumbnailUrl' => ! empty($note->thumbnail_path)
                ? Storage::url((string) $note->thumbnail_path)
                : null,
            'useFlag' => $useFlag,
            'isPublic' => $isPublic,
            'canManageVisibility' => Auth::check() && Auth::user()?->level === 'admin',
            'visibilityClass' => $isPublic ? 'is-public' : '',
            'useFlagLabel' => (string) config("const.use_flag.{$useFlag}", '-'),
            'displayCreateDatetime' => $note->create_datetime?->format('Y-m-d H:i:s') ?? '-',
            'topicName' => (string) ($note->topic?->name ?? '-'),
            'tagNames' => $tagNames,
            'hasTags' => $tagNames !== [],
            'canDeleteByVisibility' => ! $isPublic,
            'metaTitle' => $metaTitle,
            'metaDescription' => $metaDescription,
            'metaKeywords' => implode(',', $tagNames),
            'metaImage' => $metaImage,
            'metaImageWidth' => 1200,
            'metaImageHeight' => 630,
            'metaUrl' => $canonicalUrl,
            'canonicalUrl' => $canonicalUrl,
            'metaType' => 'article',
            'listUrl' => $listUrl,
            'editUrl' => route("{$noteGroup}.edit", ['slug' => $slug, 'idx' => $note->idx]),
            'deleteUrl' => route("{$noteGroup}.soft.delete", ['slug' => $slug, 'idx' => $note->idx]),
            'useFlagUrl' => route("{$noteGroup}.use_flag.update", ['slug' => $slug, 'idx' => $note->idx]),
            'csrfToken' => csrf_token(),
            'blogCssUrl' => $this->buildVersionedAssetUrl('css/blog.css'),
            'blogJsUrl' => $this->buildVersionedAssetUrl('js/blog.js'),
            'adfitPcRectangleUnit' => config('adfit.pc.rectangle.unit'),
            'adfitPcRectangleWidth' => config('adfit.pc.rectangle.width'),
            'adfitPcRectangleHeight' => config('adfit.pc.rectangle.height'),
            'adfitMobileRectangleUnit' => config('adfit.mobile.rectangle.unit'),
            'adfitMobileRectangleWidth' => config('adfit.mobile.rectangle.width'),
            'adfitMobileRectangleHeight' => config('adfit.mobile.rectangle.height'),
            'adsenseNotePageTopDisplayAdSlot' => config('adsense.units.note_page_top_display.ad_slot'),
            'adsenseNotePageTopDisplayFormat' => config('adsense.units.note_page_top_display.format'),
            'adsenseNotePageTopDisplayFullWidthResponsive' => config('adsense.units.note_page_top_display.full_width_responsive'),
            'adsenseNotePageContentInArticleAdSlot' => config('adsense.units.note_page_content_in_article.ad_slot'),
            'adsenseNotePageContentInArticleFormat' => config('adsense.units.note_page_content_in_article.format'),
            'adsenseNotePageContentInArticleLayout' => config('adsense.units.note_page_content_in_article.layout'),
            'adsenseNotePageBottomMultiplexAdSlot' => config('adsense.units.note_page_bottom_multiplex.ad_slot'),
            'adsenseNotePageBottomMultiplexFormat' => config('adsense.units.note_page_bottom_multiplex.format'),
        ]);
    }

    /**
     * 등록 폼
     *
     * @param Request $request
     * @param string $slug
     * 
     * @return View
     */
    public function create(Request $request, string $slug) : View
    {
        $noteGroup = $request->route('group');
        $this->authorize('create', Note::class);
        $categories = $this->noteService->getNoteCategories($noteGroup);
        $topics = $this->noteService->getNoteTopics($noteGroup, $slug);

        return view("{$noteGroup}.create", [
            'group' => $noteGroup,
            'slug' => $slug,
            'note' => null,
            'editorContent' => $this->editorContentProcessor->sanitizeForEditor((string) old('content', '')),
            'formAction' => route("{$noteGroup}.store", ['slug' => $slug]),
            'categories' => $categories,
            'topics' => $topics,
            'isEditMode' => false,
            'hasSavedThumbnail' => false,
            'savedThumbnailPath' => '',
            'savedThumbnailName' => '',
            'savedThumbnailUrl' => null,
            'initialTagsValue' => old('tags', ''),
            'thumbnailDestroyUrl' => null,
            'tagsDestroyUrl' => null,
        ]);
    }

    /**
     * 등록 처리
     *
     * @param Request $request
     * @param string $slug
     * @return void
     */
    public function store(StoreNoteRequest $request, string $slug)
    {
        $this->authorize('create', Note::class);
        
        $routeName = (string) $request->route()?->getName();
        $noteGroup = strtok($routeName, '.');

        if (empty($noteGroup)) {
            abort(404);
        }

        $note = $this->noteService->createNote($request, $noteGroup, $slug);

        return to_route("{$noteGroup}.show", [
            'slug' => $slug,
            'idx' => $note->idx,
        ]);
    }
    
    /**
     * 수정 폼
     *
     * @return View
     */
    public function edit(Request $request, string $slug, string $idx) : View
    {
        $noteGroup = $request->route('group');
        $note = $this->noteService->getNote($noteGroup, $slug, (int) $idx);
        $this->authorize('update', $note);
        $categories = $this->noteService->getNoteCategories($noteGroup);
        $topics = $this->noteService->getNoteTopics($noteGroup, $slug);
        $savedThumbnailPath = (string) ($note->thumbnail_path ?? '');
        $hasSavedThumbnail = $savedThumbnailPath !== '';
        $existingTags = ($note->tags ?? collect())->pluck('name')->values()->all();
        $initialTagsValue = old('tags', implode(',', $existingTags));
        $editorContent = $this->editorContentProcessor->sanitizeForEditor(
            (string) old('content', $note->content ?? '')
        );

        return view("{$noteGroup}.create", [
            'group' => $noteGroup,
            'slug' => $slug,
            'note' => $note,
            'editorContent' => $editorContent,
            'categories' => $categories,
            'topics' => $topics,
            'formAction' => route("{$noteGroup}.update", ['slug' => $slug, 'idx' => $idx]),
            'isEditMode' => true,
            'hasSavedThumbnail' => $hasSavedThumbnail,
            'savedThumbnailPath' => $savedThumbnailPath,
            'savedThumbnailName' => $hasSavedThumbnail ? basename($savedThumbnailPath) : '',
            'savedThumbnailUrl' => $hasSavedThumbnail ? Storage::url($savedThumbnailPath) : null,
            'initialTagsValue' => $initialTagsValue,
            'thumbnailDestroyUrl' => route("{$noteGroup}.thumbnail.destroy", ['slug' => $slug, 'idx' => $note->idx]),
            'tagsDestroyUrl' => route("{$noteGroup}.tags.destroy", ['slug' => $slug, 'idx' => $note->idx]),
        ]);
    }

    /**
     * 수정 처리 
     *
     * @param Request $request
     * @return void
     */
    public function update(UpdateNoteRequest $request, string $slug, string $idx)
    {
        $noteGroup = $request->route('group');
        $note = $this->noteService->updateNote($request, $noteGroup, $slug, (int) $idx);

        return to_route("{$noteGroup}.show", [
            'slug' => $slug,
            'idx' => $note->idx,
        ]);
    }

    /**
     * 삭제 처리 (soft delete)
     *
     * @param string $idx
     * @return void
     */
    public function destroy(DestroyNoteRequest $request, string $slug, string $idx)
    {
        $noteGroup = (string) $request->route('group');
        $note = $this->noteService->getNote($noteGroup, $slug, (int) $idx);
        $this->noteService->deleteNote(
            $note,
            (int) (Auth::id() ?? 0),
            (string) $request->ip(),
            (string) ($request->userAgent() ?? '')
        );

        return response()->json([
            'message' => '삭제되었습니다.',
        ]);
    }

    /**
     * 썸네일 삭제 (AJAX)
     *
     * @param Request $request
     * @param String $idx
     * @return void
     */
    public function destroyThumbnail(DestroyNoteThumbnailRequest $request, string $slug, string $idx)
    {
        $noteGroup = (string) $request->route('group');
        $note = $this->noteService->getNote($noteGroup, $slug, (int) $idx);
        $this->noteService->destroyNoteThumbnail(
            $note,
            (int) (Auth::id() ?? 0),
            (string) $request->ip(),
            (string) ($request->userAgent() ?? '')
        );

        return response()->json([
            'message' => '썸네일이 삭제되었습니다.',
            'thumbnail_path' => null,
        ]);
    }

    /**
     * 노트 해시태그 삭제 (AJAX)
     *
     * @param DestroyNoteTagRequest $request
     * @param string $slug
     * @param string $idx
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroyTag(DestroyNoteTagRequest $request, string $slug, string $idx)
    {
        $noteGroup = (string) $request->route('group');
        $note = $this->noteService->getNote($noteGroup, $slug, (int) $idx);
        $deletedCount = $this->noteService->destroyNoteTag(
            $note,
            (string) $request->input('tag'),
            (int) (Auth::id() ?? 0),
            (string) $request->ip(),
            (string) ($request->userAgent() ?? '')
        );

        return response()->json([
            'message' => '태그가 삭제되었습니다.',
            'deleted_count' => $deletedCount,
        ]);
    }

    /**
     * 노트 공개여부 설정
     *
     * @param Request $request
     * @param string $slug
     * @param string $idx
     * @return void
     */
    public function updateUseFlag(UpdateNoteUseFlagRequest $request, string $slug, string $idx)
    {
        $noteGroup = (string) $request->route('group');
        $note = $this->noteService->getNote($noteGroup, $slug, (int) $idx);
        $updatedNote = $this->noteService->updateNoteUseFlag(
            $note,
            (int) (Auth::id() ?? 0),
            (string) $request->ip(),
            (string) ($request->userAgent() ?? '')
        );

        return response()->json([
            'use_flag' => $updatedNote->use_flag,
        ]);
    }

    private function buildNoteListResponse(string $group, string $slug, $notes, array $filters): array
    {
        if (! $notes) {
            return [
                'items' => [],
                'pagination' => [
                    'current_page' => 1,
                    'last_page' => 1,
                    'per_page' => 10,
                    'total' => 0,
                    'has_more' => false,
                ],
                'filters' => $filters,
            ];
        }

        $items = $notes->getCollection()->map(function (Note $note) use ($group, $slug) {
            $content = trim((string) ($note->content ?? ''));
            $plainContent = preg_replace('/\s+/', ' ', trim(strip_tags($content))) ?? '';
            $thumbnailUrl = ! empty($note->thumbnail_path)
                ? Storage::url((string) $note->thumbnail_path)
                : asset('images/no_image.png');
            $normalizedThumbnailUrl = strtolower((string) parse_url($thumbnailUrl, PHP_URL_PATH));
            $hasThumbnail = $normalizedThumbnailUrl !== ''
                && ! str_ends_with($normalizedThumbnailUrl, '/images/no_image.png')
                && ! str_ends_with($normalizedThumbnailUrl, '/no_image.png');
            $subject = (string) ($note->subject ?? '');
            $useFlag = (string) ($note->use_flag ?? 'N');
            $isPublic = $useFlag === 'Y';
            $useFlagLabel = (string) config(
                "const.use_flag.{$useFlag}",
                $isPublic ? '공개' : '비공개'
            );
            $showUrl = route("{$group}.show", [
                'slug' => $slug !== '' ? $slug : (string) ($note->categories_code ?? ''),
                'idx' => $note->idx,
            ]);

            return [
                'idx' => (int) $note->idx,
                'subject' => $subject,
                'group_topic_name' => (string) ($note->group_topic_name ?? '-'),
                'create_datetime' => $note->create_datetime?->format('Y-m-d H:i:s') ?? '-',
                'relative_time' => $this->formatRelativeTimeKorean($note->create_datetime),
                'desc' => Str::limit($plainContent, 120),
                'thumbnail_url' => $thumbnailUrl,
                'has_thumbnail' => $hasThumbnail,
                'use_flag' => $useFlag,
                'use_flag_label' => $useFlagLabel,
                'is_public' => $isPublic,
                'visibility_class' => $isPublic ? 'is-public' : 'is-private',
                'show_url' => $showUrl,
                'show_aria_label' => $subject . ' 상세보기',
            ];
        })->values()->all();

        return [
            'items' => $items,
            'pagination' => [
                'current_page' => $notes->currentPage(),
                'last_page' => $notes->lastPage(),
                'per_page' => $notes->perPage(),
                'total' => $notes->total(),
                'has_more' => $notes->hasMorePages(),
            ],
            'filters' => $filters,
        ];
    }

    /**
     * 목록 팝업/상세 AJAX 응답용 노트 상세 페이로드 생성
     *
     * @return array<string, mixed>
     */
    private function buildNoteDetailResponse(
        Request $request,
        string $group,
        string $slug,
        Note $note,
        string $contentHtml,
        array $relatedNoteItems = []
    ): array {
        $user = $request->user();
        $canUpdate = $user ? $user->can('update', $note) : false;
        $canDelete = $user ? $user->can('delete', $note) : false;
        $canUpdateUseFlag = $user ? $user->can('updateUseFlag', $note) : false;

        return [
            'note' => [
                'idx' => $note->idx,
                'subject' => $note->subject ?? '',
                'group_topic_name' => $note->group_topic_name ?? '-',
                'topic_name' => $note->topic?->name ?? '-',
                'create_datetime' => $note->create_datetime?->format('Y-m-d H:i:s') ?? '-',
                'content_html' => $contentHtml,
                'thumbnail_url' => ! empty($note->thumbnail_path)
                    ? Storage::url((string) $note->thumbnail_path)
                    : null,
                'has_thumbnail' => ! empty($note->thumbnail_path),
                'use_flag' => $note->use_flag ?? 'N',
                'use_flag_label' => config("const.use_flag.{$note->use_flag}", '-'),
                'tags' => ($note->tags ?? collect())
                    ->pluck('name')
                    ->filter(static function ($name): bool {
                        return is_string($name) && trim($name) !== '';
                    })
                    ->values()
                    ->all(),
            ],
            'actions' => [
                'show_url' => route("{$group}.show", ['slug' => $slug, 'idx' => $note->idx]),
                'edit_url' => route("{$group}.edit", ['slug' => $slug, 'idx' => $note->idx]),
                'delete_url' => route("{$group}.soft.delete", ['slug' => $slug, 'idx' => $note->idx]),
                'use_flag_url' => route("{$group}.use_flag.update", ['slug' => $slug, 'idx' => $note->idx]),
            ],
            'permissions' => [
                'can_update' => $canUpdate,
                'can_delete' => $canDelete,
                'can_update_use_flag' => $canUpdateUseFlag,
            ],
            'related_title' => ($note->topic?->name ?? '-') . ' 카테고리의 다른 글',
            'related_notes' => $relatedNoteItems,
        ];
    }

    /**
     * 관련 노트 뷰 응답 데이터 변환
     *
     * @param string $group
     * @param string $slug
     * @param \Illuminate\Support\Collection<int, Note> $relatedNotes
     * @return array<int, array<string, mixed>>
     */
    private function buildRelatedNoteItems(string $group, string $slug, $relatedNotes): array
    {
        return collect($relatedNotes)->map(function (Note $related) use ($group, $slug): array {
            return [
                'idx' => (int) $related->idx,
                'subject' => (string) ($related->subject ?? ''),
                'relative_time' => $this->formatRelativeTimeKorean($related->create_datetime),
                'show_url' => route("{$group}.show", ['slug' => $slug, 'idx' => $related->idx]),
            ];
        })->values()->all();
    }

    /**
     * 상대시간 한글 포맷
     */
    private function formatRelativeTimeKorean(?CarbonInterface $dateTime): string
    {
        if (! $dateTime) {
            return '-';
        }

        $diffSec = max(0, (int) $dateTime->diffInSeconds(now(), false));

        if ($diffSec < 60) {
            return '방금 전';
        }

        $diffMin = intdiv($diffSec, 60);
        if ($diffMin < 60) {
            return $diffMin . '분 전';
        }

        $diffHour = intdiv($diffMin, 60);
        if ($diffHour < 24) {
            return $diffHour . '시간 전';
        }

        $diffDay = intdiv($diffHour, 24);
        if ($diffDay < 30) {
            return $diffDay . '일 전';
        }

        $diffMonth = intdiv($diffDay, 30);
        if ($diffMonth < 12) {
            return $diffMonth . '달 전';
        }

        $diffYear = intdiv($diffMonth, 12);
        return $diffYear . '년 전';
    }

    /**
     * APP_URL을 기준으로 canonical 절대 URL을 생성한다.
     */
    private function buildCanonicalUrl(string $path): string
    {
        return rtrim((string) config('app.url'), '/') . '/' . ltrim($path, '/');
    }

    /**
     * 캐시 무효화 버전이 포함된 정적 자산 URL을 생성한다.
     */
    private function buildVersionedAssetUrl(string $path): string
    {
        return asset($path) . '?v=' . filemtime(public_path($path));
    }

    /**
     * 공유용 OG 이미지를 생성해 반환한다.
     *
     * @param string $group
     * @param string $slug
     * @param string $idx
     * @return \Illuminate\Http\Response
     */
    public function ogImage(string $group, string $slug, string $idx)
    {
        $note = $this->noteService->getNoteDetail($group, $slug, $idx);
        $sourcePath = $this->resolveOgImageSourcePath($note);

        $manager = ImageManager::gd();
        $background = $manager->read($sourcePath)
            ->cover(1200, 630)
            ->blur(35);

        $foreground = $manager->read($sourcePath)
            ->contain(1200, 630, 'ffffff');

        $background->place($foreground, 'center');
        $encoded = $background->encode(new JpegEncoder(quality: 85));

        return response((string) $encoded, 200, [
            'Content-Type' => 'image/jpeg',
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }

    /**
     * OG 이미지에 사용할 원본 파일 경로를 반환한다.
     *
     * @param \App\Models\Note $note
     * @return string
     */
    private function resolveOgImageSourcePath(Note $note): string
    {
        $thumbnailPath = trim((string) ($note->thumbnail_path ?? ''));

        if ($thumbnailPath !== '') {
            $normalizedPath = preg_replace('#^/?storage/#', '', $thumbnailPath) ?? $thumbnailPath;
            $normalizedPath = ltrim($normalizedPath, '/');

            if (Storage::disk('public')->exists($normalizedPath)) {
                return Storage::disk('public')->path($normalizedPath);
            }
        }

        return public_path('images/og/001.png');
    }
}
