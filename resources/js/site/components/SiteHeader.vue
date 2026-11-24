<script setup>
import { usePage } from '@inertiajs/vue3';
import { computed, nextTick, onBeforeUnmount, onMounted, ref, watch } from 'vue';
import HeaderSocialLinks from './HeaderSocialLinks.vue';
import UiIcon from './UiIcon.vue';
import { cataloguePath, sectionHref, useSiteRoute } from '../router';
import { trapDialogTab } from '../composables/trapDialogTab';
import { useAccountLogin } from '../composables/useAccountLogin';

const page = useSiteRoute();
const layout = computed(() => usePage().props.layout);
const site = computed(() => layout.value.site);
const phone = computed(() => layout.value.phones[0] ?? null);
const { openAccount } = useAccountLogin();
const nav = [
    { label: 'Пространство', path: '/space/', route: 'space' },
    { label: 'Билеты и услуги', path: cataloguePath, route: 'tickets' },
    { label: 'Праздники', path: '/party-packages/', route: 'packages' },
    { label: 'Кафе', path: '/cafe/', route: 'cafe' },
    { label: 'Контакты', path: '/contacts/', route: 'contacts' },
];

const menu = ref(null);
const mounted = ref(false);
const burger = ref(null);
const menuOpen = ref(false);
const compact = ref(false);
const slotHeight = ref(null);
const inner = ref(null);
const COMPACT_AT = 40;
const EXPAND_AT = 12;
let observer;
let frame = 0;
let closing = false;
let animation;
let desktop;
let previousOverflow;

function linkHref(item) {
    return item.path || sectionHref(page.value, item.hash);
}

function measure() {
    if (!inner.value) return;
    const height = inner.value.offsetHeight;
    if (!height) return;
    if (compact.value) document.documentElement.style.setProperty('--compact-header-h', height + 'px');
    else {
        slotHeight.value = height + 'px';
        document.documentElement.style.removeProperty('--compact-header-h');
    }
}
function updateCompact() {
    frame = 0;
    const y = window.scrollY;
    if (!compact.value && y > COMPACT_AT) compact.value = true;
    else if (compact.value && y <= EXPAND_AT) compact.value = false;
}
function onScroll() {
    if (!frame) frame = requestAnimationFrame(updateCompact);
}

let restoreFocus = true;

function unlockScroll() {
    if (!previousOverflow) return;
    document.body.style.overflow = previousOverflow.body;
    document.documentElement.style.overflow = previousOverflow.root;
    previousOverflow = null;
}
function onClosed() {
    menuOpen.value = false;
    closing = false;
    unlockScroll();
    if (restoreFocus) burger.value?.focus({ preventScroll: true });
    else document.getElementById('main')?.focus({ preventScroll: true });
    restoreFocus = true;
}
async function openFromMenu() {
    if (menu.value?.open) {
        const closed = new Promise((resolve) => menu.value.addEventListener('close', resolve, { once: true }));
        await closeMenu(true);
        await closed;
    }
    await nextTick();
    openAccount();
}

