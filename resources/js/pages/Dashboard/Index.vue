<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import type { DashboardProps } from '@/types/pages/dashboard';

/**
 * Placeholder created by the back so the route renders. The front moves the
 * Painel from pages/Dashboard.vue here and consumes DashboardProps.
 */
defineProps<DashboardProps>();
</script>

<template>
    <div>
        <Head title="Painel" />
    </div>
</template>
