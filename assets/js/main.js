function applyTheme(theme) {
  const html = document.documentElement;
  const sunIcons = document.querySelectorAll('.theme-icon-sun');
  const moonIcons = document.querySelectorAll('.theme-icon-moon');

  if (theme === 'light') {
    html.classList.remove('dark');
    sunIcons.forEach(el => el.classList.remove('hidden'));
    moonIcons.forEach(el => el.classList.add('hidden'));
  } else {
    html.classList.add('dark');
    sunIcons.forEach(el => el.classList.add('hidden'));
    moonIcons.forEach(el => el.classList.remove('hidden'));
  }
}

function toggleTheme() {
  const isDark = document.documentElement.classList.contains('dark');
  const nextTheme = isDark ? 'light' : 'dark';
  localStorage.setItem('aa_theme', nextTheme);
  applyTheme(nextTheme);
}

function toggleMobileNav() {
  const nav = document.getElementById('mobile-nav');
  if (nav) nav.classList.toggle('hidden');
}

document.addEventListener('DOMContentLoaded', () => {
  const saved = localStorage.getItem('aa_theme') || 'dark';
  applyTheme(saved);
});


// Auto-highlight ONLY ONE active link in Desktop Pill Navbar (handles #hash properly)
function updateActivePill() {
  const path = window.location.pathname;
  const hash = window.location.hash;
  const links = document.querySelectorAll('.aa-pill-nav a');

  links.forEach(a => a.classList.remove('is-active'));

  let matched = false;
  links.forEach(a => {
    const href = a.getAttribute('href') || '';
    const [linkPath, linkHash] = href.split('#');
    const fullLinkHash = linkHash ? '#' + linkHash : '';

    // 1. If URL has a hash, match exact path + hash
    if (hash && fullLinkHash === hash && (linkPath === '' || path.endsWith(linkPath))) {
      a.classList.add('is-active');
      matched = true;
    }
    // 2. If no hash match, match exact page (skip hash-only section links)
    else if (!hash && !fullLinkHash && linkPath && linkPath !== '/' && path.endsWith(linkPath)) {
      a.classList.add('is-active');
      matched = true;
    }
  });

  // 3. Default highlight for homepage when no hash is selected
  if (!matched && (path === '/' || path === '/index.php')) {
    const firstHomeLink = document.querySelector('.aa-pill-nav a[href$="#services"]') || links[0];
    if (firstHomeLink) firstHomeLink.classList.add('is-active');
  }
}

document.addEventListener('DOMContentLoaded', updateActivePill);
window.addEventListener('hashchange', updateActivePill);
/* === SCROLLSPY: Auto-highlight active header pill while scrolling (v17) === */
(function () {
  const navLinks = Array.from(document.querySelectorAll('.aa-pill-nav a[href*="#"]'));
  if (!navLinks.length) return;

  const sections = navLinks
    .map(a => {
      const hash = a.getAttribute('href').split('#')[1];
      if (!hash) return null;
      const el = document.getElementById(hash);
      return el ? { link: a, el } : null;
    })
    .filter(Boolean);

  if (!sections.length) return;

  function onScrollSpy() {
    const scrollPos = window.scrollY + 140; // header offset
    let current = sections[0];

    for (const item of sections) {
      if (item.el.offsetTop <= scrollPos) {
        current = item;
      }
    }

    document.querySelectorAll('.aa-pill-nav a').forEach(a => a.classList.remove('is-active'));
    if (current && current.link) {
      current.link.classList.add('is-active');
    }
  }

  let ticking = false;
  window.addEventListener('scroll', () => {
    if (!ticking) {
      window.requestAnimationFrame(() => {
        onScrollSpy();
        ticking = false;
      });
      ticking = true;
    }
  }, { passive: true });

  // Also update immediately on click
  navLinks.forEach(a => {
    a.addEventListener('click', () => {
      document.querySelectorAll('.aa-pill-nav a').forEach(l => l.classList.remove('is-active'));
      a.classList.add('is-active');
    });
  });

  window.addEventListener('load', onScrollSpy);
})();
