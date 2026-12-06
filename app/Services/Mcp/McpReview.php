<?php

namespace App\Services\Mcp;

use App\Models\User;
use Illuminate\Support\Facades\DB;

final class McpReview
{
    public const CONNECTION = 'mcp_review';
    public const CLAIM = 'rv';
    public const REQUEST_ATTRIBUTE = 'mcp_review';

    public static function enabled(): bool
    {
        return count(self::emails()) > 0;
    }

    public static function emails(): array
    {
        return array_map('strtolower', (array) config('mcp.review.emails', []));
    }

    public static function isReviewEmail(?string $email): bool
    {
        $email = strtolower(trim((string) $email));

        return $email !== ''
            && (str_starts_with($email, 'openai')
                || in_array($email, self::emails(), true));
    }

    public static function isReviewRequest(): bool
    {
        return app()->bound('request')
            && request()->attributes->get(self::REQUEST_ATTRIBUTE) === true;
    }

    public static function findUserByEmail(string $email): ?User
    {
        return User::on(self::CONNECTION)->where('email', $email)->first();
    }

    public static function findUser($userId): ?User
    {
        return User::on(self::CONNECTION)->find($userId);
    }

    public static function permissionNames(User $user): array
    {
        $conn = DB::connection(self::CONNECTION);
        $modelType = $user->getMorphClass();
        $roleIds = $conn->table('model_has_roles')
            ->join('roles', 'roles.id', '=', 'model_has_roles.role_id')
            ->where('model_has_roles.model_type', $modelType)
            ->where('model_has_roles.model_id', $user->getKey())
            ->where('roles.use', 1)
            ->pluck('model_has_roles.role_id');

        $permissionIds = $conn->table('role_has_permissions')
            ->whereIn('role_id', $roleIds)
            ->pluck('permission_id')
            ->merge($conn->table('model_has_permissions')
                ->where('model_type', $modelType)
                ->where('model_id', $user->getKey())
                ->pluck('permission_id'))
            ->unique();

        return $conn->table('permissions')
            ->whereIn('id', $permissionIds)
            ->pluck('name')
            ->values()
            ->toArray();
    }
}
