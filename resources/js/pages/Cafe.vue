<script setup lang="ts">
import PageHero from '@/components/PageHero.vue';
import SeoHead from '@/components/SeoHead.vue';
import type { MenuCategory, SectionPage, Seo } from '@/types';

defineProps<{
    page: SectionPage;
    seo: Seo;
    categories: MenuCategory[];
}>();

const price = (value: number) => new Intl.NumberFormat('ru-RU', { maximumFractionDigits: 2 }).format(value);
</script>

<template>
    <SeoHead :seo="seo" />
    <PageHero :page="page" />

    <div class="container-site mt-8">
        <div v-if="page.body" class="prose-site" v-html="page.body" />

        <nav v-if="categories.length > 1" class="sticky top-16 z-30 -mx-4 mt-8 flex gap-2 overflow-x-auto bg-white px-4 py-3">
            <a
                v-for="category in categories"
                :key="category.id"
                :href="`#menu-${category.id}`"
                class="btn shrink-0 border border-black/10 text-sm"
            >
                {{ category.name }}
            </a>
        </nav>

        <section v-for="category in categories" :id="`menu-${category.id}`" :key="category.id" class="mt-10 scroll-mt-32">
            <h2 class="text-2xl font-extrabold">{{ category.name }}</h2>
            <ul class="mt-4 grid gap-4 sm:grid-cols-2">
                <li
                    v-for="item in category.items"
                    :key="item.id"
                    class="flex gap-4 rounded-card bg-surface p-4"
                    :class="{ 'opacity-50': !item.available }"
                >
                    <img v-if="item.image" :src="item.image" :alt="item.name" class="size-20 shrink-0 rounded-xl object-cover" />
                    <div class="flex-1">
                        <div class="flex justify-between gap-3">
                            <h3 class="font-bold">{{ item.name }}</h3>
                            <span v-if="item.price !== null" class="font-bold whitespace-nowrap">{{ price(item.price) }} ₽</span>
                        </div>
                        <p v-if="item.weight" class="text-sm text-muted">{{ item.weight }}</p>
                        <p v-if="item.description" class="mt-1 text-sm">{{ item.description }}</p>
                        <p v-if="!item.available" class="mt-1 text-sm font-semibold">Сейчас нет в наличии</p>
                    </div>
                </li>
            </ul>
        </section>
    </div>
</template>
