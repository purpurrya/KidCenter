<script setup lang="ts">
import PageHero from '@/components/PageHero.vue';
import SeoHead from '@/components/SeoHead.vue';
import type { SectionPage, Seo } from '@/types';

defineProps<{
    page: SectionPage;
    seo: Seo;
}>();
</script>

<template>
    <SeoHead :seo="seo" />
    <PageHero :page="page" />

    <div class="container-site mt-8 max-w-3xl">
        <img v-if="page.image" :src="page.image" :alt="page.title" class="mb-8 rounded-card" />
        <div v-if="page.body" class="prose-site" v-html="page.body" />
    </div>
</template>
