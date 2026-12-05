import * as THREE from "./vendor/three.module.min.js";

const TAU = Math.PI * 2;
const UP = new THREE.Vector3(0, 1, 0);
const { clamp, lerp } = THREE.MathUtils;

function randomSource(seed) {
  return () => {
    seed = (Math.imul(seed, 1664525) + 1013904223) >>> 0;
    return seed / 4294967296;
  };
}

function noiseField(size, seed) {
  const random = randomSource(seed);
  const values = Float32Array.from({ length: size ** 2 }, random);
  return (u, v) => {
    const x = u * size, y = v * size;
    const i = Math.floor(x), j = Math.floor(y);
    const a = x - i, b = y - j;
    const s = a * a * (3 - 2 * a), t = b * b * (3 - 2 * b);
    const upper = (j % size) * size, lower = ((j + 1) % size) * size;
    return lerp(
      lerp(values[upper + i % size], values[upper + (i + 1) % size], s),
      lerp(values[lower + i % size], values[lower + (i + 1) % size], s), t,
    );
  };
}

function textureSurface(size) {
  const canvas = document.createElement("canvas");
  canvas.width = canvas.height = size;
  return canvas.getContext("2d");
}

function canvasMap(context, colorSpace = THREE.NoColorSpace) {
  const texture = new THREE.CanvasTexture(context.canvas);
  texture.colorSpace = colorSpace;
  texture.anisotropy = 4;
  return texture;
}

// Palette values are encoded in sRGB. The two scalar maps stay in linear space.
function foodMaps({ seed, dark, light, roughness, grain, pattern, draw, size = 256 }) {
  const color = textureSurface(size), height = textureSurface(size), rough = textureSurface(size);
  const albedo = color.createImageData(size, size), bump = height.createImageData(size, size);
  const gloss = rough.createImageData(size, size);
  const broad = noiseField(8, seed), medium = noiseField(34, seed + 1);
  const fine = noiseField(109, seed + 2), random = randomSource(seed + 3);
  for (let y = 0; y < size; y += 1) {
    for (let x = 0; x < size; x += 1) {
      const u = x / size, v = y / size;
      const clouds = broad(u, v), flecks = medium(u, v), pores = fine(u, v);
      const detail = pattern ? pattern(u, v, flecks) : 0;
      const value = clamp(.2 + clouds * .35 + flecks * .36 + (pores - .5) * grain + detail, 0, 1);
      const elevation = 122 + flecks * 34 + (pores - .5) * grain * 160 + detail * 38 + (random() - .5) * 12;
      const matte = clamp(roughness + (flecks - .5) * .23 - detail * .08, .05, .95) * 255;
      const index = (y * size + x) * 4;
      for (let channel = 0; channel < 3; channel += 1) {
        albedo.data[index + channel] = lerp(dark[channel], light[channel], value);
        bump.data[index + channel] = elevation;
        gloss.data[index + channel] = matte;
      }
      albedo.data[index + 3] = bump.data[index + 3] = gloss.data[index + 3] = 255;
    }
  }
  color.putImageData(albedo, 0, 0);
  height.putImageData(bump, 0, 0);
  rough.putImageData(gloss, 0, 0);
  draw?.(color, height, size);
  return { map: canvasMap(color, THREE.SRGBColorSpace), bumpMap: canvasMap(height), roughnessMap: canvasMap(rough) };
}

function material(texture, settings) {
  return new THREE.MeshPhysicalMaterial({ ...foodMaps(texture), ...settings });
}

function mesh(geometry, surface, name) {
  const object = new THREE.Mesh(geometry, surface);
  object.name = name;
  return object;
}

function lathe(profile, slices = 72) {
  return new THREE.LatheGeometry(profile.map(([x, y]) => new THREE.Vector2(x, y)), slices);
}

function deform(geometry, edit) {
  const position = geometry.attributes.position;
  const point = new THREE.Vector3();
  for (let i = 0; i < position.count; i += 1) {
    point.fromBufferAttribute(position, i);
    edit(point);
    position.setXYZ(i, point.x, point.y, point.z);
  }
  geometry.computeVertexNormals();
  return geometry;
}

