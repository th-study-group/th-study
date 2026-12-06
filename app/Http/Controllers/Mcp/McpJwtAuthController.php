<?php

namespace App\Http\Controllers\Mcp;

use App\Http\Controllers\Controller;
use App\Http\Requests\Mcp\McpJwtLoginRequest;
use App\Http\Requests\Mcp\McpJwtRefreshRequest;
use App\Models\User;
use App\Services\Api\UserService;
use App\Services\Mcp\McpReview;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;

/**
 * JWT 로그인 컨틀롤러
 */
class McpJwtAuthController extends Controller
{
    public function __construct(
        private readonly UserService $userService
    ) {}

    /**
     * 로그인
     *
     * @param McpJwtLoginRequest $request
     * @return JsonResponse
     */
    public function login(McpJwtLoginRequest $request): JsonResponse
    {
        $validated = $request->validated();

        Log::channel('mcp')->info('MCP direct JWT login entered', [
            'email' => $validated['email'],
        ]);

        $isReview = McpReview::isReviewEmail($validated['email']);
        $candidateUser = $isReview
            ? McpReview::findUserByEmail($validated['email'])
            : $this->userService->findVerifiedByEmail($validated['email']);

        if (!$candidateUser) {
            $this->userService->recordLoginAttempt(
                email: $validated['email'],
                ip: $request->ip(),
                userAgent: $request->userAgent() ?? '',
                success: false,
                provider: 'local',
                reason: 'email_not_verified'
            );

            return response()->json([
                'message' => '이메일 인증이 완료된 계정만 로그인할 수 있습니다.',
            ], 403);
        }

        /** @var \PHPOpenSourceSaver\JWTAuth\JWTGuard $guard */
        $guard = Auth::guard('mcp_jwt');
        $reviewUser = $isReview ? McpReview::findUserByEmail($validated['email']) : null;
        $accessToken = $isReview
            ? (($reviewUser && password_verify($validated['password'], (string) $reviewUser->getAuthPassword()))
                ? $guard->claims(['token_type' => 'access', McpReview::CLAIM => true])->fromUser($reviewUser)
                : false)
            : $guard->claims(['token_type' => 'access'])->attempt([
                'email' => $validated['email'],
                'password' => $validated['password'],
            ]);

        if (!$accessToken) {
            $this->userService->recordLoginAttempt(
                email: $validated['email'],
                ip: $request->ip(),
                userAgent: $request->userAgent() ?? '',
                success: false,
                provider: 'local',
                reason: 'invalid_credentials'
            );

            Log::channel('mcp')->warning('MCP direct JWT login failed', [
                'email' => $validated['email'],
            ]);

            return response()->json([
                'message' => '이메일 또는 비밀번호가 올바르지 않습니다.',
            ], 401);
        }

        /** @var \App\Models\User|null $user */
        $user = $isReview ? $reviewUser : Auth::guard('mcp_jwt')->user();

        if (!$user || !$user->canAccessMcp()) {
            $this->userService->recordLoginAttempt(
                email: $validated['email'],
                ip: $request->ip(),
                userAgent: $request->userAgent() ?? '',
                success: false,
                provider: 'local',
                reason: 'mcp_access_denied'
            );

            Log::channel('mcp')->warning('MCP direct JWT login blocked', [
                'user_id' => $user ? $user->getAuthIdentifier() : null,
                'reason' => $user ? $user->mcpBlockedReason() : 'User not found.',
            ]);

            return response()->json([
                'message' => $user ? $user->mcpBlockedReason() : 'User not found.',
            ], 403);
        }

        JWTAuth::factory()->setTTL((int) config('jwt.refresh_ttl', 20160));

        $refreshClaims = [
            'token_type' => 'refresh',
        ];
        if ($isReview) {
            $refreshClaims[McpReview::CLAIM] = true;
        }
        $refreshToken = JWTAuth::claims($refreshClaims)->fromUser($user);

        JWTAuth::factory()->setTTL((int) config('jwt.ttl', 30));

        $this->userService->recordLoginAttempt(
            email: $user->email,
            ip: $request->ip(),
            userAgent: $request->userAgent() ?? '',
            success: true,
            provider: 'local'
        );

        Log::channel('mcp')->info('MCP direct JWT login issued', [
            'user_id' => $user->getAuthIdentifier(),
            'expires_in' => (int) config('jwt.ttl', 30) * 60,
        ]);

        return response()->json([
            'access_token' => $accessToken,
            'refresh_token' => $refreshToken,
            'token_type' => 'Bearer',
            'expires_in' => (int) config('jwt.ttl', 30) * 60,
        ], 200, [
            'Cache-Control' => 'no-store',
            'Pragma' => 'no-cache',
        ]);
    }

    public function refresh(McpJwtRefreshRequest $request): JsonResponse
    {
        $validated = $request->validated();

        Log::channel('mcp')->info('MCP direct JWT refresh entered', [
            'refresh_token_exists' => !empty($validated['refresh_token']),
        ]);

        try {
            $refreshToken = $validated['refresh_token'];

            $payload = JWTAuth::setToken($refreshToken)->getPayload();

            if (($payload->get('token_type') ?? '') !== 'refresh') {
                Log::channel('mcp')->warning('MCP direct JWT refresh invalid token type', [
                    'token_type' => $payload->get('token_type'),
                ]);

                return response()->json([
                    'message' => '잘못된 refresh token입니다.',
                ], 401);
            }

            $isReview = (bool) $payload->get(McpReview::CLAIM);
            $user = $isReview
                ? McpReview::findUser($payload->get('sub'))
                : JWTAuth::setToken($refreshToken)->authenticate();

            if (!$user || !$user->canAccessMcp()) {
                Log::channel('mcp')->warning('MCP direct JWT refresh blocked', [
                    'user_id' => $user ? $user->getAuthIdentifier() : null,
                    'reason' => $user ? $user->mcpBlockedReason() : 'User not found.',
                ]);

                return response()->json([
                    'message' => $user ? $user->mcpBlockedReason() : 'User not found.',
                ], 403);
            }

            JWTAuth::factory()->setTTL((int) config('jwt.ttl', 30));

            $claims = [
                'token_type' => 'access',
            ];
            if ($isReview) {
                $claims[McpReview::CLAIM] = true;
            }
            $newAccessToken = JWTAuth::claims($claims)->fromUser($user);

            Log::channel('mcp')->info('MCP direct JWT refreshed', [
                'user_id' => $user->getAuthIdentifier(),
                'expires_in' => (int) config('jwt.ttl', 30) * 60,
            ]);

            return response()->json([
                'access_token' => $newAccessToken,
                'token_type' => 'Bearer',
                'expires_in' => (int) config('jwt.ttl', 30) * 60,
            ], 200, [
                'Cache-Control' => 'no-store',
                'Pragma' => 'no-cache',
            ]);
        } catch (\Throwable $e) {
            Log::channel('mcp')->warning('MCP direct JWT refresh failed', [
                'message' => $e->getMessage(),
            ]);

            return response()->json([
                'message' => 'refresh 실패',
            ], 401);
        }
    }
}
