<script setup>
import { computed, nextTick, onBeforeUnmount, ref, watch } from 'vue';
import UiInput from '../ui/UiInput.vue';

const props = defineProps({
    modelValue: { type: String, default: '' },
    id: { type: String, required: true },
    required: Boolean,
});
const emit = defineEmits(['update:modelValue']);
const field = ref(null);
const trigger = ref(null);
const panel = ref(null);
const wrapper = ref(null);
const open = ref(false);
const draft = ref('');
const today = new Date();
today.setHours(12, 0, 0, 0);
const cursor = ref(new Date(today));
const month = ref(new Date(today.getFullYear(), today.getMonth(), 1, 12));
const weekdays = ['Пн', 'Вт', 'Ср', 'Чт', 'Пт', 'Сб', 'Вс'];
const pad = (value) => String(value).padStart(2, '0');
const iso = (date) => `${date.getFullYear()}-${pad(date.getMonth() + 1)}-${pad(date.getDate())}`;
const russian = (date) => `${pad(date.getDate())}.${pad(date.getMonth() + 1)}.${date.getFullYear()}`;
function parse(value) {
    let year, day, number;
    const normalized = value.trim();
    let match = /^(\d{4})-(\d{2})-(\d{2})$/.exec(normalized);
    if (match) [, year, number, day] = match;
    else {
        match = /^(\d{1,2})\.(\d{1,2})\.(\d{4})$/.exec(normalized);
        if (!match) return null;
        [, day, number, year] = match;
    }
    const date = new Date(Number(year), Number(number) - 1, Number(day), 12);
    return Number(year) >= 100 &&
        Number(year) <= 9999 &&
        date.getFullYear() === Number(year) &&
        date.getMonth() === Number(number) - 1 &&
        date.getDate() === Number(day)
        ? date
        : null;
}
let ownModelValue;
watch(
    () => props.modelValue,
    (value) => {
        if (value === ownModelValue) {
            ownModelValue = undefined;
            return;
        }
        const date = parse(value);
        draft.value = date ? russian(date) : value || '';
        field.value?.setCustomValidity('');
    },
    { immediate: true },
);
function mask(value) {
    const date = parse(value);
    if (date) return russian(date);
    if (/^\d{4}-/.test(value)) return value;
    const digits = value.replace(/\D/g, '').slice(0, 8);
    return (
        digits.slice(0, 2) +
        (digits.length >= 2 ? '.' : '') +
        digits.slice(2, 4) +
        (digits.length >= 4 ? '.' : '') +
        digits.slice(4)
    );
}
function applyText(value, digitCaret) {
    const normalized = mask(value);
    draft.value = normalized;
    field.value.value = normalized;
    if (digitCaret !== undefined) {
        let position = 0;
        let count = 0;
        while (position < normalized.length && count < digitCaret) {
            if (/\d/.test(normalized[position])) count++;
            position++;
        }
        while (normalized[position] === '.') position++;
        field.value.setSelectionRange(position, position);
    }
    let date = parse(normalized);
    const early = date && iso(date) < iso(today);
    field.value.setCustomValidity(
        normalized && !date ? 'Введите дату в формате ДД.ММ.ГГГГ' : early ? 'Выберите дату не раньше сегодняшней' : '',
    );
    if (early) date = null;
    ownModelValue = date ? iso(date) : '';
    emit('update:modelValue', ownModelValue);
    if (date) {
        cursor.value = new Date(date);
        month.value = new Date(date.getFullYear(), date.getMonth(), 1, 12);
    }
}
function updateText(event) {
    const value = event.target.value;
    const digitsBeforeCaret = value.slice(0, event.target.selectionStart).replace(/\D/g, '').length;
    applyText(value, /^\d{4}-/.test(value) ? 8 : digitsBeforeCaret);
}
function beforeInput(event) {
    const input = event.target;
    const caret = input.selectionStart;
    if (
        event.inputType === 'deleteContentBackward' &&
        caret === input.selectionEnd &&
        caret > 0 &&
        input.value[caret - 1] === '.'
    ) {
        event.preventDefault();
        const value = input.value.slice(0, caret - 2) + input.value.slice(caret);
        const count = input.value.slice(0, caret).replace(/\D/g, '').length - 1;
        applyText(value, count);
    }
}
function onFieldKey(event) {
    if (event.key === 'Escape' && open.value) {
        event.preventDefault();
        event.stopPropagation();
        hide(false);
        field.value.focus({ preventScroll: true });
    }
}
function normalize() {
    const date = parse(draft.value);
    if (date) draft.value = russian(date);
    field.value?.setCustomValidity(
        draft.value && !date
            ? 'Введите дату в формате ДД.ММ.ГГГГ'
            : date && iso(date) < iso(today)
              ? 'Выберите дату не раньше сегодняшней'
              : '',
    );
}
const title = computed(() => month.value.toLocaleDateString('ru-RU', { month: 'long', year: 'numeric' }));
const days = computed(() => {
    const start = new Date(month.value);
    start.setDate(1 - ((start.getDay() + 6) % 7));
    return Array.from({ length: 42 }, (_, index) => {
        const date = new Date(start);
        date.setDate(start.getDate() + index);
        return {
            date,
            value: iso(date),
            label: date.toLocaleDateString('ru-RU', {
                weekday: 'long',
                day: 'numeric',
                month: 'long',
                year: 'numeric',
            }),
            outside: date.getMonth() !== month.value.getMonth(),
        };
    });
});
const weeks = computed(() => Array.from({ length: 6 }, (_, index) => days.value.slice(index * 7, index * 7 + 7)));
function position() {
    if (!panel.value || !wrapper.value) return;
    const bounds = wrapper.value.getBoundingClientRect();
    const viewport = window.visualViewport;
    const left = viewport?.offsetLeft || 0;
    const top = viewport?.offsetTop || 0;
    const width = viewport?.width || innerWidth;
    const height = viewport?.height || innerHeight;
    const size = Math.min(336, width - 16);
    panel.value.style.width = `${size}px`;
    const panelHeight = panel.value.offsetHeight;
    panel.value.style.left = `${Math.max(left + 8, Math.min(bounds.left, left + width - size - 8))}px`;
    const below = top + height - bounds.bottom - 8;
    panel.value.style.top = `${Math.max(top + 8, Math.min(below >= panelHeight ? bounds.bottom + 4 : bounds.top - panelHeight - 4, top + height - panelHeight - 8))}px`;
}
async function focusDay() {
    await nextTick();
    panel.value?.querySelector(`[data-day="${iso(cursor.value)}"]`)?.focus({ preventScroll: true });
}
async function show(focusCalendar = true) {
    if (open.value) {
        if (focusCalendar) await focusDay();
        return;
    }
    const selected = parse(props.modelValue) || today;
    cursor.value = new Date(selected);
    month.value = new Date(selected.getFullYear(), selected.getMonth(), 1, 12);
    open.value = true;
    await nextTick();
    panel.value.showPopover();
    position();
    window.addEventListener('resize', position);
    window.addEventListener('scroll', position, true);
    window.visualViewport?.addEventListener('resize', position);
    if (focusCalendar) await focusDay();
}
function cleanup() {
    window.removeEventListener('resize', position);
    window.removeEventListener('scroll', position, true);
    window.visualViewport?.removeEventListener('resize', position);
}
function hide(restore = true) {
    if (!open.value) return;
    panel.value?.hidePopover();
    open.value = false;
    cleanup();
    if (restore) trigger.value?.focus({ preventScroll: true });
}
function onToggle(event) {
    if (event.newState === 'closed') {
        open.value = false;
        cleanup();
    }
}
function select(date) {
    draft.value = russian(date);
    field.value?.setCustomValidity('');
    emit('update:modelValue', iso(date));
    hide();
}
function moveMonth(delta, focus = false) {
    const target = new Date(cursor.value);
    const day = target.getDate();
    target.setDate(1);
    target.setMonth(target.getMonth() + delta);
    const last = new Date(target.getFullYear(), target.getMonth() + 1, 0).getDate();
    target.setDate(Math.min(day, last));
    cursor.value = target;
    month.value = new Date(target.getFullYear(), target.getMonth(), 1, 12);
    if (focus) focusDay();
    nextTick(position);
}
function onGridKey(event) {
    const offsets = { ArrowLeft: -1, ArrowRight: 1, ArrowUp: -7, ArrowDown: 7 };
    if (event.key === 'PageUp' || event.key === 'PageDown') {
        event.preventDefault();
        moveMonth((event.key === 'PageUp' ? -1 : 1) * (event.shiftKey ? 12 : 1), true);
        return;
    }
    let offset = offsets[event.key];
    if (event.key === 'Home') offset = -(cursor.value.getDay() + 6) % 7;
    if (event.key === 'End') offset = 6 - ((cursor.value.getDay() + 6) % 7);
    if (offset === undefined) return;
    event.preventDefault();
    const next = new Date(cursor.value);
    next.setDate(next.getDate() + offset);
    cursor.value = next;
    month.value = new Date(next.getFullYear(), next.getMonth(), 1, 12);
    focusDay();
}
function onPanelKey(event) {
    if (event.key === 'Escape') {
        event.preventDefault();
        event.stopPropagation();
        hide();
    }
}
onBeforeUnmount(cleanup);
</script>

