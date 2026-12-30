/**
 * EduHelp Scroll & Entrance Motion Controller
 * Observes .reveal elements and adds .is-visible once in viewport.
 * Automatically skips animation when prefers-reduced-motion is enabled.
 */
(function initMotion() {
  const targets = Array.from(
    document.querySelectorAll('.reveal, .lp-step-card, .lp-feature-card, .lp-stats-strip')
  );
  if (!targets.length) return;

  const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  if (prefersReduced || !('IntersectionObserver' in window)) {
    targets.forEach((el) => el.classList.add('is-visible'));
    return;
  }

  targets.forEach((el) => el.classList.add('reveal'));

  const observer = new IntersectionObserver(
    (entries) => {
      for (const entry of entries) {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-visible');
          observer.unobserve(entry.target);
        }
      }
    },
    { threshold: 0.12, rootMargin: '0px 0px -30px 0px' }
  );

  targets.forEach((el) => observer.observe(el));
})();
