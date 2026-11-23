<script setup lang="ts">
import type { VisitOptions } from '@inertiajs/core';
import { Head, router } from '@inertiajs/vue3';
import { computed, onBeforeUnmount, onMounted, ref, watch } from 'vue';
import SeoHead from '@/components/SeoHead.vue';
import AccountIcon from '@/site/components/account/AccountIcon.vue';
import UiDialog from '@/site/components/ui/UiDialog.vue';
import UiInput from '@/site/components/ui/UiInput.vue';
import type { Seo } from '@/types';

interface Child {
    id: number;
    name: string;
    birthday: string;
}

const props = defineProps<{
    section: 'visits' | 'children';
    children: Child[];
    bookings: unknown[];
    seo: Seo;
}>();

const childrenPage = computed(() => props.section === 'children');
const sections = [
    { id: 'visits', href: '/account/', label: 'Посещения', icon: 'calendar' },
    { id: 'children', href: '/account/children/', label: 'Дети', icon: 'baby' },
];

const menuOpen = ref(false);
const navigationRoot = ref<HTMLElement | null>(null);
const navigationToggle = ref<HTMLButtonElement | null>(null);

function dismissNavigation(event: Event) {
    if (!navigationRoot.value?.contains(event.target as Node)) menuOpen.value = false;
}

function closeNavigation() {
    menuOpen.value = false;
    navigationToggle.value?.focus({ preventScroll: true });
}

onMounted(() => {
    document.addEventListener('pointerdown', dismissNavigation);
    document.addEventListener('focusin', dismissNavigation);
});

onBeforeUnmount(() => {
    document.removeEventListener('pointerdown', dismissNavigation);
    document.removeEventListener('focusin', dismissNavigation);
});

const modal = ref('');
const lastModal = ref('');
watch(
    modal,
    (value) => {
        if (value) lastModal.value = value;
    },
    { flush: 'sync' },
);
const displayModal = computed(() => modal.value || lastModal.value);
const dialogTitle = computed(() => {
    if (displayModal.value === 'delete') return 'Удалить профиль?';

    return childId.value ? 'Профиль ребёнка' : 'Новый профиль';
});

const childId = ref<number | null>(null);
const childName = ref('');
const birthdayText = ref('');
const childBirthday = computed({
    get: () => (/^(\d{2})\.(\d{2})\.(\d{4})$/.test(birthdayText.value) ? birthdayText.value.split('.').reverse().join('-') : ''),
    set: (value: string) => {
        birthdayText.value = value ? value.split('-').reverse().join('.') : '';
    },
});
const formError = ref('');
const saving = ref(false);
const notice = ref('');
const today = new Date().toLocaleDateString('en-CA');

function birthdayLabel(value: string) {
    const date = new Date(value + 'T12:00:00');
    if (Number.isNaN(date.getTime())) return 'Уточните дату рождения';
    const now = new Date();
    let age = now.getFullYear() - date.getFullYear();
    if (now.getMonth() < date.getMonth() || (now.getMonth() === date.getMonth() && now.getDate() < date.getDate())) age--;
    const last = age % 10;
    const teen = age % 100;
    const unit = teen >= 11 && teen <= 14 ? 'лет' : last === 1 ? 'год' : last >= 2 && last <= 4 ? 'года' : 'лет';
    const formatted = date.toLocaleDateString('ru-RU', { day: 'numeric', month: 'long', year: 'numeric' }).replace(/ г\.$/, '');
    return `${Math.max(0, age)} ${unit} · ${formatted}`;
}

function openChild(child: Child | null = null) {
    childId.value = child?.id ?? null;
    childName.value = child?.name ?? '';
    childBirthday.value = child?.birthday ?? '';
    formError.value = '';
    modal.value = 'child';
}

const requestOptions = (message: string): VisitOptions => ({
    preserveScroll: true,
    onStart: () => {
        saving.value = true;
    },
    onSuccess: () => {
        notice.value = message;
        modal.value = '';
    },
    onError: (errors) => {
        formError.value = Object.values(errors).join(' ') || 'Не получилось сохранить.';
        if (modal.value !== 'child') modal.value = 'child';
    },
    onFinish: () => {
        saving.value = false;
    },
});

function saveChild() {
    const name = childName.value.trim();
    if (!name) {
        formError.value = 'Введите имя ребёнка.';
        return;
    }
    if (!childBirthday.value) {
        formError.value = 'Укажите дату рождения в формате ДД.ММ.ГГГГ.';
        return;
    }
    const data = { name, birthday: childBirthday.value };
    if (childId.value) {
        router.put(`/account/children/${childId.value}`, data, requestOptions('Профиль сохранён.'));
    } else {
        router.post('/account/children', data, requestOptions('Профиль добавлен.'));
    }
}

function deleteChild() {
    router.delete(`/account/children/${childId.value}`, requestOptions('Профиль удалён.'));
}

function signOut() {
    router.post('/account/logout');
}

function setDialogOpen(value: boolean) {
    if (!value) modal.value = '';
}
</script>

