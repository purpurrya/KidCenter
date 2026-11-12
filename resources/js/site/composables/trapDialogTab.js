export function trapDialogTab(root, event) {
    if (event.key !== 'Tab' || !root) return;
    const controls = [
        ...root.querySelectorAll(
            'a[href], button:not([disabled]), input:not([disabled]):not([type="hidden"]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])',
        ),
    ].filter((element) => element.getClientRects().length && !element.closest('[inert]'));
    event.preventDefault();
    if (!controls.length) {
        root.focus();
        return;
    }
    const index = controls.indexOf(document.activeElement);
    const next = event.shiftKey ? (index <= 0 ? controls.length - 1 : index - 1) : (index + 1) % controls.length;
    controls[next].focus();
}
