/**
 * Project Luna — Sakura Blooming Animation Module
 *
 * Self-contained controller for the 5-phase moonlit sakura growth sequence,
 * ambient fireflies/stars/hearts, petal convergence transition, and replay support.
 */

import { createStarfield, renderStarfield } from './starfield';

const PHASE_CAPTIONS = {
    sprout: 'A quiet sprout beneath the moonlight...',
    branches: 'Feelings taking root, reaching gently outward...',
    bloom: 'Under silver sky, every blossom finds its voice.',
    settled: 'Some things bloom quietly when the time feels right.',
    gathering: 'Carrying these petals to you...',
};

const FULL_BLOSSOM_SVG_POINTS = [
    { x: 395, y: 192 },
    { x: 334, y: 156 },
    { x: 468, y: 154 },
    { x: 238, y: 234 },
    { x: 180, y: 282 },
    { x: 544, y: 224 },
    { x: 606, y: 282 },
    { x: 448, y: 234 },
];

class SakuraBloomExperience {
    constructor(stageElement) {
        this.stage = stageElement;
        this.canvas = stageElement.querySelector('[data-sakura-canvas]');
        this.ctx = this.canvas ? this.canvas.getContext('2d') : null;
        this.captionEl = stageElement.querySelector('[data-sakura-caption]');
        this.convergenceEl = stageElement.querySelector('[data-sakura-convergence]');
        this.svgEl = stageElement.querySelector('.sakura-svg');
        this.replayBtn = stageElement.querySelector('[data-sakura-replay]');
        this.skipBtn = stageElement.querySelector('[data-sakura-skip]');

        this.reducedMotionQuery = window.matchMedia('(prefers-reduced-motion: reduce)');
        this.timers = [];
        this.rafId = null;
        this.running = false;
        this.converging = false;
        this.hasCompletedBloom = false;
        this.hasCompletedReveal = false;
        this.lastFrameTime = 0;

        this.stars = [];
        this.fireflies = [];
        this.ambientParticles = [];
        this.detachedPetals = [];

        this.boundResize = () => this.resizeCanvas();
        this.boundReplayClick = () => this.replay();
        this.boundSkipClick = () => this.finishImmediately();

        this.init();
    }

    init() {
        this.resizeCanvas();
        this.seedAmbientEntities();

        window.addEventListener('resize', this.boundResize);

        if (this.replayBtn) {
            this.replayBtn.addEventListener('click', this.boundReplayClick);
        }

        if (this.skipBtn) {
            this.skipBtn.addEventListener('click', this.boundSkipClick);
        }

        window.replaySakuraAnimation = () => this.replay();

        if (this.stage.dataset.autoStart !== 'false') {
            this.start(false);
        }
    }

    destroy() {
        this.clearTimers();
        this.stopCanvasLoop();
        window.removeEventListener('resize', this.boundResize);
        if (this.replayBtn) {
            this.replayBtn.removeEventListener('click', this.boundReplayClick);
        }
        if (this.skipBtn) {
            this.skipBtn.removeEventListener('click', this.boundSkipClick);
        }
    }

    clearTimers() {
        this.timers.forEach((id) => window.clearTimeout(id));
        this.timers = [];
    }

    schedule(callback, delayMs) {
        const id = window.setTimeout(callback, delayMs);
        this.timers.push(id);
        return id;
    }

    resizeCanvas() {
        if (!this.canvas || !this.ctx) {
            return;
        }
        const dpr = Math.min(window.devicePixelRatio || 1, 2);
        const width = this.stage.clientWidth || window.innerWidth;
        const height = this.stage.clientHeight || window.innerHeight;
        this.width = width;
        this.height = height;
        this.canvas.width = Math.floor(width * dpr);
        this.canvas.height = Math.floor(height * dpr);
        this.ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
    }

