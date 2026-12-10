@extends('layouts.error')

@section('title', '500 - Server Error')

@section('content')
    <h1 class="error-code">500</h1>
    <p class="error-title">Something went wrong on our end</p>
    <p class="error-message">Please try again later or contact support.</p>
@endsection
