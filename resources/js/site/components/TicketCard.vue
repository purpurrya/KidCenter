<script setup>
import { usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import UiIcon from './UiIcon.vue';

const props = defineProps({ tariff: { type: Object, required: true } });
const bookingUrl = computed(() => props.tariff.bookingUrl ?? usePage().props.layout.site.bookingUrl);
</script>
<template>
    <article class="ticket" :class="'ticket--' + tariff.variant" data-reveal="ticket">
        <div class="ticket__main">
            <div class="ticket__heading">
                <h3>{{ tariff.title }}</h3>
                <p v-if="tariff.days" class="ticket__days">{{ tariff.days }}</p>
            </div>
            <div class="ticket__price">
                <strong>{{ tariff.price }}</strong
                ><span>{{ tariff.unit }}</span>
            </div>
            <ul class="ticket__features">
                <li v-for="feature in tariff.features" :key="feature"><UiIcon name="check" />{{ feature }}</li>
            </ul>
        </div>
        <div class="ticket__stub">
            <span class="ticket__perforation" aria-hidden="true"></span>
            <a
                class="ticket__action"
                :href="bookingUrl ?? '/contacts/'"
                :target="bookingUrl ? '_blank' : undefined"
                rel="noopener"
            >
                <span>Выбрать дату</span>
                <span class="round-arrow"><UiIcon name="arrow" /></span>
            </a>
        </div>
    </article>
</template>
