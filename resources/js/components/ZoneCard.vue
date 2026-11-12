<script setup lang="ts">
import type { Zone } from '@/types';

defineProps<{ zone: Zone }>();
</script>

<template>
    <article class="overflow-hidden rounded-card bg-surface">
        <img v-if="zone.image" :src="zone.image" :alt="zone.name" class="aspect-[4/3] w-full object-cover" />
        <div class="p-5">
            <span class="rounded-full bg-accent/15 px-3 py-1 text-sm font-semibold text-accent">{{ zone.age }}</span>
            <h3 class="mt-3 text-lg font-extrabold">{{ zone.name }}</h3>
            <p v-if="zone.summary" class="mt-1 text-muted">{{ zone.summary }}</p>
        </div>
    </article>
</template>
