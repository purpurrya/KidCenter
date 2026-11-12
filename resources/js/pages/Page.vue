<script setup lang="ts">
import SeoHead from '@/components/SeoHead.vue';
import type { SectionPage, Seo } from '@/types';

defineProps<{
    page: SectionPage;
    seo: Seo;
}>();
</script>

<template>
    <SeoHead :seo="seo" />
    <article class="text-page container">
        <h1 data-reveal="fade">{{ page.title }}</h1>
        <p v-if="page.lead" class="text-page__lead">{{ page.lead }}</p>
        <img v-if="page.image" class="text-page__image" :src="page.image" :alt="page.title" />
        <div v-if="page.body" class="text-page__body" v-html="page.body" />
    </article>
</template>
