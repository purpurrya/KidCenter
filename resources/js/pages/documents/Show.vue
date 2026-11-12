<script setup lang="ts">
import SeoHead from '@/components/SeoHead.vue';
import type { Seo } from '@/types';

defineProps<{
    seo: Seo;
    document: {
        title: string;
        body: string | null;
        file: string | null;
        version: number;
        updatedAt: string;
    };
}>();
</script>

<template>
    <SeoHead :seo="seo" />
    <article class="text-page container">
        <h1>{{ document.title }}</h1>
        <p class="text-page__meta">Редакция {{ document.version }} от {{ document.updatedAt }}</p>
        <a v-if="document.file" :href="document.file" class="button button--small" target="_blank" rel="noopener">Скачать PDF</a>
        <div v-if="document.body" class="text-page__body" v-html="document.body" />
    </article>
</template>
