<script setup>
const icons = {
    telegram:
        'M18.375 3.49978L15.75 17.4998C15.575 18.3748 14.875 18.3748 14.35 17.9373L9.97495 14.6998L7.78745 16.7998C7.52495 17.0623 7.34995 17.1498 6.99995 17.1498L7.34995 12.5998L15.75 5.94978C16.1 5.59978 15.6625 5.51228 15.3125 5.68728L4.89995 12.2498L1.39995 11.1123C0.612446 10.8498 0.612446 10.3248 1.57495 9.97479L17.5 3.49978C18.2 3.23728 18.55 3.41228 18.375 4.19978V3.49978Z',
    vk: 'M1.74995 4.37493H5.24995C5.51245 8.74994 6.99995 10.9374 8.31245 11.3749V4.37493H11.375V8.39994C12.6875 8.22494 14 6.38743 14.4375 4.37493H17.5C17.0625 6.73743 15.575 8.57494 14.4375 9.44994C15.75 10.1499 17.5 11.8124 18.1125 14.8749H14.7875C14.175 12.9499 12.8625 11.5499 11.375 11.3749V14.8749H10.5C4.81245 14.8749 2.01245 10.9374 1.74995 4.37493Z',
};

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
            <svg
                v-if="icons[item.type]"
                class="header-socials__icon"
                :class="'header-socials__icon--' + item.type"
                viewBox="0 0 21 21"
                fill="currentColor"
                aria-hidden="true"
            >
                <path :d="icons[item.type]" />
            </svg>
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
    translate: 1px;
    rotate: 0deg;
}

.header-socials__icon--vk {
    width: 33px;
    height: 33px;
    translate: 1px 1px;
}

@media (hover: hover) and (prefers-reduced-motion: no-preference) {
    .header-socials__icon {
        transition: rotate 220ms cubic-bezier(0.2, 0.75, 0.3, 1);
    }

    .header-socials a:hover:not(:active) .header-socials__icon {
        rotate: -12deg;
    }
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
