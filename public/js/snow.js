/* Christmas snow — 1 December through 15 January (covers 7 January). */
(function () {
  const now = new Date();
  const month = now.getMonth();
  const day = now.getDate();
  const inSeason = month === 11 || (month === 0 && day <= 29);
  if (!inSeason) return;
  if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

  const canvas = document.createElement('canvas');
  canvas.id = 'snow';
  canvas.setAttribute('aria-hidden', 'true');
  canvas.style.position = 'fixed';
  canvas.style.inset = '0';
  canvas.style.width = '100%';
  canvas.style.height = '100%';
  canvas.style.maxWidth = '100%';
  canvas.style.minWidth = '0';
  canvas.style.pointerEvents = 'none';
  canvas.style.zIndex = '1050';
  document.body.appendChild(canvas);

  const ctx = canvas.getContext('2d');
  if (!ctx) return;

  let width = 0;
  let height = 0;
  let flakes = [];
  let running = true;

  function makeFlake(fromTop) {
    const size = Math.random() < 0.18 ? 1.8 + Math.random() * 1.4 : 0.6 + Math.random() * 1.1;
    return {
      x: Math.random() * width,
      y: fromTop ? -24 - Math.random() * 48 : Math.random() * height,
      size: size,
      speed: 0.4 + size * 0.45,
      drift: (Math.random() - 0.5) * 0.3,
      wobble: Math.random() * Math.PI * 2,
      wobbleSpeed: 0.006 + Math.random() * 0.012,
      spin: (Math.random() - 0.5) * 0.012,
      angle: Math.random() * Math.PI,
      alpha: 0.7 + Math.random() * 0.3
    };
  }

  function resize() {
    const viewport = window.visualViewport;
    width = Math.round(viewport ? viewport.width : document.documentElement.clientWidth);
    height = Math.round(viewport ? viewport.height : window.innerHeight);
    const dpr = Math.min(window.devicePixelRatio || 1, 2);
    canvas.width = Math.floor(width * dpr);
    canvas.height = Math.floor(height * dpr);
    canvas.style.width = '100%';
    canvas.style.height = '100%';
    ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
    const count = Math.round(Math.min(150, Math.max(48, width / 10)));
    flakes = Array.from({ length: count }, function () { return makeFlake(false); });
  }

  function strokeFlake(arm) {
    ctx.beginPath();
    for (let i = 0; i < 6; i++) {
      const a = (Math.PI / 3) * i;
      const x = Math.cos(a) * arm;
      const y = Math.sin(a) * arm;
      const bx = Math.cos(a) * arm * 0.55;
      const by = Math.sin(a) * arm * 0.55;
      ctx.moveTo(0, 0);
      ctx.lineTo(x, y);
      ctx.moveTo(bx, by);
      ctx.lineTo(bx + Math.cos(a + 0.75) * arm * 0.28, by + Math.sin(a + 0.75) * arm * 0.28);
      ctx.moveTo(bx, by);
      ctx.lineTo(bx + Math.cos(a - 0.75) * arm * 0.28, by + Math.sin(a - 0.75) * arm * 0.28);
    }
    ctx.stroke();
  }

  function drawFlake(flake) {
    const arm = flake.size * 2.8;
    ctx.save();
    ctx.translate(flake.x, flake.y);
    ctx.rotate(flake.angle);
    ctx.lineCap = 'round';
    ctx.globalAlpha = flake.alpha;
    ctx.strokeStyle = '#3e6294';
    ctx.lineWidth = Math.max(1.1, flake.size * 0.7);
    strokeFlake(arm);
    ctx.strokeStyle = '#ffffff';
    ctx.lineWidth = Math.max(0.6, flake.size * 0.32);
    strokeFlake(arm * 0.82);
    ctx.restore();
  }

  function tick() {
    if (!running) return;
    ctx.clearRect(0, 0, width, height);
    for (let i = 0; i < flakes.length; i++) {
      const flake = flakes[i];
      flake.wobble += flake.wobbleSpeed;
      flake.angle += flake.spin;
      flake.x += flake.drift + Math.sin(flake.wobble) * 0.4;
      flake.y += flake.speed;
      if (flake.y > height + 18) {
        const next = makeFlake(true);
        flake.x = next.x;
        flake.y = next.y;
        flake.size = next.size;
        flake.speed = next.speed;
        flake.drift = next.drift;
        flake.alpha = next.alpha;
      } else if (flake.x < -24) {
        flake.x = width + 12;
      } else if (flake.x > width + 24) {
        flake.x = -12;
      }
      drawFlake(flake);
    }
    requestAnimationFrame(tick);
  }

  document.addEventListener('visibilitychange', function () {
    const visible = document.visibilityState === 'visible';
    if (visible && !running) {
      running = true;
      tick();
    } else if (!visible) {
      running = false;
    }
  });

  window.addEventListener('resize', resize, { passive: true });
  resize();
  tick();
})();
