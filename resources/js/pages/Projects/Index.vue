<script setup lang="ts">
import { Head, Link, setLayoutProps, useForm } from '@inertiajs/vue3';
import { ArrowLeft, ArrowRight, Search } from '@lucide/vue';
import EmptyState from '@/components/hub/EmptyState.vue';
import ProjectList from '@/components/hub/ProjectList.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { dashboard } from '@/routes';
import { index as archive } from '@/routes/archive';
import { index } from '@/routes/projects';
import type { ProjectStatus } from '@/types/hub';
import type { ProjectsIndexProps } from '@/types/pages/projects';

const { filters } = defineProps<ProjectsIndexProps>();
setLayoutProps({ title: 'Projetos' });

const statusFilters: { status: ProjectStatus | null; label: string }[] = [
    { status: null, label: 'Todos' },
    { status: 'active', label: 'Ativos' },
    { status: 'paused', label: 'Pausados' },
    { status: 'completed', label: 'Concluídos' },
    { status: 'abandoned', label: 'Abandonados' },
];

const form = useForm({ search: filters.search ?? '' });

function filterRoute(
    status: ProjectStatus | null,
    search: string | null = null,
) {
    return index({
        query: { status: status ?? undefined, search: search ?? undefined },
    });
}

function searchProjects() {
    if (form.processing) {
        return;
    }

    form.transform(({ search }) => ({
        search: search.trim() || undefined,
    })).submit(filterRoute(filters.status), {
        preserveState: 'errors',
        preserveScroll: true,
    });
}
</script>

<template>
    <div class="grid gap-6">
        <Head title="Projetos" />
        <div class="flex flex-wrap items-center justify-between gap-2">
            <Link
                :href="dashboard()"
                class="inline-flex min-h-10 items-center gap-2 rounded-lg text-secondary-text outline-none hover:text-primary focus-visible:ring-2 focus-visible:ring-ring"
            >
                <ArrowLeft class="size-4" aria-hidden="true" />
                Voltar ao Painel
            </Link>
            <Link
                :href="archive()"
                class="inline-flex min-h-10 items-center gap-2 rounded-lg font-semibold text-primary outline-none hover:underline focus-visible:ring-2 focus-visible:ring-ring"
            >
                Ver projetos encerrados
                <ArrowRight class="size-4" aria-hidden="true" />
            </Link>
        </div>

        <form
            class="grid max-w-lg gap-2"
            role="search"
            @submit.prevent="searchProjects"
        >
            <Label for="project-search">Buscar projetos</Label>
            <div class="flex gap-2">
                <Input
                    id="project-search"
                    v-model="form.search"
                    type="search"
                    placeholder="Título ou cliente"
                    class="h-10 min-w-0 flex-1 rounded-lg aria-invalid:border-danger"
                    :aria-invalid="Boolean(form.errors.search)"
                    :aria-describedby="
                        form.errors.search ? 'project-search-error' : undefined
                    "
                    @update:model-value="form.clearErrors('search')"
                />
                <Button
                    type="submit"
                    variant="outline"
                    class="h-10 rounded-lg shadow-none"
                    :disabled="form.processing"
                >
                    <Search aria-hidden="true" />
                    Buscar
                </Button>
            </div>
            <p
                v-if="form.errors.search"
                id="project-search-error"
                class="text-meta text-danger"
                role="alert"
            >
                {{ form.errors.search }}
            </p>
            <Link
                v-if="filters.search"
                :href="filterRoute(filters.status)"
                preserve-scroll
                class="w-fit text-body text-primary hover:underline"
                >Limpar busca</Link
            >
        </form>

        <nav
            aria-label="Filtrar projetos por status"
            class="flex flex-wrap gap-2 md:gap-6 md:border-b"
        >
            <Link
                v-for="option in statusFilters"
                :key="option.status ?? 'all'"
                :href="filterRoute(option.status, filters.search)"
                :aria-current="
                    option.status === filters.status ? 'page' : undefined
                "
                preserve-scroll
                class="inline-flex min-h-10 items-center gap-2 rounded-md px-3 outline-none hover:text-primary focus-visible:ring-2 focus-visible:ring-ring md:rounded-none md:border-b-2 md:px-0"
                :class="
                    option.status === filters.status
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

        <ProjectList v-if="projects.length" :projects="projects" />
        <EmptyState
            v-else
            :title="
                counts.all
                    ? 'Nenhum projeto encontrado'
                    : 'Nenhum projeto cadastrado'
            "
        >
            <template
                v-if="counts.all && (filters.search || filters.status)"
                #action
            >
                <Link
                    :href="index()"
                    preserve-scroll
                    class="font-semibold text-primary hover:underline"
                    >Limpar filtros</Link
                >
            </template>
        </EmptyState>
    </div>
</template>
