<script setup>
import { router, usePage } from '@inertiajs/vue3';
import { computed, nextTick, ref, useId, watch } from 'vue';
import UiIcon from '../UiIcon.vue';
import UiDialog from '../ui/UiDialog.vue';
import UiInput from '../ui/UiInput.vue';
import UiSelect from '../ui/UiSelect.vue';
import BookingDatePicker from './BookingDatePicker.vue';
import BookingIncluded from './BookingIncluded.vue';
import { useBookingOffer } from '../../composables/useBooking';

const page = usePage();
const offer = useBookingOffer();
const uid = useId();
const open = ref(false);
const sent = ref(false);
const requestNumber = ref(null);
const sending = ref(false);
const date = ref('');
const time = ref('');
const children = ref(1);
const name = ref('');
const phone = ref('');
const comment = ref('');
const childIds = ref([]);
const errors = ref({});
const successHeading = ref(null);

const customer = computed(() => page.props.customer);
const savedChildren = computed(() => customer.value?.children ?? []);
const privacyUrl = computed(() => page.props.layout.site.privacyUrl);
const withTime = computed(() => offer.value?.kind === 'service');
const hours = Array.from({ length: 12 }, (_, index) => `${String(index + 10).padStart(2, '0')}:00`);
const money = (value) => (typeof value === 'number' ? `${new Intl.NumberFormat('ru-RU').format(value)} ₽` : value);
const formTitle = computed(() => {
    const label =
        {
            room: 'Бронирование комнаты',
            quest: 'Запись на квест',
            package: 'Выбор пакета',
            animator: 'Запись на программу',
            ticket: 'Билет',
        }[offer.value?.type] || 'Бронирование';
    return `${label} «${offer.value?.title || ''}»`;
});

function formatPhone(digits) {
    const d = digits.slice(0, 10);
    let result = '+7';
    if (d.length) result += ` (${d.slice(0, 3)}`;
    if (d.length >= 3) result += ')';
    if (d.length > 3) result += ` ${d.slice(3, 6)}`;
    if (d.length > 6) result += `-${d.slice(6, 8)}`;
    if (d.length > 8) result += `-${d.slice(8, 10)}`;
    return result;
}

function onPhoneInput(event) {
    let digits = event.target.value.replace(/\D/g, '');
    if (digits.startsWith('7') || digits.startsWith('8')) digits = digits.slice(1);
    phone.value = digits.length ? formatPhone(digits) : '';
    event.target.value = phone.value;
}

watch(offer, (value) => {
    if (!value) return;
    sent.value = false;
    errors.value = {};
    date.value = '';
    time.value = '';
    childIds.value = (value.childIds ?? []).filter((id) => savedChildren.value.some((child) => child.id === id));
    children.value = Math.max(1, childIds.value.length);
    comment.value = '';
    name.value = customer.value?.name ?? name.value;
    if (customer.value) phone.value = formatPhone(customer.value.phone.replace(/^\+7/, ''));
    open.value = true;
});

watch([date, time, children, name, phone], ([nextDate, nextTime, nextChildren, nextName, nextPhone], previous) => {
    const fields = { date: nextDate, time: nextTime, children: nextChildren, name: nextName, phone: nextPhone };
    Object.keys(fields).forEach((key, index) => {
        if (fields[key] !== previous[index] && errors.value[key]) {
            errors.value = { ...errors.value, [key]: undefined };
        }
    });
});

function toggleChild(id) {
    const removing = childIds.value.includes(id);
    childIds.value = removing ? childIds.value.filter((item) => item !== id) : [...childIds.value, id];
    children.value = Math.max(1, childIds.value.length, Number(children.value) - (removing ? 1 : 0));
}

function setOpen(value) {
    open.value = value;
    if (!value) offer.value = null;
}

