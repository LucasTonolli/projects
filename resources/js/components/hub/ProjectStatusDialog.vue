<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import { X } from '@lucide/vue';
import { computed } from 'vue';
import { Button } from '@/components/ui/button';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogTitle,
} from '@/components/ui/dialog';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { close, pause, resume } from '@/routes/projects';
import type { ProjectsShowProps } from '@/types/pages/projects';
import type { FlashToast } from '@/types/ui';

const { action, project, activeProject } = defineProps<
    Pick<ProjectsShowProps, 'project' | 'activeProject'> & {
        action: 'pause' | 'resume' | 'close';
    }
>();
const emit = defineEmits<{ dismissed: [] }>();
const titles = {
    pause: 'Pausar projeto',
    resume: 'Retomar projeto',
    close: 'Encerrar projeto',
};
const form = useForm({
    pause_reason: '',
    outcome: project.status === 'active' ? 'completed' : 'abandoned',
    learning: '',
});
const reasonRequired = computed(() => action === 'pause');
const requiresReasonField = computed(
    () =>
        reasonRequired.value || (action === 'resume' && activeProject !== null),
);
const errors = computed(() => Object.values(form.errors));

function dismiss() {
    if (!form.processing) {
        emit('dismissed');
    }
}

function submit() {
    if (form.processing) {
        return;
    }

    const route = { pause, resume, close }[action];
    form.transform((data) =>
        action === 'close'
            ? { outcome: data.outcome, learning: data.learning }
            : { pause_reason: data.pause_reason },
    ).submit(route(project.id), {
        preserveScroll: true,
        onSuccess: (page) => {
            if (
                (page.flash?.toast as FlashToast | undefined)?.type !== 'error'
            ) {
                emit('dismissed');
            }
        },
    });
}
</script>

<template>
    <Dialog :open="true" @update:open="!$event && dismiss()">
        <DialogContent
            :show-close-button="false"
            class="max-h-dvh overflow-y-auto rounded-xl border-input bg-card shadow-none sm:max-w-xl"
        >
            <div class="flex items-start justify-between gap-3">
                <div class="grid min-w-0 gap-2">
                    <DialogTitle class="text-page font-semibold">{{
                        titles[action]
                    }}</DialogTitle>
                    <DialogDescription
                        class="wrap-break-word text-secondary-text"
                        >{{ project.title }}</DialogDescription
                    >
                </div>
                <Button
                    type="button"
                    variant="outline"
                    size="icon-lg"
                    :disabled="form.processing"
                    class="rounded-lg shadow-none"
                    aria-label="Fechar"
                    @click="dismiss"
                >
                    <X aria-hidden="true" />
                </Button>
            </div>

            <form
                class="grid gap-4"
                novalidate
                :aria-busy="form.processing"
                @submit.prevent="submit"
            >
                <fieldset
                    v-if="action === 'close' && project.status === 'active'"
                    :disabled="form.processing"
                >
                    <legend class="mb-2 font-semibold">Desfecho</legend>
                    <div class="grid gap-2 sm:grid-cols-2">
                        <label
                            v-for="choice in [
                                { value: 'completed', label: 'Concluído' },
                                { value: 'abandoned', label: 'Abandonado' },
                            ]"
                            :key="choice.value"
                            class="flex min-h-10 cursor-pointer items-center gap-2 rounded-lg border border-input bg-background px-3 font-semibold has-checked:border-primary has-checked:bg-elevated"
                        >
                            <input
                                v-model="form.outcome"
                                type="radio"
                                name="outcome"
                                :value="choice.value"
                                class="size-4 accent-primary focus-visible:outline-ring"
                            />
                            {{ choice.label }}
                        </label>
                    </div>
                </fieldset>
                <p v-else-if="action === 'close'" class="text-secondary-text">
                    O projeto será arquivado como abandonado.
                </p>

                <div v-if="action === 'close'" class="grid gap-2">
                    <Label for="project-learning" class="text-body"
                        >O que você aprendeu? *</Label
                    >
                    <textarea
                        id="project-learning"
                        v-model="form.learning"
                        required
                        :readonly="form.processing"
                        :aria-invalid="Boolean(form.errors.learning)"
                        :aria-describedby="
                            form.errors.learning
                                ? 'project-status-errors'
                                : undefined
                        "
                        class="min-h-12 w-full rounded-lg border border-input bg-background p-3 text-body outline-none focus-visible:ring-2 focus-visible:ring-ring aria-invalid:border-danger"
                        @input="form.clearErrors('learning')"
                    />
                </div>

                <p
                    v-if="action === 'resume' && activeProject"
                    class="rounded-lg border bg-elevated p-3 text-secondary-text"
                >
                    Ao retomar, o projeto
                    <strong class="text-foreground">{{
                        activeProject.title
                    }}</strong>
                    poderá ser pausado para liberar a vaga.
                </p>
                <div v-if="requiresReasonField" class="grid gap-2">
                    <Label for="project-pause-reason" class="text-body"
                        >Motivo da pausa
                        {{ reasonRequired ? '*' : '(opcional)' }}</Label
                    >
                    <Input
                        id="project-pause-reason"
                        v-model="form.pause_reason"
                        :required="reasonRequired"
                        :readonly="form.processing"
                        :aria-invalid="Boolean(form.errors.pause_reason)"
                        :aria-describedby="
                            form.errors.pause_reason
                                ? 'project-status-errors'
                                : undefined
                        "
                        class="h-10 rounded-lg aria-invalid:border-danger dark:bg-background"
                        @update:model-value="form.clearErrors('pause_reason')"
                    />
                </div>

                <ul
                    v-if="errors.length"
                    id="project-status-errors"
                    class="text-meta text-danger"
                    role="alert"
                >
                    <li v-for="(message, index) in errors" :key="index">
                        {{ message }}
                    </li>
                </ul>
                <p
                    v-if="action === 'close'"
                    class="text-meta text-muted-foreground"
                >
                    O projeto sai do foco e vai para o Arquivo com o
                    aprendizado.
                </p>
                <div class="flex flex-wrap justify-end gap-2 border-t pt-4">
                    <Button
                        type="button"
                        variant="outline"
                        :disabled="form.processing"
                        class="h-10 rounded-lg shadow-none"
                        @click="dismiss"
                        >Cancelar</Button
                    >
                    <Button
                        type="submit"
                        :disabled="form.processing"
                        class="h-10 rounded-lg font-semibold hover:bg-primary-hover"
                    >
                        {{
                            form.processing
                                ? 'Salvando…'
                                : action === 'close'
                                  ? 'Arquivar projeto'
                                  : titles[action]
                        }}
                    </Button>
                </div>
            </form>
        </DialogContent>
    </Dialog>
</template>
