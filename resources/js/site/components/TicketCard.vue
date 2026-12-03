<script setup>
import { usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import UiIcon from './UiIcon.vue';
import { useBooking, useTicketPurchase } from '../composables/useBooking';

const props = defineProps({ tariff: { type: Object, required: true } });
const book = useBooking();
const purchase = useTicketPurchase();
const buy = () => {
    purchase.value = { ...props.tariff };
};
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
            <button v-if="tariff.onlinePurchase" type="button" class="ticket__action" @click="buy">
                <span>Купить билет</span>
                <span class="round-arrow"><UiIcon name="arrow" /></span>
            </button>
            <a v-else-if="bookingUrl" class="ticket__action" :href="bookingUrl" target="_blank" rel="noopener">
                <span>Купить билет</span>
                <span class="round-arrow"><UiIcon name="arrow" /></span>
            </a>
            <button v-else type="button" class="ticket__action" @click="book(tariff, 'ticket')">
                <span>Выбрать дату</span>
                <span class="round-arrow"><UiIcon name="arrow" /></span>
            </button>
        </div>
    </article>
</template>
