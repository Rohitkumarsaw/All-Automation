import { animate, inView } from "https://cdn.jsdelivr.net/npm/motion@11.15.0/+esm";

function isDark() {
  const h = document.documentElement;
  return h.classList.contains("dark") || h.getAttribute("data-theme") === "dark";
}

function initLightTheme() {
  if (!document.querySelector(".aa-scroll-progress")) {
    const bar = document.createElement("div");
    bar.className = "aa-scroll-progress";
    document.body.prepend(bar);
  }
  if (!document.querySelector(".aa-grid-depth")) {
    const grid = document.createElement("div");
    grid.className = "aa-grid-depth";
    grid.setAttribute("aria-hidden", "true");
    document.body.prepend(grid);
  }
  if (!document.querySelector(".aa-3d-stage")) {
    const stage = document.createElement("div");
    stage.className = "aa-3d-stage";
    stage.setAttribute("aria-hidden", "true");
    stage.innerHTML =
      '<div class="aa-orb aa-orb-1"></div>' +
      '<div class="aa-orb aa-orb-2"></div>' +
      '<div class="aa-orb aa-orb-3"></div>';
    document.body.prepend(stage);
  }

  const bar = document.querySelector(".aa-scroll-progress");
  const orb1 = document.querySelector(".aa-orb-1");
  const orb2 = document.querySelector(".aa-orb-2");
  const orb3 = document.querySelector(".aa-orb-3");

  let scrollTick = false;
  function updateScroll() {
    if (isDark()) { scrollTick = false; return; }
    const y = window.scrollY || 0;
    const maxScroll = Math.max(document.documentElement.scrollHeight - window.innerHeight, 1);
    if (bar) bar.style.width = Math.min((y / maxScroll) * 100, 100).toFixed(2) + "%";
    if (orb1) orb1.style.transform = `translate3d(${(y * 0.04).toFixed(1)}px, ${(y * 0.14).toFixed(1)}px, 0)`;
    if (orb2) orb2.style.transform = `translate3d(${(-y * 0.05).toFixed(1)}px, ${(-y * 0.10).toFixed(1)}px, 0)`;
    if (orb3) orb3.style.transform = `translate3d(${(y * 0.03).toFixed(1)}px, ${(-y * 0.08).toFixed(1)}px, 0)`;
    scrollTick = false;
  }
  window.addEventListener("scroll", () => {
    if (!scrollTick) { scrollTick = true; requestAnimationFrame(updateScroll); }
  }, { passive: true });
  updateScroll();

  document.querySelectorAll(".aa-tilt-glare").forEach((g) => g.remove());

  inView("main section, main .rounded-2xl, main .rounded-3xl, .glass-card, .card", ({ target }) => {
    if (isDark()) return;
    animate(target, { opacity: [0.001, 1], y: [24, 0] }, { duration: 0.65, easing: [0.22, 1, 0.36, 1] });
  }, { amount: 0.08 });
}

document.readyState === "loading" ? document.addEventListener("DOMContentLoaded", initLightTheme) : initLightTheme();
