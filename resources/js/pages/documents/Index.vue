<script setup lang="ts">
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
    <article class="text-page container">
        <h1>{{ page.title }}</h1>
        <ul class="text-page__list">
            <li v-for="document in documents" :key="document.href">
                <a :href="document.href">{{ document.title }}</a>
                <span>{{ document.kind }}</span>
            </li>
        </ul>
    </article>
</template>
