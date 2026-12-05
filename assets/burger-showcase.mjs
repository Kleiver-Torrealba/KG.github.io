import * as THREE from "./vendor/three.module.min.js";
import { makeIngredients } from "./burger-ingredients.mjs";

const BACKGROUND = 0x161616;
const DURATION = 3.46;
const LIFT = .92;
const IMPACT = 2.045;
const STAGGER = .09;
const { clamp, lerp } = THREE.MathUtils;

function interval(time, start, end) {
  return clamp((time - start) / (end - start), 0, 1);
}

function smooth(t) {
  return t * t * (3 - 2 * t);
}

function spring(elapsed, damping, frequency) {
  // Unit displacement of a damped oscillator released from rest.
  return Math.exp(-damping * elapsed) * (Math.cos(frequency * elapsed) + damping / frequency * Math.sin(frequency * elapsed));
}

function studioEnvironment() {
  const canvas = document.createElement("canvas");
  canvas.width = 384;
  canvas.height = 192;
  const ctx = canvas.getContext("2d");
  const ambient = ctx.createLinearGradient(0, 0, 0, canvas.height);
  ambient.addColorStop(0, "#66605c");
  ambient.addColorStop(.6, "#423833");
  ambient.addColorStop(1, "#302c2b");
  ctx.fillStyle = ambient;
  ctx.fillRect(0, 0, canvas.width, canvas.height);
  function softbox(x, y, width, height, color) {
    ctx.save();
    ctx.translate(x, y);
    ctx.scale(width, height);
    const falloff = ctx.createRadialGradient(0, 0, .34, 0, 0, 1);
    falloff.addColorStop(0, color);
    falloff.addColorStop(.57, color);
    falloff.addColorStop(1, "#00000000");
    ctx.fillStyle = falloff;
    ctx.fillRect(-1, -1, 2, 2);
    ctx.restore();
  }
  softbox(61, 54, 62, 44, "#fff0db");
  softbox(261, 65, 56, 33, "#fff0d5");
  softbox(350, 78, 38, 32, "#b3c5da");
  const texture = new THREE.CanvasTexture(canvas);
  texture.colorSpace = THREE.SRGBColorSpace;
  texture.mapping = THREE.EquirectangularReflectionMapping;
  return texture;
}

function studioLighting(scene) {
  const key = new THREE.DirectionalLight(0xffe1c0, 2.4);
  key.position.set(-3.8, 6.1, 5.8);
  const rim = new THREE.DirectionalLight(0xffebc8, 2.8);
  rim.position.set(2.8, 4.7, -4.9);
  const fill = new THREE.DirectionalLight(0xd7e6ff, .8);
  fill.position.set(4.2, 2.9, 4.6);
  scene.add(key, rim, fill, new THREE.HemisphereLight(0xffeed7, 0x66504b, .56));
}

function contactShadow() {
  const canvas = document.createElement("canvas");
  canvas.width = canvas.height = 128;
  const ctx = canvas.getContext("2d");
  const gradient = ctx.createRadialGradient(64, 64, 8, 64, 64, 64);
  gradient.addColorStop(0, "#000000ed");
  gradient.addColorStop(.55, "#00000098");
  gradient.addColorStop(1, "#00000000");
  ctx.fillStyle = gradient;
  ctx.fillRect(0, 0, 128, 128);
  const map = new THREE.CanvasTexture(canvas);
  const shadow = new THREE.Mesh(new THREE.PlaneGeometry(5.7, 4.15), new THREE.MeshBasicMaterial({
    map, transparent: true, opacity: .88, depthWrite: false, toneMapped: false,
  }));
  shadow.rotation.x = -Math.PI / 2;
  shadow.position.y = -.035;
  return shadow;
}

