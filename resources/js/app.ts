import { createInertiaApp } from '@inertiajs/vue3';
import { createSSRApp, h, type DefineComponent } from 'vue';
import SiteLayout from '@/layouts/SiteLayout.vue';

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
        color: '#ff6b3d',
    },
});
