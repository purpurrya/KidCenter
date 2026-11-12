<script setup lang="ts">
import type { SectionPage } from '@/types';

defineProps<{ page: SectionPage }>();
</script>

<template>
    <section class="bg-surface">
        <div class="container-site py-10 sm:py-14">
            <h1 class="text-3xl font-extrabold sm:text-4xl">{{ page.title }}</h1>
            <p v-if="page.lead" class="mt-3 max-w-2xl text-lg text-muted">{{ page.lead }}</p>
        </div>
    </section>
</template>
