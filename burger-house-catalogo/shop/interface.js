import { categories, locations, products, productById, shop } from './catalog.js';
import { bolivars, dual, linePrice, loadRate, makeCart, makeTicket, modifications, newOrderNumber, parseRate, saveRate, subtotal, usd, whatsappUrl } from './order.js';
import { qrSvg } from './qr.js';

const get = id => document.getElementById(id);
const cart = makeCart();
const cartDialog = get('cart-dialog');
const productDialog = get('product-dialog');
const previewDialog = get('preview-dialog');
const qrDialog = get('qr-dialog');
const productForm = get('product-form');
const orderForm = get('order-form');
const rateInput = get('rate');
const search = get('search');
const feedback = get('feedback');
const rateFormat = new Intl.NumberFormat('es-VE', { minimumFractionDigits: 2, maximumFractionDigits: 2, useGrouping: false });
const reduceMotion = matchMedia('(prefers-reduced-motion: reduce)');
const icon = path => '<svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="' + path + '"/></svg>';
const minusIcon = icon('M6 12h12');
const plusIcon = icon('M6 12h12m-6-6v12');
let rate = loadRate();
let category = 'all';
let selectedProduct;
let orderNumber;
let feedbackTimer;
let qrObjectUrl;

function announce(message) {
  clearTimeout(feedbackTimer);
  feedback.textContent = message;
  feedback.classList.add('visible');
  feedbackTimer = setTimeout(() => feedback.classList.remove('visible'), 2600);
}

function updateHours() {
  const hour = new Date().getHours();
  const open = hour >= shop.opensAt && hour < shop.closesAt;
  const label = open ? 'Abierto ahora' : 'Cerrado. Abre a las 12:00 p. m.';
  const status = get('opening-status');
  status.classList.toggle('is-open', open);
  if (get('opening-label').textContent !== label) get('opening-label').textContent = label;
}

function productImage(product) {
  if (product.photo) return '<img src="assets/' + product.photo + '" alt="" width="420" height="270" loading="lazy">';
  const drawing = product.category === 'drinks'
    ? '<path d="m20 29 5 32h22l5-32m-35 0h38M36 29l6-16h11M26 43h20"/>'
    : '<path d="m16 32 33-8 8 31-33 8zM19 40l32-8m-29 18 32-8M18 19l2 3m19-8 3 2m16 3 3-3"/>';
  return '<div class="menu-illustration" aria-hidden="true"><svg viewBox="0 0 72 72" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">' + drawing + '</svg></div>';
}

function menuCard(product, promo = false) {
  const article = document.createElement('article');
  article.className = promo ? 'promo-card' : 'menu-card';
  article.innerHTML = '<div class="card-photo">' + productImage(product) + '</div>' +
    '<div class="card-body"><h3>' + product.name + '</h3><p>' + product.description + '</p>' +
    '<div class="card-bottom"><strong>' + usd(product.cents) + '</strong>' +
    '<button class="button ' + (promo ? 'primary' : '') + '" type="button" aria-label="' +
    (promo || !product.extras.length && !product.remove.length ? 'Agregar ' : 'Personalizar ') + product.name + '">' +
    (promo || !product.extras.length && !product.remove.length ? 'Agregar ' + plusIcon : 'Personalizar') + '</button></div></div>';
  article.querySelector('button').addEventListener('click', () => {
    if (promo || !product.extras.length && !product.remove.length) addProduct(product);
    else openProduct(product);
  });
  return article;
}

const cards = new Map(products.map(product => [product.id, menuCard(product)]));
const filterButtons = new Map();
const filters = get('filters');
for (const [id, label] of categories) {
  const button = document.createElement('button');
  button.type = 'button';
  button.className = 'filter';
  button.textContent = label;
  button.addEventListener('click', event => {
    category = id;
    filterMenu(event.detail > 0);
  });
  filterButtons.set(id, button);
  filters.append(button);
}

const normalize = text => text.normalize('NFD').replace(/\p{Diacritic}/gu, '').toLowerCase().trim();

