<script setup lang="ts">
import { Head, Link, setLayoutProps, usePage } from '@inertiajs/vue3';
import { ArrowLeft } from '@lucide/vue';
import { computed } from 'vue';
import PromoteIdeaForm from '@/components/hub/PromoteIdeaForm.vue';
import { index } from '@/routes/ideas';
import { triage } from '@/routes/review';
import type { IdeasPromoteProps } from '@/types/pages/ideas';

defineProps<IdeasPromoteProps>();
setLayoutProps({ title: 'Promover a projeto' });

const page = usePage();
const fromReview = computed(
    () =>
        new URL(page.url, 'http://localhost').searchParams.get('return_to') ===
        'review',
);
</script>

<template>
    <div class="grid gap-6">
        <Head title="Promover a projeto" />
        <div class="grid gap-3">
            <Link
                :href="fromReview ? triage() : index()"
                class="inline-flex w-fit items-center gap-2 font-semibold text-primary hover:underline"
            >
                <ArrowLeft class="size-4" aria-hidden="true" />
                {{ fromReview ? 'Voltar à triagem' : 'Voltar para Ideias' }}
            </Link>
            <p class="text-component wrap-break-word text-secondary-text">
                {{ idea.title }}
            </p>
        </div>
        <PromoteIdeaForm
            :key="idea.id"
            :idea="idea"
            :active-project="activeProject"
            :return-to="fromReview ? 'review' : undefined"
        />
    </div>
</template>
