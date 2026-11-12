<script setup lang="ts">
import { computed, nextTick, onBeforeUnmount, onMounted, ref } from 'vue';
import SeoHead from '@/components/SeoHead.vue';
import BrandStars from '@/site/components/BrandStars.vue';
import ServiceDirections from '@/site/components/ServiceDirections.vue';
import TicketsSection from '@/site/components/TicketsSection.vue';
import UiIcon from '@/site/components/UiIcon.vue';
import type { Attraction, SectionPage, Seo, Ticket } from '@/types';

const props = defineProps<{
    page: SectionPage;
    seo: Seo;
    slides: { image: string; alt: string }[];
    attractions: Attraction[];
    tickets: Ticket[];
}>();

const filters = [
    { id: 'younger', label: 'Помладше (0–7)', hash: 'toddlers' },
    { id: 'older', label: 'Постарше (5–14)', hash: 'attractions' },
] as const;

const slideIndex = ref(0);
const slide = computed(() => props.slides[slideIndex.value]);
let desiredSlideIndex = 0;
let slideRequest = 0;
const slideAssets = new Map<number, Promise<boolean>>();

function preloadSlide(index: number): Promise<boolean> {
    let ready = slideAssets.get(index);

    if (!ready) {
        const image = new Image();
        image.decoding = 'async';
        image.src = props.slides[index].image;
        ready = image
            .decode()
            .then(() => true)
            .catch(() => false);
        slideAssets.set(index, ready);
    }

    return ready;
}

async function changeSlide(direction: number) {
    desiredSlideIndex = (desiredSlideIndex + direction + props.slides.length) % props.slides.length;
    const nextIndex = desiredSlideIndex;
    const request = ++slideRequest;
    const ready = await preloadSlide(nextIndex);

    if (request !== slideRequest) {
        return;
    }

    if (ready) {
        slideIndex.value = nextIndex;
    } else {
        desiredSlideIndex = slideIndex.value;
    }
}

const activeFilter = ref<'younger' | 'older'>('younger');
const attractionsList = ref<HTMLElement | null>(null);
const visibleAttractions = computed(() => props.attractions.filter((item) => item.group === activeFilter.value));

function filterFromHash(): 'younger' | 'older' {
    return ['#attractions', '#older'].includes(window.location.hash) ? 'older' : 'younger';
}

async function selectFilter(filter: (typeof filters)[number]) {
    activeFilter.value = filter.id;
    history.replaceState(history.state, '', window.location.pathname + window.location.search + `#${filter.hash}`);
    await nextTick();
    attractionsList.value?.scrollIntoView({
        block: 'start',
        behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'instant' : 'smooth',
    });
}

function syncFilter() {
    activeFilter.value = filterFromHash();
}

onMounted(() => {
    syncFilter();
    props.slides.forEach((_, index) => void preloadSlide(index));
    window.addEventListener('hashchange', syncFilter);
    window.addEventListener('popstate', syncFilter);
});

onBeforeUnmount(() => {
    slideRequest += 1;
    window.removeEventListener('hashchange', syncFilter);
    window.removeEventListener('popstate', syncFilter);
});
</script>

<template>
    <SeoHead :seo="seo" />
    <div class="space-page">
        <section class="space-hero container" aria-labelledby="space-title">
            <div class="space-hero__intro" data-reveal="fade">
                <BrandStars class="space-hero__stars" variant="space" data-reveal="fade" />
                <h1 id="space-title">О пространстве</h1>
                <p v-if="page.lead">{{ page.lead }}</p>
            </div>
            <div
                v-if="slide"
                class="space-gallery"
                data-reveal="fade"
                role="region"
                aria-roledescription="карусель"
                aria-label="Галерея пространства"
                tabindex="0"
                @keydown.left.prevent="changeSlide(-1)"
                @keydown.right.prevent="changeSlide(1)"
            >
                <div
                    class="space-gallery__slide"
                    role="group"
                    aria-roledescription="слайд"
                    :aria-label="`${slideIndex + 1} из ${slides.length}`"
                >
                    <Transition name="space-slide">
                        <img
                            :key="slide.image"
                            :src="slide.image"
                            :alt="slide.alt"
                            width="1536"
                            height="1024"
                            fetchpriority="high"
                        />
                    </Transition>
                </div>
                <template v-if="slides.length > 1">
                    <button
                        class="space-gallery__arrow space-gallery__arrow--previous"
                        type="button"
                        aria-label="Предыдущий слайд"
                        @click="changeSlide(-1)"
                    >
                        <UiIcon name="arrow" />
                    </button>
                    <button
                        class="space-gallery__arrow space-gallery__arrow--next"
                        type="button"
                        aria-label="Следующий слайд"
                        @click="changeSlide(1)"
                    >
                        <UiIcon name="arrow" />
                    </button>
                </template>
            </div>
        </section>

        <section id="attractions" class="space-attractions container" aria-labelledby="attractions-title">
            <span
                v-for="hash in ['toddlers', 'younger', 'older']"
                :id="hash"
                :key="hash"
                class="space-attractions__anchor"
                aria-hidden="true"
            ></span>
            <div class="space-attractions__intro">
                <h2 id="attractions-title" data-reveal="fade">Аттракционы</h2>
            </div>
            <div class="space-filters" data-reveal="fade" role="group" aria-label="Возраст ребёнка">
                <button
                    v-for="filter in filters"
                    :key="filter.id"
                    type="button"
                    :aria-pressed="activeFilter === filter.id"
                    aria-controls="attractions-list"
                    @click="selectFilter(filter)"
                >
                    {{ filter.label }}
                </button>
            </div>
            <p class="sr-only" role="status" aria-live="polite" aria-atomic="true">
                Показано аттракционов: {{ visibleAttractions.length }}
            </p>
            <ul id="attractions-list" ref="attractionsList" class="space-attractions__grid">
                <li
                    v-for="(item, index) in visibleAttractions"
                    :key="item.id"
                    class="space-attraction"
                    data-reveal="arch"
                    :style="{ '--reveal-delay': `${(index % 2) * 60}ms` }"
                >
                    <img
                        v-if="item.image"
                        :src="item.image"
                        :alt="`Иллюстрация аттракциона «${item.title}»`"
                        width="1024"
                        height="1024"
                        loading="lazy"
                        decoding="async"
                    />
                    <div class="space-attraction__body">
                        <h3>{{ item.title.replace(/Интерактив/g, 'Интерак­тив') }}</h3>
                        <p>{{ item.age }}</p>
                    </div>
                </li>
            </ul>
        </section>

        <TicketsSection :tickets="tickets" />
        <section class="space-services container" aria-labelledby="space-services-title">
            <h2 id="space-services-title" data-reveal="fade">Праздники <span>и приключения</span></h2>
            <ServiceDirections heading-tag="h3" />
        </section>
    </div>
</template>