function filterMenu(animate = true) {
  const terms = normalize(search.value).split(/\s+/).filter(Boolean);
  let results = 0;
  for (const product of products) {
    const text = normalize([product.name, product.description, ...product.remove].join(' '));
    const card = cards.get(product.id);
    const wasHidden = card.hidden;
    const matches = (category === 'all' || category === product.category) && terms.every(term => text.includes(term));
    card.hidden = !matches;
    if (!matches) continue;
    results++;
    if (wasHidden && animate && !reduceMotion.matches) {
      card.animate([{ transform: 'translateY(4px)', opacity: .75 }, { transform: 'translateY(0)', opacity: 1 }], {
        duration: 150, easing: 'cubic-bezier(.23, 1, .32, 1)',
      });
    }
  }
  for (const [id, button] of filterButtons) button.setAttribute('aria-pressed', String(id === category));
  get('no-results').hidden = results !== 0;
  get('result-count').textContent = results + (results === 1 ? ' plato encontrado' : ' platos encontrados');
}

function optionGroup(title, name, items) {
  const group = document.createElement('fieldset');
  group.innerHTML = '<legend>' + title + '</legend><div class="choices"></div>';
  const choices = group.querySelector('.choices');
  for (const item of items) {
    const label = document.createElement('label');
    const input = document.createElement('input');
    input.type = 'checkbox';
    input.name = name;
    input.value = item.value;
    label.append(input, item.label);
    choices.append(label);
  }
  return group;
}

function selection() {
  const form = new FormData(productForm);
  return {
    productId: selectedProduct.id,
    quantity: Number(form.get('quantity')),
    extras: form.getAll('extras'),
    remove: form.getAll('remove'),
  };
}

function showProductTotal() {
  const line = selection();
  const quantity = Math.max(1, Math.min(99, line.quantity));
  get('product-total').textContent = usd(linePrice(line) * quantity);
}

function openProduct(product) {
  selectedProduct = product;
  productForm.reset();
  get('product-title').textContent = product.name;
  get('product-description').textContent = product.description + ' Precio base: ' + usd(product.cents) + '.';
  const groups = [];
  if (product.extras.length) groups.push(optionGroup('Agregar extras', 'extras', product.extras.map(extra => ({
    value: extra.name, label: extra.name + ' (+' + usd(extra.cents) + ')',
  }))));
  if (product.remove.length) groups.push(optionGroup('Quitar ingredientes', 'remove', product.remove.map(ingredient => ({
    value: ingredient, label: ingredient,
  }))));
  get('product-options').replaceChildren(...groups);
  showProductTotal();
  productDialog.showModal();
}

function addProduct(product, quantity, extras, remove) {
  if (!cart.lines.length) orderNumber = newOrderNumber();
  cart.add(product.id, quantity, extras, remove);
  renderCart();
  announce(product.name + ' se agregó al carrito.');
}

function renderTotals() {
  const total = subtotal(cart.lines);
  get('subtotal').textContent = dual(total, rate);
  get('total').textContent = dual(total, rate);
  for (const [index, line] of cart.lines.entries()) {
    const amount = get('line-amount-' + index);
    if (amount) amount.textContent = dual(linePrice(line) * line.quantity, rate);
  }
}

