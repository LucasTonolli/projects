<script setup lang="ts">
import { Head, Link, setLayoutProps } from '@inertiajs/vue3';
import { ArrowRight, ChevronRight } from '@lucide/vue';
import EmptyState from '@/components/hub/EmptyState.vue';
import { Badge } from '@/components/ui/badge';
import { Card } from '@/components/ui/card';
import { index } from '@/routes/archive';
import { show } from '@/routes/projects';
import type { ArchiveIndexProps, ArchiveOutcome } from '@/types/pages/archive';

defineProps<ArchiveIndexProps>();
setLayoutProps({ title: 'Arquivo' });

const filters = [
    { label: 'Todos', outcome: null },
    { label: 'Concluídos', outcome: 'completed' },
    { label: 'Abandonados', outcome: 'abandoned' },
] satisfies { label: string; outcome: ArchiveOutcome | null }[];

const status: Record<ArchiveOutcome, { label: string; style: string }> = {
    completed: { label: 'Concluído', style: 'bg-success-surface text-success' },
    abandoned: {
        label: 'Abandonado',
        style: 'bg-elevated text-secondary-text',
    },
};

const emptyTitles: Record<ArchiveOutcome, string> = {
    completed: 'Nenhum projeto concluído',
    abandoned: 'Nenhum projeto abandonado',
};

const archiveDate = new Intl.DateTimeFormat('pt-BR', {
    day: 'numeric',
    month: 'short',
    year: 'numeric',
});

function filterRoute(outcome: ArchiveOutcome | null) {
    return outcome === null ? index() : index({ query: { outcome } });
}
</script>

<template>
    <div class="grid gap-4 md:gap-6">
        <Head title="Arquivo" />

        <nav
            aria-label="Filtrar projetos arquivados"
            class="flex flex-wrap gap-2 md:gap-8 md:border-b"
        >
            <Link
                v-for="option in filters"
                :key="option.outcome ?? 'all'"
                :href="filterRoute(option.outcome)"
                :aria-current="filter === option.outcome ? 'page' : undefined"
                preserve-scroll
                class="inline-flex min-h-10 items-center rounded-md px-3 text-body outline-none hover:text-primary focus-visible:ring-2 focus-visible:ring-ring md:rounded-none md:border-b-2 md:px-0"
                :class="
                    filter === option.outcome
                        ? 'bg-selected font-semibold text-primary md:border-primary md:bg-transparent md:text-foreground'
                        : 'bg-elevated text-secondary-text md:border-transparent md:bg-transparent'
                "
            >
                {{ option.label }}
            </Link>
        </nav>

        <ul
            v-if="projects.length"
            class="grid gap-4 md:gap-0 md:divide-y md:rounded-xl md:border md:bg-sidebar md:px-6"
        >
            <li v-for="project in projects" :key="project.id" class="min-w-0">
                <Card
                    class="grid gap-3 p-4 shadow-none md:gap-4 md:rounded-none md:border-0 md:bg-transparent md:px-0 md:py-6"
                >
                    <div
                        class="grid grid-cols-[minmax(0,1fr)_auto] items-start gap-x-3 gap-y-2"
                    >
                        <h2
                            class="text-component font-semibold wrap-break-word md:text-section"
                        >
                            {{ project.title }}
                        </h2>
                        <Link
                            :href="show(project.id)"
                            :aria-label="`Abrir projeto: ${project.title}`"
                            class="inline-flex min-h-10 items-center gap-2 rounded-lg px-2 font-semibold text-secondary-text outline-none hover:text-primary focus-visible:ring-2 focus-visible:ring-ring md:px-0 md:text-primary md:hover:underline"
                        >
                            <span class="hidden md:inline">Abrir projeto</span>
                            <ArrowRight
                                class="hidden size-4 md:block"
                                aria-hidden="true"
                            />
                            <ChevronRight
                                class="size-4 md:hidden"
                                aria-hidden="true"
                            />
                        </Link>
                        <div
                            class="col-span-full flex flex-wrap items-center gap-x-3 gap-y-2 text-meta text-secondary-text"
                        >
                            <Badge
                                :class="[
                                    'rounded-md px-3 py-1 text-meta',
                                    status[project.status].style,
                                ]"
                            >
                                {{ status[project.status].label }}
                            </Badge>
                            <span v-if="project.durationInDays != null">
                                {{ project.durationInDays }}
                                {{
                                    project.durationInDays === 1
                                        ? 'dia'
                                        : 'dias'
                                }}
                            </span>
                            <span
                                v-if="project.endedAt"
                                class="sr-only md:not-sr-only"
                            >
                                <time :datetime="project.startedAt">{{
                                    archiveDate.format(
                                        new Date(project.startedAt),
                                    )
                                }}</time>
                                –
                                <time :datetime="project.endedAt">{{
                                    archiveDate.format(
                                        new Date(project.endedAt),
                                    )
                                }}</time>
                            </span>
                        </div>
                    </div>
                    <dl
                        v-if="project.learning"
                        class="grid gap-2 border-t pt-3 md:border-t-0 md:pt-0"
                    >
                        <dt
                            class="text-meta font-semibold text-muted-foreground"
                        >
                            Aprendizado
                        </dt>
                        <dd class="wrap-break-word whitespace-pre-wrap">
                            {{ project.learning }}
                        </dd>
                    </dl>
                </Card>
            </li>
        </ul>

        <EmptyState
            v-else
            :title="
                counts.all && filter
                    ? emptyTitles[filter]
                    : 'Nenhum projeto arquivado'
            "
        >
            <template v-if="counts.all && filter" #action>
                <Link
                    :href="index()"
                    class="font-semibold text-primary hover:underline"
                    >Ver todos os projetos</Link
                >
            </template>
        </EmptyState>
    </div>
</template>
