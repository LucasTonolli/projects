<script setup lang="ts">
import { Head, Link, setLayoutProps, useForm, usePage } from '@inertiajs/vue3';
import { ArrowRight, ChevronRight, Inbox, Pause } from '@lucide/vue';
import EmptyState from '@/components/hub/EmptyState.vue';
import HealthBadge from '@/components/hub/HealthBadge.vue';
import ProgressIndicator from '@/components/hub/ProgressIndicator.vue';
import { Button } from '@/components/ui/button';
import { Card } from '@/components/ui/card';
import { complete } from '@/routes/tasks';
import { index as ideas } from '@/routes/ideas';
import { index as projects, show as showProject } from '@/routes/projects';
import type { DashboardProps } from '@/types/pages/dashboard';

defineProps<DashboardProps>();

const page = usePage();
const completionForm = useForm({});

setLayoutProps({ title: 'Painel' });

function completeTask(taskId: number) {
    if (!completionForm.processing) {
        completionForm.submit(complete(taskId), { preserveScroll: true });
    }
}
</script>

<template>
    <div class="grid gap-6">
        <Head title="Painel" />

        <Card
            v-if="activeProject"
            class="gap-4 rounded-xl p-4 shadow-none md:gap-6 md:p-6"
        >
            <div class="flex items-center justify-between gap-2">
                <p class="flex items-center gap-2 font-semibold text-primary">
                    <span
                        class="size-2 rounded-full bg-primary"
                        aria-hidden="true"
                    />
                    Projeto ativo
                </p>
                <HealthBadge
                    :status="activeProject.health"
                    class="hidden md:inline-flex"
                />
            </div>

            <div class="grid gap-2">
                <h2
                    class="text-page font-semibold wrap-break-word md:text-title"
                >
                    {{ activeProject.title }}
                </h2>
                <p class="wrap-break-word text-secondary-text">
                    {{ activeProject.goal }}
                </p>
            </div>

            <div class="rounded-xl border bg-elevated p-4 md:p-6">
                <form
                    v-if="activeProject.nextTask"
                    class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between"
                    @submit.prevent="completeTask(activeProject.nextTask.id)"
                >
                    <div class="grid min-w-0 gap-2">
                        <p class="font-semibold text-primary">Próximo passo</p>
                        <p
                            class="text-component font-semibold wrap-break-word md:text-section"
                        >
                            {{ activeProject.nextTask.title }}
                        </p>
                    </div>
                    <Button
                        type="submit"
                        :disabled="completionForm.processing"
                        class="h-10 rounded-lg font-semibold hover:bg-primary-hover"
                    >
                        {{
                            completionForm.processing
                                ? 'Salvando…'
                                : 'Concluir tarefa'
                        }}
                    </Button>
                </form>
                <p v-else class="text-secondary-text">
                    Nenhuma tarefa pendente.
                </p>
                <ul
                    v-if="completionForm.hasErrors"
                    class="mt-2 text-meta text-danger"
                    role="alert"
                >
                    <li
                        v-for="(message, field) in completionForm.errors"
                        :key="field"
                    >
                        {{ message }}
                    </li>
                </ul>
            </div>

            <div
                class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between md:border-t md:pt-4"
            >
                <ProgressIndicator
                    :completed="activeProject.progress.done"
                    :total="activeProject.progress.total"
                    class="md:w-48"
                >
                    <HealthBadge
                        :status="activeProject.health"
                        class="md:hidden"
                    />
                </ProgressIndicator>
                <Link
                    :href="showProject(activeProject.id)"
                    class="flex w-fit items-center gap-2 rounded-lg font-semibold text-primary outline-none hover:underline focus-visible:ring-2 focus-visible:ring-ring"
                >
                    Abrir projeto
                    <ArrowRight class="size-4" aria-hidden="true" />
                </Link>
            </div>
        </Card>

        <EmptyState
            v-else
            title="Nenhum projeto ativo"
            :description="
                pausedProjects.length
                    ? 'Escolha um projeto para retomar.'
                    : undefined
            "
        >
            <template v-if="pausedProjects.length" #action>
                <a
                    href="#projetos-pausados"
                    class="inline-flex items-center gap-2 font-semibold text-primary hover:underline"
                >
                    Ver projetos pausados
                    <ArrowRight class="size-4" aria-hidden="true" />
                </a>
            </template>
        </EmptyState>

        <section
            id="projetos-pausados"
            aria-labelledby="paused-projects-title"
            class="grid gap-3"
            tabindex="-1"
        >
            <div class="flex flex-wrap items-center justify-between gap-2">
                <h2
                    id="paused-projects-title"
                    class="text-section font-semibold"
                >
                    Pausados
                </h2>
                <Link
                    :href="projects()"
                    class="inline-flex min-h-10 items-center gap-2 rounded-lg font-semibold text-primary outline-none hover:underline focus-visible:ring-2 focus-visible:ring-ring"
                >
                    Ver todos os projetos
                    <ArrowRight class="size-4" aria-hidden="true" />
                </Link>
            </div>
            <Card
                v-if="pausedProjects.length"
                class="overflow-hidden rounded-xl bg-sidebar p-0 shadow-none"
            >
                <ul class="grid gap-px bg-border md:grid-cols-2">
                    <li
                        v-for="project in pausedProjects"
                        :key="project.id"
                        class="min-w-0 bg-sidebar md:odd:last:col-span-2"
                    >
                        <Link
                            :href="showProject(project.id)"
                            class="flex items-center gap-3 px-4 py-3 text-secondary-text outline-none hover:bg-elevated hover:text-foreground focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-inset"
                        >
                            <Pause class="size-4 shrink-0" aria-hidden="true" />
                            <span class="min-w-0 wrap-break-word">{{
                                project.title
                            }}</span>
                        </Link>
                    </li>
                </ul>
            </Card>
            <p v-else class="text-secondary-text">Nenhum projeto pausado.</p>
        </section>

        <Link
            :href="ideas()"
            class="flex items-center gap-2 rounded-lg py-2 text-secondary-text outline-none hover:text-primary focus-visible:ring-2 focus-visible:ring-ring md:hidden"
        >
            <Inbox class="size-4" aria-hidden="true" />
            {{ page.props.inboxCount }}
            {{ page.props.inboxCount === 1 ? 'ideia' : 'ideias' }} para triar
            <ChevronRight class="ml-auto size-4" aria-hidden="true" />
        </Link>
    </div>
</template>
