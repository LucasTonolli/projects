<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import type { IdeasIndexProps } from '@/types/pages/ideas';

/**
 * Placeholder created by the back so the route renders. The front builds the
 * screen here, consuming IdeasIndexProps.
 */
defineProps<IdeasIndexProps>();
</script>

<template>
    <div>
        <Head title="Ideias" />
    </div>
</template>
