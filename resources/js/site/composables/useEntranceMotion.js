import { onBeforeUnmount, onMounted } from 'vue';
import { motion } from '../motion';

export function mountPageEntrance(root) {
    if (!root) return () => {};
    const preference = window.matchMedia('(prefers-reduced-motion: reduce)');
    const animations = new Set();
    const targets = new Set();
    let observer;
    let mutations;
    const reveal = (target) => {
        if (target.classList.contains('is-visible')) return;
        target.classList.add('is-visible');
        if (target.dataset.reveal === 'section-hero') {
            const animation = motion.stretchIn(target.querySelector('img'));
            if (animation) animations.add(animation);
        }
    };
    const register = (target) => {
        if (targets.has(target)) return;
        targets.add(target);
        if (['section-hero', 'catalogue-intro'].includes(target.dataset.reveal)) {
            const origin = target.getBoundingClientRect();
            target.querySelectorAll('.brand-star').forEach((star, index) => {
                const box = star.getBoundingClientRect();
                star.style.setProperty('--burst-x', `${origin.left + origin.width / 2 - box.left - box.width / 2}px`);
                star.style.setProperty('--burst-y', `${origin.top + origin.height * 0.75 - box.top - box.height / 2}px`);
                star.style.setProperty('--star-delay', `${index * 90}ms`);
            });
        }
        if (observer) observer.observe(target);
        else target.classList.add('is-visible');
    };
    const onFocus = (event) => {
        for (const target of targets) if (target.contains(event.target)) reveal(target);
    };
    const cleanup = () => {
        observer?.disconnect();
        mutations?.disconnect();
        animations.forEach((animation) => animation.cancel());
        targets.forEach((target) => target.classList.add('is-visible'));
        document.documentElement.classList.remove('motion-ready');
        root.removeEventListener('focusin', onFocus);
        preference.removeEventListener('change', onPreference);
    };
    const onPreference = (event) => {
        if (event.matches) cleanup();
    };
    if (!preference.matches && 'IntersectionObserver' in window) {
        document.documentElement.classList.add('motion-ready');
        observer = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        reveal(entry.target);
                        observer.unobserve(entry.target);
                    }
                });
            },
            { threshold: 0.12, rootMargin: '0px 0px -24px 0px' },
        );
    }
    root.querySelectorAll('[data-reveal]').forEach(register);
    const footer = document.querySelector('.site-footer [data-reveal]');
    if (footer) register(footer);
    if (observer) {
        mutations = new MutationObserver(() => root.querySelectorAll('[data-reveal]').forEach(register));
        mutations.observe(root, { childList: true, subtree: true });
    }
    root.addEventListener('focusin', onFocus);
    preference.addEventListener('change', onPreference);
    return cleanup;
}
export function useEntranceMotion() {
    let observer;
    let preference;
    let onPreference;
    let frame;
    const animations = new Set();
    const cleanup = () => {
        observer?.disconnect();
        for (const animation of animations) animation.cancel();
        animations.clear();
        document.documentElement.classList.remove('motion-ready');
    };

    onMounted(() => {
        preference = window.matchMedia('(prefers-reduced-motion: reduce)');
        if (preference.matches || !('IntersectionObserver' in window)) return;
        const targets = [...document.querySelectorAll('[data-reveal]')];
        const hero = document.querySelector('.hero');
        const illustration = hero?.querySelector('.hero__illustration');
        if (illustration) {
            const origin = illustration.getBoundingClientRect();
            hero.querySelectorAll('.brand-star').forEach((star, index) => {
                const box = star.getBoundingClientRect();
                star.style.setProperty('--burst-x', `${origin.left + origin.width / 2 - box.left - box.width / 2}px`);
                star.style.setProperty('--burst-y', `${origin.top + origin.height * 0.78 - box.top - box.height / 2}px`);
                star.style.setProperty('--star-delay', `${index * 90}ms`);
            });
        }
        document.querySelectorAll('.direction-card').forEach((card, i) => {
            card.style.setProperty('--reveal-delay', `${(i % 2) * 100}ms`);
        });
        document.querySelectorAll('.ticket').forEach((ticket, i) => {
            ticket.style.setProperty('--reveal-delay', `${i * 130}ms`);
        });
        observer = new IntersectionObserver(
            (entries) => {
                for (const entry of entries) {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        const kind = entry.target.dataset.reveal;
                        const stretchTarget =
                            kind === 'hero'
                                ? entry.target.querySelector('.hero__illustration img')
                                : kind === 'stretch'
                                  ? entry.target
                                  : null;
                        if (stretchTarget) {
                            const animation = motion.stretchIn(stretchTarget);
                            if (animation) animations.add(animation);
                        }
                        observer.unobserve(entry.target);
                    }
                }
            },
            { threshold: 0.12, rootMargin: '0px 0px -24px 0px' },
        );
        document.documentElement.classList.add('motion-ready');
        frame = requestAnimationFrame(() => targets.forEach((target) => observer.observe(target)));
        onPreference = (event) => {
            if (event.matches) cleanup();
        };
        preference.addEventListener('change', onPreference);
    });
    onBeforeUnmount(() => {
        cancelAnimationFrame(frame);
        if (onPreference) preference?.removeEventListener('change', onPreference);
        cleanup();
    });
}
