<?php

namespace App\Http\Controllers\Dev;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\ApiTokenService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class LoginController extends Controller
{
    /**
     * Show the login form or the signed-in token dashboard.
     */
    public function show(Request $request): View
    {
        $user = $request->user();

        if (! $user instanceof User) {
            return view('dev.login', [
                'tokenLimit' => ApiTokenService::MAX_TOKENS,
            ]);
        }

        return view('dev.tokens', [
            'email' => $user->email,
            'tokens' => $user->tokens()->latest()->get(),
            'tokenLimit' => ApiTokenService::MAX_TOKENS,
        ]);
    }

    /**
     * Authenticate the developer.
     */
    public function store(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt([
            'email' => $credentials['email'],
            'password' => $credentials['password'],
        ])) {
            throw ValidationException::withMessages([
                'email' => 'The provided credentials do not match our records.',
            ]);
        }

        $request->session()->regenerate();

        return redirect()->route('dev.login');
    }

    /**
     * Sign the developer out.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('dev.login');
    }
}