function bunCrust(seed, upper) {
  return material({
    seed, size: 384, dark: upper ? [105, 36, 8] : [120, 48, 13],
    light: upper ? [245, 145, 56] : [252, 174, 92], roughness: upper ? .28 : .45, grain: .48,
    pattern: (u, v, n) => .24 * v - .12 + .10 * Math.cos(u * TAU * 5 + n * 3) * v - Math.max(0, n - .61) * .53,
  }, { roughness: 1, bumpScale: .031, clearcoat: upper ? .4 : .1, clearcoatRoughness: .32, specularIntensity: .79 });
}

function bunBase() {
  const group = new THREE.Group();
  group.name = "Pan brioche inferior";
  const crust = lathe([[0, .025], [1.06, .025], [1.22, .038], [1.38, .085], [1.49, .16], [1.53, .24], [1.52, .32], [1.46, .41], [1.35, .465], [1.24, .472], [0, .472]]);
  group.add(mesh(crust, bunCrust(67, false), "Corteza tostada"));
  const crumb = mesh(new THREE.CircleGeometry(1.345, 64), material({
    seed: 399, dark: [158, 93, 38], light: [255, 231, 164], roughness: .7, grain: .44,
    pattern: (u, v, noise) => -.38 * Math.max(0, noise - .48) * 2,
  }, { bumpScale: .065 }), "Miga del pan");
  crumb.rotation.x = -Math.PI / 2;
  crumb.position.y = .474;
  group.add(crumb);
  return group;
}

function domePoint(theta, azimuth, target) {
  const radius = 1.56 * Math.sin(theta);
  const lobe = 1 + (.018 * Math.sin(3 * azimuth) + .012 * Math.cos(5 * azimuth)) * Math.sin(theta);
  return target.set(radius * Math.cos(azimuth) * lobe,
    .105 + 1.015 * Math.cos(theta), radius * Math.sin(azimuth) * lobe * .98);
}

function bunTop() {
  const group = new THREE.Group();
  group.name = "Tapa de brioche y sésamo 3D";
  const profile = [[0, .012], [1.23, .012], [1.43, .027], [1.53, .065]];
  for (let band = 24; band >= 0; band -= 1) {
    const theta = band / 24 * Math.PI / 2;
    profile.push([1.56 * Math.sin(theta), .105 + 1.015 * Math.cos(theta)]);
  }
  const cap = deform(lathe(profile, 88), (point) => {
    const rad = Math.atan2(point.z, point.x);
    const lobe = 1 + (.018 * Math.sin(3 * rad) + .012 * Math.cos(5 * rad)) * Math.min(1, Math.hypot(point.x, point.z) / 1.56);
    point.x *= lobe;
    point.z *= lobe * .98;
  });
  group.add(mesh(cap, bunCrust(184, true), "Cúpula barnizada"));

  const seed = deform(new THREE.SphereGeometry(1, 10, 7), (point) => {
    point.x *= .73 - point.z * .25;
    point.y *= .45;
  });
  const seedMaterial = new THREE.MeshPhysicalMaterial({ color: 0xffffff, roughness: .51, clearcoat: .12 });
  const sesame = new THREE.InstancedMesh(seed, seedMaterial, 176);
  sesame.name = "Semillas de sésamo";
  const random = randomSource(782);
  const transform = new THREE.Object3D(), normal = new THREE.Vector3(), tint = new THREE.Color();
  for (let i = 0; i < sesame.count; i += 1) {
    const theta = Math.acos(.22 + .78 * (i + random()) / sesame.count);
    const angle = (i * 2.399963 + (random() - .5) * .53) % TAU;
    domePoint(theta, angle, transform.position);
    normal.set(transform.position.x / 1.56 ** 2, (transform.position.y - .105) / 1.015 ** 2, transform.position.z / 1.529 ** 2).normalize();
    transform.position.addScaledVector(normal, .014);
    transform.quaternion.setFromUnitVectors(UP, normal);
    transform.rotateY(random() * TAU);
    transform.scale.set(.047 + .012 * random(), .034, .052 + .022 * random());
    transform.updateMatrix();
    sesame.setMatrixAt(i, transform.matrix);
    tint.setHSL(.085 + random() * .045, .46 + random() * .13, .55 + random() * .21, THREE.SRGBColorSpace);
    sesame.setColorAt(i, tint);
  }
  group.add(sesame);
  return group;
}

