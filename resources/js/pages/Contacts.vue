<script setup lang="ts">
import { onMounted, ref } from 'vue';
import CallbackForm from '@/components/CallbackForm.vue';
import ContactsBlock from '@/components/ContactsBlock.vue';
import PageHero from '@/components/PageHero.vue';
import SeoHead from '@/components/SeoHead.vue';
import type { SectionPage, Seo } from '@/types';

const props = defineProps<{
    page: SectionPage;
    seo: Seo;
    location: {
        address: string | null;
        parking: string | null;
        transport: string | null;
        routes: { yandex: string; dgis: string; apple: string; geo: string; widget: string } | null;
    };
}>();

const routeHref = ref(props.location.routes?.yandex);
const platform = ref<'android' | 'ios' | null>(null);

onMounted(() => {
    const userAgent = navigator.userAgent;

    if (/android/i.test(userAgent)) {
        platform.value = 'android';
        routeHref.value = props.location.routes?.geo;
    } else if (/iphone|ipad|ipod/i.test(userAgent)) {
        platform.value = 'ios';
    }
});
</script>

<template>
    <SeoHead :seo="seo" />
    <PageHero :page="page" />

    <div class="container-site mt-8 grid gap-8 lg:grid-cols-2">
        <div class="flex flex-col gap-6">
            <ContactsBlock />

            <section v-if="location.address">
                <h2 class="text-xl font-extrabold">Адрес</h2>
                <p class="mt-2">{{ location.address }}</p>

                <div v-if="location.routes" class="mt-4 flex flex-wrap gap-2">
                    <a :href="routeHref" class="btn-primary" target="_blank" rel="noopener">Как добраться</a>
                    <a :href="location.routes.yandex" class="btn-outline" target="_blank" rel="noopener">Яндекс.Карты</a>
                    <a :href="location.routes.dgis" class="btn-outline" target="_blank" rel="noopener">2ГИС</a>
                    <a v-if="platform === 'ios'" :href="location.routes.apple" class="btn-outline">Apple Карты</a>
                </div>
            </section>

            <section v-if="location.parking">
                <h2 class="text-xl font-extrabold">Парковка</h2>
                <p class="mt-2 whitespace-pre-line">{{ location.parking }}</p>
            </section>

            <section v-if="location.transport">
                <h2 class="text-xl font-extrabold">Общественный транспорт</h2>
                <p class="mt-2 whitespace-pre-line">{{ location.transport }}</p>
            </section>
        </div>

        <iframe
            v-if="location.routes"
            :src="location.routes.widget"
            title="Карта"
            class="min-h-96 w-full rounded-card border-0"
            loading="lazy"
        />
    </div>

    <div class="container-site mt-10">
        <CallbackForm />
    </div>

    <div v-if="page.body" class="container-site mt-10 prose-site" v-html="page.body" />
</template>
