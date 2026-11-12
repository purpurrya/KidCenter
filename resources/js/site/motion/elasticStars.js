import { motion } from './index';

const rest = { x: 0, y: 0, sx: 1, sy: 1, angle: 0 };
const clamp = (value, min, max) => Math.max(min, Math.min(max, value));

export function createElasticStarController() {
    const registered = new Set();
    const cache = new WeakMap();
    const active = new Set();
    let drag = null;
    let raf = 0;
    let previousTime = 0;
    let preference;

    function targets(state, values) {
        for (const key in values) state.springs[key].setTarget(values[key]);
    }
    function restore(state) {
        const { element } = state;
        element.style.removeProperty('translate');
        element.style.removeProperty('scale');
        element.style.removeProperty('rotate');
        element.classList.remove('is-pulled');
        element.dataset.elasticState = 'idle';
        for (const animation of state.paused) {
            if (!preference?.matches && animation.playState === 'paused') animation.play();
        }
        state.paused = [];
    }
    function tick(time) {
        raf = 0;
        const dt = Math.min((time - previousTime) / 1000, 0.04);
        previousTime = time;
        for (const state of active) {
            for (const spring of Object.values(state.springs)) spring.advance(dt);
            const s = state.springs;
            state.element.style.translate = `${s.x.value.toFixed(3)}px ${s.y.value.toFixed(3)}px`;
            state.element.style.scale = `${clamp(s.sx.value, 0.5, 1.9).toFixed(4)} ${clamp(s.sy.value, 0.5, 1.9).toFixed(4)}`;
            state.element.style.rotate = `${s.angle.value.toFixed(3)}deg`;
            if (!state.grabbed && Object.values(s).every((spring) => spring.atRest)) {
                restore(state);
                active.delete(state);
            }
        }
        if (active.size) raf = requestAnimationFrame(tick);
    }
    function schedule() {
        if (!raf) {
            previousTime = performance.now();
            raf = requestAnimationFrame(tick);
        }
    }
    function endDrag() {
        if (!drag) return;
        const current = drag;
        drag = null;
        current.state.grabbed = false;
        current.state.element.classList.remove('is-pulled');
        current.state.element.dataset.elasticState = 'settling';
        targets(current.state, rest); // velocities are deliberately preserved
        if (current.state.element.hasPointerCapture(current.pointerId)) {
            current.state.element.releasePointerCapture(current.pointerId);
        }
        schedule();
    }
    function onDown(event) {
        if (event.button !== 0 || event.pointerType === 'touch' || preference.matches) return;
        const element = event.target.closest?.('.brand-star');
        if (!element || !registered.has(element)) return;
        endDrag();
        event.preventDefault();
        let state = cache.get(element);
        if (!state) {
            state = {
                element,
                springs: Object.fromEntries(
                    Object.entries(rest).map(([key, value]) => [
                        key,
                        motion.createSpring(value, {
                            stiffness: 170,
                            damping: 13,
                            precision: key === 'x' || key === 'y' ? 0.025 : 0.001,
                        }),
                    ]),
                ),
                paused: [],
                grabbed: false,
            };
            cache.set(element, state);
        }
        if (!active.has(state)) {
            state.paused = element
                .getAnimations()
                .filter((animation) => animation.animationName === 'star-idle' && animation.playState === 'running');
            state.paused.forEach((animation) => animation.pause());
        }
        state.grabbed = true;
        element.classList.add('is-pulled');
        element.dataset.elasticState = 'dragging';
        const size = Math.max(28, Math.max(element.offsetWidth, element.offsetHeight));
        drag = {
            state,
            pointerId: event.pointerId,
            x: event.clientX,
            y: event.clientY,
            size,
        };
        element.setPointerCapture(event.pointerId);
        active.add(state);
        schedule();
    }
    function onMove(event) {
        if (!drag || drag.pointerId !== event.pointerId) return;
        event.preventDefault();
        const dx = event.clientX - drag.x;
        const dy = event.clientY - drag.y;
        const { size, state } = drag;
        targets(state, {
            x: clamp(dx * 0.2, -44, 44),
            y: clamp(dy * 0.2, -44, 44),
            sx: 1 + clamp(((Math.abs(dx) - Math.abs(dy) * 0.4) / size) * 0.5, -0.25, 0.65),
            sy: 1 + clamp(((Math.abs(dy) - Math.abs(dx) * 0.4) / size) * 0.5, -0.25, 0.65),
            angle: clamp(dx * 0.07 - dy * 0.03, -12, 12),
        });
    }
    function onUp(event) {
        if (drag?.pointerId === event.pointerId) endDrag();
    }
    function reset() {
        endDrag();
        cancelAnimationFrame(raf);
        raf = 0;
        for (const state of active) {
            for (const [key, spring] of Object.entries(state.springs)) spring.reset(rest[key]);
            restore(state);
        }
        active.clear();
    }
    function onPreference(event) {
        if (event.matches) reset();
    }
    function start() {
        preference = window.matchMedia('(prefers-reduced-motion: reduce)');
        document.addEventListener('pointerdown', onDown);
        document.addEventListener('pointermove', onMove, { passive: false });
        document.addEventListener('pointerup', onUp);
        document.addEventListener('pointercancel', onUp);
        document.addEventListener('lostpointercapture', onUp);
        window.addEventListener('blur', endDrag);
        preference.addEventListener('change', onPreference);
    }
    function destroy() {
        document.removeEventListener('pointerdown', onDown);
        document.removeEventListener('pointermove', onMove);
        document.removeEventListener('pointerup', onUp);
        document.removeEventListener('pointercancel', onUp);
        document.removeEventListener('lostpointercapture', onUp);
        window.removeEventListener('blur', endDrag);
        preference?.removeEventListener('change', onPreference);
        reset();
        registered.clear();
    }
    start();
    return {
        get size() {
            return registered.size;
        },
        register(element) {
            registered.add(element);
            return () => {
                if (drag?.state.element === element) endDrag();
                const state = cache.get(element);
                if (state) {
                    for (const [key, spring] of Object.entries(state.springs)) spring.reset(rest[key]);
                    restore(state);
                    active.delete(state);
                }
                registered.delete(element);
            };
        },
        destroy,
    };
}
