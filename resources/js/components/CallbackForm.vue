<script setup lang="ts">
import { useForm, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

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
    <section class="callback container" aria-labelledby="callback-title" data-reveal="fade">
        <h2 id="callback-title">Перезвоните <span>мне</span></h2>

        <p v-if="sent" class="callback__done">Спасибо! Администратор перезвонит вам в рабочее время.</p>

        <form v-else class="callback__form" @submit.prevent="submit">
            <label class="callback__field">
                <span>Имя</span>
                <input
                    v-model="form.name"
                    class="ui-input"
                    type="text"
                    autocomplete="given-name"
                    :aria-invalid="!!form.errors.name"
                />
                <small v-if="form.errors.name">{{ form.errors.name }}</small>
            </label>

            <label class="callback__field">
                <span>Телефон</span>
                <input
                    v-model="form.phone"
                    class="ui-input"
                    type="tel"
                    autocomplete="tel"
                    placeholder="+7 900 000-00-00"
                    :aria-invalid="!!form.errors.phone"
                />
                <small v-if="form.errors.phone">{{ form.errors.phone }}</small>
            </label>

            <label class="callback__field callback__field--wide">
                <span>Комментарий</span>
                <textarea
                    v-model="form.comment"
                    class="ui-input"
                    rows="3"
                    placeholder="Например, день рождения на 10 детей в субботу"
                />
            </label>

            <input
                v-model="form.website"
                type="text"
                name="website"
                tabindex="-1"
                autocomplete="off"
                class="sr-only"
                aria-hidden="true"
            />

            <label class="callback__consent callback__field--wide">
                <input v-model="form.consent" type="checkbox" />
                <span
                    >Согласен на обработку персональных данных<template v-if="privacyUrl">
                        в соответствии с <a :href="privacyUrl" target="_blank">политикой</a></template
                    ></span
                >
            </label>
            <small v-if="form.errors.consent" class="callback__error callback__field--wide">{{ form.errors.consent }}</small>

            <button type="submit" class="button callback__submit" :disabled="form.processing">Жду звонка</button>
        </form>
    </section>
</template>

<style scoped>
.callback {
    display: grid;
    gap: 32px;
    padding-block: 64px 96px;
}
.callback h2 {
    text-align: left;
    font-size: clamp(40px, 5vw, 72px);
    text-transform: uppercase;
}
.callback h2 span {
    color: var(--red);
}
.callback__form {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 20px 24px;
    max-width: 880px;
}
.callback__field {
    display: grid;
    gap: 8px;
}
.callback__field > span {
    font-size: 14px;
}
.callback__field small,
.callback__error {
    color: var(--red);
    font-size: 14px;
}
.callback__field--wide {
    grid-column: 1 / -1;
}
.callback textarea {
    height: auto;
    min-height: 112px;
    resize: vertical;
}
.callback__consent {
    display: flex;
    gap: 12px;
    align-items: flex-start;
    font-size: 14px;
}
.callback__consent input {
    width: 20px;
    height: 20px;
    margin: 0;
    accent-color: var(--red);
}
.callback__consent a {
    text-decoration: underline;
}
.callback__submit {
    justify-self: start;
}
.callback__done {
    max-width: 880px;
    padding: 24px;
    background: var(--cream);
    font-size: 18px;
}
@media (max-width: 767px) {
    .callback {
        padding-block: 32px 64px;
    }
    .callback__form {
        grid-template-columns: minmax(0, 1fr);
    }
}
</style>
