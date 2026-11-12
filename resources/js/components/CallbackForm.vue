<script setup lang="ts">
import { useForm, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = defineProps<{ title?: string }>();

const page = usePage();
const privacyUrl = computed(() => page.props.layout.site.privacyUrl);
const sent = computed(() => page.props.flash.contactRequestSent);

const form = useForm({
    name: '',
    phone: '',
    comment: '',
    source: page.url,
    consent: false,
    website: '',
});

const submit = () => {
    form.post('/contact-requests', {
        preserveScroll: true,
        onSuccess: () => {
            form.reset();
        },
    });
};
</script>

<template>
    <section class="rounded-card border-2 border-brand/20 p-6 sm:p-8">
        <h2 class="text-2xl font-extrabold">{{ props.title ?? 'Перезвоните мне' }}</h2>

        <p v-if="sent" class="mt-4 rounded-xl bg-surface p-4 font-semibold">
            Спасибо! Администратор перезвонит вам в рабочее время.
        </p>

        <form v-else class="mt-5 grid gap-4 sm:grid-cols-2" @submit.prevent="submit">
            <label class="flex flex-col gap-1">
                <span class="text-sm font-semibold">Имя</span>
                <input
                    v-model="form.name"
                    type="text"
                    autocomplete="given-name"
                    class="rounded-xl border border-black/15 px-4 py-2.5"
                />
                <span v-if="form.errors.name" class="text-sm text-brand-dark">{{ form.errors.name }}</span>
            </label>

            <label class="flex flex-col gap-1">
                <span class="text-sm font-semibold">Телефон</span>
                <input
                    v-model="form.phone"
                    type="tel"
                    autocomplete="tel"
                    placeholder="+7 900 000-00-00"
                    class="rounded-xl border border-black/15 px-4 py-2.5"
                />
                <span v-if="form.errors.phone" class="text-sm text-brand-dark">{{ form.errors.phone }}</span>
            </label>

            <label class="flex flex-col gap-1 sm:col-span-2">
                <span class="text-sm font-semibold">Комментарий</span>
                <textarea
                    v-model="form.comment"
                    rows="3"
                    placeholder="Например, хотим день рождения на 10 детей в субботу"
                    class="rounded-xl border border-black/15 px-4 py-2.5"
                />
            </label>

            <input
                v-model="form.website"
                type="text"
                name="website"
                tabindex="-1"
                autocomplete="off"
                class="hidden"
                aria-hidden="true"
            />

            <label class="flex items-start gap-2 text-sm sm:col-span-2">
                <input v-model="form.consent" type="checkbox" class="mt-1" />
                <span>
                    Согласен на обработку персональных данных<template v-if="privacyUrl">
                        в соответствии с
                        <a :href="privacyUrl" target="_blank" class="text-brand underline">политикой</a></template
                    >
                </span>
            </label>
            <span v-if="form.errors.consent" class="-mt-2 text-sm text-brand-dark sm:col-span-2">{{ form.errors.consent }}</span>

            <button type="submit" class="btn-primary sm:col-span-2 sm:justify-self-start" :disabled="form.processing">
                Жду звонка
            </button>
        </form>
    </section>
</template>
