<script setup>
import { router, usePage } from '@inertiajs/vue3';
import { computed, ref, useId, watch } from 'vue';
import UiIcon from '../UiIcon.vue';
import UiDialog from '../ui/UiDialog.vue';
import UiInput from '../ui/UiInput.vue';
import { useTicketPurchase } from '../../composables/useBooking';

const page = usePage();
const ticket = useTicketPurchase();
const uid = useId();
const open = ref(false);
const sending = ref(false);
const quantity = ref(1);
const email = ref('');
const phone = ref('');
const consent = ref(false);
const errors = ref({});

const customer = computed(() => page.props.customer);
const privacyUrl = computed(() => page.props.layout.site.privacyUrl);
const total = computed(() => new Intl.NumberFormat('ru-RU').format((ticket.value?.amount ?? 0) * quantity.value) + ' ₽');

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

watch(ticket, (value) => {
    if (!value) return;
    errors.value = {};
    quantity.value = 1;
    consent.value = Boolean(customer.value);
    email.value = customer.value?.email ?? email.value;
    if (customer.value) phone.value = formatPhone(customer.value.phone.replace(/^\+7/, ''));
    open.value = true;
});

watch([quantity, email, phone, consent], () => {
    if (Object.keys(errors.value).length) errors.value = {};
});

function setOpen(value) {
    open.value = value;
    if (!value) ticket.value = null;
}

function setQuantity(value) {
    quantity.value = Math.min(10, Math.max(1, Number(value) || 1));
}

function submit() {
    errors.value = {};
    const digits = phone.value.replace(/\D/g, '').slice(1);
    router.post(
        '/ticket-orders',
        {
            ticket_id: Number(String(ticket.value.id).replace(/\D/g, '')),
            quantity: quantity.value,
            email: email.value.trim(),
            phone: digits.length ? `+7${digits}` : null,
            consent: consent.value,
        },
        {
            preserveState: true,
            preserveScroll: true,
            onStart: () => {
                sending.value = true;
            },
            onError: (value) => {
                errors.value = value;
                sending.value = false;
            },
            onFinish: () => {
                sending.value = false;
            },
        },
    );
}
</script>

<template>
    <UiDialog
        :model-value="open && !!ticket"
        :title="ticket ? `Билет «${ticket.title}»` : ''"
        :description="ticket?.days || ''"
        @update:model-value="setOpen"
    >
        <form v-if="ticket" class="purchase-form" novalidate @submit.prevent="submit">
            <div class="purchase-form__row">
                <div class="purchase-form__price">
                    <strong>{{ ticket.price }}</strong>
                    <span>{{ ticket.unit }}</span>
                </div>
                <div class="purchase-field">
                    <span :id="`${uid}-quantity-label`">Билетов</span>
                    <span class="purchase-counter" role="group" :aria-labelledby="`${uid}-quantity-label`">
                        <button
                            type="button"
                            aria-label="Меньше билетов"
                            :disabled="quantity <= 1"
                            @click="setQuantity(quantity - 1)"
                        >
                            <UiIcon name="minus" />
                        </button>
                        <input
                            :id="`${uid}-quantity`"
                            :value="quantity"
                            type="number"
                            min="1"
                            max="10"
                            inputmode="numeric"
                            aria-label="Количество билетов"
                            @change="setQuantity($event.target.value)"
                        />
                        <button
                            type="button"
                            aria-label="Больше билетов"
                            :disabled="quantity >= 10"
                            @click="setQuantity(quantity + 1)"
                        >
                            <UiIcon name="plus" />
                        </button>
                    </span>
                    <span v-if="errors.quantity" class="purchase-error" role="alert">{{ errors.quantity }}</span>
                </div>
            </div>
            <div class="purchase-form__fields">
                <label :for="`${uid}-email`"
                    >Почта для билетов
                    <UiInput
                        :id="`${uid}-email`"
                        v-model="email"
                        type="email"
                        autocomplete="email"
                        inputmode="email"
                        placeholder="name@example.ru"
                        maxlength="150"
                        required
                    />
                    <span v-if="errors.email" class="purchase-error" role="alert">{{ errors.email }}</span>
                </label>
                <label :for="`${uid}-phone`"
                    >Телефон <small>необязательно</small>
                    <UiInput
                        :id="`${uid}-phone`"
                        :model-value="phone"
                        type="tel"
                        autocomplete="tel"
                        inputmode="tel"
                        placeholder="+7 (___) ___-__-__"
                        :readonly="!!customer"
                        @input="onPhoneInput"
                    />
                    <span v-if="errors.phone" class="purchase-error" role="alert">{{ errors.phone }}</span>
                </label>
            </div>
            <label class="purchase-consent">
                <input v-model="consent" type="checkbox" />
                <span
                    >Согласен на обработку персональных данных<template v-if="privacyUrl">
                        в соответствии с <a :href="privacyUrl" target="_blank">политикой</a></template
                    ></span
                >
            </label>
            <span v-if="errors.consent" class="purchase-error" role="alert">{{ errors.consent }}</span>
            <div class="purchase-total">
                <span>К оплате<small>QR-код придёт на почту сразу после оплаты</small></span>
                <strong>{{ total }}</strong>
            </div>
            <p v-if="errors.ticket_id" class="purchase-error purchase-error--block" role="alert">{{ errors.ticket_id }}</p>
            <div class="purchase-form__actions">
                <button type="button" class="purchase-button" @click="setOpen(false)">Отмена</button
                ><button class="purchase-button purchase-button--primary" type="submit" :disabled="sending">
                    {{ sending ? 'Переходим к оплате…' : 'Перейти к оплате' }}
                </button>
            </div>
        </form>
    </UiDialog>
