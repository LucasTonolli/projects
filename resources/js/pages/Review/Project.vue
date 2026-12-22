<script setup lang="ts">
import { Head, Link, setLayoutProps, useForm } from '@inertiajs/vue3';
import { ArrowRight, Pause } from '@lucide/vue';
import EmptyState from '@/components/hub/EmptyState.vue';
import HealthBadge from '@/components/hub/HealthBadge.vue';
import ReviewSteps from '@/components/hub/ReviewSteps.vue';
import { Button } from '@/components/ui/button';
import { Card } from '@/components/ui/card';
import { show } from '@/routes/projects';
import { complete, triage } from '@/routes/review';
import type { ReviewProjectProps } from '@/types/pages/review';

defineProps<ReviewProjectProps>();
setLayoutProps({ title: 'Revisão semanal' });

const form = useForm({});

function finishReview() {
    if (!form.processing) {
        form.submit(complete());
    }
}
</script>

<template>
    <div class="grid gap-6 md:gap-8">
        <Head title="Revisar o projeto · Revisão semanal" />
        <ReviewSteps :step="2" />

        <section aria-labelledby="review-project-title" class="grid gap-4">
            <h2 id="review-project-title" class="text-section font-semibold">
                Revisar o projeto ativo
            </h2>
            <Card
                v-if="activeProject"
                class="gap-4 p-4 shadow-none md:gap-6 md:p-6"
            >
                <div class="grid gap-3">
                    <p class="font-semibold text-primary">Projeto ativo</p>
                    <div
                        class="flex flex-wrap items-center justify-between gap-3"
                    >
                        <h3
                            class="text-page font-semibold wrap-break-word md:text-title"
                        >
                            {{ activeProject.title }}
                        </h3>
                        <HealthBadge
                            :status="activeProject.health"
                            class="hidden md:inline-flex"
                        />
                    </div>
                    <p
                        class="wrap-break-word whitespace-pre-wrap text-secondary-text"
                    >
                        {{ activeProject.goal }}
                    </p>
                    <HealthBadge
                        :status="activeProject.health"
                        class="w-fit md:hidden"
                    />
                </div>
                <div
                    class="flex flex-wrap items-center justify-between gap-3 rounded-xl border bg-elevated p-4"
                >
                    <div class="grid min-w-0 gap-2">
                        <p class="font-semibold text-primary">Próximo passo</p>
                        <p
                            v-if="activeProject.nextTask"
                            class="text-component font-semibold wrap-break-word"
                        >
                            {{ activeProject.nextTask.title }}
                        </p>
                        <p v-else class="text-secondary-text">
                            Nenhuma tarefa pendente.
                        </p>
                    </div>
                    <Button
                        variant="outline"
                        class="hidden h-10 rounded-lg shadow-none md:inline-flex"
                        as-child
                    >
                        <Link :href="show(activeProject.id)"
                            >Abrir projeto</Link
                        >
                    </Button>
                </div>
            </Card>
            <EmptyState v-else title="Nenhum projeto ativo" />
            <Button
                v-if="activeProject"
                variant="outline"
                class="h-10 rounded-lg shadow-none md:hidden"
                as-child
            >
                <Link :href="show(activeProject.id)">Abrir projeto</Link>
            </Button>
        </section>

        <section
            v-if="pausedProjects.length"
            aria-labelledby="review-paused-title"
            class="grid gap-3"
        >
            <h2 id="review-paused-title" class="text-section font-semibold">
                Projetos pausados
            </h2>
            <Card class="overflow-hidden bg-sidebar p-0 shadow-none">
                <ul class="divide-y">
                    <li v-for="paused in pausedProjects" :key="paused.id">
                        <Link
                            :href="show(paused.id)"
                            class="flex min-h-10 items-center gap-3 px-4 py-3 outline-none hover:bg-elevated focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-inset"
                        >
                            <Pause
                                class="size-4 shrink-0 text-muted-foreground"
                                aria-hidden="true"
                            />
                            <div class="grid min-w-0 flex-1 gap-1">
                                <span class="font-medium wrap-break-word">{{
                                    paused.title
                                }}</span>
                                <span
                                    v-if="paused.pauseReason"
                                    class="text-meta wrap-break-word text-secondary-text"
                                    >{{ paused.pauseReason }}</span
                                >
                            </div>
                            <ArrowRight
                                class="size-4 shrink-0 text-primary"
                                aria-hidden="true"
                            />
                        </Link>
                    </li>
                </ul>
            </Card>
        </section>

        <form
            class="flex flex-col-reverse gap-3 border-t pt-4 md:flex-row md:justify-between"
            @submit.prevent="finishReview"
        >
            <Button
                variant="outline"
                class="h-10 rounded-lg shadow-none"
                as-child
            >
                <Link :href="triage()">Voltar à triagem</Link>
            </Button>
            <Button
                type="submit"
                :disabled="form.processing"
                class="h-10 rounded-lg font-semibold hover:bg-primary-hover"
            >
                {{ form.processing ? 'Concluindo…' : 'Concluir revisão' }}
            </Button>
        </form>
    </div>
</template>