function patty() {
  const core = lathe([[0, -.18], [.23, -.176], [.48, -.18], [.78, -.185], [1.11, -.18], [1.35, -.123], [1.456, -.077], [1.50, -.02], [1.49, .05], [1.427, .117], [1.32, .154], [1.14, .171], [.87, .191], [.65, .185], [.48, .183], [.27, .182], [.12, .184], [0, .185]], 100);
  deform(core, (p) => {
    const r = Math.hypot(p.x, p.z), a = Math.atan2(p.z, p.x);
    const perturb = 1 + .038 * Math.cos(7 * a) + .025 * Math.sin(13 * a + p.y * 15) + .016 * Math.cos(27 * a);
    p.x *= perturb;
    p.z *= perturb * .975;
    p.y += Math.min(1, r ** 2) * (.028 * Math.sin(a * 9 + r * 6) + .013 * Math.cos(a * 23 + r * 9));
  });
  const uv = core.attributes.uv, positions = core.attributes.position;
  for (let i = 0; i < uv.count; i += 1) {
    uv.setXY(i, .5 + positions.getX(i) / 3.35 + positions.getY(i) * .12,
      .5 + positions.getZ(i) / 3.35 + positions.getY(i) * .25);
  }
  return mesh(core, material({
    seed: 47, size: 384, dark: [23, 8, 4], light: [151, 81, 43], roughness: .35, grain: .71,
    pattern: (u, v, n) => -.37 * Math.pow(Math.max(0, Math.sin((v + u * .21) * 39 + n * .65)), 14) - .31 * Math.max(0, .48 - n),
  }, { bumpScale: .057, roughness: 1, clearcoat: .19, clearcoatRoughness: .39, specularIntensity: .67 }), "Carne smash con marcas de parrilla");
}

function cheese() {
  const rings = 14, slices = 80, points = [], morph = [], uvs = [], indices = [];
  const thickness = .045;
  const sideLength = (rings + 1) * (slices + 1);
  for (let side = 0; side < 2; side += 1) {
    for (let ring = 0; ring <= rings; ring += 1) {
      const r = ring / rings;
      for (let i = 0; i <= slices; i += 1) {
        const a = i / slices * TAU, x = Math.cos(a), z = Math.sin(a);
        const reach = 1.39 / (Math.abs(x) ** 5 + Math.abs(z) ** 5) ** .2;
        const corner = Math.abs(Math.sin(a * 2)) ** 8;
        const wave = Math.sin(a * 6 - .3) * .022 * r ** 3;
        const y = (1 - side) * thickness + wave;
        const overhang = THREE.MathUtils.smoothstep(r * reach, 1.43, 1.72);
        const dip = r ** 7 * .035 + overhang * corner * .32;
        points.push(r * reach * x, y - dip, r * reach * z);
        morph.push(r * reach * x, y - dip * .09, r * reach * z);
        uvs.push(.5 + r * reach * x / 3.6, .5 + r * reach * z / 3.6);
      }
    }
  }
  for (let ring = 0; ring < rings; ring += 1) {
    for (let i = 0; i < slices; i += 1) {
      const a = ring * (slices + 1) + i, b = a + slices + 1;
      indices.push(a, a + 1, b, a + 1, b + 1, b);
      indices.push(a + sideLength, b + sideLength, a + 1 + sideLength, a + 1 + sideLength, b + sideLength, b + 1 + sideLength);
    }
  }
  for (let i = 0; i < slices; i += 1) {
    const a = rings * (slices + 1) + i, b = a + sideLength;
    indices.push(a, a + 1, b + 1, a, b + 1, b);
  }
  const geometry = new THREE.BufferGeometry();
  geometry.setAttribute("position", new THREE.Float32BufferAttribute(points, 3));
  geometry.setAttribute("uv", new THREE.Float32BufferAttribute(uvs, 2));
  geometry.setIndex(indices);
  geometry.computeVertexNormals();
  geometry.morphAttributes.position = [new THREE.Float32BufferAttribute(morph, 3)];
  return mesh(geometry, material({
    seed: 15, dark: [208, 94, 1], light: [255, 167, 0], roughness: .25, grain: .12,
    pattern: (u, v) => .12 * Math.sin((u + v) * 13),
  }, { bumpScale: .016, roughness: 1, clearcoat: .39, clearcoatRoughness: .26, specularIntensity: .68 }), "Cheddar fundido #FFA700");
}

