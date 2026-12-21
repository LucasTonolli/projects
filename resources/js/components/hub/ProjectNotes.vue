<script setup lang="ts">
import { Plus } from '@lucide/vue';
import { nextTick, ref } from 'vue';
import EmptyState from '@/components/hub/EmptyState.vue';
import ProjectNoteDialog from '@/components/hub/ProjectNoteDialog.vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import type { ProjectNote, ProjectsShowProps } from '@/types/pages/projects';

defineProps<
    Pick<ProjectsShowProps, 'notes' | 'tags'> & { projectId: number }
>();

const editing = ref<{ note: ProjectNote | null } | null>(null);
const dateFormat = new Intl.DateTimeFormat('pt-BR', { dateStyle: 'medium' });
let opener: HTMLElement | null = null;

function edit(note: ProjectNote | null, event: MouseEvent) {
    opener =
        event.currentTarget instanceof HTMLElement ? event.currentTarget : null;
    editing.value = { note };
}

function dismiss() {
    editing.value = null;
    void nextTick(() => opener?.focus());
}
</script>

<template>
    <section class="grid gap-4" aria-labelledby="project-notes-title">
        <div
            class="flex flex-wrap items-center justify-between gap-3 border-b pb-3"
        >
            <h2 id="project-notes-title" class="text-section font-semibold">
                Notas do projeto
            </h2>
            <Button
                type="button"
                variant="outline"
                class="h-10 rounded-lg shadow-none"
                @click="edit(null, $event)"
            >
                <Plus aria-hidden="true" />
                Nova nota
            </Button>
        </div>

        <article
            v-for="note in notes"
            :key="note.id"
            class="grid min-w-0 gap-3 border-b pb-6 last:border-b-0"
        >
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div class="grid min-w-0 gap-2">
                    <h3 class="text-page font-semibold wrap-break-word">
                        {{ note.title }}
                    </h3>
                    <p class="text-meta text-muted-foreground">
                        Atualizada em
                        <time :datetime="note.updatedAt">{{
                            dateFormat.format(new Date(note.updatedAt))
                        }}</time>
                    </p>
                </div>
                <Button
                    type="button"
                    variant="outline"
                    class="h-10 rounded-lg shadow-none"
                    @click="edit(note, $event)"
                    >Editar Markdown</Button
                >
            </div>
            <div
                class="project-markdown min-w-0 wrap-break-word text-secondary-text"
                v-html="note.contentHtml"
            />
            <ul
                v-if="note.tags.length"
                class="flex flex-wrap gap-2"
                aria-label="Tags da nota"
            >
                <li v-for="tag in note.tags" :key="tag.id">
                    <Badge
                        variant="secondary"
                        class="rounded-md bg-elevated text-info"
                        >{{ tag.name }}</Badge
                    >
                </li>
            </ul>
        </article>
        <EmptyState v-if="!notes.length" title="Nenhuma nota neste projeto" />
        <ProjectNoteDialog
            v-if="editing"
            :key="editing.note?.id ?? 'new'"
            :project-id="projectId"
            :note="editing.note"
            :tags="tags"
            @dismissed="dismiss"
        />
    </section>
</template>

<style scoped>
@reference '../../../css/app.css';

.project-markdown :deep(> * + *) {
    @apply mt-3;
}

.project-markdown :deep(:is(h1, h2, h3, h4, h5, h6)) {
    @apply text-component font-semibold text-foreground;
}

.project-markdown :deep(ul) {
    @apply list-disc pl-6;
}

.project-markdown :deep(ol) {
    @apply list-decimal pl-6;
}

.project-markdown :deep(a) {
    @apply text-primary underline;
}

.project-markdown :deep(blockquote) {
    @apply border-l-2 pl-3;
}

.project-markdown :deep(pre) {
    @apply overflow-x-auto rounded-lg bg-elevated p-3;
}

.project-markdown :deep(img) {
    @apply h-auto max-w-full;
}
</style>
