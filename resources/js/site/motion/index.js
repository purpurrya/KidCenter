import { createSpring } from './spring';

const running = new WeakMap();

function stretchIn(element, { duration = 900, delay = 0, origin = '50% 100%' } = {}) {
    if (!element || typeof element.animate !== 'function' || window.matchMedia('(prefers-reduced-motion: reduce)').matches)
        return null;
    running.get(element)?.cancel();
    element.style.transformOrigin = origin;
    const animation = element.animate(
        [
            { opacity: 0, transform: 'scale(.88, 1.10)', offset: 0 },
            { opacity: 1, transform: 'scale(.97, 1.025)', offset: 0.45 },
            { opacity: 1, transform: 'scale(1, 1)', offset: 1 },
        ],
        { duration, delay, easing: 'cubic-bezier(.2,.65,.3,1)', fill: 'both' },
    );
    animation.id = 'entrance-stretch';
    running.set(element, animation);
    return animation;
}

export const motion = { stretchIn, createSpring };
export { createSpring };
