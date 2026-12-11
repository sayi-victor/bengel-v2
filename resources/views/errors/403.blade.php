@extends('layouts.error')

@section('title', '403 - Forbidden')
@section('status', '403')
@section('status_label', 'Forbidden')

@section('content')
    <p class="text-xs font-bold tracking-[0.2em] text-brand-700 uppercase">Error 403</p>
    <h1 class="mt-3 text-2xl font-bold tracking-tight sm:text-3xl">Oops! Access denied</h1>
    <p class="mt-3 text-sm leading-relaxed text-ink/65">
        You do not have permission to view this resource. Check your credentials or contact support.
    </p>

    <div class="mt-8 flex flex-wrap gap-3">
        {{-- <a class="btn-primary" href="{{ url('/api') }}">API index</a>
        <a class="btn-ghost" href="{{ url('/api/v1/health') }}">Health check</a> --}}
    </div>
@endsection
