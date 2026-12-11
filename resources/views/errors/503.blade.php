@extends('layouts.error')

@section('title', '503 - Maintenance Mode')
@section('status', '503')
@section('status_label', 'Maintenance')

@section('content')
    <p class="text-xs font-bold tracking-[0.2em] text-brand-700 uppercase">Error 503</p>
    <h1 class="mt-3 text-2xl font-bold tracking-tight sm:text-3xl">We&rsquo;ll be back soon</h1>
    <p class="mt-3 text-sm leading-relaxed text-ink/65">
        We&rsquo;re currently performing some updates. We&rsquo;ll be back shortly &mdash; thank you for your patience.
    </p>

    <div class="mt-8 flex flex-wrap gap-3">
        {{-- <a class="btn-primary" href="{{ url('/api/v1/health') }}">Check status</a>
        <a class="btn-ghost" href="{{ url('/api') }}">API index</a> --}}
    </div>
@endsection
