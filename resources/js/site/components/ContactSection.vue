<script setup>
import { usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import VenueMap from './VenueMap.vue';

const site = computed(() => usePage().props.layout.site);
const city = computed(() => site.value.address?.split(',')[0] ?? '');
const street = computed(() => site.value.address?.split(',').slice(1).join(',').trim());
</script>
<template>
    <section id="contacts" class="contacts" data-reveal="fade" aria-labelledby="contacts-title">
        <h2 id="contacts-title">ГДЕ НАС НАЙТИ</h2>
        <div class="contacts__body">
            <VenueMap />
            <div class="contact-card">
                <div class="contact-card__address">
                    <p>Адрес</p>
                    <strong>{{ city.toUpperCase() }},<br />{{ street?.toUpperCase() }}</strong>
                </div>
                <div v-if="site.venue || site.floor" class="contact-card__floor">
                    <p>{{ site.venue }}</p>
                    <strong>{{ site.floor?.toUpperCase() }}</strong>
                </div>
                <div class="contact-card__hours">
                    <p>{{ site.workingDays }}</p>
                    <strong>{{ site.workingHours }}</strong>
                </div>
                <a v-if="site.routeUrl" class="button" :href="site.routeUrl" target="_blank" rel="noopener noreferrer"
                    >Построить маршрут</a
                >
                <div class="contact-card__signpost-window" data-reveal="signpost" aria-hidden="true">
                    <img
                        class="contact-card__signpost"
                        src="/images/signpost.webp"
                        alt=""
                        width="185"
                        height="259"
                        loading="lazy"
                    />
                </div>
            </div>
        </div>
    </section>
</template>
