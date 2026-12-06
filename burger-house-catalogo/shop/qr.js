// QR Model 2, version 5-L, byte mode, mask 0. This version holds 106 URL bytes
// and needs just one Reed–Solomon block, so no interleaving is necessary.
const size = 37;
const dataWords = 108;
const parityWords = 26;

function multiply(a, b) {
  let result = 0;
  for (let bit = 0; bit < 8; bit++) {
    if (b & 1) result ^= a;
    a = (a << 1) ^ (a & 0x80 ? 0x11d : 0);
    b >>>= 1;
  }
  return result;
}

function reedSolomon(data) {
  let polynomial = [1];
  let root = 1;
  for (let degree = 0; degree < parityWords; degree++) {
    const previous = polynomial;
    polynomial = [1, ...previous.map((coefficient, index) =>
      multiply(coefficient, root) ^ (previous[index + 1] ?? 0))];
    root = multiply(root, 2);
  }
  const remainder = [...data, ...Array(parityWords).fill(0)];
  for (let i = 0; i < data.length; i++) {
    const leading = remainder[i];
    polynomial.forEach((coefficient, offset) => {
      remainder[i + offset] ^= multiply(coefficient, leading);
    });
  }
  return remainder.slice(data.length);
}

function encode(text) {
  const bytes = new TextEncoder().encode(text);
  if (bytes.length > 106) throw new Error('El enlace es muy largo para el QR de mesa. Usa una URL corta.');
  const bits = [];
  function append(value, width) {
    for (let bit = width - 1; bit >= 0; bit--) bits.push((value >>> bit) & 1);
  }
  append(4, 4); // Byte mode.
  append(bytes.length, 8);
  bytes.forEach(value => append(value, 8));
  append(0, 4);
  const data = [];
  for (let i = 0; i < bits.length; i += 8) {
    data.push(bits.slice(i, i + 8).reduce((value, bit) => (value << 1) | bit, 0));
  }
  for (let pad = 0; data.length < dataWords; pad++) data.push(pad % 2 ? 0x11 : 0xec);
  return [...data, ...reedSolomon(data)];
}

function matrix(text) {
  const words = encode(text);
  const modules = Array.from({ length: size }, () => Array(size).fill(null));
  function put(x, y, value) {
    if (x >= 0 && y >= 0 && x < size && y < size) modules[y][x] = Boolean(value);
  }
  function square(cx, cy, radius, colorAtDistance) {
    for (let y = -radius; y <= radius; y++) {
      for (let x = -radius; x <= radius; x++) {
        put(cx + x, cy + y, colorAtDistance(Math.max(Math.abs(x), Math.abs(y))));
      }
    }
  }
  for (let i = 0; i < size; i++) {
    put(6, i, i % 2 === 0);
    put(i, 6, i % 2 === 0);
  }
  for (const [x, y] of [[3, 3], [size - 4, 3], [3, size - 4]]) {
    square(x, y, 4, distance => distance !== 2 && distance !== 4);
  }
  square(30, 30, 2, distance => distance !== 1);

  // The two copies of the BCH-encoded format information for level L, mask 0.
  const format = 0x77c4;
  const formatBit = i => (format >>> i) & 1;
  for (let i = 0; i <= 5; i++) put(8, i, formatBit(i));
  put(8, 7, formatBit(6));
  put(8, 8, formatBit(7));
  put(7, 8, formatBit(8));
  for (let i = 9; i < 15; i++) put(14 - i, 8, formatBit(i));
  for (let i = 0; i < 8; i++) put(size - 1 - i, 8, formatBit(i));
  for (let i = 8; i < 15; i++) put(8, size - 15 + i, formatBit(i));
  put(8, size - 8, true);

  let bit = 0;
  let upward = true;
  for (let right = size - 1; right >= 1; right -= 2) {
    if (right === 6) right = 5;
    for (let row = 0; row < size; row++) {
      const y = upward ? size - 1 - row : row;
      for (const x of [right, right - 1]) {
        if (modules[y][x] !== null) continue;
        const value = ((words[Math.floor(bit / 8)] ?? 0) >>> (7 - bit % 8)) & 1;
        put(x, y, value ^ ((x + y) % 2 === 0));
        bit++;
      }
    }
    upward = !upward;
  }
  return modules;
}

export function qrSvg(text) {
  const modules = matrix(text);
  const edge = size + 8; // Four white modules on every side for scanning.
  const pixels = modules.flatMap((row, y) => row.map((dark, x) =>
    dark ? 'M' + (x + 4) + ' ' + (y + 4) + 'h1v1h-1z' : '')).join('');
  return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 ' + edge + ' ' + edge +
    '" shape-rendering="crispEdges" role="img" aria-label="Código QR del menú">' +
    '<rect width="100%" height="100%" fill="white"/><path fill="black" d="' + pixels + '"/></svg>';
}
