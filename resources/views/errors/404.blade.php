@extends('layouts.error')

@section('title', '404 - Not Found')
@section('status', '404')
@section('status_label', 'Not Found')

@section('content')
    <p class="text-xs font-bold tracking-[0.2em] text-brand-700 uppercase">Error 404</p>
    <h1 class="mt-3 text-2xl font-bold tracking-tight sm:text-3xl">Oops! Resource not found</h1>
    <p class="mt-3 text-sm leading-relaxed text-ink/65">
        The resource you are looking for might be unavailable, temporarily removed, or simply does not exist.
    </p>

    <div class="mt-8 flex flex-wrap gap-3">
        {{-- <a class="btn-primary" href="{{ url('/api') }}">API index</a>
        <a class="btn-ghost" href="{{ url('/api/v1/health') }}">Health check</a> --}}
    </div>
@endsection
