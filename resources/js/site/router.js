import { router } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

export const cataloguePath = '/tickets-and-services/';

const routes = {
    '/': 'home',
    '/tickets-and-services': 'tickets',
    '/space': 'space',
    '/party-rooms': 'rooms',
    '/quests': 'quests',
    '/party-packages': 'packages',
    '/animators': 'animators',
    '/cafe': 'cafe',
    '/contacts': 'contacts',
};

const currentPath = ref('/');

export const page = computed(() => routes[currentPath.value.replace(/\/+$/, '') || '/'] ?? 'page');

export function setCurrentUrl(url) {
    currentPath.value = new URL(url, 'http://localhost').pathname;
}

export function sectionHref(hash) {
    return page.value === 'home' ? `#${hash}` : `/#${hash}`;
}

export function navigate(href) {
    router.visit(href);
}

const passThrough = /^\/(admin|storage|images|fonts|build|documents\/.+\.pdf)/;

export function interceptLinks() {
    document.addEventListener('click', (event) => {
        if (event.defaultPrevented || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) {
            return;
        }

        const link = event.target.closest?.('a[href]');

        if (!link || link.target || link.hasAttribute('download')) {
            return;
        }

        const url = new URL(link.href, window.location.href);

        if (url.origin !== window.location.origin || passThrough.test(url.pathname)) {
            return;
        }

        if (url.pathname === window.location.pathname && url.hash) {
            return;
        }

        event.preventDefault();
        router.visit(url.pathname + url.search + url.hash);
    });
}
