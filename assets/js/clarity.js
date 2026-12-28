(() => {
  const root = document.querySelector('.cc');
  if (!root) return;
  const form = root.querySelector('.cc-form');
  const steps = [...form.querySelectorAll('.cc-step')];
  const stops = [...root.querySelectorAll('[data-stop]')];
  const bar = root.querySelector('.cc-progress');
  const count = root.querySelector('.cc-count');
  const error = root.querySelector('.cc-error');
  const back = root.querySelector('.cc-back');
  const next = root.querySelector('.cc-next');
  const result = root.querySelector('.cc-result');
  const questions = steps.length - 1;
  let at = 0, timer;
  const box = root.querySelector('.cc-slips');
  const still = matchMedia('(prefers-reduced-motion: reduce)');
  const slips = steps.slice(0, questions).map((_, n) => {
    const slip = box.appendChild(document.createElement('i'));
    slip.className = 'cc-slip';
    slip.style.setProperty('--n', n);
    return slip;
  });

  /* Answered and passed: the receipt leaves the shoebox for its tray. Going back returns it. */
  function sort() {
    slips.forEach((slip, n) => {
      const step = steps[n];
      const picked = step.querySelector(':checked');
      const filed = n < at && (picked || step.hasAttribute('data-optional'));
      const target = filed ? root.querySelector('[data-stop="' + step.dataset.area + '"] .cc-pile') : box;
      const score = picked ? picked.dataset.score : '';
      slip.dataset.state = !filed ? '' : score === '0' ? 'loose' : score === '1' ? 'askew' : 'neat';
      if (slip.parentNode === target) return;
      const from = slip.getBoundingClientRect();
      target.appendChild(slip);
      if (still.matches || !slip.animate) return;
      const to = slip.getBoundingClientRect();
      const x = from.left - to.left, y = from.top - to.top;
      slip.animate([{ translate: x + 'px ' + y + 'px' }, { translate: x / 2 + 'px ' + (y / 2 - 45) + 'px' }, { translate: '0px 0px' }], { duration: 650, easing: 'ease-in-out' });
    });
  }

  function show(i, focus) {
    clearTimeout(timer);
    at = i;
    steps.forEach((s, n) => { s.hidden = n !== i; });
    error.hidden = true;
    back.hidden = i === 0;
    next.textContent = i === questions ? 'Get my result' : 'Next';
    count.textContent = i < questions ? 'Question ' + (i + 1) + ' of ' + questions : 'Last step';
    const percent = Math.round(i / steps.length * 100);
    bar.firstElementChild.style.width = percent + '%';
    bar.setAttribute('aria-valuenow', percent);
    const order = stops.map(s => s.dataset.stop);
    const done = order.filter(area => steps.every((s, n) => s.dataset.area !== area || n < i));
    stops.forEach(s => {
      s.classList.toggle('is-now', s.dataset.stop === steps[i].dataset.area);
      s.classList.toggle('is-done', done.includes(s.dataset.stop));
    });
    sort();
    if (focus) steps[i].querySelector('input, textarea').focus({ preventScroll: true });
  }

  function problem() {
    const step = steps[at];
    if (step.hasAttribute('data-optional')) return '';
    if (step.querySelector('[type=radio]')) return step.querySelector(':checked') ? '' : 'Choose an answer to continue.';
    const bad = [...step.querySelectorAll('input')].find(i => !i.checkValidity() || (i.required && !i.value.trim()));
    if (!bad) return '';
    bad.focus();
    return 'Please add your name and a valid email.';
  }

  const rate = p => p >= 80 ? ['good', 'On track'] : p >= 50 ? ['watch', 'Worth a look'] : ['act', 'Needs attention'];

  /* Saves the answers through Weavit Forms (the same form and entries as before), then shows the result. */
  async function send() {
    next.disabled = true;
    try {
      const res = await fetch(form.getAttribute('action'), { method: 'POST', body: new FormData(form), credentials: 'same-origin' });
      if (new URL(res.url).searchParams.get('status') !== 'success') throw new Error('not saved');
      finish();
      document.dispatchEvent(new CustomEvent('botg:clarity-check-sent'));
    } catch (err) {
      error.textContent = 'Sorry, your answers could not be sent. Please try again, or call us.';
      error.hidden = false;
    } finally { next.disabled = false; }
  }

  function finish() {
    const names = { records: 'Your records', compliance: 'BAS and payroll', clarity: 'Cash and reports' };
    const totals = {};
    form.querySelectorAll('[type=radio]:checked').forEach(r => {
      if (r.dataset.score === '') return;
      const area = r.closest('.cc-step').dataset.area;
      const t = totals[area] || (totals[area] = [0, 0]);
      t[0] += Number(r.dataset.score);
      t[1] += 2;
    });
    const all = Object.values(totals).reduce((a, t) => [a[0] + t[0], a[1] + t[1]], [0, 0]);
    const score = Math.round(all[0] / all[1] * 100);
    const [tone] = rate(score);
    const dial = result.querySelector('.cc-dial');
    dial.style.setProperty('--score', score);
    dial.dataset.tone = tone;
    dial.querySelector('b').textContent = score;
    result.querySelector('h2').textContent = { good: 'Your books look in good shape', watch: 'A few things to tighten up', act: 'Let us get you back on track' }[tone];
    result.querySelector('.cc-verdict').textContent = 'A first snapshot from your answers. It is a guide, not advice.';
    const list = result.querySelector('.cc-areas');
    list.textContent = '';
    Object.keys(names).forEach(area => {
      if (!totals[area]) return;
      const [t, label] = rate(Math.round(totals[area][0] / totals[area][1] * 100));
      const li = document.createElement('li');
      li.dataset.tone = t;
      li.innerHTML = '<span></span><b></b>';
      li.firstChild.textContent = names[area];
      li.lastChild.textContent = label;
      list.appendChild(li);
    });
    form.hidden = count.hidden = true;
    result.hidden = false;
    bar.firstElementChild.style.width = '100%';
    bar.setAttribute('aria-valuenow', 100);
    stops.forEach(s => { s.classList.add('is-done'); s.classList.remove('is-now'); });
    result.focus();
  }

  form.addEventListener('submit', ev => {
    ev.preventDefault();
    const message = problem();
    error.textContent = message;
    error.hidden = !message;
    if (message) return;
    if (at < questions) show(at + 1, true); else send();
  });
  /* A tap or mouse click moves on by itself; keyboard users press Next so arrow keys stay usable. */
  form.querySelectorAll('.cc-opt').forEach(l => l.addEventListener('pointerup', () => {
    clearTimeout(timer);
    timer = setTimeout(() => show(Math.min(at + 1, questions)), 280);
  }));
  back.addEventListener('click', () => show(at - 1, true));
  result.querySelector('.cc-again').addEventListener('click', () => {
    form.reset();
    form.hidden = count.hidden = false;
    result.hidden = true;
    show(0, true);
  });
  show(0);
})();
