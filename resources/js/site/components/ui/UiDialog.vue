<script setup>
import { nextTick, onBeforeUnmount, onMounted, ref, useId, watch } from 'vue';
import UiIcon from '../UiIcon.vue';
import { lockScroll } from '../../composables/useScrollLock';
import { trapDialogTab } from '../../composables/trapDialogTab';

const props = defineProps({
    modelValue: Boolean,
    title: { type: String, default: '' },
    description: { type: String, default: '' },
    hideTitle: Boolean,
    placement: {
        type: String,
        default: 'center',
        validator: (value) => ['center', 'right', 'bottom'].includes(value),
    },
    panelClass: { type: String, default: '' },
});
const emit = defineEmits(['update:modelValue']);
const dialog = ref(null);
const mounted = ref(false);
const phase = ref('closed');
const titleId = useId();
let restoreTarget;
let unlock;
const backdropDown = ref(false);
let animation;
let transitionId = 0;
const close = () => emit('update:modelValue', false);
const onKeydown = (event) => trapDialogTab(dialog.value, event);
function finishClose() {
    unlock?.();
    unlock = undefined;
    if (restoreTarget?.isConnected) restoreTarget.focus({ preventScroll: true });
    restoreTarget = undefined;
}
function onNativeClose() {
    phase.value = 'closed';
    finishClose();
    if (props.modelValue) close();
}
async function animateDialog(open) {
    animation?.cancel();
    const element = dialog.value;
    if (!element || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    const offset = props.placement === 'right' ? 'translateX(28px)' : 'translateY(18px)';
    const hidden = { opacity: 0, transform: `${offset} scale(.985)` };
    const shown = { opacity: 1, transform: 'translate(0, 0) scale(1)' };
    animation = element.animate(open ? [hidden, shown] : [shown, hidden], {
        duration: open ? 240 : 180,
        easing: open ? 'cubic-bezier(.2,.7,.3,1)' : 'cubic-bezier(.4,0,.8,.3)',
        fill: 'both',
    });
    animation.id = open ? 'dialog-enter' : 'dialog-leave';
    try {
        await animation.finished;
    } catch {
        return;
    }
}
onMounted(() => {
    mounted.value = true;
});
const shouldOpen = () => mounted.value && props.modelValue;
watch(
    shouldOpen,
    async (open) => {
        const current = ++transitionId;
        await nextTick();
        if (!dialog.value || open !== shouldOpen() || current !== transitionId) return;
        if (open) {
            if (!dialog.value.open) {
                restoreTarget = document.activeElement;
                unlock = lockScroll();
                dialog.value.showModal();
            }
            phase.value = 'opening';
            (dialog.value.querySelector('[autofocus], input, select, textarea') || dialog.value.querySelector('button'))?.focus({
                preventScroll: true,
            });
            await animateDialog(true);
            if (current !== transitionId) return;
            animation?.cancel();
            phase.value = 'open';
        } else if (dialog.value.open) {
            phase.value = 'closing';
            await animateDialog(false);
            if (current !== transitionId || props.modelValue) return;
            dialog.value.close();
            animation?.cancel();
            phase.value = 'closed';
            finishClose();
        }
    },
    { immediate: true },
);
onBeforeUnmount(() => {
    ++transitionId;
    animation?.cancel();
    dialog.value?.close();
    finishClose();
});
</script>

<template>
    <Teleport v-if="mounted" to="body">
        <dialog
            ref="dialog"
            class="ui-dialog"
            :class="`ui-dialog--${placement}`"
            :data-state="phase"
            :aria-labelledby="titleId"
            @keydown="onKeydown"
            @cancel.prevent="close"
            @close="onNativeClose"
            @pointerdown="backdropDown = $event.target === dialog"
            @pointerup="
                if (backdropDown && $event.target === dialog) close();
                backdropDown = false;
            "
        >
            <div class="ui-dialog__panel" :class="panelClass">
                <button type="button" class="ui-dialog__close" aria-label="Закрыть" @click="close">
                    <UiIcon name="close" />
                </button>
                <div class="ui-dialog__heading" :class="{ 'sr-only': hideTitle }">
                    <h2 :id="titleId" class="ui-dialog__title">
                        {{ title }}
                    </h2>
                    <p v-if="description" class="ui-dialog__description">
                        {{ description }}
                    </p>
                </div>
                <slot />
                <div v-if="$slots.footer" class="ui-dialog__footer">
                    <slot name="footer" />
                </div>
            </div>
        </dialog>
    </Teleport>
</template>

<style scoped>
.ui-dialog__heading {
    display: flex;
    flex-direction: column;
    gap: 12px;
}
.ui-dialog__description {
    font-size: 18px;
    line-height: 26px;
    color: #252220;
}
.ui-dialog {
    width: min(600px, calc(100% - 32px));
    max-width: none;
    max-height: calc(100dvh - 32px);
    padding: 0;
    border: 0;
    margin: auto;
    background: #f6e9d3;
    color: #252220;
    overflow: auto;
    overscroll-behavior: contain;
}
.ui-dialog::backdrop {
    background: rgb(37 34 32 / 48%);
}
.ui-dialog__panel {
    position: relative;
    display: flex;
    flex-direction: column;
    gap: 24px;
    padding: 32px;
    min-width: 0;
}
.ui-dialog__title {
    font-family: var(--display);
    font-size: 32px;
    line-height: 1.08;
    text-align: left;
    text-transform: uppercase;
    padding-right: 32px;
    overflow-wrap: anywhere;
}
.ui-dialog__close {
    position: absolute;
    right: 0;
    top: 0;
    display: grid;
    place-items: center;
    width: 48px;
    height: 48px;
    padding: 12px;
    background: #e8d8ba;
    z-index: 1;
}
.ui-dialog__close svg {
    width: 24px;
    height: 24px;
}
.ui-dialog__close:hover {
    background: #dfcba7;
}
.ui-dialog__footer {
    display: flex;
    gap: 16px;
}
@media (max-width: 767px) {
    .ui-dialog {
        width: min(390px, 100%);
        max-height: calc(100dvh - 16px);
    }
    .ui-dialog__panel {
        padding: 24px;
    }
    .ui-dialog__title {
        font-size: 30px;
    }
}
.ui-dialog--right {
    width: min(520px, 100%);
    height: 100dvh;
    max-height: 100dvh;
    margin: 0 0 0 auto;
}
.ui-dialog--bottom {
    width: min(600px, 100%);
    max-height: calc(100dvh - 24px);
    margin: auto auto 0;
}
.ui-dialog--right .ui-dialog__panel {
    min-height: 100%;
}
@media (prefers-reduced-motion: no-preference) {
    .ui-dialog[data-state='opening']::backdrop {
        animation: dialog-backdrop-in 240ms ease-out both;
    }
    .ui-dialog[data-state='closing']::backdrop {
        animation: dialog-backdrop-out 180ms ease-in both;
    }
}
@keyframes dialog-backdrop-in {
    from {
        opacity: 0;
    }
    to {
        opacity: 1;
    }
}
@keyframes dialog-backdrop-out {
    from {
        opacity: 1;
    }
    to {
        opacity: 0;
    }
}
</style>
