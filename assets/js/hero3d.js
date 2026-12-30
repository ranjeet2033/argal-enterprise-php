(function () {
  const mount = document.getElementById('heroWebglMount');
  const fallback = document.getElementById('heroFallbackImg');
  if (!mount) return;

  const base = (window.ARGAL_BASE_URL || '').replace(/\/+$/, '');
  const envMap = {
    campus: base + '/assets/images/campus.jpg',
    solarWind: base + '/assets/images/solar_wind.jpg',
    bess: base + '/assets/images/bess.jpg',
    bridge: base + '/assets/images/bridge.jpg'
  };

  let currentEnv = 'campus';
  let currentLight = 'dusk';

  const reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  if (!window.THREE || reduced) {
    if (fallback) fallback.classList.remove('hidden');
    bindButtons(
      env => { if (fallback) fallback.src = envMap[env] || envMap.campus; },
      mode => { if (fallback) fallback.style.filter = mode === 'day' ? 'brightness(1.08)' : 'brightness(0.86)'; }
    );
    return;
  }

  let renderer;
  try {
    renderer = new THREE.WebGLRenderer({ antialias: true, powerPreference: 'high-performance' });
  } catch (e) {
    if (fallback) fallback.classList.remove('hidden');
    return;
  }

  const w = mount.clientWidth || 1200;
  const h = mount.clientHeight || 600;
  renderer.setSize(w, h);
  renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 2));
  mount.appendChild(renderer.domElement);

  const scene = new THREE.Scene();
  const camera = new THREE.OrthographicCamera(-1, 1, 1, -1, 0, 1);
  const loader = new THREE.TextureLoader();
  const textures = {};
  Object.keys(envMap).forEach(k => {
    const tx = loader.load(envMap[k]);
    tx.minFilter = THREE.LinearFilter;
    tx.magFilter = THREE.LinearFilter;
    textures[k] = tx;
  });

  const uniforms = {
    uTexA: { value: textures.campus },
    uTexB: { value: textures.campus },
    uMix: { value: 0.0 },
    uMouse: { value: new THREE.Vector2(0, 0) },
    uTime: { value: 0.0 },
    uDayFactor: { value: 0.0 },
    uResolution: { value: new THREE.Vector2(w, h) }
  };

  const mat = new THREE.ShaderMaterial({
    uniforms,
    vertexShader: 'varying vec2 vUv; void main(){ vUv = uv; gl_Position = vec4(position.xy, 0.0, 1.0); }',
    fragmentShader: `
      uniform sampler2D uTexA; uniform sampler2D uTexB; uniform float uMix;
      uniform vec2 uMouse; uniform float uTime; uniform float uDayFactor; uniform vec2 uResolution;
      varying vec2 vUv;
      vec2 coverUv(vec2 uv, float imgA, float viewA) {
        vec2 r = uv;
        if (viewA > imgA) r.y = (uv.y - 0.5) * (imgA / viewA) + 0.5;
        else r.x = (uv.x - 0.5) * (viewA / imgA) + 0.5;
        return r;
      }
      void main() {
        vec2 uv = coverUv(vUv, 16.0 / 9.0, uResolution.x / max(uResolution.y, 1.0));
        float zoom = 1.055 + sin(uTime * 0.18) * 0.014;
        vec2 centered = (uv - 0.5) / zoom + 0.5;
        float depthWeight = smoothstep(0.05, 0.95, 1.0 - vUv.y);
        vec2 sUv = clamp(centered + uMouse * (0.008 + depthWeight * 0.014), 0.002, 0.998);
        vec3 col = mix(texture2D(uTexA, sUv).rgb, texture2D(uTexB, sUv).rgb, uMix);
        vec3 dayG = col * vec3(1.04, 1.05, 1.08) + vec3(0.02, 0.03, 0.04);
        vec3 duskTint = mix(vec3(0.86, 0.90, 0.98), vec3(1.08, 0.88, 0.72), smoothstep(0.45, 0.98, vUv.y));
        vec3 finalCol = mix(pow(col, vec3(1.08)) * duskTint, dayG, uDayFactor);
        float halo = exp(-length(vUv - vec2(0.78, 0.82)) * 3.6) * mix(0.14, 0.07, uDayFactor);
        gl_FragColor = vec4(finalCol + vec3(1.0, 0.84, 0.62) * halo, 1.0);
      }
    `
  });

  scene.add(new THREE.Mesh(new THREE.PlaneGeometry(2, 2), mat));

  let targetMouse = new THREE.Vector2(0, 0), targetDay = 0.0, targetMix = 0.0;
  mount.parentElement.addEventListener('pointermove', e => {
    const r = mount.getBoundingClientRect();
    targetMouse.set(((e.clientX - r.left) / Math.max(r.width, 1)) * 2 - 1, -(((e.clientY - r.top) / Math.max(r.height, 1)) * 2 - 1));
  });
  window.addEventListener('resize', () => {
    const rw = mount.clientWidth || 1000, rh = mount.clientHeight || 600;
    renderer.setSize(rw, rh);
    uniforms.uResolution.value.set(rw, rh);
  });

  bindButtons(
    env => {
      uniforms.uTexA.value = uniforms.uMix.value > 0.5 ? uniforms.uTexB.value : uniforms.uTexA.value;
      uniforms.uTexB.value = textures[env] || textures.campus;
      uniforms.uMix.value = 0.0;
      targetMix = 1.0;
    },
    mode => { targetDay = mode === 'day' ? 1.0 : 0.0; }
  );

  function bindButtons(onEnv, onLight) {
    document.querySelectorAll('[data-hero-env]').forEach(btn => {
      btn.addEventListener('click', () => {
        currentEnv = btn.getAttribute('data-hero-env');
        onEnv(currentEnv);
        document.querySelectorAll('[data-hero-env]').forEach(b => {
          const act = b.getAttribute('data-hero-env') === currentEnv;
          b.className = 'px-3 py-2.5 sm:py-2 rounded-lg text-[11px] sm:text-xs transition border text-center ' + (act ? 'bg-white text-slate-950 border-white font-semibold' : 'bg-[#0F172A]/80 text-slate-200 border-white/20 hover:border-white/50 font-medium');
        });
      });
    });
    document.querySelectorAll('[data-hero-light]').forEach(btn => {
      btn.addEventListener('click', () => {
        currentLight = btn.getAttribute('data-hero-light');
        onLight(currentLight);
        document.querySelectorAll('[data-hero-light]').forEach(b => {
          const act = b.getAttribute('data-hero-light') === currentLight;
          b.className = 'px-3.5 py-2 sm:py-1.5 rounded-md font-medium transition ' + (act ? 'bg-[#F59E0B] text-slate-950 font-semibold' : 'text-slate-300 hover:text-white');
        });
      });
    });
  }

  function tick() {
    requestAnimationFrame(tick);
    uniforms.uTime.value += 0.016;
    uniforms.uMouse.value.lerp(targetMouse, 0.045);
    uniforms.uDayFactor.value += (targetDay - uniforms.uDayFactor.value) * 0.06;
    if (targetMix > 0.5) {
      uniforms.uMix.value = Math.min(1.0, uniforms.uMix.value + 0.055);
      if (uniforms.uMix.value >= 1.0) { uniforms.uTexA.value = uniforms.uTexB.value; uniforms.uMix.value = 0.0; targetMix = 0.0; }
    }
    renderer.render(scene, camera);
  }
  tick();
})();
