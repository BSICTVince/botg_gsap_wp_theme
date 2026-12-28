/* Services page motion: folders pile up as you scroll. Without GSAP they still stack, just without the extra movement. */
(() => {
  if (!window.gsap || matchMedia('(prefers-reduced-motion: reduce)').matches) return;
  const $ = (s, root = document) => [...root.querySelectorAll(s)];

  /* Services: each folder settles back as the next one slides over it */
  const files = $('.sv-file');
  files.forEach((file, i) => {
    gsap.from(file.querySelector('figure img'), { scale: 1.25, ease: 'none', scrollTrigger: { trigger: file, start: 'top bottom', end: 'top 30%', scrub: true } });
    gsap.from(file.querySelectorAll('.sv-ticks li'), { x: -30, autoAlpha: 0, stagger: .1, duration: .5, scrollTrigger: { trigger: file, start: 'top 65%', once: true } });
    const nextFile = files[i + 1];
    if (nextFile && matchMedia('(min-width: 900px) and (min-height: 600px)').matches)
      gsap.to(file.querySelector('.sv-sheet'), { scale: .97, transformOrigin: '50% 0', ease: 'none', scrollTrigger: { trigger: nextFile, start: 'top 65%', end: 'top 15%', scrub: true } });
  });
  gsap.from('.sv-jump a', { y: 30, autoAlpha: 0, stagger: .1, duration: .6, delay: .5, clearProps: 'all' });
  ScrollTrigger.refresh();
})();
