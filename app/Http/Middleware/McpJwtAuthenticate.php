<?php

namespace App\Http\Middleware;

use App\Services\Mcp\McpReview;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;

class McpJwtAuthenticate
{
    public function handle(Request $request, Closure $next)
    {
        Log::channel('mcp')->info('MCP JWT middleware entered', [
            'method' => $request->method(),
            'path' => $request->path(),
            'bearer_exists' => $request->bearerToken() ? true : false,
        ]);

        $token = $request->bearerToken();

        if (!$token) {
            Log::channel('mcp')->warning('MCP authorization missing', [
                'path' => $request->path(),
            ]);

            return response()->json([
                'error' => 'authorization_required',
            ], 401, [
                'WWW-Authenticate' =>
                    'Bearer resource_metadata="' .
                    rtrim(config('app.url'), '/') .
                    '/.well-known/oauth-protected-resource"',
            ]);
        }

        try {
            $payload = JWTAuth::setToken($token)->getPayload();

            if (($payload->get('token_type') ?? '') !== 'access') {
                Log::channel('mcp')->warning('MCP invalid token type', [
                    'token_type' => $payload->get('token_type'),
                ]);

                return response()->json([
                    'error' => 'invalid_token',
                ], 401);
            }

            $payload = JWTAuth::setToken($token)->getPayload();
            $isReview = (bool) $payload->get(McpReview::CLAIM);

            if ($isReview) {
                if (!McpReview::enabled()) {
                    return response()->json(['error' => 'review_disabled'], 401);
                }

                $user = McpReview::findUser($payload->get('sub'));
                if ($user) {
                    Auth::guard('mcp_jwt')->setUser($user);
                    $request->attributes->set(McpReview::REQUEST_ATTRIBUTE, true);
                }
            } else {
                $user = JWTAuth::setToken($token)->authenticate();
            }

            if (!$user || !$user->canAccessMcp()) {
                Log::channel('mcp')->warning('MCP forbidden user', [
                    'user_id' => $user ? $user->idx : null,
                ]);

                return response()->json([
                    'error' => 'forbidden',
                    'message' => $user
                        ? $user->mcpBlockedReason()
                        : 'User not found.',
                ], 403);
            }

            Auth::setUser($user);

            // Review tokens must use the review database for every MCP tool query.
            // This covers both Eloquent models and direct DB facade calls in the
            // domain services. Restore the previous default after the request so
            // long-running workers cannot leak the review connection.
            $previousConnection = config('database.default');
            if ($isReview) {
                DB::setDefaultConnection(McpReview::CONNECTION);
            }

            Log::channel('mcp')->info('MCP JWT authenticated', [
                'user_id' => $user->idx,
            ]);

            try {
                return $next($request);
            } finally {
                DB::setDefaultConnection($previousConnection);
            }
        } catch (\Throwable $e) {
            Log::channel('mcp')->warning('MCP JWT failed', [
                'message' => $e->getMessage(),
            ]);

            return response()->json([
                'error' => 'invalid_token',
            ], 401);
        }
    }
}
