<script setup lang="ts">
import SeoHead from '@/components/SeoHead.vue';
import DirectionsSection from '@/site/components/DirectionsSection.vue';
import HomeHero from '@/site/components/HomeHero.vue';
import TicketsSection from '@/site/components/TicketsSection.vue';
import VisitContactsSection from '@/site/components/VisitContactsSection.vue';
import VisitFaq from '@/site/components/VisitFaq.vue';
import { useEntranceMotion } from '@/site/composables/useEntranceMotion';
import type { Faq, Seo, Ticket } from '@/types';

defineProps<{
    seo: Seo;
    tickets: Ticket[];
    faq: Faq[];
}>();

useEntranceMotion();
</script>

<template>
    <SeoHead :seo="seo" />
    <HomeHero />
    <DirectionsSection />
    <TicketsSection :tickets="tickets" />
    <VisitFaq :questions="faq" />
    <VisitContactsSection />
</template>