function closeForNavigation() {
    restoreFocus = false;
    closeMenu();
}
function openMenu() {
    if (menu.value.open || closing) return;
    previousOverflow = {
        body: document.body.style.overflow,
        root: document.documentElement.style.overflow,
    };
    document.body.style.overflow = 'hidden';
    document.documentElement.style.overflow = 'hidden';
    menu.value.showModal();
    menu.value.scrollTop = 0;
    menuOpen.value = true;
    if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        animation = menu.value.animate([{ transform: 'translateX(100%)' }, { transform: 'translateX(0)' }], {
            duration: 300,
            easing: 'cubic-bezier(.2,.7,.3,1)',
        });
    }
}
async function closeMenu(immediate = false) {
    if (!menu.value?.open || closing) return;
    closing = true;
    animation?.cancel();
    if (!immediate && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        menu.value.classList.add('is-closing');
        animation = menu.value.animate([{ transform: 'translateX(0)' }, { transform: 'translateX(100%)' }], {
            duration: 220,
            easing: 'cubic-bezier(.4,0,.8,.3)',
            fill: 'forwards',
        });
        try {
            await animation.finished;
        } catch {}
    }
    if (menu.value) {
        menu.value.close();
        menu.value.classList.remove('is-closing');
    }
    animation?.cancel();
}
function onBackdrop(event) {
    if (event.target !== menu.value) return;
    const box = menu.value.getBoundingClientRect();
    if (event.clientX < box.left || event.clientX > box.right || event.clientY < box.top || event.clientY > box.bottom)
        closeMenu();
}
function onViewportChange(event) {
    if (event.matches) closeMenu(true);
}
onMounted(() => {
    mounted.value = true;
    desktop = window.matchMedia('(min-width: 1280px)');
    desktop.addEventListener('change', onViewportChange);
    measure();
    updateCompact();
    if ('ResizeObserver' in window) {
        observer = new ResizeObserver(() => measure());
        if (inner.value) observer.observe(inner.value);
    }
    document.fonts?.ready.then(measure).catch(() => {});
    window.addEventListener('scroll', onScroll, { passive: true });
    window.addEventListener('resize', onScroll);
    window.addEventListener('hashchange', updateCompact);
});
let headerAnimations = [];
watch(compact, async () => {
    headerAnimations.forEach((item) => item.cancel());
    headerAnimations = [];
    if (!inner.value) return;
    const bar = inner.value.closest('header');
    const fromHeight = bar.getBoundingClientRect().height;
    const moving = [...inner.value.querySelectorAll('.site-header__logo, .site-header__actions, .site-header__nav')];
    const before = moving.map((element) => element.getBoundingClientRect());
    await nextTick();
    measure();
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    const toHeight = bar.getBoundingClientRect().height;
    const timing = { duration: 220, easing: 'cubic-bezier(.2,.7,.3,1)' };
    headerAnimations.push(
        bar.animate(
            [
                { height: fromHeight + 'px', overflow: 'clip' },
                { height: toHeight + 'px', overflow: 'clip' },
            ],
            timing,
        ),
    );
    moving.forEach((element, index) => {
        const after = element.getBoundingClientRect();
        if (!after.width || !before[index].width) return;
        headerAnimations.push(
            element.animate(
                [
                    {
                        transform: `translate(${before[index].left - after.left}px, ${before[index].top - after.top}px)`,
                        opacity: 0.65,
                    },
                    { transform: 'translate(0, 0)', opacity: 1 },
                ],
                timing,
            ),
        );
    });
});
onBeforeUnmount(() => {
    desktop?.removeEventListener('change', onViewportChange);
    window.removeEventListener('scroll', onScroll);
    window.removeEventListener('resize', onScroll);
    window.removeEventListener('hashchange', updateCompact);
    observer?.disconnect();
    if (frame) cancelAnimationFrame(frame);
    animation?.cancel();
    headerAnimations.forEach((item) => item.cancel());
    menu.value?.close();
    unlockScroll();
});
</script>