</template>

<style scoped>
.purchase-form {
    display: flex;
    flex-direction: column;
    gap: 24px;
    min-width: 0;
}
.purchase-form__row {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    gap: 16px;
    flex-wrap: wrap;
}
.purchase-form__price {
    display: flex;
    flex-direction: column;
}
.purchase-form__price strong {
    font-family: var(--display);
    font-size: 36px;
    line-height: 1.1;
}
.purchase-form__price span,
.purchase-form small,
.purchase-total small {
    font-size: 14px;
    color: #796e5e;
}
.purchase-field,
.purchase-form label {
    display: flex;
    flex-direction: column;
    gap: 4px;
    min-width: 0;
    font-size: 14px;
    line-height: 20px;
}
.purchase-form__fields {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 16px 24px;
}
.purchase-form :deep(.ui-input) {
    height: 48px;
    padding: 12px;
}
.purchase-counter {
    display: flex;
    width: 160px;
    height: 48px;
    background: #fff;
    border: 1px solid #d9cbb4;
}
.purchase-counter input {
    appearance: textfield;
    width: 64px;
    height: 100%;
    padding: 0;
    border: 0;
    background: transparent;
    text-align: center;
    font: inherit;
    font-size: 16px;
}
.purchase-counter input::-webkit-inner-spin-button {
    appearance: none;
}
.purchase-counter button {
    display: grid;
    place-items: center;
    width: 47px;
    padding: 10px;
    background: transparent;
}
.purchase-counter button:disabled {
    opacity: 0.35;
}
.purchase-counter svg {
    width: 24px;
    height: 24px;
}
.purchase-form .purchase-consent {
    flex-direction: row;
    align-items: flex-start;
    gap: 12px;
}
.purchase-consent input {
    flex: none;
    width: 20px;
    height: 20px;
    margin: 0;
    accent-color: #c83b4a;
}
.purchase-consent a {
    text-decoration: underline;
}
.purchase-total {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    padding-top: 16px;
    border-top: 1px solid #d9cbb4;
}
.purchase-total small {
    display: block;
}
.purchase-total strong {
    flex-shrink: 0;
    font-family: var(--display);
    font-size: 44px;
    line-height: 1.1;
}
.purchase-error {
    color: #c83b4a;
    font-size: 14px;
}
.purchase-error--block {
    margin-top: -8px;
}
.purchase-form__actions {
    display: flex;
    gap: 16px;
}
.purchase-button {
    flex: 1;
    min-height: 52px;
    padding: 12px 16px;
    background: #e8d8ba;
    font-family: var(--display);
    font-size: 24px;
    line-height: 1.1;
    text-transform: uppercase;
}
.purchase-button--primary {
    background: #c83b4a;
    color: #fff8eb;
}
.purchase-button:disabled {
    opacity: 0.7;
}
.purchase-button:hover {
    filter: brightness(0.96);
}
@media (max-width: 767px) {
    .purchase-form__fields {
        grid-template-columns: minmax(0, 1fr);
    }
    .purchase-total strong {
        font-size: 36px;
    }
    .purchase-button {
        font-size: 20px;
        padding-inline: 12px;
    }
    .purchase-form__actions {
        gap: 12px;
    }
}
</style>
