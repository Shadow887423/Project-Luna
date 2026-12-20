@extends('layouts.app')

@section('title', 'Project Luna — Thank You')

@section('content')
    <section class="confirmation-shell" aria-labelledby="confirmation-title">
        <div class="confirmation-card">
            <span class="landing-eyebrow">
                <span aria-hidden="true">&#10048;</span>
                Saved Privately
            </span>

            @if ($isDuplicate)
                <h1 id="confirmation-title" class="confirmation-title">
                    Your response was already received.
                </h1>
                <p class="confirmation-copy">
                    Your earlier reply has already been saved privately so it can be read with care. Thank you for taking a quiet moment here.
                </p>
            @else
                <h1 id="confirmation-title" class="confirmation-title">
                    Thank you for sharing your answer.
                </h1>
                <p class="confirmation-copy">
                    Your response has been saved privately. Whatever you chose, thank you for reading honestly and taking a moment under the moonlight.
                </p>
            @endif

            <div class="luna-subpage-actions" style="margin-top: 0;">
                <a href="{{ route('confession.show') }}" class="luna-btn-ghost">
                    Return to the Letter
                </a>
                <a href="{{ route('home') }}" class="luna-btn-ghost">
                    Moonlight Home
                </a>
            </div>
        </div>
    </section>
@endsection