function submit() {
    errors.value = {};
    const digits = phone.value.replace(/\D/g, '').slice(1);
    router.post(
        '/booking-requests',
        {
            offer_type: offer.value.kind,
            offer_id: offer.value.id,
            date: date.value,
            time: withTime.value ? time.value : null,
            children: children.value,
            child_ids: childIds.value,
            name: name.value.trim(),
            phone: digits.length === 10 ? `+7${digits}` : phone.value,
            comment: comment.value.trim() || null,
            consent: true,
        },
        {
            preserveState: true,
            preserveScroll: true,
            onStart: () => {
                sending.value = true;
            },
            onSuccess: async () => {
                requestNumber.value = page.props.flash?.bookingRequestSent ?? null;
                sent.value = true;
                await nextTick();
                successHeading.value?.focus({ preventScroll: true });
            },
            onError: (value) => {
                errors.value = value;
            },
            onFinish: () => {
                sending.value = false;
            },
        },
    );
}

function goToAccount() {
    setOpen(false);
    router.visit('/account/');
}
</script>

<template>
    <UiDialog
        :model-value="open && !!offer"
        :title="sent ? 'Заявка отправлена' : formTitle"
        :description="!sent ? offer?.details || '' : ''"
        :hide-title="sent"
        @update:model-value="setOpen"
    >
        <div v-if="offer && sent" class="booking-success">
            <div class="booking-success__graphic"><UiIcon name="check" /></div>
            <div class="booking-success__text">
                <h3 ref="successHeading" tabindex="-1">
                    {{ requestNumber ? `Заявка № ${requestNumber} отправлена` : 'Заявка отправлена' }}
                </h3>
                <p>Администратор позвонит, чтобы подтвердить бронь и рассказать об оплате.</p>
            </div>
            <button v-if="customer" type="button" class="booking-button booking-button--primary" @click="goToAccount">
                В личный кабинет
            </button>
            <button v-else type="button" class="booking-button booking-button--primary" @click="setOpen(false)">Хорошо</button>
        </div>
        <form
            v-else-if="offer"
            class="booking-form"
            :class="{ 'booking-form--no-time': !withTime }"
            novalidate
            @submit.prevent="submit"
        >
            <div class="booking-form__fields">
                <div class="booking-field--date">
                    <label :for="`${uid}-date`">Дата</label>
                    <BookingDatePicker :id="`${uid}-date`" v-model="date" required />
                    <p v-if="errors.date" class="booking-error" role="alert">{{ errors.date }}</p>
                </div>
                <div v-if="withTime" class="booking-field--time">
                    <label :for="`${uid}-time`">Начало</label>
                    <UiSelect :id="`${uid}-time`" v-model="time" required>
                        <option value="" disabled>Выберите</option>
                        <option v-for="hour in hours" :key="hour" :value="hour">{{ hour }}</option>
                    </UiSelect>
                    <p v-if="errors.time" class="booking-error" role="alert">{{ errors.time }}</p>
                </div>
                <fieldset v-if="savedChildren.length" class="booking-field--wide booking-kids">
                    <legend>Кто пойдёт</legend>
                    <div class="booking-kids__list">
                        <button
                            v-for="child in savedChildren"
                            :key="child.id"
                            type="button"
                            class="booking-kids__chip"
                            :aria-pressed="childIds.includes(child.id)"
                            @click="toggleChild(child.id)"
                        >
                            <UiIcon v-if="childIds.includes(child.id)" name="check" />{{ child.name }}
                        </button>
                    </div>
                </fieldset>
                <label class="booking-field--participants" :for="`${uid}-children`"
                    >Детей
                    <span class="booking-counter">
                        <button
                            type="button"
                            aria-label="Уменьшить количество детей"
                            :disabled="children <= Math.max(1, childIds.length)"
                            @click="children = Math.max(1, childIds.length, Number(children) - 1)"
                        >
                            <UiIcon name="minus" />
                        </button>
                        <UiInput :id="`${uid}-children`" v-model.number="children" type="number" min="1" max="50" required />
                        <button
                            type="button"
                            aria-label="Увеличить количество детей"
                            :disabled="children >= 50"
                            @click="children = Math.min(50, Number(children) + 1)"
                        >
                            <UiIcon name="plus" />
                        </button>
                    </span>
                    <span v-if="errors.children" class="booking-error" role="alert">{{ errors.children }}</span>
                </label>
                <label class="booking-field--contact" :for="`${uid}-name`"
                    >Ваше имя
                    <UiInput :id="`${uid}-name`" v-model="name" type="text" autocomplete="name" maxlength="100" required />
                    <span v-if="errors.name" class="booking-error" role="alert">{{ errors.name }}</span>
                </label>
                <label class="booking-field--contact" :for="`${uid}-phone`"
                    >Телефон
                    <UiInput
                        :id="`${uid}-phone`"
                        :model-value="phone"
                        type="tel"
                        autocomplete="tel"
                        inputmode="tel"
                        placeholder="+7 (___) ___-__-__"
                        :readonly="!!customer"
                        required
                        @input="onPhoneInput"
                    />
                    <span v-if="errors.phone" class="booking-error" role="alert">{{ errors.phone }}</span>
                </label>
                <label class="booking-field--wide" :for="`${uid}-comment`"
                    >Комментарий
                    <UiInput
                        :id="`${uid}-comment`"
                        v-model="comment"
                        type="text"
                        maxlength="1000"
                        placeholder="Например, имена детей или пожелания"
                    />
                </label>
            </div>
            <BookingIncluded :items="offer.included" />
            <div class="booking-total">
                <span
                    >Стоимость<small v-if="offer.priceUnit">{{ offer.priceUnit }}</small></span
                ><strong>{{ money(offer.price) }}</strong>
            </div>
            <p class="booking-legal">
                Отправляя заявку, вы соглашаетесь на обработку персональных данных<template v-if="privacyUrl">
                    в соответствии с <a :href="privacyUrl" target="_blank">политикой</a></template
                >. Оплата — после подтверждения администратором.
            </p>
            <div class="booking-form__actions">
                <button type="button" class="booking-button" @click="setOpen(false)">Отмена</button
                ><button class="booking-button booking-button--primary" type="submit" :disabled="sending">
                    Отправить заявку
                </button>
            </div>
        </form>
    </UiDialog>
