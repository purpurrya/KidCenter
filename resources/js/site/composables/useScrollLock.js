let locks = 0;
let previous;
export function lockScroll() {
    if (locks++ === 0) {
        previous = {
            root: document.documentElement.style.overflow,
            body: document.body.style.overflow,
        };
        document.documentElement.style.overflow = 'hidden';
        document.body.style.overflow = 'hidden';
    }
    let active = true;
    return () => {
        if (!active) return;
        active = false;
        if (--locks === 0) {
            document.documentElement.style.overflow = previous.root;
            document.body.style.overflow = previous.body;
        }
    };
}
