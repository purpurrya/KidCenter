<script setup>
import CardLinkTitle from './CardLinkTitle.vue';
const directions = [
    {
        id: 'attractions',
        title: 'Аттракционы',
        image: 'attractions',
        alt: 'Ребёнок на горке рядом с бассейном с шариками',
        href: '/space/#attractions',
    },
    {
        id: 'toddlers',
        title: 'Малышам',
        image: 'toddlers',
        alt: 'Дети играют с мягкими модулями',
        href: '/space/#toddlers',
    },
    {
        id: 'birthdays',
        title: 'Праздничные пакеты',
        image: 'birthday',
        alt: 'Праздничный торт в игровом интерьере',
        href: '/party-packages/',
    },
    {
        id: 'party-rooms',
        title: 'Пати-комнаты',
        image: 'rooms/tent',
        alt: 'Концепт интерьера «Шатёр»: праздничный стол и театральная драпировка',
        href: '/party-rooms/',
    },
    {
        id: 'quests',
        title: 'Квесты',
        image: 'quests/space',
        alt: 'Концепт космического квеста: ребёнок у игрового пульта',
        href: '/quests/',
    },
    {
        id: 'animators',
        title: 'Аниматоры',
        image: 'animators',
        alt: 'Иллюстрация: лев Балаганчик играет с детьми',
        href: '/animators/',
    },
    {
        id: 'family-cafe',
        title: 'Семейное кафе',
        image: 'cafe',
        alt: 'Семейное кафе: столики и уютная зона для отдыха между играми',
        href: '/cafe/',
    },
];
</script>
<template>
    <section id="directions" class="directions container" aria-labelledby="directions-title">
        <h2 id="directions-title">КАЖДОМУ <span class="directions__dash">—</span> <span>СВОЯ ИГРА</span></h2>
        <div class="directions__grid directions__grid--seven">
            <article v-for="item in directions" :id="item.id" :key="item.id" class="direction-card" data-reveal="arch">
                <div class="direction-card__media">
                    <img :src="'/images/' + item.image + '.webp'" :alt="item.alt" width="655" height="641" loading="lazy" />
                </div>
                <h3><CardLinkTitle :title="item.title" /></h3>
                <a class="direction-card__hit" :href="item.href" :aria-label="item.title"></a>
            </article>
        </div>
    </section>
</template>
<style scoped>
.directions__grid--seven {
    grid-template-columns: repeat(12, minmax(0, 1fr));
}
.directions__grid--seven .direction-card:nth-child(n) {
    grid-column: span 4;
}
.directions__grid--seven .direction-card:nth-child(-n + 2) {
    grid-column: span 6;
}
.directions__grid--seven .direction-card:last-child {
    grid-column: 7 / span 4;
}
.directions__grid--seven .direction-card:nth-child(6) {
    grid-column: 3 / span 4;
}
.directions__grid--seven .direction-card img {
    object-position: center;
}
.directions__grid--seven #quests img {
    object-position: 20% 50%;
}
.direction-card {
    position: relative;
}
.direction-card__hit {
    position: absolute;
    inset: 0;
    z-index: 1;
    width: 100%;
    height: 100%;
    background: transparent;
    padding: 0;
    border-radius: 0;
}
.direction-card:focus-within {
    outline: 3px solid var(--teal);
    outline-offset: 6px;
}
.direction-card__hit:focus-visible {
    outline: none;
}
.directions__grid--seven .direction-card h3 {
    font-size: clamp(28px, 2.778vw, 64px);
}
@media (min-width: 768px) and (max-width: 1023px) {
    .directions__grid--seven {
        gap: 32px 20px;
    }
}
@media (max-width: 767px) {
    .directions__grid--seven {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 32px 20px;
    }
    .directions__grid--seven .direction-card:nth-child(n) {
        grid-column: span 1;
        width: auto;
        justify-self: stretch;
    }
    .directions__grid--seven .direction-card:last-child {
        grid-column: 1 / -1;
        width: calc(50% - 10px);
        justify-self: center;
    }
    .directions__grid--seven .direction-card img {
        aspect-ratio: 169 / 200;
    }

    .directions__grid--seven .direction-card h3 {
        font-size: 24px;
        text-align: center;
    }
}
</style>
