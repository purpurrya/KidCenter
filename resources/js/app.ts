import { createInertiaApp } from '@inertiajs/vue3';
import { createSSRApp, h, type DefineComponent } from 'vue';
import SiteLayout from '@/layouts/SiteLayout.vue';
import { interceptLinks } from '@/site/router';

interceptLinks();

void createInertiaApp({
    title: (title) => title,
    resolve: (name) => {
        const pages = import.meta.glob<DefineComponent>('./pages/**/*.vue', { eager: true });
        const page = pages[`./pages/${name}.vue`];
        page.default.layout ??= SiteLayout;

        return page;
    },
    setup({ el, App, props, plugin }) {
        createSSRApp({ render: () => h(App, props) })
            .use(plugin)
            .mount(el);
    },
    progress: {
        color: '#c83b4a',
    },
});
