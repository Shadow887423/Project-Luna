@extends('layouts.app')

@section('title', 'The Promise — Project Luna')

@section('navbar')
    <x-luna-navbar />
@endsection

@section('content')
    <section class="luna-subpage-shell" aria-labelledby="promise-title">
        <header class="luna-subpage-hero">
            <span class="luna-step-tag">Respect &amp; Privacy</span>
            <h1 id="promise-title" class="luna-subpage-title">
                No expectations, no pressure, complete privacy.
            </h1>
            <p class="luna-subpage-lead">
                Honesty only matters when the person receiving it feels safe, respected, and entirely free to choose.
            </p>
        </header>

        <div class="luna-feature-grid">
            <article class="luna-glass-card">
                <span class="luna-step-tag">Zero Pressure</span>
                <h2>Voluntary Choices</h2>
                <p>
                    Every answer—"Yes, I'd love to.", "No, but thank you for telling me.", and "I need some time."—is presented with equal care and dignity. You may also leave without submitting anything.
                </p>
            </article>

            <article class="luna-glass-card">
                <span class="luna-step-tag">No Surveillance</span>
                <h2>Nothing Unnecessary Collected</h2>
                <p>
                    Project Luna records only your chosen reply and optional note—never covert analytics, device fingerprints, or unnecessary personal details.
                </p>
            </article>

            <article class="luna-glass-card">
                <span class="luna-step-tag">Private Sanctuary</span>
                <h2>Encrypted &amp; Protected</h2>
                <p>
                    Any reply you choose to share is saved over TLS into a private database readable solely behind authenticated administrator access.
                </p>
            </article>
        </div>

        <div class="luna-subpage-actions">
            @if ($hasPublishedConfession)
                <a href="{{ route('confession.show') }}" class="luna-cream-pill">
                    Read the Letter
                </a>
            @endif
            <a href="{{ route('pages.reflections') }}" class="luna-btn-ghost">
                View Reflections &rarr;
            </a>
            <a href="{{ route('home') }}" class="luna-btn-ghost">
                Back to Moonlight Home
            </a>
        </div>
    </section>
@endsection
