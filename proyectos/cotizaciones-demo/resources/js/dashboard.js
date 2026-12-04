const periods = JSON.parse(document.getElementById('chart-series').textContent);
const format = new Intl.NumberFormat('es-VE', { style: 'currency', currency: 'USD', currencyDisplay: 'narrowSymbol' });
const money = cents => format.format(cents / 100);
const compact = new Intl.NumberFormat('es-VE', { notation: 'compact', maximumFractionDigits: 1 });
const balanceRange = document.getElementById('balance-range');
balanceRange.addEventListener('change', () => {
    const buckets = periods[balanceRange.value];
    document.getElementById('kpi-value').textContent = money(buckets.reduce((sum, b) => sum + b.amount, 0));
    document.getElementById('kpi-detail').textContent = buckets.reduce((sum, b) => sum + b.count, 0) + ' cotizaciones en USD';
});
const filters = document.querySelectorAll('[data-state]');
for (const btn of filters) btn.addEventListener('click', () => {
    let shown = 0;
    for (const row of document.querySelectorAll('[data-item-state]')) {
        const match = btn.dataset.state === 'todas' || btn.dataset.state === row.dataset.itemState;
        row.hidden = !match || shown >= 5;
        if (!row.hidden) shown++;
    }
    document.getElementById('activity-empty').hidden = shown > 0;
    for (const other of filters) other.setAttribute('aria-pressed', String(btn === other));
});

const wrap = document.querySelector('.chart-wrap');
const svg = wrap.querySelector('.plot');
const tip = wrap.querySelector('.plot-tip');
const labels = svg.querySelector('.guides');
let activeRange = '6M';
let points = [];
let current = 0;

function attr(node, props) {
    for (const [name, value] of Object.entries(props)) node.setAttribute(name, value);
}
function guide(tag, props, text) {
    const node = document.createElementNS('http://www.w3.org/2000/svg', tag);
    attr(node, props);
    if (text) node.textContent = text;
    labels.append(node);
}
function highlight(index) {
    current = Math.max(0, Math.min(points.length - 1, index));
    const { x, y, bucket } = points[current];
    attr(svg.querySelector('.crosshair'), { x1:x, x2:x, y1:y, y2:wrap.clientHeight - 30 });
    attr(svg.querySelector('.point'), { cx:x, cy:y });
    tip.querySelector('time').textContent = bucket.date;
    tip.querySelector('b').textContent = money(bucket.amount);
    const previous = points[current - 1]?.bucket.amount;
    const diff = previous ? (bucket.amount - previous) / previous * 100 : null;
    const delta = tip.querySelector('small');
    delta.textContent = diff === null ? 'Sin base previa' : (diff > 0 ? '+' : '') + diff.toLocaleString('es-VE', {maximumFractionDigits:1}) + ' % vs. anterior';
    delta.className = diff > 0 ? 'positive' : diff < 0 ? 'negative' : '';
    tip.style.left = Math.min(Math.max(0, x - tip.offsetWidth / 2), wrap.clientWidth - tip.offsetWidth) + 'px';
    tip.style.top = (y >= tip.offsetHeight + 10 ? y - tip.offsetHeight - 10 : y + 10) + 'px';
    wrap.setAttribute('aria-description', [bucket.date, money(bucket.amount), delta.textContent].join(', '));
}
function draw() {
    const buckets = periods[activeRange];
    const width = Math.round(wrap.clientWidth), height = wrap.clientHeight;
    if (!width) return;
    const left = width < 450 ? 40 : 56, right = width - 16, bottom = height - 30, top = 20;
    const peak = Math.max(100, ...buckets.map(b => b.amount));
    const unit = 10 ** Math.floor(Math.log10(peak));
    const ceiling = Math.ceil(peak / unit) * unit;
    labels.replaceChildren();
    attr(svg, {viewBox:'0 0 ' + width + ' ' + height});
    for (let i = 0; i <= 4; i++) {
        const y = bottom - i * (bottom - top) / 4;
        guide('line', {x1:left, x2:right, y1:y, y2:y});
        guide('text', {x:left - 7, y:y + 3, 'text-anchor':'end'}, compact.format(ceiling * i / 400));
    }
    const stride = Math.max(1, Math.ceil(buckets.length / (width < 500 ? 4 : 10)));
    points = buckets.map((bucket, i) => {
        const x = buckets.length === 1 ? (right + left) / 2 : left + i * (right - left) / (buckets.length - 1);
        const y = bottom - bucket.amount / ceiling * (bottom - top);
        if (i % stride === 0 || i === buckets.length - 1 && buckets.length % stride !== 2) {
            guide('text', {x, y:height-7, 'text-anchor':i === 0 ? 'start' : i === buckets.length-1 ? 'end' : 'middle'}, bucket.date);
        }
        return {x, y, bucket};
    });
    let path = 'M' + points[0].x + ',' + points[0].y;
    for (let i = 1; i < points.length; i++) {
        const before = points[i-1], after = points[i], mid = (before.x + after.x) / 2;
        path += ' C' + mid + ',' + before.y + ' ' + mid + ',' + after.y + ' ' + after.x + ',' + after.y;
    }
    attr(svg.querySelector('.curve'), {d:path});
    attr(svg.querySelector('.area'), {d:path + ' L' + points.at(-1).x + ',' + bottom + ' L' + points[0].x + ',' + bottom + ' Z'});
    highlight(current);
}
function selectRange(range) {
    activeRange = range;
    const last = periods[range].findLastIndex(bucket => bucket.count > 0);
    current = last < 0 ? periods[range].length - 1 : last;
    for (const b of document.querySelectorAll('[data-range]')) b.setAttribute('aria-pressed', String(b.dataset.range === range));
    draw();
}
for (const b of document.querySelectorAll('[data-range]')) b.addEventListener('click', () => selectRange(b.dataset.range));
wrap.addEventListener('pointermove', event => {
    if (!points.length) return;
    const x = event.clientX - wrap.getBoundingClientRect().left;
    const closest = points.reduce((best, p, i) => Math.abs(p.x - x) < Math.abs(points[best].x - x) ? i : best, 0);
    if (closest !== current) highlight(closest);
});
wrap.addEventListener('keydown', e => {
    if (e.key === 'ArrowLeft' || e.key === 'ArrowRight') {
        e.preventDefault();
        highlight(current + (e.key === 'ArrowRight' ? 1 : -1));
    }
});
new ResizeObserver(draw).observe(wrap);
selectRange('6M');
