<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import type { ReviewSummaryProps } from '@/types/pages/review';

/**
 * Placeholder created by the back so the route renders. The front builds the
 * screen here, consuming ReviewSummaryProps.
 */
defineProps<ReviewSummaryProps>();
</script>

<template>
    <div>
        <Head title="Revisão semanal" />
    </div>
</template>
