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

    <article class="container-site mt-10 max-w-3xl">
        <h1 class="text-3xl font-extrabold">{{ document.title }}</h1>
        <p class="mt-2 text-sm text-muted">Редакция {{ document.version }} от {{ document.updatedAt }}</p>

        <a v-if="document.file" :href="document.file" class="mt-6 btn-outline" target="_blank" rel="noopener"> Скачать PDF </a>

        <div v-if="document.body" class="mt-8 prose-site" v-html="document.body" />
    </article>
</template>
