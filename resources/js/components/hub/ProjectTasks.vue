<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import { ChevronDown, GripVertical, Plus } from '@lucide/vue';
import { computed, nextTick, ref, useTemplateRef } from 'vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Checkbox } from '@/components/ui/checkbox';
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuItem,
    DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { order, store } from '@/routes/projects/tasks';
import { complete, reopen } from '@/routes/tasks';
import type { ProjectsShowProps } from '@/types/pages/projects';
import type { FlashToast } from '@/types/ui';

const { projectId, editable, openTasks, doneTasks, progress } = defineProps<
    Pick<ProjectsShowProps, 'openTasks' | 'doneTasks' | 'progress'> & {
        projectId: number;
        editable: boolean;
    }
>();

const addForm = useForm({ title: '' });
const taskForm = useForm({});
const orderForm = useForm({ task_ids: [] as number[] });
const adding = ref(false);
const addTaskForm = useTemplateRef<HTMLFormElement>('addTaskForm');
const addTaskButton = useTemplateRef<typeof Button>('addTaskButton');
const draggedId = ref<number | null>(null);
const dropTarget = ref<number | null>(null);
const busy = computed(
    () => addForm.processing || taskForm.processing || orderForm.processing,
);
const taskErrors = computed(() => [
    ...Object.values(taskForm.errors),
    ...Object.values(orderForm.errors),
]);

function toggleAdd(visible: boolean) {
    adding.value = visible;
    void nextTick(() => {
        if (visible) {
            addTaskForm.value?.querySelector('input')?.focus();
        } else {
            (
                addTaskButton.value?.$el as HTMLButtonElement | undefined
            )?.focus();
        }
    });
}

function addTask() {
    if (!editable || busy.value) {
        return;
    }

    addForm.submit(store(projectId), {
        preserveScroll: true,
        onSuccess: (page) => {
            if (
                (page.flash?.toast as FlashToast | undefined)?.type === 'error'
            ) {
                return;
            }
            addForm.resetAndClearErrors();
            toggleAdd(false);
        },
    });
}

function toggleTask(taskId: number, done: boolean) {
    if (editable && !busy.value) {
        orderForm.clearErrors();
        taskForm.submit(done ? reopen(taskId) : complete(taskId), {
            preserveScroll: true,
        });
    }
}

function moveTask(taskId: number, position: number) {
    const current = openTasks.findIndex((task) => task.id === taskId);
    if (
        !editable ||
        busy.value ||
        current < 0 ||
        position < 0 ||
        position >= openTasks.length ||
        current === position
    ) {
        return;
    }

    const taskIds = openTasks.map((task) => task.id);
    taskIds.splice(current, 1);
    taskIds.splice(position, 0, taskId);
    taskForm.clearErrors();
    orderForm.task_ids = taskIds;
    orderForm.submit(order(projectId), { preserveScroll: true });
}

function startDrag(event: DragEvent, taskId: number) {
    if (busy.value || !event.dataTransfer) {
        event.preventDefault();
        return;
    }

    event.dataTransfer.effectAllowed = 'move';
    event.dataTransfer.setData('text/plain', String(taskId));
    draggedId.value = taskId;
}

function acceptDrag(event: DragEvent, taskId: number) {
    if (draggedId.value !== null && !busy.value) {
        event.preventDefault();
        dropTarget.value = taskId;
    }
}

function endDrag() {
    draggedId.value = null;
    dropTarget.value = null;
}

function dropTask(event: DragEvent, position: number) {
    if (draggedId.value === null) {
        return;
    }

    event.preventDefault();
    moveTask(draggedId.value, position);
    endDrag();
}
</script>

