<script setup>
import { ref } from 'vue';
defineOptions({ inheritAttrs: false });
defineProps({ modelValue: { type: [String, Number], default: '' } });
const emit = defineEmits(['update:modelValue', 'change']);
const select = ref(null);
function onChange(event) {
    emit('update:modelValue', event.target.value);
    emit('change', event);
}
defineExpose({ focus: (options) => select.value?.focus(options) });
</script>
<template>
    <select ref="select" v-bind="$attrs" class="ui-select" :value="modelValue" @change="onChange">
        <slot />
    </select>
</template>
