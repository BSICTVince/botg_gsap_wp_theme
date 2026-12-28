(() => {
  const header = document.getElementById('nav');
  const mobile = header.querySelector('.s-mobile');
  const burger = header.querySelector('.s-burger');
  const sub = document.body.classList.contains('sub');

  burger.addEventListener('click', () => {
    const open = mobile.hidden;
    mobile.hidden = !open;
    header.classList.toggle('is-open', open);
    burger.setAttribute('aria-expanded', open);
  });

  /* Dropdowns: hover and keyboard focus work in CSS; the caret button covers touch screens. */
  const items = [...header.querySelectorAll('.s-has')];
  const setOpen = (li, open) => {
    li.classList.toggle('is-open', open);
    li.classList.remove('is-closed');
    li.querySelector('.s-caret').setAttribute('aria-expanded', open);
  };
  items.forEach(li => {
    li.querySelector('.s-caret').addEventListener('click', () => {
      const open = !li.classList.contains('is-open');
      items.forEach(o => setOpen(o, false));
      setOpen(li, open);
    });
    li.addEventListener('mouseleave', () => setOpen(li, false));
  });
  document.addEventListener('keydown', e => {
    if (e.key !== 'Escape') return;
    items.forEach(li => { setOpen(li, false); li.classList.add('is-closed'); });
    document.activeElement.blur();
  });
  document.addEventListener('click', e => { if (!header.contains(e.target)) items.forEach(li => setOpen(li, false)); });

  document.querySelectorAll('[data-filter]').forEach(input => input.addEventListener('input', () => {
    const q = input.value.trim().toLowerCase();
    document.querySelectorAll(input.dataset.filter + ' .s-card').forEach(c => {
      c.style.display = c.textContent.toLowerCase().includes(q) ? '' : 'none';
    });
  }));

  if (!sub) return;
  addEventListener('scroll', () => header.classList.toggle('is-scrolled', scrollY > 10), { passive: true });
  if (window.gsap || !('IntersectionObserver' in window)) return; // GSAP pages are animated by anim.js
  document.documentElement.classList.add('js');
  const io = new IntersectionObserver(list => list.forEach(x => {
    if (x.isIntersecting) { x.target.classList.add('in'); io.unobserve(x.target); }
  }), { rootMargin: '0px 0px -5% 0px' });
  document.querySelectorAll('.reveal').forEach(el => io.observe(el));
})();

/* Booking popup: links marked data-book open Calendly here. Without JS they open it in a new tab. */
(() => {
  let box;
  document.addEventListener('click', e => {
    const link = e.target.closest('a[data-book]');
    if (!link || e.ctrlKey || e.metaKey || e.shiftKey || !window.HTMLDialogElement) return;
    e.preventDefault();
    if (!box) {
      box = document.body.appendChild(document.createElement('dialog'));
      box.className = 'book-pop';
      box.setAttribute('aria-label', 'Book a free clarity chat');
      box.innerHTML = '<div class="book-head"><p><b>Book a free clarity chat</b> <span>20 min with Natalie</span></p><button type="button" aria-label="Close">&times;</button></div><p class="book-wait" role="status">Loading calendar...</p><iframe title="Pick a date and time"></iframe>';
      const frame = box.querySelector('iframe');
      frame.addEventListener('load', () => box.querySelector('.book-wait')?.remove(), { once: true });
      frame.src = link.href;
      box.querySelector('button').addEventListener('click', () => box.close());
      box.addEventListener('click', ev => { if (ev.target === box) box.close(); });
      box.addEventListener('close', () => { document.documentElement.style.overflow = ''; });
    }
    document.documentElement.style.overflow = 'hidden';
    box.showModal();
  });
})();
