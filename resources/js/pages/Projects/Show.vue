<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { MoreHorizontal } from '@lucide/vue';
import { TabsContent, TabsList, TabsRoot, TabsTrigger } from 'reka-ui';
import { computed, nextTick, ref, useTemplateRef } from 'vue';
import EmptyState from '@/components/hub/EmptyState.vue';
import HealthBadge from '@/components/hub/HealthBadge.vue';
import ProjectNotes from '@/components/hub/ProjectNotes.vue';
import ProjectStatusDialog from '@/components/hub/ProjectStatusDialog.vue';
import ProjectTasks from '@/components/hub/ProjectTasks.vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card } from '@/components/ui/card';
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuItem,
    DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu';
import type { ProjectStatus } from '@/types/hub';
import type { ProjectsShowProps } from '@/types/pages/projects';

const { project } = defineProps<ProjectsShowProps>();

const projectTitle = useTemplateRef<HTMLHeadingElement>('projectTitle');
const action = ref<'close' | 'pause' | 'resume' | null>(null);
const editable = computed(
    () => project.status === 'active' || project.status === 'paused',
);
const status: Record<ProjectStatus, { label: string; style: string }> = {
    active: { label: 'Ativo', style: 'bg-selected text-primary' },
    paused: { label: 'Pausado', style: 'bg-elevated text-secondary-text' },
    completed: { label: 'Concluído', style: 'bg-success-surface text-success' },
    abandoned: {
        label: 'Abandonado',
        style: 'bg-elevated text-secondary-text',
    },
};
const tabs = {
    tasks: 'Tarefas',
    notes: 'Notas',
    history: 'Histórico',
} as const;
const historyDate = new Intl.DateTimeFormat('pt-BR', {
    day: 'numeric',
    month: 'short',
});
const historyTime = new Intl.DateTimeFormat('pt-BR', {
    hour: '2-digit',
    minute: '2-digit',
});

function eventDate(value: string) {
    const date = new Date(value);
    return `${historyDate.format(date)} · ${historyTime.format(date)}`;
}

function dismissAction() {
    action.value = null;
    void nextTick(() => projectTitle.value?.focus({ preventScroll: true }));
}
</script>

