<?php

namespace App\Http\Controllers\Mcp\Tools;

use App\Http\Controllers\Controller;
use App\Http\Requests\Mcp\Tools\DogDictionaryRequest;
use App\Http\Resources\Mcp\Tools\DogDictionaryResource;
use App\Http\Resources\Mcp\Tools\AiAgentJobHistoryResource;
use App\Http\Resources\Mcp\Tools\NoteResource;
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
    )
    {
    }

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
                        items: new OA\Items(
                            type: 'object'
                        )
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
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(
                            property: 'success',
                            type: 'boolean',
                            example: true
                        ),
                        new OA\Property(
                            property: 'message',
                            type: 'string'
                        ),
                        new OA\Property(
                            property: 'data',
                            type: 'object',
                            nullable: true
                        ),
                    ],
                    type: 'object'
                ),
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

        $dictionaries = $this->service->search($data);

        return response()->json([
            'success' => true,
            'data' => DogDictionaryResource::collection($dictionaries->items()),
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

    /**
     * 개사전 항목 하나를 조회한다.
     */
    #[OA\Post(
        path: '/api/mcp/tools/dog-dictionaries/show/{idx}',
        summary: '개사전 단건 조회',
        description: '경로의 IDX에 해당하는 개사전 항목을 조회한다.',
        tags: ['MCP'],
        parameters: [
            new OA\Parameter(
                name: 'idx',
                in: 'path',
                required: true,
                schema: new OA\Schema(
                    type: 'integer'
                )
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(
                            property: 'success',
                            type: 'boolean',
                            example: true
                        ),
                        new OA\Property(
                            property: 'message',
                            type: 'string'
                        ),
                        new OA\Property(
                            property: 'data',
                            type: 'object',
                            nullable: true
                        ),
                    ],
                    type: 'object'
                ),
                description: '개사전 단건 조회 성공'
            ),
        ]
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
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(
                        property: 'term',
                        type: 'string',
                        example: 'term'
                    ),
                    new OA\Property(
                        property: 'meaning',
                        type: 'string',
                        example: 'meaning'
                    ),
                    new OA\Property(
                        property: 'agent_name',
                        type: 'string',
                        example: 'chatgpt'
                    ),
                ],
                type: 'object'
            )
        ),
        summary: '개사전 등록',
        description: '개사전 항목을 등록한다.',
        tags: ['MCP'],
        responses: [
            new OA\Response(
                response: 200,
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(
                            property: 'success',
                            type: 'boolean',
                            example: true
                        ),
                        new OA\Property(
                            property: 'message',
                            type: 'string'
                        ),
                        new OA\Property(
                            property: 'data',
                            type: 'object',
                            nullable: true
                        ),
                    ],
                    type: 'object'
                ),
                description: '개사전 등록 성공'
            ),
        ]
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
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(
                        property: 'items',
                        type: 'array',
                        items: new OA\Items(
                            type: 'object',
                            properties: [
                                new OA\Property(
                                    property: 'term',
                                    type: 'string'
                                ),
                                new OA\Property(
                                    property: 'meaning',
                                    type: 'string'
                                ),
                            ]
                        )
                    ),
                    new OA\Property(
                        property: 'agent_name',
                        type: 'string',
                        example: 'chatgpt'
                    ),
                ],
                type: 'object'
            )
        ),
        summary: '개사전 일괄 등록',
        description: '개사전 항목을 여러 개 등록한다.',
        tags: ['MCP'],
        responses: [
            new OA\Response(
                response: 200,
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(
                            property: 'success',
                            type: 'boolean',
                            example: true
                        ),
                        new OA\Property(
                            property: 'message',
                            type: 'string'
                        ),
                        new OA\Property(
                            property: 'data',
                            type: 'array',
                            nullable: true,
                            items: new OA\Items(
                                type: 'object',
                                properties: [
                                    new OA\Property(
                                        property: 'dog_dictionary_idx',
                                        type: 'integer'
                                    ),
                                    new OA\Property(
                                        property: 'term',
                                        type: 'string'
                                    ),
                                    new OA\Property(
                                        property: 'meaning',
                                        type: 'string'
                                    ),
                                    new OA\Property(
                                        property: 'category',
                                        type: 'string',
                                        nullable: true
                                    ),
                                    new OA\Property(
                                        property: 'comment',
                                        type: 'string',
                                        nullable: true
                                    ),
                                    new OA\Property(
                                        property: 'create_user_idx',
                                        type: 'integer',
                                        nullable: true
                                    ),
                                    new OA\Property(
                                        property: 'update_user_idx',
                                        type: 'integer',
                                        nullable: true
                                    ),
                                    new OA\Property(
                                        property: 'create_datetime',
                                        type: 'string',
                                        nullable: true
                                    ),
                                    new OA\Property(
                                        property: 'update_datetime',
                                        type: 'string',
                                        nullable: true
                                    ),
                                    new OA\Property(
                                        property: 'notes',
                                        type: 'array',
                                        items: new OA\Items(
                                            type: 'object',
                                            properties: [
                                                new OA\Property(
                                                    property: 'note_idx',
                                                    type: 'integer'
                                                ),
                                                new OA\Property(
                                                    property: 'subject',
                                                    type: 'string'
                                                ),
                                            ]
                                        )
                                    ),
                                ]
                            )
                        ),
                    ],
                    type: 'object'
                ),
                description: '개사전 일괄 등록 성공'
            ),
        ]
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
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(
                        property: 'idx',
                        type: 'integer',
                        example: 1
                    ),
                    new OA\Property(
                        property: 'term',
                        type: 'string',
                        nullable: true
                    ),
                    new OA\Property(
                        property: 'meaning',
                        type: 'string',
                        nullable: true
                    ),
                    new OA\Property(
                        property: 'agent_name',
                        type: 'string',
                        example: 'chatgpt'
                    ),
                ],
                type: 'object'
            )
        ),
        summary: '개사전 수정',
        description: '개사전 항목을 수정한다.',
        tags: ['MCP'],
        responses: [
            new OA\Response(
                response: 200,
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(
                            property: 'success',
                            type: 'boolean',
                            example: true
                        ),
                        new OA\Property(
                            property: 'message',
                            type: 'string'
                        ),
                        new OA\Property(
                            property: 'data',
                            type: 'object',
                            nullable: true
                        ),
                    ],
                    type: 'object'
                ),
                description: '개사전 수정 성공'
            ),
        ]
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
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(
                        property: 'idx',
                        type: 'integer',
                        example: 1
                    ),
                    new OA\Property(
                        property: 'agent_name',
                        type: 'string',
                        example: 'chatgpt'
                    ),
                ],
                type: 'object'
            )
        ),
        summary: '개사전 삭제',
        description: '개사전 항목을 삭제한다.',
        tags: ['MCP'],
        responses: [
            new OA\Response(
                response: 200,
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(
                            property: 'success',
                            type: 'boolean',
                            example: true
                        ),
                        new OA\Property(
                            property: 'message',
                            type: 'string'
                        ),
                        new OA\Property(
                            property: 'data',
                            type: 'object',
                            nullable: true
                        ),
                    ],
                    type: 'object'
                ),
                description: '개사전 삭제 성공'
            ),
        ]
    )]
    public function destroy(DogDictionaryRequest $request): JsonResponse
    {
        $data = $request->validated();
        $dictionary = $this->service->delete($data, $data['agent_name']);

        return response()->json([
            'success' => true,
            'data' => new DogDictionaryResource($dictionary),
        ]);
    }

    /**
     * 개사전 항목과 노트를 연결한다.
     */
    #[OA\Post(
        path: '/api/mcp/tools/dog-dictionaries/link-note',
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(
                        property: 'idx',
                        type: 'integer',
                        example: 1
                    ),
                    new OA\Property(
                        property: 'note_idx',
                        type: 'integer',
                        example: 10
                    ),
                    new OA\Property(
                        property: 'agent_name',
                        type: 'string',
                        example: 'chatgpt'
                    ),
                ],
                type: 'object'
            )
        ),
        summary: '개사전과 노트 연결',
        description: '개사전 항목과 노트를 연결한다.',
        tags: ['MCP'],
        responses: [
            new OA\Response(
                response: 200,
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(
                            property: 'success',
                            type: 'boolean',
                            example: true
                        ),
                        new OA\Property(
                            property: 'message',
                            type: 'string'
                        ),
                        new OA\Property(
                            property: 'data',
                            type: 'object',
                            nullable: true
                        ),
                    ],
                    type: 'object'
                ),
                description: '노트 연결 성공'
            ),
        ]
    )]
    public function linkNote(DogDictionaryRequest $request): JsonResponse
    {
        $data = $request->validated();
        $dictionary = $this->service->link($data, $data['agent_name']);

        return response()->json([
            'success' => true,
            'data' => new DogDictionaryResource($dictionary),
        ]);
    }

    /**
     * 개사전 항목과 노트의 연결을 해제한다.
     */
    #[OA\Post(
        path: '/api/mcp/tools/dog-dictionaries/unlink-note',
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(
                        property: 'idx',
                        type: 'integer',
                        example: 1
                    ),
                    new OA\Property(
                        property: 'note_idx',
                        type: 'integer',
                        example: 10
                    ),
                    new OA\Property(
                        property: 'agent_name',
                        type: 'string',
                        example: 'chatgpt'
                    ),
                ],
                type: 'object'
            )
        ),
        summary: '개사전과 노트 연결 해제',
        description: '개사전 항목과 노트의 연결을 해제한다.',
        tags: ['MCP'],
        responses: [
            new OA\Response(
                response: 200,
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(
                            property: 'success',
                            type: 'boolean',
                            example: true
                        ),
                        new OA\Property(
                            property: 'message',
                            type: 'string'
                        ),
                        new OA\Property(
                            property: 'data',
                            type: 'object',
                            nullable: true
                        ),
                    ],
                    type: 'object'
                ),
                description: '노트 연결 해제 성공'
            ),
        ]
    )]
    public function unlinkNote(DogDictionaryRequest $request): JsonResponse
    {
        $data = $request->validated();
        $dictionary = $this->service->link($data, $data['agent_name'], true);

        return response()->json([
            'success' => true,
            'data' => new DogDictionaryResource($dictionary),
        ]);
    }

    /**
     * 개사전 작업 이력을 조회한다.
     */
    #[OA\Post(
        path: '/api/mcp/tools/dog-dictionaries/history',
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(
                        property: 'idx',
                        type: 'integer',
                        nullable: true,
                        example: 1
                    ),
                    new OA\Property(
                        property: 'page',
                        type: 'integer',
                        example: 1
                    ),
                    new OA\Property(
                        property: 'per_page',
                        type: 'integer',
                        example: 20
                    ),
                ],
                type: 'object'
            )
        ),
        summary: '개사전 이력 조회',
        description: '개사전 작업 이력을 조회한다.',
        tags: ['MCP'],
        responses: [
            new OA\Response(
                response: 200,
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(
                            property: 'success',
                            type: 'boolean',
                            example: true
                        ),
                        new OA\Property(
                            property: 'message',
                            type: 'string'
                        ),
                        new OA\Property(
                            property: 'data',
                            type: 'array',
                            nullable: true,
                            items: new OA\Items(
                                type: 'object',
                                properties: [
                                    new OA\Property(
                                        property: 'history_idx',
                                        type: 'integer'
                                    ),
                                    new OA\Property(
                                        property: 'target_table',
                                        type: 'string'
                                    ),
                                    new OA\Property(
                                        property: 'target_identifier',
                                        type: 'object',
                                        nullable: true
                                    ),
                                    new OA\Property(
                                        property: 'job_type',
                                        type: 'string'
                                    ),
                                    new OA\Property(
                                        property: 'agent_name',
                                        type: 'string',
                                        nullable: true
                                    ),
                                    new OA\Property(
                                        property: 'before_data',
                                        type: 'object',
                                        nullable: true
                                    ),
                                    new OA\Property(
                                        property: 'after_data',
                                        type: 'object',
                                        nullable: true
                                    ),
                                    new OA\Property(
                                        property: 'job_reason',
                                        type: 'string',
                                        nullable: true
                                    ),
                                    new OA\Property(
                                        property: 'request_user_idx',
                                        type: 'integer',
                                        nullable: true
                                    ),
                                    new OA\Property(
                                        property: 'create_datetime',
                                        type: 'string'
                                    ),
                                ]
                            )
                        ),
                    ],
                    type: 'object'
                ),
                description: '개사전 이력 조회 성공'
            ),
        ]
    )]
    public function history(DogDictionaryRequest $request): JsonResponse
    {
        $data = $request->validated();
        $histories = $this->service->histories($data);

        return response()->json([
            'success' => true,
            'data' => AiAgentJobHistoryResource::collection($histories->items()),
            'pagination' => [
                'current_page' => $histories->currentPage(),
                'per_page' => $histories->perPage(),
                'total' => $histories->total(),
                'last_page' => $histories->lastPage(),
                'has_more' => $histories->hasMorePages(),
                'next_page' => $histories->hasMorePages()
                    ? $histories->currentPage() + 1
                    : null,
            ],
        ]);
    }

    /**
     * 개사전 항목에 연결된 노트 목록을 조회한다.
     */
    #[OA\Post(
        path: '/api/mcp/tools/dog-dictionaries/notes',
        summary: '개사전 연결 노트 목록 조회',
        description: '개사전 항목에 연결된 노트 목록을 조회한다.',
        tags: ['MCP'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(
                        property: 'idx',
                        type: 'integer',
                        example: 1
                    ),
                    new OA\Property(
                        property: 'page',
                        type: 'integer',
                        example: 1
                    ),
                    new OA\Property(
                        property: 'per_page',
                        type: 'integer',
                        example: 20
                    ),
                ],
                type: 'object'
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: '연결 노트 목록 조회 성공',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(
                            property: 'success',
                            type: 'boolean',
                            example: true
                        ),
                        new OA\Property(
                            property: 'message',
                            type: 'string',
                            example: '연결 노트 목록 조회 성공'
                        ),
                        new OA\Property(
                            property: 'data',
                            type: 'array',
                            items: new OA\Items(
                                type: 'object'
                            )
                        ),
                    ],
                    type: 'object'
                )
            ),
        ]
    )]
    public function notes(DogDictionaryRequest $request): JsonResponse
    {
        $data = $request->validated();
        $notes = $this->service->notes($data);

        return response()->json([
            'success' => true,
            'data' => NoteResource::collection($notes->items()),
            'pagination' => [
                'current_page' => $notes->currentPage(),
                'per_page' => $notes->perPage(),
                'total' => $notes->total(),
                'last_page' => $notes->lastPage(),
                'has_more' => $notes->hasMorePages(),
                'next_page' => $notes->hasMorePages()
                    ? $notes->currentPage() + 1
                    : null,
            ],
        ]);
    }

    /**
     * 노트 IDX 기준으로 연결된 개사전 목록을 조회한다.
     */
    #[OA\Post(
        path: '/api/mcp/tools/dog-dictionaries/by-note',
        summary: '노트 기준 개사전 목록 조회',
        description: '노트 IDX 기준으로 연결된 개사전 목록을 조회한다.',
        tags: ['MCP'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(
                        property: 'note_idx',
                        type: 'integer',
                        example: 10
                    ),
                    new OA\Property(
                        property: 'page',
                        type: 'integer',
                        example: 1
                    ),
                    new OA\Property(
                        property: 'per_page',
                        type: 'integer',
                        example: 20
                    ),
                ],
                type: 'object'
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: '개사전 목록 조회 성공',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(
                            property: 'success',
                            type: 'boolean',
                            example: true
                        ),
                        new OA\Property(
                            property: 'message',
                            type: 'string',
                            example: '개사전 목록 조회 성공'
                        ),
                        new OA\Property(
                            property: 'data',
                            type: 'array',
                            items: new OA\Items(
                                type: 'object'
                            )
                        ),
                    ],
                    type: 'object'
                )
            ),
        ]
    )]
    public function byNote(DogDictionaryRequest $request): JsonResponse
    {
        $data = $request->validated();
        $dictionaries = $this->service->dictionariesByNote($data);

        return response()->json([
            'success' => true,
            'data' => DogDictionaryResource::collection($dictionaries->items()),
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
