<script setup lang="ts">
import { computed, ref } from 'vue';
import SeoHead from '@/components/SeoHead.vue';
import { useCatalogueScrollSpy } from '@/site/composables/useCatalogueScrollSpy';
import type { MenuCategory, SectionPage, Seo } from '@/types';

const props = defineProps<{
    page: SectionPage;
    seo: Seo;
    categories: MenuCategory[];
}>();

const categoriesNav = ref<HTMLElement | null>(null);
const sectionIds = computed(() => props.categories.map((category) => `cafe-${category.id}`));
const { activeId } = useCatalogueScrollSpy({ nav: categoriesNav, sectionIds });
const sectionId = (id: string) => `cafe-${id}`;
const money = (value: number) => `${new Intl.NumberFormat('ru-RU').format(value)} ₽`;

function navigateCategory(event: MouseEvent, id: string) {
    if (event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) {
        return;
    }

    event.preventDefault();
    const hash = id === 'all' ? '#cafe-menu' : '#' + sectionId(id);

    if (location.hash !== hash) {
        history.pushState(history.state, '', hash);
    }

    document.getElementById(hash.slice(1))?.scrollIntoView({
        block: 'start',
        behavior: matchMedia('(prefers-reduced-motion: reduce)').matches ? 'instant' : 'smooth',
    });
}
</script>

<template>
    <SeoHead :seo="seo" />
    <section class="cafe-page cafe-page--menu-only" aria-labelledby="cafe-title">
        <header class="cafe-page__intro" data-reveal="fade">
            <h1 id="cafe-title">Кафе <span>и меню</span></h1>
        </header>
        <div class="cafe-page__layout">
            <div id="cafe-menu" class="cafe-catalogue">
                <nav v-if="categories.length > 1" ref="categoriesNav" class="cafe-categories" aria-label="Категории меню">
                    <a
                        href="#cafe-menu"
                        :aria-current="activeId === null ? 'location' : undefined"
                        @click="navigateCategory($event, 'all')"
                        >Все</a
                    >
                    <a
                        v-for="category in categories"
                        :key="category.id"
                        :href="'#' + sectionId(category.id)"
                        :aria-current="activeId === sectionId(category.id) ? 'location' : undefined"
                        @click="navigateCategory($event, category.id)"
                        >{{ category.title }}</a
                    >
                </nav>
                <section
                    v-for="category in categories"
                    :id="sectionId(category.id)"
                    :key="category.id"
                    class="cafe-menu-section"
                    :aria-labelledby="'cafe-heading-' + category.id"
                >
                    <h2 :id="'cafe-heading-' + category.id">{{ category.title }}</h2>
                    <div class="cafe-products" :aria-label="category.title">
                        <article
                            v-for="product in category.products"
                            :key="product.id"
                            class="cafe-product"
                            :class="{ 'cafe-product--unavailable': !product.available }"
                            data-reveal="arch"
                        >
                            <img
                                v-if="product.image"
                                class="cafe-product__image"
                                :src="product.image"
                                :alt="product.title"
                                width="512"
                                height="512"
                                loading="lazy"
                            />
                            <div class="cafe-product__body">
                                <h3>{{ product.title }}</h3>
                                <p v-if="product.description" class="cafe-product__description">{{ product.description }}</p>
                                <p v-if="product.size" class="cafe-product__size">{{ product.size }}</p>
                                <div class="cafe-product__actions">
                                    <strong v-if="product.unitPrice !== null">{{ money(product.unitPrice) }}</strong>
                                    <span v-if="!product.available" class="cafe-product__stop">Нет в наличии</span>
                                </div>
                            </div>
                        </article>
                    </div>
                </section>
            </div>
        </div>
    </section>
</template>

<style scoped>
.cafe-page--menu-only .cafe-page__layout {
    display: block;
}
.cafe-product--unavailable {
    opacity: 0.55;
}
.cafe-product__stop {
    font-size: 14px;
    color: var(--muted);
}
@media (min-width: 1100px) {
    .cafe-page--menu-only .cafe-products {
        grid-template-columns: repeat(4, minmax(0, 1fr));
    }
}
@media (max-width: 1099px) {
    .cafe-page--menu-only {
        padding-bottom: 64px;
    }
}
</style>
