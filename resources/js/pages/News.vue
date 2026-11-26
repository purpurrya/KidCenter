<script setup lang="ts">
import SeoHead from '@/components/SeoHead.vue';
import UiIcon from '@/site/components/UiIcon.vue';
import NewsCard from '@/site/components/news/NewsCard.vue';
import type { NewsCardData } from '@/site/news/types';
import type { Seo } from '@/types';

defineProps<{
    news: NewsCardData[];
    pagination: { currentPage: number; lastPage: number };
    seo: Seo;
}>();
const href = (page: number) => (page === 1 ? '/news' : `/news?page=${page}`);
</script>

<template>
    <SeoHead :seo="seo" />
    <section class="news-section container" aria-labelledby="news-title">
        <h1 id="news-title" class="news-section__title" data-reveal="fade">Новости</h1>
        <p v-if="!news.length">Пока нет новостей.</p>
        <div v-else class="news-grid">
            <NewsCard v-for="item in news" :key="item.slug" :item="item" />
        </div>
        <nav v-if="pagination.lastPage > 1" class="news-pagination" data-reveal="fade" aria-label="Страницы новостей">
            <a v-if="pagination.currentPage > 1" :href="href(pagination.currentPage - 1)" aria-label="Предыдущая страница">
                <UiIcon name="arrow" class="news-pagination__back" />
            </a>
            <template v-for="page in pagination.lastPage" :key="page">
                <span v-if="page === pagination.currentPage" aria-current="page" :aria-label="'Страница ' + page">{{
                    page
                }}</span>
                <a v-else :href="href(page)" :aria-label="'Страница ' + page">{{ page }}</a>
            </template>
            <a
                v-if="pagination.currentPage < pagination.lastPage"
                :href="href(pagination.currentPage + 1)"
                aria-label="Следующая страница"
            >
                <UiIcon name="arrow" />
            </a>
        </nav>
    </section>
</template>
