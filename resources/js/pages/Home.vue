<script setup lang="ts">
import { computed } from 'vue';
import SeoHead from '@/components/SeoHead.vue';
import DirectionsSection from '@/site/components/DirectionsSection.vue';
import HomeHero from '@/site/components/HomeHero.vue';
import TicketsSection from '@/site/components/TicketsSection.vue';
import VisitContactsSection from '@/site/components/VisitContactsSection.vue';
import VisitFaq from '@/site/components/VisitFaq.vue';
import NewsCard from '@/site/components/news/NewsCard.vue';
import { newsList } from '@/site/news/source';
import type { NewsCardData } from '@/site/news/types';
import { useEntranceMotion } from '@/site/composables/useEntranceMotion';
import type { Faq, Seo, Ticket } from '@/types';

const props = defineProps<{
    seo: Seo;
    tickets: Ticket[];
    faq: Faq[];
    news?: NewsCardData[];
    newsPreview?: boolean;
}>();

const latestNews = computed(() => newsList(props.news, props.newsPreview).slice(0, 3));
useEntranceMotion();
</script>

<template>
    <SeoHead :seo="seo" />
    <HomeHero />
    <DirectionsSection />
    <TicketsSection :tickets="tickets" />
    <section v-if="latestNews.length" class="news-section news-section--home container" aria-labelledby="home-news-title">
        <h2 id="home-news-title" class="news-section__title" data-reveal="fade">Новости <span>Балаганчика</span></h2>
        <div class="news-grid">
            <NewsCard v-for="item in latestNews" :key="item.slug" :item="item" />
        </div>
        <a class="button button--small button--secondary news-section__all" href="/news">Все новости</a>
    </section>
    <VisitFaq :questions="faq" />
    <VisitContactsSection />
</template>
