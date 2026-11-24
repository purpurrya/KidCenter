import { onBeforeUnmount, onMounted, ref, toValue, watch, type MaybeRefOrGetter } from 'vue';

// Зазор между нижней кромкой липкой панели категорий и линией активации секции.
// Повторяет зазор в scroll-margin-top секций каталога (--cafe-category-gap в cafe.css),
// поэтому клик по чипу оставляет активной именно ту секцию, к которой проскроллили.
// Он меньше отступа под панелью, иначе в начале страницы активной стала бы первая секция.
const ACTIVATION_GAP = 16;
// Допуск на субпиксельное округление: секция, вставшая ровно по линии активации, уже активна.
const ACTIVATION_EPSILON = 1;
// Погрешность определения «докрутили до конца страницы».
const BOTTOM_EPSILON = 2;
// Поля, в пределах которых активный чип считается видимым в панели.
const CHIP_MARGIN = 8;

export interface CatalogueScrollSpyOptions {
    /** ref на <nav> с чипами категорий: его нижняя кромка задаёт линию активации. */
    nav: MaybeRefOrGetter<HTMLElement | null | undefined>;
    /** id секций в порядке вывода. */
    sectionIds: MaybeRefOrGetter<string[] | null | undefined>;
}

/**
 * Активная секция каталога при ручной прокрутке.
 * Возвращает ref с DOM id видимой секции или null, пока страница не дошла до первой.
 * Активный чип сам доводится до видимой части горизонтальной панели.
 */
export function useCatalogueScrollSpy({ nav, sectionIds }: CatalogueScrollSpyOptions) {
    const activeId = ref<string | null>(null);

    let frame = 0;
    let stopWatch = () => {};

    function sections(): { id: string; element: HTMLElement }[] {
        const found: { id: string; element: HTMLElement }[] = [];

        for (const id of toValue(sectionIds) ?? []) {
            const element = id ? document.getElementById(id) : null;
            if (element) found.push({ id, element });
        }

        return found;
    }

    function activationLine(): number {
        const panel = toValue(nav);

        if (panel) return panel.getBoundingClientRect().bottom + ACTIVATION_GAP;

        const stickyHeader = parseFloat(getComputedStyle(document.documentElement).getPropertyValue('--compact-header-h'));

        return (stickyHeader || 0) + ACTIVATION_GAP;
    }

    function scrollBehavior(): ScrollBehavior {
        return window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth';
    }

    function revealChip(id: string | null) {
        const panel = toValue(nav);
        if (!panel) return;

        const max = panel.scrollWidth - panel.clientWidth;
        if (max <= 0) return;

        // До первой секции актуален первый чип, то есть начало панели.
        if (!id) {
            if (panel.scrollLeft > 0) panel.scrollTo({ left: 0, behavior: scrollBehavior() });
            return;
        }

        const link = [...panel.querySelectorAll<HTMLAnchorElement>('a[href]')].find(
            (candidate) => candidate.getAttribute('href') === `#${id}`,
        );
        if (!link) return;

        const panelRect = panel.getBoundingClientRect();
        const linkRect = link.getBoundingClientRect();

        if (linkRect.left >= panelRect.left + CHIP_MARGIN && linkRect.right <= panelRect.right - CHIP_MARGIN) return;

        const centered = panel.scrollLeft + (linkRect.left - panelRect.left) - (panel.clientWidth - linkRect.width) / 2;

        panel.scrollTo({ left: Math.min(Math.max(centered, 0), max), behavior: scrollBehavior() });
    }

    function setActive(id: string | null) {
        if (activeId.value === id) return;

        activeId.value = id;
        revealChip(id);
    }

    function measure() {
        frame = 0;
        const list = sections();

        if (!list.length) {
            setActive(null);
            return;
        }

        const line = activationLine();
        let next: string | null = null;

        for (const section of list) {
            if (section.element.getBoundingClientRect().top <= line + ACTIVATION_EPSILON) next = section.id;
        }

        // Короткая последняя секция не доходит до линии активации: у конца страницы она активна.
        const scrollable = document.documentElement.scrollHeight - window.innerHeight > BOTTOM_EPSILON;
        if (scrollable && window.scrollY + window.innerHeight >= document.documentElement.scrollHeight - BOTTOM_EPSILON) {
            next = list[list.length - 1].id;
        }

        setActive(next);
    }

    function schedule() {
        if (!frame) frame = requestAnimationFrame(measure);
    }

    function listen() {
        window.addEventListener('scroll', schedule, { passive: true });
        window.addEventListener('resize', schedule);
        window.addEventListener('load', schedule);
        document.fonts.ready.then(schedule).catch(() => {});
    }

    function unlisten() {
        window.removeEventListener('scroll', schedule);
        window.removeEventListener('resize', schedule);
        window.removeEventListener('load', schedule);
    }

    onMounted(() => {
        listen();
        stopWatch = watch([() => toValue(nav), () => toValue(sectionIds)], schedule, { flush: 'post' });
        schedule();
    });

    onBeforeUnmount(() => {
        unlisten();
        stopWatch();
        if (frame) cancelAnimationFrame(frame);
        frame = 0;
    });

    return { activeId };
}
