<?php

namespace App\Http\Controllers\Mcp\Tools;

use App\Http\Controllers\Controller;
use App\Http\Requests\Mcp\Tools\TrendingKeywordRequest;
use App\Http\Resources\Mcp\Tools\TrendingKeywordGroupResource;
use App\Http\Resources\Mcp\Tools\TrendingKeywordResource;
use App\Services\Api\TrendingKeywordService;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;

/**
 * 실시간 키워드 MCP API 컨트롤러
 */
#[OA\Schema(
    schema: 'TrendingKeywordGroupResource',
    type: 'object',
    properties: [
        new OA\Property(
            property: 'trending_keyword_group_idx',
            type: 'integer',
            description: '키워드 조사 그룹 PK',
        ),
        new OA\Property(
            property: 'trending_keyword_idx',
            type: 'integer',
            description: '기존 호환용 그룹 IDX alias',
        ),
        new OA\Property(
            property: 'user_idx',
            type: 'integer',
        ),
        new OA\Property(
            property: 'research_date',
            type: 'string',
            format: 'date',
        ),
        new OA\Property(
            property: 'title',
            type: 'string',
        ),
        new OA\Property(
            property: 'category',
            type: 'string',
            nullable: true,
        ),
        new OA\Property(
            property: 'summary',
            type: 'string',
            nullable: true,
        ),
        new OA\Property(
            property: 'opinion',
            type: 'string',
            nullable: true,
        ),
        new OA\Property(
            property: 'create_user_idx',
            type: 'integer',
            nullable: true,
        ),
        new OA\Property(
            property: 'update_user_idx',
            type: 'integer',
            nullable: true,
        ),
        new OA\Property(
            property: 'delete_user_idx',
            type: 'integer',
            nullable: true,
        ),
        new OA\Property(
            property: 'create_datetime',
            type: 'string',
            nullable: true,
        ),
        new OA\Property(
            property: 'update_datetime',
            type: 'string',
            nullable: true,
        ),
        new OA\Property(
            property: 'delete_datetime',
            type: 'string',
            nullable: true,
        ),
    ]
)]
#[OA\Schema(
    schema: 'TrendingKeywordDetailResource',
    type: 'object',
    properties: [
        new OA\Property(
            property: 'trending_keyword_idx',
            type: 'integer',
            description: '상세 키워드 PK',
        ),
        new OA\Property(
            property: 'keyword_group_idx',
            type: 'integer',
            description: '부모 키워드 조사 그룹 FK',
        ),
        new OA\Property(
            property: 'user_idx',
            type: 'integer',
        ),
        new OA\Property(
            property: 'keyword',
            type: 'string',
        ),
        new OA\Property(
            property: 'category',
            type: 'string',
            nullable: true,
        ),
        new OA\Property(
            property: 'recommended_title',
            type: 'string',
            nullable: true,
        ),
        new OA\Property(
            property: 'recommended_rank',
            type: 'integer',
            nullable: true,
        ),
        new OA\Property(
            property: 'recommended_platform',
            type: 'string',
            nullable: true,
        ),
        new OA\Property(
            property: 'expected_traffic',
            type: 'string',
            nullable: true,
        ),
        new OA\Property(
            property: 'revenue_potential',
            type: 'string',
            nullable: true,
        ),
        new OA\Property(
            property: 'recommendation_score',
            type: 'number',
            nullable: true,
        ),
        new OA\Property(
            property: 'selection_reason',
            type: 'string',
            nullable: true,
        ),
        new OA\Property(
            property: 'core_content',
            type: 'string',
            nullable: true,
        ),
        new OA\Property(
            property: 'writing_direction',
            type: 'string',
            nullable: true,
        ),
        new OA\Property(
            property: 'traffic_type',
            type: 'string',
            nullable: true,
        ),
        new OA\Property(
            property: 'source_info',
            type: 'string',
            nullable: true,
        ),
        new OA\Property(
            property: 'publication_priority',
            type: 'integer',
            nullable: true,
        ),
        new OA\Property(
            property: 'comment',
            type: 'string',
            nullable: true,
        ),
        new OA\Property(
            property: 'use_flag',
            type: 'integer',
        ),
        new OA\Property(
            property: 'create_user_idx',
            type: 'integer',
            nullable: true,
        ),
        new OA\Property(
            property: 'update_user_idx',
            type: 'integer',
            nullable: true,
        ),
        new OA\Property(
            property: 'delete_user_idx',
            type: 'integer',
            nullable: true,
        ),
        new OA\Property(
            property: 'create_datetime',
            type: 'string',
            nullable: true,
        ),
        new OA\Property(
            property: 'update_datetime',
            type: 'string',
            nullable: true,
        ),
        new OA\Property(
            property: 'delete_datetime',
            type: 'string',
            nullable: true,
        ),
    ]
)]
class TrendingKeywordController extends Controller
{
    /**
     * 실시간 키워드 서비스를 주입받아 컨트롤러를 생성한다.
     */
    public function __construct(
        private readonly TrendingKeywordService $service
    ) {
    }

