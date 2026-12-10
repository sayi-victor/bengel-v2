@extends('layouts.error')

@section('title', '503 - Maintenance Mode')

@section('content')
    <h1 class="error-code">503</h1>
    <p class="error-title">We&rsquo;ll be back soon</p>
    <p class="error-message">We&rsquo;re currently performing some updates. We&rsquo;ll be back shortly. Thank you for your patience!</p>
    <p class="mt-8">
        <a class="brand-button" href="{{ url('/') }}">Check status</a>
    </p>
@endsection
