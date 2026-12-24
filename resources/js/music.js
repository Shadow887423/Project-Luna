/**
 * Project Luna — Background Music System
 * Manages "Clair de Lune" by Debussy and "Risk It All" by Bruno Mars
 * Handles autoplay, crossfade transitions, and floating controls
 */

const MUSIC = {
    // Track definitions
    tracks: {
        clair_de_lune: {
            key: 'clair_de_lune',
            title: 'Clair de Lune',
            artist: 'Debussy',
            src: '/audio/Clair-de-Lune.mp3',
            volume: 0.28, // 25-30%
            autoplay: true,
        },
        risk_it_all: {
            key: 'risk_it_all',
            title: 'Risk It All',
            artist: 'Bruno Mars',
            src: '/audio/risk-it-all.mp3',
            volume: 0.22, // 20-25%
            autoplay: false, // Manual trigger from bloom
        },
    },

    // State
    currentTrack: null,
    isPlaying: false,
    isMuted: false,
    initialized: false,
    autoplayAttempted: false,
    userInteractionCount: 0,

    // DOM elements
    control: null,
    entranceScreen: null,

    init() {
        if (this.initialized) return;
        this.initialized = true;

        this.currentTrack = this.tracks.clair_de_lune;
        this.cacheElements();
        this.bindEvents();
        
        // Log the file paths for verification
        console.log("Loading tracks:", this.tracks);
        
        this.attemptAutoplay();
    },

    cacheElements() {
        // Floating control will be injected by UI
        this.control = document.querySelector('.luna-music-control');
        this.entranceScreen = document.querySelector('.luna-entrance-screen');
    },

    // Attempt autoplay on page load
    attemptAutoplay() {
        this.autoplayAttempted = true;
        this.currentTrack = this.tracks.clair_de_lune;
        this.tryPlayCurrent();
    },

    bindEvents() {
        // User interaction enables audio
        const enableAudio = () => {
            if (this.isPlaying || this.isMuted) return;
            this.tryPlayCurrent();
        };

        // Count user interactions for fallback
        const handleInteraction = () => {
            this.userInteractionCount++;
            // After first interaction, try to play if autoplay was blocked
            if (!this.autoplayAttempted && this.userInteractionCount >= 1) {
                this.autoplayAttempted = true;
                this.tryPlayCurrent();
            }
        };

        // Add global interaction tracking - only once per event type
        const events = ['click', 'touchstart', 'keydown'];
        events.forEach(event => {
            // Remove any previous listeners to avoid duplicates
            document.removeEventListener(event, handleInteraction, { once: true });
            document.addEventListener(event, handleInteraction, { once: true });
        });

        // Control button events
        if (this.control) {
            const playBtn = this.control.querySelector('.luna-music-play');
            const muteBtn = this.control.querySelector('.luna-music-mute');

            if (playBtn) {
                playBtn.addEventListener('click', () => this.togglePlay());
            }

            if (muteBtn) {
                muteBtn.addEventListener('click', () => this.toggleMute());
            }
        }
    },

    // Attempt to play the current track
    tryPlayCurrent() {
        if (!this.currentTrack) return;

        const audio = this.getAudioElement(this.currentTrack.key);
        if (!audio) return;

        audio.volume = this.isMuted ? 0 : this.currentTrack.volume;

        // Return the promise to check if autoplay was allowed
        const playPromise = audio.play();
        console.log("Attempting play for:", this.currentTrack.key, "Promise:", playPromise);

        if (playPromise !== undefined) {
            playPromise.then(() => {
                console.log("Autoplay successful for:", this.currentTrack.key);
                this.isPlaying = true;
                this.updateControlState();
                // Hide entrance screen if shown
                if (this.entranceScreen) {
                    this.entranceScreen.remove();
                    this.entranceScreen = null;
                    const style = document.querySelector('#luna-entrance-style');
                    if (style) style.remove();
                }
            }).catch((error) => {
                console.error('Autoplay blocked:', error);
                this.isPlaying = false;
                this.updateControlState();
                // Show entrance screen if not already shown
                if (!this.entranceScreen) {
                    this.showEntranceScreen();
                }
            });
        } else {
            // No promise (synchronous play succeeded)
            this.isPlaying = true;
            this.updateControlState();
        }
    },

    // Get or create an audio element for a track
    getAudioElement(key) {
        let existing = document.querySelector(`[data-music-key="${key}"]`);
        if (existing) {
            return existing;
        }

        const track = this.tracks[key];
        if (!track) return null;

        const audio = document.createElement('audio');
        audio.setAttribute('data-music-key', key);
        audio.preload = 'auto';
        audio.loop = true;

        // Add source element explicitly for robust browser support
        const source = document.createElement('source');
        source.src = track.src;
        // Guess MIME type
        if (track.src.endsWith('.mp3')) {
            source.type = 'audio/mpeg';
        } else if (track.src.endsWith('.wav')) {
            source.type = 'audio/wav';
        } else if (track.src.endsWith('.ogg')) {
            source.type = 'audio/ogg';
        }
        audio.appendChild(source);

        // Store volume in case we need to restore
        audio.volume = track.volume;

        // Track events
        audio.addEventListener('play', () => {
            this.isPlaying = true;
            this.currentTrack = track;
            this.updateControlState();
        });

        audio.addEventListener('pause', () => {
            this.isPlaying = false;
            this.updateControlState();
        });

        audio.addEventListener('ended', () => {
            this.isPlaying = false;
            this.updateControlState();
        });

        audio.addEventListener('error', (e) => {
            console.error(`Audio error for ${key}:`, e);
            this.isPlaying = false;
            this.updateControlState();
        });

        document.body.appendChild(audio);
        return audio;
    },

    // Start with Clair de Lune track
    startClairDeLune() {
        this.currentTrack = this.tracks.clair_de_lune;
        this.tryPlayCurrent();
    },

    // Transition to Risk It All with crossfade
    transitionToRiskItAll() {
        if (!this.isPlaying) return;

        // Fade out Clair de Lune
        const prevAudio = this.getAudioElement('clair_de_lune');
        if (prevAudio) {
            const fadeOut = setInterval(() => {
                if (prevAudio.volume <= 0) {
                    clearInterval(fadeOut);
                    prevAudio.pause();
                    prevAudio.currentTime = 0;
                }
                prevAudio.volume -= 0.02;
            }, 50);

            // Limit fade out duration
            setTimeout(() => {
                clearInterval(fadeOut);
            }, 1500);
        }

        // Fade in Risk It All
        this.currentTrack = this.tracks.risk_it_all;
        const riskAudio = this.getAudioElement('risk_it_all');
        if (riskAudio) {
            riskAudio.volume = 0;
            riskAudio.play().then(() => {
                const fadeIn = setInterval(() => {
                    if (riskAudio.volume >= 0.22) {
                        clearInterval(fadeIn);
                    }
                    riskAudio.volume += 0.02;
                }, 50);
            }).catch((e) => {
                console.log('Risk It All autoplay blocked');
            });
        }
    },

    // Toggle play/pause
    togglePlay() {
        if (!this.currentTrack) return;

        // Use the active element or look up by key
        const audio = document.querySelector(`[data-music-key="${this.currentTrack.key}"]`) || this.getAudioElement(this.currentTrack.key);
        if (!audio) return;

        if (this.isPlaying) {
            audio.pause();
        } else {
            audio.play().catch(e => console.error("Toggle play error", e));
        }
        this.isPlaying = !this.isPlaying;
        this.updateControlState();
    },

    // Toggle mute/unmute
    toggleMute() {
        this.isMuted = !this.isMuted;

        if (this.currentTrack) {
            const audio = this.getAudioElement(this.currentTrack.key);
            if (audio) {
                audio.volume = this.isMuted ? 0 : this.currentTrack.volume;
            }
        }
        this.updateControlState();
    },

    // Update floating control UI
    updateControlState() {
        if (!this.control) return;

        const playBtn = this.control.querySelector('.luna-music-play');
        const muteBtn = this.control.querySelector('.luna-music-mute');

        if (this.isPlaying) {
            if (playBtn) playBtn.innerHTML = '&#10074;&#10074;'; // pause icon
            if (muteBtn) muteBtn.disabled = false;
        } else {
            if (playBtn) playBtn.innerHTML = '&#9658;'; // play icon
            if (muteBtn) muteBtn.disabled = true;
        }

        if (this.isMuted) {
            if (muteBtn) muteBtn.innerHTML = '🔇';
        } else {
            if (muteBtn) muteBtn.innerHTML = '🔊';
        }
    },

    // Create and show the elegant entrance screen when autoplay is blocked
    showEntranceScreen() {
        if (this.entranceScreen) return;

        this.entranceScreen = document.createElement('div');
        this.entranceScreen.className = 'luna-entrance-screen';
        this.entranceScreen.setAttribute('id', 'luna-entrance-screen');
        this.entranceScreen.innerHTML = `
            <div class="luna-entrance-content">
                <h1 class="luna-entrance-title">Welcome to Luna 🌙</h1>
                <button class="luna-entrance-btn">Enter Luna</button>
            </div>
        `;

        // Style the entrance screen
        const style = document.createElement('style');
        style.id = 'luna-entrance-style';
        style.textContent = `
            #luna-entrance-screen {
                position: fixed;
                inset: 0;
                z-index: 100;
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                background: var(--luna-deep-night);
                backdrop-filter: blur(8px);
            }

            #luna-entrance-screen .luna-entrance-content {
                text-align: center;
                color: var(--luna-starlight-silver);
            }

            #luna-entrance-screen .luna-entrance-title {
                font-family: var(--font-serif);
                font-size: clamp(3rem, 8vw, 4.5rem);
                font-weight: 500;
                margin-bottom: 1.5rem;
                letter-spacing: 0.02em;
            }

            #luna-entrance-screen .luna-entrance-btn {
                margin-top: 2rem;
                padding: 1rem 2.5rem;
                border: none;
                border-radius: 9999px;
                background: linear-gradient(135deg, rgba(243, 175, 201, 0.28) 0%, rgba(184, 164, 217, 0.24) 100%);
                color: var(--luna-petal-white);
                font-family: var(--font-sans);
                font-size: 1rem;
                font-weight: 500;
                letter-spacing: 0.03em;
                cursor: pointer;
                transition: transform 0.2s ease, background 0.2s ease;
                box-shadow: 0 10px 30px rgba(243, 175, 201, 0.18);
            }

            #luna-entrance-screen .luna-entrance-btn:hover {
                transform: translateY(-2px);
                background: linear-gradient(135deg, rgba(243, 175, 201, 0.42) 0%, rgba(184, 164, 217, 0.36) 100%);
            }

            #luna-entrance-screen .luna-entrance-btn:focus-visible {
                outline: 2px solid var(--luna-sakura-pink);
                outline-offset: 3px;
            }
        `;
        document.head.appendChild(style);

        // Add event listener for the button
        const btn = this.entranceScreen.querySelector('.luna-entrance-btn');
        btn.addEventListener('click', () => {
            this.startClairDeLune();
            this.entranceScreen.remove();
            const style = document.querySelector('#luna-entrance-style');
            if (style) style.remove();
            this.entranceScreen = null;
        });

        document.body.appendChild(this.entranceScreen);
    },
};

// Initialize when DOM is ready
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => MUSIC.init());
} else {
    MUSIC.init();
}

// Export for use in other modules
window.MUSIC = MUSIC;