function leafVeins(color, height, size) {
  for (const [ctx, gray] of [[color, false], [height, true]]) {
    const middle = size / 2;
    ctx.lineCap = "round";
    ctx.strokeStyle = gray ? "#bebebe" : "#9aba645c";
    ctx.lineWidth = 3.2;
    ctx.beginPath();
    ctx.moveTo(size * .16, middle + 13);
    ctx.bezierCurveTo(middle, middle - 9, size * .74, middle + 5, size * .97, middle - 9);
    ctx.stroke();
    const random = randomSource(599);
    for (let i = 0; i < 13; i += 1) {
      const x = size * .22 + i * size * .047;
      for (const direction of [-1, 1]) {
        const length = (27 + random() * 61) * Math.sin(i / 16 * Math.PI + .32);
        ctx.strokeStyle = gray ? "#b4b4b4" : "#b4d47b50";
        ctx.lineWidth = 1.2 + random() * .85;
        ctx.beginPath();
        ctx.moveTo(x, middle);
        ctx.quadraticCurveTo(x + 8, middle + direction * length * .61, x + 22, middle + direction * length);
        ctx.stroke();
      }
    }
  }
}

function leafGeometry(radius, phase) {
  const rings = 20, segments = 100, position = [], uv = [], indices = [];
  for (let ring = 0; ring <= rings; ring += 1) {
    const q = ring / rings;
    for (let i = 0; i <= segments; i += 1) {
      const a = i / segments * TAU;
      const edge = 1 + .046 * Math.cos(a * 9 + phase) + .028 * Math.sin(a * 19 + phase) + .019 * Math.sin(a * 32);
      const x = q * radius * edge * Math.cos(a), z = .94 * q * radius * edge * Math.sin(a);
      const waves = (.115 * Math.sin(a * 7 + 2.5 * q + phase) + .051 * Math.cos(a * 17 - 3.5 * q) + .018 * Math.sin(a * 29)) * q ** 4;
      position.push(x, .053 + waves - q ** 3 * .092 + Math.sin(q * 15 - a * 4) * .022 * q, z);
      uv.push(.5 + x / (radius * 2.3), .5 + z / (radius * 2.3));
      if (ring < rings && i < segments) {
        const at = ring * (segments + 1) + i, next = at + segments + 1;
        indices.push(at, at + 1, next, at + 1, next + 1, next);
      }
    }
  }
  const geometry = new THREE.BufferGeometry();
  geometry.setAttribute("position", new THREE.Float32BufferAttribute(position, 3));
  geometry.setAttribute("uv", new THREE.Float32BufferAttribute(uv, 2));
  geometry.setIndex(indices);
  geometry.computeVertexNormals();
  return geometry;
}

function lettuce() {
  const surface = material({
    seed: 445, dark: [11, 43, 3], light: [103, 153, 33], roughness: .39, grain: .32, draw: leafVeins,
    pattern: (u, v, n) => .57 * Math.hypot(u - .43, v - .52) + .09 * Math.cos(u * 36 + v * 43 + n * 3) - .2,
  }, { bumpScale: .043, roughness: 1, clearcoat: .30, clearcoatRoughness: .35, sheen: .23, sheenColor: new THREE.Color(0xaecf43), specularIntensity: .57, side: THREE.DoubleSide });
  const lower = new THREE.Group(), upper = new THREE.Group();
  lower.name = "Lechuga inferior";
  upper.name = "Lechuga superior";
  lower.scale.set(.95, .64, .95);
  const broad = leafGeometry(1.68, .25), frill = leafGeometry(1.58, 1.6);
  for (const [group, turn] of [[lower, 1.0], [upper, .12]]) {
    const leaf = mesh(broad, surface, "Hoja ondulada");
    leaf.rotation.y = turn;
    const secondary = mesh(frill, surface, "Hoja superpuesta");
    secondary.rotation.y = turn + 2.4;
    secondary.position.y = .075;
    group.add(leaf, secondary);
  }
  return { lower, upper };
}

