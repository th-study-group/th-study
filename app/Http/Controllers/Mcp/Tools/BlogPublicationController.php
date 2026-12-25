<?php

namespace App\Http\Controllers\Mcp\Tools;

use App\Http\Controllers\Controller;
use App\Http\Requests\Mcp\Tools\BlogPublicationRequest;
use App\Http\Resources\Mcp\Tools\BlogPublicationResource;
use App\Services\Api\BlogPublicationService;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;

/**
 * 플랫폼별 포스팅 이력 MCP API 컨트롤러
 */
class BlogPublicationController extends Controller
{
    /**
     * 포스팅 이력 서비스를 주입받아 컨트롤러를 생성한다.
     */
    public function __construct(
        private readonly BlogPublicationService $service
    ) {
    }

    /**
     * 플랫폼별 포스팅 이력 목록을 반환한다.
     */
    #[OA\Post(
        path: '/api/mcp/tools/blog-publications',
        summary: '포스팅 이력 조회',
        description: '인증 사용자의 플랫폼별 실제 포스팅 이력을 조회합니다.',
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
                        property: 'platform',
                        type: 'string',
                        nullable: true,
                        example: 'naver'
                    ),
                    new OA\Property(
                        property: 'title',
                        type: 'string',
                        nullable: true,
                        example: '순천만습지 여행 후기'
                    ),
                    new OA\Property(
                        property: 'trending_keyword_idx',
                        type: 'integer',
                        nullable: true,
                        example: 1
                    ),
                    new OA\Property(
                        property: 'diary_detail_idx',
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
        responses: [
            new OA\Response(
                response: 200,
                description: '포스팅 이력 조회 성공',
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
                            example: '포스팅 이력 목록 조회 성공'
                        ),
                        new OA\Property(
                            property: 'data',
                            type: 'array',
                            items: new OA\Items(
                                properties: [
                                    new OA\Property(
                                        property: 'blog_publication_idx',
                                        type: 'integer',
                                        example: 1
                                    ),
                                    new OA\Property(
                                        property: 'platform',
                                        type: 'string',
                                        example: 'naver'
                                    ),
                                    new OA\Property(
                                        property: 'title',
                                        type: 'string',
                                        example: '순천만습지 여행 후기'
                                    ),
                                    new OA\Property(
                                        property: 'content',
                                        type: 'string'
                                    ),
                                    new OA\Property(
                                        property: 'trending_keyword_idx',
                                        type: 'integer',
                                        nullable: true
                                    ),
                                    new OA\Property(
                                        property: 'diary_detail_idx',
                                        type: 'integer',
                                        nullable: true
                                    ),
                                    new OA\Property(
                                        property: 'note_idx',
                                        type: 'integer',
                                        nullable: true
                                    ),
                                    new OA\Property(
                                        property: 'published_datetime',
                                        type: 'string',
                                        nullable: true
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
    public function index(BlogPublicationRequest $request): JsonResponse
    {
        $publications = $this->service->getBlogPublications($request->validated());

        return response()->json([
            'success' => true,
            'message' => '포스팅 이력 목록 조회 성공',
            'data' => BlogPublicationResource::collection($publications->items()),
            'pagination' => [
                'current_page' => $publications->currentPage(),
                'per_page' => $publications->perPage(),
                'total' => $publications->total(),
                'last_page' => $publications->lastPage(),
                'has_more' => $publications->hasMorePages(),
                'next_page' => $publications->hasMorePages()
                    ? $publications->currentPage() + 1
                    : null,
            ],
        ]);
    }

    /**
     * 포스팅 발행 이력을 등록합니다.
     *
     * @param BlogPublicationRequest $request 검증이 완료된 MCP 요청
     * @return JsonResponse 등록된 포스팅 이력 응답
     */
    public function store(BlogPublicationRequest $request): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => '포스팅 이력 등록 성공',
            'data' => new BlogPublicationResource($this->service->create($request->validated())),
        ]);
    }

    /**
     * 포스팅 발행 이력을 수정합니다.
     *
     * @param BlogPublicationRequest $request 검증이 완료된 MCP 요청
     * @return JsonResponse 수정된 포스팅 이력 응답
     */
    public function update(BlogPublicationRequest $request): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => '포스팅 이력 수정 성공',
            'data' => new BlogPublicationResource($this->service->update($request->validated())),
        ]);
    }

    /**
     * 포스팅 발행 이력을 Soft Delete 처리합니다.
     *
     * @param BlogPublicationRequest $request 검증이 완료된 MCP 요청
     * @return JsonResponse 삭제된 포스팅 이력 응답
     */
    public function destroy(BlogPublicationRequest $request): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => '포스팅 이력 삭제 성공',
            'data' => new BlogPublicationResource($this->service->delete($request->validated())),
        ]);
    }
}
