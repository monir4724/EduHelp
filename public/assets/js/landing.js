/**
 * EduHelp Landing Page — Lightweight Interactive 3D Hero Parallax
 * Respects prefers-reduced-motion and automatically disables tilt on touch/small screens.
 */

const scene = document.getElementById('hero-scene-3d');
const wrap = scene?.closest('.scene-3d-wrap');
const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
const canHover = window.matchMedia('(hover: hover) and (pointer: fine)').matches;

if (scene && wrap && !prefersReduced && canHover) {
  let rafId = null;
  let targetX = 0;
  let targetY = 0;

  function applyTransform() {
    scene.style.transform = `rotateX(${targetY.toFixed(2)}deg) rotateY(${targetX.toFixed(2)}deg)`;
    rafId = null;
  }

  wrap.addEventListener('pointermove', (e) => {
    const rect = wrap.getBoundingClientRect();
    const nx = (e.clientX - rect.left) / rect.width - 0.5;
    const ny = (e.clientY - rect.top) / rect.height - 0.5;
    targetX = nx * 12;
    targetY = ny * -10;
    if (!rafId) rafId = window.requestAnimationFrame(applyTransform);
  });

  wrap.addEventListener('pointerleave', () => {
    targetX = 0;
    targetY = 0;
    if (!rafId) rafId = window.requestAnimationFrame(applyTransform);
  });
}
