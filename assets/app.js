// Slider buttons
document.querySelectorAll('[data-dir]').forEach(b => b.onclick = () => {
  const s = document.getElementById('slider');
  s.scrollBy({ left: b.dataset.dir * (s.firstElementChild.offsetWidth + 16), behavior: 'smooth' });
});

const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;

// ---- three.js: chrome torus rings ----
if (window.THREE && !reduce) {
  document.querySelectorAll('canvas.torus').forEach((cv, i) => {
    const r = new THREE.WebGLRenderer({ canvas: cv, alpha: true, antialias: true });
    r.setPixelRatio(Math.min(devicePixelRatio, 2));
    const scene = new THREE.Scene();
    const cam = new THREE.PerspectiveCamera(35, 1, 0.1, 50); cam.position.z = 6;
    const mesh = new THREE.Mesh(
      new THREE.TorusGeometry(1.15, 0.42, 48, 120),
      new THREE.MeshStandardMaterial({ color: 0xd9dde4, metalness: 0.55, roughness: 0.22 })
    );
    mesh.rotation.x = +cv.dataset.tilt || 0.8;
    scene.add(mesh);
    scene.add(new THREE.HemisphereLight(0xffffff, 0x8a93a3, 1.3));
    [[5, 5, 5, 0xffffff, 1.4], [-5, -2, 3, 0xffb27a, 1], [0, -5, -4, 0x9ab8ff, 1.2], [-3, 4, 2, 0xffffff, 0.8]]
      .forEach(([x, y, z, c, k]) => { const l = new THREE.PointLight(c, k); l.position.set(x, y, z); scene.add(l); });
    const size = () => { const w = cv.clientWidth; r.setSize(w, w, false); };
    size(); addEventListener('resize', size);
    let mx = 0, my = 0;
    addEventListener('pointermove', e => { mx = e.clientX / innerWidth - .5; my = e.clientY / innerHeight - .5; });
    (function loop(t) {
      mesh.rotation.y = t / 1600 + i + mx * 0.8;
      mesh.rotation.z = Math.sin(t / 2000 + i) * 0.3 + my * 0.5;
      r.render(scene, cam);
      requestAnimationFrame(loop);
    })(0);
  });
}

// ---- Motion (Framer Motion's vanilla JS library) ----
if (window.Motion && !reduce) {
  const { animate, inView, stagger } = Motion;
  animate('.hero h1, .agency-wrap, .lead', { opacity: [0, 1], y: [40, 0] }, { delay: stagger(0.12), duration: 0.8, easing: [0.22, 1, 0.36, 1] });
  animate('.agency', { scale: [0.6, 1], rotate: [-8, 0] }, { delay: 0.35, type: 'spring', stiffness: 260, damping: 14 });
  animate('.trusted', { y: [0, -8, 0] }, { duration: 3, repeat: Infinity, easing: 'ease-in-out' });
  animate('.portrait', { opacity: [0, 1], scale: [0.85, 1] }, { delay: 0.5, duration: 0.8 });
  animate('.ring', { rotate: 360 }, { duration: 14, repeat: Infinity, easing: 'linear' });
  animate('.blobs i', { y: [0, -14, 0] }, { duration: 6, repeat: Infinity, delay: stagger(0.5), easing: 'ease-in-out' });

  document.querySelectorAll('[data-reveal]').forEach(sec => {
    const kids = sec.querySelectorAll('.inf, .col, .svc, .logos div, .cm, .plan, .t-card, .post, .pc, h2');
    kids.forEach(k => k.style.opacity = 0);
    inView(sec, () => {
      animate(kids, { opacity: [0, 1], y: [30, 0] }, { delay: stagger(0.06), duration: 0.6, easing: [0.22, 1, 0.36, 1] });
    }, { amount: 0.15 });
  });

  document.querySelectorAll('.col').forEach((c, i) =>
    animate(c, { y: [0, i % 2 ? 12 : -12, 0] }, { duration: 5 + i, repeat: Infinity, easing: 'ease-in-out' }));

  document.querySelectorAll('.btn-pill, .inf, .plan, .t-card, .post, .logos div').forEach(el => {
    el.addEventListener('pointerenter', () => animate(el, { scale: 1.03 }, { type: 'spring', stiffness: 400, damping: 20 }));
    el.addEventListener('pointerleave', () => animate(el, { scale: 1 }, { type: 'spring', stiffness: 400, damping: 20 }));
  });
}
