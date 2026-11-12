<script setup lang="ts">
import type { PartyOffer } from '@/types';

defineProps<{ offers: PartyOffer[] }>();

const price = (value: number) => new Intl.NumberFormat('ru-RU').format(value);
</script>

<template>
    <div class="grid gap-5 md:grid-cols-3">
        <article
            v-for="offer in offers"
            :key="offer.id"
            class="flex flex-col overflow-hidden rounded-card border-2 border-dashed border-brand/40 bg-white"
        >
            <img v-if="offer.image" :src="offer.image" :alt="offer.title" class="aspect-video w-full object-cover" />
            <div class="flex flex-1 flex-col p-5">
                <h3 class="text-xl font-extrabold">{{ offer.title }}</h3>
                <p v-if="offer.description" class="mt-2 whitespace-pre-line text-muted">{{ offer.description }}</p>
                <p v-if="offer.priceFrom" class="mt-4 text-lg font-bold">от {{ price(offer.priceFrom) }} ₽</p>
                <a
                    v-if="offer.bookingUrl"
                    :href="offer.bookingUrl"
                    class="mt-auto btn-primary self-start"
                    :class="{ 'mt-4': !offer.priceFrom }"
                    target="_blank"
                    rel="noopener"
                >
                    {{ offer.buttonLabel }}
                </a>
            </div>
        </article>
    </div>
</template>