function sliceTop(color, height, size, tomato) {
  const center = size / 2;
  const random = randomSource(tomato ? 211 : 533);
  for (const [ctx, bump] of [[color, false], [height, true]]) {
    const rim = ctx.createRadialGradient(center, center, size * .2, center, center, center);
    rim.addColorStop(0, bump ? "#8a8a8a22" : tomato ? "#db40201a" : "#b5ae5b22");
    rim.addColorStop(.83, bump ? "#cccccc28" : tomato ? "#f74a2830" : "#c1ba773a");
    rim.addColorStop(1, bump ? "#343434b0" : tomato ? "#872011a0" : "#32391fb5");
    ctx.fillStyle = rim;
    ctx.fillRect(0, 0, size, size);
    const sections = tomato ? 6 : 3;
    for (let i = 0; i < sections; i += 1) {
      const a = i / sections * TAU + .21;
      const r = size * (tomato ? .238 : .168);
      ctx.fillStyle = bump ? "#44444470" : tomato ? "#a822168f" : "#90925492";
      ctx.beginPath();
      ctx.ellipse(center + r * Math.cos(a), center + r * Math.sin(a), size * .13, size * .072, a + 1.53, 0, TAU);
      ctx.fill();
      for (let j = 0; j < 10; j += 1) {
        const angle = a + (random() - .5) * .75;
        const d = r * (.63 + random() * .88);
        ctx.fillStyle = bump ? "#dadadaa0" : tomato ? "#f8d28bc5" : "#d3d09b9c";
        ctx.beginPath();
        ctx.ellipse(center + d * Math.cos(angle), center + d * Math.sin(angle), size * (.008 + random() * .008), size * .008, angle + (random() - .5) * 2, 0, TAU);
        ctx.fill();
      }
    }
  }
}

function vegetableSlices(tomato) {
  const group = new THREE.Group();
  group.name = tomato ? "Rodajas de tomate" : "Pepinillos estriados";
  const roughness = tomato ? .15 : .33;
  const dark = tomato ? [151, 25, 8] : [52, 63, 24], light = tomato ? [252, 91, 49] : [151, 151, 70];
  const side = material({ seed: 890, dark, light, roughness, grain: .30,
    pattern: (u, v) => tomato ? .10 * Math.sin(v * 8) : .17 * Math.sin(u * TAU * 22) + .12 * Math.sin(v * 7),
  }, { bumpScale: tomato ? .022 : .07, clearcoat: tomato ? .6 : .45, clearcoatRoughness: .2 });
  const face = material({ seed: 99, dark, light, roughness, grain: .50,
    draw: (color, height, size) => sliceTop(color, height, size, tomato),
  }, {
    bumpScale: .037, clearcoat: tomato ? .6 : .48, clearcoatRoughness: .17,
    transparent: !tomato, opacity: tomato ? 1 : .94, sheen: tomato ? 0 : .25,
    sheenColor: new THREE.Color(0xbabe62),
  });
  const radius = tomato ? .72 : .425, thick = tomato ? .145 : .118;
  const geometry = deform(new THREE.CylinderGeometry(radius, radius * .98, thick, 64, tomato ? 2 : 4), (p) => {
    const angle = Math.atan2(p.z, p.x), distance = Math.hypot(p.x, p.z);
    const riffle = 1 + (tomato ? .018 * Math.cos(angle * 7) : .046 * Math.sin(angle * 22 + p.y * 11));
    p.x *= riffle;
    p.z *= riffle * (tomato ? .94 : .87);
    p.y += Math.min(1, distance / radius) * .012 * Math.sin(angle * 5);
  });
  const placement = tomato ? [[-.61, .55, -.11], [.63, .43, .12], [.09, -.58, .1]] :
    [[-1.03, .18, -.13], [-.41, .78, .12], [.43, .83, -.17], [1.05, .17, .17], [.22, -.35, .07]];
  const slices = new THREE.InstancedMesh(geometry, [side, face, face], placement.length);
  slices.name = tomato ? "Pulpa y semillas" : "Discos de pepinillo";
  const transform = new THREE.Object3D();
  placement.forEach(([x, z, lean], index) => {
    transform.position.set(x, Math.max(0, lean) * .32, z);
    transform.rotation.set(lean * .57, x + z, lean);
    transform.updateMatrix();
    slices.setMatrixAt(index, transform.matrix);
  });
  group.add(slices);
  return group;
}

