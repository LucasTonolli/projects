<script setup lang="ts">
import { Head, Link, setLayoutProps } from '@inertiajs/vue3';
import { CircleCheck } from '@lucide/vue';
import { computed } from 'vue';
import ReviewSteps from '@/components/hub/ReviewSteps.vue';
import { Button } from '@/components/ui/button';
import { Card } from '@/components/ui/card';
import { dashboard } from '@/routes';
import type { ReviewSummaryProps } from '@/types/pages/review';

const { summary } = defineProps<ReviewSummaryProps>();
setLayoutProps({ title: 'Revisão semanal' });

const decisions = computed(() =>
    [
        `${summary.stored} ${summary.stored === 1 ? 'guardada' : 'guardadas'}`,
        `${summary.discarded} ${summary.discarded === 1 ? 'descartada' : 'descartadas'}`,
        `${summary.promoted} ${summary.promoted === 1 ? 'promovida' : 'promovidas'}`,
    ].join(' · '),
);
</script>

<template>
    <div class="grid gap-6 md:gap-8">
        <Head title="Revisão concluída · Revisão semanal" />
        <ReviewSteps :step="3" />
        <Card class="gap-6 p-4 shadow-none md:p-6">
            <div class="flex items-center gap-3">
                <CircleCheck
                    class="size-6 shrink-0 text-success"
                    aria-hidden="true"
                />
                <h2 class="text-page font-semibold md:text-title">
                    Revisão concluída
                </h2>
            </div>

            <div class="grid gap-2">
                <p class="text-section font-semibold">
                    {{ summary.triaged }}
                    {{
                        summary.triaged === 1
                            ? 'ideia triada'
                            : 'ideias triadas'
                    }}
                </p>
                <p class="text-secondary-text">{{ decisions }}</p>
            </div>

            <div class="grid gap-2 border-t pt-4">
                <p class="text-component font-semibold wrap-break-word">
                    {{
                        activeProject
                            ? `Projeto ativo · ${activeProject.title}`
                            : 'Nenhum projeto ativo'
                    }}
                </p>
                <p
                    v-if="activeProject"
                    class="wrap-break-word text-secondary-text"
                >
                    {{
                        activeProject.nextTask
                            ? `Próximo passo · ${activeProject.nextTask.title}`
                            : 'Nenhuma tarefa pendente.'
                    }}
                </p>
            </div>
        </Card>
        <Button
            class="h-10 rounded-lg font-semibold hover:bg-primary-hover md:justify-self-end"
            as-child
        >
            <Link :href="dashboard()">Voltar ao Painel</Link>
        </Button>
    </div>
</template>
