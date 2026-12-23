<script setup lang="ts">
import { Head, Link, setLayoutProps } from '@inertiajs/vue3';
import { ArrowLeft, ArrowRight } from '@lucide/vue';
import EmptyState from '@/components/hub/EmptyState.vue';
import { Badge } from '@/components/ui/badge';
import { Card } from '@/components/ui/card';
import { decided, index } from '@/routes/ideas';
import { show } from '@/routes/projects';
import type { DecidedIdeaStatus, IdeasDecidedProps } from '@/types/pages/ideas';

defineProps<IdeasDecidedProps>();
setLayoutProps({ title: 'Descartadas e promovidas' });

const filters: { status: DecidedIdeaStatus | null; label: string }[] = [
    { status: null, label: 'Todas' },
    { status: 'discarded', label: 'Descartadas' },
    { status: 'promoted', label: 'Promovidas' },
];

const outcomes = {
    discarded: {
        label: 'Descartada',
        style: 'bg-elevated text-secondary-text',
        empty: 'Nenhuma ideia descartada',
    },
    promoted: {
        label: 'Promovida',
        style: 'bg-selected text-primary',
        empty: 'Nenhuma ideia promovida',
    },
} satisfies Record<
    DecidedIdeaStatus,
    { label: string; style: string; empty: string }
>;

const date = new Intl.DateTimeFormat('pt-BR', { dateStyle: 'medium' });
</script>

<template>
    <div class="grid gap-6">
        <Head title="Descartadas e promovidas" />
        <Link
            :href="index()"
            class="inline-flex min-h-10 w-fit items-center gap-2 rounded-lg font-semibold text-secondary-text outline-none hover:text-primary focus-visible:ring-2 focus-visible:ring-ring"
        >
            <ArrowLeft class="size-4" aria-hidden="true" />
            Voltar para Ideias
        </Link>

        <nav
            aria-label="Filtrar por decisão"
            class="flex flex-wrap gap-2 md:gap-6 md:border-b"
        >
            <Link
                v-for="option in filters"
                :key="option.status ?? 'all'"
                :href="
                    option.status
                        ? decided({ query: { status: option.status } })
                        : decided()
                "
                :aria-current="option.status === filter ? 'page' : undefined"
                preserve-scroll
                class="inline-flex min-h-10 items-center gap-2 rounded-md px-3 outline-none hover:text-primary focus-visible:ring-2 focus-visible:ring-ring md:rounded-none md:border-b-2 md:px-0"
                :class="
                    option.status === filter
                        ? 'bg-selected font-semibold text-primary md:border-primary md:bg-transparent md:text-foreground'
                        : 'bg-elevated text-secondary-text md:border-transparent md:bg-transparent'
                "
            >
                {{ option.label }}
                <span class="text-meta text-muted-foreground">{{
                    counts[option.status ?? 'all']
                }}</span>
            </Link>
        </nav>

        <ul
            v-if="ideas.length"
            class="grid gap-4 md:gap-0 md:divide-y md:rounded-xl md:border md:bg-sidebar md:px-6"
        >
            <li v-for="idea in ideas" :key="idea.id" class="min-w-0">
                <Card
                    class="gap-3 p-4 shadow-none md:gap-4 md:rounded-none md:border-0 md:bg-transparent md:px-0 md:py-6"
                >
                    <div
                        class="flex flex-wrap items-start justify-between gap-2"
                    >
                        <h2
                            class="min-w-0 text-component font-semibold wrap-break-word md:text-section"
                        >
                            {{ idea.title }}
                        </h2>
                        <Badge
                            :class="[
                                'rounded-md px-3 py-1 text-meta',
                                outcomes[idea.status].style,
                            ]"
                        >
                            {{ outcomes[idea.status].label }}
                        </Badge>
                    </div>
                    <div
                        class="flex flex-wrap items-center gap-2 text-meta text-secondary-text"
                    >
                        <p v-if="idea.decidedAt">
                            {{ outcomes[idea.status].label }} em
                            <time :datetime="idea.decidedAt">{{
                                date.format(new Date(idea.decidedAt))
                            }}</time>
                        </p>
                        <p v-else>
                            Capturada em
                            <time :datetime="idea.capturedAt">{{
                                date.format(new Date(idea.capturedAt))
                            }}</time>
                        </p>
                        <Badge
                            v-for="tag in idea.tags"
                            :key="tag.id"
                            variant="secondary"
                            class="rounded-md bg-elevated text-secondary-text"
                            >{{ tag.name }}</Badge
                        >
                        <span v-if="idea.excitement !== null"
                            >Empolgação {{ idea.excitement }}/3</span
                        >
                    </div>

                    <dl
                        v-if="idea.status === 'discarded'"
                        class="grid gap-2 border-t pt-3"
                    >
                        <dt
                            class="text-meta font-semibold text-muted-foreground"
                        >
                            Motivo do descarte
                        </dt>
                        <dd class="wrap-break-word whitespace-pre-wrap">
                            {{ idea.discardReason || 'Motivo não registrado.' }}
                        </dd>
                    </dl>
                    <div
                        v-else-if="idea.project"
                        class="flex flex-wrap items-center justify-between gap-3 border-t pt-3"
                    >
                        <p class="wrap-break-word text-secondary-text">
                            Projeto gerado · {{ idea.project.title }}
                        </p>
                        <Link
                            :href="show(idea.project.id)"
                            :aria-label="`Abrir projeto: ${idea.project.title}`"
                            class="inline-flex min-h-10 items-center gap-2 rounded-lg font-semibold text-primary outline-none hover:underline focus-visible:ring-2 focus-visible:ring-ring"
                        >
                            Abrir projeto
                            <ArrowRight class="size-4" aria-hidden="true" />
                        </Link>
                    </div>
                </Card>
            </li>
        </ul>

        <EmptyState
            v-else
            :title="
                counts.all && filter
                    ? outcomes[filter].empty
                    : 'Nenhuma ideia descartada ou promovida'
            "
        >
            <template v-if="counts.all && filter" #action>
                <Link
                    :href="decided()"
                    preserve-scroll
                    class="font-semibold text-primary hover:underline"
                    >Ver todas as decisões</Link
                >
            </template>
        </EmptyState>
    </div>
</template>
