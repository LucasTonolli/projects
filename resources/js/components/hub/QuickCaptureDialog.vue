<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import { X } from '@lucide/vue';
import { useTemplateRef, watch } from 'vue';
import { Button } from '@/components/ui/button';
import {
    Dialog,
    DialogClose,
    DialogContent,
    DialogDescription,
    DialogTitle,
} from '@/components/ui/dialog';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { store } from '@/routes/ideas';

const open = defineModel<boolean>('open', { required: true });
const emit = defineEmits<{ closed: [] }>();
const captureForm = useTemplateRef<HTMLFormElement>('captureForm');
const form = useForm({ title: '' });

watch(open, (isOpen) => {
    if (!isOpen) {
        form.resetAndClearErrors();
    }
});

function focusTitle(event: Event) {
    const input = captureForm.value?.querySelector('input');

    if (input) {
        event.preventDefault();
        input.focus();
    }
}

function saveIdea() {
    if (form.processing) {
        return;
    }

    form.submit(store(), {
        preserveScroll: true,
        onSuccess: () => {
            open.value = false;
        },
        onError: () => {
            captureForm.value?.querySelector('input')?.focus();
        },
    });
}

function preventDismissWhileSaving(event: Event) {
    if (form.processing) {
        event.preventDefault();
    }
}
</script>

<template>
    <Dialog v-model:open="open">
        <DialogContent
            :show-close-button="false"
            class="max-h-dvh overflow-y-auto border-input bg-card p-4 shadow-none max-md:inset-x-0 max-md:top-auto max-md:bottom-0 max-md:w-full max-md:max-w-none max-md:translate-none max-md:rounded-t-xl max-md:rounded-b-none md:rounded-xl md:p-6"
            @open-auto-focus="focusTitle"
            @close-auto-focus.prevent="emit('closed')"
            @escape-key-down="preventDismissWhileSaving"
            @interact-outside="preventDismissWhileSaving"
        >
            <div
                class="mx-auto h-1 w-8 rounded-sm bg-muted-foreground md:hidden"
                aria-hidden="true"
            />
            <div class="flex items-center justify-between gap-4">
                <DialogTitle class="text-page font-semibold">
                    Capturar ideia
                </DialogTitle>
                <DialogClose as-child>
                    <Button
                        type="button"
                        variant="outline"
                        size="icon-lg"
                        :disabled="form.processing"
                        class="rounded-lg text-secondary-text dark:bg-background dark:hover:bg-elevated"
                        aria-label="Fechar captura"
                    >
                        <X aria-hidden="true" />
                    </Button>
                </DialogClose>
            </div>
            <DialogDescription class="sr-only">
                Digite o título da ideia e pressione Enter para salvar.
            </DialogDescription>
            <form
                ref="captureForm"
                class="grid gap-4"
                novalidate
                :aria-busy="form.processing"
                @submit.prevent="saveIdea"
            >
                <div class="grid gap-2">
                    <Label for="quick-capture-title" class="text-body">
                        Título da ideia
                    </Label>
                    <Input
                        id="quick-capture-title"
                        v-model="form.title"
                        required
                        :readonly="form.processing"
                        name="title"
                        placeholder="Criar checklist de publicação"
                        class="h-10 rounded-lg text-body aria-invalid:border-danger md:text-body dark:bg-background"
                        :aria-invalid="Boolean(form.errors.title)"
                        :aria-describedby="
                            form.errors.title
                                ? 'quick-capture-error'
                                : undefined
                        "
                        @update:model-value="form.clearErrors('title')"
                    />
                    <p
                        v-if="form.errors.title"
                        id="quick-capture-error"
                        class="text-meta text-danger"
                        role="alert"
                    >
                        {{ form.errors.title }}
                    </p>
                </div>
                <div
                    class="flex items-center justify-between gap-4 md:border-t md:pt-3"
                >
                    <span
                        class="hidden text-meta text-muted-foreground md:inline"
                    >
                        Esc para fechar
                    </span>
                    <Button
                        type="submit"
                        :disabled="form.processing"
                        class="h-10 w-full rounded-lg px-8 text-body font-semibold hover:bg-primary-hover md:w-auto"
                    >
                        {{ form.processing ? 'Salvando…' : 'Salvar ideia' }}
                    </Button>
                </div>
            </form>
        </DialogContent>
    </Dialog>
</template>
