<script setup>
import BrandStar from './BrandStar.vue';
defineProps({ variant: { type: String, default: 'hero' } });
</script>

<template>
    <div class="brand-stars" :class="'brand-stars--' + variant" aria-hidden="true">
        <BrandStar
            v-for="n in variant === 'hero' ? 8 : 5"
            :key="n"
            :index="n"
            :interactive="!['section-hero', 'catalogue-intro'].includes(variant)"
        />
    </div>
</template>

<style scoped>
.brand-stars--section-hero {
    z-index: 3;
}
.brand-stars--section-hero .brand-star--1 {
    --size: clamp(48px, 6.5vw, 168px);
    --color: var(--red);
    --rotate: 12deg;
    left: 7%;
    top: 12%;
    right: auto;
    bottom: auto;
}
.brand-stars--section-hero .brand-star--2 {
    --size: clamp(64px, 8vw, 205px);
    --color: var(--teal);
    --rotate: -12deg;
    left: auto;
    right: 9%;
    top: 4%;
    bottom: auto;
}
.brand-stars--section-hero .brand-star--3 {
    --size: clamp(28px, 3vw, 76px);
    --color: var(--gold);
    --rotate: 8deg;
    left: 3%;
    top: auto;
    right: auto;
    bottom: 18%;
}
.brand-stars--section-hero .brand-star--4 {
    --size: clamp(24px, 2.6vw, 66px);
    --color: var(--red);
    --rotate: -8deg;
    left: auto;
    top: auto;
    right: 3%;
    bottom: 24%;
}
.brand-stars--section-hero .brand-star--5 {
    --size: clamp(18px, 1.8vw, 46px);
    --color: var(--teal);
    --rotate: 6deg;
    left: 23%;
    top: auto;
    right: auto;
    bottom: 4%;
}
@media (max-width: 767px) {
    .brand-stars--section-hero .brand-star--1 {
        --size: 24px;
        left: 3%;
        top: 10%;
    }
    .brand-stars--section-hero .brand-star--2 {
        --size: 34px;
        right: 0;
        top: 0;
    }
    .brand-stars--section-hero .brand-star--3 {
        --size: 18px;
        left: 2%;
        bottom: 8%;
    }
    .brand-stars--section-hero .brand-star--4,
    .brand-stars--section-hero .brand-star--5 {
        display: none;
    }
}

.brand-stars--catalogue-intro {
    z-index: 0;
}
.brand-stars--catalogue-intro .brand-star--1 {
    --size: clamp(40px, 3.89vw, 100px);
    --color: var(--red);
    --rotate: 12deg;
    left: 4%;
    top: 24%;
    right: auto;
    bottom: auto;
}
.brand-stars--catalogue-intro .brand-star--2 {
    --size: clamp(48px, 5vw, 128px);
    --color: var(--teal);
    --rotate: -12deg;
    left: auto;
    right: 6%;
    top: 8%;
    bottom: auto;
}
.brand-stars--catalogue-intro .brand-star--3 {
    --size: clamp(18px, 1.67vw, 43px);
    --color: var(--gold);
    --rotate: 8deg;
    left: 22%;
    right: auto;
    top: auto;
    bottom: 8%;
}
.brand-stars--catalogue-intro .brand-star--4 {
    --size: clamp(20px, 1.94vw, 50px);
    --color: var(--red);
    --rotate: -8deg;
    left: auto;
    right: 3%;
    top: auto;
    bottom: 4%;
}
.brand-stars--catalogue-intro .brand-star--5 {
    --size: clamp(14px, 1.39vw, 36px);
    --color: var(--teal);
    --rotate: 6deg;
    left: 1%;
    right: auto;
    top: auto;
    bottom: 10%;
}
@media (max-width: 767px) {
    .brand-stars--catalogue-intro .brand-star--1 {
        --size: 20px;
        left: 0;
        top: 4%;
    }
    .brand-stars--catalogue-intro .brand-star--2 {
        --size: 26px;
        right: 2%;
        top: 0;
    }
    .brand-stars--catalogue-intro .brand-star--3 {
        --size: 12px;
        left: 4%;
        bottom: 0;
    }
    .brand-stars--catalogue-intro .brand-star--4,
    .brand-stars--catalogue-intro .brand-star--5 {
        display: none;
    }
}
</style>