<template>
    <section class="grid gap-3">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <p class="text-secondary-text" aria-live="polite">
                {{ progress.done }} de {{ progress.total }}
                {{
                    progress.total === 1
                        ? 'tarefa concluída'
                        : 'tarefas concluídas'
                }}
            </p>
            <Button
                v-if="editable && !adding"
                ref="addTaskButton"
                type="button"
                variant="outline"
                class="h-10 rounded-lg shadow-none"
                :disabled="busy"
                @click="toggleAdd(true)"
            >
                <Plus aria-hidden="true" />
                <span class="md:hidden">Adicionar</span>
                <span class="hidden md:inline">Adicionar tarefa</span>
            </Button>
        </div>

        <form
            v-if="editable && adding"
            ref="addTaskForm"
            class="grid gap-2 rounded-xl border bg-card p-4"
            novalidate
            @submit.prevent="addTask"
        >
            <Label for="project-task-title">Título da tarefa</Label>
            <Input
                id="project-task-title"
                v-model="addForm.title"
                required
                :readonly="addForm.processing"
                :aria-invalid="Boolean(addForm.errors.title)"
                :aria-describedby="
                    addForm.errors.title ? 'project-task-error' : undefined
                "
                class="h-10 rounded-lg aria-invalid:border-danger"
                @update:model-value="addForm.clearErrors('title')"
            />
            <p
                v-if="addForm.errors.title"
                id="project-task-error"
                class="text-meta text-danger"
                role="alert"
            >
                {{ addForm.errors.title }}
            </p>
            <div class="flex flex-wrap justify-end gap-2">
                <Button
                    type="button"
                    variant="ghost"
                    class="h-10"
                    :disabled="addForm.processing"
                    @click="toggleAdd(false)"
                    >Cancelar</Button
                >
                <Button
                    type="submit"
                    class="h-10 rounded-lg hover:bg-primary-hover"
                    :disabled="busy"
                    >{{
                        addForm.processing ? 'Salvando…' : 'Adicionar tarefa'
                    }}</Button
                >
            </div>
        </form>

        <ul v-if="taskErrors.length" class="text-meta text-danger" role="alert">
            <li v-for="(message, index) in taskErrors" :key="index">
                {{ message }}
            </li>
        </ul>

        <ol
            v-if="openTasks.length"
            class="grid"
            aria-label="Tarefas abertas"
            :aria-busy="busy"
        >
            <li
                v-for="(task, position) in openTasks"
                :key="task.id"
                class="flex min-w-0 items-center gap-3 border-b px-3 py-2"
                :class="{
                    'mb-1 rounded-lg border bg-elevated':
                        editable && position === 0,
                    'outline-2 -outline-offset-2 outline-ring':
                        dropTarget === task.id && draggedId !== task.id,
                }"
                @dragover="acceptDrag($event, task.id)"
                @drop="dropTask($event, position)"
            >
                <DropdownMenu v-if="editable && openTasks.length > 1">
                    <DropdownMenuTrigger as-child>
                        <Button
                            type="button"
                            variant="ghost"
                            size="icon-lg"
                            :disabled="busy"
                            :draggable="!busy"
                            :aria-label="`Reordenar ${task.title}`"
                            class="order-last shrink-0 text-muted-foreground md:order-none md:cursor-grab"
                            @dragstart="startDrag($event, task.id)"
                            @dragend="endDrag"
                        >
                            <GripVertical aria-hidden="true" />
                        </Button>
                    </DropdownMenuTrigger>
                    <DropdownMenuContent>
                        <DropdownMenuItem
                            :disabled="position === 0"
                            @select="moveTask(task.id, position - 1)"
                            >Mover para cima</DropdownMenuItem
                        >
                        <DropdownMenuItem
                            :disabled="position === openTasks.length - 1"
                            @select="moveTask(task.id, position + 1)"
                            >Mover para baixo</DropdownMenuItem
                        >
                    </DropdownMenuContent>
                </DropdownMenu>
                <Checkbox
                    :id="`project-task-${task.id}`"
                    :model-value="false"
                    :disabled="!editable || busy"
                    class="size-6"
                    @update:model-value="toggleTask(task.id, false)"
                />
                <Label
                    :for="`project-task-${task.id}`"
                    class="flex min-w-0 flex-1 flex-wrap items-center justify-between gap-2 py-2 text-body"
                >
                    <span
                        v-if="editable && position === 0"
                        class="w-full text-meta font-semibold text-primary md:hidden"
                        >Próximo passo</span
                    >
                    <span
                        class="min-w-0 wrap-break-word"
                        :class="{ 'font-semibold': editable && position === 0 }"
                        >{{ task.title }}</span
                    >
                    <Badge
                        v-if="editable && position === 0"
                        class="hidden bg-selected text-primary md:inline-flex"
                        >Próximo passo</Badge
                    >
                </Label>
            </li>
        </ol>
        <p v-else class="py-3 text-secondary-text">Nenhuma tarefa pendente.</p>

        <details v-if="doneTasks.length" class="group">
            <summary
                class="flex min-h-10 cursor-pointer list-none items-center gap-2 py-2 font-semibold text-secondary-text"
            >
                <ChevronDown
                    class="size-4 -rotate-90 group-open:rotate-0"
                    aria-hidden="true"
                />
                Ver {{ doneTasks.length }}
                {{
                    doneTasks.length === 1
                        ? 'tarefa concluída'
                        : 'tarefas concluídas'
                }}
            </summary>
            <ul aria-label="Tarefas concluídas">
                <li
                    v-for="task in doneTasks"
                    :key="task.id"
                    class="flex items-center gap-3 border-b px-3 py-2"
                >
                    <Checkbox
                        :id="`project-task-${task.id}`"
                        :model-value="true"
                        :disabled="!editable || busy"
                        class="size-6"
                        @update:model-value="toggleTask(task.id, true)"
                    />
                    <Label
                        :for="`project-task-${task.id}`"
                        class="min-w-0 flex-1 py-2 text-body wrap-break-word text-secondary-text line-through"
                        >{{ task.title }}</Label
                    >
                </li>
            </ul>
        </details>
    </section>
</template>
