/* ============ Init per halaman ============ */
let cleanups = [];

const on = (target, type, handler) => {
  target.addEventListener(type, handler);
  cleanups.push(() => target.removeEventListener(type, handler));
};

function initMenu() {
  const items = [...document.querySelectorAll('[data-menu-item]')];
  if (!items.length) return;

  const title = document.getElementById('menu-title');
  const desc = document.getElementById('menu-desc');
  let index = 0;

  const setActive = (i) => {
    index = (i + items.length) % items.length;
    items.forEach((el, n) => {
      el.dataset.distance = String(Math.min(Math.abs(n - index), 3));
    });
    if (title) title.textContent = items[index].textContent.trim();
    if (desc) desc.textContent = items[index].dataset.desc || '';
  };

  items.forEach((el, n) => {
    on(el, 'mousemove', () => { if (n !== index) setActive(n); });
    on(el, 'focus', () => setActive(n));
  });

  on(window, 'keydown', (e) => {
    if (e.key === 'ArrowDown') { e.preventDefault(); setActive(index + 1); }
    else if (e.key === 'ArrowUp') { e.preventDefault(); setActive(index - 1); }
    else if (e.key === 'Enter') { items[index].click(); }
  });

  setActive(0);
}

function initProjects() {
  const tabs = [...document.querySelectorAll('[data-project]')];
  const panels = [...document.querySelectorAll('[data-project-panel]')];
  if (!tabs.length) return;

  let current = 0;

  const select = (i) => {
    current = (i + tabs.length) % tabs.length;
    tabs.forEach((t, n) => t.setAttribute('aria-selected', String(n === current)));
    panels.forEach((p, n) => {
      p.classList.toggle('hidden', n !== current);
      p.classList.toggle('flex', n === current);
    });
  };

  tabs.forEach((t, n) => {
    on(t, 'click', () => select(n));
    on(t, 'mouseenter', () => select(n));
    on(t, 'focus', () => select(n));
  });

  on(window, 'keydown', (e) => {
    if (e.key === 'ArrowDown') { e.preventDefault(); select(current + 1); }
    else if (e.key === 'ArrowUp') { e.preventDefault(); select(current - 1); }
  });

  select(0);
}

function initBack() {
  const back = document.querySelector('[data-back]');
  if (!back) return;

  on(window, 'keydown', (e) => {
    if (e.key !== 'Escape') return;
    if (e.target.closest?.('input, textarea')) return; // jangan ganggu saat mengetik
    back.click();
  });
}

function initClock() {
  if (!document.getElementById('clock-date')) return;
  const days = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];

  const tick = () => {
    const now = new Date();
    const h = now.getHours();
    document.getElementById('clock-date').textContent = `${now.getDate()}/${now.getMonth() + 1}`;
    document.getElementById('clock-day').textContent = days[now.getDay()];
    document.getElementById('clock-part').textContent =
      h < 5 ? 'Dini hari' : h < 11 ? 'Pagi' : h < 15 ? 'Siang' : h < 18 ? 'Sore' : 'Malam';
  };

  tick();
  const id = setInterval(tick, 60000);
  cleanups.push(() => clearInterval(id));
}

function initContact() {
  const form = document.getElementById('contact-form');
  if (!form) return;

  on(form, 'submit', (e) => {
    e.preventDefault();
    const data = new FormData(form);
    const from = data.get('name') || 'pengunjung';
    const subject = encodeURIComponent(`Pesan dari ${from} (portofolio)`);
    const body = encodeURIComponent(`${data.get('message') || ''}\n\n- ${from} (${data.get('email') || ''})`);
    location.href = `mailto:${form.dataset.email}?subject=${subject}&body=${body}`;
  });
}

function initCertificates() {
  const buttons = [...document.querySelectorAll('[data-filter]')];
  const items = [...document.querySelectorAll('[data-cert]')];
  if (!buttons.length) return;

  buttons.forEach((b) => {
    on(b, 'click', () => {
      const f = b.dataset.filter;
      buttons.forEach((x) => x.setAttribute('aria-pressed', String(x === b)));
      items.forEach((li) => {
        li.hidden = f !== 'all' && li.dataset.cert !== f;
      });
    });
  });
}

function initPage() {
  cleanups.forEach((fn) => fn());
  cleanups = [];
  initMenu();
  initProjects();
  initBack();
  initClock();
  initContact();
  initCertificates();
  prefetchAll();
}