    seedAmbientEntities() {
        // 92 twinkling stars (requirement: ~60-100)
        this.stars = createStarfield(92);

        // 16 glowing firefly particles (requirement: ~12-20)
        this.fireflies = Array.from({ length: 16 }, () => ({
            x: Math.random(),
            y: 0.18 + Math.random() * 0.72,
            vx: (Math.random() - 0.5) * 0.00018,
            vy: (Math.random() - 0.5) * 0.00016,
            radius: 1.8 + Math.random() * 2.2,
            phase: Math.random() * Math.PI * 2,
            pulseSpeed: 1.1 + Math.random() * 1.4,
        }));

        // 20 floating hearts & soft drifting sakura petal motes (requirement: ~15-25)
        this.ambientParticles = Array.from({ length: 20 }, (_, idx) => ({
            kind: idx % 3 === 0 ? 'heart' : 'petal',
            x: Math.random(),
            y: Math.random(),
            vx: (Math.random() - 0.35) * 0.00022,
            vy: -0.00008 - Math.random() * 0.00016,
            size: 4 + Math.random() * 5.5,
            alpha: 0.2 + Math.random() * 0.45,
            angle: Math.random() * Math.PI * 2,
            spin: (Math.random() - 0.5) * 0.015,
            swayPhase: Math.random() * Math.PI * 2,
        }));
    }

    setCaption(text) {
        if (this.captionEl && text) {
            this.captionEl.textContent = text;
        }
    }

    setPhase(phase) {
        this.stage.dataset.phase = phase;
        if (PHASE_CAPTIONS[phase]) {
            this.setCaption(PHASE_CAPTIONS[phase]);
        }
    }

    dispatchStageEvent(eventName, detail = {}) {
        const event = new CustomEvent(eventName, {
            bubbles: true,
            detail: { timestamp: Date.now(), ...detail },
        });
        this.stage.dispatchEvent(event);
        window.dispatchEvent(new CustomEvent(eventName, { detail: event.detail }));
    }

    start(replayed = false) {
        this.clearTimers();
        this.stopCanvasLoop();

        this.running = true;
        this.converging = false;
        this.detachedPetals = [];
        this.hasCompletedBloom = false;
        this.hasCompletedReveal = false;

        this.stage.classList.remove(
            'sakura-stage--hidden',
            'sakura-stage--fading-out',
            'sakura-stage--grown',
            'sakura-stage--settled'
        );

        if (this.convergenceEl) {
            this.convergenceEl.classList.remove(
                'sakura-convergence-glow--gathering',
                'sakura-convergence-glow--expanding'
            );
        }

        this.resizeCanvas();

        if (this.reducedMotionQuery.matches) {
            this.handleReducedMotionFlow(replayed);
            return;
        }

        this.setPhase('sprout');
        this.startCanvasLoop();

        // Trigger CSS growth sequence cleanly on next animation frame after reset
        window.requestAnimationFrame(() => {
            window.requestAnimationFrame(() => {
                if (!this.running) {
                    return;
                }
                this.stage.classList.add('sakura-stage--grown');
            });
        });

        // Phase 2: Branch development
        this.schedule(() => this.setPhase('branches'), 1350);

        // Phase 3 & 4: Sakura blossoms & foliage
        this.schedule(() => this.setPhase('bloom'), 3100);

        // Phase 5: Settling + subtle sway
        this.schedule(() => {
            this.stage.classList.add('sakura-stage--settled');
            this.setPhase('settled');
        }, 7250);

        // Dispatch sakuraBloomComplete once blossoms settle
        this.schedule(() => {
            this.hasCompletedBloom = true;
            this.dispatchStageEvent('sakuraBloomComplete', { replayed });
            this.beginConfessionTransition(replayed);
        }, 7900);
    }

    handleReducedMotionFlow(replayed) {
        this.stage.classList.add('sakura-stage--grown', 'sakura-stage--settled');
        this.setPhase('settled');
        this.drawStaticFrame();

        this.hasCompletedBloom = true;
        this.dispatchStageEvent('sakuraBloomComplete', { replayed, reducedMotion: true });

        // Give the visitor a brief calm glimpse of the bloomed tree, then reveal letter smoothly
        this.schedule(() => {
            this.completeReveal(replayed, true);
        }, replayed ? 1800 : 1200);
    }

    beginConfessionTransition(replayed) {
        if (!this.running) {
            return;
        }

        this.setPhase('gathering');
        this.converging = true;
        this.spawnConvergingPetals();

        this.schedule(() => {
            if (this.convergenceEl) {
                this.convergenceEl.classList.add('sakura-convergence-glow--gathering');
            }
        }, 850);

        this.schedule(() => {
            if (this.convergenceEl) {
                this.convergenceEl.classList.add('sakura-convergence-glow--expanding');
            }
            this.stage.classList.add('sakura-stage--fading-out');
        }, 1750);

        this.schedule(() => {
            this.completeReveal(replayed, false);
        }, 2650);
    }

