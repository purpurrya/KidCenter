<script setup>
import calendar from '../../assets/icons/account-calendar.svg?raw';
import baby from '../../assets/icons/account-baby.svg?raw';
import logout from '../../assets/icons/account-logout.svg?raw';
import pencil from '../../assets/icons/account-pencil.svg?raw';
import caret from '../../assets/icons/account-caret.svg?raw';
import user from '../../assets/icons/account-user.svg?raw';
defineProps({ name: { type: String, required: true } });
const icons = { calendar, baby, logout, pencil, caret, user };
</script>
<template>
    <span class="account-icon" aria-hidden="true" v-html="icons[name]"></span>
</template>
<style scoped>
.account-icon {
    display: inline-flex;
    flex: none;
    width: 28px;
    height: 28px;
}
.account-icon :deep(svg) {
    width: 100%;
    height: 100%;
    display: block;
}
</style>
