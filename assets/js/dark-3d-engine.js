import { animate, inView } from "https://cdn.jsdelivr.net/npm/motion@11.15.0/+esm";

function isDark() {
  const h = document.documentElement;
  const b = document.body;
  return h.classList.contains("dark") || h.getAttribute("data-theme") === "dark" || b.classList.contains("dark") || b.classList.contains("dark-mode");
}

function initDarkTheme() {
  if (!document.querySelector(".aa-d-progress")) {
    const bar = document.createElement("div");
    bar.className = "aa-d-progress";
    document.body.prepend(bar);
  }
  if (!document.querySelector(".aa-d-stage")) {
    const stage = document.createElement("div");
    stage.className = "aa-d-stage";
    stage.setAttribute("aria-hidden", "true");
    stage.innerHTML =
      '<div class="aa-d-orb aa-d-orb-1"></div>' +
      '<div class="aa-d-orb aa-d-orb-2"></div>' +
      '<div class="aa-d-orb aa-d-orb-3"></div>' +
      '<div class="aa-d-grid-floor"></div>';
    document.body.prepend(stage);
  }

  const bar = document.querySelector(".aa-d-progress");
  const o1 = document.querySelector(".aa-d-orb-1");
  const o2 = document.querySelector(".aa-d-orb-2");
  const o3 = document.querySelector(".aa-d-orb-3");

  let ticking = false;
  function onScroll() {
    if (!isDark()) { ticking = false; return; }
    const y = window.scrollY || 0;
    const maxS = Math.max(document.documentElement.scrollHeight - window.innerHeight, 1);
    if (bar) bar.style.width = Math.min((y / maxS) * 100, 100).toFixed(2) + "%";
    if (o1) o1.style.transform = `translate3d(${(y * 0.04).toFixed(1)}px, ${(y * 0.12).toFixed(1)}px, 0)`;
    if (o2) o2.style.transform = `translate3d(${(-y * 0.05).toFixed(1)}px, ${(-y * 0.10).toFixed(1)}px, 0)`;
    if (o3) o3.style.transform = `translate3d(${(y * 0.03).toFixed(1)}px, ${(-y * 0.08).toFixed(1)}px, 0)`;
    ticking = false;
  }
  window.addEventListener("scroll", () => {
    if (!ticking) { ticking = true; requestAnimationFrame(onScroll); }
  }, { passive: true });
  onScroll();

  document.querySelectorAll(".aa-d-glare").forEach((g) => g.remove());

  inView("main section, main .rounded-2xl, main .rounded-3xl, .glass-card, .card", ({ target }) => {
    if (!isDark()) return;
    animate(target, { opacity: [0.001, 1], y: [24, 0] }, { duration: 0.65, easing: [0.22, 1, 0.36, 1] });
  }, { amount: 0.08 });
}

document.readyState === "loading" ? document.addEventListener("DOMContentLoaded", initDarkTheme) : initDarkTheme();
