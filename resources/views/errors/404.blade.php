@extends('layouts.app')

@section('title', 'Project Luna — Quiet Sky')

@section('content')
    <section class="confirmation-shell" aria-labelledby="error-404-title">
        <div class="confirmation-card">
            <span class="landing-eyebrow">Project Luna</span>
            <h1 id="error-404-title" class="confirmation-title">
                Nothing is waiting under the moonlight right now.
            </h1>
            <p class="confirmation-copy">
                The page you are looking for is either not published yet or does not exist.
            </p>
            <a href="{{ route('home') }}" class="luna-btn-ghost">
                Return Home
            </a>
        </div>
    </section>
@endsection
