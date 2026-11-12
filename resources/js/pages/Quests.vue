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
const money = (value: number) => new Intl.NumberFormat('ru-RU').format(value);
</script>

<template>
    <SeoHead :seo="seo" />
    <div class="quests-page">
        <header class="quests-intro">
            <a class="quests-back" href="/tickets-and-services/"><UiIcon name="arrow" />Билеты и услуги</a>
            <h1 data-reveal="fade">Квесты</h1>
            <p v-if="page.lead" data-reveal="fade">{{ page.lead }}</p>
            <div class="quests-intro__illustration" data-reveal="section-hero">
                <img
                    class="quests-intro__image"
                    src="/images/quests/hideout.webp"
                    width="1536"
                    height="1024"
                    alt="Сказочное убежище с сундуком и загадками"
                    fetchpriority="high"
                />
                <BrandStars variant="section-hero" />
            </div>
        </header>

        <section class="quests-offers" aria-label="Программы квестов">
            <article v-for="quest in services" :key="quest.id" class="quest-offer" data-reveal="arch" :aria-labelledby="quest.id">
                <img
                    v-if="quest.image"
                    class="quest-offer__photo"
                    :src="quest.image"
                    :alt="quest.imageAlt"
                    width="1286"
                    height="1024"
                    loading="lazy"
                />
                <div class="quest-offer__card">
                    <div class="quest-offer__title-facts">
                        <h2 :id="quest.id">{{ quest.title }}</h2>
                        <ul class="quest-offer__facts" aria-label="Возраст, длительность и команда">
                            <li v-for="fact in quest.facts" :key="fact.icon">
                                <UiIcon :name="fact.icon" /><span>{{ fact.text }}</span>
                            </li>
                        </ul>
                    </div>
                    <p v-if="quest.description" class="quest-offer__story">{{ quest.description }}</p>
                    <div v-if="quest.activities.length" class="quest-offer__activities">
                        <p>Что будем делать</p>
                        <ul>
                            <li v-for="activity in quest.activities" :key="activity">
                                <UiIcon name="check" /><span>{{ activity }}</span>
                            </li>
                        </ul>
                    </div>
                    <div class="quest-offer__actions">
                        <p class="quest-offer__price">
                            <span>{{ money(quest.price) }} ₽</span><small v-if="quest.priceUnit">{{ quest.priceUnit }}</small>
                        </p>
                        <button class="quests-button" type="button" @click="book(quest)">Выбрать дату и время</button>
                    </div>
                </div>
            </article>
        </section>

        <section v-if="faq.length" class="quests-faq" aria-labelledby="quests-faq-title">
            <h2 id="quests-faq-title" data-reveal="fade">Вопросы о квестах</h2>
            <div class="quests-faq__list" data-reveal="fade">
                <details v-for="(item, index) in faq" :key="item.question" :open="index === 0">
                    <summary>
                        <span>{{ item.question }}</span
                        ><span class="quests-faq__toggle"
                            ><UiIcon class="quests-faq__plus" name="plus" /><UiIcon class="quests-faq__minus" name="minus"
                        /></span>
                    </summary>
                    <p>{{ item.answer }}</p>
                </details>
            </div>
        </section>
    </div>
</template>
