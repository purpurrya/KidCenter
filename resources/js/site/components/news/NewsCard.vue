<script setup lang="ts">
import { newsDate, newsHref } from '@/site/news/source';
import type { NewsCardData } from '@/site/news/types';

defineProps<{ item: NewsCardData }>();
</script>

<template>
    <article class="news-card" data-reveal="arch">
        <a :href="newsHref(item.slug)">
            <img v-if="item.image" class="news-card__image" :src="item.image" :alt="item.imageAlt" loading="lazy" />
            <div v-else class="news-card__image news-card__image--empty" aria-hidden="true"></div>
            <div class="news-card__content">
                <time :datetime="item.publishedAt">{{ newsDate(item.publishedAt) }}</time>
                <h3>{{ item.title }}</h3>
            </div>
        </a>
    </article>
</template>
