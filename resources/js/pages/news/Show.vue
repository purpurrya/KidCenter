<script setup lang="ts">
import SeoHead from '@/components/SeoHead.vue';
import UiIcon from '@/site/components/UiIcon.vue';
import { newsDate, newsHref } from '@/site/news/source';
import type { NewsArticleData, NewsCardData } from '@/site/news/types';
import type { Seo } from '@/types';

defineProps<{
    article: NewsArticleData;
    latest: NewsCardData[];
    seo: Seo;
}>();
</script>

<template>
    <SeoHead :seo="seo" />
    <div class="news-detail container">
        <a class="rooms-back news-detail__back" href="/news"><UiIcon name="arrow" />Все новости</a>
        <article class="text-page news-detail__article">
            <header class="news-detail__heading" data-reveal="fade">
                <h1>{{ article.title }}</h1>
                <time class="text-page__meta" :datetime="article.publishedAt">{{ newsDate(article.publishedAt) }}</time>
            </header>
            <img v-if="article.image" class="text-page__image" data-reveal="arch" :src="article.image" :alt="article.imageAlt" />
            <div class="text-page__body" data-reveal="fade" v-html="article.body" />
        </article>
        <aside v-if="latest.length" class="news-detail__latest" data-reveal="fade" aria-labelledby="latest-news-title">
            <h2 id="latest-news-title">Последние новости</h2>
            <ul>
                <li v-for="item in latest" :key="item.slug">
                    <a :href="newsHref(item.slug)">
                        <time :datetime="item.publishedAt">{{ newsDate(item.publishedAt) }}</time>
                        <span>{{ item.title }}</span>
                    </a>
                </li>
            </ul>
        </aside>
    </div>
</template>
