<script setup lang="ts">
import { computed, ref } from 'vue';
import PageHero from '@/components/PageHero.vue';
import SeoHead from '@/components/SeoHead.vue';
import ZoneCard from '@/components/ZoneCard.vue';
import type { SectionPage, Seo, Zone } from '@/types';

const props = defineProps<{
    page: SectionPage;
    seo: Seo;
    zones: Zone[];
}>();

const ages = Array.from({ length: 15 }, (_, age) => age);
const age = ref<number | null>(null);

const visible = computed(() => {
    const selected = age.value;

    return selected === null ? props.zones : props.zones.filter((zone) => zone.ageFrom <= selected && selected <= zone.ageTo);
});
</script>

<template>
    <SeoHead :seo="seo" />
    <PageHero :page="page" />

    <div class="container-site mt-8">
        <label class="flex flex-wrap items-center gap-3 font-semibold">
            Возраст ребёнка
            <select v-model="age" class="rounded-full border border-black/15 px-4 py-2">
                <option :value="null">любой</option>
                <option v-for="value in ages" :key="value" :value="value">
                    {{ value === 0 ? 'до года' : `${value} лет` }}
                </option>
            </select>
        </label>

        <div v-if="page.body" class="mt-8 prose-site" v-html="page.body" />

        <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            <ZoneCard v-for="zone in visible" :key="zone.id" :zone="zone" />
        </div>
        <p v-if="!visible.length" class="mt-8 text-muted">Для этого возраста зон пока нет.</p>
    </div>
</template>
