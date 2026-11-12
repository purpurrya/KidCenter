import { onBeforeUnmount, onMounted, toValue, watch } from 'vue';
import { createElasticStarController } from '../motion/elasticStars';

let sharedController = null;

export function useElasticStar(elementRef, enabled = true) {
    let stop;
    onMounted(() => {
        stop = watch(
            [elementRef, () => toValue(enabled)],
            ([element, active], _, onCleanup) => {
                if (!element || !active) return;
                sharedController ??= createElasticStarController();
                const controller = sharedController;
                const unregister = controller.register(element);
                onCleanup(() => {
                    unregister();
                    if (!controller.size) {
                        controller.destroy();
                        if (sharedController === controller) sharedController = null;
                    }
                });
            },
            { immediate: true, flush: 'post' },
        );
    });
    onBeforeUnmount(() => stop?.());
}
