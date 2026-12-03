<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { computed, onBeforeUnmount, onMounted, ref } from 'vue';
import SeoHead from '@/components/SeoHead.vue';
import UiIcon from '@/site/components/UiIcon.vue';
import type { Seo } from '@/types';

const props = defineProps<{
    seo: Seo;
    order: {
        number: number;
        title: string;
        quantity: number;
        amount: string;
        email: string;
        status: 'pending' | 'paid' | 'cancelled' | 'refunded';
        ticketUrl: string | null;
        canPay: boolean;
    };
    errors?: { payment?: string };
}>();

const paying = ref(false);

function pay() {
    router.post(
        `${window.location.pathname}/pay`,
        {},
        {
            preserveScroll: true,
            onStart: () => {
                paying.value = true;
            },
            onFinish: () => {
                paying.value = false;
            },
        },
    );
}

const heading = computed(
    () =>
        ({
            paid: 'Билеты оплачены',
            pending: props.order.canPay ? 'Оплата заказа' : 'Ждём подтверждения оплаты',
            cancelled: 'Заказ отменён',
            refunded: 'Деньги возвращены',
        })[props.order.status],
);

let timer: number | undefined;
let attempts = 0;

onMounted(() => {
    if (props.order.status !== 'pending' || props.order.canPay) return;
    timer = window.setInterval(() => {
        attempts += 1;
        if (props.order.status !== 'pending' || attempts > 20) {
            window.clearInterval(timer);
            return;
        }
        router.reload({ only: ['order'] });
    }, 3000);
});

onBeforeUnmount(() => {
    window.clearInterval(timer);
});
</script>

<template>
    <SeoHead :seo="seo" />
    <Head><meta head-key="robots" name="robots" content="noindex, nofollow" /></Head>
    <section class="ticket-order container">
        <div class="ticket-order__card" :class="'ticket-order__card--' + order.status">
            <div class="ticket-order__icon" aria-hidden="true">
                <UiIcon :name="order.status === 'paid' ? 'check' : order.status === 'pending' ? 'timerFill' : 'close'" />
            </div>
            <h1>{{ heading }}</h1>
            <p v-if="order.status === 'paid'">
                Заказ № {{ order.number }}: {{ order.title }} × {{ order.quantity }} на {{ order.amount }}. QR-код отправили на
                {{ order.email }}, его можно показать на входе с телефона.
            </p>
            <template v-else-if="order.canPay">
                <p>Заказ № {{ order.number }}: {{ order.title }} × {{ order.quantity }}. Билеты придут на {{ order.email }}.</p>
                <p class="ticket-order__total">
                    <span>К оплате</span><strong>{{ order.amount }}</strong>
                </p>
                <p class="ticket-order__note">Тестовый режим: деньги не списываются.</p>
                <p v-if="errors?.payment" class="ticket-order__error" role="alert">{{ errors.payment }}</p>
            </template>
            <p v-else-if="order.status === 'pending'">
                Заказ № {{ order.number }} на {{ order.amount }}. Страница обновится сама, как только оплата пройдёт.
            </p>
            <p v-else>Заказ № {{ order.number }} не оплачен. Можно оформить его заново.</p>
            <div class="ticket-order__actions">
                <button
                    v-if="order.canPay"
                    type="button"
                    class="ticket-order__button ticket-order__button--primary"
                    :disabled="paying"
                    @click="pay"
                >
                    {{ paying ? 'Оплачиваем…' : `Оплатить ${order.amount}` }}
                </button>
                <a
                    v-if="order.ticketUrl"
                    class="ticket-order__button ticket-order__button--primary"
                    :href="order.ticketUrl"
                    target="_blank"
                    rel="noopener"
                >
                    Скачать билеты
                </a>
                <Link class="ticket-order__button" href="/tickets-and-services">
                    {{ order.status === 'paid' ? 'К билетам и услугам' : order.canPay ? 'Отмена' : 'Вернуться к билетам' }}
                </Link>
            </div>
        </div>
    </section>
</template>

<style scoped>
.ticket-order {
    display: flex;
    justify-content: center;
    padding-block: 64px 96px;
}
.ticket-order__card {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 20px;
    width: min(640px, 100%);
    padding: 48px 32px;
    background: var(--cream);
    text-align: center;
}
.ticket-order__icon {
    display: grid;
    place-items: center;
    width: 96px;
    height: 96px;
    background: #35a85b;
    color: #fff;
}
.ticket-order__card--pending .ticket-order__icon {
    background: var(--gold);
}
.ticket-order__card--cancelled .ticket-order__icon,
.ticket-order__card--refunded .ticket-order__icon {
    background: var(--muted);
}
.ticket-order__icon :deep(svg) {
    width: 56px;
    height: 56px;
}
.ticket-order h1 {
    font-family: var(--display);
    font-size: 48px;
    line-height: 1.05;
    text-transform: uppercase;
}
.ticket-order p {
    font-size: 18px;
    line-height: 1.5;
}
.ticket-order__actions {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 16px;
    width: 100%;
}
.ticket-order__button {
    flex: 1 1 220px;
    min-height: 52px;
    padding: 14px 16px;
    background: var(--sand);
    font-family: var(--display);
    font-size: 24px;
    line-height: 1.1;
    text-transform: uppercase;
}
.ticket-order__total {
    display: flex;
    align-items: baseline;
    justify-content: center;
    gap: 16px;
}
.ticket-order__total strong {
    font-family: var(--display);
    font-size: 44px;
    line-height: 1.1;
}
.ticket-order__note {
    margin-top: -12px;
    color: var(--muted);
    font-size: 14px;
}
.ticket-order__error {
    color: var(--red);
}
.ticket-order__button:disabled {
    opacity: 0.7;
}
.ticket-order__button--primary {
    background: var(--red);
    color: var(--cream);
}
@media (max-width: 767px) {
    .ticket-order {
        padding-block: 32px 64px;
    }
    .ticket-order__card {
        padding: 32px 20px;
    }
    .ticket-order h1 {
        font-size: 36px;
    }
}
</style>
