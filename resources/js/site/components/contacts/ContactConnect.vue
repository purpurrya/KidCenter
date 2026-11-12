<script setup>
import { usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

const layout = computed(() => usePage().props.layout);
const icons = {
    telegram: '/images/contacts/telegram.svg',
    vk: '/images/contacts/vk.svg',
};
</script>

<template>
    <section class="contacts-page__connect" aria-labelledby="contacts-connect-title" data-reveal="fade">
        <div class="contacts-page__connect-intro">
            <img
                class="contacts-page__mascot"
                src="/images/contacts/mascot.webp"
                alt=""
                width="791"
                height="1064"
                loading="lazy"
                aria-hidden="true"
            />
        </div>
        <div class="contacts-page__connect-body">
            <h2 id="contacts-connect-title">Свяжитесь <span>с нами</span></h2>
            <div class="contacts-page__channels">
                <div v-for="phone in layout.phones" :key="phone.href">
                    <p class="contacts-page__label">{{ phone.label || 'Телефон' }}</p>
                    <a class="contacts-page__channel" :href="phone.href">{{ phone.number }}</a>
                </div>
                <div v-if="layout.site.email">
                    <p class="contacts-page__label">Электронная почта</p>
                    <a class="contacts-page__channel" :href="`mailto:${layout.site.email}`">{{ layout.site.email }}</a>
                </div>
            </div>
            <div v-if="layout.messengers.length" class="contacts-page__social-block">
                <p class="contacts-page__label">Мы в соцсетях</p>
                <div class="contacts-page__socials">
                    <a
                        v-for="item in layout.messengers"
                        :key="item.type"
                        :href="item.href"
                        target="_blank"
                        rel="noopener"
                        :aria-label="item.label"
                    >
                        <img v-if="icons[item.type]" :src="icons[item.type]" alt="" width="24" height="24" />
                        <span v-else class="contacts-page__social-text">{{ item.label }}</span>
                    </a>
                </div>
            </div>
        </div>
    </section>
</template>

<style scoped>
.contacts-page__connect {
    --contacts-scale: max(1px, 0.0694444444vw);
    --contacts-gutter: max(32px, 3.611111vw);
    color: var(--ink);
    padding: calc(64 * var(--contacts-scale)) var(--contacts-gutter) calc(96 * var(--contacts-scale));
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: calc(64 * var(--contacts-scale));
}
.contacts-page__connect h2 {
    margin: 0;
    text-align: left;
    font: 400 calc(72 * var(--contacts-scale))/1.05 var(--display);
    text-transform: uppercase;
}
.contacts-page__social-text {
    font-size: 12px;
    font-weight: 700;
    color: var(--cream);
}
.contacts-page__connect h2 span {
    color: var(--red);
}
.contacts-page__connect-body {
    display: grid;
    gap: calc(32 * var(--contacts-scale));
    min-width: 0;
}
.contacts-page__channels {
    display: grid;
    gap: calc(32 * var(--contacts-scale));
}
.contacts-page__channel {
    display: inline-block;
    padding: 0;
    min-height: 44px;
    background: transparent;
    font: 400 calc(40 * var(--contacts-scale))/1.15 var(--display);
    overflow-wrap: anywhere;
    text-align: left;
}
.contacts-page__channel:hover {
    color: var(--red);
}
.contacts-page__socials {
    display: flex;
    flex-wrap: wrap;
    gap: 16px;
}
.contacts-page__socials a {
    display: grid;
    place-items: center;
    width: 56px;
    height: 56px;
    border-radius: 50%;
    background: var(--red);
}
.contacts-page__socials a:hover {
    background: #aa2c3b;
}
.contacts-page__channel:focus-visible,
.contacts-page__socials a:focus-visible {
    outline: 3px solid var(--ink);
    outline-offset: 4px;
}
.contacts-page__connect-intro {
    min-width: 0;
}
.contacts-page__mascot {
    width: min(80%, calc(360 * var(--contacts-scale)));
    height: auto;
    margin: 0 auto;
}
.contacts-page__connect-body {
    align-self: center;
}
@media (max-width: 767px) {
    .contacts-page__connect {
        --contacts-scale: 1px;
        grid-template-columns: 1fr;
        gap: 32px;
        padding: 32px 20px 64px;
    }
    .contacts-page__connect h2 {
        font-size: 40px;
    }
    .contacts-page__channel {
        font-size: 32px;
    }
}
.contacts-page__label {
    margin: 0 0 calc(12 * var(--contacts-scale));
    font-size: calc(14 * var(--contacts-scale));
    line-height: 20px;
}
:global(.contacts + .contacts-page__connect) {
    padding-top: calc(96 * var(--contacts-scale));
}
@media (max-width: 767px) {
    :global(.contacts + .contacts-page__connect) {
        padding-top: 28px;
    }
}
</style>
