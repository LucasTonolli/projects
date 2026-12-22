<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { ArrowRight } from '@lucide/vue';
import { computed } from 'vue';
import HealthBadge from '@/components/hub/HealthBadge.vue';
import ProgressIndicator from '@/components/hub/ProgressIndicator.vue';
import { Badge } from '@/components/ui/badge';
import { Card } from '@/components/ui/card';
import { show } from '@/routes/projects';
import type { ProjectStatus } from '@/types/hub';
import type { ProjectsIndexProps } from '@/types/pages/projects';

const { projects } = defineProps<Pick<ProjectsIndexProps, 'projects'>>();

const statuses: Record<ProjectStatus, { label: string; style: string }> = {
    active: { label: 'Ativo', style: 'bg-selected text-primary' },
    paused: { label: 'Pausado', style: 'bg-elevated text-secondary-text' },
    completed: { label: 'Concluído', style: 'bg-success-surface text-success' },
    abandoned: {
        label: 'Abandonado',
        style: 'bg-elevated text-secondary-text',
    },
};

const groups = computed(() => {
    const active = projects.filter((project) => project.status === 'active');
    const paused = projects.filter((project) => project.status === 'paused');
    const ended = projects.filter(
        (project) =>
            project.status === 'completed' || project.status === 'abandoned',
    );

    return [
        { id: 'active', label: 'Ativos', projects: active },
        { id: 'paused', label: 'Pausados', projects: paused },
        { id: 'ended', label: 'Encerrados', projects: ended },
    ].filter((group) => group.projects.length);
});
</script>

<template>
    <div class="grid gap-6">
        <section
            v-for="group in groups"
            :key="group.id"
            :aria-labelledby="`projects-${group.id}-title`"
            class="grid gap-3"
        >
            <h2
                :id="`projects-${group.id}-title`"
                class="text-section font-semibold"
            >
                {{ group.label }}
            </h2>
            <ul class="grid gap-3">
                <li
                    v-for="project in group.projects"
                    :key="project.id"
                    class="min-w-0"
                >
                    <Card class="gap-4 p-4 shadow-none md:p-6">
                        <div
                            class="flex flex-wrap items-start justify-between gap-2"
                        >
                            <h3
                                class="min-w-0 text-component font-semibold wrap-break-word"
                            >
                                {{ project.title }}
                            </h3>
                            <div class="flex flex-wrap items-center gap-2">
                                <Badge
                                    :class="[
                                        'rounded-md px-3 py-1 text-meta',
                                        statuses[project.status].style,
                                    ]"
                                >
                                    {{ statuses[project.status].label }}
                                </Badge>
                                <HealthBadge
                                    v-if="project.health"
                                    :status="project.health"
                                />
                            </div>
                        </div>
                        <div class="grid gap-2">
                            <p
                                v-if="project.clientName"
                                class="text-meta wrap-break-word text-muted-foreground"
                            >
                                Cliente · {{ project.clientName }}
                            </p>
                            <p
                                class="wrap-break-word whitespace-pre-wrap text-secondary-text"
                            >
                                {{ project.goal }}
                            </p>
                            <p v-if="project.nextTask" class="wrap-break-word">
                                <span class="font-semibold text-primary"
                                    >Próximo passo · </span
                                >{{ project.nextTask.title }}
                            </p>
                        </div>
                        <div
                            class="flex flex-col gap-3 md:flex-row md:items-end md:justify-between"
                        >
                            <ProgressIndicator
                                :completed="project.progress.done"
                                :total="project.progress.total"
                                class="md:w-48"
                            />
                            <Link
                                :href="show(project.id)"
                                :aria-label="`Abrir projeto: ${project.title}`"
                                class="inline-flex w-fit items-center gap-2 rounded-lg font-semibold text-primary outline-none hover:underline focus-visible:ring-2 focus-visible:ring-ring"
                            >
                                Abrir projeto
                                <ArrowRight class="size-4" aria-hidden="true" />
                            </Link>
                        </div>
                    </Card>
                </li>
            </ul>
        </section>
    </div>
</template>
