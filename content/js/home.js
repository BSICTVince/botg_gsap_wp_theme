/* Homepage motion. Every section is optional: it is animated only when it is on the page. */
(() => {
  const nav = document.getElementById('nav');
  addEventListener('scroll', () => nav.classList.toggle('is-scrolled', scrollY > 10), { passive: true });
  const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;
  document.querySelectorAll('main a[href^="#"]').forEach(a => a.addEventListener('click', e => {
    const id = a.getAttribute('href').slice(1), t = id && document.getElementById(id);
    if (!t) return;
    e.preventDefault(); scrollTo({ top: t.getBoundingClientRect().top + scrollY - 64, behavior: reduce ? 'auto' : 'smooth' });
  }));
  if (!window.gsap || reduce) return;
  gsap.registerPlugin(ScrollTrigger);
  gsap.config({ nullTargetWarn: false });
  const one = s => document.querySelector(s);
  const split = el => { const words = el.textContent.trim().split(/\s+/); el.setAttribute('aria-label', words.join(' ')); el.textContent = '';
    words.forEach(w => { const o = document.createElement('span'), n = document.createElement('span'); o.className = 'word'; o.setAttribute('aria-hidden', 'true'); n.textContent = w; o.append(n); el.append(o, ' '); }); };

  ScrollTrigger.create({ start: 0, end: 'max', onUpdate: s => {
    const hide = s.direction === 1 && s.scroll() > 200 && !nav.classList.contains('is-open') && !nav.matches(':focus-within, :hover');
    gsap.to(nav, { yPercent: hide ? -100 : 0, duration: .3, ease: 'power2.out', overwrite: true });
  } });
  gsap.to('#progress', { scaleX: 1, ease: 'none', scrollTrigger: { start: 0, end: 'max', scrub: .2 } });

  const scene = one('#top');
  if (scene) {
    split(one('#hero-title'));
  gsap.from('#hero-title .word > span', { yPercent: 115, duration: .9, ease: 'power4.out', stagger: .05 });
  gsap.from('.hero-fade', { y: 24, opacity: 0, duration: .8, ease: 'power2.out', stagger: .12, delay: .5 });

  /* Hero scene: the photo opens up, the coins pop in, then they float */
  gsap.timeline({ delay: .3 })
    .from('.hero-photo', { clipPath: 'inset(20% 20% 20% 20% round 24px)', scale: 1.1, duration: 1.2, ease: 'power3.out' })
    .from('.coin', { scale: 0, duration: .5, ease: 'back.out(2)', stagger: .15 }, '-=.4');
  gsap.utils.toArray('.float').forEach((el, i) => gsap.to(el, { y: '+=' + (8 + (i % 3) * 4), rotation: (i % 2 ? 2 : -2), duration: 2 + (i % 3) * .5, ease: 'sine.inOut', yoyo: true, repeat: -1, delay: 1.5 + i * .1 }));

  /* Hero parallax: mouse (desktop) and scroll */
  const layers = gsap.utils.toArray('#top .layer');
  const movers = layers.map(l => ({ x: gsap.quickTo(l, 'x', { duration: .8, ease: 'power3' }), y: gsap.quickTo(l, 'y', { duration: .8, ease: 'power3' }), d: parseFloat(l.dataset.depth) }));
  scene.addEventListener('mousemove', e => { const r = scene.getBoundingClientRect(); const nx = (e.clientX - r.left) / r.width - .5, ny = (e.clientY - r.top) / r.height - .5; movers.forEach(m => { m.x(-nx * 40 * m.d); m.y(-ny * 30 * m.d); }); });
  gsap.to('#scene', { yPercent: -8, ease: 'none', scrollTrigger: { trigger: '#top', start: 'top top', end: 'bottom top', scrub: true } });
  }

  /* Text strip and logos: run sideways, faster while scrolling */
  const strips = gsap.utils.toArray('.marquee').map(el => gsap.to(el, { x: () => -(el.scrollWidth / 2 + 24), duration: 30, ease: 'none', repeat: -1 }));
  if (strips.length) ScrollTrigger.create({ onUpdate: s => gsap.to(strips, { timeScale: 1 + Math.min(Math.abs(s.getVelocity()) / 1500, 3), duration: .2, overwrite: true }) });

  /* Services: a sideways story on larger screens. Phones and reduced motion keep the plain grid. */
  if (one('[data-deck] .card') && matchMedia('(min-width: 900px) and (min-height: 600px)').matches) {
    const section = one('[data-deck]');
    const all = section.firstElementChild;
    const cards = gsap.utils.toArray('#cards .card');
    const track = document.createElement('div');
    track.className = 'deck-track';
    cards.forEach((card, i) => {
      const title = card.querySelector('h3').textContent;
      const img = card.querySelector('img');
      const slide = track.appendChild(document.createElement('article'));
      slide.className = 'deck-slide';
      slide.innerHTML = '<div><small>What we do &middot; 0' + (i + 1) + ' of 0' + cards.length + '</small><h3></h3><p></p><a class="btn magnetic inline-block rounded-full bg-magenta text-white font-semibold px-7 py-3.5">Read more</a></div><img alt="">';
      const more = slide.querySelector('a');
      if (card.dataset.link) more.href = card.dataset.link; else more.remove();
      slide.querySelector('h3').textContent = title;
      slide.querySelector('p').textContent = card.querySelector('p').textContent;
      if (img) { slide.querySelector('img').src = img.currentSrc || img.src; } else slide.querySelector('img').remove();
      card.querySelector('.clip')?.classList.remove('clip');
      card.classList.remove('reveal');
    });
    all.querySelectorAll('.reveal').forEach(el => el.classList.remove('reveal'));
    all.classList.add('deck-all');
    section.classList.add('deck');
    section.insertBefore(track, all);
    const dots = section.appendChild(document.createElement('div'));
    dots.className = 'deck-dots';
    dots.setAttribute('aria-hidden', 'true');
    dots.innerHTML = '<i class="on"></i>' + '<i></i>'.repeat(cards.length - 1);
    const deck = gsap.timeline({ scrollTrigger: { trigger: section, start: 'top top', end: '+=4200', pin: true, scrub: .6 },
      onUpdate: () => { const at = Math.round(-gsap.getProperty(track, 'xPercent') / (100 / cards.length)); [...dots.children].forEach((d, i) => d.classList.toggle('on', i === at)); } });
    for (let i = 1; i < cards.length; i++) deck.to({}, { duration: .6 }).to(track, { xPercent: -i * 100 / cards.length, duration: 1, ease: 'power2.inOut' });
    deck.to({}, { duration: .6 })
      .to([track, dots], { autoAlpha: 0, xPercent: '-=4', duration: .5 })
      .to(all, { autoAlpha: 1, duration: .5 })
      .from(cards, { y: 80, autoAlpha: 0, duration: .5, stagger: .12 }, '<')
      .to({}, { duration: 1.4 });
  }

  /* Pictures open from a cropped frame and drift inside it */
  gsap.utils.toArray('.clip').forEach(c => {
    gsap.fromTo(c, { clipPath: 'inset(22% 14% 22% 14% round 28px)' }, { clipPath: 'inset(0% 0% 0% 0% round 20px)', ease: 'none', scrollTrigger: { trigger: c, start: 'top 95%', end: 'top 45%', scrub: .5 } });
    const inner = c.querySelector('.inner');
    if (inner) gsap.fromTo(inner, { yPercent: -8, scale: 1.2 }, { yPercent: 8, scale: 1, ease: 'none', scrollTrigger: { trigger: c, start: 'top bottom', end: 'bottom top', scrub: true } });
  });

  /* Text reveals */
  gsap.utils.toArray('.reveal').forEach(el => gsap.from(el, { y: 40, opacity: 0, duration: .8, ease: 'power2.out', scrollTrigger: { trigger: el, start: 'top 88%', toggleActions: 'play none none reverse' } }));
  gsap.utils.toArray('.reveal-lines').forEach(el => { split(el); gsap.from(el.querySelectorAll('.word > span'), { yPercent: 115, duration: .7, ease: 'power3.out', stagger: .03, scrollTrigger: { trigger: el, start: 'top 85%', toggleActions: 'play none none reverse' } }); });


  if (one('#cards') && !one('.deck')) gsap.from('#cards .card', { y: 60, opacity: 0, duration: .8, stagger: .1, ease: 'power3.out', scrollTrigger: { trigger: '#cards', start: 'top 80%' } });
  gsap.utils.toArray('.stories').forEach(el => gsap.from(el.children, { y: 60, opacity: 0, duration: .8, stagger: .12, ease: 'power3.out', scrollTrigger: { trigger: el, start: 'top 80%' } }));

  /* Card tilt on hover (desktop pointers only) */
  if (matchMedia('(hover:hover)').matches) document.querySelectorAll('.tilt').forEach(el => {
    const rx = gsap.quickTo(el, 'rotationX', { duration: .4 }), ry = gsap.quickTo(el, 'rotationY', { duration: .4 });
    gsap.set(el, { transformPerspective: 800 });
    el.addEventListener('mousemove', e => { const r = el.getBoundingClientRect(); ry(((e.clientX - r.left) / r.width - .5) * 8); rx(-((e.clientY - r.top) / r.height - .5) * 8); });
    el.addEventListener('mouseleave', () => { rx(0); ry(0); });
  });
  /* Magnetic buttons */
  if (matchMedia('(hover:hover)').matches) document.querySelectorAll('.magnetic').forEach(b => {
    const x = gsap.quickTo(b, 'x', { duration: .4, ease: 'power3' }), y = gsap.quickTo(b, 'y', { duration: .4, ease: 'power3' });
    b.addEventListener('mousemove', e => { const r = b.getBoundingClientRect(); x((e.clientX - (r.left + r.width / 2)) * .25); y((e.clientY - (r.top + r.height / 2)) * .35); });
    b.addEventListener('mouseleave', () => { x(0); y(0); });
  });

  if (one('[data-advice]')) {
    gsap.set('.point', { opacity: .3 });
  /* Pinned section: ledgers stack, line draws, points light up */
  const line = document.getElementById('line'); const len = line.getTotalLength();
  gsap.set(line, { strokeDasharray: len, strokeDashoffset: len });
  gsap.set('.sbook', { y: -260, opacity: 0 });
  const pin = gsap.timeline({ scrollTrigger: { trigger: '[data-advice]', start: 'top top', end: '+=1800', pin: true, scrub: .6 } });
  pin.to('.point:nth-child(1)', { opacity: 1, duration: .5 }).to('.sbook:nth-child(1)', { y: 0, opacity: 1, duration: .6, ease: 'bounce.out' }, '<').to(line, { strokeDashoffset: len * .66, duration: 1 }, '<')
     .to('.point:nth-child(2)', { opacity: 1, duration: .5 }).to('.sbook:nth-child(2)', { y: 0, opacity: 1, duration: .6, ease: 'bounce.out' }, '<').to(line, { strokeDashoffset: len * .33, duration: 1 }, '<')
     .to('.point:nth-child(3)', { opacity: 1, duration: .5 }).to('.sbook:nth-child(3)', { y: 0, opacity: 1, duration: .6, ease: 'bounce.out' }, '<').to(line, { strokeDashoffset: 0, duration: 1 }, '<');
  }

  if (one('[data-family]')) {
  /* Family photo: small card, grows to the full screen, message rises, then holds */
  const grow = gsap.timeline({ scrollTrigger: { trigger: '[data-family]', start: 'top top', end: '+=2800', pin: true, scrub: .6 } });
  grow.fromTo('.fam-frame', { scale: .42, borderRadius: 56 }, { scale: 1, borderRadius: 0, duration: 2, ease: 'power1.inOut' })
      .fromTo('.fam-text', { autoAlpha: 0 }, { autoAlpha: 1, duration: .6 }, '+=0.5')  // a beat on the full photo
      .from('.fam-text > *', { y: 50, duration: .6, stagger: .15 }, '<')
      .to({}, { duration: 2.2 });  // time to read before the page moves on
  }
  ScrollTrigger.sort(); ScrollTrigger.refresh(); // pins were not created in page order
  addEventListener('load', () => ScrollTrigger.refresh());
})();
