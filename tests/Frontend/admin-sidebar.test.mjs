import assert from 'node:assert/strict';
import { readFileSync } from 'node:fs';
import test from 'node:test';
import { runInNewContext } from 'node:vm';

const sidebarScript = readFileSync(new URL('../../public/js/admin/sidebar.js', import.meta.url), 'utf8');

function setUp(width) {
    const documentEvents = new Map();
    const windowEvents = new Map();
    const document = { body: { style: { overflow: '' }, appendChild() {} }, activeElement: null };
    function element() {
        const classes = new Set();
        const attributes = new Map();
        return {
            classList: {
                add: name => classes.add(name),
                remove: name => classes.delete(name),
                contains: name => classes.has(name),
                toggle: (name, force) => force ? classes.add(name) : classes.delete(name),
            },
            addEventListener() {},
            setAttribute: (name, value) => attributes.set(name, value),
            getAttribute: name => attributes.get(name),
            focus() { document.activeElement = this; },
        };
    }

    const sidebar = element();
    const opener = element();
    const first = element();
    const active = element();
    const last = element();
    const overlay = element();
    const links = [first, active, last];
    sidebar.contains = node => links.includes(node);
    sidebar.querySelector = selector => selector.endsWith('.active') ? active : first;
    sidebar.querySelectorAll = () => links;
    document.getElementById = id => ({ sidebar, 'hamburger-btn': opener })[id];
    document.querySelector = selector => selector === '.sidebar-overlay' ? overlay : null;
    document.querySelectorAll = () => [];
    document.addEventListener = (event, listener) => documentEvents.set(event, listener);
    const window = { innerWidth: width, addEventListener: (event, listener) => windowEvents.set(event, listener) };
    runInNewContext(sidebarScript, { window, document });
    documentEvents.get('DOMContentLoaded')();

    return {
        sidebar, opener, first, active, last, overlay, document,
        toggle: () => window.toggleMobileSidebar(),
        resize: size => { window.innerWidth = size; windowEvents.get('resize')(); },
        press: (key, shiftKey = false) => {
            let prevented = false;
            documentEvents.get('keydown')({ key, shiftKey, preventDefault: () => { prevented = true; } });
            return prevented;
        },
    };
}

test('mobile sidebar is inert while closed and Escape returns focus', () => {
    const ui = setUp(600);
    assert.equal(ui.sidebar.inert, true);
    assert.equal(ui.opener.getAttribute('aria-expanded'), 'false');
    ui.toggle();
    assert.equal(ui.sidebar.inert, false);
    assert.equal(ui.opener.getAttribute('aria-expanded'), 'true');
    assert.equal(ui.document.activeElement, ui.active);
    assert.equal(ui.press('Escape'), true);
    assert.equal(ui.sidebar.inert, true);
    assert.equal(ui.document.activeElement, ui.opener);
    assert.equal(ui.overlay.classList.contains('active'), false);
});

test('mobile focus wraps and desktop resize leaves navigation interactive', () => {
    const ui = setUp(600);
    ui.toggle();
    ui.last.focus();
    assert.equal(ui.press('Tab'), true);
    assert.equal(ui.document.activeElement, ui.first);
    assert.equal(ui.press('Tab', true), true);
    assert.equal(ui.document.activeElement, ui.last);
    ui.resize(1200);
    assert.equal(ui.sidebar.inert, false);
    assert.equal(ui.sidebar.classList.contains('mobile-open'), false);
    assert.equal(ui.document.body.style.overflow, '');
    assert.equal(ui.opener.getAttribute('aria-expanded'), 'false');
});

test('profile leaves sidebar spacing to the shared admin layout', () => {
    const profileScript = readFileSync(new URL('../../public/js/admin/add_profile.js', import.meta.url), 'utf8');
    const layoutStyles = readFileSync(new URL('../../public/css/admin/admin-theme.css', import.meta.url), 'utf8');
    assert.doesNotMatch(profileScript, /adjustMainContentMargin|\.style\.marginLeft/);
    assert.match(layoutStyles, /\.admin-main-wrapper\s*\{[^}]*margin-left:\s*var\(--adm-sidebar-width\)/);
});
