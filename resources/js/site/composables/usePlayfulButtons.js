import { onBeforeUnmount, onMounted } from 'vue';

const selector =
    '.button, .icon-button, .ticket__action, .social-icon, .venue-map__recenter, .site-header a, .site-footer a, .site-footer__legal button, .site-header__phone, .direction-card, .site-footer__credit, .mobile-drawer a, .mobile-drawer__phone';

export function usePlayfulButtons() {
    function onPointerOver(event) {
        if (event.pointerType === 'touch' || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
        const scope = event.target.closest?.(selector);
        if (
            !scope ||
            scope.matches(':disabled, [aria-disabled="true"]') ||
            (event.relatedTarget instanceof Node && scope.contains(event.relatedTarget))
        )
            return;
        const target = scope.matches('.direction-card') ? scope.querySelector('h3') : scope;
        const angle = (Math.random() < 0.5 ? -1 : 1) * (0.8 + Math.random() * 1.7);
        target?.style.setProperty('--hover-tilt', `${angle.toFixed(2)}deg`);
    }
    onMounted(() => document.addEventListener('pointerover', onPointerOver));
    onBeforeUnmount(() => document.removeEventListener('pointerover', onPointerOver));
}
