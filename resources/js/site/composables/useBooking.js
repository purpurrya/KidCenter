import { router, usePage } from '@inertiajs/vue3';

export function useBooking() {
    const page = usePage();

    return function book(item) {
        const url = item.bookingUrl ?? page.props.layout.site.bookingUrl;

        if (url) {
            window.open(url, '_blank', 'noopener');
        } else {
            router.visit('/contacts/');
        }
    };
}
