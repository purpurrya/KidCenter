<script setup lang="ts">
import UiIcon from '@/site/components/UiIcon.vue';
import { newsDate, newsHref } from '@/site/news/source';
import type { NewsCardData } from '@/site/news/types';

defineProps<{ item: NewsCardData }>();
</script>

<template>
    <article class="news-card">
        <a :href="newsHref(item.slug)">
            <img v-if="item.image" class="news-card__image" :src="item.image" :alt="item.imageAlt" loading="lazy" />
            <div v-else class="news-card__image news-card__image--empty" aria-hidden="true"></div>
            <div class="news-card__content">
                <time :datetime="item.publishedAt">{{ newsDate(item.publishedAt) }}</time>
                <h3>{{ item.title }} <UiIcon name="arrow" /></h3>
                <p>{{ item.excerpt }}</p>
            </div>
        </a>
    </article>
</template>
