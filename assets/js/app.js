(function () {
  const html = document.documentElement;
  const saved = localStorage.getItem('aa_theme');
  if (saved === 'light') {
    html.classList.remove('dark');
  } else {
    html.classList.add('dark');
  }

  window.toggleTheme = function () {
    const isDark = html.classList.toggle('dark');
    localStorage.setItem('aa_theme', isDark ? 'dark' : 'light');
    updateThemeIcons(isDark);
  };

  function updateThemeIcons(isDark) {
    document.querySelectorAll('.theme-icon-sun').forEach(el => el.classList.toggle('hidden', !isDark));
    document.querySelectorAll('.theme-icon-moon').forEach(el => el.classList.toggle('hidden', isDark));
  }

  window.toggleMobileNav = function () {
    const nav = document.getElementById('mobileNav');
    if (nav) nav.classList.toggle('hidden');
  };

  document.addEventListener('DOMContentLoaded', () => {
    updateThemeIcons(html.classList.contains('dark'));
  });
})();
