(function () {
  function initLiquidWave() {
    if (document.getElementById('aa-liquid-wave')) return;
    const wrap = document.createElement('div');
    wrap.id = 'aa-liquid-wave';
    wrap.innerHTML = `
      <svg viewBox="0 0 1440 900" preserveAspectRatio="xMidYMid slice" xmlns="http://www.w3.org/2000/svg">
        <defs>
          <linearGradient id="silkRgb1" x1="0%" y1="0%" x2="100%" y2="100%">
            <stop offset="0%" stop-color="#00f3ff"/>
            <stop offset="38%" stop-color="#6366f1"/>
            <stop offset="72%" stop-color="#ff00d4"/>
            <stop offset="100%" stop-color="#03050a"/>
          </linearGradient>
          <linearGradient id="silkRgb2" x1="100%" y1="0%" x2="0%" y2="100%">
            <stop offset="0%" stop-color="#020617"/>
            <stop offset="48%" stop-color="#0f172a"/>
            <stop offset="100%" stop-color="#03050a"/>
          </linearGradient>
          <linearGradient id="rimRgb" x1="0%" y1="0%" x2="100%" y2="100%">
            <stop offset="0%" stop-color="rgba(0,243,255,0.75)"/>
            <stop offset="50%" stop-color="rgba(255,0,212,0.7)"/>
            <stop offset="100%" stop-color="rgba(0,255,157,0.6)"/>
          </linearGradient>
        </defs>
        <!-- RGB Silk Wave -->
        <path d="M-100,620 C220,380 480,820 820,460 C1120,140 1280,520 1560,260 L1560,1000 L-100,1000 Z" fill="url(#silkRgb1)" opacity="0.52"/>
        <!-- Glossy Obsidian Fold -->
        <path d="M180,-80 C460,280 280,620 680,740 C980,830 1180,320 1540,680 L1540,1000 L-80,1000 Z" fill="url(#silkRgb2)" opacity="0.82"/>
        <!-- Crisp RGB Rim Highlight -->
        <path d="M180,-80 C460,280 280,620 680,740 C980,830 1180,320 1540,680" fill="none" stroke="url(#rimRgb)" stroke-width="2.6" opacity="0.72"/>
        <!-- Second RGB Curve -->
        <path d="M520,960 C720,560 980,640 1180,260 C1280,80 1440,160 1580,-40 L1580,980 Z" fill="url(#silkRgb1)" opacity="0.38"/>
        <path d="M520,960 C720,560 980,640 1180,260 C1280,80 1440,160 1580,-40" fill="none" stroke="url(#rimRgb)" stroke-width="1.8" opacity="0.65"/>
      </svg>
    `;
    document.body.prepend(wrap);
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initLiquidWave);
  } else {
    initLiquidWave();
  }
})();
