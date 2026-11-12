<script setup lang="ts">
import CallbackForm from '@/components/CallbackForm.vue';
import ContactsBlock from '@/components/ContactsBlock.vue';
import PageHero from '@/components/PageHero.vue';
import PartyOffers from '@/components/PartyOffers.vue';
import SeoHead from '@/components/SeoHead.vue';
import type { PartyOffer, SectionPage, Seo } from '@/types';

defineProps<{
    page: SectionPage;
    seo: Seo;
    offers: PartyOffer[];
}>();
</script>

<template>
    <SeoHead :seo="seo" />
    <PageHero :page="page" />

    <div class="container-site mt-10">
        <PartyOffers v-if="offers.length" :offers="offers" />
        <div v-if="page.body" class="mt-12 prose-site" v-html="page.body" />
        <div class="mt-12 grid gap-6 lg:grid-cols-2">
            <CallbackForm title="Поможем собрать праздник" />
            <ContactsBlock title="Остались вопросы?" />
        </div>
    </div>
</template>
