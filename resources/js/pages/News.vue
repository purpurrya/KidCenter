<script setup lang="ts">
import { Head, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import SeoHead from '@/components/SeoHead.vue';
import UiIcon from '@/site/components/UiIcon.vue';
import NewsCard from '@/site/components/news/NewsCard.vue';
import { newsList } from '@/site/news/source';
import type { NewsCardData } from '@/site/news/types';
import type { Seo } from '@/types';

const props = defineProps<{
    news?: NewsCardData[];
    newsPreview?: boolean;
    pagination?: { currentPage: number; lastPage: number };
    seo?: Seo;
}>();
const inertia = usePage();
const cards = computed(() => newsList(props.news, props.newsPreview));
const perPage = 6;
const pageCount = computed(() => props.pagination?.lastPage ?? Math.max(1, Math.ceil(cards.value.length / perPage)));
const currentPage = computed(() => {
    if (props.pagination) return props.pagination.currentPage;
    const query = new URL(inertia.url, 'https://preview.invalid').searchParams.get('page');
    return /^\d+$/.test(query ?? '') ? Math.max(1, Math.min(pageCount.value, Number(query))) : 1;
});
const visibleCards = computed(() => {
    if (props.pagination) return cards.value;
    const start = (currentPage.value - 1) * perPage;
    return cards.value.slice(start, start + perPage);
});
const href = (page: number) => (page === 1 ? '/news' : `/news?page=${page}`);
</script>

<template>
    <SeoHead v-if="seo" :seo="seo" />
    <Head v-else title="Новости" />
    <section class="news-section container" aria-labelledby="news-title">
        <h1 id="news-title" class="news-section__title" data-reveal="fade">Новости</h1>
        <p v-if="!cards.length">Пока нет новостей.</p>
        <div v-else class="news-grid">
            <NewsCard v-for="item in visibleCards" :key="item.slug" :item="item" />
        </div>
        <nav v-if="pageCount > 1" class="news-pagination" data-reveal="fade" aria-label="Страницы новостей">
            <a v-if="currentPage > 1" :href="href(currentPage - 1)" aria-label="Предыдущая страница">
                <UiIcon name="arrow" class="news-pagination__back" />
            </a>
            <template v-for="page in pageCount" :key="page">
                <span v-if="page === currentPage" aria-current="page" :aria-label="'Страница ' + page">{{ page }}</span>
                <a v-else :href="href(page)" :aria-label="'Страница ' + page">{{ page }}</a>
            </template>
            <a v-if="currentPage < pageCount" :href="href(currentPage + 1)" aria-label="Следующая страница">
                <UiIcon name="arrow" />
            </a>
        </nav>
    </section>
</template>
