@extends('layouts.error')

@section('title', '403 - Forbidden')

@section('content')
    <h1 class="error-code">403</h1>
    <p class="error-title">Oops! Access Denied</p>
    <p class="error-message">You do not have permission to view this resource.</p>
@endsection
