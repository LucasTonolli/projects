<script setup lang="ts">
import { Head, setLayoutProps } from '@inertiajs/vue3';
import { ArrowRight, Inbox, Pause } from '@lucide/vue';
import HealthBadge from '@/components/hub/HealthBadge.vue';
import ProgressIndicator from '@/components/hub/ProgressIndicator.vue';
import { Button } from '@/components/ui/button';
import { Card } from '@/components/ui/card';

const inboxCount = 7;
const pausedProjects = ['Revisar portfólio', 'Organizar snippets Laravel'];

setLayoutProps({ title: 'Painel', inboxCount });
</script>

<template>
    <div class="grid gap-6">
        <Head title="Painel" />
        <Card class="gap-4 rounded-xl p-4 shadow-none md:gap-6 md:p-6">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <p
                    class="flex items-center gap-2 text-body font-semibold text-primary"
                >
                    <span
                        class="size-2 rounded-full bg-primary"
                        aria-hidden="true"
                    />
                    Projeto ativo
                </p>
                <HealthBadge status="on_track" />
            </div>
            <div class="grid gap-2">
                <h2 class="text-page font-semibold md:text-title">
                    Refazer o checkout
                </h2>
                <p class="text-secondary-text">Reduzir etapas da compra.</p>
            </div>
            <div
                class="flex flex-col gap-3 rounded-xl border bg-elevated p-4 md:flex-row md:items-center md:justify-between md:p-6"
            >
                <div class="grid gap-2">
                    <p class="font-semibold text-primary">Próximo passo</p>
                    <p class="text-component font-semibold md:text-section">
                        Mapear os campos obrigatórios
                    </p>
                </div>
                <Button disabled class="h-10 rounded-lg"
                    >Concluir tarefa</Button
                >
            </div>
            <div
                class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between md:border-t md:pt-4"
            >
                <ProgressIndicator :completed="3" :total="8" class="md:w-48" />
                <span
                    class="flex items-center gap-2 font-semibold text-primary"
                    aria-disabled="true"
                >
                    Abrir projeto
                    <ArrowRight class="size-4" aria-hidden="true" />
                </span>
            </div>
        </Card>

        <section aria-labelledby="paused-projects" class="grid gap-3">
            <h2 id="paused-projects" class="text-section font-semibold">
                Pausados
            </h2>
            <Card class="rounded-xl bg-sidebar px-4 py-3 shadow-none">
                <ul
                    class="grid divide-y md:grid-cols-2 md:divide-x md:divide-y-0"
                >
                    <li
                        v-for="project in pausedProjects"
                        :key="project"
                        class="flex items-center gap-3 py-3 text-secondary-text md:px-3"
                    >
                        <Pause class="size-4 shrink-0" aria-hidden="true" />
                        {{ project }}
                    </li>
                </ul>
            </Card>
        </section>

        <p class="flex items-center gap-2 text-secondary-text md:hidden">
            <Inbox class="size-4" aria-hidden="true" />
            {{ inboxCount }} ideias para triar
        </p>
    </div>
</template>
