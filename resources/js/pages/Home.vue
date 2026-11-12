<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import CallbackForm from '@/components/CallbackForm.vue';
import ContactsBlock from '@/components/ContactsBlock.vue';
import PartyOffers from '@/components/PartyOffers.vue';
import SeoHead from '@/components/SeoHead.vue';
import ZoneCard from '@/components/ZoneCard.vue';
import type { PartyOffer, SectionPage, Seo, Zone } from '@/types';

defineProps<{
    page: SectionPage;
    seo: Seo;
    zones: Zone[];
    offers: PartyOffer[];
}>();
</script>

<template>
    <SeoHead :seo="seo" />

    <section class="bg-surface">
        <div class="container-site grid items-center gap-8 py-12 sm:py-20 md:grid-cols-2">
            <div>
                <h1 class="text-4xl leading-tight font-extrabold sm:text-5xl">{{ page.title }}</h1>
                <p v-if="page.lead" class="mt-4 text-lg text-muted">{{ page.lead }}</p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <Link href="/parties" class="btn-primary">Организовать праздник</Link>
                    <Link href="/zones" class="btn-outline">Зоны и активности</Link>
                </div>
            </div>
            <img v-if="page.image" :src="page.image" :alt="page.title" class="rounded-card object-cover" />
        </div>
    </section>

    <section v-if="page.body" class="container-site mt-12 prose-site" v-html="page.body" />

    <section v-if="zones.length" class="container-site mt-16">
        <div class="flex items-end justify-between gap-4">
            <h2 class="text-3xl font-extrabold">Зоны и активности</h2>
            <Link href="/zones" class="font-semibold text-brand">Все зоны →</Link>
        </div>
        <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            <ZoneCard v-for="zone in zones" :key="zone.id" :zone="zone" />
        </div>
    </section>

    <section v-if="offers.length" class="container-site mt-16">
        <h2 class="text-3xl font-extrabold">Праздники</h2>
        <PartyOffers class="mt-6" :offers="offers" />
    </section>

    <div class="container-site mt-16 grid gap-6 lg:grid-cols-2">
        <ContactsBlock />
        <CallbackForm />
    </div>
</template>
