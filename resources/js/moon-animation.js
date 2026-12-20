/**
 * Project Luna — Moonlit Sky Backdrop & Landing Transition
 */

import { createStarfield, renderStarfield } from './starfield';

export function initMoonlitSky() {
    const canvas = document.querySelector('[data-moonlight-canvas]');
    if (!canvas) {
        return;
    }

    const ctx = canvas.getContext('2d');
    if (!ctx) {
        return;
    }

    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    let width = 0;
    let height = 0;
    let rafId = null;

    const stars = createStarfield(95);

    const petals = Array.from({ length: 16 }, () => ({
        x: Math.random(),
        y: Math.random(),
        vx: 0.00014 + Math.random() * 0.00016,
        vy: 0.00016 + Math.random() * 0.0002,
        size: 5 + Math.random() * 5,
        angle: Math.random() * Math.PI * 2,
        spin: (Math.random() - 0.5) * 0.015,
        alpha: 0.22 + Math.random() * 0.42,
        swayPhase: Math.random() * Math.PI * 2,
    }));

    function resize() {
        const dpr = Math.min(window.devicePixelRatio || 1, 2);
        width = window.innerWidth;
        height = window.innerHeight;
        canvas.width = Math.floor(width * dpr);
        canvas.height = Math.floor(height * dpr);
        ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
    }

    function drawFrame(sec, dt) {
        ctx.clearRect(0, 0, width, height);

        renderStarfield(ctx, stars, width, height, sec, reducedMotion);

        if (!reducedMotion) {
            for (const p of petals) {
                p.x += (p.vx + Math.sin(sec * 0.8 + p.swayPhase) * 0.00009) * dt;
                p.y += p.vy * dt;
                p.angle += p.spin * dt;

                if (p.y > 1.05) {
                    p.y = -0.05;
                    p.x = Math.random();
                }
                if (p.x > 1.05) {
                    p.x = -0.05;
                }

                ctx.save();
                ctx.translate(p.x * width, p.y * height);
                ctx.rotate(p.angle);
                ctx.globalAlpha = p.alpha;
                ctx.fillStyle = '#F3AFC9';
                ctx.beginPath();
                ctx.moveTo(0, 0);
                ctx.bezierCurveTo(-p.size * 0.65, -p.size * 0.45, -p.size * 0.5, -p.size * 1.1, 0, -p.size);
                ctx.bezierCurveTo(p.size * 0.5, -p.size * 1.1, p.size * 0.65, -p.size * 0.45, 0, 0);
                ctx.fill();
                ctx.restore();
            }
        }

        ctx.globalAlpha = 1;
    }

    resize();
    window.addEventListener('resize', resize);

    if (reducedMotion) {
        drawFrame(1, 0);
        return;
    }

    let last = performance.now();
    function tick(now) {
        const dt = Math.min((now - last) / 16.667, 3);
        last = now;
        drawFrame(now * 0.001, dt);
        rafId = window.requestAnimationFrame(tick);
    }

    rafId = window.requestAnimationFrame(tick);

    window.addEventListener('beforeunload', () => {
        if (rafId !== null) {
            window.cancelAnimationFrame(rafId);
        }
    });
}

export function initLandingTransition() {
    const toggleBtn = document.querySelector('[data-nav-toggle]');
    const drawer = document.querySelector('[data-nav-drawer]');

    if (toggleBtn && drawer) {
        toggleBtn.addEventListener('click', () => {
            const isOpen = !drawer.hasAttribute('hidden');
            if (isOpen) {
                drawer.setAttribute('hidden', '');
                toggleBtn.setAttribute('aria-expanded', 'false');
            } else {
                drawer.removeAttribute('hidden');
                toggleBtn.setAttribute('aria-expanded', 'true');
            }
        });
    }

    const beginBtn = document.querySelector('[data-begin-journey]');
    const heroContainer = document.querySelector('[data-landing-card]');
    if (!beginBtn || !heroContainer) {
        return;
    }

    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    beginBtn.addEventListener('click', (event) => {
        const targetHref = beginBtn.getAttribute('href');
        if (!targetHref || reducedMotion) {
            return;
        }

        event.preventDefault();
        heroContainer.classList.add('moonscape-hero-center--leaving');
        window.setTimeout(() => {
            window.location.href = targetHref;
        }, 420);
    });
}
