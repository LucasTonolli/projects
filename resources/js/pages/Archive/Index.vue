<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import type { ArchiveIndexProps } from '@/types/pages/archive';

/**
 * Placeholder created by the back so the route renders. The front builds the
 * screen here, consuming ArchiveIndexProps.
 */
defineProps<ArchiveIndexProps>();
</script>

<template>
    <div>
        <Head title="Arquivo" />
    </div>
</template>
