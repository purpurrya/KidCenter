<script setup lang="ts">
import SeoHead from '@/components/SeoHead.vue';
import BrandStars from '@/site/components/BrandStars.vue';
import UiIcon from '@/site/components/UiIcon.vue';
import { useBooking } from '@/site/composables/useBooking';
import type { Faq, SectionPage, Seo, Service } from '@/types';

defineProps<{
    page: SectionPage;
    seo: Seo;
    services: Service[];
    faq: Faq[];
}>();

const book = useBooking();
const money = (value: number) => new Intl.NumberFormat('ru-RU').format(value) + ' ₽';
</script>

<template>
    <SeoHead :seo="seo" />
    <div class="animators-page">
        <section class="animators-intro" aria-labelledby="animators-title">
            <div class="animators-intro__text" data-reveal="fade">
                <a class="animators-back" href="/tickets-and-services/"><UiIcon name="arrow" /> Билеты и услуги</a>
                <h1 id="animators-title">Аниматоры</h1>
                <p v-if="page.lead">{{ page.lead }}</p>
            </div>
            <div class="animators-intro__scene" data-reveal="section-hero">
                <img
                    class="animators-intro__image"
                    src="/images/animators/mascot-stage.webp"
                    alt="Фирменный львёнок на миниатюрной сцене с детьми"
                    width="1536"
                    height="1024"
                    fetchpriority="high"
                />
                <BrandStars variant="section-hero" />
            </div>
        </section>

        <section class="animators-programs" aria-label="Игровые программы">
            <article
                v-for="program in services"
                :key="program.id"
                class="animators-program"
                data-reveal="arch"
                :aria-labelledby="program.id"
            >
                <div v-if="program.image" class="animators-program__media">
                    <img :src="program.image" :alt="program.imageAlt" width="1286" height="1024" loading="lazy" />
                </div>
                <div class="animators-program__card">
                    <div class="animators-program__heading">
                        <h2 :id="program.id">{{ program.title }}</h2>
                        <ul class="animators-facts" aria-label="Параметры программы">
                            <li v-for="fact in program.facts" :key="fact.icon">
                                <UiIcon :name="fact.icon" />
                                <span>{{ fact.text }}</span>
                            </li>
                        </ul>
                    </div>
                    <p v-if="program.description">{{ program.description }}</p>
                    <div v-if="program.activities.length" class="animators-activities">
                        <p>Что будем делать</p>
                        <ul>
                            <li v-for="activity in program.activities" :key="activity">
                                <UiIcon name="check" /><span>{{ activity }}</span>
                            </li>
                        </ul>
                    </div>
                    <div class="animators-program__purchase">
                        <p class="animators-program__price">
                            <span class="sr-only">Цена за программу — </span>{{ money(program.price) }}
                        </p>
                        <button type="button" @click="book(program)">Выбрать дату и время</button>
                    </div>
                </div>
            </article>
        </section>

        <section v-if="faq.length" class="animators-faq" aria-labelledby="animators-faq-title">
            <h2 id="animators-faq-title" data-reveal="fade">Частые вопросы</h2>
            <div class="animators-faq__list" data-reveal="fade">
                <details v-for="(item, index) in faq" :key="item.question" :open="index === 0">
                    <summary>
                        <span>{{ item.question }}</span>
                        <span class="animators-faq__toggle">
                            <UiIcon name="plus" class="animators-faq__plus" />
                            <UiIcon name="minus" class="animators-faq__minus" />
                        </span>
                    </summary>
                    <p>{{ item.answer }}</p>
                </details>
            </div>
        </section>
    </div>
</template>