function renderCart(focusIndex, direction) {
  const list = get('cart-lines');
  list.replaceChildren();
  for (const [index, line] of cart.lines.entries()) {
    const product = productById.get(line.productId);
    const item = document.createElement('li');
    item.className = 'cart-line';
    item.innerHTML = '<div><h3>' + product.name + '</h3><p class="line-options"></p><p class="line-amount" id="line-amount-' +
      index + '"></p></div><div class="stepper"><button class="icon-button" type="button" aria-label="Quitar una unidad de ' +
      product.name + '">' + minusIcon + '</button><span>' + line.quantity + '</span><button class="icon-button" type="button" aria-label="Agregar una unidad de ' +
      product.name + '">' + plusIcon + '</button></div>';
    item.querySelector('.line-options').textContent = modifications(line).join('. ');
    const [decrease, increase] = item.querySelectorAll('button');
    decrease.addEventListener('click', () => {
      cart.change(line.key, -1);
      renderCart(index, 0);
    });
    increase.disabled = line.quantity === 99;
    increase.addEventListener('click', () => {
      cart.change(line.key, 1);
      renderCart(index, 1);
    });
    list.append(item);
  }
  const count = cart.lines.reduce((sum, line) => sum + line.quantity, 0);
  get('cart-count').textContent = count;
  get('open-cart').setAttribute('aria-label', 'Abrir carrito, ' + count + (count === 1 ? ' producto' : ' productos'));
  get('cart-empty').hidden = count > 0;
  get('order-details').hidden = count === 0;
  get('preview-order').disabled = count === 0;
  renderTotals();
  updateDelivery();
  if (Number.isInteger(focusIndex)) {
    const row = list.children[Math.min(focusIndex, list.children.length - 1)];
    const button = row?.querySelectorAll('button')[direction];
    (button?.disabled ? row.querySelector('button') : button ?? rateInput).focus();
  }
}

function updateDelivery() {
  const delivery = orderForm.elements.method.value === 'Delivery';
  const address = orderForm.elements.address;
  get('address-field').hidden = !delivery;
  address.disabled = !delivery;
  address.required = delivery && cart.lines.length > 0;
  get('pickup-field').hidden = delivery;
  orderForm.elements.location.disabled = delivery;
  get('delivery-note').hidden = !delivery || !cart.lines.length;
}

function syncRate() {
  const value = parseRate(rateInput.value);
  rateInput.setCustomValidity(value === null ? 'Ingresa una tasa mayor que cero con hasta dos decimales.' : '');
  if (value === null) return;
  rate = value;
  saveRate(rate);
  renderTotals();
}

function renderLocations() {
  for (const branch of locations) {
    const card = document.createElement('article');
    card.className = 'location-card';
    const point = encodeURIComponent(branch.coordinates);
    card.innerHTML = '<div class="map"><iframe title="Mapa de referencia de ' + branch.name +
      '" src="https://maps.google.com/maps?q=' + point + '&amp;z=15&amp;output=embed" loading="lazy" allowfullscreen ' +
      'referrerpolicy="strict-origin-when-cross-origin"></iframe></div>' +
      '<div class="location-body"><h3>Sede ' + branch.name + '</h3><address>' + branch.address + '</address>' +
      '<p>Todos los días, de 12:00 p. m. a 11:00 p. m.</p><p>Tel. ' + branch.phone + '</p>' +
      '<a class="button" href="https://www.google.com/maps/dir/?api=1&amp;destination=' + point +
      '" target="_blank" rel="noopener noreferrer">Cómo llegar</a></div>';
    get('locations-grid').append(card);
    get('pickup').add(new Option('Sede ' + branch.name, branch.name));
  }
}

function renderPrintMenu() {
  const groups = categories.slice(1).map(([id, label]) => {
    const section = document.createElement('section');
    section.innerHTML = '<h2>' + label + '</h2><ul>' + products.filter(product => product.category === id).map(product =>
      '<li><strong>' + product.name + ' (' + usd(product.cents) + ')</strong><br>' + product.description + '</li>').join('') + '</ul>';
    return section;
  });
  get('print-menu-list').replaceChildren(...groups);
}

function connectSectionLinks() {
  const sections = Array.from(document.querySelectorAll('[data-catalog-anchor]'));
  const fragment = window.location.hash;
  const target = sections.find(section => '#' + section.dataset.catalogAnchor === fragment);
  function connect() {
    for (const section of sections) section.id = section.dataset.catalogAnchor;
    if (target && window.location.hash === fragment && window.scrollY === 0) {
      target.scrollIntoView({ block: 'start', behavior: 'instant' });
    }
  }
  // On a shared link, paint the populated layout before changing the viewport.
  if (target) requestAnimationFrame(() => requestAnimationFrame(connect));
  else connect();
}

