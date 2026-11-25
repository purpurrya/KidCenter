<script setup>
import { usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import { cataloguePath } from '../router';
import { useAccountLogin } from '../composables/useAccountLogin';

const layout = computed(() => usePage().props.layout);
const site = computed(() => layout.value.site);
const year = new Date().getFullYear();
const { openAccount } = useAccountLogin();

const links = computed(() => [
    { label: 'Пространство', path: '/space/' },
    { label: 'Билеты и услуги', path: cataloguePath },
    { label: 'Праздничные пакеты', path: '/party-packages/' },
    { label: 'Пати-комнаты', path: '/party-rooms/' },
    { label: 'Квесты', path: '/quests/' },
    { label: 'Аниматоры', path: '/animators/' },
    { label: 'Кафе', path: '/cafe/' },
    ...(usePage().props.showNewsNavigation ? [{ label: 'Новости', path: '/news' }] : []),
    { label: 'Контакты', path: '/contacts/' },
    ...layout.value.footer.pages.map((item) => ({ label: item.title, path: item.href })),
]);

const icons = { telegram: '/images/telegram.svg', vk: '/images/vk.svg' };
</script>
<template>
    <footer class="site-footer">
        <div class="site-footer__inner container" data-reveal="fade">
            <picture class="site-footer__logo">
                <source media="(max-width: 767px)" srcset="/images/logo-footer-mobile.svg" width="350" height="41" />
                <img src="/images/logo-footer.svg" :alt="site.name" width="162" height="171" loading="lazy" />
            </picture>
            <nav class="site-footer__nav" aria-label="Навигация в подвале">
                <a v-for="item in links" :key="item.path" :href="item.path">{{ item.label }}</a>
                <a href="/account/" @click.prevent="openAccount">Личный кабинет</a>
            </nav>
            <div class="site-footer__contacts">
                {{ site.address }}<br />{{ [site.venue, site.floor].filter(Boolean).join(', ') }}<br /><span>{{
                    [site.workingDays, site.workingHours].filter(Boolean).join(', ')
                }}</span>
            </div>
            <div v-if="layout.messengers.length" class="site-footer__socials" aria-label="Мы в соцсетях">
                <a
                    v-for="item in layout.messengers"
                    :key="item.type"
                    class="social-icon"
                    :href="item.href"
                    target="_blank"
                    rel="noopener"
                    :aria-label="item.label"
                >
                    <img
                        v-if="icons[item.type]"
                        :src="icons[item.type]"
                        :alt="item.label"
                        width="24"
                        height="24"
                        loading="lazy"
                    />
                    <span v-else class="social-icon__text">{{ item.label }}</span>
                </a>
            </div>
            <div class="site-footer__legal">
                <span class="site-footer__copyright">© {{ site.name }} {{ year }}</span>
                <span v-if="site.legalInfo" class="site-footer__requisites">{{ site.legalInfo }}</span>
                <a v-for="document in layout.footer.documents" :key="document.href" :href="document.href">{{ document.title }}</a>
            </div>
            <div class="site-footer__credit">
                Сделано в
                <span class="site-footer__credit-logo" role="img" aria-label="ДВИП"></span>
            </div>
        </div>
    </footer>
</template>

<style scoped>
.social-icon__text {
    font-size: 12px;
    font-weight: 700;
    color: var(--cream);
}
.site-footer__legal {
    flex-wrap: wrap;
}
.site-footer__requisites {
    flex-basis: 100%;
    order: 1;
    white-space: pre-line;
}
@media (min-width: 768px) {
    .site-footer__nav {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        column-gap: 32px;
    }
    .site-footer__legal {
        contain: inline-size;
    }
}
@media (min-width: 1280px) {
    .site-footer__inner {
        grid-template-columns:
            max(130px, 11.25vw)
            max-content max-content max-content 168px;
        column-gap: 32px;
        justify-content: space-between;
    }
    .site-footer__logo {
        grid-area: 1 / 1;
    }
    .site-footer__logo img {
        width: 100%;
        height: auto;
    }
    .site-footer__nav {
        grid-area: 1 / 2 / 2 / 4;
        grid-template-columns: subgrid;
        column-gap: normal;
        padding: 0;
    }
    .site-footer__contacts {
        grid-area: 1 / 4;
    }
    .site-footer__socials {
        grid-area: 1 / 5;
    }
    .site-footer__legal {
        grid-area: 2 / 1 / 3 / 5;
    }
    .site-footer__credit {
        grid-area: 2 / 5;
    }
}
@media (min-width: 768px) and (max-width: 1279px) {
    .site-footer__inner {
        grid-template-columns: 160px minmax(300px, 1fr);
        gap: 40px 32px;
    }
    .site-footer__logo {
        grid-area: 1 / 1;
    }
    .site-footer__nav {
        grid-area: 1 / 2;
    }
    .site-footer__contacts {
        grid-area: 2 / 1;
    }
    .site-footer__socials {
        grid-area: 2 / 2;
    }
    .site-footer__legal {
        grid-column: 1 / -1;
        grid-row: 3;
    }
    .site-footer__credit {
        grid-column: 2;
        grid-row: 4;
    }
}
</style>
