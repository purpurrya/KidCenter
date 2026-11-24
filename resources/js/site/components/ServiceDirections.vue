<script setup>
import CardLinkTitle from './CardLinkTitle.vue';
import { services } from '../config/services';
defineProps({
    headingTag: {
        type: String,
        default: 'h2',
        validator: (value) => ['h2', 'h3'].includes(value),
    },
});
</script>

<template>
    <div class="catalogue__directions">
        <article v-for="item in services" :id="item.id" :key="item.id" class="catalogue-entry" data-reveal="arch">
            <div class="catalogue-entry__media">
                <img
                    :src="'/images/' + item.image + '.webp'"
                    :alt="item.alt"
                    :width="item.width || 1200"
                    :height="item.height || 1174"
                    loading="lazy"
                />
            </div>
            <div class="catalogue-entry__body">
                <component :is="headingTag" class="catalogue-entry__title"><CardLinkTitle :title="item.title" /></component>
                <p class="catalogue-entry__text">{{ item.text }}</p>
            </div>
            <a class="catalogue-entry__hit" :href="'/' + item.id + '/'" :aria-label="item.title"></a>
        </article>
    </div>
</template>
