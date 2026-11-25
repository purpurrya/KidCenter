import { router, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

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
    '/news': 'news',
    '/account': 'account',
    '/account/children': 'account-children',
    '/account/profile': 'account-profile',
};

export function routeName(url) {
    const path = new URL(url, 'http://localhost').pathname.replace(/\/+$/, '') || '/';

    return routes[path] ?? (path.startsWith('/news/') ? 'news' : 'page');
}

export function useSiteRoute() {
    const inertiaPage = usePage();

    return computed(() => routeName(inertiaPage.url));
}

export function sectionHref(route, hash) {
    return route === 'home' ? `#${hash}` : `/#${hash}`;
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
