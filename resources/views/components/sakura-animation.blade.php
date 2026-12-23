@props([
    'autoStart' => true,
])

@php
    // Paired sakura leaves tucked naturally along trunk shoots and canopy twigs
    $leaves = [
        ['x' => 388, 'y' => 545, 'rot' => -54, 'scale' => 0.62, 'delay' => '0.68s', 'tilt' => '-24deg'],
        ['x' => 407, 'y' => 534, 'rot' => 50, 'scale' => 0.58, 'delay' => '0.80s', 'tilt' => '24deg'],
        ['x' => 272, 'y' => 318, 'rot' => -64, 'scale' => 0.68, 'delay' => '3.15s', 'tilt' => '-18deg'],
        ['x' => 195, 'y' => 274, 'rot' => -48, 'scale' => 0.62, 'delay' => '3.35s', 'tilt' => '-20deg'],
        ['x' => 248, 'y' => 206, 'rot' => -32, 'scale' => 0.64, 'delay' => '3.55s', 'tilt' => '-15deg'],
        ['x' => 324, 'y' => 180, 'rot' => 36, 'scale' => 0.60, 'delay' => '3.75s', 'tilt' => '18deg'],
        ['x' => 456, 'y' => 168, 'rot' => -36, 'scale' => 0.62, 'delay' => '3.95s', 'tilt' => '-16deg'],
        ['x' => 534, 'y' => 210, 'rot' => 48, 'scale' => 0.66, 'delay' => '4.15s', 'tilt' => '18deg'],
        ['x' => 598, 'y' => 266, 'rot' => 62, 'scale' => 0.64, 'delay' => '4.35s', 'tilt' => '20deg'],
        ['x' => 644, 'y' => 314, 'rot' => 76, 'scale' => 0.58, 'delay' => '4.50s', 'tilt' => '22deg'],
        ['x' => 388, 'y' => 266, 'rot' => -46, 'scale' => 0.62, 'delay' => '4.65s', 'tilt' => '-16deg'],
        ['x' => 480, 'y' => 294, 'rot' => 54, 'scale' => 0.60, 'delay' => '4.80s', 'tilt' => '16deg'],
    ];

    // Closed & swelling sakura buds across outer twiglets
    $buds = [
        ['x' => 408, 'y' => 414, 'rot' => 18, 'scale' => 0.72, 'delay' => '1.15s'],
        ['x' => 118, 'y' => 306, 'rot' => -72, 'scale' => 0.74, 'delay' => '2.35s'],
        ['x' => 176, 'y' => 232, 'rot' => -44, 'scale' => 0.76, 'delay' => '2.50s'],
        ['x' => 242, 'y' => 148, 'rot' => -28, 'scale' => 0.74, 'delay' => '2.65s'],
        ['x' => 348, 'y' => 112, 'rot' => -12, 'scale' => 0.72, 'delay' => '2.80s'],
        ['x' => 462, 'y' => 110, 'rot' => 16, 'scale' => 0.74, 'delay' => '2.95s'],
        ['x' => 578, 'y' => 148, 'rot' => 34, 'scale' => 0.76, 'delay' => '3.10s'],
        ['x' => 646, 'y' => 218, 'rot' => 52, 'scale' => 0.74, 'delay' => '3.25s'],
        ['x' => 686, 'y' => 302, 'rot' => 76, 'scale' => 0.72, 'delay' => '3.40s'],
        ['x' => 205, 'y' => 352, 'rot' => -78, 'scale' => 0.70, 'delay' => '3.55s'],
        ['x' => 592, 'y' => 352, 'rot' => 82, 'scale' => 0.70, 'delay' => '3.70s'],
    ];

    // Partially opened cupped cherry blossoms nestled throughout the canopy
    $halfBlossoms = [
        ['x' => 152, 'y' => 268, 'rot' => '-36deg', 'scale' => 0.68, 'delay' => '5.45s'],
        ['x' => 270, 'y' => 264, 'rot' => '-20deg', 'scale' => 0.72, 'delay' => '5.65s'],
        ['x' => 282, 'y' => 158, 'rot' => '-14deg', 'scale' => 0.70, 'delay' => '5.85s'],
        ['x' => 414, 'y' => 148, 'rot' => '12deg', 'scale' => 0.72, 'delay' => '6.05s'],
        ['x' => 528, 'y' => 172, 'rot' => '22deg', 'scale' => 0.70, 'delay' => '6.20s'],
        ['x' => 616, 'y' => 244, 'rot' => '32deg', 'scale' => 0.68, 'delay' => '6.35s'],
        ['x' => 492, 'y' => 272, 'rot' => '24deg', 'scale' => 0.70, 'delay' => '6.50s'],
        ['x' => 332, 'y' => 278, 'rot' => '-26deg', 'scale' => 0.66, 'delay' => '6.65s'],
        ['x' => 664, 'y' => 338, 'rot' => '48deg', 'scale' => 0.64, 'delay' => '6.80s'],
    ];

    // Organic asymmetrical sakura tree canopy clusters of 5-petal notched cherry blossoms
    $fullBlossoms = [
        // Upper crown & windswept crest
        ['x' => 395, 'y' => 188, 'rot' => '-8deg', 'scale' => 0.96, 'delay' => '2.95s'],
        ['x' => 334, 'y' => 152, 'rot' => '-22deg', 'scale' => 0.88, 'delay' => '3.20s'],
        ['x' => 472, 'y' => 148, 'rot' => '18deg', 'scale' => 0.92, 'delay' => '3.40s'],
        ['x' => 414, 'y' => 106, 'rot' => '6deg', 'scale' => 0.78, 'delay' => '3.60s'],
        ['x' => 544, 'y' => 122, 'rot' => '22deg', 'scale' => 0.74, 'delay' => '3.70s'],

        // Left sweeping bough & drooping outer spray
        ['x' => 236, 'y' => 234, 'rot' => '-18deg', 'scale' => 0.92, 'delay' => '3.80s'],
        ['x' => 176, 'y' => 278, 'rot' => '-32deg', 'scale' => 0.84, 'delay' => '3.98s'],
        ['x' => 198, 'y' => 188, 'rot' => '-14deg', 'scale' => 0.78, 'delay' => '4.15s'],
        ['x' => 130, 'y' => 338, 'rot' => '-42deg', 'scale' => 0.74, 'delay' => '4.35s'],
        ['x' => 298, 'y' => 222, 'rot' => '12deg', 'scale' => 0.82, 'delay' => '4.50s'],

        // Mid canopy depth clusters
        ['x' => 364, 'y' => 242, 'rot' => '-10deg', 'scale' => 0.86, 'delay' => '4.65s'],
        ['x' => 448, 'y' => 234, 'rot' => '14deg', 'scale' => 0.88, 'delay' => '4.80s'],
        ['x' => 260, 'y' => 306, 'rot' => '-24deg', 'scale' => 0.74, 'delay' => '4.95s'],

        // Right sweeping bough & reaching outer spray
        ['x' => 552, 'y' => 220, 'rot' => '20deg', 'scale' => 0.92, 'delay' => '5.10s'],
        ['x' => 612, 'y' => 278, 'rot' => '28deg', 'scale' => 0.86, 'delay' => '5.25s'],
        ['x' => 596, 'y' => 176, 'rot' => '14deg', 'scale' => 0.80, 'delay' => '5.40s'],
        ['x' => 676, 'y' => 268, 'rot' => '34deg', 'scale' => 0.76, 'delay' => '5.55s'],
        ['x' => 524, 'y' => 298, 'rot' => '16deg', 'scale' => 0.76, 'delay' => '5.70s'],
        ['x' => 268, 'y' => 130, 'rot' => '-26deg', 'scale' => 0.74, 'delay' => '5.85s'],
    ];
