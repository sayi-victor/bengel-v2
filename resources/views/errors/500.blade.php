@extends('layouts.error')

@section('title', '500 - Server Error')
@section('status', '500')
@section('status_label', 'Server Error')

@section('content')
    <p class="text-xs font-bold tracking-[0.2em] text-brand-700 uppercase">Error 500</p>
    <h1 class="mt-3 text-2xl font-bold tracking-tight sm:text-3xl">Something went wrong on our end</h1>
    <p class="mt-3 text-sm leading-relaxed text-ink/65">
        The request could not be completed. Please try again, and contact support if the problem persists.
    </p>

    <div class="mt-8 flex flex-wrap gap-3">
        {{-- <a class="btn-primary" href="{{ url()->current() }}">Try again</a>
        <a class="btn-ghost" href="{{ url('/api') }}">API index</a> --}}
    </div>
@endsection
