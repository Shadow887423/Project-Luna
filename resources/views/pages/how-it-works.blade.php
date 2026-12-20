@extends('layouts.app')

@section('title', 'How It Works — Project Luna')

@section('navbar')
    <x-luna-navbar />
@endsection

@section('content')
    <section class="luna-subpage-shell" aria-labelledby="how-title">
        <header class="luna-subpage-hero">
            <span class="luna-step-tag">The Quiet Journey</span>
            <h1 id="how-title" class="luna-subpage-title">
                A gentle unfolding, step by step.
            </h1>
            <p class="luna-subpage-lead">
                Nothing here rushes you. Every part of Project Luna was crafted to open calmly at your own pace.
            </p>
        </header>

        <div class="luna-feature-grid">
            <article class="luna-glass-card">
                <span class="luna-step-tag">Stage 01 · Moonlight</span>
                <h2>Arrive in the quiet night</h2>
                <p>
                    You begin beneath a calm moonlit sky with rolling hills, soft clouds, and twinkling stars—a gentle pause away from everyday noise.
                </p>
            </article>

            <article class="luna-glass-card">
                <span class="luna-step-tag">Stage 02 · Sakura Bloom</span>
                <h2>Watch feelings take shape</h2>
                <p>
                    A small sprout rises from the midnight ground, branches curve outward, and five-petal Japanese cherry blossoms open one by one before floating inward to reveal the letter.
                </p>
            </article>

            <article class="luna-glass-card">
                <span class="luna-step-tag">Stage 03 · Honest Words</span>
                <h2>Read without pressure</h2>
                <p>
                    Once the petals gather into a warm glow, the personal letter appears line by line—accompanied by three equal, respectful choices and space for an optional note.
                </p>
            </article>
        </div>

        <div class="luna-subpage-actions">
            @if ($hasPublishedConfession)
                <a href="{{ route('confession.show') }}" class="luna-cream-pill">
                    Begin the Journey
                </a>
            @endif
            <a href="{{ route('pages.atmosphere') }}" class="luna-btn-ghost">
                Explore Atmosphere &rarr;
            </a>
            <a href="{{ route('home') }}" class="luna-btn-ghost">
                Back to Moonlight Home
            </a>
        </div>
    </section>
@endsection
