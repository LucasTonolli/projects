<script setup lang="ts">
import { computed } from 'vue';

const { completed, total } = defineProps<{
    completed: number;
    total: number;
}>();
const progressLabel = computed(
    () =>
        `${completed} de ${total} ${total === 1 ? 'tarefa concluída' : 'tarefas concluídas'}`,
);
</script>

<template>
    <div class="grid gap-2">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <slot />
            <p class="text-meta text-muted-foreground">
                {{ progressLabel }}
            </p>
        </div>
        <progress
            class="task-progress h-1 w-full overflow-hidden rounded-sm bg-border"
            aria-label="Progresso das tarefas"
            :aria-valuetext="progressLabel"
            :value="completed"
            :max="total || 1"
        />
    </div>
</template>

<style scoped>
.task-progress::-webkit-progress-bar {
    background: var(--border);
}

.task-progress::-webkit-progress-value {
    border-radius: var(--radius-sm);
    background: var(--primary);
}

.task-progress::-moz-progress-bar {
    border-radius: var(--radius-sm);
    background: var(--primary);
}
</style>
