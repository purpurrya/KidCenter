import { usePage } from '@inertiajs/vue3';
import { ref } from 'vue';

const offer = ref(null);
const ticketPurchase = ref(null);

export function useTicketPurchase() {
    return ticketPurchase;
}

export function useBookingOffer() {
    return offer;
}

export function useBooking() {
    const page = usePage();

    return function book(item, kind = 'service', options = {}) {
        const url = item.bookingUrl ?? page.props.layout.site.bookingUrl;

        if (url) {
            window.open(url, '_blank', 'noopener');
            return;
        }

        offer.value = {
            kind,
            id: Number(String(item.id).replace(/\D/g, '')),
            type: kind === 'ticket' ? 'ticket' : item.type,
            title: item.title,
            price: item.price,
            priceUnit: item.priceUnit ?? item.unit ?? null,
            details: kind === 'ticket' ? item.days : (item.facts ?? []).map((fact) => fact.text).join(' · '),
            included: item.included ?? [],
            childIds: options.childIds ?? [],
        };
    };
}
