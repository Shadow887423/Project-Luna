/**
 * Shared Moonlit Starfield Generator & Twinkle Renderer
 */

const STAR_TINTS = ['#E8D9F0', '#F9EAF1', '#FFE685'];

/**
 * Create an array of twinkling stars distributed across the upper sky.
 */
export function createStarfield(count = 92) {
    return Array.from({ length: count }, (_, idx) => {
        let tint = STAR_TINTS[0];
        if (idx % 7 === 0) {
            tint = STAR_TINTS[2];
        } else if (idx % 3 === 0) {
            tint = STAR_TINTS[1];
        }

        return {
            x: Math.random(),
            y: Math.random() * 0.85,
            radius: 0.65 + Math.random() * 1.6,
            baseAlpha: 0.35 + Math.random() * 0.6,
            speed: 1.4 + Math.random() * 2.6,
            phase: Math.random() * Math.PI * 2,
            sparkle: idx % 5 === 0,
            tint,
        };
    });
}

/**
 * Render twinkling stars with organic scintillation and cross-flare glints at peak brightness.
 */
export function renderStarfield(ctx, stars, width, height, elapsedSec, reducedMotion = false) {
    for (const star of stars) {
        const wave = reducedMotion
            ? 0.85
            : (0.12 + 0.88 * Math.pow(0.5 + 0.5 * Math.sin(elapsedSec * star.speed + star.phase), 2.2));
        const sx = star.x * width;
        const sy = star.y * height;

        if (!reducedMotion && (star.sparkle || star.radius > 1.55) && wave > 0.65) {
            const flare = (wave - 0.65) / 0.35;
            const glowRadius = star.radius * (3.2 + flare * 2.2);
            const grad = ctx.createRadialGradient(sx, sy, 0, sx, sy, glowRadius);
            grad.addColorStop(0, `rgba(249, 234, 241, ${0.55 * flare})`);
            grad.addColorStop(1, 'rgba(249, 234, 241, 0)');

            ctx.globalAlpha = 1;
            ctx.fillStyle = grad;
            ctx.beginPath();
            ctx.arc(sx, sy, glowRadius, 0, Math.PI * 2);
            ctx.fill();

            if (star.sparkle) {
                const arm = star.radius * (2.6 + flare * 2.4);
                ctx.globalAlpha = 0.72 * flare;
                ctx.strokeStyle = star.tint;
                ctx.lineWidth = 0.85;
                ctx.beginPath();
                ctx.moveTo(sx - arm, sy);
                ctx.lineTo(sx + arm, sy);
                ctx.moveTo(sx, sy - arm);
                ctx.lineTo(sx, sy + arm);
                ctx.stroke();
            }
        }

        ctx.globalAlpha = star.baseAlpha * wave;
        ctx.fillStyle = star.tint;
        ctx.beginPath();
        ctx.arc(sx, sy, star.radius * (0.8 + 0.35 * wave), 0, Math.PI * 2);
        ctx.fill();
    }
}
