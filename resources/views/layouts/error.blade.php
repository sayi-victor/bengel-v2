@php
    $app_phone = '+233203400044';
    $app_phone_display = '+233 20 340 0044';
    $hasBuiltAssets = file_exists(public_path('hot')) || file_exists(public_path('build/manifest.json'));
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex">
    <title>@yield('title')</title>
    @if ($hasBuiltAssets)
        @vite('resources/css/app.css')
    @endif
</head>
<body class="bg-surface text-ink">
    <div class="relative flex min-h-screen flex-col overflow-hidden">
        <div aria-hidden="true" class="pointer-events-none absolute -top-32 -right-24 h-80 w-80 rounded-full bg-brand-200/60 blur-3xl"></div>
        <div aria-hidden="true" class="pointer-events-none absolute -bottom-32 -left-24 h-80 w-80 rounded-full bg-brand-100 blur-3xl"></div>

        <main class="relative flex flex-1 items-center justify-center px-4 py-10 sm:px-6">
            <div class="w-full max-w-4xl">
                <div class="grid overflow-hidden rounded-3xl border border-ink/10 bg-white shadow-2xl shadow-ink/10 md:grid-cols-[0.9fr_1.1fr]">
                    <aside class="relative flex flex-col justify-between gap-10 border-r border-brand-100 bg-linear-to-br from-brand-50 via-white to-brand-100 p-8 sm:p-10">
                        <a href="{{ url('/') }}" class="flex items-center gap-3">
                            <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-ink text-lg font-black tracking-tighter text-brand-400">BH</span>
                            <span class="text-xs font-bold tracking-[0.2em] text-ink/60 uppercase">{{ config('app.name') }}</span>
                        </a>

                        <div>
                            <p class="text-xs font-bold tracking-[0.2em] text-brand-700 uppercase">HTTP @yield('status')</p>
                            <p class="mt-3 text-7xl font-black tracking-tighter text-ink sm:text-8xl">@yield('status')</p>
                            <p class="mt-2 text-sm font-semibold text-ink/50">@yield('status_label')</p>
                        </div>

                        <p class="text-xs text-ink/40">API v1 &middot; {{ config('app.name') }}</p>
                    </aside>

                    <section class="flex flex-col justify-center p-8 sm:p-10 lg:p-12">
                        @yield('content')
                    </section>
                </div>

                <footer class="mt-6 rounded-2xl bg-brand-500 px-6 py-5 text-ink">
                    <div class="flex flex-col items-center gap-4 text-center sm:flex-row sm:justify-between sm:text-left">
                        <p class="text-sm">
                            <strong class="font-bold">Need assistance?</strong>
                            <span class="text-ink/75">Our support team is available to help.</span>
                        </p>

                        <div class="flex flex-wrap items-center justify-center gap-x-6 gap-y-2 text-sm font-semibold">
                            {{-- <a class="inline-flex items-center gap-1.5 hover:underline hover:underline-offset-4" href="https://wa.me/{{ $app_phone }}">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/>
                                    <path d="M20.52 3.449C18.24 1.245 15.24 0 12.045 0 5.463 0 .104 5.334.101 11.893c0 2.096.549 4.14 1.595 5.945L0 24l6.335-1.652a12.05 12.05 0 0 0 5.71 1.447h.006c6.585 0 11.946-5.336 11.949-11.896 0-3.176-1.24-6.165-3.48-8.45zM12.05 21.785h-.005a10.02 10.02 0 0 1-5.1-1.393l-.366-.217-3.759.98 1.005-3.65-.239-.375a9.9 9.9 0 0 1-1.52-5.237c.003-5.45 4.46-9.884 9.944-9.884 2.655 0 5.15 1.03 7.027 2.899a9.83 9.83 0 0 1 2.91 6.998c-.003 5.451-4.46 9.879-9.897 9.879z"/>
                                </svg>
                                WhatsApp
                            </a>
                            <a class="inline-flex items-center gap-1.5 hover:underline hover:underline-offset-4" href="sms:{{ $app_phone }}">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                    <path d="M20 2H4a2 2 0 0 0-2 2v18l4-4h14a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2z"/>
                                </svg>
                                SMS
                            </a> --}}
                            <a class="inline-flex items-center gap-1.5 hover:underline hover:underline-offset-4" href="tel:{{ $app_phone }}">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                    <path d="M6.62 10.79a15.05 15.05 0 0 0 6.59 6.59l2.2-2.2a1 1 0 0 1 1.02-.24c1.12.37 2.33.57 3.57.57a1 1 0 0 1 1 1V20a1 1 0 0 1-1 1C10.61 21 3 13.39 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.24.2 2.45.57 3.57a1 1 0 0 1-.24 1.02l-2.21 2.2z"/>
                                </svg>
                                {{ $app_phone_display }}
                            </a>
                        </div>
                    </div>

                    <p class="mt-4 border-t border-ink/15 pt-3 text-center text-xs text-ink/70 sm:text-left">
                        &copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
                    </p>
                </footer>
            </div>
        </main>
    </div>
</body>
</html>
