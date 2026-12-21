<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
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
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
import { update } from '@/routes/notes';
import { store } from '@/routes/projects/notes';
import type { NoteType, Tag } from '@/types/hub';
import type { ProjectNote } from '@/types/pages/projects';
import type { FlashToast } from '@/types/ui';

const { projectId, note, tags } = defineProps<{
    projectId: number;
    note: ProjectNote | null;
    tags: Tag[];
}>();
const emit = defineEmits<{ dismissed: [] }>();

const types: Record<NoteType, string> = {
    decision: 'Decisão',
    spec: 'Especificação',
    reference: 'Referência',
    journal: 'Diário',
};
const form = useForm({
    title: note?.title ?? '',
    content: note?.content ?? '',
    type: note?.type ?? 'decision',
    tag_ids: note?.tags.map((tag) => tag.id) ?? [],
});
const tagErrors = computed(() =>
    Object.entries(form.errors)
        .filter(
            ([field]) => field === 'tag_ids' || field.startsWith('tag_ids.'),
        )
        .map(([, message]) => message),
);

function dismiss() {
    if (!form.processing) {
        emit('dismissed');
    }
}

function submit() {
    if (form.processing) {
        return;
    }

    form.submit(note ? update(note.id) : store(projectId), {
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
            <div class="grid gap-2">
                <DialogTitle class="text-page font-semibold">{{
                    note ? 'Editar Markdown' : 'Nova nota'
                }}</DialogTitle>
                <DialogDescription
                    >Escreva o conteúdo da nota em Markdown.</DialogDescription
                >
            </div>
            <form
                class="grid gap-4"
                novalidate
                :aria-busy="form.processing"
                @submit.prevent="submit"
            >
                <div class="grid gap-2">
                    <Label for="project-note-title">Título *</Label>
                    <Input
                        id="project-note-title"
                        v-model="form.title"
                        required
                        :readonly="form.processing"
                        :aria-invalid="Boolean(form.errors.title)"
                        :aria-describedby="
                            form.errors.title
                                ? 'project-note-title-error'
                                : undefined
                        "
                        class="h-10 rounded-lg aria-invalid:border-danger dark:bg-background"
                        @update:model-value="form.clearErrors('title')"
                    />
                    <p
                        v-if="form.errors.title"
                        id="project-note-title-error"
                        class="text-meta text-danger"
                        role="alert"
                    >
                        {{ form.errors.title }}
                    </p>
                </div>
                <div class="grid gap-2">
                    <Label for="project-note-type">Tipo *</Label>
                    <Select
                        v-model="form.type"
                        :disabled="form.processing"
                        @update:model-value="form.clearErrors('type')"
                    >
                        <SelectTrigger
                            id="project-note-type"
                            :aria-invalid="Boolean(form.errors.type)"
                            :aria-describedby="
                                form.errors.type
                                    ? 'project-note-type-error'
                                    : undefined
                            "
                            class="w-full rounded-lg aria-invalid:border-danger data-[size=default]:h-10"
                        >
                            <SelectValue />
                        </SelectTrigger>
                        <SelectContent>
                            <SelectItem
                                v-for="(label, type) in types"
                                :key="type"
                                :value="type"
                                >{{ label }}</SelectItem
                            >
                        </SelectContent>
                    </Select>
                    <p
                        v-if="form.errors.type"
                        id="project-note-type-error"
                        class="text-meta text-danger"
                        role="alert"
                    >
                        {{ form.errors.type }}
                    </p>
                </div>
                <div class="grid gap-2">
                    <Label for="project-note-content"
                        >Conteúdo em Markdown *</Label
                    >
                    <textarea
                        id="project-note-content"
                        v-model="form.content"
                        required
                        rows="6"
                        :readonly="form.processing"
                        :aria-invalid="Boolean(form.errors.content)"
                        :aria-describedby="
                            form.errors.content
                                ? 'project-note-content-error'
                                : undefined
                        "
                        class="w-full rounded-lg border border-input bg-background p-3 font-mono text-body outline-none focus-visible:ring-2 focus-visible:ring-ring aria-invalid:border-danger"
                        @input="form.clearErrors('content')"
                    />
                    <p
                        v-if="form.errors.content"
                        id="project-note-content-error"
                        class="text-meta text-danger"
                        role="alert"
                    >
                        {{ form.errors.content }}
                    </p>
                </div>
                <fieldset
                    v-if="tags.length"
                    :disabled="form.processing"
                    :aria-describedby="
                        tagErrors.length ? 'project-note-tags-error' : undefined
                    "
                >
                    <legend class="mb-2 font-semibold">Tags</legend>
                    <div class="flex flex-wrap gap-2">
                        <label
                            v-for="tag in tags"
                            :key="tag.id"
                            class="flex min-h-10 items-center gap-2 rounded-md border bg-elevated px-3"
                        >
                            <input
                                v-model="form.tag_ids"
                                type="checkbox"
                                :value="tag.id"
                                class="size-4 accent-primary focus-visible:outline-ring"
                            />
                            {{ tag.name }}
                        </label>
                    </div>
                    <ul
                        v-if="tagErrors.length"
                        id="project-note-tags-error"
                        class="mt-2 text-meta text-danger"
                        role="alert"
                    >
                        <li v-for="(message, index) in tagErrors" :key="index">
                            {{ message }}
                        </li>
                    </ul>
                </fieldset>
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
                        class="h-10 rounded-lg hover:bg-primary-hover"
                        >{{
                            form.processing ? 'Salvando…' : 'Salvar nota'
                        }}</Button
                    >
                </div>
            </form>
        </DialogContent>
    </Dialog>
</template>
