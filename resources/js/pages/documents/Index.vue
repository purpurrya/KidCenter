<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import PageHero from '@/components/PageHero.vue';
import SeoHead from '@/components/SeoHead.vue';
import type { SectionPage, Seo } from '@/types';

defineProps<{
    page: SectionPage;
    seo: Seo;
    documents: { title: string; kind: string; href: string }[];
}>();
</script>

<template>
    <SeoHead :seo="seo" />
    <PageHero :page="page" />

    <ul class="container-site mt-8 max-w-3xl divide-y divide-black/10">
        <li v-for="document in documents" :key="document.href" class="py-4">
            <Link :href="document.href" class="text-lg font-bold hover:text-brand">{{ document.title }}</Link>
            <p class="text-sm text-muted">{{ document.kind }}</p>
        </li>
    </ul>
</template>
