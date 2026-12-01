<script setup lang="ts">
import type { VisitOptions } from '@inertiajs/core';
import { Head, router } from '@inertiajs/vue3';
import { computed, onBeforeUnmount, onMounted, ref, watch } from 'vue';
import SeoHead from '@/components/SeoHead.vue';
import AccountIcon from '@/site/components/account/AccountIcon.vue';
import BookingIncluded from '@/site/components/booking/BookingIncluded.vue';
import UiDialog from '@/site/components/ui/UiDialog.vue';
import UiInput from '@/site/components/ui/UiInput.vue';
import { useBooking } from '@/site/composables/useBooking';
import type { Seo } from '@/types';

interface Child {
    id: number;
    name: string;
    birthday: string;
}

interface Booking {
    id: string;
    title: string;
    place: string | null;
    from: string | null;
    to: string | null;
    seats: number;
    total: number;
    status: 'confirmed' | 'pending' | 'completed' | 'cancelled' | 'requested' | 'processed';
    children: string[];
    included?: { title: string; details?: string | null }[];
    repeat?: { kind: 'service' | 'ticket'; item: Record<string, unknown>; childIds: number[] } | null;
}

interface Profile {
    name: string | null;
    phone: string;
    email: string | null;
}

const props = defineProps<{
    section: 'visits' | 'children' | 'profile';
    profile: Profile;
    children: Child[];
    bookings: Booking[];
    bookingsFailed: boolean;
    seo: Seo;
}>();

const childrenPage = computed(() => props.section === 'children');
const sections = [
    { id: 'visits', href: '/account/', label: 'Посещения', icon: 'calendar' },
    { id: 'children', href: '/account/children/', label: 'Дети', icon: 'baby' },
    { id: 'profile', href: '/account/profile/', label: 'Профиль', icon: 'user' },
];
const current = computed(() => sections.find((item) => item.id === props.section) ?? sections[0]);
const phoneLabel = computed(() => props.profile.phone.replace(/^\+7(\d{3})(\d{3})(\d{2})(\d{2})$/, '+7 ($1) $2-$3-$4'));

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
    if (displayModal.value === 'booking') return 'Бронирование';

    return childId.value ? 'Профиль ребёнка' : 'Новый профиль';
});

const statusLabels: Record<Booking['status'], string> = {
    confirmed: 'Подтверждена',
    pending: 'Ожидает оплаты',
    completed: 'Завершена',
    cancelled: 'Отменена',
    requested: 'Заявка отправлена',
    processed: 'Заявка обработана',
};
const selected = ref<Booking | null>(null);
const money = (value: number) => new Intl.NumberFormat('ru-RU').format(value) + ' ₽';
const timeFormat = new Intl.DateTimeFormat('ru-RU', { hour: '2-digit', minute: '2-digit', timeZone: 'Asia/Vladivostok' });
const dateFormat = new Intl.DateTimeFormat('ru-RU', {
    day: 'numeric',
    month: 'long',
    year: 'numeric',
    timeZone: 'Asia/Vladivostok',
});

function number(booking: Booking) {
    return booking.id.startsWith('З-') ? `Заявка № ${booking.id.slice(2)}` : `Бронь № ${booking.id}`;
}

function when(booking: Booking) {
    if (!booking.from) return 'Дата уточняется';
    if (!booking.from.includes('T')) {
        return dateFormat.format(new Date(booking.from + 'T12:00:00+10:00')).replace(/ г\.$/, '');
    }
    const from = new Date(booking.from);
    const date = dateFormat.format(from).replace(/ г\.$/, '');
    const start = timeFormat.format(from);
    const end = booking.to ? timeFormat.format(new Date(booking.to)) : '';
    return `${date} · ${end && end !== start ? `${start}–${end}` : start}`;
}