function vapor() {
  const count = 36;
  const geometry = new THREE.BufferGeometry();
  const positions = new Float32Array(count * 3);
  const variation = new Float32Array(count);
  for (let i = 0; i < count; i += 1) {
    const angle = i * 2.39996;
    const radius = .25 + .9 * ((i * 19) % count) / count;
    positions[i * 3] = Math.sin(angle) * radius;
    positions[i * 3 + 2] = Math.cos(angle) * radius * .85;
    variation[i] = i / count;
  }
  geometry.setAttribute("position", new THREE.BufferAttribute(positions, 3));
  geometry.setAttribute("variation", new THREE.BufferAttribute(variation, 1));
  const material = new THREE.ShaderMaterial({
    transparent: true, depthWrite: false,
    uniforms: { uTime: { value: 0 }, uOpacity: { value: 0 }, uHeight: { value: 360 } },
    vertexShader: `
      attribute float variation;
      uniform float uTime, uHeight;
      varying float vFade;
      void main() {
        float life = fract(uTime * (0.72 + variation * 0.23) + variation);
        vec3 p = position;
        p.x += sin(variation * 53.0 + life * 4.0) * life * 0.3;
        p.z += cos(variation * 23.0 + life * 3.0) * life * 0.32;
        p.y += 0.39 + life * (1.17 + variation * 0.37);
        vec4 mv = modelViewMatrix * vec4(p, 1.0);
        gl_Position = projectionMatrix * mv;
        gl_PointSize = min(80.0, (0.29 + life * 1.22) * uHeight / -mv.z);
        vFade = smoothstep(0.0, 0.2, life) * (1.0 - smoothstep(0.28, 0.98, life));
      }`,
    fragmentShader: `
      uniform float uOpacity;
      varying float vFade;
      void main() {
        vec2 p = gl_PointCoord * 2.0 - 1.0;
        float r = dot(p, p);
        float density = pow(max(0.0, 1.0 - r), 3.0);
        gl_FragColor = vec4(0.81, 0.77, 0.72, density * vFade * uOpacity);
      }`,
  });
  const steam = new THREE.Points(geometry, material);
  steam.frustumCulled = false;
  return steam;
}

function disposeScene(scene) {
  const geometries = new Set(), materials = new Set(), textures = new Set();
  scene.traverse((object) => {
    if (object.isInstancedMesh) object.dispose();
    if (object.geometry) geometries.add(object.geometry);
    if (Array.isArray(object.material)) object.material.forEach((material) => materials.add(material));
    else if (object.material) materials.add(object.material);
  });
  for (const material of materials) {
    for (const value of Object.values(material)) if (value?.isTexture) textures.add(value);
    material.dispose();
  }
  if (scene.environment) textures.add(scene.environment);
  for (const texture of textures) texture.dispose();
  for (const geometry of geometries) geometry.dispose();
}

function framingEnvelope(stack, pitch) {
  const center = new THREE.Box3().setFromObject(stack).getCenter(new THREE.Vector3());
  const eye = new THREE.Vector3(0, Math.sin(pitch), Math.cos(pitch));
  const up = new THREE.Vector3(0, eye.z, -eye.y);
  const sample = new THREE.Vector3();
  const points = [];
  stack.traverse((object) => {
    const positions = object.geometry?.getAttribute("position");
    if (!positions || object.isInstancedMesh) return;
    for (let i = 0; i < positions.count; i += 3) {
      sample.fromBufferAttribute(positions, i).applyMatrix4(object.matrixWorld).sub(center);
      points.push(Math.abs(sample.x), sample.dot(up), sample.dot(eye));
    }
  });
  return { center, eye, points };
}

function fitDistance(camera, { points, center, eye }) {
  const tanY = .82 * Math.tan(THREE.MathUtils.degToRad(camera.fov / 2));
  const tanX = tanY * camera.aspect;
  let distance = 0;
  for (let i = 0; i < points.length; i += 3) {
    distance = Math.max(distance, points[i + 2] + Math.max(points[i] / tanX, Math.abs(points[i + 1]) / tanY));
  }
  let lowest = Infinity, highest = -Infinity;
  for (let i = 0; i < points.length; i += 3) {
    const y = points[i + 1] / (distance - points[i + 2]);
    lowest = Math.min(lowest, y);
    highest = Math.max(highest, y);
  }
  return { distance, targetY: center.y + (lowest + highest) * .5 * distance / eye.z };
}

