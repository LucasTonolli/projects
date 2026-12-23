<script setup lang="ts">
import { Head, Link, usePage } from '@inertiajs/vue3';
import { ArrowRight, CalendarDays, Inbox, ListTodo } from '@lucide/vue';
import { computed } from 'vue';
import AppLogoIcon from '@/components/AppLogoIcon.vue';
import HealthBadge from '@/components/hub/HealthBadge.vue';
import ProgressIndicator from '@/components/hub/ProgressIndicator.vue';
import { Button } from '@/components/ui/button';
import { dashboard, home, login } from '@/routes';

const page = usePage();
const signedIn = computed(() => Boolean(page.props.auth.user));
const destination = computed(() => (signedIn.value ? dashboard() : login()));

const features = [
    {
        icon: Inbox,
        title: 'Capture ideias',
        description: 'Anote um título e decida depois o que fazer com a ideia.',
    },
    {
        icon: ListTodo,
        title: 'Foque em um projeto',
        description: 'Veja o próximo passo e acompanhe as tarefas concluídas.',
    },
    {
        icon: CalendarDays,
        title: 'Revise a semana',
        description:
            'Organize a caixa de entrada e retome o que está em andamento.',
    },
];
</script>

<template>
    <div class="flex min-h-svh flex-col bg-background text-foreground">
        <Head title="Meu HUB">
            <meta
                head-key="description"
                name="description"
                content="Capture ideias, acompanhe um projeto por vez e revise sua semana no Meu HUB."
            />
        </Head>

        <header class="border-b bg-sidebar">
            <div
                class="mx-auto flex max-w-content items-center justify-between gap-4 px-4 py-4 md:px-8"
            >
                <Link
                    :href="home()"
                    class="inline-flex shrink-0 items-center gap-3 rounded-lg text-component font-semibold focus-visible:ring-2 focus-visible:ring-ring focus-visible:outline-none"
                >
                    <AppLogoIcon class="size-8" />
                    Meu HUB
                </Link>

                <Button as-child variant="outline" class="h-10">
                    <Link :href="destination">
                        {{ signedIn ? 'Abrir Painel' : 'Entrar' }}
                    </Link>
                </Button>
            </div>
        </header>

        <main
            class="mx-auto flex w-full max-w-content flex-1 flex-col justify-center gap-12 px-4 py-8 md:px-8 md:py-12"
        >
            <section class="grid items-center gap-8 md:grid-cols-2">
                <div class="grid justify-items-start gap-4">
                    <h1 class="text-title font-semibold tracking-tight">
                        Organize ideias. Termine projetos.
                    </h1>
                    <p class="text-component text-secondary-text">
                        Capture ideias em segundos, acompanhe um projeto por vez
                        e registre o que aprendeu ao concluir.
                    </p>
                    <Button as-child class="mt-2 h-10">
                        <Link :href="destination">
                            {{
                                signedIn
                                    ? 'Ir para o Painel'
                                    : 'Entrar no Meu HUB'
                            }}
                            <ArrowRight class="size-4" aria-hidden="true" />
                        </Link>
                    </Button>
                </div>

                <figure class="grid gap-4 rounded-xl border bg-card p-4 sm:p-6">
                    <figcaption class="text-meta text-muted-foreground">
                        Exemplo de projeto ativo no Painel
                    </figcaption>

                    <div class="grid gap-2">
                        <div
                            class="flex flex-wrap items-center justify-between gap-2"
                        >
                            <p class="text-section font-semibold">
                                Publicar o portfólio
                            </p>
                            <HealthBadge status="on_track" />
                        </div>
                        <p class="text-body text-secondary-text">
                            Reunir os melhores trabalhos em uma página.
                        </p>
                    </div>

                    <div
                        class="flex items-start gap-3 rounded-lg border bg-elevated p-3"
                    >
                        <ListTodo
                            class="mt-1 size-4 shrink-0 text-primary"
                            aria-hidden="true"
                        />
                        <div class="grid gap-1">
                            <p class="text-meta text-muted-foreground">
                                Próximo passo
                            </p>
                            <p class="text-body font-medium">
                                Revisar os textos finais
                            </p>
                        </div>
                    </div>

                    <ProgressIndicator :completed="3" :total="8" />
                </figure>
            </section>

            <ul class="grid gap-4 sm:grid-cols-3">
                <li
                    v-for="feature in features"
                    :key="feature.title"
                    class="grid content-start gap-2 rounded-xl border bg-card p-4"
                >
                    <component
                        :is="feature.icon"
                        class="mb-1 size-4 text-primary"
                        aria-hidden="true"
                    />
                    <h2 class="text-component font-semibold">
                        {{ feature.title }}
                    </h2>
                    <p class="text-body text-secondary-text">
                        {{ feature.description }}
                    </p>
                </li>
            </ul>
        </main>
    </div>
</template>
