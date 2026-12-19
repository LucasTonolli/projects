<script setup lang="ts">
defineProps<{ completed: number; total: number }>();
</script>

<template>
    <div class="grid gap-2">
        <p class="text-meta text-muted-foreground">
            {{ completed }} de {{ total }} tarefas concluídas
        </p>
        <progress
            class="task-progress h-1 w-full overflow-hidden rounded-sm bg-border"
            aria-label="Progresso das tarefas"
            :aria-valuetext="`${completed} de ${total} tarefas concluídas`"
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