<template>
    <div ref="wrapper" class="booking-date-picker">
        <UiInput
            :id="id"
            ref="field"
            class="booking-date-picker__field"
            type="text"
            inputmode="numeric"
            autocomplete="off"
            :required="required"
            :value="draft"
            placeholder="Выберите дату"
            :aria-controls="`${id}-calendar`"
            :aria-expanded="open"
            @click="show(false)"
            @beforeinput="beforeInput"
            @keydown="onFieldKey"
            @input="updateText"
            @blur="normalize"
            @keydown.alt.down.prevent="show(true)"
        />
        <button
            ref="trigger"
            class="booking-date-picker__trigger"
            type="button"
            aria-label="Открыть календарь"
            :aria-expanded="open"
            :aria-controls="`${id}-calendar`"
            @click="open ? hide() : show()"
        >
            <svg viewBox="0 0 256 256" fill="currentColor" aria-hidden="true">
                <path
                    d="M208,32H184V24a8,8,0,0,0-16,0v8H88V24a8,8,0,0,0-16,0v8H48A16,16,0,0,0,32,48V208a16,16,0,0,0,16,16H208a16,16,0,0,0,16-16V48A16,16,0,0,0,208,32ZM72,48v8a8,8,0,0,0,16,0V48h80v8a8,8,0,0,0,16,0V48h24V80H48V48ZM208,208H48V96H208V208Zm-96-88v64a8,8,0,0,1-16,0V132.94l-4.42,2.22a8,8,0,0,1-7.16-14.32l16-8A8,8,0,0,1,112,120Zm59.16,30.45L152,176h16a8,8,0,0,1,0,16H136a8,8,0,0,1-6.4-12.8l28.78-38.37A8,8,0,1,0,145.07,132a8,8,0,1,1-13.85-8A24,24,0,0,1,176,136,23.76,23.76,0,0,1,171.16,150.45Z"
                />
            </svg>
        </button>
        <div
            :id="`${id}-calendar`"
            ref="panel"
            class="booking-date-picker__calendar"
            popover="auto"
            role="group"
            aria-label="Календарь"
            @toggle="onToggle"
            @keydown.capture="onPanelKey"
        >
            <div class="booking-date-picker__heading">
                <button type="button" aria-label="Предыдущий месяц" @click="moveMonth(-1)">‹</button>
                <p :id="`${id}-month`" aria-live="polite">{{ title }}</p>
                <button type="button" aria-label="Следующий месяц" @click="moveMonth(1)">›</button>
            </div>
            <table role="grid" :aria-labelledby="`${id}-month`" @keydown="onGridKey">
                <thead>
                    <tr>
                        <th v-for="day in weekdays" :key="day" scope="col">{{ day }}</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="(week, index) in weeks" :key="index">
                        <td v-for="day in week" :key="day.value" :aria-selected="modelValue === day.value">
                            <button
                                type="button"
                                :data-day="day.value"
                                :tabindex="iso(cursor) === day.value ? 0 : -1"
                                :disabled="day.value < iso(today)"
                                :class="{
                                    'is-outside': day.outside,
                                    'is-selected': modelValue === day.value,
                                    'is-today': iso(today) === day.value,
                                }"
                                :aria-label="day.label + (modelValue === day.value ? ', выбрано' : '')"
                                :aria-current="iso(today) === day.value ? 'date' : undefined"
                                @focus="cursor = day.date"
                                @click="select(day.date)"
                            >
                                {{ day.date.getDate() }}
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
            <div class="booking-date-picker__footer">
                <button type="button" @click="select(today)">Сегодня</button
                ><button type="button" @click="hide()">Закрыть календарь</button>
            </div>
        </div>
    </div>