function guests(booking: Booking) {
    const seats = booking.seats;
    if (booking.id.startsWith('З-')) return `Детей: ${seats}`;
    const last = seats % 10;
    const teen = seats % 100;
    const unit = teen >= 11 && teen <= 14 ? 'мест' : last === 1 ? 'место' : last >= 2 && last <= 4 ? 'места' : 'мест';
    return `${seats} ${unit}`;
}

const book = useBooking();

function repeatBooking(booking: Booking) {
    if (!booking.repeat) return;
    const { item, kind, childIds } = booking.repeat;
    modal.value = '';
    book(item, kind, { childIds });
}

function openBooking(booking: Booking) {
    selected.value = booking;
    modal.value = 'booking';
}

const childId = ref<number | null>(null);
const childName = ref('');
const birthdayText = ref('');
const childBirthday = computed({
    get: () => (/^(\d{2})\.(\d{2})\.(\d{4})$/.test(birthdayText.value) ? birthdayText.value.split('.').reverse().join('-') : ''),
    set: (value: string) => {
        birthdayText.value = value ? value.split('-').reverse().join('.') : '';
    },
});

function onBirthdayInput(event: Event) {
    const input = event.target as HTMLInputElement;
    const digits = input.value.replace(/\D/g, '').slice(0, 8);
    const value = [digits.slice(0, 2), digits.slice(2, 4), digits.slice(4)].filter(Boolean).join('.');
    birthdayText.value = value;
    input.value = value;
}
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

const profileName = ref(props.profile.name ?? '');
const profileEmail = ref(props.profile.email ?? '');
const profileError = ref('');
const profileNotice = ref('');
const profileSaving = ref(false);

watch(
    () => [props.section, props.profile.name, props.profile.email],
    () => {
        profileName.value = props.profile.name ?? '';
        profileEmail.value = props.profile.email ?? '';
        profileError.value = '';
        profileNotice.value = '';
    },
);

