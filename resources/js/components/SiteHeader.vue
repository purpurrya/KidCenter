<script setup lang="ts">
import { Link, router, usePage } from '@inertiajs/vue3';
import { computed, onMounted, onUnmounted, ref } from 'vue';

const page = usePage();
const layout = computed(() => page.props.layout);
const menuOpen = ref(false);

let stopListening: (() => void) | undefined;
onMounted(() => (stopListening = router.on('navigate', () => (menuOpen.value = false))));
onUnmounted(() => stopListening?.());
</script>

<template>
    <header class="sticky top-0 z-40 border-b border-black/5 bg-white/95 backdrop-blur">
        <div class="container-site flex h-16 items-center gap-4">
            <Link href="/" class="text-lg font-extrabold whitespace-nowrap text-brand">{{ layout.site.name }}</Link>

            <nav class="ml-6 hidden gap-5 text-sm font-semibold whitespace-nowrap xl:flex">
                <Link v-for="item in layout.menu" :key="item.href" :href="item.href" class="hover:text-brand">
                    {{ item.title }}
                </Link>
            </nav>

            <div class="ml-auto flex items-center gap-2">
                <a v-if="layout.phones[0]" :href="layout.phones[0].href" class="hidden font-semibold whitespace-nowrap md:block">
                    {{ layout.phones[0].number }}
                </a>
                <Link href="/parties" class="btn-primary hidden sm:inline-flex">Организовать праздник</Link>
                <a
                    v-if="layout.site.accountUrl"
                    :href="layout.site.accountUrl"
                    class="btn-outline hidden sm:inline-flex"
                    target="_blank"
                    rel="noopener"
                >
                    Личный кабинет
                </a>
                <button
                    type="button"
                    class="rounded-full p-2 xl:hidden"
                    :aria-expanded="menuOpen"
                    aria-label="Меню"
                    @click="menuOpen = !menuOpen"
                >
                    <svg class="size-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path v-if="menuOpen" d="M6 6l12 12M18 6L6 18" />
                        <path v-else d="M4 7h16M4 12h16M4 17h16" />
                    </svg>
                </button>
            </div>
        </div>

        <nav v-if="menuOpen" class="border-t border-black/5 xl:hidden">
            <div class="container-site flex flex-col gap-1 py-3">
                <Link
                    v-for="item in layout.menu"
                    :key="item.href"
                    :href="item.href"
                    class="rounded-lg px-2 py-2 font-semibold hover:bg-surface"
                >
                    {{ item.title }}
                </Link>
                <Link href="/parties" class="mt-2 btn-primary">Организовать праздник</Link>
                <a
                    v-if="layout.site.accountUrl"
                    :href="layout.site.accountUrl"
                    class="btn-outline"
                    target="_blank"
                    rel="noopener"
                >
                    Личный кабинет
                </a>
            </div>
        </nav>
    </header>
</template>
