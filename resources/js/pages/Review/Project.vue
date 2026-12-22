<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import type { ReviewProjectProps } from '@/types/pages/review';

/**
 * Placeholder created by the back so the route renders. The front builds the
 * screen here, consuming ReviewProjectProps.
 */
defineProps<ReviewProjectProps>();
</script>

<template>
    <div>
        <Head title="Revisão semanal" />
    </div>
</template>
