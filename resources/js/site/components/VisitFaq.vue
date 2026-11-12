<script setup>
import UiIcon from './UiIcon.vue';

defineProps({ questions: { type: Array, required: true } });
</script>

<template>
    <section v-if="questions.length" class="visit-faq" data-reveal="fade" aria-labelledby="faq-title">
        <h2 id="faq-title">ПЕРЕД ВИЗИТОМ</h2>
        <div class="visit-faq__list">
            <details v-for="(item, index) in questions" :key="item.question" class="faq-item" :open="index === 0">
                <summary>
                    {{ item.question
                    }}<span class="faq-item__toggle" aria-hidden="true"
                        ><UiIcon class="faq-item__plus" name="plus" /><UiIcon class="faq-item__minus" name="minus"
                    /></span>
                </summary>
                <div class="faq-item__answer">{{ item.answer }}</div>
            </details>
        </div>
    </section>
</template>
