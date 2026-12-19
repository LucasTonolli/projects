<script setup lang="ts">
import { Card } from '@/components/ui/card';

defineProps<{ title: string; description?: string }>();
</script>

<template>
    <Card class="gap-2 rounded-xl bg-sidebar p-4 shadow-none">
        <h2 class="text-component font-semibold">{{ title }}</h2>
        <p v-if="description" class="text-body text-secondary-text">
            {{ description }}
        </p>
        <div v-if="$slots.action" class="pt-2 text-body">
            <slot name="action" />
        </div>
    </Card>
</template>
