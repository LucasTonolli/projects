<script setup lang="ts">
import { CircleCheck, ListTodo, Snowflake, TriangleAlert } from '@lucide/vue';
import { Badge } from '@/components/ui/badge';

const states = {
    on_track: { label: 'Em dia', icon: CircleCheck, color: 'text-success' },
    no_next_step: {
        label: 'Sem próximo passo',
        icon: ListTodo,
        color: 'text-info',
    },
    cooling: { label: 'Esfriando', icon: Snowflake, color: 'text-warning' },
    overdue: { label: 'Atrasado', icon: TriangleAlert, color: 'text-danger' },
};

defineProps<{ status: keyof typeof states }>();
</script>

<template>
    <Badge
        variant="outline"
        :class="[
            'gap-2 border-0 p-0 text-meta font-semibold',
            states[status].color,
        ]"
    >
        <component
            :is="states[status].icon"
            class="size-4"
            aria-hidden="true"
        />
        {{ states[status].label }}
    </Badge>
</template>
