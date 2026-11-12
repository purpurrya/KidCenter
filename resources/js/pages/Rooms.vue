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
const factLabel = (icon: string) => (icon === 'usersFill' ? 'Вместимость' : icon === 'timerFill' ? 'Длительность' : 'Возраст');
</script>

<template>
    <SeoHead :seo="seo" />
    <div class="rooms-page">
        <section class="rooms-intro" aria-labelledby="rooms-title">
            <div class="rooms-intro__text" data-reveal="fade">
                <a class="rooms-back" href="/tickets-and-services/"><UiIcon name="arrow" />Билеты и услуги</a>
                <h1 id="rooms-title">Пати-комнаты</h1>
                <p v-if="page.lead">{{ page.lead }}</p>
            </div>
            <div class="rooms-intro__media" data-reveal="section-hero">
                <BrandStars variant="section-hero" />
                <img
                    class="rooms-intro__image"
                    src="/images/rooms/intro.webp"
                    alt="Иллюстрация пати-комнаты: миниатюра со столом, тортом и сценой"
                    width="1536"
                    height="1024"
                    fetchpriority="high"
                />
            </div>
        </section>

        <section class="rooms-offers" aria-label="Выбрать пати-комнату">
            <article
                v-for="room in services"
                :key="room.id"
                class="rooms-offer"
                data-reveal="arch"
                :aria-labelledby="room.id + '-title'"
            >
                <img
                    v-if="room.image"
                    class="rooms-offer__image"
                    :src="room.image"
                    :alt="room.imageAlt"
                    width="1286"
                    height="1024"
                    loading="lazy"
                />
                <div class="rooms-offer__card">
                    <div class="rooms-offer__heading">
                        <h2 :id="room.id + '-title'">{{ room.title }}</h2>
                        <dl class="rooms-facts">
                            <div v-for="fact in room.facts" :key="fact.icon">
                                <dt>
                                    <span class="sr-only">{{ factLabel(fact.icon) }}</span
                                    ><UiIcon :name="fact.icon" />
                                </dt>
                                <dd>{{ fact.text }}</dd>
                            </div>
                        </dl>
                    </div>
                    <div v-if="room.activities.length" class="rooms-inclusions">
                        <h3>Комната и дополнения</h3>
                        <ul>
                            <li v-for="text in room.activities" :key="text"><UiIcon name="check" />{{ text }}</li>
                        </ul>
                    </div>
                    <div class="rooms-offer__action">
                        <p class="rooms-price">{{ money(room.price) }} ₽</p>
                        <button type="button" :aria-label="'Выбрать дату и время — ' + room.title" @click="book(room)">
                            Выбрать дату и время
                        </button>
                    </div>
                </div>
            </article>
        </section>

        <section v-if="faq.length" class="rooms-faq" aria-labelledby="rooms-faq-title">
            <h2 id="rooms-faq-title" data-reveal="fade">Вопросы о комнатах</h2>
            <div class="rooms-faq__list" data-reveal="fade">
                <details v-for="(item, index) in faq" :key="item.question" :open="index === 0">
                    <summary>
                        {{ item.question
                        }}<span class="rooms-faq__toggle" aria-hidden="true"
                            ><UiIcon name="plus" class="rooms-faq__plus" /><UiIcon name="minus" class="rooms-faq__minus"
                        /></span>
                    </summary>
                    <p>{{ item.answer }}</p>
                </details>
            </div>
        </section>
    </div>
</template>