function saveProfile() {
    if (profileSaving.value) return;
    profileError.value = '';
    profileNotice.value = '';
    const name = profileName.value.trim();
    if (!name) {
        profileError.value = 'Введите имя.';
        return;
    }
    router.put(
        '/account/profile',
        { name, email: profileEmail.value.trim() },
        {
            preserveScroll: true,
            onStart: () => {
                profileSaving.value = true;
            },
            onSuccess: () => {
                profileNotice.value = 'Данные сохранены.';
            },
            onError: (errors) => {
                profileError.value = Object.values(errors).join(' ') || 'Не получилось сохранить.';
            },
            onFinish: () => {
                profileSaving.value = false;
            },
        },
    );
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
                <AccountIcon :name="current.icon" />
                <span>{{ current.label }}</span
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
                <h1>{{ current.label }}</h1>
                <button v-if="childrenPage && children.length" class="button account-add" type="button" @click="openChild()">
                    Добавить ребёнка
                </button>
            </div>
            <p v-if="notice" class="sr-only" role="status">{{ notice }}</p>
            <form
                v-if="section === 'profile'"
                class="account-form account-profile-form"
                data-reveal="fade"
                @submit.prevent="saveProfile"
            >
                <label class="account-field">
                    <span>Имя</span>
                    <UiInput
                        v-model="profileName"
                        name="name"
                        autocomplete="name"
                        placeholder="Как к вам обращаться"
                        maxlength="120"
                        required
                    />
                </label>
                <label class="account-field">
                    <span>Почта</span>
                    <UiInput
                        v-model="profileEmail"
                        type="email"
                        name="email"
                        autocomplete="email"
                        placeholder="name@example.ru"
                        maxlength="254"
                    />
                </label>
                <div class="account-field">
                    <label for="account-profile-phone">Телефон</label>
                    <UiInput
                        id="account-profile-phone"
                        type="tel"
                        :value="phoneLabel"
                        aria-describedby="account-profile-phone-note"
                        disabled
                    />
                    <p id="account-profile-phone-note" class="account-note">Номер используется для входа. Изменить его нельзя.</p>
                </div>
                <p v-if="profileError" class="account-error" role="alert">{{ profileError }}</p>
                <div class="account-profile-form__actions">
                    <button type="submit" class="button" :disabled="profileSaving">Сохранить</button>
                    <p v-if="profileNotice" class="account-note" role="status">{{ profileNotice }}</p>
                </div>
            </form>
            <template v-else-if="childrenPage">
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
            <p v-if="section === 'visits' && bookingsFailed" class="account-error account-error--banner" role="alert">
                Не получилось загрузить брони из системы центра. Ниже — только заявки с сайта, обновите страницу чуть позже.
            </p>
            <div v-if="section === 'visits' && bookings.length" class="account-cards">
                <article
                    v-for="(booking, index) in bookings"
                    :key="booking.id"
                    class="account-booking"
                    data-reveal="fade"
                    :style="{ '--reveal-delay': `${index * 70}ms` }"
                >
                    <div class="account-booking__body">
                        <div class="account-booking__title">
                            <p class="account-eyebrow">{{ number(booking) }}</p>
                            <h2>
                                <button type="button" @click="openBooking(booking)">{{ booking.title }}</button>
                            </h2>
                        </div>
                        <div class="account-booking__info">
                            <p>{{ when(booking) }}</p>
                            <p v-if="booking.children.length">Дети: {{ booking.children.join(', ') }}</p>
                            <p v-else>{{ guests(booking) }}</p>
                        </div>
                        <div class="account-booking__bottom">
                            <span class="account-price">{{ money(booking.total) }}</span
                            ><span class="account-status" :class="`account-status--${booking.status}`">{{
                                statusLabels[booking.status]
                            }}</span>
                        </div>
                    </div>
                </article>
            </div>
            <div v-else-if="section === 'visits' && !bookingsFailed" class="account-empty" data-reveal="fade">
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
        :hide-title="displayModal === 'booking'"
        :panel-class="
            ['account-modal', displayModal === 'booking' ? 'account-modal--booking' : 'account-modal--compact'].join(' ')
        "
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
                        :model-value="birthdayText"
                        type="text"
                        name="birthday"
                        inputmode="numeric"
                        placeholder="ДД.ММ.ГГГГ"
                        maxlength="10"
                        required
                        @input="onBirthdayInput" /><AccountIcon name="calendar" /><UiInput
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
        <template v-else-if="displayModal === 'booking' && selected">
            <div class="account-booking-detail">
                <div class="account-booking-detail__title">
                    <p class="account-eyebrow">{{ number(selected) }}</p>
                    <h3>{{ selected.title }}</h3>
                </div>
                <div class="account-booking-detail__meta">
                    <div>
                        <p>{{ when(selected) }}</p>
                        <p>
                            {{ guests(selected) }}<template v-if="selected.place"> · {{ selected.place }}</template>
                        </p>
                    </div>
                    <span class="account-status" :class="`account-status--${selected.status}`">{{
                        statusLabels[selected.status]
                    }}</span>
                </div>
            </div>
            <section v-if="selected.children.length" class="account-food account-food--children" aria-label="Дети в бронировании">
                <div class="account-summary-line">
                    <h3>Дети</h3>
                </div>
                <ul>
                    <li v-for="name in selected.children" :key="name">
                        <AccountIcon name="baby" /><span>{{ name }}</span>
                    </li>
                </ul>
            </section>
            <BookingIncluded :items="selected.included" />
            <div class="account-room-fee account-summary-line">
                <b>Итого</b><b>{{ money(selected.total) }}</b>
            </div>
            <button v-if="selected.repeat" type="button" class="button account-repeat" @click="repeatBooking(selected)">
                Повторить заявку
            </button>
        </template>
        <template v-else-if="displayModal === 'delete'">
            <p>Профиль {{ childName }} будет удалён.</p>
            <div class="account-confirm-actions">
                <button class="account-outline" type="button" @click="modal = 'child'">Назад</button
                ><button class="button" type="button" :disabled="saving" @click="deleteChild">Удалить</button>
            </div>
        </template>
    </UiDialog>
</template>
