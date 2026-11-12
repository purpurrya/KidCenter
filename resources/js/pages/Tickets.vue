<script setup lang="ts">
import SeoHead from '@/components/SeoHead.vue';
import BrandStars from '@/site/components/BrandStars.vue';
import ServiceDirections from '@/site/components/ServiceDirections.vue';
import TicketCard from '@/site/components/TicketCard.vue';
import type { Seo, Ticket } from '@/types';

defineProps<{
    seo: Seo;
    tickets: Ticket[];
}>();
</script>

<template>
    <SeoHead :seo="seo" />
    <section id="tickets-and-services" class="catalogue">
        <div class="container">
            <div class="catalogue__intro" data-reveal="catalogue-intro">
                <BrandStars variant="catalogue-intro" />
                <h1 class="catalogue__title" data-reveal="fade">Билеты <span>и услуги</span></h1>
            </div>
            <div class="ticket-row catalogue__tickets">
                <TicketCard v-for="tariff in tickets" :key="tariff.id" :tariff="tariff" data-reveal="ticket" />
            </div>
            <ServiceDirections />
        </div>
    </section>
</template>
