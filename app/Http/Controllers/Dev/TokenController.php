<?php

namespace App\Http\Controllers\Dev;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\ApiTokenService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TokenController extends Controller
{
    /**
     * Create a named token for the signed-in developer.
     */
    public function store(Request $request, ApiTokenService $apiTokens): RedirectResponse
    {
        $user = Auth::user();

        if (! $user instanceof User) {
            return redirect()->route('dev.login');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
        ]);

        $name = (string) $validated['name'];
        $token = $apiTokens->create($user, $name);

        return redirect()
            ->route('dev.login')
            ->with('status', 'Token created successfully.')
            ->with('new_token', $token->plainTextToken)
            ->with('new_token_name', $name);
    }

    /**
     * Revoke one of the signed-in developer's tokens.
     */
    public function destroy(string $id): RedirectResponse
    {
        $user = Auth::user();

        if (! $user instanceof User) {
            return redirect()->route('dev.login');
        }

        $token = $user->tokens()->find($id);

        abort_unless($token, 404);

        $token->delete();

        return redirect()->route('dev.login')->with('status', 'Token revoked.');
    }
}
