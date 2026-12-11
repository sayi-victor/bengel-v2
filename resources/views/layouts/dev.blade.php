@php
    $hasBuiltAssets = file_exists(public_path('hot')) || file_exists(public_path('build/manifest.json'));
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex">
    <title>@yield('title', 'Developer access') &middot; {{ config('app.name') }}</title>
    @if ($hasBuiltAssets)
        @vite('resources/css/app.css')
    @endif
</head>
<body class="bg-surface text-ink">
    <div class="relative flex min-h-screen items-center justify-center overflow-hidden px-4 py-10 sm:px-6">
        <div aria-hidden="true" class="pointer-events-none absolute -top-32 -right-24 h-80 w-80 rounded-full bg-brand-200/60 blur-3xl"></div>
        <div aria-hidden="true" class="pointer-events-none absolute -bottom-32 -left-24 h-80 w-80 rounded-full bg-brand-100 blur-3xl"></div>

        <div class="relative grid w-full max-w-5xl overflow-hidden rounded-3xl border border-ink/10 bg-white shadow-2xl shadow-ink/10 md:grid-cols-2">
            <aside class="relative hidden flex-col justify-between gap-12 border-r border-brand-100 bg-linear-to-br from-brand-50 via-white to-brand-100 p-10 md:flex md:p-12">
                <div class="flex items-center gap-3">
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-ink text-lg font-black tracking-tighter text-brand-400">BH</span>
                    <span class="text-xs font-bold tracking-[0.2em] text-ink/60 uppercase">{{ config('app.name') }}</span>
                </div>

                <div>
                    <p class="text-xs font-bold tracking-[0.2em] text-brand-700 uppercase">Developer portal</p>
                    <h1 class="mt-4 text-3xl font-bold tracking-tight text-ink sm:text-4xl">Build against the Bengel API.</h1>
                    <p class="mt-4 max-w-sm text-sm leading-relaxed text-ink/60">
                        Sign in once to create, review, and revoke the personal access tokens used to query our API.
                    </p>

                    <ul class="mt-8 space-y-3 text-sm text-ink/70">
                        <li class="flex items-start gap-3">
                            <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-brand-500"></span>
                            Token-based authentication
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-brand-500"></span>
                            Up to {{ \App\Services\ApiTokenService::MAX_TOKENS }} active tokens
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-brand-500"></span>
                            Revoke access at any time
                        </li>
                    </ul>
                </div>

                <p class="text-xs text-ink/40">API v1 &middot; {{ config('app.name') }}</p>
            </aside>

            <section class="flex flex-col justify-center p-7 sm:p-10 lg:p-12">
                <div class="mb-8 flex items-center gap-3 md:hidden">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-ink text-base font-black tracking-tighter text-brand-400">BH</span>
                    <span class="text-xs font-bold tracking-[0.2em] text-ink/60 uppercase">{{ config('app.name') }}</span>
                </div>

                @if (session('status'))
                    <div class="alert mb-6">{{ session('status') }}</div>
                @endif

                @if ($errors->any())
                    <div class="alert mb-6">{{ $errors->first() }}</div>
                @endif

                @yield('content')
            </section>
        </div>
    </div>
</body>
</html>
