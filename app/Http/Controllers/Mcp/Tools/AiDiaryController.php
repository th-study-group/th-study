<?php

namespace App\Http\Controllers\Mcp\Tools;

use App\Http\Controllers\Controller;
use App\Http\Requests\Mcp\Tools\AiDiaryRequest;
use App\Http\Resources\Mcp\Tools\AiDiaryDetailResource;
use App\Http\Resources\Mcp\Tools\AiDiaryResource;
use App\Services\Api\AiDiaryService;
use Illuminate\Http\JsonResponse;
use App\Http\Resources\Mcp\Tools\AiAgentJobHistoryResource;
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
                            items: new OA\Items(
                                properties: [
                                    new OA\Property(
                                        property: 'ai_diary_idx',
                                        type: 'integer',
                                    ),
                                    new OA\Property(
                                        property: 'title',
                                        type: 'string',
                                    ),
                                    new OA\Property(
                                        property: 'conversation_identifier',
                                        type: 'string',
                                        nullable: true,
                                    ),
                                    new OA\Property(
                                        property: 'topic',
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
                                        property: 'create_datetime',
                                        type: 'string',
                                        nullable: true,
                                        description: 'Y-m-d H:i:s, 애플리케이션 시간대'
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
                            items: new OA\Items(
                                properties: [
                                    new OA\Property(
                                        property: 'ai_diary_detail_idx',
                                        type: 'integer',
                                    ),
                                    new OA\Property(
                                        property: 'ai_diary_idx',
                                        type: 'integer',
                                        description: '부모 AI 다이어리 FK의 기존 호환 alias',
                                    ),
                                    new OA\Property(
                                        property: 'diary_idx',
                                        type: 'integer',
                                        description: '부모 AI 다이어리 FK',
                                    ),
                                    new OA\Property(
                                        property: 'title',
                                        type: 'string',
                                    ),
                                    new OA\Property(
                                        property: 'conversation_date',
                                        type: 'string',
                                        example: '2026-12-25',
                                        description: 'YYYY-MM-DD 날짜 전용 값'
                                    ),
                                    new OA\Property(
                                        property: 'agent_name',
                                        type: 'string',
                                    ),
                                    new OA\Property(
                                        property: 'create_datetime',
                                        type: 'string',
                                        nullable: true,
                                        description: 'Y-m-d H:i:s, 애플리케이션 시간대'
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
    public function details(AiDiaryRequest $request): JsonResponse
    {
        $details = $this->service->getAiDiaryDetails($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'AI 다이어리 상세 목록 조회 성공',
            'data' => AiDiaryDetailResource::collection($details->items()),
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

    /**
     * AI 일기 기본 기록을 등록합니다.
     *
     * @param AiDiaryRequest $request 검증이 완료된 MCP 요청
     * @return JsonResponse 등록된 AI 일기 응답
     */
    public function store(AiDiaryRequest $request): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => 'AI 일기 등록 성공',
            'data' => new AiDiaryResource($this->service->createDiary($request->validated())),
        ]);
    }

    /**
     * AI 일기 기본 기록을 수정합니다.
     *
     * @param AiDiaryRequest $request 검증이 완료된 MCP 요청
     * @return JsonResponse 수정된 AI 일기 응답
     */
    public function update(AiDiaryRequest $request): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => 'AI 일기 수정 성공',
            'data' => new AiDiaryResource($this->service->updateDiary($request->validated())),
        ]);
    }

    /**
     * AI 일기 기본 기록을 Soft Delete 처리합니다.
     *
     * @param AiDiaryRequest $request 검증이 완료된 MCP 요청
     * @return JsonResponse 삭제된 AI 일기 응답
     */
    public function destroy(AiDiaryRequest $request): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => 'AI 일기 삭제 성공',
            'data' => new AiDiaryResource($this->service->deleteDiary($request->validated())),
        ]);
    }

    /**
     * AI 일기 상세 기록을 등록합니다.
     *
     * @param AiDiaryRequest $request 검증이 완료된 MCP 요청
     * @return JsonResponse 등록된 AI 일기 상세 응답
     */
    public function storeDetail(AiDiaryRequest $request): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => 'AI 일기 상세 등록 성공',
            'data' => new AiDiaryDetailResource($this->service->createDetail($request->validated())),
        ]);
    }

    /**
     * AI 일기 상세 기록을 수정합니다.
     *
     * @param AiDiaryRequest $request 검증이 완료된 MCP 요청
     * @return JsonResponse 수정된 AI 일기 상세 응답
     */
    public function updateDetail(AiDiaryRequest $request): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => 'AI 일기 상세 수정 성공',
            'data' => new AiDiaryDetailResource($this->service->updateDetail($request->validated())),
        ]);
    }

    /**
     * AI 일기 상세 기록을 Soft Delete 처리합니다.
     *
     * @param AiDiaryRequest $request 검증이 완료된 MCP 요청
     * @return JsonResponse 삭제된 AI 일기 상세 응답
     */
    public function destroyDetail(AiDiaryRequest $request): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => 'AI 일기 상세 삭제 성공',
            'data' => new AiDiaryDetailResource($this->service->deleteDetail($request->validated())),
        ]);
    }

    /**
     * AI 일기 상세 기록을 개사전 또는 노트에 연결합니다.
     *
     * @param AiDiaryRequest $request 검증이 완료된 MCP 요청
     * @return JsonResponse 매핑된 AI 일기 상세 응답
     */
    public function map(AiDiaryRequest $request): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => 'AI 일기 매핑 성공',
            'data' => new AiDiaryDetailResource($this->service->map($request->validated())),
        ]);
    }

    /**
     * AI 일기 상세 기록과 개사전 또는 노트의 연결을 해제합니다.
     *
     * @param AiDiaryRequest $request 검증이 완료된 MCP 요청
     * @return JsonResponse 매핑 해제된 AI 일기 상세 응답
     */
    public function unmap(AiDiaryRequest $request): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => 'AI 일기 매핑 해제 성공',
            'data' => new AiDiaryDetailResource($this->service->unmap($request->validated())),
        ]);
    }
    /**
     * 인증 사용자의 AI 일기 관련 작업 이력을 반환합니다.
     *
     * @param AiDiaryRequest $request 검증된 MCP 요청
     * @return JsonResponse 페이지 단위 작업 이력 응답
     */
    public function history(AiDiaryRequest $request): JsonResponse
    {
        $histories = $this->service->getHistories($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'AI 일기 작업 이력 조회 성공',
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

}