function onion() {
  const group = new THREE.Group();
  group.name = "Aros de cebolla morada";
  const purple = material({ seed: 208, dark: [73, 22, 53], light: [176, 68, 119], roughness: .36, grain: .19 }, { bumpScale: .025, clearcoat: .3 });
  const white = material({ seed: 212, dark: [169, 101, 147], light: [252, 226, 225], roughness: .42, grain: .17 }, { bumpScale: .014 });
  const placement = [[-.57, .52, .65, -.09], [.59, .43, .64, .12], [.12, -.47, .61, .05]];
  const transform = new THREE.Object3D();
  for (const [scale, tube, surface] of [[1, .055, purple], [.89, .052, white], [.76, .03, purple], [.69, .026, white]]) {
    const geometry = new THREE.TorusGeometry(scale, tube / .65, 8, 48);
    geometry.scale(1, .93, .71);
    geometry.rotateX(-Math.PI / 2);
    const rings = new THREE.InstancedMesh(geometry, surface, placement.length);
    rings.name = "Anillos concéntricos de cebolla";
    placement.forEach(([x, z, radius, angle], index) => {
      transform.position.set(x, .018, z);
      transform.rotation.set(0, 0, angle);
      transform.scale.setScalar(radius);
      transform.updateMatrix();
      rings.setMatrixAt(index, transform.matrix);
    });
    group.add(rings);
  }
  return group;
}

function roundedShape(length, width, radius) {
  const shape = new THREE.Shape(), x = length / 2, z = width / 2;
  shape.moveTo(-x + radius, -z);
  shape.lineTo(x - radius, -z);
  shape.quadraticCurveTo(x, -z, x, -z + radius);
  shape.lineTo(x, z - radius);
  shape.quadraticCurveTo(x, z, x - radius, z);
  shape.lineTo(-x + radius, z);
  shape.quadraticCurveTo(-x, z, -x, z - radius);
  shape.lineTo(-x, -z + radius);
  shape.quadraticCurveTo(-x, -z, -x + radius, -z);
  return shape;
}

function flatMetal(length, width, depth, bevel, radius, surface, name) {
  const geometry = new THREE.ExtrudeGeometry(roundedShape(length, width, radius), {
    depth, bevelEnabled: true, bevelThickness: bevel, bevelSize: bevel, bevelSegments: 2, curveSegments: 8,
  });
  geometry.rotateX(-Math.PI / 2);
  const uv = geometry.attributes.uv;
  for (let i = 0; i < uv.count; i += 1) uv.setXY(i, uv.getX(i) / length + .5, uv.getY(i) / width + .5);
  return mesh(geometry, surface, name);
}

function kitchenTools() {
  const brushed = (seed, dark, light) => material({
    seed, dark, light, roughness: .35, grain: .30,
    pattern: (u, v, n) => .13 * Math.sin(v * 780 + u * 12 + n * .2),
  }, { metalness: .8, roughness: 1, bumpScale: .017, envMapIntensity: 1.18 });
  const griddle = flatMetal(4.9, 3.65, .115, .04, .26, brushed(443, [22, 24, 25], [72, 73, 72]), "Plancha de acero cepillado");
  const spatula = new THREE.Group();
  spatula.name = "Espátula biselada";
  const steel = brushed(124, [108, 111, 112], [210, 212, 211]);
  const blade = flatMetal(1.82, 1.02, .025, .032, .18, steel, "Pala de acero");
  blade.position.x = -.6;
  const shaft = mesh(new THREE.CylinderGeometry(.051, .065, 1.35, 14), steel, "Varilla");
  shaft.rotation.z = -Math.PI / 2;
  shaft.position.set(.86, .09, 0);
  const handle = mesh(new THREE.CapsuleGeometry(.105, .91, 5, 12), new THREE.MeshStandardMaterial({ color: 0x25211f, roughness: .46 }), "Mango");
  handle.rotation.z = -Math.PI / 2;
  handle.position.set(1.77, .14, 0);
  spatula.add(blade, shaft, handle);
  return { griddle, spatula };
}

export function makeIngredients() {
  const { griddle, spatula } = kitchenTools();
  const { lower, upper } = lettuce();
  return {
    griddle, spatula, lower, upper, base: bunBase(), patty: patty(), cheese: cheese(),
    pickles: vegetableSlices(false), onion: onion(), tomato: vegetableSlices(true), bun: bunTop(),
  };
}
