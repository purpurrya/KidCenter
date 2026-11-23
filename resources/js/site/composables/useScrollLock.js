let locks = 0;
let previous = '';
export function lockScroll() {
    if (locks++ === 0) {
        previous = document.body.style.overflow;
        document.body.style.overflow = 'hidden';
    }
    let active = true;
    return () => {
        if (!active) return;
        active = false;
        if (--locks === 0) document.body.style.overflow = previous;
    };
}
