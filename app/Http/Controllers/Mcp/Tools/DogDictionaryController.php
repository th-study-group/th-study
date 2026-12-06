<?php

namespace App\Http\Controllers\Mcp\Tools;

use App\Http\Controllers\Controller;
use App\Http\Requests\Mcp\Tools\DogDictionaryRequest;
use App\Http\Resources\Mcp\Tools\DogDictionaryResource;
use App\Services\Api\DogDictionaryService;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;

/**
 * 개사전 MCP 도구 컨트롤러
 */
class DogDictionaryController extends Controller
{
    /**
     * 개사전 서비스를 주입받아 컨트롤러를 생성한다.
     */
    public function __construct(
        private readonly DogDictionaryService $service
    ) {}

    /**
     * 개사전 MCP 작업을 실행한다.
     *
     * @param DogDictionaryRequest $request 검증이 완료된 MCP 도구 요청
     * @return JsonResponse 도구 실행 결과 또는 페이지 단위 조회 결과
     */
    #[OA\Post(
        path: '/api/mcp/tools/dog-dictionaries',
        summary: '개사전 MCP 도구',
        description: '개사전 항목을 검색하고 등록, 수정, 삭제하며 노트 연결을 관리한다.',
        tags: ['MCP'],
        security: [
            ['bearerAuth' => []],
        ],
        requestBody: new OA\RequestBody(
            required: false,
            content: new OA\JsonContent(
                type: 'object',
                properties: [
                    new OA\Property(
                        property: 'idx',
                        type: 'integer',
                        nullable: true,
                        description: '개사전 항목 IDX',
                        example: 1
                    ),
                    new OA\Property(
                        property: 'term',
                        type: 'string',
                        nullable: true,
                        description: '검색어 또는 개사전 용어',
                        example: '신라면'
                    ),
                    new OA\Property(
                        property: 'meaning',
                        type: 'string',
                        nullable: true,
                        description: '용어의 의미',
                        example: '개라면의 별칭'
                    ),
                    new OA\Property(
                        property: 'category',
                        type: 'string',
                        nullable: true,
                        description: '개사전 분류',
                        example: '별칭'
                    ),
                    new OA\Property(
                        property: 'comment',
                        type: 'string',
                        nullable: true,
                        description: '개사전 항목 설명'
                    ),
                    new OA\Property(
                        property: 'agent_name',
                        type: 'string',
                        enum: ['chatgpt', 'claude', 'gemini'],
                        description: '요청한 AI 에이전트 이름',
                        example: 'chatgpt'
                    ),
                    new OA\Property(
                        property: 'note_idx',
                        type: 'integer',
                        nullable: true,
                        description: '연결하거나 연결 해제할 노트 IDX',
                        example: 10
                    ),
                    new OA\Property(
                        property: 'items',
                        type: 'array',
                        nullable: true,
                        description: '일괄 등록에 사용할 개사전 항목 목록',
                        items: new OA\Items(type: 'object')
                    ),
                    new OA\Property(
                        property: 'page',
                        type: 'integer',
                        nullable: true,
                        description: '페이지 번호',
                        example: 1
                    ),
                    new OA\Property(
                        property: 'per_page',
                        type: 'integer',
                        nullable: true,
                        description: '페이지당 조회 개수',
                        example: 20
                    ),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: '개사전 작업 성공'
            ),
            new OA\Response(
                response: 401,
                description: '인증 실패'
            ),
            new OA\Response(
                response: 403,
                description: '관리자 권한 필요'
            ),
            new OA\Response(
                response: 422,
                description: '요청 값 검증 실패'
            ),
        ]
    )]
    public function index(DogDictionaryRequest $request): JsonResponse
    {
        $data = $request->validated();

        return $this->paginatedResponse($this->service->search($data));
    }

    /**
     * 개사전 항목 하나를 조회한다.
     */
    #[OA\Post(
        path: '/api/mcp/tools/dog-dictionaries/show/{idx}',
        summary: '개사전 단건 조회',
        description: '경로의 IDX에 해당하는 개사전 항목을 조회한다.',
        tags: ['MCP'],
        parameters: [
            new OA\Parameter(name: 'idx', in: 'path', required: true, schema: new OA\Schema(type: 'integer')),
        ],
        responses: [new OA\Response(response: 200, description: '개사전 단건 조회 성공')]
    )]
    public function show(DogDictionaryRequest $request, int $idx): JsonResponse
    {
        $data = array_merge($request->validated(), ['idx' => $idx]);
        $dictionaries = $this->service->search(array_merge($data, [
            'per_page' => 1,
        ]));

        return response()->json([
            'success' => true,
            'data' => $dictionaries->first()
                ? new DogDictionaryResource($dictionaries->first())
                : null,
        ]);
    }

    /**
     * 개사전 항목 하나를 등록한다.
     */
    #[OA\Post(
        path: '/api/mcp/tools/dog-dictionaries/store',
        summary: '개사전 등록',
        description: '개사전 항목을 등록한다.',
        tags: ['MCP'],
        responses: [new OA\Response(response: 200, description: '개사전 등록 성공')]
    )]
    public function store(DogDictionaryRequest $request): JsonResponse
    {
        $data = $request->validated();
        return response()->json([
            'success' => true,
            'data' => new DogDictionaryResource(
                $this->service->create($data, $data['agent_name'])
            ),
        ]);
    }

    /**
     * 개사전 항목을 여러 개 등록한다.
     */
    #[OA\Post(
        path: '/api/mcp/tools/dog-dictionaries/bulk-store',
        summary: '개사전 일괄 등록',
        description: '개사전 항목을 여러 개 등록한다.',
        tags: ['MCP'],
        responses: [new OA\Response(response: 200, description: '개사전 일괄 등록 성공')]
    )]
    public function bulkStore(DogDictionaryRequest $request): JsonResponse
    {
        $data = $request->validated();
        return response()->json([
            'success' => true,
            'data' => DogDictionaryResource::collection(
                $this->service->bulkCreate($data, $data['agent_name'])
            ),
        ]);
    }

    /**
     * 개사전 항목을 수정한다.
     */
    #[OA\Post(
        path: '/api/mcp/tools/dog-dictionaries/update',
        summary: '개사전 수정',
        description: '개사전 항목을 수정한다.',
        tags: ['MCP'],
        responses: [new OA\Response(response: 200, description: '개사전 수정 성공')]
    )]
    public function update(DogDictionaryRequest $request): JsonResponse
    {
        $data = $request->validated();
        return response()->json([
            'success' => true,
            'data' => new DogDictionaryResource(
                $this->service->update($data, $data['agent_name'])
            ),
        ]);
    }

    /**
     * 개사전 항목을 소프트 삭제한다.
     */
    #[OA\Post(
        path: '/api/mcp/tools/dog-dictionaries/destroy',
        summary: '개사전 삭제',
        description: '개사전 항목을 삭제한다.',
        tags: ['MCP'],
        responses: [new OA\Response(response: 200, description: '개사전 삭제 성공')]
    )]
    public function destroy(DogDictionaryRequest $request): JsonResponse
    {
        $data = $request->validated();
        $this->service->delete($data, $data['agent_name']);

        return response()->json(['success' => true]);
    }

    /**
     * 개사전 항목과 노트를 연결한다.
     */
    #[OA\Post(
        path: '/api/mcp/tools/dog-dictionaries/link-note',
        summary: '개사전과 노트 연결',
        description: '개사전 항목과 노트를 연결한다.',
        tags: ['MCP'],
        responses: [new OA\Response(response: 200, description: '노트 연결 성공')]
    )]
    public function linkNote(DogDictionaryRequest $request): JsonResponse
    {
        $data = $request->validated();
        $this->service->link($data, $data['agent_name']);

        return response()->json(['success' => true]);
    }

    /**
     * 개사전 항목과 노트의 연결을 해제한다.
     */
    #[OA\Post(
        path: '/api/mcp/tools/dog-dictionaries/unlink-note',
        summary: '개사전과 노트 연결 해제',
        description: '개사전 항목과 노트의 연결을 해제한다.',
        tags: ['MCP'],
        responses: [new OA\Response(response: 200, description: '노트 연결 해제 성공')]
    )]
    public function unlinkNote(DogDictionaryRequest $request): JsonResponse
    {
        $data = $request->validated();
        $this->service->link($data, $data['agent_name'], true);

        return response()->json(['success' => true]);
    }

    /**
     * 개사전 항목과 노트의 연결 상태를 변경한다.
     */
    /**
     * 개사전 작업 이력을 조회한다.
     */
    #[OA\Post(
        path: '/api/mcp/tools/dog-dictionaries/history',
        summary: '개사전 이력 조회',
        description: '개사전 작업 이력을 조회한다.',
        tags: ['MCP'],
        responses: [new OA\Response(response: 200, description: '개사전 이력 조회 성공')]
    )]
    public function history(DogDictionaryRequest $request): JsonResponse
    {
        $data = $request->validated();
        return $this->paginatedResponse($this->service->histories($data), false);
    }

    public function notes(DogDictionaryRequest $request): JsonResponse
    {
        $data = $request->validated();
        return $this->paginatedResponse($this->service->notes($data), false);
    }

    public function byNote(DogDictionaryRequest $request): JsonResponse
    {
        $data = $request->validated();
        return $this->paginatedResponse($this->service->dictionariesByNote($data));
    }

    /**
     * 페이지 단위 조회 결과를 공통 응답 형식으로 변환한다.
     */
    private function paginatedResponse($dictionaries, bool $resourceCollection = true): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $resourceCollection
                ? DogDictionaryResource::collection($dictionaries->items())
                : $dictionaries->items(),
            'pagination' => [
                'current_page' => $dictionaries->currentPage(),
                'per_page' => $dictionaries->perPage(),
                'total' => $dictionaries->total(),
                'last_page' => $dictionaries->lastPage(),
                'has_more' => $dictionaries->hasMorePages(),
                'next_page' => $dictionaries->hasMorePages()
                    ? $dictionaries->currentPage() + 1
                    : null,
            ],
        ]);
    }
}
