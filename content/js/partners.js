/* Partners: apps connect to the accounting file as you scroll */
(() => {
  if (!window.gsap || matchMedia('(prefers-reduced-motion: reduce)').matches) return;
  const $ = s => gsap.utils.toArray(s), steps = $('.pf-step'), wide = matchMedia('(min-width: 900px)').matches;
  const lines = $('.pf-line'), dots = $('.pf-dot'), len = lines.map(l => l.getTotalLength());
  lines.forEach((l, i) => gsap.set(l, { strokeDasharray: len[i], strokeDashoffset: len[i] }));
  gsap.set('.pf-node', { xPercent: -50, yPercent: -50, x: 0, y: 0 });
  gsap.set('.pf-node:not(.hub)', { scale: .8, backgroundColor: '#6a4288' });
  gsap.set('.pf-node:not(.hub) > *', { opacity: .3 });
  steps.forEach((step, n) => {
    const at = { trigger: step, start: wide ? 'top 60%' : 'top 85%', end: wide ? 'top 10%' : 'top 58%', scrub: .5 };
    if (n) {
      const mine = l => +l.dataset.step === n, tl = gsap.timeline({ scrollTrigger: at });
      const node = $('.pf-node').filter(mine), line = lines.filter(mine);
      if (n < 4) tl.to(node, { scale: 1, backgroundColor: '#fff', duration: 1 }).to(node.map(x => x.firstElementChild), { opacity: 1, duration: 1 }, '<').to(line, { strokeDashoffset: 0, duration: 1.4, ease: 'none' });
      else tl.to(line, { strokeDashoffset: 0, duration: 1.4, ease: 'none' }).to(node, { scale: 1.1, backgroundColor: '#F5B301', duration: 1 }).to(node.map(x => x.firstElementChild), { opacity: 1, duration: 1 }, '<');
      tl.to(dots.filter(mine), { opacity: 1, duration: .2 });
      tl.to('.pf-node.hub', { scale: 1 + n * .03, duration: .4 }, '<');
    }
    if (wide) gsap.fromTo(step, { opacity: n ? .15 : 1 }, { opacity: 1, scrollTrigger: { trigger: step, start: 'top 60%', end: 'top 20%', scrub: true } });
  });
  dots.forEach((d, i) => { const p = { t: 0 }; gsap.to(p, { t: 1, duration: 2, delay: i * .3, repeat: -1, ease: 'none', onUpdate: () => { const q = lines[i].getPointAtLength(p.t * len[i]); d.setAttribute('cx', q.x); d.setAttribute('cy', q.y); } }); });
  gsap.from('.pf-row', { x: -30, autoAlpha: 0, duration: .6, stagger: .07, ease: 'power3.out', scrollTrigger: { trigger: '.pf-groups', start: 'top 80%', once: true }, clearProps: 'transform,opacity,visibility' });
  const strip = document.querySelector('.pf-strip');
  gsap.fromTo(strip, { x: () => innerWidth * .15 }, { x: () => Math.min(0, innerWidth - strip.scrollWidth - 16), ease: 'none', scrollTrigger: { trigger: strip, start: 'top bottom', end: wide ? 'bottom 25%' : 'bottom top', scrub: .5, invalidateOnRefresh: true } });
})();