<template>
    <SeoHead :seo="seo" />
    <Head>
        <meta head-key="robots" name="robots" content="noindex" />
    </Head>
    <section class="account-page container" aria-label="Личный кабинет">
        <aside ref="navigationRoot" class="account-sidebar" data-reveal="fade" @keydown.esc.prevent.stop="closeNavigation">
            <button
                ref="navigationToggle"
                class="account-section-toggle"
                type="button"
                :aria-expanded="menuOpen"
                aria-controls="account-navigation"
                @click="menuOpen = !menuOpen"
            >
                <AccountIcon :name="childrenPage ? 'baby' : 'calendar'" />
                <span>{{ childrenPage ? 'Дети' : 'Посещения' }}</span
                ><AccountIcon name="caret" />
            </button>
            <nav
                id="account-navigation"
                class="account-nav"
                :class="{ 'is-open': menuOpen }"
                aria-label="Разделы личного кабинета"
            >
                <template v-for="item in sections" :key="item.id">
                    <button v-if="section === item.id" type="button" disabled aria-current="page">
                        <AccountIcon :name="item.icon" /><span>{{ item.label }}</span>
                    </button>
                    <a v-else :href="item.href" @click="menuOpen = false">
                        <AccountIcon :name="item.icon" /><span>{{ item.label }}</span>
                    </a>
                </template>
                <button type="button" @click="signOut"><AccountIcon name="logout" /><span>Выйти</span></button>
            </nav>
        </aside>
        <div class="account-content">
            <div class="account-heading" data-reveal="fade">
                <h1>{{ childrenPage ? 'Дети' : 'Посещения' }}</h1>
                <button v-if="childrenPage && children.length" class="button account-add" type="button" @click="openChild()">
                    Добавить ребёнка
                </button>
            </div>
            <p v-if="notice" class="sr-only" role="status">{{ notice }}</p>
            <template v-if="childrenPage">
                <div v-if="children.length" class="account-cards">
                    <article
                        v-for="(child, index) in children"
                        :key="child.id"
                        class="account-child"
                        data-reveal="fade"
                        :style="{ '--reveal-delay': `${index * 70}ms` }"
                    >
                        <div class="account-child__info">
                            <h2>{{ child.name }}</h2>
                            <p>{{ birthdayLabel(child.birthday) }}</p>
                        </div>
                        <button
                            type="button"
                            class="account-edit"
                            :aria-label="`Редактировать профиль: ${child.name}`"
                            @click="openChild(child)"
                        >
                            <AccountIcon name="pencil" />
                        </button>
                    </article>
                </div>
                <div v-else class="account-empty" data-reveal="fade">
                    <AccountIcon name="baby" />
                    <div class="account-empty__copy">
                        <h2>Пока нет профилей</h2>
                        <p>Добавьте ребёнка — и пусть его следующий день рождения станет большим праздником!</p>
                    </div>
                    <button type="button" class="button" @click="openChild()">Добавить ребёнка</button>
                </div>
            </template>
            <div v-else class="account-empty" data-reveal="fade">
                <AccountIcon name="calendar" />
                <div class="account-empty__copy">
                    <h2>Пока нет посещений</h2>
                    <p>Выберите билет, комнату или программу — здесь появятся ваши бронирования.</p>
                </div>
                <a href="/tickets-and-services/" class="button">Билеты и услуги</a>
            </div>
        </div>
    </section>

    <UiDialog
        :model-value="Boolean(modal)"
        :title="dialogTitle"
        panel-class="account-modal account-modal--compact"
        @update:model-value="setDialogOpen"
    >
        <form v-if="displayModal === 'child'" class="account-form" @submit.prevent="saveChild">
            <label class="account-field"
                ><span>Имя</span
                ><UiInput
                    v-model="childName"
                    type="text"
                    name="child-name"
                    autocomplete="off"
                    placeholder="Имя ребёнка"
                    maxlength="80"
                    required
            /></label>
            <label class="account-field"
                ><span>Дата рождения</span
                ><span class="account-date-control"
                    ><UiInput
                        v-model="birthdayText"
                        type="text"
                        name="birthday"
                        inputmode="numeric"
                        placeholder="ДД.ММ.ГГГГ"
                        maxlength="10"
                        required /><AccountIcon name="calendar" /><UiInput
                        v-model="childBirthday"
                        class="account-date-native"
                        type="date"
                        aria-label="Выбрать дату рождения в календаре"
                        :max="today"
                        min="1900-01-01"
                        tabindex="-1" /></span
            ></label>
            <p v-if="formError" class="account-error" role="alert">{{ formError }}</p>
            <button type="submit" class="button" :disabled="saving">Сохранить</button>
            <button v-if="childId" class="account-delete" type="button" @click="modal = 'delete'">Удалить профиль</button>
        </form>
        <template v-else-if="displayModal === 'delete'">
            <p>Профиль {{ childName }} будет удалён.</p>
            <div class="account-confirm-actions">
                <button class="account-outline" type="button" @click="modal = 'child'">Назад</button
                ><button class="button" type="button" :disabled="saving" @click="deleteChild">Удалить</button>
            </div>
        </template>
    </UiDialog>
</template>
