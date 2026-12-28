/* GSAP motion for the inner pages. Nothing is hidden by CSS, so without GSAP the page simply shows. */
(() => {
  if (!window.gsap || matchMedia('(prefers-reduced-motion: reduce)').matches) return;
  gsap.registerPlugin(ScrollTrigger);
  gsap.config({ nullTargetWarn: false });
  const $ = (s, root = document) => [...root.querySelectorAll(s)];
  const one = s => document.querySelector(s);
  const fine = matchMedia('(hover: hover)').matches;
  const header = one('#nav');

  /* Scroll progress bar */
  const progress = document.body.appendChild(document.createElement('div'));
  progress.className = 'scroll-progress';
  gsap.fromTo(progress, { scaleX: 0 }, { scaleX: 1, ease: 'none', scrollTrigger: { start: 0, end: 'max', scrub: .2 } });

  /* Header: slides away on scroll down, returns on scroll up */
  ScrollTrigger.create({ start: 0, end: 'max', onUpdate: s => {
    const hide = s.direction === 1 && s.scroll() > 200 && !header.classList.contains('is-open') && !header.matches(':focus-within, :hover');
    gsap.to(header, { yPercent: hide ? -100 : 0, duration: .3, ease: 'power2.out', overwrite: true });
  } });

  /* Hero: headline words rise, the rest follows */
  const h1 = one('.s-hero h1, .cc-hero h1');
  if (h1) {
    const words = h1.textContent.trim().split(/\s+/);
    h1.setAttribute('aria-label', words.join(' '));
    h1.innerHTML = words.map(w => '<span class="word" aria-hidden="true"><span></span></span>').join(' ');
    $('.word > span', h1).forEach((el, i) => { el.textContent = words[i]; });
    gsap.from($('.word > span', h1), { yPercent: 115, duration: .8, ease: 'power4.out', stagger: .06 });
  }
  gsap.from('.s-hero .s-crumbs, .s-hero .lead, .s-hero .s-filter, .s-hero .btn, .cc-hero .s-crumbs, .cc-hero p', { y: 20, autoAlpha: 0, duration: .7, delay: .3, stagger: .1, clearProps: 'all' });

  /* Hero circles: parallax on scroll and with the mouse */
  const hero = one('.s-hero');
  $('.blob').forEach((blob, i) => {
    const depth = i ? .6 : 1;
    gsap.to(blob, { yPercent: 45 * depth, ease: 'none', scrollTrigger: { trigger: hero, start: 'top top', end: 'bottom top', scrub: true } });
    if (!fine) return;
    const x = gsap.quickTo(blob, 'x', { duration: .9, ease: 'power3' });
    hero.addEventListener('mousemove', e => x((e.clientX / innerWidth - .5) * -60 * depth));
  });

  /* Blocks rise as they arrive, groups one after another */
  const rise = (selector, from) => {
    const els = $(selector);
    if (!els.length) return;
    gsap.set(els, from);
    ScrollTrigger.batch(els, { start: 'top 90%', once: true, onEnter: batch => gsap.to(batch, {
      x: 0, y: 0, scale: 1, autoAlpha: 1, duration: .8, ease: 'power3.out', stagger: .1, overwrite: true,
      onStart: () => batch.forEach(el => { el.style.transition = 'none'; }),
      onComplete: () => gsap.set(batch, { clearProps: 'transform,opacity,visibility,transition' })
    }) });
  };
  rise('.s-card, .s-quote, .facts > div', { y: 60, autoAlpha: 0 });
  rise('.s-person', { x: -40, autoAlpha: 0 });
  rise('.split > .reveal, .prose.reveal, .aside aside .box', { y: 40, autoAlpha: 0 });
  rise('.logos img, .chips li', { scale: .6, autoAlpha: 0 });
  rise('.s-band .wrap > *, .s-sec h2.center', { y: 30, autoAlpha: 0 });

  /* Pictures: open from a cropped frame, then drift inside it */
  $('img.cover').forEach(img => {
    gsap.fromTo(img, { clipPath: 'inset(18% 12% 18% 12% round 28px)' }, { clipPath: 'inset(0% 0% 0% 0% round 20px)', ease: 'none', scrollTrigger: { trigger: img, start: 'top 95%', end: 'top 50%', scrub: .5 } });
    gsap.fromTo(img, { objectPosition: '50% 20%' }, { objectPosition: '50% 80%', ease: 'none', scrollTrigger: { trigger: img, start: 'top bottom', end: 'bottom top', scrub: true } });
  });

  /* Buttons lean toward the pointer */
  if (fine) $('.btn').forEach(b => {
    const x = gsap.quickTo(b, 'x', { duration: .4, ease: 'power3' }), y = gsap.quickTo(b, 'y', { duration: .4, ease: 'power3' });
    b.addEventListener('mousemove', e => { const r = b.getBoundingClientRect(); x((e.clientX - r.left - r.width / 2) * .25); y((e.clientY - r.top - r.height / 2) * .35); });
    b.addEventListener('mouseleave', () => { x(0); y(0); });
  });

  /* Clarity Check: answers cascade in, the route stop pops, the score counts up */
  const card = one('.cc-card');
  if (card) {
    gsap.from(card, { y: 70, autoAlpha: 0, duration: .9, ease: 'power3.out', delay: .25, clearProps: 'all' });
    const watch = (el, attribute, fn) => new MutationObserver(() => fn(el)).observe(el, { attributes: true, attributeFilter: [attribute] });
    $('.cc-step').forEach(step => watch(step, 'hidden', s => {
      if (!s.hidden) gsap.fromTo($('.cc-opt, .cc-fields label', s), { y: 24, autoAlpha: 0 }, { y: 0, autoAlpha: 1, duration: .4, stagger: .06, clearProps: 'all', overwrite: true });
    }));
    watch(one('.cc-result'), 'hidden', result => {
      if (result.hidden) return;
      const dial = result.querySelector('.cc-dial'), number = dial.querySelector('b');
      const score = Number(number.textContent), count = { v: 0 };
      const paint = () => { dial.style.setProperty('--score', count.v); number.textContent = Math.round(count.v); };
      paint();
      gsap.to(count, { v: score, duration: 1.4, ease: 'power2.out', onUpdate: paint });
      gsap.from($('.cc-areas li', result), { x: -30, autoAlpha: 0, delay: .5, stagger: .15, clearProps: 'all' });
    });
  }

  /* Services: each folder settles back as the next one slides over it */
  const files = $('.sv-file');
  files.forEach((file, i) => {
    gsap.from(file.querySelector('figure img'), { scale: 1.25, ease: 'none', scrollTrigger: { trigger: file, start: 'top bottom', end: 'top 30%', scrub: true } });
    gsap.from(file.querySelectorAll('.sv-ticks li'), { x: -30, autoAlpha: 0, stagger: .1, duration: .5, scrollTrigger: { trigger: file, start: 'top 65%', once: true } });
    const nextFile = files[i + 1];
    if (nextFile && matchMedia('(min-width: 900px) and (min-height: 740px)').matches)
      gsap.to(file.querySelector('.sv-sheet'), { scale: .97, transformOrigin: '50% 0', ease: 'none', scrollTrigger: { trigger: nextFile, start: 'top 65%', end: 'top 15%', scrub: true } });
  });
  gsap.from('.sv-jump a', { y: 30, autoAlpha: 0, stagger: .1, duration: .6, delay: .5, clearProps: 'all' });

  /* Filtering moves cards, so measure the triggers again */
  $('[data-filter]').forEach(input => input.addEventListener('input', () => ScrollTrigger.refresh()));
  addEventListener('load', () => ScrollTrigger.refresh());
})();
