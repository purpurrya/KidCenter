<script setup>
import TicketCard from './TicketCard.vue';
import BrandStars from './BrandStars.vue';

defineProps({ tickets: { type: Array, required: true } });
</script>
<template>
    <section id="tickets" class="tickets" data-reveal="tickets" aria-label="Билеты">
        <div class="tickets__mascot">
            <img src="/images/mascot.webp" alt="Лев Балаганчик показывает на билеты" width="447" height="584" loading="lazy" />
        </div>
        <BrandStars variant="tickets" />
        <div class="tickets__cards ticket-row container">
            <TicketCard v-for="tariff in tickets" :key="tariff.id" :tariff="tariff" />
        </div>
    </section>
</template>
