<script setup lang="ts">
import { router, usePage } from '@inertiajs/vue3';
import { computed, nextTick, onBeforeUnmount, onMounted, ref, watch } from 'vue';
import SiteFooter from '@/site/components/SiteFooter.vue';
import SiteHeader from '@/site/components/SiteHeader.vue';
import VisitContactsSection from '@/site/components/VisitContactsSection.vue';
import { mountPageEntrance } from '@/site/composables/useEntranceMotion';
import { usePlayfulButtons } from '@/site/composables/usePlayfulButtons';
import { useTypograph } from '@/site/composables/useTypograph';
import { page as route, setCurrentUrl } from '@/site/router';

const inertiaPage = usePage();

setCurrentUrl(inertiaPage.url);
watch(() => inertiaPage.url, setCurrentUrl);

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

onMounted(() => {
    startEntrance();
    stopListening = router.on('navigate', () => {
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
</template>