export function mountBurgerShowcase(figure, signal, fallback) {
  const renderer = new THREE.WebGLRenderer({ antialias: true, alpha: false, powerPreference: "default" });
  const canvas = renderer.domElement;
  const still = document.createElement("canvas");
  const stillContext = still.getContext("2d");
  const scene = new THREE.Scene();
  let resize, frame, started, finished = false, ready = false;

  function dispose() {
    cancelAnimationFrame(frame);
    resize?.disconnect();
    canvas.remove();
    still.remove();
    disposeScene(scene);
    renderer.dispose();
    renderer.forceContextLoss();
  }
  signal.addEventListener("abort", dispose, { once: true });
  canvas.addEventListener("webglcontextlost", fallback, { signal });
  canvas.className = "burger-motion__canvas";
  canvas.setAttribute("aria-hidden", "true");
  still.className = "burger-motion__canvas burger-motion__still";
  still.setAttribute("aria-hidden", "true");
  renderer.toneMapping = THREE.ACESFilmicToneMapping;
  renderer.toneMappingExposure = 1.08;
  scene.background = new THREE.Color(BACKGROUND);
  scene.environment = studioEnvironment();
  scene.environmentIntensity = .78;
  studioLighting(scene);

  const { griddle, spatula, base, patty, lower, cheese, pickles, onion, tomato, upper, bun } = makeIngredients();
  const stack = new THREE.Group();
  const steam = vapor();
  const shadow = contactShadow();
  const toppings = [
    { object: cheese, height: .994, leanX: -.18, leanZ: .12 },
    { object: pickles, height: 1.07, leanX: .13, leanZ: -.24 },
    { object: onion, height: 1.157, leanX: -.12, leanZ: .19 },
    { object: tomato, height: 1.248, leanX: .19, leanZ: -.16 },
    { object: upper, height: 1.385, leanX: .18, leanZ: .18 },
    { object: bun, height: 1.461, leanX: -.14, leanZ: -.18 },
  ];
  stack.add(base, lower, patty, ...toppings.map(({ object }) => object));
  scene.add(shadow, griddle, stack, spatula, steam);

  const finalPattyY = .794;
  const camera = new THREE.PerspectiveCamera(34, 1, .1, 40);
  const pitch = THREE.MathUtils.degToRad(12.5);
  base.position.y = 0;
  lower.position.y = .522;
  patty.position.y = finalPattyY;
  for (const { object, height } of toppings) object.position.y = height;
  const framing = framingEnvelope(stack, pitch);
  let fit, lastWidth, lastHeight, lastDensity, previousFrame;
  const gl = renderer.getContext();
  const rendererInfo = gl.getExtension("WEBGL_debug_renderer_info");
  const rendererName = rendererInfo ? gl.getParameter(rendererInfo.UNMASKED_RENDERER_WEBGL) : "";
  let renderScale = /SwiftShader|llvmpipe|Software Rasterizer/i.test(rendererName) ? .67 : 1;
  let slowFrames = 0;

  function pose(time) {
    const travel = interval(time, LIFT, IMPACT);
    const airtime = 4 * travel * (1 - travel);
    const landed = Math.max(0, time - IMPACT);
    const landedBounce = landed <= .55 ? Math.exp(-9 * landed) * Math.sin(20 * landed) : 0;
    const griddleExit = smooth(interval(time, 1.2, 1.88));
    griddle.visible = griddleExit < 1;
    griddle.position.set(-4.9 * griddleExit, .17 * griddleExit, -.45 * griddleExit);
    griddle.rotation.z = -.19 * griddleExit;
    steam.visible = time < 1.37;
    steam.material.uniforms.uTime.value = time;
    steam.material.uniforms.uOpacity.value = .135 * (.57 + smooth(interval(time, 0, .25)) * .43) * (1 - smooth(interval(time, .86, 1.37)));

    const slideIn = smooth(interval(time, .47, LIFT));
    const swing = smooth(interval(time, LIFT, 1.12));
    const exit = smooth(interval(time, 1.07, 1.48));
    spatula.visible = time >= .47 && exit < 1;
    spatula.position.set(lerp(4.95, .51, slideIn) + 4.66 * exit, .14 + .57 * swing - .28 * exit, .12);
    spatula.rotation.z = -.075 - .28 * swing + .19 * exit;
    spatula.rotation.y = -.18 + .12 * slideIn - .08 * exit;

    const baseArrival = smooth(interval(time, 1.42, 1.99));
    base.visible = lower.visible = time >= 1.42;
    base.position.set(.59 * (1 - baseArrival), -.75 * (1 - baseArrival), -.75 * (1 - baseArrival));
    lower.position.copy(base.position);
    lower.position.y += .522 + .014 * landedBounce;
    patty.position.set(-.13 * airtime, lerp(.364, finalPattyY, travel) + 2.14 * airtime + .11 * landedBounce, .09 * airtime);
    patty.rotation.x = travel * Math.PI * 2;
    patty.rotation.z = -.17 * airtime + .054 * landedBounce;
    patty.scale.y = 1 - .11 * Math.max(0, landedBounce);

    toppings.forEach(({ object, height, leanX, leanZ }, index) => {
      const start = IMPACT + index * STAGGER;
      const t = time - start;
      const drop = clamp(t / .42, 0, 1);
      const settle = Math.max(0, t - .42);
      const rebound = settle > 0 && settle < .52 ? Math.exp(-8 * settle) * Math.sin(19 * settle) : 0;
      const offset = 1 - smooth(drop);
      object.visible = t >= 0;
      object.position.set(offset * leanZ * .59, height + (1.29 + index * .045) * (1 - drop ** 1.78) + .092 * rebound, -.12 * offset);
      object.rotation.set(leanX * offset + .11 * rebound, offset * leanZ * .38, leanZ * offset - .074 * rebound);
      if (object === cheese) object.morphTargetInfluences[0] = settle > 0 ? clamp(spring(settle, 14, 17), 0, 1) : 1;
    });

    const assemble = smooth(interval(time, 1.62, 2.85));
    const flightFollow = 1.25 * airtime;
    const look = lerp(.54, fit.targetY, assemble) + flightFollow;
    const shot = fit.distance * lerp(.98, 1, assemble) + .16 * airtime;
    camera.position.set(framing.center.x, look + shot * framing.eye.y, framing.center.z + shot * framing.eye.z);
    camera.lookAt(framing.center.x, look, framing.center.z);
    shadow.material.opacity = lerp(.67, .92, baseArrival);
    renderer.render(scene, camera);
  }

  function holdFinalFrame() {
    pose(DURATION);
    if (stillContext) {
      // Copy the rendered 3D frame before WebGL releases its drawing buffer.
      still.width = canvas.width;
      still.height = canvas.height;
      stillContext.drawImage(canvas, 0, 0);
    }
    figure.dataset.motion = "burger-final";
  }

  function measure(holding = false) {
    const width = canvas.clientWidth || figure.clientWidth;
    const height = canvas.clientHeight || figure.clientHeight;
    if (!width || !height) return;
    const maxDensity = Math.min(devicePixelRatio || 1, 1.4, Math.sqrt(620000 / (width * height)));
    const density = maxDensity * (holding ? 1 : renderScale);
    if (lastWidth === width && lastHeight === height && lastDensity === density) return;
    lastWidth = width;
    lastHeight = height;
    lastDensity = density;
    renderer.setPixelRatio(density);
    renderer.setSize(width, height, false);
    camera.aspect = width / height;
    camera.updateProjectionMatrix();
    fit = fitDistance(camera, framing);
    steam.material.uniforms.uHeight.value = height * density * 1.9;
  }

  function draw(now) {
    if (signal.aborted) return;
    if (!fit) measure();
    if (fit) {
      started ??= now;
      const time = Math.min((now - started) / 1000, DURATION);
      if (time === DURATION) {
        finished = true;
        measure(true);
        holdFinalFrame();
        return;
      }
      // Spend less on pixel shading if this device misses several frame budgets.
      if (previousFrame !== undefined && now - previousFrame > 22) slowFrames += now - previousFrame > 50 ? 3 : 1;
      else slowFrames = Math.max(0, slowFrames - 1);
      if (slowFrames >= 5 && renderScale > .59) {
        renderScale = Math.max(.59, renderScale * .8);
        slowFrames = 0;
        measure();
      }
      previousFrame = now;
      pose(time);
    }
    frame = requestAnimationFrame(draw);
  }

  function replay() {
    if (signal.aborted || !ready) return;
    cancelAnimationFrame(frame);
    started = undefined;
    previousFrame = undefined;
    slowFrames = 0;
    finished = false;
    measure();
    figure.dataset.motion = "burger";
    frame = requestAnimationFrame(draw);
  }

  figure.append(canvas, still);
  resize = new ResizeObserver(() => {
    measure(finished);
    if (finished && fit) holdFinalFrame();
  });
  resize.observe(figure);
  measure();
  renderer.compileAsync(scene, camera).then(() => {
    if (signal.aborted) return;
    ready = true;
    replay();
  }, () => { if (!signal.aborted) fallback(); });
  return replay;
}