    completeReveal(replayed, reducedMotion = false) {
        if (this.hasCompletedReveal) {
            return;
        }

        this.hasCompletedReveal = true;
        this.running = false;
        this.stopCanvasLoop();
        this.stage.classList.add('sakura-stage--hidden');
        this.stage.classList.remove('sakura-stage--fading-out');

        if (!this.hasCompletedBloom) {
            this.hasCompletedBloom = true;
            this.dispatchStageEvent('sakuraBloomComplete', { replayed, reducedMotion, skipped: true });
        }

        this.dispatchStageEvent('sakuraRevealComplete', { replayed, reducedMotion });
    }

    finishImmediately() {
        this.clearTimers();
        this.completeReveal(false, this.reducedMotionQuery.matches);
    }

    replay() {
        this.clearTimers();
        this.stopCanvasLoop();

        this.stage.classList.remove('sakura-stage--hidden', 'sakura-stage--fading-out', 'sakura-stage--grown', 'sakura-stage--settled');
        if (this.convergenceEl) {
            this.convergenceEl.classList.remove('sakura-convergence-glow--gathering', 'sakura-convergence-glow--expanding');
        }

        // Force layout reflow so CSS stroke-dashoffset and blossom transitions restart cleanly
        void this.stage.offsetWidth;

        this.dispatchStageEvent('sakuraReplayStart');
        window.scrollTo({ top: 0, behavior: this.reducedMotionQuery.matches ? 'auto' : 'smooth' });
        this.start(true);
    }

    spawnConvergingPetals() {
        const rect = this.svgEl ? this.svgEl.getBoundingClientRect() : null;
        const stageRect = this.stage.getBoundingClientRect();
        const targetX = (this.width || window.innerWidth) * 0.5;
        const targetY = (this.height || window.innerHeight) * 0.46;

        this.detachedPetals = [];

        FULL_BLOSSOM_SVG_POINTS.forEach((pt, bIdx) => {
            const originX = rect
                ? (rect.left - stageRect.left) + (pt.x / 800) * rect.width
                : (this.width || 800) * (0.25 + bIdx * 0.12);
            const originY = rect
                ? (rect.top - stageRect.top) + (pt.y / 680) * rect.height
                : (this.height || 680) * 0.4;

            for (let i = 0; i < 3; i++) {
                this.detachedPetals.push({
                    startX: originX + (Math.random() - 0.5) * 26,
                    startY: originY + (Math.random() - 0.5) * 26,
                    x: originX,
                    y: originY,
                    targetX: targetX + (Math.random() - 0.5) * 22,
                    targetY: targetY + (Math.random() - 0.5) * 22,
                    progress: -i * 0.08,
                    speed: 0.009 + Math.random() * 0.005,
                    arcOffset: (Math.random() - 0.5) * 140,
                    size: 7 + Math.random() * 5,
                    angle: Math.random() * Math.PI * 2,
                    spin: (Math.random() - 0.5) * 0.09,
                });
            }
        });
    }

    startCanvasLoop() {
        if (!this.ctx) {
            return;
        }
        this.lastFrameTime = performance.now();
        const tick = (now) => {
            if (!this.running) {
                return;
            }
            const dt = Math.min((now - this.lastFrameTime) / 16.667, 3);
            this.lastFrameTime = now;
            this.renderFrame(now * 0.001, dt);
            this.rafId = window.requestAnimationFrame(tick);
        };
        this.rafId = window.requestAnimationFrame(tick);
    }

    stopCanvasLoop() {
        if (this.rafId !== null) {
            window.cancelAnimationFrame(this.rafId);
            this.rafId = null;
        }
    }

    drawStaticFrame() {
        if (!this.ctx) {
            return;
        }
        this.renderFrame(1.2, 0);
    }

