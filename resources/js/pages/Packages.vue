<script setup lang="ts">
import SeoHead from '@/components/SeoHead.vue';
import CardLinkTitle from '@/site/components/CardLinkTitle.vue';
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

const directions = [
    {
        title: 'Пати-комнаты',
        href: '/party-rooms/',
        image: '/images/rooms/tent.webp',
        alt: 'Комната «Шатёр»: праздничный стол и театральная драпировка',
    },
    {
        title: 'Квесты',
        href: '/quests/',
        image: '/images/quests/space.webp',
        alt: 'Космический квест: ребёнок у игрового пульта',
        kind: 'quests',
    },
    { title: 'Аниматоры', href: '/animators/', image: '/images/animators.webp', alt: 'Лев Балаганчик играет с детьми' },
    { title: 'Семейное кафе', href: '/cafe/', image: '/images/cafe.webp', alt: 'Семейное кафе: столики и зона отдыха' },
];
</script>

<template>
    <SeoHead :seo="seo" />
    <div class="packages-page">
        <section class="packages-intro" aria-labelledby="packages-title">
            <div class="packages-intro__heading" data-reveal="fade">
                <a class="packages-back" href="/tickets-and-services/"><UiIcon name="arrow" />Билеты и услуги</a>
                <h1 id="packages-title">Праздничные <span>пакеты</span></h1>
                <p v-if="page.lead">{{ page.lead }}</p>
            </div>
            <div class="packages-intro__media" data-reveal="section-hero">
                <img
                    class="packages-intro__image"
                    src="/images/packages/party-action.webp"
                    alt="Праздник: ведущий играет с детьми, рядом стол с тортом и подарками"
                    width="1536"
                    height="1024"
                    fetchpriority="high"
                />
                <BrandStars variant="section-hero" />
            </div>
        </section>

        <section class="packages-offers" aria-label="Праздничные пакеты">
            <article
                v-for="offer in services"
                :key="offer.id"
                class="packages-ticket"
                data-reveal="ticket"
                :class="'packages-ticket--' + (offer.tone ?? 'red')"
                :aria-labelledby="offer.id"
            >
                <div class="packages-ticket__body">
                    <h2 :id="offer.id">{{ offer.title }}</h2>
                    <p v-if="offer.description" class="packages-ticket__description">{{ offer.description }}</p>
                    <div class="packages-ticket__price">
                        <p>{{ money(offer.price) }} ₽</p>
                        <span v-if="offer.priceUnit">{{ offer.priceUnit }}</span>
                    </div>
                    <dl class="packages-ticket__included">
                        <div v-for="entry in offer.included" :key="entry.title">
                            <dt>{{ entry.title }}</dt>
                            <dd>{{ entry.details }}</dd>
                        </div>
                    </dl>
                </div>
                <div class="packages-ticket__stub">
                    <button
                        class="packages-ticket__action ticket__action"
                        :aria-label="'Выбрать пакет «' + offer.title + '»'"
                        @click="book(offer)"
                    >
                        <span>Выбрать</span>
                        <span class="packages-ticket__arrow round-arrow"><UiIcon name="arrow" /></span>
                    </button>
                </div>
            </article>
        </section>

        <section class="packages-services" aria-labelledby="packages-services-title">
            <h2 id="packages-services-title" class="sr-only">Другие услуги</h2>
            <div class="packages-services__grid">
                <article
                    v-for="item in directions"
                    :key="item.href"
                    class="direction-card packages-services__card"
                    :class="item.kind ? 'packages-services__card--' + item.kind : undefined"
                    data-reveal="arch"
                >
                    <div class="direction-card__media">
                        <img :src="item.image" :alt="item.alt" width="655" height="641" loading="lazy" />
                    </div>
                    <h3><CardLinkTitle :title="item.title" /></h3>
                    <a class="packages-services__link" :href="item.href" :aria-label="item.title"></a>
                </article>
            </div>
        </section>

        <section v-if="faq.length" class="packages-faq" aria-labelledby="packages-faq-title">
            <h2 id="packages-faq-title" data-reveal="fade">Частые вопросы</h2>
            <div class="packages-faq__list" data-reveal="fade">
                <details v-for="(item, index) in faq" :key="item.question" :open="index === 0">
                    <summary>
                        <span>{{ item.question }}</span>
                        <span class="packages-faq__toggle" aria-hidden="true">
                            <UiIcon class="packages-faq__plus" name="plus" />
                            <UiIcon class="packages-faq__minus" name="minus" />
                        </span>
                    </summary>
                    <p>{{ item.answer }}</p>
                </details>
            </div>
        </section>
    </div>
</template>