function setQr(value) {
  const url = new URL(value);
  if (!['https:', 'http:'].includes(url.protocol) || url.username || url.password) throw new Error('Usa un enlace HTTP o HTTPS al menú.');
  const markup = qrSvg(url.href);
  get('qr-image').innerHTML = markup;
  get('print-qr').innerHTML = markup;
  if (qrObjectUrl) URL.revokeObjectURL(qrObjectUrl);
  qrObjectUrl = URL.createObjectURL(new Blob([markup], { type: 'image/svg+xml' }));
  get('download-qr').href = qrObjectUrl;
  get('download-qr').hidden = false;
  get('qr-help').textContent = ['localhost', '127.0.0.1', '[::1]', '0.0.0.0'].includes(url.hostname)
    ? 'Este QR apunta a la vista local. Para imprimirlo en mesas, introduce el enlace público del menú.'
    : 'Escanea el QR para abrir el menú.';
}

const qrForm = get('qr-form');
const qrInput = qrForm.elements.url;
const currentMenu = new URL('#menu', window.location.href);
currentMenu.search = '';
const initialQr = shop.menuUrl || (['http:', 'https:'].includes(currentMenu.protocol) ? currentMenu.href : '');

get('open-qr').addEventListener('click', () => {
  if (!qrInput.value && initialQr) {
    qrInput.value = initialQr;
    try { setQr(initialQr); } catch (error) { get('qr-help').textContent = error.message; }
  } else if (!qrInput.value) {
    get('qr-help').textContent = 'Introduce el enlace público del menú para generar un QR de mesa.';
  }
  qrDialog.showModal();
});
qrInput.addEventListener('input', () => qrInput.setCustomValidity(''));
qrForm.addEventListener('submit', event => {
  event.preventDefault();
  try {
    setQr(qrInput.value.trim());
  } catch (error) {
    qrInput.setCustomValidity(error.message);
    qrInput.reportValidity();
  }
});
get('print-menu').addEventListener('click', () => window.print());

for (const dialog of [productDialog, cartDialog, previewDialog, qrDialog]) {
  dialog.querySelectorAll('[data-close]').forEach(button => button.addEventListener('click', () => dialog.close()));
}

get('menu-grid').replaceChildren(...cards.values());
get('promos').replaceChildren(...products.filter(product => product.promo).map(product => menuCard(product, true)));
get('open-cart').addEventListener('click', () => cartDialog.showModal());
get('contact-whatsapp').href = whatsappUrl();
search.addEventListener('input', () => filterMenu(false));
productForm.addEventListener('input', showProductTotal);
productForm.addEventListener('submit', event => {
  event.preventDefault();
  const { quantity, extras, remove } = selection();
  productDialog.close();
  addProduct(selectedProduct, quantity, extras, remove);
});
rateInput.value = rateFormat.format(rate);
rateInput.addEventListener('input', syncRate);
rateInput.addEventListener('blur', () => {
  if (parseRate(rateInput.value) !== null) rateInput.value = rateFormat.format(rate);
});
orderForm.addEventListener('change', updateDelivery);
for (const field of [orderForm.elements.customer, orderForm.elements.address]) {
  field.addEventListener('input', () => field.setCustomValidity(''));
}
orderForm.addEventListener('submit', event => {
  event.preventDefault();
  if (!cart.lines.length) return;
  const details = Object.fromEntries(new FormData(orderForm));
  const required = [orderForm.elements.customer];
  if (details.method === 'Delivery') required.push(orderForm.elements.address);
  for (const field of required) {
    field.setCustomValidity(field.value.trim() ? '' : 'Completa este campo.');
    if (!field.reportValidity()) return;
  }
  const message = makeTicket(cart.lines, rate, details, orderNumber);
  get('ticket').textContent = message;
  get('send-order').href = whatsappUrl(message);
  previewDialog.showModal();
});

renderLocations();
renderPrintMenu();
renderCart();
filterMenu(false);
updateHours();
connectSectionLinks();
setInterval(updateHours, 15000);
document.addEventListener('visibilitychange', () => {
  if (!document.hidden) updateHours();
});
