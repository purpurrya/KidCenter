<script setup>
import { router, usePage } from '@inertiajs/vue3';
import { computed, nextTick, onBeforeUnmount, ref, useId, watch } from 'vue';
import UiDialog from '../ui/UiDialog.vue';
import UiInput from '../ui/UiInput.vue';

const props = defineProps({
    open: Boolean,
});
const emit = defineEmits(['close']);

const CODE_LENGTH = 4;
const RESEND_SECONDS = 59;
const PHONE_LENGTH = 10;

const page = usePage();
const privacyUrl = computed(() => page.props.layout.site.privacyUrl);

const uid = useId();
const phoneErrorId = `${uid}-phone-error`;
const codeErrorId = `${uid}-code-error`;

const step = ref('phone');
const phone = ref('');
const phoneError = ref('');
const code = ref(Array(CODE_LENGTH).fill(''));
const codeError = ref('');
const resendLeft = ref(0);
const sending = ref(false);
const phoneField = ref(null);
const codeFields = ref([]);
let timer = 0;

const phoneText = computed(() => formatPhone(phone.value));
const phoneValid = computed(() => phone.value.length === PHONE_LENGTH);
const codeComplete = computed(() => code.value.every((digit) => digit !== ''));

function onlyDigits(value) {
    return value.replace(/\D/g, '');
}

function formatPhone(digits) {
    if (!digits) return '';
    let text = `+7 (${digits.slice(0, 3)}`;
    if (digits.length >= 3) text += ')';
    if (digits.length > 3) text += ` ${digits.slice(3, 6)}`;
    if (digits.length > 6) text += `-${digits.slice(6, 8)}`;
    if (digits.length > 8) text += `-${digits.slice(8, PHONE_LENGTH)}`;
    return text;
}

function normalizePhone(value) {
    let digits = onlyDigits(value);
    if ((value.trim().startsWith('+7') || digits.length > PHONE_LENGTH) && /^[78]/.test(digits)) digits = digits.slice(1);
    return digits.slice(0, PHONE_LENGTH);
}

function caretForDigits(text, count) {
    if (!text || count <= 0) return text ? 2 : 0;
    let seen = 0;
    for (let index = 2; index < text.length; index += 1) {
        if (/\d/.test(text[index])) {
            seen += 1;
            if (seen === count) return index + 1;
        }
    }
    return text.length;
}

function onPhoneInput(event) {
    const field = event.target;
    const caret = field.selectionStart ?? field.value.length;
    const prefix = field.value.startsWith('+7') ? 2 : 0;
    const before = onlyDigits(field.value.slice(prefix, caret)).length;
    phone.value = normalizePhone(field.value);
    field.value = phoneText.value;
    const position = caretForDigits(field.value, before);
    field.setSelectionRange(position, position);
    if (phoneError.value) phoneError.value = '';
}

function stopTimer() {
    if (!timer) return;
    clearInterval(timer);
    timer = 0;
}

function startTimer() {
    stopTimer();
    resendLeft.value = RESEND_SECONDS;
    timer = window.setInterval(() => {
        resendLeft.value -= 1;
        if (resendLeft.value <= 0) {
            resendLeft.value = 0;
            stopTimer();
        }
    }, 1000);
}

function focusCodeField(index) {
    const focus = () => {
        const field = codeFields.value[index];
        field?.focus();
        field?.select();
        return field !== undefined && document.activeElement === field;
    };
    if (!focus()) nextTick(focus);
}

function resetState() {
    stopTimer();
    step.value = 'phone';
    phone.value = '';
    phoneError.value = '';
    code.value = Array(CODE_LENGTH).fill('');
    codeError.value = '';
    resendLeft.value = 0;
    sending.value = false;
}

function onDialogModel(value) {
    if (!value) emit('close');
}

function requestCode(onSent) {
    sending.value = true;
    router.post(
        '/account/code',
        { phone: `+7${phone.value}` },
        {
            preserveState: true,
            preserveScroll: true,
            onSuccess: () => {
                sending.value = false;
                onSent();
            },
            onError: (errors) => {
                sending.value = false;
                phoneError.value = errors.phone ?? 'Не получилось отправить код.';
                if (step.value !== 'phone') {
                    codeError.value = phoneError.value;
                } else {
                    nextTick(() => phoneField.value?.focus());
                }
            },
            onFinish: () => {
                sending.value = false;
            },
        },
    );
}

function submitPhone() {
    if (!phoneValid.value) {
        phoneError.value = phone.value ? 'Нужны все 10 цифр номера после +7.' : 'Введите номер телефона.';
        nextTick(() => phoneField.value?.focus());
        return;
    }
    phoneError.value = '';
    requestCode(() => {
        step.value = 'code';
        code.value = Array(CODE_LENGTH).fill('');
        codeError.value = '';
        startTimer();
        focusCodeField(0);
    });
}

