<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { store } from '@/routes/ideas/promotion';
import type { PromotionMode } from '@/types/hub';
import type { IdeasPromoteProps } from '@/types/pages/ideas';
import type { FlashToast } from '@/types/ui';

const { idea, activeProject, returnTo } = defineProps<
    IdeasPromoteProps & {
        returnTo?: 'review';
    }
>();
const emit = defineEmits<{ promoted: [] }>();

const form = useForm({
    goal: '',
    done_criteria: '',
    first_task: '',
    client_name: '',
    mode: 'activate' as PromotionMode,
    return_to: returnTo,
});

const fields = [
    { name: 'goal', label: 'Objetivo', required: true },
    { name: 'done_criteria', label: 'Critério de pronto', required: true },
    { name: 'first_task', label: 'Primeira tarefa', required: true },
    { name: 'client_name', label: 'Cliente (opcional)', required: false },
] as const;

function promote(event: SubmitEvent) {
    if (form.processing) {
        return;
    }

    const swap =
        event.submitter instanceof HTMLButtonElement &&
        event.submitter.value === 'pause_current';

    form.mode = activeProject
        ? swap
            ? 'pause_current'
            : 'create_paused'
        : 'activate';
    form.submit(store(idea.id), {
        preserveScroll: true,
        onSuccess: (page) => {
            if (
                (page.flash?.toast as FlashToast | undefined)?.type !== 'error'
            ) {
                emit('promoted');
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
        @submit.prevent="promote"
    >
        <div v-for="field in fields" :key="field.name" class="grid gap-2">
            <Label :for="`promote-${field.name}`" class="text-body">
                {{ field.label }}{{ field.required ? ' *' : '' }}
            </Label>
            <Input
                :id="`promote-${field.name}`"
                v-model="form[field.name]"
                :name="field.name"
                :required="field.required"
                :readonly="form.processing"
                :aria-invalid="Boolean(form.errors[field.name])"
                :aria-describedby="
                    form.errors[field.name]
                        ? `promote-${field.name}-error`
                        : undefined
                "
                class="h-10 rounded-lg aria-invalid:border-danger dark:bg-background"
                @update:model-value="form.clearErrors(field.name)"
            />
            <p
                v-if="form.errors[field.name]"
                :id="`promote-${field.name}-error`"
                class="text-meta text-danger"
                role="alert"
            >
                {{ form.errors[field.name] }}
            </p>
        </div>

        <div
            v-if="activeProject"
            class="grid gap-2 rounded-xl border bg-elevated p-4"
        >
            <p class="text-component font-semibold">
                Já existe um projeto ativo
            </p>
            <p class="wrap-break-word text-secondary-text">
                {{ activeProject.title }}
            </p>
            <p class="text-meta text-muted-foreground">
                Criar como pausado mantém o projeto atual ativo.
            </p>
        </div>

        <p v-if="form.errors.mode" class="text-meta text-danger" role="alert">
            {{ form.errors.mode }}
        </p>

        <div
            class="flex flex-col gap-3 border-t pt-4 md:flex-row md:flex-wrap md:justify-end"
        >
            <Button
                type="submit"
                :disabled="form.processing"
                class="h-10 rounded-lg font-semibold hover:bg-primary-hover"
            >
                {{
                    form.processing
                        ? 'Salvando…'
                        : activeProject
                          ? 'Criar como pausado'
                          : 'Promover a projeto'
                }}
            </Button>
            <Button
                v-if="activeProject"
                type="submit"
                value="pause_current"
                variant="outline"
                :disabled="form.processing"
                class="h-10 rounded-lg font-semibold shadow-none dark:bg-background dark:hover:bg-elevated"
            >
                Pausar o atual e ativar este
            </Button>
        </div>
    </form>
</template>
