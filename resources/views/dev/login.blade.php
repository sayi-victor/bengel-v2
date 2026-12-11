@extends('layouts.dev')

@section('title', 'Developer access')

@section('content')
    <div>
        <h2 class="text-2xl font-bold tracking-tight">Sign in</h2>
        <p class="mt-2 text-sm text-ink/60">Use your developer account to manage API tokens.</p>
    </div>

    <form method="POST" action="{{ route('dev.login.store') }}" class="mt-8 space-y-5">
        @csrf

        <div>
            <label for="email" class="form-label">Email</label>
            <input
                id="email"
                name="email"
                type="email"
                value="{{ old('email') }}"
                required
                autofocus
                autocomplete="username"
                placeholder="you@example.com"
                class="form-field"
            >
        </div>

        <div>
            <label for="password" class="form-label">Password</label>
            <input
                id="password"
                name="password"
                type="password"
                required
                autocomplete="current-password"
                placeholder="&bull;&bull;&bull;&bull;&bull;&bull;&bull;&bull;"
                class="form-field"
            >
        </div>

        <button type="submit" class="btn-primary w-full">Sign in</button>
    </form>

    <p class="mt-6 text-xs text-ink/50">
        Tokens authenticate requests with an <code class="font-mono text-ink/70">Authorization: Bearer</code> header.
    </p>
@endsection
