<script setup lang="ts">
import ContactsBlock from '@/components/ContactsBlock.vue';
import PageHero from '@/components/PageHero.vue';
import SeoHead from '@/components/SeoHead.vue';
import type { SectionPage, Seo } from '@/types';

defineProps<{
    page: SectionPage;
    seo: Seo;
    items: { id: number; question: string; answer: string }[];
}>();
</script>

<template>
    <SeoHead :seo="seo" />
    <PageHero :page="page" />

    <div class="container-site mt-8 max-w-3xl">
        <details v-for="item in items" :key="item.id" class="group border-b border-black/10 py-4">
            <summary class="flex cursor-pointer list-none justify-between gap-4 text-lg font-bold">
                {{ item.question }}
                <span class="text-brand transition group-open:rotate-45">+</span>
            </summary>
            <div class="mt-3 prose-site" v-html="item.answer" />
        </details>

        <ContactsBlock class="mt-12" title="Не нашли ответ?" />
    </div>
</template>
