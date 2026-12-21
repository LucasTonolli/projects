<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import { Button } from '@/components/ui/button';
import { DialogClose } from '@/components/ui/dialog';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { store } from '@/routes/ideas/discard';
import type { FlashToast } from '@/types/ui';

const { ideaId } = defineProps<{ ideaId: number }>();
const emit = defineEmits<{ discarded: [] }>();
const form = useForm({ discard_reason: '' });

function discard() {
    if (form.processing) {
        return;
    }

    form.submit(store(ideaId), {
        preserveScroll: true,
        onSuccess: (page) => {
            if (
                (page.flash?.toast as FlashToast | undefined)?.type !== 'error'
            ) {
                emit('discarded');
            }
        },
    });
}
</script>

<template>
    <form
        class="grid gap-4"
        novalidate
        :aria-busy="form.processing"
        @submit.prevent="discard"
    >
        <div class="grid gap-2">
            <Label for="discard-reason" class="text-body"
                >Motivo do descarte *</Label
            >
            <Input
                id="discard-reason"
                v-model="form.discard_reason"
                required
                :readonly="form.processing"
                :aria-invalid="Boolean(form.errors.discard_reason)"
                :aria-describedby="
                    form.errors.discard_reason
                        ? 'discard-reason-error'
                        : undefined
                "
                class="h-10 rounded-lg aria-invalid:border-danger dark:bg-background"
                @update:model-value="form.clearErrors('discard_reason')"
            />
            <p
                v-if="form.errors.discard_reason"
                id="discard-reason-error"
                class="text-meta text-danger"
                role="alert"
            >
                {{ form.errors.discard_reason }}
            </p>
        </div>
        <div class="flex flex-wrap justify-end gap-3 border-t pt-4">
            <DialogClose as-child>
                <Button type="button" variant="outline" class="h-10 rounded-lg"
                    >Cancelar</Button
                >
            </DialogClose>
            <Button
                type="submit"
                :disabled="form.processing"
                class="h-10 rounded-lg font-semibold hover:bg-primary-hover"
            >
                {{ form.processing ? 'Salvando…' : 'Descartar ideia' }}
            </Button>
        </div>
    </form>
</template>