<template>
    <div class="site-header__slot" aria-hidden="true" :style="slotHeight ? { height: slotHeight } : null"></div>
    <header class="site-header" :class="{ 'is-compact': compact }">
        <div ref="inner" class="site-header__inner container">
            <a class="site-header__logo" href="/" :aria-label="`${site.name} — главная`">
                <picture class="site-header__wordmark">
                    <source media="(max-width: 767px)" srcset="/images/logo-vertical.svg" width="64" height="68" />
                    <img src="/images/logo.svg" width="344" height="40" :alt="site.name" />
                </picture>
                <img class="site-header__mark" src="/images/logo-mark.svg" width="44" height="36" alt="" aria-hidden="true" />
            </a>
            <div class="site-header__meta">
                <a
                    class="site-header__address"
                    :href="site.routeUrl ?? '/contacts/'"
                    :target="site.routeUrl ? '_blank' : undefined"
                    rel="noopener noreferrer"
                    :aria-label="`Построить маршрут: ${site.address}`"
                >
                    {{ site.address }}<br />{{ [site.venue, site.floor].filter(Boolean).join(', ') }}
                </a>
                <span class="site-header__divider" aria-hidden="true"></span>
                <div class="site-header__hours">{{ site.workingDays }}<br />{{ site.workingHours }}</div>
            </div>
            <div class="site-header__actions">
                <HeaderSocialLinks class="site-header__socials" :links="layout.messengers" />
                <a v-if="phone" class="site-header__phone" :href="phone.href" :aria-label="'Позвонить: ' + phone.number">
                    <UiIcon name="phoneFill" /><span>{{ phone.number }}</span>
                </a>
                <a class="button button--small site-header__account" href="/account/" @click.prevent="openAccount"
                    >Личный кабинет</a
                >
                <button
                    ref="burger"
                    type="button"
                    class="mobile-menu icon-button"
                    aria-label="Открыть меню"
                    aria-controls="mobile-menu-drawer"
                    :aria-expanded="menuOpen"
                    @click="openMenu"
                >
                    <UiIcon name="menu" />
                </button>
            </div>
            <nav class="site-header__nav" aria-label="Основная навигация">
                <template v-for="item in nav" :key="item.label">
                    <a :href="linkHref(item)" :aria-current="item.route && page === item.route ? 'page' : undefined">{{
                        item.label
                    }}</a>
                </template>
            </nav>
        </div>
    </header>

    <Teleport v-if="mounted" to="body">
        <dialog
            id="mobile-menu-drawer"
            ref="menu"
            class="mobile-drawer"
            :aria-label="`Меню: ${site.name}`"
            @keydown="trapDialogTab(menu, $event)"
            @cancel.prevent="closeMenu()"
            @click="onBackdrop"
            @close="onClosed"
        >
            <div class="mobile-drawer__top">
                <img src="/images/logo.svg" width="190" height="22" :alt="site.name" />
                <button type="button" class="icon-button mobile-drawer__close" aria-label="Закрыть меню" @click="closeMenu()">
                    <UiIcon name="close" />
                </button>
            </div>
            <nav class="mobile-drawer__nav" aria-label="Мобильная навигация">
                <template v-for="item in nav" :key="item.label">
                    <a
                        :href="linkHref(item)"
                        :aria-current="item.route && page === item.route ? 'page' : undefined"
                        @click="closeForNavigation()"
                        >{{ item.label }}</a
                    >
                </template>
            </nav>
            <div class="mobile-drawer__bottom">
                <HeaderSocialLinks class="header-socials--drawer" :links="layout.messengers" />
                <a v-if="phone" :href="phone.href" class="mobile-drawer__phone"><UiIcon name="phoneFill" />{{ phone.number }}</a>
                <a class="button mobile-drawer__account" href="/account/" @click.prevent="openFromMenu">Личный кабинет</a>
            </div>
        </dialog>
    </Teleport>
</template>

<style scoped>
.site-header__socials {
    flex-shrink: 0;
    margin-inline-end: -12px;
}

@media (min-width: 1280px) and (max-width: 1379px) {
    .site-header:not(.is-compact) .site-header__inner {
        grid-template-columns: 304px minmax(0, 1fr) auto;
        column-gap: 24px;
    }

    .site-header:not(.is-compact) .site-header__wordmark img {
        width: 304px;
        height: auto;
    }

    .site-header__meta {
        gap: 16px;
    }
}

@media (min-width: 768px) and (max-width: 1279px) {
    .site-header__socials {
        margin-inline-end: 12px;
    }
}

@media (min-width: 768px) and (max-width: 1023px) {
    .site-header__socials {
        flex-shrink: 1;
        min-width: 44px;
    }

    .site-header__account {
        padding-inline: 16px;
    }
}
@media (max-width: 767px) {
    .site-header__socials {
        display: none;
    }
}
</style>
