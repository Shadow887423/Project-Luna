<header class="luna-nav-header">
    <nav class="luna-nav-shell" aria-label="Primary navigation">
        <a
            href="{{ route('home') }}"
            class="luna-nav-star {{ request()->routeIs('home') ? 'luna-nav-star--active' : '' }}"
            aria-label="Project Luna Home"
            title="Project Luna Home"
        >
            <svg viewBox="0 0 32 32" width="22" height="22" aria-hidden="true">
                <g stroke="currentColor" stroke-width="2" stroke-linecap="round">
                    <line x1="16" y1="3" x2="16" y2="29" />
                    <line x1="3" y1="16" x2="29" y2="16" />
                    <line x1="6.8" y1="6.8" x2="25.2" y2="25.2" />
                    <line x1="25.2" y1="6.8" x2="6.8" y2="25.2" />
                </g>
            </svg>
        </a>

        <div class="luna-nav-pill">
            <div class="luna-nav-links">
                <a
                    href="{{ route('pages.how-it-works') }}"
                    class="luna-nav-item {{ request()->routeIs('pages.how-it-works') ? 'luna-nav-item--active' : '' }}"
                >
                    How it works
                </a>
                <a
                    href="{{ route('pages.atmosphere') }}"
                    class="luna-nav-item {{ request()->routeIs('pages.atmosphere') ? 'luna-nav-item--active' : '' }}"
                >
                    Atmosphere
                </a>
                <a
                    href="{{ route('pages.promise') }}"
                    class="luna-nav-item {{ request()->routeIs('pages.promise') ? 'luna-nav-item--active' : '' }}"
                >
                    The Promise
                </a>
                <a
                    href="{{ route('pages.reflections') }}"
                    class="luna-nav-item {{ request()->routeIs('pages.reflections') ? 'luna-nav-item--active' : '' }}"
                >
                    Reflections
                </a>
            </div>

            <button
                type="button"
                class="luna-nav-mobile-toggle"
                data-nav-toggle
                aria-expanded="false"
                aria-controls="luna-mobile-menu"
            >
                Explore
            </button>

            <a
                href="{{ route('confession.show') }}"
                class="luna-nav-cta"
            >
                Begin Journey
            </a>
        </div>
    </nav>

    <div id="luna-mobile-menu" class="luna-mobile-drawer" data-nav-drawer hidden>
        <a href="{{ route('home') }}" class="luna-mobile-link {{ request()->routeIs('home') ? 'luna-mobile-link--active' : '' }}">
            Moonlight Home
        </a>
        <a href="{{ route('pages.how-it-works') }}" class="luna-mobile-link {{ request()->routeIs('pages.how-it-works') ? 'luna-mobile-link--active' : '' }}">
            How it works
        </a>
        <a href="{{ route('pages.atmosphere') }}" class="luna-mobile-link {{ request()->routeIs('pages.atmosphere') ? 'luna-mobile-link--active' : '' }}">
            Atmosphere
        </a>
        <a href="{{ route('pages.promise') }}" class="luna-mobile-link {{ request()->routeIs('pages.promise') ? 'luna-mobile-link--active' : '' }}">
            The Promise
        </a>
        <a href="{{ route('pages.reflections') }}" class="luna-mobile-link {{ request()->routeIs('pages.reflections') ? 'luna-mobile-link--active' : '' }}">
            Reflections
        </a>
    </div>
</header>
