@extends('layouts.app')

@section('title', 'Project Luna — Under the Moonlight')
@section('hide_sky', '1')

@section('backdrop')
    <div class="moonscape-page" style="position: fixed; inset: 0; z-index: 0;" aria-hidden="true">
        <canvas class="moonscape-sky-canvas" data-moonlight-canvas></canvas>

        <div class="moonscape-illustration">
            <svg width="0" height="0" style="position:absolute;">
                <defs>
                    <filter id="lunaMoonGlow" x="-40%" y="-40%" width="180%" height="180%">
                        <feGaussianBlur stdDeviation="5" result="glow" />
                        <feMerge>
                            <feMergeNode in="glow" />
                            <feMergeNode in="SourceGraphic" />
                        </feMerge>
                    </filter>
                    <filter id="lunaStarGlow" x="-60%" y="-60%" width="220%" height="220%">
                        <feGaussianBlur stdDeviation="3.2" result="blur" />
                        <feMerge>
                            <feMergeNode in="blur" />
                            <feMergeNode in="SourceGraphic" />
                        </feMerge>
                    </filter>
                    <linearGradient id="cloudTopGrad" x1="20%" y1="90%" x2="80%" y2="0%">
                        <stop offset="0%" stop-color="#201A3B" stop-opacity="0.15" />
                        <stop offset="55%" stop-color="#6B5172" stop-opacity="0.72" />
                        <stop offset="100%" stop-color="#D7ABB5" stop-opacity="0.92" />
                    </linearGradient>
                    <linearGradient id="cloudLowerGrad" x1="10%" y1="10%" x2="90%" y2="90%">
                        <stop offset="0%" stop-color="#E8C2C2" stop-opacity="0.95" />
                        <stop offset="48%" stop-color="#8A657C" stop-opacity="0.82" />
                        <stop offset="100%" stop-color="#261C3D" stop-opacity="0.2" />
                    </linearGradient>
                    <linearGradient id="cloudRightGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" stop-color="#58476D" stop-opacity="0.58" />
                        <stop offset="100%" stop-color="#191632" stop-opacity="0.12" />
                    </linearGradient>
                    <linearGradient id="shootingStarGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" stop-color="#FFE066" stop-opacity="0" />
                        <stop offset="70%" stop-color="#FFE066" stop-opacity="0.55" />
                        <stop offset="100%" stop-color="#FFF7D6" stop-opacity="1" />
                    </linearGradient>
                </defs>
            </svg>

            <!-- Wireframe luminous crescent moon -->
            <div class="wireframe-moon-wrap">
                <svg class="wireframe-moon-svg" viewBox="0 0 220 220" xmlns="http://www.w3.org/2000/svg">
                    <defs>
                        <radialGradient id="wireMoonAura" cx="42%" cy="50%" r="55%">
                            <stop offset="0%" stop-color="#FFF7DA" stop-opacity="0.24" />
                            <stop offset="55%" stop-color="#F3AFC9" stop-opacity="0.08" />
                            <stop offset="100%" stop-color="#10172D" stop-opacity="0" />
                        </radialGradient>
                    </defs>
                    <circle cx="96" cy="112" r="95" fill="url(#wireMoonAura)" />

                    <g filter="url(#lunaMoonGlow)" stroke="#FFF8E2" fill="none" stroke-linejoin="round" stroke-linecap="round">
                        <!-- Outer & inner crescent perimeter -->
                        <path
                            d="M 124,18 L 82,30 L 52,56 L 35,92 L 34,130 L 52,166 L 88,192 L 134,202 L 168,192 L 126,174 L 95,150 L 78,118 L 78,82 L 94,48 Z"
                            stroke-width="1.8"
                            stroke-opacity="0.95"
                        />

                        <!-- Crystalline wireframe internal mesh -->
                        <g stroke-width="0.95" stroke-opacity="0.72">
                            <polyline points="82,30 76,46 94,48 124,18" />
                            <polyline points="52,56 76,46 58,78 94,48 78,82 58,78 35,92" />
                            <polyline points="35,92 54,112 78,82 78,118 54,112 34,130" />
                            <polyline points="34,130 66,148 78,118 95,150 66,148 52,166" />
                            <polyline points="52,166 98,176 95,150 126,174 98,176 88,192" />
                            <polyline points="88,192 136,186 126,174 168,192 136,186 134,202" />
                            <line x1="76" y1="46" x2="52" y2="56" />
                            <line x1="58" y1="78" x2="78" y2="118" />
                            <line x1="54" y1="112" x2="66" y2="148" />
                            <line x1="66" y1="148" x2="98" y2="176" />
                            <line x1="98" y1="176" x2="136" y2="186" />
                            <line x1="58" y1="78" x2="54" y2="112" />
                            <line x1="82" y1="30" x2="94" y2="48" />
                            <line x1="52" y1="56" x2="78" y2="82" />
                            <line x1="35" y1="92" x2="78" y2="118" />
                            <line x1="34" y1="130" x2="95" y2="150" />
                            <line x1="52" y1="166" x2="126" y2="174" />
                            <line x1="88" y1="192" x2="168" y2="192" />
                        </g>
                    </g>
                </svg>
            </div>

            <!-- Moonlit clouds -->
            <svg class="moonscape-cloud moonscape-cloud--top" viewBox="0 0 260 110" xmlns="http://www.w3.org/2000/svg">
                <path
                    d="M 18,95 C 22,68 42,56 62,62 C 66,34 94,14 124,22 C 144,27 154,44 156,56 C 174,46 202,52 212,72 C 228,68 244,78 248,95 Z"
                    fill="url(#cloudTopGrad)"
                />
            </svg>

            <svg class="moonscape-cloud moonscape-cloud--lower" viewBox="0 0 240 130" style="overflow: visible;" xmlns="http://www.w3.org/2000/svg">
                <defs>
                    <linearGradient id="capyMoonFurGradMobile" x1="18%" y1="0%" x2="88%" y2="100%">
                        <stop offset="0%" stop-color="#D4AE98" />
                        <stop offset="42%" stop-color="#805B52" />
                        <stop offset="100%" stop-color="#2B1C24" />
                    </linearGradient>
                </defs>
                <path
                    d="M 10,122 C 20,76 58,28 106,30 C 142,32 162,56 168,78 C 188,68 214,82 224,110 C 228,118 230,122 230,122 Z"
                    fill="url(#cloudLowerGrad)"
                />
                <!-- Tiny capybara resting on lower cloud beneath moon on narrow mobile viewports -->
                <g class="moonscape-capybara-mobile" transform="translate(80, 0) scale(0.95)">
                    <g class="moonscape-capybara-breathe">
                        <ellipse cx="23" cy="33" rx="17" ry="3.2" fill="rgba(42, 24, 42, 0.35)" />
                        <path d="M 38,32.5 C 43,29.5 44,21 40,15.5 C 35.5,10.5 27,10.5 20.5,13.5 C 17,15.5 15.5,19.5 15.5,24.5 C 15.5,29 17.5,32 21.5,32.5 Z" fill="url(#capyMoonFurGradMobile)" />
                        <path d="M 16.5,32.8 C 14.5,32.8 14,31 15.5,29.6 C 17,28.6 19.2,29 20,31 C 20.5,32 20,32.8 19,32.8 Z" fill="#4A3232" />
                        <g transform="rotate(10 18 16)">
                            <ellipse cx="20.6" cy="9.2" rx="2.3" ry="3" fill="#4F3635" />
                            <path d="M 22.8,17.8 C 23.6,12.8 21.2,9.4 17,9 C 13.4,8.8 9.8,10 6.8,11.4 C 4.2,12.6 3.2,14.8 3.6,17 C 4,19.2 5.8,20.4 8.5,20.4 C 11.6,20.4 15.2,21 18.6,20.3 C 21,19.8 22.4,18.9 22.8,17.8 Z" fill="url(#capyMoonFurGradMobile)" />
                            <ellipse cx="19.6" cy="10.2" rx="2.4" ry="3.1" fill="#6E4E47" />
                            <ellipse cx="5.2" cy="14.5" rx="1.4" ry="1.05" fill="#23151B" />
                            <ellipse cx="13.8" cy="13.3" rx="1.1" ry="0.95" fill="#23151B" />
                            <circle cx="13.4" cy="12.9" r="0.35" fill="#FFF7DA" />
                            <path d="M 4.6,12.4 C 7.4,10.6 11.8,9.2 17.2,9 C 19.8,8.9 21.4,9.8 22.2,11.2" fill="none" stroke="#FFF0C4" stroke-width="1.2" stroke-linecap="round" opacity="0.88" />
                        </g>
                        <path d="M 25.5,11.8 C 31.8,10.8 37.5,12.6 40.6,16.8" fill="none" stroke="#FFF0C4" stroke-width="1.15" stroke-linecap="round" opacity="0.78" />
                    </g>
                </g>
            </svg>

            <svg class="moonscape-cloud moonscape-cloud--right" viewBox="0 0 320 150" xmlns="http://www.w3.org/2000/svg">
                <path
                    d="M 15,138 C 36,112 68,108 92,118 C 110,74 156,42 206,52 C 238,58 262,82 272,102 C 292,98 310,112 318,138 Z"
                    fill="url(#cloudRightGrad)"
                />
            </svg>

            <!-- Sparkles, hand-drawn stars, and shooting star -->
            <svg class="moonscape-stars-overlay" viewBox="0 0 1440 900" preserveAspectRatio="xMidYMid slice" xmlns="http://www.w3.org/2000/svg">
                <!-- Shooting star -->
                <line x1="940" y1="150" x2="1085" y2="215" stroke="url(#shootingStarGrad)" stroke-width="2.4" stroke-linecap="round" />

                <!-- Hand-drawn glowing 5-point stars on right sky -->
                <g filter="url(#lunaStarGlow)" fill="none" stroke="#FFE685" stroke-width="2" stroke-linejoin="round" stroke-linecap="round">
                    <path
                        class="moonscape-sparkle"
                        style="--twinkle-duration: 2.7s; --twinkle-delay: -0.3s;"
                        d="M 1135,172 L 1141,190 L 1160,190 L 1145,201 L 1150,219 L 1135,208 L 1120,219 L 1125,201 L 1110,190 L 1129,190 Z"
                    />
                    <path
                        class="moonscape-sparkle"
                        style="--twinkle-duration: 3.1s; --twinkle-delay: -1.7s;"
                        d="M 1002,388 L 1010,407 L 1030,405 L 1014,418 L 1022,438 L 1003,426 L 986,438 L 992,418 L 976,407 L 995,406 Z"
                    />
                </g>

                <!-- 4-point glowing star sparkles -->
                @foreach ([
                    ['x' => 352, 'y' => 332, 's' => 1.05, 'dur' => '2.3s', 'del' => '0s'],
                    ['x' => 176, 'y' => 540, 's' => 0.95, 'dur' => '2.9s', 'del' => '-1.1s'],
                    ['x' => 588, 'y' => 270, 's' => 0.72, 'dur' => '2.1s', 'del' => '-0.6s'],
                    ['x' => 492, 'y' => 472, 's' => 0.60, 'dur' => '3.2s', 'del' => '-1.8s'],
                    ['x' => 980, 'y' => 294, 's' => 0.72, 'dur' => '2.4s', 'del' => '-0.9s'],
                    ['x' => 1068, 'y' => 372, 's' => 0.68, 'dur' => '2.8s', 'del' => '-2.0s'],
                    ['x' => 1272, 'y' => 332, 's' => 0.66, 'dur' => '2.5s', 'del' => '-1.3s'],
                    ['x' => 994, 'y' => 546, 's' => 0.85, 'dur' => '3.0s', 'del' => '-0.4s'],
                    ['x' => 1112, 'y' => 498, 's' => 0.55, 'dur' => '2.2s', 'del' => '-1.5s'],
                ] as $spark)
                    <g transform="translate({{ $spark['x'] }}, {{ $spark['y'] }}) scale({{ $spark['s'] }})" filter="url(#lunaStarGlow)">
                        <path
                            class="moonscape-sparkle"
                            style="--twinkle-duration: {{ $spark['dur'] }}; --twinkle-delay: {{ $spark['del'] }};"
                            d="M 0,-13 Q 1.5,-1.5 13,0 Q 1.5,1.5 0,13 Q -1.5,1.5 -13,0 Q -1.5,-1.5 0,-13 Z"
                            fill="#FFE685"
                        />
                    </g>
                @endforeach
            </svg>

            <!-- Horizon rolling moonlit hills, rocks, and seated stargazer -->
            <div class="moonscape-horizon">
                <svg class="moonscape-horizon-svg" viewBox="0 0 1440 380" preserveAspectRatio="xMidYMax slice" xmlns="http://www.w3.org/2000/svg">
                    <defs>
                        <linearGradient id="hillBackGrad" x1="35%" y1="0%" x2="55%" y2="100%">
                            <stop offset="0%" stop-color="#BA8E8E" />
                            <stop offset="38%" stop-color="#583E5D" />
                            <stop offset="100%" stop-color="#171229" />
                        </linearGradient>
                        <linearGradient id="hillMidGrad" x1="45%" y1="0%" x2="50%" y2="100%">
                            <stop offset="0%" stop-color="#DEB7A7" />
                            <stop offset="32%" stop-color="#7B586E" />
                            <stop offset="85%" stop-color="#1E1730" />
                            <stop offset="100%" stop-color="#120E20" />
                        </linearGradient>
                        <linearGradient id="hillFrontGrad" x1="25%" y1="0%" x2="65%" y2="100%">
                            <stop offset="0%" stop-color="#CFA499" />
                            <stop offset="35%" stop-color="#694860" />
                            <stop offset="100%" stop-color="#120E1F" />
                        </linearGradient>
                        <linearGradient id="rockLightGrad" x1="15%" y1="0%" x2="85%" y2="100%">
                            <stop offset="0%" stop-color="#DFC1B4" />
                            <stop offset="48%" stop-color="#6A5164" />
                            <stop offset="100%" stop-color="#1A1527" />
                        </linearGradient>
                        <linearGradient id="rockDarkGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                            <stop offset="0%" stop-color="#5A455A" />
                            <stop offset="100%" stop-color="#141021" />
                        </linearGradient>
                        <linearGradient id="personRimGrad" x1="0%" y1="0%" x2="100%" y2="85%">
                            <stop offset="0%" stop-color="#FFEBB8" />
                            <stop offset="45%" stop-color="#9A7280" />
                            <stop offset="100%" stop-color="#181224" />
                        </linearGradient>
                        <linearGradient id="capyMoonFurGrad" x1="18%" y1="0%" x2="88%" y2="100%">
                            <stop offset="0%" stop-color="#E6C3A8" />
                            <stop offset="38%" stop-color="#8A6156" />
                            <stop offset="82%" stop-color="#3E2A31" />
                            <stop offset="100%" stop-color="#1D1422" />
                        </linearGradient>
                        <linearGradient id="capyMoonShadeGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                            <stop offset="0%" stop-color="#4A323A" stop-opacity="0.2" />
                            <stop offset="100%" stop-color="#160F1C" stop-opacity="0.65" />
                        </linearGradient>
                    </defs>

                    <!-- Distant rolling ridge -->
                    <path
                        d="M -20,255 Q 190,190 420,245 Q 690,305 970,222 Q 1230,150 1460,210 L 1460,385 L -20,385 Z"
                        fill="url(#hillBackGrad)"
                    />

                    <!-- Mid sweeping moonlit dune -->
                    <path
                        d="M -20,270 Q 170,215 395,280 Q 640,348 855,236 Q 1080,142 1460,215 L 1460,385 L -20,385 Z"
                        fill="url(#hillMidGrad)"
                    />

                    <!-- Tiny capybara sitting beneath the crescent moon on the moonlit dune crest -->
                    <g class="moonscape-capybara-desktop" transform="translate(194, 213) scale(0.96)">
                        <g class="moonscape-capybara-breathe">
                            <!-- Soft ridge shadow -->
                            <ellipse cx="23" cy="33.5" rx="18.5" ry="3.4" fill="rgba(16, 10, 24, 0.5)" />
                            <!-- Plump seated body -->
                            <path
                                d="M 38.5,33 C 43.8,29.8 44.8,21 40.5,15 C 35.8,9.8 27,10 20.2,13.2 C 16.8,15.2 15.2,19.4 15.2,24.4 C 15.2,29 17.4,32.2 21.6,33 Z"
                                fill="url(#capyMoonFurGrad)"
                            />
                            <!-- Subtle haunch contour shadow -->
                            <path
                                d="M 28.5,12 C 35,12.2 40.8,17.2 41.6,24.8 C 42,28.8 39.8,32.2 35.8,33 L 26,33 C 29,29 30.2,21.5 28.5,12 Z"
                                fill="url(#capyMoonShadeGrad)"
                            />
                            <!-- Tucked front paws -->
                            <path d="M 16.2,33 C 14.2,33 13.6,31.2 15.2,29.6 C 16.8,28.4 19.2,29 20,31 C 20.5,32 20,33 19,33 Z" fill="#3D2930" />
                            <path d="M 22,33 C 20.2,33 19.8,31.2 21.2,29.6 C 22.6,28.4 24.8,29 25.4,31 C 25.8,32 25.3,33 24.4,33 Z" fill="#332128" />
                            <!-- Head tilted gently upward toward the crescent moon -->
                            <g transform="rotate(11 18 16)">
                                <ellipse cx="20.6" cy="9.2" rx="2.4" ry="3.1" transform="rotate(-10 20.6 9.2)" fill="#4D3435" />
                                <path
                                    d="M 23,18 C 23.8,13 21.4,9.4 17,9 C 13.4,8.8 9.8,10 6.6,11.5 C 4,12.7 3,14.8 3.4,17.2 C 3.8,19.4 5.6,20.6 8.5,20.6 C 11.6,20.6 15.2,21.2 18.6,20.4 C 21,19.9 22.5,19 23,18 Z"
                                    fill="url(#capyMoonFurGrad)"
                                />
                                <ellipse cx="19.6" cy="10.2" rx="2.5" ry="3.2" transform="rotate(14 19.6 10.2)" fill="#735048" />
                                <ellipse cx="19.2" cy="10.7" rx="1.2" ry="1.8" transform="rotate(14 19.2 10.7)" fill="#40292D" />
                                <!-- Blunt dark nose & tiny calm mouth -->
                                <ellipse cx="5.2" cy="14.6" rx="1.45" ry="1.1" fill="#21141B" />
                                <path d="M 4.4,17.2 Q 6.1,18.2 7.7,17.6" fill="none" stroke="#21141B" stroke-width="0.85" stroke-linecap="round" />
                                <!-- Serene tiny eye with soft moonlight catchlight -->
                                <ellipse cx="13.8" cy="13.3" rx="1.15" ry="1.0" fill="#21141B" />
                                <circle cx="13.4" cy="12.9" r="0.38" fill="#FFF7DA" />
                                <!-- Golden moonlight rim along snout & crown -->
                                <path
                                    d="M 4.6,12.5 C 7.4,10.7 11.8,9.2 17.2,9 C 19.8,8.9 21.6,9.9 22.4,11.3"
                                    fill="none"
                                    stroke="#FFF0C4"
                                    stroke-width="1.3"
                                    stroke-linecap="round"
                                    opacity="0.9"
                                />
                            </g>
                            <!-- Golden moonlight rim along back -->
                            <path
                                d="M 25.5,11.8 C 31.8,10.6 37.6,12.4 40.8,16.8"
                                fill="none"
                                stroke="#FFF0C4"
                                stroke-width="1.25"
                                stroke-linecap="round"
                                opacity="0.82"
                            />
                        </g>
                    </g>

                    <!-- Foreground left slope -->
                    <path
                        d="M -20,230 Q 210,270 430,320 Q 620,358 845,385 L -20,385 Z"
                        fill="url(#hillFrontGrad)"
                    />

                    <!-- Mid-left boulder sitting on ridge -->
                    <g transform="translate(570, 240)">
                        <path d="M 8,55 L 22,22 L 58,8 L 96,18 L 114,48 L 94,65 L 22,66 Z" fill="url(#rockLightGrad)" />
                        <path d="M 58,8 L 96,18 L 114,48 L 94,65 L 62,56 L 46,32 Z" fill="url(#rockDarkGrad)" opacity="0.72" />
                    </g>

                    <!-- Left foreground rock cluster -->
                    <g>
                        <path d="M -10,195 L 95,180 L 155,235 L 138,318 L 42,355 L -10,340 Z" fill="url(#rockLightGrad)" />
                        <path d="M 95,180 L 155,235 L 138,318 L 72,332 L 78,248 Z" fill="url(#rockDarkGrad)" opacity="0.76" />
                        <path d="M 335,342 L 425,310 L 502,326 L 548,378 L 320,382 Z" fill="url(#rockLightGrad)" />
                    </g>

                    <!-- Right foreground craggy rocks -->
                    <g>
                        <path d="M 1110,190 L 1192,102 L 1295,94 L 1388,142 L 1445,212 L 1445,335 L 1150,315 L 1096,245 Z" fill="url(#rockLightGrad)" />
                        <path d="M 1295,94 L 1388,142 L 1445,212 L 1445,335 L 1280,322 L 1245,210 L 1265,138 Z" fill="url(#rockDarkGrad)" opacity="0.78" />
                        <path d="M 1030,362 L 1155,286 L 1335,274 L 1445,312 L 1445,385 L 1015,385 Z" fill="url(#rockDarkGrad)" />
                    </g>

                    <!-- Seated stargazer silhouette with golden moonlit rim -->
                    <g transform="translate(808, 178)">
                        <!-- Soft ground shadow -->
                        <ellipse cx="14" cy="86" rx="34" ry="8" fill="rgba(12, 8, 22, 0.55)" />
                        <!-- Torso & arms leaning gently back on ridge -->
                        <path
                            d="M 4,42 C -6,54 -10,72 -4,84 L 22,84 L 38,88 L 44,82 C 36,68 30,52 24,40 Z"
                            fill="url(#personRimGrad)"
                        />
                        <!-- Back-leaning arm -->
                        <path
                            d="M 22,48 L 46,78 L 38,83 L 16,54 Z"
                            fill="#231932"
                            stroke="#B98D8E"
                            stroke-width="1"
                        />
                        <!-- Head tilted slightly up toward the wireframe crescent moon -->
                        <circle cx="14" cy="21" r="14.5" fill="url(#personRimGrad)" />
                        <!-- Subtle luminous rim arc on top-left of head & shoulder -->
                        <path
                            d="M 3,31 C -1,22 2,10 12,7 C 19,5 25,9 27,15"
                            fill="none"
                            stroke="#FFF0C4"
                            stroke-width="2"
                            stroke-linecap="round"
                            opacity="0.88"
                        />
                    </g>
                </svg>
            </div>
        </div>
    </div>
@endsection

@section('navbar')
    <x-luna-navbar />
@endsection

@section('content')
    <section class="moonscape-hero-center" data-landing-card aria-labelledby="landing-heading">
        <h1 id="landing-heading" class="moonscape-headline">
            Some things are better revealed under the moonlight.
        </h1>

        <p class="moonscape-subcopy">
            Relax under the quiet sky, watch the sakura bloom, and read a heartfelt message kept just for you.
        </p>

        <a
            href="{{ route('confession.show') }}"
            class="luna-cream-pill"
            data-begin-journey
        >
            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" aria-hidden="true">
                <path
                    d="M14.5 3.5a8.5 8.5 0 1 0 6 14.5A7.2 7.2 0 0 1 14.5 3.5Z"
                    fill="currentColor"
                />
            </svg>
            <span>Begin the Journey</span>
        </a>
    </section>
@endsection