<template>
    <div class="grid gap-6">
        <Head :title="project.title" />

        <div class="flex flex-wrap items-center justify-between gap-3">
            <h1
                ref="projectTitle"
                tabindex="-1"
                class="w-full min-w-0 text-title font-semibold wrap-break-word md:w-auto"
            >
                {{ project.title }}
            </h1>
            <div class="flex min-w-0 flex-wrap items-center gap-3 md:mr-auto">
                <Badge
                    :class="[
                        'rounded-md px-3 py-1 text-meta',
                        status[project.status].style,
                    ]"
                    >{{ status[project.status].label }}</Badge
                >
                <HealthBadge v-if="project.health" :status="project.health" />
            </div>

            <template v-if="editable">
                <div class="hidden flex-wrap gap-2 md:flex">
                    <Button
                        type="button"
                        variant="outline"
                        class="h-10 rounded-lg shadow-none"
                        @click="
                            action =
                                project.status === 'active' ? 'pause' : 'resume'
                        "
                    >
                        {{ project.status === 'active' ? 'Pausar' : 'Retomar' }}
                    </Button>
                    <Button
                        type="button"
                        variant="outline"
                        class="h-10 rounded-lg shadow-none"
                        @click="action = 'close'"
                        >Encerrar projeto</Button
                    >
                </div>
                <DropdownMenu>
                    <DropdownMenuTrigger as-child>
                        <Button
                            type="button"
                            variant="ghost"
                            size="icon-lg"
                            class="text-secondary-text md:hidden"
                            aria-label="Ações do projeto"
                        >
                            <MoreHorizontal aria-hidden="true" />
                        </Button>
                    </DropdownMenuTrigger>
                    <DropdownMenuContent align="end">
                        <DropdownMenuItem
                            @select="
                                action =
                                    project.status === 'active'
                                        ? 'pause'
                                        : 'resume'
                            "
                        >
                            {{
                                project.status === 'active'
                                    ? 'Pausar'
                                    : 'Retomar'
                            }}
                        </DropdownMenuItem>
                        <DropdownMenuItem @select="action = 'close'"
                            >Encerrar projeto</DropdownMenuItem
                        >
                    </DropdownMenuContent>
                </DropdownMenu>
            </template>
        </div>

        <Card class="p-4 shadow-none md:p-6">
            <dl class="grid gap-3 md:grid-cols-2 md:gap-6">
                <div class="grid content-start gap-2">
                    <dt class="font-semibold text-secondary-text">Objetivo</dt>
                    <dd class="wrap-break-word whitespace-pre-wrap">
                        {{ project.goal }}
                    </dd>
                </div>
                <div
                    class="grid content-start gap-2 border-t pt-3 md:border-t-0 md:border-l md:pt-0 md:pl-6"
                >
                    <dt class="font-semibold text-secondary-text">
                        Critério de pronto
                    </dt>
                    <dd class="wrap-break-word whitespace-pre-wrap">
                        {{ project.doneCriteria }}
                    </dd>
                </div>
                <div
                    v-if="project.pauseReason"
                    class="grid gap-2 border-t pt-3 md:col-span-2"
                >
                    <dt class="font-semibold text-secondary-text">
                        Motivo da pausa
                    </dt>
                    <dd class="wrap-break-word">{{ project.pauseReason }}</dd>
                </div>
                <div
                    v-if="project.learning"
                    class="grid gap-2 border-t pt-3 md:col-span-2"
                >
                    <dt class="font-semibold text-secondary-text">
                        Aprendizado
                    </dt>
                    <dd class="wrap-break-word whitespace-pre-wrap">
                        {{ project.learning }}
                    </dd>
                </div>
            </dl>
        </Card>

        <TabsRoot
            :key="project.id"
            default-value="tasks"
            class="grid min-w-0 gap-3"
        >
            <TabsList
                aria-label="Detalhes do projeto"
                class="flex gap-6 border-b md:gap-8"
            >
                <TabsTrigger
                    v-for="(label, id) in tabs"
                    :key="id"
                    :value="id"
                    class="min-h-10 border-b-2 border-transparent text-body text-secondary-text outline-none focus-visible:ring-2 focus-visible:ring-ring data-[state=active]:border-primary data-[state=active]:font-semibold data-[state=active]:text-foreground"
                >
                    {{ label }}
                </TabsTrigger>
            </TabsList>
            <TabsContent value="tasks">
                <ProjectTasks
                    :project-id="project.id"
                    :editable="editable"
                    :open-tasks="openTasks"
                    :done-tasks="doneTasks"
                    :progress="progress"
                />
            </TabsContent>
            <TabsContent value="notes">
                <ProjectNotes
                    :project-id="project.id"
                    :notes="notes"
                    :tags="tags"
                />
            </TabsContent>
            <TabsContent value="history">
                <section
                    class="grid gap-4"
                    aria-labelledby="project-history-title"
                >
                    <h2
                        id="project-history-title"
                        class="border-b pb-3 text-section font-semibold"
                    >
                        Histórico do projeto
                    </h2>
                    <ol v-if="history.length" class="ml-2">
                        <li
                            v-for="event in history"
                            :key="event.id"
                            class="relative grid gap-2 border-l pb-6 pl-6 last:border-transparent last:pb-0"
                        >
                            <span
                                class="absolute top-2 -left-1 size-2 rounded-full bg-primary"
                                aria-hidden="true"
                            />
                            <div
                                class="flex flex-wrap items-baseline justify-between gap-2"
                            >
                                <h3 class="text-component font-semibold">
                                    {{ event.label }}
                                </h3>
                                <time
                                    :datetime="event.createdAt"
                                    class="text-meta text-muted-foreground"
                                    >{{ eventDate(event.createdAt) }}</time
                                >
                            </div>
                            <p
                                v-if="event.description"
                                class="wrap-break-word whitespace-pre-wrap text-secondary-text"
                            >
                                {{ event.description }}
                            </p>
                        </li>
                    </ol>
                    <EmptyState v-else title="Nenhuma atividade registrada" />
                </section>
            </TabsContent>
        </TabsRoot>

        <ProjectStatusDialog
            v-if="action"
            :key="`${project.id}-${action}`"
            :action="action"
            :project="project"
            :active-project="activeProject"
            @dismissed="dismissAction"
        />
    </div>
</template>
