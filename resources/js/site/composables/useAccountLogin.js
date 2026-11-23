import { router, usePage } from '@inertiajs/vue3';
import { ref } from 'vue';

const loginOpen = ref(false);

export function useAccountLogin() {
    const page = usePage();

    function openAccount() {
        if (page.props.customer) {
            router.visit('/account/');
        } else {
            loginOpen.value = true;
        }
    }

    return { loginOpen, openAccount };
}