</template>

<style scoped>
.booking-date-picker {
    position: relative;
    width: 100%;
    min-width: 0;
}
.booking-date-picker__field {
    height: 48px;
    padding: 11px 48px 11px 12px;
}
.booking-date-picker__trigger {
    position: absolute;
    right: 1px;
    top: 1px;
    width: 46px;
    height: 46px;
    padding: 11px;
    background: transparent;
    color: #252220;
}
.booking-date-picker__trigger svg {
    width: 24px;
    height: 24px;
}
.booking-date-picker__calendar {
    position: fixed;
    inset: auto;
    margin: 0;
    width: 336px;
    max-width: calc(100vw - 16px);
    max-height: calc(100dvh - 16px);
    overflow: auto;
    padding: 12px;
    border: 1px solid #d9c7a5;
    background: #fffcf6;
    color: #252220;
    box-shadow: 0 8px 32px rgb(37 34 32 / 18%);
    font:
        16px/1.4 'Ubuntu Sans',
        sans-serif;
}
.booking-date-picker__heading {
    display: grid;
    grid-template-columns: 40px 1fr 40px;
    align-items: center;
    gap: 4px;
    margin-bottom: 8px;
}
.booking-date-picker__heading p {
    margin: 0;
    text-align: center;
    text-transform: capitalize;
}
.booking-date-picker__calendar button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border: 0;
    padding: 0;
    border-radius: 0;
    min-height: 40px;
    font: inherit;
    color: inherit;
    background: transparent;
    cursor: pointer;
}
.booking-date-picker__heading button {
    width: 40px;
    font-size: 30px;
}
.booking-date-picker__calendar table {
    width: 100%;
    border-collapse: collapse;
    table-layout: fixed;
}
.booking-date-picker__calendar th {
    font-size: 14px;
    font-weight: 400;
    color: #6f665d;
    height: 28px;
}
.booking-date-picker__calendar td {
    padding: 0;
    text-align: center;
}
.booking-date-picker__calendar td button {
    width: 100%;
    aspect-ratio: 1;
}
.booking-date-picker__calendar button:hover {
    background: #e8d8ba;
}
.booking-date-picker__calendar .is-outside {
    color: #796e5e;
}
.booking-date-picker__calendar button:disabled {
    color: #c9bba3;
    background: transparent;
    cursor: default;
}
.booking-date-picker__calendar .is-today {
    text-decoration: underline;
    text-underline-offset: 5px;
}
.booking-date-picker__calendar .is-selected {
    background: #c83b4a;
    color: #fff;
}
.booking-date-picker__calendar .is-selected:hover {
    background: #ac2939;
}
.booking-date-picker button:focus-visible {
    outline: 2px solid #252220;
    outline-offset: -3px;
}
.booking-date-picker__footer {
    display: flex;
    justify-content: space-between;
    gap: 8px;
    border-top: 1px solid #e8d8ba;
    margin-top: 8px;
    padding-top: 8px;
}
.booking-date-picker__footer button {
    font-size: 14px;
    padding: 0 4px;
}
</style>
