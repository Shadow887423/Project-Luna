/**
 * Project Luna — Confession Reveal & Sakura Event Listener
 */

export function initConfessionReveal() {
    const confessionStage = document.querySelector('[data-confession-stage]');
    const sakuraStage = document.querySelector('[data-sakura-stage]');
    if (!confessionStage) {
        return;
    }

    const paragraphs = Array.from(confessionStage.querySelectorAll('[data-letter-paragraph]'));
    const replayBtn = confessionStage.querySelector('[data-letter-replay]');
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const skipIntro = confessionStage.dataset.skipIntro === 'true';
    let paragraphTimers = [];

    function clearParagraphTimers() {
        paragraphTimers.forEach((id) => window.clearTimeout(id));
        paragraphTimers = [];
    }

    function resetParagraphs() {
        clearParagraphTimers();
        paragraphs.forEach((p) => {
            p.classList.add('letter-paragraph--pending');
            p.classList.remove('letter-paragraph--revealed');
        });
    }

    function revealLetter(immediate = false) {
        clearParagraphTimers();
        confessionStage.classList.remove('confession-stage--hidden');
        confessionStage.classList.add('confession-stage--visible');

        if (immediate || reducedMotion) {
            paragraphs.forEach((p) => {
                p.classList.remove('letter-paragraph--pending');
                p.classList.add('letter-paragraph--revealed');
            });
            return;
        }

        paragraphs.forEach((p, index) => {
            const timerId = window.setTimeout(() => {
                p.classList.remove('letter-paragraph--pending');
                p.classList.add('letter-paragraph--revealed');
            }, 180 + index * 270);
            paragraphTimers.push(timerId);
        });
    }

    if (skipIntro) {
        if (sakuraStage) {
            sakuraStage.classList.add('sakura-stage--hidden');
        }
        revealLetter(true);
        
        // Transition music from Bloom to Risk It All when confession page becomes active
        if (window.MUSIC && window.MUSIC.transitionToRiskItAll) {
            window.MUSIC.transitionToRiskItAll();
        }
    }

    window.addEventListener('sakuraBloomComplete', () => {
        confessionStage.dataset.bloomCompleted = 'true';
    });

    window.addEventListener('sakuraRevealComplete', () => {
        revealLetter(false);
        const letterHeading = confessionStage.querySelector('.letter-title');
        if (letterHeading) {
            letterHeading.setAttribute('tabindex', '-1');
            letterHeading.focus({ preventScroll: true });
        }
    });

    window.addEventListener('sakuraReplayStart', () => {
        confessionStage.classList.add('confession-stage--hidden');
        confessionStage.classList.remove('confession-stage--visible');
        resetParagraphs();
    });

    if (replayBtn) {
        replayBtn.addEventListener('click', () => {
            if (typeof window.replaySakuraAnimation === 'function') {
                window.replaySakuraAnimation();
            }
        });
    }
}
