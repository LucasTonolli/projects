import { useEventListener } from '@vueuse/core';
import { onMounted, ref } from 'vue';

export function useQuickCapture() {
    const isOpen = ref(false);
    const shortcut = ref('Ctrl K');
    let returnFocus: HTMLElement | null = null;

    onMounted(() => {
        if (/Mac|iPhone|iPad|iPod/i.test(navigator.platform)) {
            shortcut.value = '⌘ K';
        }
    });

    function openCapture() {
        if (isOpen.value) {
            return;
        }

        returnFocus =
            document.activeElement instanceof HTMLElement
                ? document.activeElement
                : null;
        isOpen.value = true;
    }

    function restoreFocus() {
        returnFocus?.focus();
        returnFocus = null;
    }

    useEventListener('keydown', (event) => {
        if (
            !(event.ctrlKey || event.metaKey) ||
            event.altKey ||
            event.shiftKey ||
            event.isComposing ||
            event.key.toLowerCase() !== 'k'
        ) {
            return;
        }

        event.preventDefault();

        if (!event.repeat) {
            openCapture();
        }
    });

    return { isOpen, shortcut, openCapture, restoreFocus };
}
