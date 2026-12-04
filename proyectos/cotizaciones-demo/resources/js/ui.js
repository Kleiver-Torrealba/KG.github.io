import Alpine from 'alpinejs';

window.Alpine = Alpine;
Alpine.start();

const toggle = document.querySelector('[data-nav-toggle]');
const sidebar = document.querySelector('#sidebar');
const scrim = document.querySelector('[data-nav-close]');
const dialog = document.querySelector('.command-dialog');
const search = dialog?.querySelector('input');
const mobile = matchMedia('(max-width: 900px)');

function setMenu(open) {
    if (!sidebar) return;
    document.body.classList.toggle('menu-open', open);
    toggle.setAttribute('aria-expanded', String(open));
    scrim.hidden = !open;
    sidebar.inert = mobile.matches && !open;
    if (open) sidebar.querySelector('a').focus();
}
function closeMenu() {
    setMenu(false);
    toggle.focus();
}
toggle?.addEventListener('click', () => setMenu(true));
scrim?.addEventListener('click', closeMenu);
mobile.addEventListener('change', () => setMenu(false));
setMenu(false);

const normalize = value => value.toLocaleLowerCase('es').normalize('NFD').replace(/[\u0300-\u036f]/g, '');
function filterCommands() {
    const links = [...dialog.querySelectorAll('nav a')];
    for (const link of links) link.hidden = !normalize(link.textContent).includes(normalize(search.value));
    dialog.querySelector('.command-empty').hidden = links.some(link => !link.hidden);
}
function openCommands() {
    if (!dialog || dialog.open) return;
    search.value = '';
    filterCommands();
    dialog.showModal();
    search.focus();
}
document.querySelector('.command-open')?.addEventListener('click', openCommands);
search?.addEventListener('input', filterCommands);
dialog?.querySelector('[data-dialog-close]').addEventListener('click', () => dialog.close());
dialog?.addEventListener('click', e => { if (e.target === dialog && !e.target.closest('nav')) {
    const r = dialog.getBoundingClientRect();
    if (e.clientX < r.left || e.clientX > r.right || e.clientY < r.top || e.clientY > r.bottom) dialog.close();
}});
document.addEventListener('keydown', e => {
    if (dialog?.open && e.key === 'Escape') {
        e.preventDefault();
        dialog.close();
        return;
    }
    if (dialog && (e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
        e.preventDefault();
        openCommands();
    }
    if (document.body.classList.contains('menu-open')) {
        if (e.key === 'Escape') closeMenu();
        if (e.key === 'Tab') {
            const items = sidebar.querySelectorAll('a,button');
            if (e.shiftKey && document.activeElement === items[0]) { e.preventDefault(); items[items.length - 1].focus(); }
            if (!e.shiftKey && document.activeElement === items[items.length - 1]) { e.preventDefault(); items[0].focus(); }
        }
    }
});
function syncTabs() {
    for (const a of document.querySelectorAll('.tabs a')) {
        if (a.pathname === location.pathname && a.hash === (location.hash || '#resumen')) a.setAttribute('aria-current','location');
        else a.removeAttribute('aria-current');
    }
}
window.addEventListener('hashchange', syncTabs);
syncTabs();