function backToPhone() {
    step.value = 'phone';
    stopTimer();
    resendLeft.value = 0;
    code.value = Array(CODE_LENGTH).fill('');
    codeError.value = '';
    nextTick(() => phoneField.value?.focus());
}

function resend() {
    if (resendLeft.value > 0) return;
    requestCode(() => {
        code.value = Array(CODE_LENGTH).fill('');
        codeError.value = '';
        startTimer();
        focusCodeField(0);
    });
}

function verifyCode() {
    if (!codeComplete.value || sending.value) return;
    sending.value = true;
    router.post(
        '/account/login',
        { phone: `+7${phone.value}`, code: code.value.join('') },
        {
            preserveState: 'errors',
            preserveScroll: true,
            onSuccess: () => {
                stopTimer();
                emit('close');
            },
            onError: (errors) => {
                sending.value = false;
                codeError.value = errors.code ?? errors.phone ?? 'Не получилось войти.';
                code.value = Array(CODE_LENGTH).fill('');
                focusCodeField(0);
            },
            onFinish: () => {
                sending.value = false;
            },
        },
    );
}

function setCodeField(element, index) {
    if (element) codeFields.value[index] = element;
}

function onCodeInput(event, index) {
    const field = event.target;
    const typed = onlyDigits(field.value);
    if (!typed) {
        code.value[index] = '';
        return;
    }
    const digits = typed.slice(0, CODE_LENGTH - index);
    const next = code.value.slice();
    digits.split('').forEach((digit, offset) => {
        next[index + offset] = digit;
    });
    code.value = next;
    field.value = next[index];
    if (codeError.value) codeError.value = '';
    focusCodeField(Math.min(index + digits.length, CODE_LENGTH - 1));
    if (codeComplete.value) verifyCode();
}

function onCodePaste(event, index) {
    const pasted = onlyDigits(event.clipboardData?.getData('text') || '');
    if (!pasted) return;
    event.preventDefault();
    const start = pasted.length >= CODE_LENGTH ? 0 : index;
    const next = code.value.slice();
    pasted
        .slice(0, CODE_LENGTH - start)
        .split('')
        .forEach((digit, offset) => {
            next[start + offset] = digit;
        });
    code.value = next;
    if (codeError.value) codeError.value = '';
    focusCodeField(Math.min(start + pasted.length, CODE_LENGTH - 1));
    if (codeComplete.value) verifyCode();
}

function onCodeKeydown(event, index) {
    if (event.key === 'Backspace') {
        if (code.value[index] || index === 0) return;
        event.preventDefault();
        const next = code.value.slice();
        next[index - 1] = '';
        code.value = next;
        if (codeError.value) codeError.value = '';
        focusCodeField(index - 1);
        return;
    }
    if (event.key === 'ArrowLeft' && index > 0) {
        event.preventDefault();
        focusCodeField(index - 1);
    } else if (event.key === 'ArrowRight' && index < CODE_LENGTH - 1) {
        event.preventDefault();
        focusCodeField(index + 1);
    }
}

function selectField(event) {
    event.target.select();
}

watch(
    () => props.open,
    (open) => {
        if (open) resetState();
        else stopTimer();
    },
    { immediate: true },
);

onBeforeUnmount(stopTimer);
</script>

