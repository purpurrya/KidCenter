<script setup lang="ts">
import { router, usePage } from '@inertiajs/vue3';
import { computed, nextTick, onBeforeUnmount, onMounted, ref, watch } from 'vue';
import AccountLoginModal from '@/site/components/account/AccountLoginModal.vue';
import BookingDialog from '@/site/components/booking/BookingDialog.vue';
import TicketPurchaseDialog from '@/site/components/booking/TicketPurchaseDialog.vue';
import SiteFooter from '@/site/components/SiteFooter.vue';
import SiteHeader from '@/site/components/SiteHeader.vue';
import VisitContactsSection from '@/site/components/VisitContactsSection.vue';
import { useAccountLogin } from '@/site/composables/useAccountLogin';
import { mountPageEntrance } from '@/site/composables/useEntranceMotion';
import { usePlayfulButtons } from '@/site/composables/usePlayfulButtons';
import { useTypograph } from '@/site/composables/useTypograph';
import { useSiteRoute } from '@/site/router';

const route = useSiteRoute();
const page = usePage();
const { loginOpen } = useAccountLogin();

watch(
    () => page.url,
    (url) => {
        if (new URL(url, 'http://localhost').searchParams.get('account') === 'login' && !page.props.customer) {
            loginOpen.value = true;
        }
    },
    { immediate: true },
);

const withContacts = computed(() => ['space', 'rooms', 'quests', 'packages', 'animators'].includes(route.value));

usePlayfulButtons();
useTypograph();

const main = ref<HTMLElement | null>(null);
let stopEntrance: (() => void) | undefined;

function startEntrance() {
    stopEntrance?.();
    stopEntrance = undefined;

    if (route.value !== 'home' && main.value) {
        stopEntrance = mountPageEntrance(main.value);
    }
}

let stopListening: (() => void) | undefined;
let lastPath = '';

onMounted(() => {
    lastPath = window.location.pathname;
    startEntrance();
    stopListening = router.on('navigate', () => {
        if (window.location.pathname === lastPath) {
            return;
        }

        lastPath = window.location.pathname;
        void nextTick(() => {
            startEntrance();
            main.value?.focus({ preventScroll: true });
        });
    });
});

onBeforeUnmount(() => {
    stopListening?.();
    stopEntrance?.();
});
</script>

<template>
    <a class="skip-link" href="#main">Перейти к содержимому</a>
    <SiteHeader />
    <main id="main" ref="main" :class="'page-' + route" tabindex="-1">
        <slot />
        <VisitContactsSection v-if="withContacts" />
    </main>
    <SiteFooter />
    <AccountLoginModal :open="loginOpen" @close="loginOpen = false" />
    <BookingDialog />
    <TicketPurchaseDialog />
</template>