/* ============ Navigasi tanpa reload ============ */
const cache = new Map();
const parser = new DOMParser();
let navigating = false;

const keyOf = (href) => {
  const u = new URL(href, location.href);
  u.hash = '';
  return u.href;
};

function load(href) {
  const key = keyOf(href);
  if (!cache.has(key)) {
    cache.set(
      key,
      fetch(key, { headers: { 'X-Requested-With': 'fetch' } })
        .then((r) => {
          if (!r.ok) throw new Error(String(r.status));
          return r.text();
        })
        .catch((err) => {
          cache.delete(key);
          throw err;
        })
    );
  }
  return cache.get(key);
}

const isInternal = (a) => {
  const u = new URL(a.href, location.href);
  return (
    u.origin === location.origin &&
    !a.target &&
    !a.hasAttribute('download') &&
    u.pathname + u.search !== location.pathname + location.search
  );
};

function prefetchAll() {
  document.querySelectorAll('a[href]').forEach((a) => {
    if (isInternal(a)) load(a.href).catch(() => {});
  });
}

const wipe = document.getElementById('wipe');
const reduceMotion = matchMedia('(prefers-reduced-motion: reduce)');

const sweep = (from, to, duration, easing) =>
  wipe.animate(
    [
      { transform: `translateX(${from}) skewX(-18deg)` },
      { transform: `translateX(${to}) skewX(-18deg)` },
    ],
    { duration, easing, fill: 'forwards' }
  ).finished;

async function go(href, push = true) {
  if (navigating) return;
  navigating = true;

  let doc;
  try {
    doc = parser.parseFromString(await load(href), 'text/html');
  } catch {
    location.href = href;
    return;
  }

  const next = doc.getElementById('app');
  if (!next) {
    location.href = href;
    return;
  }

  const update = () => {
    document.getElementById('app').innerHTML = next.innerHTML;
    document.title = doc.title;
    if (push) history.pushState({}, '', href);
    window.scrollTo(0, 0);
    initPage();
  };

  if (wipe && !reduceMotion.matches) {
    await sweep('-110%', '0%', 280, 'cubic-bezier(0.4, 0, 0.9, 0.6)'); // pita menutup layar
    update();                                                           // ganti isi halaman di balik pita
    await sweep('0%', '110%', 340, 'cubic-bezier(0.1, 0.4, 0.3, 1)');   // pita keluar
    wipe.getAnimations().forEach((a) => a.cancel());                    // reset posisi
  } else {
    update();
  }

  navigating = false;
}

document.addEventListener('click', (e) => {
  if (e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
  const a = e.target.closest('a[href]');
  if (!a || !isInternal(a)) return;
  e.preventDefault();
  go(a.href);
});

window.addEventListener('popstate', () => go(location.href, false));
/* ============ Efek kedalaman (versi ringan) ============ */
const TILT = '.link-card, .cert-card';
let tilted = null;
let fxFrame = 0;

const clearTilt = () => {
  if (!tilted) return;
  tilted.style.removeProperty('--rx');
  tilted.style.removeProperty('--ry');
  tilted = null;
};

function tiltAt(e) {
  const el = e.target.closest?.(TILT) ?? null;
  if (tilted && tilted !== el) clearTilt();
  tilted = el;
  if (!el) return;

  const r = el.getBoundingClientRect();
  const x = (e.clientX - r.left) / r.width - 0.5;
  const y = (e.clientY - r.top) / r.height - 0.5;
  el.style.setProperty('--rx', `${(-y * 5).toFixed(2)}deg`);
  el.style.setProperty('--ry', `${(x * 5).toFixed(2)}deg`);
}

if (matchMedia('(pointer: fine)').matches && !reduceMotion.matches) {
  const depth = document.querySelector('.depth');
  const spot = document.querySelector('.spot');

  document.addEventListener('pointermove', (e) => {
    cancelAnimationFrame(fxFrame);
    fxFrame = requestAnimationFrame(() => {
      // variabel hanya diset di elemen kecil, bukan di root halaman
      depth?.style.setProperty('--px', ((e.clientX / innerWidth) * 2 - 1).toFixed(3));
      depth?.style.setProperty('--py', ((e.clientY / innerHeight) * 2 - 1).toFixed(3));
      spot?.style.setProperty('--mx', `${e.clientX}px`);
      spot?.style.setProperty('--my', `${e.clientY}px`);
      tiltAt(e);
    });
  });

  document.documentElement.addEventListener('mouseleave', clearTilt);
}
initPage();