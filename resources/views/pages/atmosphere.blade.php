@extends('layouts.app')

@section('title', 'Atmosphere — Project Luna')

@section('navbar')
    <x-luna-navbar />
@endsection

@section('content')
    <section class="luna-subpage-shell" aria-labelledby="atmosphere-title">
        <header class="luna-subpage-hero">
            <span class="luna-step-tag">Moonlit Sakura Aesthetic</span>
            <h1 id="atmosphere-title" class="luna-subpage-title">
                Crafted for stillness, warmth, and sincerity.
            </h1>
            <p class="luna-subpage-lead">
                From the wireframe crescent moon above the dunes to the drifting cherry blossom petals, every element honors quiet reflection.
            </p>
        </header>

        <div class="luna-feature-grid">
            <article class="luna-glass-card">
                <span class="luna-step-tag">Night Palette</span>
                <h2>Midnight &amp; Starlight</h2>
                <p>
                    Deep navy skies blend into warm rose-gold horizon ridges while firefly embers and soft lavender highlights keep reading gentle on the eyes.
                </p>
            </article>

            <article class="luna-glass-card">
                <span class="luna-step-tag">Living Motion</span>
                <h2>Sakura &amp; Fireflies</h2>
                <p>
                    Curved branches sway softly under glowing particles, and you can replay the blooming sequence anytime with a single tap or keyboard press.
                </p>
            </article>

            <article class="luna-glass-card">
                <span class="luna-step-tag">Accessibility</span>
                <h2>Comfort First</h2>
                <p>
                    Honors reduced-motion preferences, adapts seamlessly from mobile screens to desktops, and remains fully readable even without animations.
                </p>
            </article>
        </div>

        <div class="luna-subpage-actions">
            @if ($hasPublishedConfession)
                <a href="{{ route('confession.show') }}" class="luna-cream-pill">
                    Watch the Sakura Bloom
                </a>
            @endif
            <a href="{{ route('pages.promise') }}" class="luna-btn-ghost">
                Read The Promise &rarr;
            </a>
            <a href="{{ route('home') }}" class="luna-btn-ghost">
                Back to Moonlight Home
            </a>
        </div>
    </section>
@endsection
