<script setup>
import { computed } from 'vue';
import UiIcon from './UiIcon.vue';

const props = defineProps({ title: { type: String, required: true } });
const words = computed(() => {
    const start = props.title.lastIndexOf(' ') + 1;
    return { head: props.title.slice(0, start), tail: props.title.slice(start) };
});
</script>

<template>
    <span
        >{{ words.head
        }}<span class="card-link-title__tail">{{ words.tail }}<UiIcon name="arrow" class="card-link-title__arrow" /></span
    ></span>
</template>

<style scoped>
.card-link-title__tail {
    white-space: nowrap;
}

.card-link-title__arrow {
    display: inline-block;
    width: clamp(17px, 0.7em, 30px);
    height: clamp(17px, 0.7em, 30px);
    margin-inline-start: 0.17em;
    vertical-align: -0.03em;
    color: var(--muted);
    stroke: currentColor;
    stroke-width: 10;
    stroke-linejoin: round;
}
</style>
