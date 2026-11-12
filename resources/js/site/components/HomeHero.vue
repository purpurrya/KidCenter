<script setup>
import BrandStars from './BrandStars.vue';
</script>
<template>
    <section class="hero" data-reveal="hero" aria-labelledby="hero-title">
        <div class="hero__content">
            <h1 id="hero-title"><span>ДЕТСКИЙ ЦЕНТР</span><br />В СЕДАНКА СИТИ</h1>
            <div class="hero__actions">
                <a class="button" href="#tickets">Купить билеты</a>
                <a class="button button--gold" href="/party-packages/">Организовать праздник</a>
            </div>
        </div>
        <div class="hero__illustration">
            <img
                src="/images/hero.webp"
                alt="Концептуальная иллюстрация пространства: игровые зоны, комнаты для праздников и кафе"
                width="2400"
                height="1028"
                fetchpriority="high"
            />
        </div>
        <BrandStars />
    </section>
</template>
