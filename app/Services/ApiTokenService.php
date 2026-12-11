<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Validation\ValidationException;
use Laravel\Sanctum\NewAccessToken;

class ApiTokenService
{
    public const MAX_TOKENS = 5;

    /**
     * Create a personal access token for the user.
     *
     * @throws ValidationException
     */
    public function create(User $user, string $name): NewAccessToken
    {
        if ($user->tokens()->count() >= self::MAX_TOKENS) {
            throw ValidationException::withMessages([
                'name' => 'You have reached the maximum of '.self::MAX_TOKENS.' API tokens. Revoke one before creating another.',
            ]);
        }

        return $user->createToken($name);
    }
}
