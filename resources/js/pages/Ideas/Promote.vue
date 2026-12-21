<script setup lang="ts">
import { Head, Link, setLayoutProps } from '@inertiajs/vue3';
import { ArrowLeft } from '@lucide/vue';
import PromoteIdeaForm from '@/components/hub/PromoteIdeaForm.vue';
import { index } from '@/routes/ideas';
import type { IdeasPromoteProps } from '@/types/pages/ideas';

defineProps<IdeasPromoteProps>();
setLayoutProps({ title: 'Promover a projeto' });
</script>

<template>
    <div class="grid gap-6">
        <Head title="Promover a projeto" />
        <div class="grid gap-3">
            <Link
                :href="index()"
                class="inline-flex w-fit items-center gap-2 font-semibold text-primary hover:underline"
            >
                <ArrowLeft class="size-4" aria-hidden="true" />
                Voltar para Ideias
            </Link>
            <p class="text-component wrap-break-word text-secondary-text">
                {{ idea.title }}
            </p>
        </div>
        <PromoteIdeaForm
            :key="idea.id"
            :idea="idea"
            :active-project="activeProject"
        />
    </div>
</template>
