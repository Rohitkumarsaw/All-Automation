(function () {
  if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
  const old = document.getElementById('aa-star-rain-canvas');
  if (old) old.remove();

  const canvas = document.createElement('canvas');
  canvas.id = 'aa-star-rain-canvas';
  canvas.setAttribute('aria-hidden', 'true');
  document.body.prepend(canvas);

  const ctx = canvas.getContext('2d');
  let W = 0, H = 0, dpr = Math.min(window.devicePixelRatio || 1, 2);
  let nodes = [];
  let running = true;

  function isDark() {
    const h = document.documentElement;
    return h.classList.contains('dark') || h.getAttribute('data-theme') === 'dark';
  }

  function resize() {
    W = window.innerWidth;
    H = window.innerHeight;
    canvas.width = W * dpr;
    canvas.height = H * dpr;
    ctx.setTransform(dpr, 0, 0, dpr, 0, 0);

    const count = W < 768 ? 38 : 72;
    nodes = [];
    for (let i = 0; i < count; i++) {
      nodes.push({
        x: Math.random() * W,
        y: Math.random() * H,
        vx: (Math.random() - 0.5) * 0.42,
        vy: (Math.random() - 0.5) * 0.42,
        r: 1.4 + Math.random() * 2.2,
        hue: Math.random() > 0.78 ? 'amber' : 'cyan',
        phase: Math.random() * Math.PI * 2
      });
    }
  }

  function draw() {
    if (!running) return;
    ctx.clearRect(0, 0, W, H);
    const dark = isDark();
    const maxDist = W < 768 ? 115 : 155;

    // Move nodes
    for (let i = 0; i < nodes.length; i++) {
      const n = nodes[i];
      n.x += n.vx;
      n.y += n.vy;
      n.phase += 0.025;
      if (n.x < -20) n.x = W + 20;
      if (n.x > W + 20) n.x = -20;
      if (n.y < -20) n.y = H + 20;
      if (n.y > H + 20) n.y = -20;
    }

    // Draw connecting constellation lines
    for (let i = 0; i < nodes.length; i++) {
      for (let j = i + 1; j < nodes.length; j++) {
        const a = nodes[i], b = nodes[j];
        const dx = a.x - b.x, dy = a.y - b.y;
        const dist = Math.sqrt(dx * dx + dy * dy);
        if (dist < maxDist) {
          const alpha = (1 - dist / maxDist) * (dark ? 0.34 : 0.12);
          ctx.beginPath();
          ctx.moveTo(a.x, a.y);
          ctx.lineTo(b.x, b.y);
          ctx.strokeStyle = dark
            ? (a.hue === 'amber' || b.hue === 'amber'
                ? `rgba(245, 158, 11, ${alpha * 0.85})`
                : `rgba(56, 189, 248, ${alpha})`)
            : `rgba(217, 119, 6, ${alpha})`;
          ctx.lineWidth = 1;
          ctx.stroke();
        }
      }
    }

    // Draw glowing nodes
    for (let i = 0; i < nodes.length; i++) {
      const n = nodes[i];
      const pulse = 0.65 + Math.sin(n.phase) * 0.35;
      ctx.beginPath();
      ctx.arc(n.x, n.y, n.r * (dark ? 1.15 : 0.9), 0, Math.PI * 2);
      if (dark) {
        ctx.fillStyle = n.hue === 'amber'
          ? `rgba(251, 191, 36, ${0.85 * pulse})`
          : `rgba(56, 189, 248, ${0.85 * pulse})`;
        ctx.shadowColor = n.hue === 'amber' ? '#f59e0b' : '#38bdf8';
        ctx.shadowBlur = 10;
      } else {
        ctx.fillStyle = `rgba(217, 119, 6, ${0.35 * pulse})`;
        ctx.shadowBlur = 0;
      }
      ctx.fill();
    }
    ctx.shadowBlur = 0;

    requestAnimationFrame(draw);
  }

  document.addEventListener('visibilitychange', () => {
    running = !document.hidden;
    if (running) requestAnimationFrame(draw);
  });

  window.addEventListener('resize', resize);
  resize();
  requestAnimationFrame(draw);
})();
