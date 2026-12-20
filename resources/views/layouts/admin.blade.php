<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <meta name="theme-color" content="#04060C">
    <title>@yield('title', 'Admin — Project Luna')</title>

    <style>
        html, body {
            background-color: #04060C;
            color: #E8D9F0;
        }
    </style>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600&family=Poppins:wght@300;400;500;600&display=swap"
        rel="stylesheet"
    >

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <a href="#admin-main" class="skip-link">Skip to admin content</a>

    <div class="moonlit-canvas-shell" aria-hidden="true">
        <canvas class="moonlit-starfield-canvas" data-moonlight-canvas></canvas>
        <div class="moonlit-vignette"></div>
    </div>

    <main id="admin-main" class="luna-main admin-shell">
        @auth('admin')
            <header class="admin-topbar">
                <a href="{{ route('admin.dashboard') }}" class="admin-brand">
                    <span aria-hidden="true">&#9790;</span>
                    <span>Project Luna Admin</span>
                </a>

                <nav class="admin-nav" aria-label="Administrator navigation">
                    <a
                        href="{{ route('admin.dashboard') }}"
                        class="admin-nav-link {{ request()->routeIs('admin.dashboard') ? 'admin-nav-link--active' : '' }}"
                    >
                        Dashboard
                    </a>
                    <a
                        href="{{ route('admin.responses.index') }}"
                        class="admin-nav-link {{ request()->routeIs('admin.responses.*') ? 'admin-nav-link--active' : '' }}"
                    >
                        Responses
                    </a>
                    <a href="{{ route('home') }}" class="admin-nav-link">
                        Public Site
                    </a>
                    <form method="POST" action="{{ route('admin.logout') }}" style="margin: 0;">
                        @csrf
                        <button type="submit" class="luna-btn-ghost">
                            Sign Out
                        </button>
                    </form>
                </nav>
            </header>
        @endauth

        @yield('content')
    </main>
</body>
</html>