<template>
    <UiDialog
        :model-value="open"
        :title="step === 'phone' ? 'Личный кабинет' : 'Введите код'"
        panel-class="account-login"
        @update:model-value="onDialogModel"
    >
        <form v-if="step === 'phone'" class="account-login__step" @submit.prevent="submitPhone">
            <div class="account-login__field">
                <UiInput
                    ref="phoneField"
                    class="account-login__input"
                    type="tel"
                    inputmode="tel"
                    autocomplete="tel-national"
                    placeholder="+7 (___) ___-__-__"
                    aria-label="Номер телефона"
                    :aria-invalid="phoneError ? 'true' : undefined"
                    :aria-describedby="phoneError ? phoneErrorId : undefined"
                    :value="phoneText"
                    @input="onPhoneInput"
                />
                <p v-if="phoneError" :id="phoneErrorId" class="account-login__error" role="alert">
                    {{ phoneError }}
                </p>
            </div>
            <button type="submit" class="account-login__button" :disabled="sending">Получить код</button>
        </form>

        <div v-else class="account-login__step">
            <div class="account-login__intro">
                <p class="account-login__sent">Код отправлен на {{ phoneText }}</p>
            </div>
            <div class="account-login__code">
                <div
                    class="account-login__code-row"
                    role="group"
                    :aria-label="`Код из четырёх цифр для номера ${phoneText}`"
                    :aria-describedby="codeError ? codeErrorId : undefined"
                >
                    <UiInput
                        v-for="(digit, index) in code"
                        :key="index"
                        :ref="(element) => setCodeField(element, index)"
                        class="account-login__code-input"
                        type="text"
                        inputmode="numeric"
                        pattern="[0-9]*"
                        :autocomplete="index === 0 ? 'one-time-code' : 'off'"
                        :aria-label="`Цифра ${index + 1}`"
                        :aria-invalid="codeError ? 'true' : undefined"
                        :disabled="sending"
                        :value="digit"
                        @input="onCodeInput($event, index)"
                        @paste="onCodePaste($event, index)"
                        @keydown="onCodeKeydown($event, index)"
                        @focus="selectField"
                    />
                </div>
                <p v-if="codeError" :id="codeErrorId" class="account-login__error" role="alert">
                    {{ codeError }}
                </p>
            </div>
            <button
                type="button"
                class="account-login__button account-login__button--sand"
                :disabled="resendLeft > 0 || sending"
                @click="resend"
            >
                <template v-if="resendLeft > 0">Отправить повторно · 00:{{ String(resendLeft).padStart(2, '0') }}</template>
                <template v-else>Отправить повторно</template>
            </button>
            <button type="button" class="account-login__button account-login__button--outline" @click="backToPhone">Назад</button>
        </div>

        <p v-if="step === 'phone'" class="account-login__legal">
            Нажимая «Получить код», вы соглашаетесь на обработку персональных данных<template v-if="privacyUrl">
                в соответствии с <a :href="privacyUrl" target="_blank" class="account-login__legal-link">политикой</a></template
            >.
        </p>
    </UiDialog>
</template>

<style>
.ui-dialog:has(.account-login) {
    width: min(480px, calc(100% - 32px));
}
.ui-dialog:has(.account-login) .ui-dialog__title {
    font-size: 32px;
}
@media (max-width: 767px) {
    .ui-dialog:has(.account-login) {
        width: min(358px, calc(100% - 16px));
    }
}
</style>

<style scoped>
.account-login {
    --account-line: #d9cbb4;
    --account-error: #a52d3b;
}
.account-login__step {
    display: flex;
    flex-direction: column;
    gap: 24px;
    min-width: 0;
}
.account-login__field,
.account-login__intro {
    display: flex;
    flex-direction: column;
    gap: 8px;
    min-width: 0;
}
.account-login__sent {
    font-size: 16px;
    line-height: 24px;
    color: var(--ink);
    overflow-wrap: anywhere;
}
.account-login__code {
    display: flex;
    flex-direction: column;
    gap: 12px;
}
.account-login__code-row {
    display: flex;
    justify-content: center;
    gap: 12px;
}
.account-login__code-input {
    flex: none;
    width: min(56px, calc((100% - 36px) / 4));
    aspect-ratio: 1 / 1;
    height: auto;
    padding: 0;
    font-family: var(--display);
    font-size: 28px;
    line-height: 1;
    text-align: center;
    appearance: textfield;
}
.account-login__error {
    font-size: 16px;
    line-height: 22px;
    color: var(--account-error);
}
.account-login__button {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 100%;
    min-height: 52px;
    padding: 12px 16px;
    border: 0;
    border-radius: 0;
    background: var(--red);
    color: var(--cream);
    font-family: var(--display);
    font-size: 24px;
    line-height: 1.1;
    text-align: center;
    text-transform: uppercase;
    text-wrap: balance;
    transition:
        background-color 160ms ease,
        color 160ms ease,
        filter 160ms ease;
}
.account-login__button:not(:disabled):hover {
    filter: brightness(0.96);
}
.account-login__button:not(:disabled):active {
    transform: translateY(1px);
}
.account-login__button:disabled {
    background: var(--sand);
    color: #70685c;
}
.account-login__button--sand,
.account-login__button--outline {
    font:
        700 16px/24px 'Ubuntu Sans',
        sans-serif;
    text-transform: none;
}
.account-login__button--sand {
    background: var(--sand);
    color: var(--ink);
}
.account-login__button--outline {
    border: 1px solid var(--account-line);
    background: transparent;
    color: var(--ink);
}
.account-login__legal {
    font-size: 14px;
    line-height: 20px;
    color: var(--muted);
    text-align: center;
}
.account-login__legal-link {
    color: inherit;
    text-decoration: underline;
    text-decoration-thickness: 1px;
    text-underline-offset: 3px;
}
.account-login__legal-link:hover {
    color: var(--ink);
}
@media (max-width: 359px) {
    .account-login__step {
        gap: 20px;
    }
    .account-login__code-row {
        gap: 8px;
    }
    .account-login__code-input {
        width: min(56px, calc((100% - 24px) / 4));
        font-size: 24px;
    }
    .account-login__button {
        font-size: 22px;
        padding-inline: 12px;
    }
}
</style>
