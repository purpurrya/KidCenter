<script setup lang="ts">
import { onMounted, onUnmounted, ref } from 'vue';
import PageHero from '@/components/PageHero.vue';
import SeoHead from '@/components/SeoHead.vue';
import type { SectionPage, Seo } from '@/types';

interface Photo {
    id: number;
    src: string;
    caption: string | null;
}

defineProps<{
    page: SectionPage;
    seo: Seo;
    albums: { id: number; title: string; photos: Photo[] }[];
}>();

const opened = ref<Photo | null>(null);

const onKeydown = (event: KeyboardEvent) => {
    if (event.key === 'Escape') {
        opened.value = null;
    }
};

onMounted(() => {
    window.addEventListener('keydown', onKeydown);
});
onUnmounted(() => {
    window.removeEventListener('keydown', onKeydown);
});
</script>

<template>
    <SeoHead :seo="seo" />
    <PageHero :page="page" />

    <div class="container-site">
        <section v-for="album in albums" :key="album.id" class="mt-10">
            <h2 v-if="albums.length > 1" class="text-2xl font-extrabold">{{ album.title }}</h2>
            <div class="mt-4 grid grid-cols-2 gap-3 md:grid-cols-4">
                <button
                    v-for="photo in album.photos"
                    :key="photo.id"
                    type="button"
                    class="overflow-hidden rounded-xl"
                    @click="opened = photo"
                >
                    <img
                        :src="photo.src"
                        :alt="photo.caption ?? album.title"
                        loading="lazy"
                        class="aspect-square w-full object-cover transition hover:scale-105"
                    />
                </button>
            </div>
        </section>
    </div>

    <div v-if="opened" class="fixed inset-0 z-50 flex items-center justify-center bg-black/85 p-4" @click="opened = null">
        <figure class="max-h-full">
            <img :src="opened.src" :alt="opened.caption ?? ''" class="max-h-[85vh] rounded-xl" />
            <figcaption v-if="opened.caption" class="mt-2 text-center text-white">{{ opened.caption }}</figcaption>
        </figure>
    </div>
</template>
