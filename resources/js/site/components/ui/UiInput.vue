<script setup>
import { computed, ref } from 'vue';

defineOptions({ inheritAttrs: false });
const props = defineProps({
    modelValue: { type: [String, Number], default: undefined },
    value: { type: [String, Number], default: undefined },
    type: { type: String, default: 'text' },
    modelModifiers: { type: Object, default: () => ({}) },
});
const emit = defineEmits(['update:modelValue', 'input']);
const input = ref(null);
const currentValue = computed(() => (props.modelValue !== undefined ? props.modelValue : props.value));
function onInput(event) {
    let value = event.target.value;
    if (props.modelModifiers.trim) value = value.trim();
    if (props.modelModifiers.number || props.type === 'number') {
        const number = Number.parseFloat(value);
        if (!Number.isNaN(number)) value = number;
    }
    emit('update:modelValue', value);
    emit('input', event);
}
defineExpose({
    focus: (options) => input.value?.focus(options),
    select: () => input.value?.select(),
    setSelectionRange: (...args) => input.value?.setSelectionRange(...args),
    setCustomValidity: (message) => input.value?.setCustomValidity(message),
    reportValidity: () => input.value?.reportValidity(),
    get value() {
        return input.value?.value;
    },
    set value(value) {
        if (input.value) input.value.value = value;
    },
    get element() {
        return input.value;
    },
});
</script>

<template>
    <input ref="input" v-bind="$attrs" class="ui-input" :type="type" :value="currentValue" @input="onInput" />
</template>
