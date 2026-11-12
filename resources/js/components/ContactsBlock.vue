<script setup lang="ts">
import { usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

defineProps<{ title?: string }>();

const page = usePage();
const layout = computed(() => page.props.layout);
</script>

<template>
    <section class="rounded-card bg-surface p-6 sm:p-8">
        <h2 class="text-2xl font-extrabold">{{ title ?? 'Связаться с нами' }}</h2>

        <div class="mt-5 flex flex-col gap-2">
            <a v-for="phone in layout.phones" :key="phone.href" :href="phone.href" class="text-xl font-bold hover:text-brand">
                {{ phone.number }}
                <span v-if="phone.label" class="ml-1 text-sm font-normal text-muted">{{ phone.label }}</span>
            </a>
            <a v-if="layout.site.email" :href="`mailto:${layout.site.email}`" class="hover:text-brand">
                {{ layout.site.email }}
            </a>
        </div>

        <div v-if="layout.messengers.length" class="mt-5 flex flex-wrap gap-2">
            <a
                v-for="messenger in layout.messengers"
                :key="messenger.type"
                :href="messenger.href"
                class="btn border border-black/10 bg-white text-sm hover:border-brand"
                target="_blank"
                rel="noopener"
            >
                {{ messenger.label }}
            </a>
        </div>

        <p v-if="layout.site.workingHours" class="mt-5 whitespace-pre-line text-muted">
            {{ layout.site.workingHours }}
        </p>
    </section>
</template>