@endphp

<section
    id="sakura-stage"
    class="sakura-stage"
    data-sakura-stage
    data-auto-start="{{ $autoStart ? 'true' : 'false' }}"
    data-phase="idle"
    aria-label="Interactive moonlit sakura tree blooming animation"
>
    <canvas class="sakura-ambient-canvas" data-sakura-canvas aria-hidden="true"></canvas>
    <div class="sakura-plant-glow" aria-hidden="true"></div>
    <div class="sakura-vignette" aria-hidden="true"></div>
    <div class="sakura-convergence-glow" data-sakura-convergence aria-hidden="true"></div>

    <div class="sakura-svg-wrap" aria-hidden="true">
        <svg
            class="sakura-svg"
            viewBox="0 0 800 680"
            preserveAspectRatio="xMidYMax meet"
            xmlns="http://www.w3.org/2000/svg"
        >
            <defs>
                <!-- Sakura bark & branch gradients (warm moonlit cherry bark) -->
                <linearGradient id="sakuraBarkMain" x1="15%" y1="100%" x2="80%" y2="0%">
                    <stop offset="0%" stop-color="#2D1B25" />
                    <stop offset="45%" stop-color="#4C2F3E" />
                    <stop offset="82%" stop-color="#6B4454" />
                    <stop offset="100%" stop-color="#7E5263" />
                </linearGradient>

                <linearGradient id="sakuraBarkHighlight" x1="0%" y1="100%" x2="50%" y2="0%">
                    <stop offset="0%" stop-color="#8D6172" stop-opacity="0.55" />
                    <stop offset="100%" stop-color="#CFA2B2" stop-opacity="0.45" />
                </linearGradient>

                <!-- Young green twig shoots (#1F7A3A to #3FBF5A) -->
                <linearGradient id="sakuraStemMain" x1="0%" y1="100%" x2="35%" y2="0%">
                    <stop offset="0%" stop-color="#1F7A3A" />
                    <stop offset="55%" stop-color="#2FA04C" />
                    <stop offset="100%" stop-color="#3FBF5A" />
                </linearGradient>

                <!-- Foliage leaf gradient (#0F4D2A to #2FAE55) -->
                <linearGradient id="sakuraLeafGrad" x1="0%" y1="100%" x2="100%" y2="0%">
                    <stop offset="0%" stop-color="#0F4D2A" />
                    <stop offset="60%" stop-color="#1F8241" />
                    <stop offset="100%" stop-color="#2FAE55" />
                </linearGradient>

                <!-- Grass gradient (#2ECC5A to #1B8F3E) -->
                <linearGradient id="sakuraGrassGrad" x1="0%" y1="100%" x2="0%" y2="0%">
                    <stop offset="0%" stop-color="#1B8F3E" />
                    <stop offset="100%" stop-color="#2ECC5A" />
                </linearGradient>

                <!-- Soft canopy blossom mist -->
                <radialGradient id="sakuraCanopyMist" cx="50%" cy="50%" r="50%">
                    <stop offset="0%" stop-color="#F9C9D1" stop-opacity="0.24" />
                    <stop offset="55%" stop-color="#F6B8C4" stop-opacity="0.11" />
                    <stop offset="100%" stop-color="#F6B8C4" stop-opacity="0" />
                </radialGradient>

                <!-- Sakura petal gradients (#F6B8C4 to #F9C9D1 with soft highlight & darker edge) -->
                <linearGradient id="sakuraPetalGrad" x1="50%" y1="100%" x2="50%" y2="0%">
                    <stop offset="0%" stop-color="#F6B8C4" />
                    <stop offset="52%" stop-color="#F9C9D1" />
                    <stop offset="88%" stop-color="#F9E0E7" />
                    <stop offset="100%" stop-color="#F9C9D1" />
                </linearGradient>

                <linearGradient id="sakuraPetalBackGrad" x1="50%" y1="100%" x2="50%" y2="0%">
                    <stop offset="0%" stop-color="#ED9EB0" />
                    <stop offset="65%" stop-color="#F6B8C4" />
                    <stop offset="100%" stop-color="#F9C9D1" />
                </linearGradient>

                <!-- Flower center radial glow (#FFF3C4 to #FFD45E) -->
                <radialGradient id="sakuraCenterGlow" cx="50%" cy="50%" r="50%">
                    <stop offset="0%" stop-color="#FFF3C4" />
                    <stop offset="45%" stop-color="#FFD45E" stop-opacity="0.92" />
                    <stop offset="78%" stop-color="#F6B8C4" stop-opacity="0.45" />
                    <stop offset="100%" stop-color="#F6B8C4" stop-opacity="0" />
                </radialGradient>

                <!-- Warm moonlit capybara fur gradients -->
                <linearGradient id="sakuraCapyFurMain" x1="18%" y1="0%" x2="88%" y2="100%">
                    <stop offset="0%" stop-color="#C89F88" />
                    <stop offset="40%" stop-color="#8A614F" />
                    <stop offset="85%" stop-color="#563932" />
                    <stop offset="100%" stop-color="#3B2523" />
                </linearGradient>

                <linearGradient id="sakuraCapyFurShade" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" stop-color="#6B483D" stop-opacity="0.15" />
                    <stop offset="100%" stop-color="#2D1B20" stop-opacity="0.62" />
                </linearGradient>

                <filter id="sakuraSoftGlow" x="-30%" y="-30%" width="160%" height="160%">
                    <feGaussianBlur stdDeviation="2.0" result="blur" />
                    <feMerge>
                        <feMergeNode in="blur" />
                        <feMergeNode in="SourceGraphic" />
                    </feMerge>
                </filter>

                <!-- Reusable notched Japanese sakura petal (pointing upward from 0,0) -->
                <g id="sakuraSinglePetal">
                    <path
                        d="M 0,0 C -5.5,-12 -18.5,-26 -16,-40 C -13.8,-50.5 -5.8,-52 -1.9,-44.2 L 0,-42.1 L 1.9,-44.2 C 5.8,-52 13.8,-50.5 16,-40 C 18.5,-26 5.5,-12 0,0 Z"
                        fill="url(#sakuraPetalGrad)"
                        stroke="#DE849D"
                        stroke-width="0.9"
                    />
                    <path
                        d="M 0,-3 Q -2.2,-15 -3.6,-25 M 0,-3 Q 2.2,-15 3.6,-25"
                        fill="none"
                        stroke="#DF7E9A"
                        stroke-width="0.7"
                        stroke-linecap="round"
                        opacity="0.42"
                    />
                </g>

                <g id="sakuraBackPetal">
                    <path
                        d="M 0,0 C -5.5,-12 -18.5,-26 -16,-40 C -13.8,-50.5 -5.8,-52 -1.9,-44.2 L 0,-42.1 L 1.9,-44.2 C 5.8,-52 13.8,-50.5 16,-40 C 18.5,-26 5.5,-12 0,0 Z"
                        fill="url(#sakuraPetalBackGrad)"
                        stroke="#D67A95"
                        stroke-width="0.9"
                    />
                </g>

                <g id="sakuraBudShape">
                    <path d="M 0,0 C -7,-7 -8,-18 -3,-24 C -1,-26.5 1,-26.5 3,-24 C 8,-18 7,-7 0,0 Z" fill="url(#sakuraPetalGrad)" stroke="#DE849D" stroke-width="0.8" />
                    <path d="M -5.5,-3 Q 0,3 5.5,-3 Q 2,-8 0,-7 Q -2,-8 -5.5,-3 Z" fill="#1F7A3A" />
                </g>

                <g id="sakuraLeafShape">
                    <path d="M 0,0 C -11,-8 -14,-24 -2,-38 C 0,-40 1,-40 2,-38 C 14,-24 11,-8 0,0 Z" fill="url(#sakuraLeafGrad)" stroke="#0F4D2A" stroke-width="0.6" />
                    <path d="M 0,-1 Q 0,-19 0,-36" fill="none" stroke="#68D885" stroke-width="0.7" opacity="0.55" />
                </g>
            </defs>

            <!-- Soft ground shadow mound & grassy base -->
            <ellipse cx="400" cy="644" rx="220" ry="16" fill="rgba(15, 77, 42, 0.34)" />
            <ellipse cx="400" cy="642" rx="135" ry="9" fill="rgba(45, 27, 37, 0.45)" />

            <!-- Phase 4: Grass blades flanking tree roots -->
            <g class="sakura-grass-group">
                <path class="sakura-grass-blade" style="--item-delay: 2.8s; --leaf-tilt: -14deg;" d="M 366,642 Q 334,606 296,584 Q 326,616 354,642 Z" fill="url(#sakuraGrassGrad)" />
                <path class="sakura-grass-blade" style="--item-delay: 2.95s; --leaf-tilt: -10deg;" d="M 352,642 Q 310,616 268,608 Q 310,628 344,642 Z" fill="url(#sakuraGrassGrad)" />
                <path class="sakura-grass-blade" style="--item-delay: 3.1s; --leaf-tilt: -8deg;" d="M 378,642 Q 358,602 342,574 Q 364,608 372,642 Z" fill="url(#sakuraGrassGrad)" />
                <path class="sakura-grass-blade" style="--item-delay: 3.2s; --leaf-tilt: -12deg;" d="M 332,643 Q 290,628 246,626 Q 294,636 326,643 Z" fill="url(#sakuraGrassGrad)" />

                <path class="sakura-grass-blade" style="--item-delay: 2.85s; --leaf-tilt: 14deg;" d="M 434,642 Q 466,606 504,584 Q 474,616 446,642 Z" fill="url(#sakuraGrassGrad)" />
                <path class="sakura-grass-blade" style="--item-delay: 3.0s; --leaf-tilt: 10deg;" d="M 448,642 Q 490,616 532,608 Q 490,628 456,642 Z" fill="url(#sakuraGrassGrad)" />
                <path class="sakura-grass-blade" style="--item-delay: 3.15s; --leaf-tilt: 8deg;" d="M 422,642 Q 442,602 458,574 Q 436,608 428,642 Z" fill="url(#sakuraGrassGrad)" />
                <path class="sakura-grass-blade" style="--item-delay: 3.25s; --leaf-tilt: 12deg;" d="M 468,643 Q 510,628 554,626 Q 506,636 474,643 Z" fill="url(#sakuraGrassGrad)" />
            </g>

            <!-- Phase 1: Grounded Tree Roots & Sculpted Sakura Trunk -->
            <g>
                <!-- Flared roots anchoring into soil -->
                <path
                    pathLength="100"
                    class="sakura-branch-path"
                    style="--grow-duration: 0.9s; --grow-delay: 0.05s;"
                    d="M 392,616 C 382,630 366,640 342,644"
                    stroke="url(#sakuraBarkMain)"
                    stroke-width="11"
                />
                <path
                    pathLength="100"
                    class="sakura-branch-path"
                    style="--grow-duration: 0.9s; --grow-delay: 0.08s;"
                    d="M 408,616 C 420,630 436,640 462,644"
                    stroke="url(#sakuraBarkMain)"
                    stroke-width="11"
                />
                <path
                    pathLength="100"
                    class="sakura-branch-path"
                    style="--grow-duration: 0.8s; --grow-delay: 0.14s;"
                    d="M 398,622 C 396,634 390,642 380,646"
                    stroke="url(#sakuraBarkMain)"
                    stroke-width="8"
                />

                <!-- Main sturdy curved sakura trunk (Phase 1: 0s - 1.3s) -->
                <path
                    pathLength="100"
                    class="sakura-branch-path"
                    style="--grow-duration: 1.3s; --grow-delay: 0s;"
                    d="M 400,644 C 395,585 384,536 392,478 C 398,434 408,396 406,356"
                    stroke="url(#sakuraBarkMain)"
                    stroke-width="26"
                />
                <path
                    pathLength="100"
                    class="sakura-branch-path"
                    style="--grow-duration: 1.3s; --grow-delay: 0.08s;"
                    d="M 392,640 C 388,582 379,534 387,478 C 393,435 402,398 401,362"
                    stroke="url(#sakuraBarkHighlight)"
                    stroke-width="4"
                />

                <!-- Early low sprout twigs along trunk (Phase 1 subtle growth detail) -->
                <path
                    pathLength="100"
                    class="sakura-branch-path"
                    style="--grow-duration: 0.7s; --grow-delay: 0.55s;"
                    d="M 388,562 C 385,554 384,548 386,542"
                    stroke="url(#sakuraStemMain)"
                    stroke-width="3.2"
                />
                <path
                    pathLength="100"
                    class="sakura-branch-path"
                    style="--grow-duration: 0.7s; --grow-delay: 0.65s;"
                    d="M 396,548 C 402,542 406,538 408,532"
                    stroke="url(#sakuraStemMain)"
                    stroke-width="3.0"
                />
            </g>

            <!-- Little capybara sitting peacefully beside the sakura tree -->
            <g transform="translate(476, 586) scale(1.62)">
                <g class="sakura-capybara">
                    <g class="sakura-capybara-body">
                    <!-- Soft ground shadow nestled on mossy base -->
                    <ellipse cx="23.5" cy="34.2" rx="19.5" ry="3.8" fill="rgba(18, 12, 22, 0.48)" />
                    <!-- Plump seated body -->
                    <path
                        d="M 38.5,33.5 C 44,30.2 45,21.2 40.6,15.2 C 35.8,9.8 27,10 20.2,13.4 C 16.8,15.4 15.2,19.6 15.2,24.6 C 15.2,29.2 17.5,32.5 21.8,33.5 Z"
                        fill="url(#sakuraCapyFurMain)"
                    />
                    <!-- Soft haunch depth shadow -->
                    <path
                        d="M 28.5,12 C 35.2,12.2 41,17.4 41.8,25 C 42.2,29 40,32.5 36,33.5 L 25.8,33.5 C 29,29.2 30.2,21.8 28.5,12 Z"
                        fill="url(#sakuraCapyFurShade)"
                    />
                    <!-- Tucked front paws -->
                    <path d="M 16.2,33.6 C 14.2,33.6 13.6,31.6 15.2,30 C 16.8,28.8 19.2,29.4 20,31.4 C 20.5,32.4 20,33.6 19,33.6 Z" fill="#4A322C" />
                    <path d="M 22.2,33.6 C 20.2,33.6 19.8,31.6 21.2,30 C 22.6,28.8 24.8,29.4 25.4,31.4 C 25.8,32.4 25.3,33.6 24.4,33.6 Z" fill="#3F2A26" />
                    <!-- Head gazing calmly toward the sakura tree & blossoms -->
                    <g transform="rotate(6 18 16)">
                        <!-- Back ear -->
                        <ellipse cx="20.8" cy="9.2" rx="2.4" ry="3.1" transform="rotate(-12 20.8 9.2)" fill="#563932" />
                        <!-- Characteristic boxy rounded capybara head & snout -->
                        <path
                            d="M 23.2,18 C 24,13 21.6,9.4 17,9 C 13.4,8.8 9.8,10 6.5,11.6 C 4,12.8 3,14.9 3.4,17.3 C 3.8,19.5 5.6,20.7 8.5,20.7 C 11.6,20.7 15.2,21.3 18.6,20.5 C 21.2,20 22.6,19 23.2,18 Z"
                            fill="url(#sakuraCapyFurMain)"
                        />
                        <!-- Front ear with soft inner shadow -->
                        <ellipse cx="19.6" cy="10.2" rx="2.5" ry="3.2" transform="rotate(14 19.6 10.2)" fill="#7A5546" />
                        <ellipse cx="19.2" cy="10.7" rx="1.2" ry="1.8" transform="rotate(14 19.2 10.7)" fill="#4B312C" />
                        <!-- Blunt dark nose & gentle serene mouth -->
                        <ellipse cx="5.2" cy="14.7" rx="1.45" ry="1.15" fill="#23151B" />
                        <path d="M 4.5,17.3 Q 6.2,18.3 7.8,17.6" fill="none" stroke="#23151B" stroke-width="0.85" stroke-linecap="round" />
                        <!-- Peaceful blushing cheek -->
                        <ellipse cx="11.2" cy="17.1" rx="2.0" ry="1.1" fill="#F3AFC9" opacity="0.32" />
                        <!-- Calm eye with subtle blink -->
                        <g class="sakura-capybara-eye">
                            <ellipse cx="13.8" cy="13.4" rx="1.18" ry="1.05" fill="#23151B" />
                            <circle cx="13.4" cy="13.0" r="0.38" fill="#FFF7E2" />
                        </g>
                        <!-- Tiny fallen sakura petal resting sweetly on its head -->
                        <g transform="translate(15.2, 8.7) rotate(-18) scale(0.24)">
                            <path
                                d="M 0,0 C -5.5,-12 -18.5,-26 -16,-40 C -13.8,-50.5 -5.8,-52 -1.9,-44.2 L 0,-42.1 L 1.9,-44.2 C 5.8,-52 13.8,-50.5 16,-40 C 18.5,-26 5.5,-12 0,0 Z"
                                fill="#F9C9D1"
                                stroke="#DE849D"
                                stroke-width="1.8"
                            />
                        </g>
                        <!-- Soft sakura-tinted moonlight rim on snout & crown -->
                        <path
                            d="M 4.6,12.5 C 7.4,10.7 11.4,9.3 15.8,9.1"
                            fill="none"
                            stroke="#FBE4EA"
                            stroke-width="1.15"
                            stroke-linecap="round"
                            opacity="0.76"
                        />
                    </g>
                    <!-- Soft sakura-tinted rim along back -->
                    <path
                        d="M 25.5,11.8 C 31.8,10.6 37.6,12.4 40.8,16.8"
                        fill="none"
                        stroke="#F9DCE4"
                        stroke-width="1.1"
                        stroke-linecap="round"
                        opacity="0.68"
                    />
                    </g>
                </g>
            </g>

            <!-- Small foreground grass tufts tucking the capybara softly into the meadow -->
            <g class="sakura-grass-group">
                <path class="sakura-grass-blade" style="--item-delay: 2.9s; --leaf-tilt: -8deg;" d="M 498,644 Q 492,633 485,626 Q 494,635 501,644 Z" fill="url(#sakuraGrassGrad)" />
                <path class="sakura-grass-blade" style="--item-delay: 3.05s; --leaf-tilt: 10deg;" d="M 544,644 Q 552,631 560,624 Q 552,636 547,644 Z" fill="url(#sakuraGrassGrad)" />
            </g>

            <!-- Soft blossom mist layers & spreading boughs -->
            <g class="sakura-canopy-sway">
                <ellipse class="sakura-canopy-glow" cx="242" cy="242" rx="150" ry="95" fill="url(#sakuraCanopyMist)" />
                <ellipse class="sakura-canopy-glow" cx="412" cy="176" rx="185" ry="110" fill="url(#sakuraCanopyMist)" />
                <ellipse class="sakura-canopy-glow" cx="578" cy="242" rx="150" ry="95" fill="url(#sakuraCanopyMist)" />

                <!-- Phase 2: Primary & secondary spreading sakura tree branches -->
                <!-- Left sweeping main bough -->
                <path
                    pathLength="100"
                    class="sakura-branch-path"
                    style="--grow-duration: 1.45s; --grow-delay: 1.05s;"
                    d="M 398,408 C 356,374 308,338 250,308 C 208,286 174,274 142,272"
                    stroke="url(#sakuraBarkMain)"
                    stroke-width="14"
                />
                <path
                    pathLength="100"
                    class="sakura-branch-path"
                    style="--grow-duration: 1.2s; --grow-delay: 1.45s;"
                    d="M 284,326 C 248,292 222,256 196,210"
                    stroke="url(#sakuraBarkMain)"
                    stroke-width="8.5"
                />
                <path
                    pathLength="100"
                    class="sakura-branch-path"
                    style="--grow-duration: 1.0s; --grow-delay: 1.85s;"
                    d="M 206,286 C 178,304 156,322 134,340"
                    stroke="url(#sakuraBarkMain)"
                    stroke-width="5.5"
                />

                <!-- Center-left ascending crown bough -->
                <path
                    pathLength="100"
                    class="sakura-branch-path"
                    style="--grow-duration: 1.4s; --grow-delay: 1.20s;"
                    d="M 404,368 C 378,312 344,254 304,196 C 284,168 266,148 252,136"
                    stroke="url(#sakuraBarkMain)"
                    stroke-width="12.5"
                />
                <path
                    pathLength="100"
                    class="sakura-branch-path"
                    style="--grow-duration: 1.1s; --grow-delay: 1.65s;"
                    d="M 358,274 C 344,226 336,184 338,144"
                    stroke="url(#sakuraBarkMain)"
                    stroke-width="7.5"
                />
                <path
                    pathLength="100"
                    class="sakura-branch-path"
                    style="--grow-duration: 1.0s; --grow-delay: 2.05s;"
                    d="M 378,308 C 346,278 312,254 282,232"
                    stroke="url(#sakuraBarkMain)"
                    stroke-width="6.5"
                />

                <!-- Center-right crown bough -->
                <path
                    pathLength="100"
                    class="sakura-branch-path"
                    style="--grow-duration: 1.4s; --grow-delay: 1.35s;"
                    d="M 408,358 C 430,300 456,242 486,184 C 504,152 524,132 546,120"
                    stroke="url(#sakuraBarkMain)"
                    stroke-width="12"
                />
                <path
                    pathLength="100"
                    class="sakura-branch-path"
                    style="--grow-duration: 1.15s; --grow-delay: 1.75s;"
                    d="M 434,284 C 422,230 412,178 412,114"
                    stroke="url(#sakuraBarkMain)"
                    stroke-width="7.5"
                />

                <!-- Right sweeping main bough -->
                <path
                    pathLength="100"
                    class="sakura-branch-path"
                    style="--grow-duration: 1.45s; --grow-delay: 1.50s;"
                    d="M 410,396 C 460,362 518,326 576,298 C 618,278 652,268 684,268"
                    stroke="url(#sakuraBarkMain)"
                    stroke-width="13.5"
                />
                <path
                    pathLength="100"
                    class="sakura-branch-path"
                    style="--grow-duration: 1.2s; --grow-delay: 1.90s;"
                    d="M 526,322 C 560,284 584,242 606,184"
                    stroke="url(#sakuraBarkMain)"
                    stroke-width="8"
                />
                <path
                    pathLength="100"
                    class="sakura-branch-path"
                    style="--grow-duration: 1.0s; --grow-delay: 2.20s;"
                    d="M 604,286 C 632,304 654,322 674,342"
                    stroke="url(#sakuraBarkMain)"
                    stroke-width="5.2"
                />

                <!-- Delicate tertiary twigs -->
                <path
                    pathLength="100"
                    class="sakura-branch-path"
                    style="--grow-duration: 0.9s; --grow-delay: 2.15s;"
                    d="M 224,244 C 206,230 190,222 174,218"
                    stroke="url(#sakuraBarkMain)"
                    stroke-width="4.2"
                />
                <path
                    pathLength="100"
                    class="sakura-branch-path"
                    style="--grow-duration: 0.9s; --grow-delay: 2.25s;"
                    d="M 476,204 C 512,188 544,174 580,164"
                    stroke="url(#sakuraBarkMain)"
                    stroke-width="4.8"
                />
                <path
                    pathLength="100"
                    class="sakura-branch-path"
                    style="--grow-duration: 0.85s; --grow-delay: 2.35s;"
                    d="M 564,264 C 594,250 622,238 648,226"
                    stroke="url(#sakuraBarkMain)"
                    stroke-width="4.2"
                />
                <path
                    pathLength="100"
                    class="sakura-branch-path"
                    style="--grow-duration: 0.85s; --grow-delay: 2.45s;"
                    d="M 442,248 C 468,256 492,266 518,284"
                    stroke="url(#sakuraBarkMain)"
                    stroke-width="4.5"
                />
                <path
                    pathLength="100"
                    class="sakura-branch-path"
                    style="--grow-duration: 0.85s; --grow-delay: 2.50s;"
                    d="M 314,226 C 288,248 272,270 264,296"
                    stroke="url(#sakuraBarkMain)"
                    stroke-width="4.2"
                />

                <!-- Subtle moonlit bark rim highlights along main boughs -->
                <path
                    pathLength="100"
                    class="sakura-branch-path"
                    style="--grow-duration: 1.4s; --grow-delay: 1.15s;"
                    d="M 396,404 C 354,370 306,334 250,304 C 216,286 184,276 154,272"
                    stroke="url(#sakuraBarkHighlight)"
                    stroke-width="2.4"
                />
                <path
                    pathLength="100"
                    class="sakura-branch-path"
                    style="--grow-duration: 1.4s; --grow-delay: 1.55s;"
                    d="M 412,392 C 462,358 518,322 574,294 C 612,276 644,268 670,266"
                    stroke="url(#sakuraBarkHighlight)"
                    stroke-width="2.2"
                />

                <!-- Paired sakura leaves -->
                @foreach ($leaves as $leaf)
                    <g transform="translate({{ $leaf['x'] }}, {{ $leaf['y'] }}) rotate({{ $leaf['rot'] }}) scale({{ $leaf['scale'] }})">
                        <g class="sakura-leaf" style="--item-delay: {{ $leaf['delay'] }}; --leaf-tilt: {{ $leaf['tilt'] }};">
                            <use href="#sakuraLeafShape" />
                        </g>
                    </g>
                @endforeach

                <!-- Closed & swelling buds -->
                @foreach ($buds as $bud)
                    <g transform="translate({{ $bud['x'] }}, {{ $bud['y'] }}) rotate({{ $bud['rot'] }}) scale({{ $bud['scale'] }})">
                        <g class="sakura-bud" style="--item-delay: {{ $bud['delay'] }};">
                            <use href="#sakuraBudShape" />
                        </g>
                    </g>
                @endforeach

                <!-- Partially opened blossoms -->
                @foreach ($halfBlossoms as $half)
                    <g transform="translate({{ $half['x'] }}, {{ $half['y'] }})">
                        <g
                            class="sakura-blossom"
                            style="--bloom-delay: {{ $half['delay'] }}; --blossom-scale: {{ $half['scale'] }}; --blossom-rot: {{ $half['rot'] }};"
                        >
                            <g transform="rotate(-38) scale(0.9)"><g class="sakura-blossom-petal"><use href="#sakuraBackPetal" /></g></g>
                            <g transform="rotate(38) scale(0.9)"><g class="sakura-blossom-petal"><use href="#sakuraBackPetal" /></g></g>
                            <g transform="rotate(-14) scale(0.96)"><g class="sakura-blossom-petal"><use href="#sakuraSinglePetal" /></g></g>
                            <g transform="rotate(14) scale(0.96)"><g class="sakura-blossom-petal"><use href="#sakuraSinglePetal" /></g></g>
                            <g class="sakura-blossom-stamens">
                                <circle cx="0" cy="-3" r="6.5" fill="url(#sakuraCenterGlow)" />
                                <line x1="0" y1="0" x2="-3.5" y2="-11" stroke="#FFF3C4" stroke-width="0.85" />
                                <line x1="0" y1="0" x2="3.5" y2="-11" stroke="#FFF3C4" stroke-width="0.85" />
                                <line x1="0" y1="0" x2="0" y2="-13" stroke="#FFF3C4" stroke-width="0.85" />
                                <circle cx="-3.6" cy="-11.4" r="1.25" fill="#FFD45E" />
                                <circle cx="3.6" cy="-11.4" r="1.25" fill="#FFD45E" />
                                <circle cx="0" cy="-13.4" r="1.3" fill="#FFD45E" />
                            </g>
                        </g>
                    </g>
                @endforeach

                <!-- Full 5-petal Japanese cherry blossom canopy -->
                @foreach ($fullBlossoms as $blossom)
                    <g transform="translate({{ $blossom['x'] }}, {{ $blossom['y'] }})">
                        <g
                            class="sakura-blossom"
                            filter="url(#sakuraSoftGlow)"
                            style="--bloom-delay: {{ $blossom['delay'] }}; --blossom-scale: {{ $blossom['scale'] }}; --blossom-rot: {{ $blossom['rot'] }};"
                        >
                            <g transform="rotate(-144)"><g class="sakura-blossom-petal"><use href="#sakuraBackPetal" /></g></g>
                            <g transform="rotate(144)"><g class="sakura-blossom-petal"><use href="#sakuraBackPetal" /></g></g>
                            <g transform="rotate(-72)"><g class="sakura-blossom-petal"><use href="#sakuraSinglePetal" /></g></g>
                            <g transform="rotate(72)"><g class="sakura-blossom-petal"><use href="#sakuraSinglePetal" /></g></g>
                            <g transform="rotate(0)"><g class="sakura-blossom-petal"><use href="#sakuraSinglePetal" /></g></g>

                            <g class="sakura-blossom-stamens">
                                <circle cx="0" cy="0" r="10.5" fill="url(#sakuraCenterGlow)" />
                                <g stroke="#FFF3C4" stroke-width="0.9" stroke-linecap="round" opacity="0.92">
                                    <line x1="0" y1="0" x2="0" y2="-13.5" />
                                    <line x1="0" y1="0" x2="6.8" y2="-11.5" />
                                    <line x1="0" y1="0" x2="12" y2="-5.5" />
                                    <line x1="0" y1="0" x2="13" y2="2.5" />
                                    <line x1="0" y1="0" x2="9.5" y2="9.8" />
                                    <line x1="0" y1="0" x2="2.5" y2="12.8" />
                                    <line x1="0" y1="0" x2="-5.2" y2="11.8" />
                                    <line x1="0" y1="0" x2="-11.4" y2="6.8" />
                                    <line x1="0" y1="0" x2="-13.2" y2="-1.8" />
                                    <line x1="0" y1="0" x2="-8.8" y2="-9.6" />
                                </g>
                                <g fill="#FFD45E">
                                    <circle cx="0" cy="-14.2" r="1.45" />
                                    <circle cx="7.2" cy="-12.1" r="1.3" />
                                    <circle cx="12.6" cy="-5.8" r="1.4" />
                                    <circle cx="13.6" cy="2.7" r="1.3" />
                                    <circle cx="10" cy="10.3" r="1.4" />
                                    <circle cx="2.7" cy="13.4" r="1.3" />
                                    <circle cx="-5.5" cy="12.4" r="1.4" />
                                    <circle cx="-12" cy="7.2" r="1.35" />
                                    <circle cx="-13.8" cy="-1.9" r="1.4" />
                                    <circle cx="-9.2" cy="-10.1" r="1.3" />
                                </g>
                                <circle cx="0" cy="0" r="2.7" fill="#FFF3C4" stroke="#FFD45E" stroke-width="0.7" />
                            </g>
                        </g>
                    </g>
                @endforeach
            </g>
        </svg>
    </div>

    <p class="sakura-stage-caption" data-sakura-caption aria-live="polite">
        A quiet sprout beneath the moonlight...
    </p>

    <div class="sakura-controls">
        <button
            type="button"
            class="sakura-control-btn"
            data-sakura-replay
            aria-label="Replay sakura blooming animation"
        >
            Replay Bloom
        </button>
        <button
            type="button"
            class="sakura-control-btn"
            data-sakura-skip
            aria-label="Continue directly to the confession letter"
        >
            Read Letter
        </button>
    </div>
</section>
