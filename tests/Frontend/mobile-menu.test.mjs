import { readFileSync } from 'node:fs';
import vm from 'node:vm';
import assert from 'node:assert/strict';
import test from 'node:test';

const source = readFileSync(new URL('../../public/js/user/button_mobile.js', import.meta.url), 'utf8');

function setup() {
    const document = { body: { style: {} }, activeElement: null };
    function element() {
        const classes = new Set();
        return {
            hidden: true, attributes: {}, listeners: {},
            classList: { add: name => classes.add(name), remove: name => classes.delete(name), contains: name => classes.has(name) },
            setAttribute(name, value) { this.attributes[name] = value; },
            addEventListener(name, callback) { this.listeners[name] = callback; },
            fire(name, event = {}) { this.listeners[name]?.(event); },
            focus() { document.activeElement = this; },
        };
    }
    const open = element();
    const close = element();
    const nav = element();
    const backdrop = element();
    const links = [element(), element(), element()];
    const items = [close, ...links];
    nav.querySelectorAll = selector => selector === 'a' ? links : items;
    nav.contains = target => items.includes(target);
    document.getElementById = id => ({ mobileMenuBtn: open, mobileMenuClose: close, siteNav: nav, siteNavBackdrop: backdrop })[id];
    document.addEventListener = (name, callback) => { document[name] = callback; };
    const window = { innerWidth: 390, addEventListener(name, callback) { this[name] = callback; } };
    const frames = [];
    const timeouts = [];
    vm.runInNewContext(source, { document, window, requestAnimationFrame: fn => frames.push(fn), setTimeout: fn => timeouts.push(fn) });
    document.DOMContentLoaded();
    return { open, close, nav, backdrop, links, document, window,
        flush: () => { frames.splice(0).forEach(fn => fn()); timeouts.splice(0).forEach(fn => fn()); },
        key(key, shiftKey = false) {
            let prevented = false;
            document.keydown({ key, shiftKey, preventDefault() { prevented = true; } });
            return prevented;
        },
    };
}

test('opening focuses the close button after the panel becomes visible', () => {
    const ui = setup();
    ui.open.fire('click'); ui.flush();
    assert.equal(ui.document.activeElement, ui.close);
    assert.equal(ui.open.attributes['aria-expanded'], 'true');
    assert.equal(ui.document.body.style.overflow, 'hidden');
});

test('Tab and Shift+Tab wrap within the panel and recover focus from outside', () => {
    const ui = setup();
    ui.open.fire('click'); ui.flush();
    assert.equal(ui.key('Tab', true), true);
    assert.equal(ui.document.activeElement, ui.links.at(-1));
    assert.equal(ui.key('Tab'), true);
    assert.equal(ui.document.activeElement, ui.close);
    ui.document.activeElement = ui.links[1];
    assert.equal(ui.key('Tab'), false);
    ui.document.activeElement = ui.open;
    assert.equal(ui.key('Tab'), true);
    assert.equal(ui.document.activeElement, ui.close);
});

test('Escape and backdrop clicks close the panel and return focus to the opener', () => {
    const ui = setup();
    for (const closeMenu of [() => ui.key('Escape'), () => ui.backdrop.fire('click')]) {
        ui.open.fire('click'); ui.flush(); closeMenu(); ui.flush();
        assert.equal(ui.open.attributes['aria-expanded'], 'false');
        assert.equal(ui.document.activeElement, ui.open);
        assert.equal(ui.document.body.style.overflow, '');
        assert.equal(ui.backdrop.hidden, true);
    }
    assert.equal(ui.key('Tab'), false);
});

test('following a link or resizing to desktop clears the mobile menu state', () => {
    const ui = setup();
    ui.open.fire('click'); ui.flush(); ui.links[0].fire('click'); ui.flush();
    assert.equal(ui.nav.classList.contains('is-open'), false);
    ui.open.fire('click'); ui.flush(); ui.window.innerWidth = 1200; ui.window.resize(); ui.flush();
    assert.equal(ui.nav.classList.contains('is-open'), false);
    assert.equal(ui.document.body.style.overflow, '');
});
