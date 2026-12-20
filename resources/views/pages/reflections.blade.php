@extends('layouts.app')

@section('title', 'Reflections — Project Luna')

@section('navbar')
    <x-luna-navbar />
@endsection

@section('content')
    <section class="luna-subpage-shell" aria-labelledby="reflections-title">
        <header class="luna-subpage-hero">
            <span class="luna-step-tag">Quiet Thoughts</span>
            <h1 id="reflections-title" class="luna-subpage-title">
                Why this little corner of the night exists.
            </h1>
            <p class="luna-subpage-lead">
                A few thoughts behind the sakura petals and moonlight—before you step into the letter itself.
            </p>
        </header>

        <div class="luna-feature-grid">
            <article class="luna-glass-card">
                <span class="luna-step-tag">On Timing</span>
                <h2>Why a blooming sakura</h2>
                <p>
                    "Like cherry blossoms waiting through winter, appreciation often grows quietly over ordinary days before finding the courage to open."
                </p>
            </article>

            <article class="luna-glass-card">
                <span class="luna-step-tag">On Comfort</span>
                <h2>Why moonlight</h2>
                <p>
                    "Nighttime softens everything—it asks nothing of you except to pause, breathe, and feel completely comfortable as yourself."
                </p>
            </article>

            <article class="luna-glass-card">
                <span class="luna-step-tag">On Honesty</span>
                <h2>Whenever you are ready</h2>
                <p>
                    "Whether you smile and close the tab, take time to think, or leave a short note, thank you simply for being part of those brighter days."
                </p>
            </article>
        </div>

        <div class="luna-subpage-actions">
            @if ($hasPublishedConfession)
                <a href="{{ route('confession.show') }}" class="luna-cream-pill">
                    Begin the Journey
                </a>
            @endif
            <a href="{{ route('pages.how-it-works') }}" class="luna-btn-ghost">
                How It Works &rarr;
            </a>
            <a href="{{ route('home') }}" class="luna-btn-ghost">
                Back to Moonlight Home
            </a>
        </div>
    </section>
@endsection
