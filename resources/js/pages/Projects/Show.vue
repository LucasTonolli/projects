<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import type { ProjectsShowProps } from '@/types/pages/projects';

/**
 * Placeholder created by the back so the route renders. The front builds the
 * screen here, consuming ProjectsShowProps.
 */
const props = defineProps<ProjectsShowProps>();
</script>

<template>
    <div>
        <Head :title="props.project.title" />
    </div>
</template>
