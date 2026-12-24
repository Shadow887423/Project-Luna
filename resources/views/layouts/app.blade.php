<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#04060C">
    <title>@yield('title', config('app.name', 'Project Luna'))</title>

    <style>
        html, body {
            background-color: #04060C;
            color: #E8D9F0;
        }
    </style>
    <script>
        document.documentElement.classList.add('js-enabled');
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400&family=Poppins:wght@300;400;500;600&display=swap"
        rel="stylesheet"
    >

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body>
    <a href="#main-content" class="skip-link">Skip to main content</a>

    @yield('backdrop')

    @hasSection('hide_sky')
    @else
        <div class="moonlit-canvas-shell" aria-hidden="true">
            <canvas class="moonlit-starfield-canvas" data-moonlight-canvas></canvas>
            @hasSection('hide_default_moon')
            @else
                <div class="luna-moon-orb">
                    <div class="luna-moon-halo"></div>
                    <svg class="luna-moon-svg" viewBox="0 0 120 120" xmlns="http://www.w3.org/2000/svg">
                        <defs>
                            <radialGradient id="lunaMoonFill" cx="35%" cy="35%" r="70%">
                                <stop offset="0%" stop-color="#F9EAF1" />
                                <stop offset="65%" stop-color="#E8D9F0" />
                                <stop offset="100%" stop-color="#B8A4D9" />
                            </radialGradient>
                            <mask id="lunaCrescentMask">
                                <rect width="120" height="120" fill="#ffffff" />
                                <circle cx="76" cy="48" r="38" fill="#000000" />
                            </mask>
                        </defs>
                        <circle cx="58" cy="60" r="42" fill="url(#lunaMoonFill)" mask="url(#lunaCrescentMask)" />
                    </svg>
                </div>
            @endif
            <div class="moonlit-vignette"></div>
        </div>
    @endif

    @yield('navbar')

    <main id="main-content" class="luna-main">
        @yield('content')
    </main>

    @stack('scripts')
    <div class="luna-music-control" role="region" aria-label="Music controls">
        <button type="button" class="luna-music-play" aria-label="Play/pause music">
            &#9658;
        </button>
        <button type="button" class="luna-music-mute" aria-label="Mute/unmute music" disabled>
            🔊
        </button>
    </div>
</body>
</html>
