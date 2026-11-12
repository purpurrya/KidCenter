<script setup>
import { computed, ref } from 'vue';
import { useElasticStar } from '../composables/useElasticStars';

const props = defineProps({
    index: { type: Number, default: undefined }, // optional composition slot
    size: { type: [Number, String], default: undefined },
    color: { type: String, default: undefined },
    rotation: { type: Number, default: undefined },
    duration: { type: Number, default: undefined },
    idle: { type: Boolean, default: true },
    interactive: { type: Boolean, default: true },
});
const element = ref(null);
const starStyle = computed(() => ({
    ...(props.size != null
        ? {
              '--size': typeof props.size === 'number' ? `${props.size}px` : props.size,
          }
        : {}),
    ...(props.color ? { '--color': props.color } : {}),
    ...(props.rotation != null ? { '--rotate': `${props.rotation}deg` } : {}),
    ...(props.duration != null ? { '--idle-duration': `${props.duration}ms` } : {}),
    '--idle-animation': props.idle ? 'star-idle' : 'none',
}));
useElasticStar(element, () => props.interactive);
</script>

<template>
    <i
        ref="element"
        class="brand-star"
        :class="index ? 'brand-star--' + index : undefined"
        :style="starStyle"
        :data-idle="idle"
        :data-interactive="interactive"
        aria-hidden="true"
    ></i>
</template>

<style>
.brand-star {
    position: relative;
    display: inline-block;
    width: var(--size, 48px);
    aspect-ratio: 1;
    background: var(--color, var(--red, #c83b4a));
    mask: url('/images/star.svg') center / contain no-repeat;
    mask-mode: alpha;
    transform: rotate(var(--rotate, 0deg));
    backface-visibility: hidden;
    user-select: none;
    -webkit-user-select: none;
    pointer-events: none;
    animation: var(--idle-animation, star-idle) var(--idle-duration, 6.4s) ease-in-out infinite;
}
.brand-stars > .brand-star {
    position: absolute;
    display: block;
}
@media (hover: hover) {
    .brand-star[data-interactive='true'] {
        pointer-events: auto;
    }
}
@keyframes star-idle {
    0%,
    100% {
        transform: rotate(var(--rotate, 0deg)) scale(1, 1);
    }
    20% {
        transform: rotate(calc(var(--rotate, 0deg) + 4deg)) scale(1.14, 0.88);
    }
    40% {
        transform: rotate(calc(var(--rotate, 0deg) - 3deg)) scale(0.9, 1.12);
    }
    60% {
        transform: rotate(calc(var(--rotate, 0deg) + 3deg)) scale(1.1, 0.92);
    }
    80% {
        transform: rotate(calc(var(--rotate, 0deg) - 2deg)) scale(0.94, 1.07);
    }
}
@media (prefers-reduced-motion: reduce) {
    .brand-star {
        animation: none !important;
        pointer-events: none !important;
    }
}
</style>
