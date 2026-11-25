<script setup lang="ts">
defineProps<{ items?: { title: string; details?: string | null }[] }>();
</script>

<template>
    <div v-if="items?.length" class="booking-included">
        <h3>В пакете</h3>
        <ul>
            <li v-for="(entry, index) in items" :key="index">
                <span>{{ entry.title }}</span>
                <span v-if="entry.details" class="booking-included__leader" aria-hidden="true"></span>
                <small v-if="entry.details">{{ entry.details }}</small>
            </li>
        </ul>
    </div>
</template>

<style scoped>
.booking-included {
    display: grid;
    gap: 12px;
}
.booking-included h3 {
    font-family: var(--display);
    font-size: 28px;
    line-height: 1.08;
    text-transform: uppercase;
}
.booking-included ul {
    display: grid;
    gap: 12px;
    margin: 0;
    padding: 0;
    list-style: none;
}
.booking-included li {
    display: grid;
    grid-template-columns: fit-content(55%) minmax(16px, 1fr) minmax(0, auto);
    align-items: baseline;
    gap: 12px;
    overflow-wrap: anywhere;
}
.booking-included__leader {
    border-bottom: 1px solid #d9cbb4;
}
.booking-included small {
    max-width: 320px;
    color: var(--muted);
    font-size: 14px;
    line-height: 20px;
    text-align: right;
    white-space: pre-line;
}
@media (max-width: 767px) {
    .booking-included h3 {
        font-size: 24px;
    }
}
</style>
