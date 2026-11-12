<script setup>
import arrow from '../assets/icons/arrow-right.svg?raw';
import check from '../assets/icons/check.svg?raw';
import menu from '../assets/icons/list.svg?raw';
import phone from '../assets/icons/phone.svg?raw';
import phoneFill from '../assets/icons/phone-fill.svg?raw';
import plus from '../assets/icons/plus.svg?raw';
import minus from '../assets/icons/minus.svg?raw';
import close from '../assets/icons/x.svg?raw';
import usersFill from '../assets/icons/users-fill.svg?raw';
import timerFill from '../assets/icons/timer-fill.svg?raw';
import cakeFill from '../assets/icons/cake-fill.svg?raw';

defineProps({ name: { type: String, required: true } });
const paths = Object.fromEntries(
    Object.entries({
        arrow,
        check,
        menu,
        phone,
        phoneFill,
        plus,
        minus,
        close,
        usersFill,
        timerFill,
        cakeFill,
    }).map(([name, svg]) => [name, svg.replace(/<svg[^>]*>/, '').replace('</svg>', '')]),
);
</script>

<template>
    <svg viewBox="0 0 256 256" fill="currentColor" aria-hidden="true" v-html="paths[name]"></svg>
</template>
