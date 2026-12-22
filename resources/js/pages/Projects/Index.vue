<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import type { ProjectsIndexProps } from '@/types/pages/projects';

/**
 * Placeholder created by the back so the route renders. The front builds the
 * screen here, consuming ProjectsIndexProps.
 */
defineProps<ProjectsIndexProps>();
</script>

<template>
    <div>
        <Head title="Projetos" />
    </div>
</template>
