@extends('layouts.app')

@section('title', 'Project Luna — A Quiet Message')

@push('styles')
    @vite(['resources/css/sakura-animation.css'])
@endpush

@push('scripts')
    @vite(['resources/js/sakura-bloom.js'])
@endpush

@section('content')
    @php
        $skipIntro = $errors->any();
    @endphp

    <div class="confession-experience">
        <x-sakura-animation :auto-start="! $skipIntro" />

        <div
            class="confession-stage {{ $skipIntro ? 'confession-stage--visible' : 'confession-stage--hidden' }}"
            data-confession-stage
            data-skip-intro="{{ $skipIntro ? 'true' : 'false' }}"
        >
            <div class="confession-toolbar">
                <a href="{{ route('home') }}" class="luna-btn-ghost" aria-label="Return to moonlit landing page">
                    &larr; Moonlight Home
                </a>
                <button
                    type="button"
                    class="luna-btn-ghost"
                    data-letter-replay
                    aria-label="Replay the sakura blooming animation"
                >
                    &#10048; Replay Sakura Bloom
                </button>
            </div>

            <article class="letter-card" aria-labelledby="confession-letter-title">
                <svg
                    class="letter-corner-blossom"
                    viewBox="0 0 80 80"
                    xmlns="http://www.w3.org/2000/svg"
                    aria-hidden="true"
                >
                    <g transform="translate(42, 42)">
                        @foreach ([0, 72, 144, 216, 288] as $angle)
                            <path
                                transform="rotate({{ $angle }})"
                                d="M 0,0 C -4,-8 -12,-17 -10,-26 C -8,-33 -4,-34 -1,-28 L 0,-27 L 1,-28 C 4,-34 8,-33 10,-26 C 12,-17 4,-8 0,0 Z"
                                fill="#F3AFC9"
                                opacity="0.65"
                            />
                        @endforeach
                        <circle cx="0" cy="0" r="3" fill="#FFE066" />
                    </g>
                </svg>

                <header class="letter-header">
                    <h1 id="confession-letter-title" class="letter-title">
                        {{ $confession->title }}
                    </h1>
                </header>

                <div class="letter-body">
                    @foreach ($confession->paragraphs as $paragraph)
                        <p
                            class="letter-paragraph {{ $skipIntro ? 'letter-paragraph--revealed' : 'letter-paragraph--pending' }}"
                            data-letter-paragraph
                        >{{ $paragraph }}</p>
                    @endforeach
                </div>
            </article>

            <section class="response-section" aria-labelledby="response-section-title">
                @if ($alreadyResponded)
                    <h2 id="response-section-title" class="response-heading">
                        A Gentle Note
                    </h2>
                    <p class="response-intro" style="margin-bottom: 0;">
                        A response for this letter has already been saved privately. You can re-read this letter or replay the sakura bloom anytime.
                    </p>
                @else
                    <h2 id="response-section-title" class="response-heading">
                        Whenever You Feel Ready
                    </h2>
                    <p class="response-intro">
                        There is no rush and no right or wrong answer. Choose only what feels true to you.
                    </p>

                    @if ($errors->any())
                        <div class="luna-alert luna-alert--error" role="alert">
                            <strong>Please check your response:</strong>
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form
                        method="POST"
                        action="{{ route('response.store') }}"
                        data-response-form
                        novalidate
                    >
                        @csrf
                        <input type="hidden" name="confession_id" value="{{ $confession->id }}">

                        <fieldset class="response-options">
                            <legend class="sr-only">Your voluntary response</legend>

                            @foreach ($responseOptions as $value => $label)
                                <label class="response-option">
                                    <input
                                        type="radio"
                                        name="response"
                                        value="{{ $value }}"
                                        {{ old('response') === $value ? 'checked' : '' }}
                                        required
                                    >
                                    <span class="response-option-text">{{ $label }}</span>
                                </label>
                            @endforeach
                        </fieldset>

                        <div class="luna-field-group">
                            <label for="optional_message" class="luna-label">
                                Optional personal note
                            </label>
                            <textarea
                                id="optional_message"
                                name="optional_message"
                                class="luna-textarea"
                                maxlength="2000"
                                placeholder="Would you like to leave a message?"
                            >{{ old('optional_message') }}</textarea>
                            <div class="luna-char-counter" data-char-counter aria-live="polite">
                                0 / 2,000
                            </div>
                        </div>

                        <p class="luna-privacy-note">
                            Your response will be saved privately so it can be read later. You can also leave without submitting a response.
                        </p>

                        <button
                            type="submit"
                            class="luna-btn"
                            data-response-submit
                        >
                            Send Response
                        </button>
                    </form>
                @endif
            </section>
        </div>
    </div>
@endsection