    renderFrame(elapsedSec, dt) {
        const ctx = this.ctx;
        const w = this.width || window.innerWidth;
        const h = this.height || window.innerHeight;
        ctx.clearRect(0, 0, w, h);

        // 1. Twinkling stars
        renderStarfield(ctx, this.stars, w, h, elapsedSec, this.reducedMotionQuery.matches);

        // 2. Glowing yellow fireflies (#FFE066)
        for (const fly of this.fireflies) {
            fly.x += fly.vx * dt;
            fly.y += fly.vy * dt + Math.sin(elapsedSec * 0.9 + fly.phase) * 0.00005 * dt;
            if (fly.x < 0.03) fly.x = 0.97;
            if (fly.x > 0.97) fly.x = 0.03;
            if (fly.y < 0.1) fly.y = 0.88;
            if (fly.y > 0.92) fly.y = 0.12;

            const px = fly.x * w;
            const py = fly.y * h;
            const glow = 0.35 + 0.65 * (0.5 + 0.5 * Math.sin(elapsedSec * fly.pulseSpeed + fly.phase));

            const grad = ctx.createRadialGradient(px, py, 0, px, py, fly.radius * 4.5);
            grad.addColorStop(0, `rgba(255, 224, 102, ${0.9 * glow})`);
            grad.addColorStop(0.45, `rgba(255, 224, 102, ${0.32 * glow})`);
            grad.addColorStop(1, 'rgba(255, 224, 102, 0)');

            ctx.globalAlpha = 1;
            ctx.fillStyle = grad;
            ctx.beginPath();
            ctx.arc(px, py, fly.radius * 4.5, 0, Math.PI * 2);
            ctx.fill();
        }

        // 3. Floating hearts & soft sakura petals
        for (const p of this.ambientParticles) {
            p.x += (p.vx + Math.sin(elapsedSec * 0.7 + p.swayPhase) * 0.00008) * dt;
            p.y += p.vy * dt;
            p.angle += p.spin * dt;

            if (p.y < -0.05) {
                p.y = 1.05;
                p.x = Math.random();
            }
            if (p.x < -0.05) p.x = 1.05;
            if (p.x > 1.05) p.x = -0.05;

            const px = p.x * w;
            const py = p.y * h;
            const edgeFade = Math.min(1, Math.min(p.y / 0.15, (1.02 - p.y) / 0.15));

            ctx.save();
            ctx.translate(px, py);
            ctx.rotate(p.angle);
            ctx.globalAlpha = p.alpha * Math.max(0.15, edgeFade);

            if (p.kind === 'heart') {
                this.drawSoftHeart(ctx, p.size);
            } else {
                this.drawSoftPetal(ctx, p.size);
            }
            ctx.restore();
        }

        // 4. Detached converging petals during confession transition
        if (this.converging && this.detachedPetals.length > 0) {
            for (const dp of this.detachedPetals) {
                dp.progress = Math.min(1, dp.progress + dp.speed * dt);
                if (dp.progress <= 0) {
                    continue;
                }
                const t = dp.progress;
                const eased = 1 - Math.pow(1 - t, 3);
                const midX = (dp.startX + dp.targetX) * 0.5 + dp.arcOffset;
                const midY = (dp.startY + dp.targetY) * 0.5 - 60;

                dp.x = (1 - eased) * (1 - eased) * dp.startX + 2 * (1 - eased) * eased * midX + eased * eased * dp.targetX;
                dp.y = (1 - eased) * (1 - eased) * dp.startY + 2 * (1 - eased) * eased * midY + eased * eased * dp.targetY;
                dp.angle += dp.spin * dt;

                ctx.save();
                ctx.translate(dp.x, dp.y);
                ctx.rotate(dp.angle);
                ctx.globalAlpha = t > 0.85 ? (1 - t) * 5.5 : 0.92;
                this.drawSoftPetal(ctx, dp.size, '#F9C9D1');
                ctx.restore();
            }
        }

        ctx.globalAlpha = 1;
    }

    drawSoftPetal(ctx, size, fill = '#F6B8C4') {
        ctx.fillStyle = fill;
        ctx.beginPath();
        ctx.moveTo(0, 0);
        ctx.bezierCurveTo(-size * 0.7, -size * 0.45, -size * 0.55, -size * 1.15, 0, -size * 1.05);
        ctx.bezierCurveTo(size * 0.55, -size * 1.15, size * 0.7, -size * 0.45, 0, 0);
        ctx.fill();
    }

    drawSoftHeart(ctx, size) {
        const s = size * 0.65;
        ctx.fillStyle = '#F3AFC9';
        ctx.beginPath();
        ctx.moveTo(0, s * 0.4);
        ctx.bezierCurveTo(-s * 1.1, -s * 0.35, -s * 0.55, -s * 1.35, 0, -s * 0.55);
        ctx.bezierCurveTo(s * 0.55, -s * 1.35, s * 1.1, -s * 0.35, 0, s * 0.4);
        ctx.fill();
    }
}

document.addEventListener('DOMContentLoaded', () => {
    const stage = document.querySelector('[data-sakura-stage]');
    if (stage) {
        new SakuraBloomExperience(stage);
    }
});
