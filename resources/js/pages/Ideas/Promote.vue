<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import type { IdeasPromoteProps } from '@/types/pages/ideas';

/**
 * Placeholder created by the back so the route renders. The front builds the
 * screen here, consuming IdeasPromoteProps.
 */
defineProps<IdeasPromoteProps>();
</script>

<template>
    <div>
        <Head title="Promover a projeto" />
    </div>
</template>
