<?php

namespace App\Http\Controllers\Mcp\Tools;

use App\Http\Controllers\Controller;
use App\Http\Requests\Mcp\Tools\AiDiaryRequest;
use App\Http\Resources\Mcp\Tools\AiDiaryResource;
use App\Services\Api\AiDiaryService;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;

/**
 * AI 다이어리 MCP API 컨트롤러
 */
class AiDiaryController extends Controller
{
    /**
     * AI 다이어리 서비스를 주입받아 컨트롤러를 생성한다.
     */
    public function __construct(
        private readonly AiDiaryService $service
    ) {
    }

    /**
     * AI 다이어리 기본 목록을 반환한다.
     *
     * @param AiDiaryRequest $request 검증이 완료된 MCP 요청
     * @return JsonResponse 페이지 단위 AI 다이어리 목록
     */
    #[OA\Post(
        path: '/api/mcp/tools/ai-diaries',
        summary: 'AI 다이어리 조회',
        description: '인증 사용자의 AI 다이어리 기본 정보를 조회합니다.',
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
                        example: '여행 계획'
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
                description: 'AI 다이어리 조회 성공',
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
                            example: 'AI 다이어리 목록 조회 성공'
                        ),
                        new OA\Property(
                            property: 'data',
                            type: 'array',
                            items: new OA\Items(type: 'object')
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
    public function index(AiDiaryRequest $request): JsonResponse
    {
        $data = $request->validated();
        $diaries = $this->service->getAiDiaries($data);

        return response()->json([
            'success' => true,
            'message' => 'AI 다이어리 목록 조회 성공',
            'data' => AiDiaryResource::collection($diaries->items()),
            'pagination' => [
                'current_page' => $diaries->currentPage(),
                'per_page' => $diaries->perPage(),
                'total' => $diaries->total(),
                'last_page' => $diaries->lastPage(),
                'has_more' => $diaries->hasMorePages(),
                'next_page' => $diaries->hasMorePages()
                    ? $diaries->currentPage() + 1
                    : null,
            ],
        ]);
    }

    /**
     * AI 다이어리 상세 목록을 반환한다.
     */
    #[OA\Post(
        path: '/api/mcp/tools/ai-diary-details',
        summary: 'AI 다이어리 상세 조회',
        description: '인증 사용자의 AI 다이어리 상세 대화 기록을 조회합니다.',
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
                        property: 'diary_idx',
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
                description: 'AI 다이어리 상세 조회 성공',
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
                            example: 'AI 다이어리 상세 목록 조회 성공'
                        ),
                        new OA\Property(
                            property: 'data',
                            type: 'array',
                            items: new OA\Items(type: 'object')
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
    public function details(AiDiaryRequest $request): JsonResponse
    {
        $details = $this->service->getAiDiaryDetails($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'AI 다이어리 상세 목록 조회 성공',
            'data' => AiDiaryResource::collection($details->items()),
            'pagination' => [
                'current_page' => $details->currentPage(),
                'per_page' => $details->perPage(),
                'total' => $details->total(),
                'last_page' => $details->lastPage(),
                'has_more' => $details->hasMorePages(),
                'next_page' => $details->hasMorePages()
                    ? $details->currentPage() + 1
                    : null,
            ],
        ]);
    }

}
