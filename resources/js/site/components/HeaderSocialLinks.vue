<script setup>
const icons = { telegram: '/images/telegram.svg', vk: '/images/vk.svg' };

defineProps({ links: { type: Array, required: true } });
</script>

<template>
    <nav v-if="links.length" class="header-socials" aria-label="Мы в соцсетях">
        <a
            v-for="item in links"
            :key="item.href"
            :href="item.href"
            target="_blank"
            rel="noopener noreferrer"
            :aria-label="item.label"
        >
            <span
                v-if="icons[item.type]"
                class="header-socials__icon"
                :class="'header-socials__icon--' + item.type"
                :style="{ '--social-icon': `url(${icons[item.type]})` }"
                aria-hidden="true"
            ></span>
            <span v-else>{{ item.label }}</span>
        </a>
    </nav>
</template>

<style scoped>
.header-socials {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 6px;
}

.header-socials a {
    display: grid;
    min-width: 44px;
    min-height: 44px;
    padding-inline: 6px;
    place-items: center;
    color: var(--muted);
    font-size: 12px;
    font-weight: 700;
    white-space: nowrap;
}

.header-socials__icon {
    width: 29px;
    height: 29px;
    background: currentColor;
    mask: var(--social-icon) center / contain no-repeat;
    mask-position: calc(50% + 1px) center;
}

.header-socials__icon--vk {
    width: 33px;
    height: 33px;
    mask-position: calc(50% + 1px) calc(50% + 1px);
}

.header-socials a:is(:hover, :focus-visible) {
    color: var(--red);
}

.header-socials--drawer a {
    background: var(--sand);
    color: var(--ink);
}

.header-socials--drawer a:is(:hover, :focus-visible) {
    background: color-mix(in srgb, var(--sand) 90%, var(--ink));
}
</style>
