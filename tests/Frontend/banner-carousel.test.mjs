import { readFileSync } from 'node:fs';
import vm from 'node:vm';
import assert from 'node:assert/strict';
import test from 'node:test';

const source = readFileSync(new URL('../../public/js/user/banner-carousel.js', import.meta.url), 'utf8');

function setup(count, reducedMotion = false) {
    const element = () => ({
        listeners: {}, attrs: {},
        addEventListener(name, fn) { this.listeners[name] = fn; },
        setAttribute(name, value) { this.attrs[name] = value; },
        fire(name, event = {}) { this.listeners[name]?.({ preventDefault() {}, ...event }); },
    });
    const slides = Array.from({ length: count }, (_, index) => ({ hidden: index !== 0 }));
    const dots = slides.map(() => element());
    const prev = element();
    const next = element();
    const carousel = element();
    carousel.querySelectorAll = selector => selector === '[data-banner-slide]' ? slides : dots;
    carousel.querySelector = selector => selector === '[data-banner-prev]' ? prev : next;
    carousel.contains = target => target === prev || target === next || dots.includes(target);
    const timers = new Map();
    let timerId = 0;
    vm.runInNewContext(source, {
        document: { addEventListener: (_, fn) => fn(), querySelector: () => count ? carousel : null },
        window: { matchMedia: () => ({ matches: reducedMotion }) },
        setInterval(fn, delay) { timers.set(++timerId, { fn, delay }); return timerId; },
        clearInterval(id) { timers.delete(id); },
    });
    return { slides, dots, prev, next, carousel, timers,
        active: () => slides.findIndex(slide => !slide.hidden),
        tick: () => [...timers.values()].forEach(timer => timer.fn()),
        swipe(dx, dy = 0) {
            carousel.fire('pointerdown', { pointerType: 'touch', clientX: 200, clientY: 200 });
            carousel.fire('pointerup', { pointerType: 'touch', clientX: 200 + dx, clientY: 200 + dy });
        },
    };
}

test('empty and single-banner cases do not start autoplay or register controls', () => {
    for (const count of [0, 1]) {
        const ui = setup(count);
        assert.equal(ui.timers.size, 0);
        assert.deepEqual(ui.next.listeners, {});
    }
});

test('autoplay runs every five seconds; arrows, dots and keyboard wrap correctly', () => {
    const ui = setup(3);
    assert.equal([...ui.timers.values()][0].delay, 5000);
    ui.tick(); assert.equal(ui.active(), 1);
    ui.next.fire('click'); assert.equal(ui.active(), 2);
    ui.next.fire('click'); assert.equal(ui.active(), 0);
    ui.prev.fire('click'); assert.equal(ui.active(), 2);
    ui.dots[0].fire('click'); assert.equal(ui.active(), 0);
    assert.equal(ui.dots[0].attrs['aria-current'], 'true');
    assert.equal(ui.dots[1].attrs['aria-current'], 'false');
    ui.carousel.fire('keydown', { key: 'ArrowLeft' }); assert.equal(ui.active(), 2);
    ui.carousel.fire('keydown', { key: 'ArrowRight' }); assert.equal(ui.active(), 0);
    assert.equal(ui.timers.size, 1);
});

test('hover and focus pause autoplay, including after clicking controls', () => {
    const ui = setup(3);
    ui.carousel.fire('mouseenter');
    ui.next.fire('click'); assert.equal(ui.timers.size, 0);
    ui.carousel.fire('focusin');
    ui.carousel.fire('mouseleave'); assert.equal(ui.timers.size, 0);
    ui.carousel.fire('focusout', { relatedTarget: ui.next }); assert.equal(ui.timers.size, 0);
    ui.carousel.fire('focusout', { relatedTarget: null }); assert.equal(ui.timers.size, 1);
    ui.carousel.fire('focusin');
    ui.next.fire('click'); assert.equal(ui.timers.size, 0);
});

test('horizontal touch swipes change banners; vertical scroll and small gestures do not', () => {
    const ui = setup(3);
    ui.swipe(-100); assert.equal(ui.active(), 1);
    ui.swipe(100); assert.equal(ui.active(), 0);
    ui.swipe(-20); assert.equal(ui.active(), 0);
    ui.swipe(-70, 120); assert.equal(ui.active(), 0);
    ui.carousel.fire('pointerdown', { pointerType: 'touch', clientX: 200, clientY: 200 });
    assert.equal(ui.timers.size, 0);
    ui.carousel.fire('pointercancel'); assert.equal(ui.timers.size, 1);
});

test('reduced motion disables autoplay while manual navigation remains available', () => {
    const ui = setup(2, true);
    assert.equal(ui.timers.size, 0);
    ui.next.fire('click'); assert.equal(ui.active(), 1);
    assert.equal(ui.timers.size, 0);
});
