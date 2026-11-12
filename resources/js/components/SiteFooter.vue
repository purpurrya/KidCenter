<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

const page = usePage();
const layout = computed(() => page.props.layout);
const year = new Date().getFullYear();
</script>

<template>
    <footer class="mt-16 bg-ink text-white/80">
        <div class="container-site grid gap-8 py-10 sm:grid-cols-3">
            <div>
                <p class="text-lg font-extrabold text-white">{{ layout.site.name }}</p>
                <p v-if="layout.site.address" class="mt-2">{{ layout.site.address }}</p>
                <a v-for="phone in layout.phones" :key="phone.href" :href="phone.href" class="mt-1 block hover:text-white">
                    {{ phone.number }}
                </a>
                <a v-if="layout.site.email" :href="`mailto:${layout.site.email}`" class="mt-1 block hover:text-white">
                    {{ layout.site.email }}
                </a>
                <div v-if="layout.messengers.length" class="mt-3 flex flex-wrap gap-3 text-sm">
                    <a
                        v-for="messenger in layout.messengers"
                        :key="messenger.type"
                        :href="messenger.href"
                        class="underline hover:text-white"
                        target="_blank"
                        rel="noopener"
                    >
                        {{ messenger.label }}
                    </a>
                </div>
            </div>

            <nav v-if="layout.footer.pages.length" class="flex flex-col gap-2">
                <Link v-for="item in layout.footer.pages" :key="item.href" :href="item.href" class="hover:text-white">
                    {{ item.title }}
                </Link>
            </nav>

            <nav v-if="layout.footer.documents.length" class="flex flex-col gap-2 text-sm">
                <Link v-for="item in layout.footer.documents" :key="item.href" :href="item.href" class="hover:text-white">
                    {{ item.title }}
                </Link>
            </nav>
        </div>

        <div class="border-t border-white/10">
            <p class="container-site py-4 text-xs whitespace-pre-line text-white/50">
                © {{ year }} {{ layout.site.name }}<template v-if="layout.site.legalInfo">. {{ layout.site.legalInfo }}</template>
            </p>
        </div>
    </footer>
</template>
