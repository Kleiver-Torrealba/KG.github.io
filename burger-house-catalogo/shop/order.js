import { productById, shop } from './catalog.js';

const usdFormatter = new Intl.NumberFormat('en-US', { style: 'currency', currency: 'USD' });
const bsFormatter = new Intl.NumberFormat('es-VE', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
const rateKey = 'burger-house-catalogo.rate';

export const usd = cents => usdFormatter.format(cents / 100);
export const bolivars = (cents, rate) => 'Bs. ' + bsFormatter.format(Math.round(cents * Math.round(rate * 100) / 100) / 100);
export const dual = (cents, rate) => usd(cents) + ' / ' + bolivars(cents, rate);

export function parseRate(value) {
  const text = value.trim();
  if (!/^\d{1,7}(?:[.,]\d{1,2})?$/.test(text)) return null;
  const rate = Number(text.replace(',', '.'));
  return rate > 0 && rate <= 1_000_000 ? rate : null;
}

export function loadRate() {
  try {
    return parseRate(localStorage.getItem(rateKey) ?? '') ?? shop.rate;
  } catch {
    return shop.rate;
  }
}

export function saveRate(rate) {
  try {
    localStorage.setItem(rateKey, String(rate));
  } catch {
    // Private sessions can still use the rate for the current page.
  }
}

export function linePrice(line) {
  const product = productById.get(line.productId);
  return product.cents + product.extras.reduce((sum, extra) =>
    sum + (line.extras.includes(extra.name) ? extra.cents : 0), 0);
}

export const subtotal = lines => lines.reduce((sum, line) => sum + line.quantity * linePrice(line), 0);

export function modifications(line) {
  const product = productById.get(line.productId);
  const extras = product.extras.filter(extra => line.extras.includes(extra.name));
  return [
    extras.length ? 'Extras: ' + extras.map(extra => extra.name + ' (+' + usd(extra.cents) + ')').join(', ') : '',
    line.remove.length ? 'Sin ' + line.remove.join(', ') : '',
  ].filter(Boolean);
}

export function makeCart() {
  const lines = [];
  return {
    lines,
    add(productId, quantity = 1, extras = [], remove = []) {
      const key = JSON.stringify([productId, extras, remove]);
      const oldLine = lines.find(line => line.key === key);
      if (oldLine) oldLine.quantity = Math.min(99, oldLine.quantity + quantity);
      else lines.push({ key, productId, quantity, extras, remove });
    },
    change(key, delta) {
      const index = lines.findIndex(line => line.key === key);
      if (index < 0) return;
      const line = lines[index];
      line.quantity = Math.min(99, line.quantity + delta);
      if (line.quantity <= 0) lines.splice(index, 1);
    },
  };
}

// Keep the same reference while the current cart is edited or reviewed.
export const newOrderNumber = () => '#BS-' + (100 + crypto.getRandomValues(new Uint32Array(1))[0] % 900);

function plainText(value) {
  return value.trim().replace(/[\r\n]+/g, ', ').replace(/[*_`~]/g, '');
}

export function makeTicket(lines, rate, order, number) {
  const total = subtotal(lines);
  const isDelivery = order.method === 'Delivery';
  return [
    '🍔 *Burger House Naguanagua*',
    '🧾 *Pedido ' + number + '*',
    '',
    ...lines.flatMap(line => [
      '• ' + line.quantity + ' × ' + productById.get(line.productId).name + ' · ' + usd(linePrice(line) * line.quantity),
      ...modifications(line).map(detail => '   ↳ ' + detail),
    ]),
    '',
    'Subtotal: ' + dual(total, rate),
    '*Total USD: ' + usd(total) + '*',
    '*Total Bs.: ' + bolivars(total, rate) + '*',
    'Tasa referencial: ' + bsFormatter.format(rate) + ' Bs./$',
    '',
    '👤 Cliente: ' + plainText(order.customer),
    '📍 Entrega: ' + (isDelivery ? 'Delivery' : 'Pick-up (Retiro en local)'),
    isDelivery ? 'Dirección / zona: ' + plainText(order.address) : 'Sede: ' + order.location,
    '💵 Pago al recibir: ' + order.payment,
    ...(isDelivery ? ['', 'Por favor, confirma el costo del delivery.'] : []),
  ].join('\n');
}

export function whatsappUrl(message) {
  const base = 'https://wa.me/' + shop.whatsapp;
  if (!shop.whatsapp) return base + '?text=' + encodeURIComponent(message || 'Demo del catálogo Burger House Naguanagua.');
  return message ? base + '?text=' + encodeURIComponent(message) : base;
}
