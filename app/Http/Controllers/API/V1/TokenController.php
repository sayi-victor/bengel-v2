<?php

namespace App\Http\Controllers\API\V1;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\ApiTokenService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Laravel\Sanctum\PersonalAccessToken;

class TokenController extends Controller
{
    /**
     * List the authenticated user's tokens.
     */
    public function index(Request $request): JsonResponse
    {
        $user = $this->user($request);

        $tokens = $user->tokens()
            ->latest()
            ->get()
            ->map(fn (PersonalAccessToken $token): array => $this->tokenData($token))
            ->values();

        return response()->json([
            'success' => true,
            'data' => $tokens,
            'meta' => [
                'count' => $tokens->count(),
                'limit' => ApiTokenService::MAX_TOKENS,
            ],
        ]);
    }

    /**
     * Create a new personal access token.
     */
    public function store(Request $request, ApiTokenService $apiTokens): JsonResponse
    {
        $user = $this->user($request);

        $validated = $request->validate([
            'name' => ['nullable', 'string', 'max:255'],
        ]);

        $name = trim((string) ($validated['name'] ?? '')) ?: 'api-token';
        $token = $apiTokens->create($user, $name);

        return response()->json([
            'success' => true,
            'data' => [
                ...$this->tokenData($token->accessToken),
                'token' => $token->plainTextToken,
            ],
            'meta' => [
                'count' => $user->tokens()->count(),
                'limit' => ApiTokenService::MAX_TOKENS,
            ],
        ], 201);
    }

    /**
     * Revoke one of the authenticated user's tokens.
     */
    public function destroy(Request $request, string $id): JsonResponse
    {
        $user = $this->user($request);

        $token = $user->tokens()->find($id);

        if (! $token) {
            return response()->json([
                'success' => false,
                'message' => 'Token not found',
            ], 404);
        }

        $token->delete();

        return response()->json([
            'success' => true,
            'message' => 'Token revoked',
            'meta' => [
                'count' => $user->tokens()->count(),
                'limit' => ApiTokenService::MAX_TOKENS,
            ],
        ]);
    }

    /**
     * Get the authenticated user.
     */
    private function user(Request $request): User
    {
        $user = $request->user();

        if (! $user instanceof User) {
            abort(401, 'Unauthenticated.');
        }

        return $user;
    }

    /**
     * Format a token for API responses without exposing its hash.
     *
     * @return array<string, mixed>
     */
    private function tokenData(PersonalAccessToken $token): array
    {
        return [
            'id' => $token->id,
            'name' => $token->name,
            'abilities' => $token->abilities,
            'last_used_at' => $token->last_used_at,
            'expires_at' => $token->expires_at,
            'created_at' => $token->created_at,
        ];
    }
}
