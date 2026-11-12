<script setup lang="ts">
import { usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import CallbackForm from '@/components/CallbackForm.vue';
import SeoHead from '@/components/SeoHead.vue';
import ContactConnect from '@/site/components/contacts/ContactConnect.vue';
import VenueMap from '@/site/components/VenueMap.vue';
import type { Seo } from '@/types';

defineProps<{
    seo: Seo;
    travel: { icon: string; title: string; text: string }[];
}>();

const site = computed(() => usePage().props.layout.site);
const [city, ...street] = (site.value.address ?? '').split(',');
</script>

<template>
    <SeoHead :seo="seo" />
    <div class="contacts-page">
        <h1 class="contacts-page__title" data-reveal="fade">Где нас <span>найти</span></h1>
        <section class="contacts-page__location" aria-label="Адрес и карта">
            <VenueMap />
            <div class="contacts-page__card" data-reveal="fade">
                <div class="contacts-page__address">
                    <p class="contacts-page__label">Адрес</p>
                    <p class="contacts-page__value contacts-page__address-value">
                        {{ city }},<br />{{ street.join(',').trim() }}
                    </p>
                </div>
                <div class="contacts-page__details">
                    <div v-if="site.venue || site.floor">
                        <p class="contacts-page__label">{{ site.venue }}</p>
                        <p class="contacts-page__value">{{ site.floor }}</p>
                    </div>
                    <div>
                        <p class="contacts-page__label">{{ site.workingDays }}</p>
                        <p class="contacts-page__value contacts-page__hours">{{ site.workingHours }}</p>
                    </div>
                </div>
                <a
                    v-if="site.routeUrl"
                    class="contacts-page__route"
                    :href="site.routeUrl"
                    target="_blank"
                    rel="noopener noreferrer"
                >
                    Построить маршрут
                </a>
                <div class="contacts-page__signpost" data-reveal="fade" aria-hidden="true">
                    <img src="/images/contacts/signpost.webp" alt="" width="185" height="259" />
                </div>
            </div>
        </section>
        <section v-if="travel.length" class="contacts-page__travel" aria-label="Как добраться">
            <div class="contacts-page__travel-grid">
                <article v-for="card in travel" :key="card.icon" class="contacts-page__travel-card" data-reveal="arch">
                    <img :src="`/images/contacts/${card.icon}-fill.svg`" alt="" width="48" height="48" loading="lazy" />
                    <div>
                        <h3>{{ card.title }}</h3>
                        <p>{{ card.text }}</p>
                    </div>
                </article>
            </div>
        </section>
        <ContactConnect />
        <CallbackForm />
    </div>
</template>