</template>

<style scoped>
.booking-form {
    display: flex;
    flex-direction: column;
    gap: 24px;
    min-width: 0;
}
.booking-form__fields {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 16px 24px;
    align-items: start;
}
.booking-form__datetime {
    display: contents;
}
.booking-field--date,
.booking-field--time {
    display: flex;
    flex-direction: column;
    gap: 4px;
    min-width: 0;
}
.booking-field--date > label {
    flex: none;
}
.booking-form label {
    display: flex;
    min-width: 0;
    flex-direction: column;
    gap: 4px;
    font-size: 14px;
    line-height: 20px;
}
.booking-form :is(.ui-input, .ui-select) {
    height: 48px;
    padding: 12px;
}
.booking-counter {
    display: flex;
    width: 160px;
    height: 48px;
    background: #fff;
    border: 1px solid #d9cbb4;
}
.booking-counter input {
    appearance: textfield;
    border: 0;
    padding: 0;
    text-align: center;
    width: 64px;
    height: 100%;
    background: transparent;
}
.booking-counter input::-webkit-inner-spin-button {
    appearance: none;
}
.booking-counter button {
    display: grid;
    place-items: center;
    width: 47px;
    padding: 10px;
    background: transparent;
}
.booking-counter button:disabled {
    opacity: 0.35;
}
.booking-counter svg {
    width: 24px;
    height: 24px;
}
.booking-form__actions .booking-button {
    flex: 1;
}
.booking-total {
    padding-top: 16px;
    border-top: 1px solid #d9cbb4;
}
.booking-form__details {
    font-size: 14px;
    line-height: 20px;
    color: #796e5e;
}
.booking-total {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
}
.booking-total small {
    display: block;
    font-size: 14px;
    color: #796e5e;
}
.booking-total strong {
    flex-shrink: 0;
    font-family: var(--display);
    font-size: 44px;
    line-height: 1.1;
}
.booking-form__actions {
    display: flex;
    gap: 16px;
}
.booking-button {
    min-height: 52px;
    padding: 12px 16px;
    background: #e8d8ba;
    font-family: var(--display);
    font-size: 24px;
    line-height: 1.1;
    text-transform: uppercase;
}
.booking-button--primary {
    background: #c83b4a;
    color: #fff8eb;
    flex: 1;
}
.booking-button:hover {
    filter: brightness(0.96);
}
.booking-demo-note {
    font-size: 12px;
    line-height: 1.4;
    color: #796e5e;
}
.booking-success {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 24px;
}
.booking-success__graphic {
    display: grid;
    place-items: center;
    width: 96px;
    height: 96px;
    background: #35a85b;
    color: #fff;
    margin-bottom: 16px;
}
.booking-success__graphic svg {
    width: 56px;
    height: 56px;
}
.booking-success__text {
    display: flex;
    flex-direction: column;
    gap: 12px;
    text-align: center;
}
.booking-success__text h3 {
    font-family: var(--display);
    font-size: 32px;
    line-height: 1.08;
    overflow-wrap: anywhere;
}
.booking-success__text p {
    font-size: 16px;
    line-height: 24px;
}
.booking-success .booking-button {
    width: 100%;
}
@media (max-width: 767px) {
    .booking-form__fields {
        grid-template-columns: minmax(0, 1fr) 160px;
    }
    .booking-field--date {
        grid-column: 1 / -1;
    }
    .booking-field--time {
        grid-column: 1;
    }
    .booking-field--participants {
        grid-column: 2;
    }
    .booking-button {
        font-size: 22px;
        padding-inline: 12px;
    }
    .booking-form__actions {
        gap: 12px;
    }
    .booking-success__graphic {
        width: 88px;
        height: 88px;
    }
    .booking-success__graphic svg {
        width: 48px;
        height: 48px;
    }
    .booking-success__text h3 {
        font-size: 30px;
    }
}
@media (max-width: 359px) {
    .booking-form__datetime {
        gap: 12px;
    }
    .booking-form input,
    .booking-form select {
        padding-inline: 8px;
        font-size: 16px;
    }
    .booking-total strong {
        font-size: 36px;
    }
    .booking-form__actions {
        flex-wrap: wrap;
    }
    .booking-form__actions .booking-button {
        width: 100%;
    }
}
@media (max-width: 359px) {
    .booking-form__fields {
        grid-template-columns: minmax(0, 1fr) 136px;
        gap: 16px 12px;
    }
    .booking-counter {
        width: 136px;
    }
    .booking-counter input {
        width: 40px;
    }
}
@media (min-width: 768px) {
    .booking-field--participants {
        grid-column: 1 / -1;
    }
}
.booking-form--no-time .booking-field--participants {
    grid-column: 1 / -1;
}
.booking-kids {
    display: flex;
    flex-direction: column;
    gap: 8px;
    min-width: 0;
    margin: 0;
    padding: 0;
    border: 0;
}
.booking-kids legend {
    padding: 0;
    margin-bottom: 4px;
    font-size: 14px;
    line-height: 20px;
}
.booking-kids__list {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
}
.booking-kids__chip {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    min-height: 40px;
    padding: 8px 14px;
    background: #fff;
    border: 1px solid #d9cbb4;
    font-size: 16px;
    line-height: 20px;
}
.booking-kids__chip svg {
    width: 18px;
    height: 18px;
}
.booking-kids__chip[aria-pressed='true'] {
    background: #c83b4a;
    border-color: #c83b4a;
    color: #fff8eb;
}
.booking-field--wide {
    grid-column: 1 / -1;
}
.booking-error {
    color: #a52d3b;
    font-size: 14px;
    line-height: 20px;
}
.booking-legal {
    font-size: 14px;
    line-height: 20px;
    color: #796e5e;
}
.booking-legal a {
    color: inherit;
    text-decoration: underline;
}
.booking-button:disabled {
    opacity: 0.6;
}
@media (max-width: 767px) {
    .booking-field--contact {
        grid-column: 1 / -1;
    }
}
</style>