    /**
     * 키워드 조사 기본 목록을 반환한다.
     */
    #[OA\Post(
        path: '/api/mcp/tools/trending-keyword-groups',
        summary: '실시간 키워드 조사 조회',
        description: '인증 사용자의 실시간 키워드 조사 기본 정보를 조회합니다.',
        tags: ['MCP'],
        security: [
            ['bearerAuth' => []],
        ],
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
                        property: 'title',
                        type: 'string',
                        nullable: true,
                        example: '여행 키워드 조사'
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
                description: '키워드 조사 조회 성공',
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
                            example: '실시간 키워드 조사 목록 조회 성공'
                        ),
                        new OA\Property(
                            property: 'data',
                            type: 'array',
                            items: new OA\Items(
                                properties: [
                                    new OA\Property(
                                        property: 'trending_keyword_group_idx',
                                        type: 'integer',
                                        description: '키워드 조사 그룹 PK',
                                        example: 1
                                    ),
                                    new OA\Property(
                                        property: 'trending_keyword_idx',
                                        type: 'integer',
                                        description: '기존 클라이언트 호환용 그룹 IDX alias',
                                        example: 1
                                    ),
                                    new OA\Property(
                                        property: 'user_idx',
                                        type: 'integer',
                                        example: 1,
                                    ),
                                    new OA\Property(
                                        property: 'research_date',
                                        type: 'string',
                                        example: '2026-12-25'
                                    ),
                                    new OA\Property(
                                        property: 'title',
                                        type: 'string',
                                        example: '여행 키워드 조사'
                                    ),
                                    new OA\Property(
                                        property: 'category',
                                        type: 'string',
                                        nullable: true
                                    ),
                                    new OA\Property(
                                        property: 'summary',
                                        type: 'string',
                                        nullable: true
                                    ),
                                    new OA\Property(
                                        property: 'opinion',
                                        type: 'string',
                                        nullable: true
                                    ),
                                    new OA\Property(
                                        property: 'create_user_idx',
                                        type: 'integer',
                                        nullable: true,
                                    ),
                                    new OA\Property(
                                        property: 'update_user_idx',
                                        type: 'integer',
                                        nullable: true,
                                    ),
                                    new OA\Property(
                                        property: 'delete_user_idx',
                                        type: 'integer',
                                        nullable: true,
                                    ),
                                    new OA\Property(
                                        property: 'create_datetime',
                                        type: 'string',
                                        nullable: true,
                                    ),
                                    new OA\Property(
                                        property: 'update_datetime',
                                        type: 'string',
                                        nullable: true,
                                    ),
                                    new OA\Property(
                                        property: 'delete_datetime',
                                        type: 'string',
                                        nullable: true,
                                    ),
                                ],
                                type: 'object'
                            )
                        ),
                        new OA\Property(
                            property: 'pagination',
                            type: 'object'
                        ),
                    ],
                    type: 'object'
                )
            ),
            new OA\Response(
                response: 401,
                description: '인증 실패'
            ),
            new OA\Response(
                response: 422,
                description: '유효성 검사 실패'
            ),
        ]
    )]
    public function groups(TrendingKeywordRequest $request): JsonResponse
    {
        $groups = $this->service->getTrendingKeywordGroups($request->validated());

        return response()->json([
            'success' => true,
            'message' => '실시간 키워드 조사 목록 조회 성공',
            'data' => TrendingKeywordGroupResource::collection($groups->items()),
            'pagination' => [
                'current_page' => $groups->currentPage(),
                'per_page' => $groups->perPage(),
                'total' => $groups->total(),
                'last_page' => $groups->lastPage(),
                'has_more' => $groups->hasMorePages(),
                'next_page' => $groups->hasMorePages()
                    ? $groups->currentPage() + 1
                    : null,
            ],
        ]);
    }

    /**
     * 개별 키워드 목록을 반환한다.
     */
    #[OA\Post(
        path: '/api/mcp/tools/trending-keywords',
        summary: '실시간 키워드 상세 조회',
        description: '인증 사용자의 실시간 키워드 상세 결과를 조회합니다.',
        tags: ['MCP'],
        security: [
            ['bearerAuth' => []],
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(
                        property: 'keyword_group_idx',
                        type: 'integer',
                        nullable: true,
                        example: 1
                    ),
                    new OA\Property(
                        property: 'keyword',
                        type: 'string',
                        nullable: true,
                        example: '순천만습지'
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
                description: '키워드 상세 조회 성공',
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
                            example: '실시간 키워드 목록 조회 성공'
                        ),
                        new OA\Property(
                            property: 'data',
                            type: 'array',
                            items: new OA\Items(
                                properties: [
                                    new OA\Property(
                                        property: 'trending_keyword_idx',
                                        type: 'integer',
                                        example: 1
                                    ),
                                    new OA\Property(
                                        property: 'keyword_group_idx',
                                        type: 'integer',
                                        description: '부모 키워드 조사 그룹 FK',
                                        example: 1
                                    ),
                                    new OA\Property(
                                        property: 'user_idx',
                                        type: 'integer',
                                        example: 1,
                                    ),
                                    new OA\Property(
                                        property: 'keyword',
                                        type: 'string',
                                        example: '순천만습지 겨울 여행'
                                    ),
                                    new OA\Property(
                                        property: 'category',
                                        type: 'string',
                                        nullable: true,
                                    ),
                                    new OA\Property(
                                        property: 'recommended_title',
                                        type: 'string',
                                        nullable: true
                                    ),
                                    new OA\Property(
                                        property: 'recommended_rank',
                                        type: 'integer',
                                        nullable: true
                                    ),
                                    new OA\Property(
                                        property: 'recommended_platform',
                                        type: 'string',
                                        nullable: true,
                                    ),
                                    new OA\Property(
                                        property: 'expected_traffic',
                                        type: 'string',
                                        nullable: true,
                                    ),
                                    new OA\Property(
                                        property: 'revenue_potential',
                                        type: 'string',
                                        nullable: true,
                                    ),
                                    new OA\Property(
                                        property: 'recommendation_score',
                                        type: 'number',
                                        nullable: true
                                    ),
                                    new OA\Property(
                                        property: 'selection_reason',
                                        type: 'string',
                                        nullable: true,
                                    ),
                                    new OA\Property(
                                        property: 'core_content',
                                        type: 'string',
                                        nullable: true,
                                    ),
                                    new OA\Property(
                                        property: 'writing_direction',
                                        type: 'string',
                                        nullable: true,
                                    ),
                                    new OA\Property(
                                        property: 'traffic_type',
                                        type: 'string',
                                        nullable: true,
                                    ),
                                    new OA\Property(
                                        property: 'source_info',
                                        type: 'string',
                                        nullable: true,
                                    ),
                                    new OA\Property(
                                        property: 'publication_priority',
                                        type: 'integer',
                                        nullable: true
                                    ),
                                    new OA\Property(
                                        property: 'comment',
                                        type: 'string',
                                        nullable: true,
                                    ),
                                    new OA\Property(
                                        property: 'use_flag',
                                        type: 'integer',
                                    ),
                                    new OA\Property(
                                        property: 'create_user_idx',
                                        type: 'integer',
                                        nullable: true,
                                    ),
                                    new OA\Property(
                                        property: 'update_user_idx',
                                        type: 'integer',
                                        nullable: true,
                                    ),
                                    new OA\Property(
                                        property: 'delete_user_idx',
                                        type: 'integer',
                                        nullable: true,
                                    ),
                                    new OA\Property(
                                        property: 'create_datetime',
                                        type: 'string',
                                        nullable: true,
                                    ),
                                    new OA\Property(
                                        property: 'update_datetime',
                                        type: 'string',
                                        nullable: true,
                                    ),
                                    new OA\Property(
                                        property: 'delete_datetime',
                                        type: 'string',
                                        nullable: true,
                                    ),
                                ],
                                type: 'object'
                            )
                        ),
                        new OA\Property(
                            property: 'pagination',
                            type: 'object'
                        ),
                    ],
                    type: 'object'
                )
            ),
            new OA\Response(
                response: 401,
                description: '인증 실패'
            ),
            new OA\Response(
                response: 422,
                description: '유효성 검사 실패'
            ),
        ]
    )]
    public function keywords(TrendingKeywordRequest $request): JsonResponse
    {
        $keywords = $this->service->getTrendingKeywords($request->validated());

        return response()->json([
            'success' => true,
            'message' => '실시간 키워드 목록 조회 성공',
            'data' => TrendingKeywordResource::collection($keywords->items()),
            'pagination' => [
                'current_page' => $keywords->currentPage(),
                'per_page' => $keywords->perPage(),
                'total' => $keywords->total(),
                'last_page' => $keywords->lastPage(),
                'has_more' => $keywords->hasMorePages(),
                'next_page' => $keywords->hasMorePages()
                    ? $keywords->currentPage() + 1
                    : null,
            ],
        ]);
    }

    /**
     * 키워드 조사 그룹을 등록합니다.
     *
     * @param TrendingKeywordRequest $request 검증이 완료된 MCP 요청
     * @return JsonResponse 등록된 키워드 그룹 응답
     */
    #[OA\Post(
        path: '/api/mcp/tools/trending-keyword-groups/store',
        summary: '실시간 키워드 조사 그룹 등록',
        description: '인증 사용자의 실시간 키워드 조사 그룹을 등록하고 그룹 Resource를 반환합니다.',
        tags: ['MCP'],
        security: [['bearerAuth' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['research_date', 'title'],
                properties: [
                    new OA\Property(
                        property: 'research_date',
                        type: 'string',
                        format: 'date',
                    ),
                    new OA\Property(
                        property: 'title',
                        type: 'string',
                    ),
                    new OA\Property(
                        property: 'category',
                        type: 'string',
                        nullable: true,
                    ),
                    new OA\Property(
                        property: 'summary',
                        type: 'string',
                        nullable: true,
                    ),
                    new OA\Property(
                        property: 'opinion',
                        type: 'string',
                        nullable: true,
                    ),
                    new OA\Property(
                        property: 'agent_name',
                        type: 'string',
                        nullable: true,
                    ),
                    new OA\Property(
                        property: 'job_reason',
                        type: 'string',
                        nullable: true,
                    ),
                ],
                type: 'object'
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: '키워드 그룹 등록 성공',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(
                            property: 'success',
                            type: 'boolean',
                        ),
                        new OA\Property(
                            property: 'message',
                            type: 'string',
                        ),
                        new OA\Property(
                            property: 'data',
                            ref: '#/components/schemas/TrendingKeywordGroupResource'
                        ),
                    ],
                    type: 'object'
                )
            ),
        ]
    )]
    public function storeGroup(TrendingKeywordRequest $request): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => '키워드 그룹 등록 성공',
            'data' => new TrendingKeywordGroupResource($this->service->createGroup($request->validated())),
        ]);
    }
    /**
     * 키워드 조사 그룹을 수정합니다.
     *
     * @param TrendingKeywordRequest $request 검증이 완료된 MCP 요청
     * @return JsonResponse 수정된 키워드 그룹 응답
     */
    #[OA\Post(
        path: '/api/mcp/tools/trending-keyword-groups/update',
        summary: '실시간 키워드 조사 그룹 수정',
        description: '인증 사용자의 실시간 키워드 조사 그룹을 수정하고 그룹 Resource를 반환합니다.',
        tags: ['MCP'],
        security: [['bearerAuth' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['idx'],
                properties: [
                    new OA\Property(
                        property: 'idx',
                        type: 'integer',
                    ),
                    new OA\Property(
                        property: 'research_date',
                        type: 'string',
                        format: 'date',
                        nullable: true,
                    ),
                    new OA\Property(
                        property: 'title',
                        type: 'string',
                        nullable: true,
                    ),
                    new OA\Property(
                        property: 'category',
                        type: 'string',
                        nullable: true,
                    ),
                    new OA\Property(
                        property: 'summary',
                        type: 'string',
                        nullable: true,
                    ),
                    new OA\Property(
                        property: 'opinion',
                        type: 'string',
                        nullable: true,
                    ),
                    new OA\Property(
                        property: 'agent_name',
                        type: 'string',
                        nullable: true,
                    ),
                    new OA\Property(
                        property: 'job_reason',
                        type: 'string',
                        nullable: true,
                    ),
                ],
                type: 'object'
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: '키워드 그룹 수정 성공',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(
                            property: 'success',
                            type: 'boolean',
                        ),
                        new OA\Property(
                            property: 'message',
                            type: 'string',
                        ),
                        new OA\Property(
                            property: 'data',
                            ref: '#/components/schemas/TrendingKeywordGroupResource'
                        ),
                    ],
                    type: 'object'
                )
            ),
        ]
    )]
    public function updateGroup(TrendingKeywordRequest $request): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => '키워드 그룹 수정 성공',
            'data' => new TrendingKeywordGroupResource($this->service->updateGroup($request->validated())),
        ]);
    }
    /**
     * 키워드 조사 그룹을 Soft Delete 처리합니다.
     *
     * @param TrendingKeywordRequest $request 검증이 완료된 MCP 요청
     * @return JsonResponse 삭제된 키워드 그룹 응답
     */
    #[OA\Post(
        path: '/api/mcp/tools/trending-keyword-groups/destroy',
        summary: '실시간 키워드 조사 그룹 삭제',
        description: '인증 사용자의 키워드 조사 그룹을 Soft Delete하고 그룹 Resource를 반환합니다.',
        tags: ['MCP'],
        security: [['bearerAuth' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['idx'],
                properties: [
                    new OA\Property(
                        property: 'idx',
                        type: 'integer',
                    ),
                    new OA\Property(
                        property: 'agent_name',
                        type: 'string',
                        nullable: true,
                    ),
                    new OA\Property(
                        property: 'job_reason',
                        type: 'string',
                        nullable: true,
                    ),
                ],
                type: 'object'
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: '키워드 그룹 삭제 성공',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(
                            property: 'success',
                            type: 'boolean',
                        ),
                        new OA\Property(
                            property: 'message',
                            type: 'string',
                        ),
                        new OA\Property(
                            property: 'data',
                            ref: '#/components/schemas/TrendingKeywordGroupResource'
                        ),
                    ],
                    type: 'object'
                )
            ),
        ]
    )]
    public function destroyGroup(TrendingKeywordRequest $request): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => '키워드 그룹 삭제 성공',
            'data' => new TrendingKeywordGroupResource($this->service->deleteGroup($request->validated())),
        ]);
    }
    /**
     * 개별 추천 키워드를 등록합니다.
     *
     * @param TrendingKeywordRequest $request 검증이 완료된 MCP 요청
     * @return JsonResponse 등록된 키워드 응답
     */
    #[OA\Post(
        path: '/api/mcp/tools/trending-keywords/store',
        summary: '실시간 키워드 등록',
        description: '인증 사용자의 조사 그룹에 상세 키워드를 등록하고 상세 Resource를 반환합니다.',
        tags: ['MCP'],
        security: [['bearerAuth' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['keyword_group_idx', 'keyword'],
                properties: [
                    new OA\Property(
                        property: 'keyword_group_idx',
                        type: 'integer',
                    ),
                    new OA\Property(
                        property: 'keyword',
                        type: 'string',
                    ),
                    new OA\Property(
                        property: 'category',
                        type: 'string',
                        nullable: true,
                    ),
                    new OA\Property(
                        property: 'recommended_title',
                        type: 'string',
                        nullable: true,
                    ),
                    new OA\Property(
                        property: 'recommended_rank',
                        type: 'integer',
                        nullable: true,
                    ),
                    new OA\Property(
                        property: 'recommended_platform',
                        type: 'string',
                        nullable: true,
                    ),
                    new OA\Property(
                        property: 'expected_traffic',
                        type: 'string',
                        nullable: true,
                    ),
                    new OA\Property(
                        property: 'revenue_potential',
                        type: 'string',
                        nullable: true,
                    ),
                    new OA\Property(
                        property: 'recommendation_score',
                        type: 'number',
                        nullable: true,
                    ),
                    new OA\Property(
                        property: 'selection_reason',
                        type: 'string',
                        nullable: true,
                    ),
                    new OA\Property(
                        property: 'core_content',
                        type: 'string',
                        nullable: true,
                    ),
                    new OA\Property(
                        property: 'writing_direction',
                        type: 'string',
                        nullable: true,
                    ),
                    new OA\Property(
                        property: 'traffic_type',
                        type: 'string',
                        nullable: true,
                    ),
                    new OA\Property(
                        property: 'source_info',
                        type: 'string',
                        nullable: true,
                    ),
                    new OA\Property(
                        property: 'publication_priority',
                        type: 'integer',
                        nullable: true,
                    ),
                    new OA\Property(
                        property: 'comment',
                        type: 'string',
                        nullable: true,
                    ),
                    new OA\Property(
                        property: 'use_flag',
                        type: 'integer',
                        nullable: true,
                    ),
                    new OA\Property(
                        property: 'agent_name',
                        type: 'string',
                        nullable: true,
                    ),
                    new OA\Property(
                        property: 'job_reason',
                        type: 'string',
                        nullable: true,
                    ),
                ],
                type: 'object'
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: '키워드 등록 성공',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(
                            property: 'success',
                            type: 'boolean',
                        ),
                        new OA\Property(
                            property: 'message',
                            type: 'string',
                        ),
                        new OA\Property(
                            property: 'data',
                            ref: '#/components/schemas/TrendingKeywordDetailResource'
                        ),
                    ],
                    type: 'object'
                )
            ),
        ]
    )]
    public function storeKeyword(TrendingKeywordRequest $request): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => '키워드 등록 성공',
            'data' => new TrendingKeywordResource($this->service->createKeyword($request->validated())),
        ]);
    }
    /**
     * 추천 키워드를 여러 건 등록합니다.
     *
     * @param TrendingKeywordRequest $request 검증이 완료된 MCP 요청
     * @return JsonResponse 등록된 키워드 목록 응답
     */
    #[OA\Post(
        path: '/api/mcp/tools/trending-keywords/bulk-store',
        summary: '실시간 키워드 일괄 등록',
        description: '인증 사용자의 키워드 그룹에 여러 상세 키워드를 등록하고 상세 Resource 목록을 반환합니다.',
        tags: ['MCP'],
        security: [['bearerAuth' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['keyword_group_idx', 'items'],
                properties: [
                    new OA\Property(
                        property: 'keyword_group_idx',
                        type: 'integer',
                    ),
                    new OA\Property(
                        property: 'items',
                        type: 'array',
                        items: new OA\Items(
                            type: 'object',
                            required: ['keyword'],
                            properties: [
                                new OA\Property(
                                    property: 'keyword',
                                    type: 'string'
                                ),
                                new OA\Property(
                                    property: 'category',
                                    type: 'string',
                                    nullable: true
                                ),
                                new OA\Property(
                                    property: 'recommended_title',
                                    type: 'string',
                                    nullable: true
                                ),
                                new OA\Property(
                                    property: 'recommended_rank',
                                    type: 'integer',
                                    nullable: true
                                ),
                                new OA\Property(
                                    property: 'recommended_platform',
                                    type: 'string',
                                    nullable: true
                                ),
                                new OA\Property(
                                    property: 'expected_traffic',
                                    type: 'string',
                                    nullable: true
                                ),
                                new OA\Property(
                                    property: 'revenue_potential',
                                    type: 'string',
                                    nullable: true
                                ),
                                new OA\Property(
                                    property: 'recommendation_score',
                                    type: 'number',
                                    nullable: true
                                ),
                                new OA\Property(
                                    property: 'selection_reason',
                                    type: 'string',
                                    nullable: true
                                ),
                                new OA\Property(
                                    property: 'core_content',
                                    type: 'string',
                                    nullable: true
                                ),
                                new OA\Property(
                                    property: 'writing_direction',
                                    type: 'string',
                                    nullable: true
                                ),
                                new OA\Property(
                                    property: 'traffic_type',
                                    type: 'string',
                                    nullable: true
                                ),
                                new OA\Property(
                                    property: 'source_info',
                                    type: 'string',
                                    nullable: true
                                ),
                                new OA\Property(
                                    property: 'publication_priority',
                                    type: 'integer',
                                    nullable: true
                                ),
                                new OA\Property(
                                    property: 'comment',
                                    type: 'string',
                                    nullable: true
                                ),
                                new OA\Property(
                                    property: 'use_flag',
                                    type: 'integer',
                                    nullable: true
                                ),
                            ]
                        )
                    ),
                    new OA\Property(
                        property: 'agent_name',
                        type: 'string',
                        nullable: true,
                    ),
                    new OA\Property(
                        property: 'job_reason',
                        type: 'string',
                        nullable: true,
                    ),
                ],
                type: 'object'
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: '키워드 일괄 등록 성공',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(
                            property: 'success',
                            type: 'boolean',
                        ),
                        new OA\Property(
                            property: 'message',
                            type: 'string',
                        ),
                        new OA\Property(
                            property: 'data',
                            type: 'array',
                            items: new OA\Items(ref: '#/components/schemas/TrendingKeywordDetailResource')
                        ),
                    ],
                    type: 'object'
                )
            ),
        ]
    )]
    public function bulkStoreKeyword(TrendingKeywordRequest $request): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => '키워드 일괄 등록 성공',
            'data' => TrendingKeywordResource::collection($this->service->bulkCreateKeywords($request->validated())),
        ]);
    }
    /**
     * 개별 추천 키워드를 수정합니다.
     *
     * @param TrendingKeywordRequest $request 검증이 완료된 MCP 요청
     * @return JsonResponse 수정된 키워드 응답
     */
    #[OA\Post(
        path: '/api/mcp/tools/trending-keywords/update',
        summary: '실시간 키워드 수정',
        description: '인증 사용자의 상세 키워드를 수정하고 상세 Resource를 반환합니다.',
        tags: ['MCP'],
        security: [['bearerAuth' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['idx'],
                properties: [
                    new OA\Property(
                        property: 'idx',
                        type: 'integer',
                    ),
                    new OA\Property(
                        property: 'keyword',
                        type: 'string',
                        nullable: true,
                    ),
                    new OA\Property(
                        property: 'category',
                        type: 'string',
                        nullable: true,
                    ),
                    new OA\Property(
                        property: 'recommended_title',
                        type: 'string',
                        nullable: true,
                    ),
                    new OA\Property(
                        property: 'recommended_rank',
                        type: 'integer',
                        nullable: true,
                    ),
                    new OA\Property(
                        property: 'recommended_platform',
                        type: 'string',
                        nullable: true,
                    ),
                    new OA\Property(
                        property: 'expected_traffic',
                        type: 'string',
                        nullable: true,
                    ),
                    new OA\Property(
                        property: 'revenue_potential',
                        type: 'string',
                        nullable: true,
                    ),
                    new OA\Property(
                        property: 'recommendation_score',
                        type: 'number',
                        nullable: true,
                    ),
                    new OA\Property(
                        property: 'selection_reason',
                        type: 'string',
                        nullable: true,
                    ),
                    new OA\Property(
                        property: 'core_content',
                        type: 'string',
                        nullable: true,
                    ),
                    new OA\Property(
                        property: 'writing_direction',
                        type: 'string',
                        nullable: true,
                    ),
                    new OA\Property(
                        property: 'traffic_type',
                        type: 'string',
                        nullable: true,
                    ),
                    new OA\Property(
                        property: 'source_info',
                        type: 'string',
                        nullable: true,
                    ),
                    new OA\Property(
                        property: 'publication_priority',
                        type: 'integer',
                        nullable: true,
                    ),
                    new OA\Property(
                        property: 'comment',
                        type: 'string',
                        nullable: true,
                    ),
                    new OA\Property(
                        property: 'use_flag',
                        type: 'integer',
                        nullable: true,
                    ),
                    new OA\Property(
                        property: 'agent_name',
                        type: 'string',
                        nullable: true,
                    ),
                    new OA\Property(
                        property: 'job_reason',
                        type: 'string',
                        nullable: true,
                    ),
                ],
                type: 'object'
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: '키워드 수정 성공',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(
                            property: 'success',
                            type: 'boolean',
                        ),
                        new OA\Property(
                            property: 'message',
                            type: 'string',
                        ),
                        new OA\Property(
                            property: 'data',
                            ref: '#/components/schemas/TrendingKeywordDetailResource'
                        ),
                    ],
                    type: 'object'
                )
            ),
        ]
    )]
    public function updateKeyword(TrendingKeywordRequest $request): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => '키워드 수정 성공',
            'data' => new TrendingKeywordResource($this->service->updateKeyword($request->validated())),
        ]);
    }
    /**
     * 개별 추천 키워드를 Soft Delete 처리합니다.
     *
     * @param TrendingKeywordRequest $request 검증이 완료된 MCP 요청
     * @return JsonResponse 삭제된 키워드 응답
     */
    #[OA\Post(
        path: '/api/mcp/tools/trending-keywords/destroy',
        summary: '실시간 키워드 삭제',
        description: '인증 사용자의 상세 키워드를 Soft Delete하고 상세 Resource를 반환합니다.',
        tags: ['MCP'],
        security: [['bearerAuth' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['idx'],
                properties: [
                    new OA\Property(
                        property: 'idx',
                        type: 'integer',
                    ),
                    new OA\Property(
                        property: 'agent_name',
                        type: 'string',
                        nullable: true,
                    ),
                    new OA\Property(
                        property: 'job_reason',
                        type: 'string',
                        nullable: true,
                    ),
                ],
                type: 'object'
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: '키워드 삭제 성공',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(
                            property: 'success',
                            type: 'boolean',
                        ),
                        new OA\Property(
                            property: 'message',
                            type: 'string',
                        ),
                        new OA\Property(
                            property: 'data',
                            ref: '#/components/schemas/TrendingKeywordDetailResource'
                        ),
                    ],
                    type: 'object'
                )
            ),
        ]
    )]
    public function destroyKeyword(TrendingKeywordRequest $request): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => '키워드 삭제 성공',
            'data' => new TrendingKeywordResource($this->service->deleteKeyword($request->validated())),
        ]);
    }
}
