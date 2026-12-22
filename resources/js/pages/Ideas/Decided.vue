<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import type { IdeasDecidedProps } from '@/types/pages/ideas';

/**
 * Placeholder created by the back so the route renders. The front builds the
 * screen here, consuming IdeasDecidedProps.
 */
defineProps<IdeasDecidedProps>();
</script>

<template>
    <div>
        <Head title="Descartadas e promovidas" />
    </div>
</template>
