<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import {
    Archive,
    ArrowLeft,
    CalendarDays,
    Folder,
    House,
    Inbox,
    PanelsTopLeft,
    Plus,
    Settings,
} from '@lucide/vue';
import { computed } from 'vue';
import QuickCaptureDialog from '@/components/hub/QuickCaptureDialog.vue';
import { Button } from '@/components/ui/button';
import { Toaster } from '@/components/ui/sonner';
import { useCurrentUrl } from '@/composables/useCurrentUrl';
import { useQuickCapture } from '@/composables/useQuickCapture';
import { dashboard } from '@/routes';
import { index as archive } from '@/routes/archive';
import { index as ideas } from '@/routes/ideas';
import { edit as editProfile } from '@/routes/profile';
import { index as projects } from '@/routes/projects';
import { triage } from '@/routes/review';
import type { ProjectsShowProps } from '@/types/pages/projects';

defineOptions({ inheritAttrs: false });

const { title = 'Meu HUB' } = defineProps<{ title?: string }>();

const page = usePage();
const inboxCount = computed(() => page.props.inboxCount);
const projectParent = computed(() => {
    if (page.component !== 'Projects/Show') {
        return null;
    }

    const { project } = page.props as Partial<ProjectsShowProps>;
    return project?.status === 'completed' || project?.status === 'abandoned'
        ? { key: 'archive', label: 'Arquivo', href: archive() }
        : { key: 'dashboard', label: 'Painel', href: dashboard() };
});

const links = [
    { key: 'dashboard', label: 'Painel', shortLabel: 'Painel', icon: House },
    {
        key: 'projects',
        label: 'Projetos',
        shortLabel: 'Projetos',
        icon: Folder,
    },
    { key: 'ideas', label: 'Ideias', shortLabel: 'Ideias', icon: Inbox },
    {
        key: 'review',
        label: 'Revisão semanal',
        shortLabel: 'Revisão',
        icon: CalendarDays,
    },
    { key: 'archive', label: 'Arquivo', shortLabel: 'Arquivo', icon: Archive },
] as const;

const mobileLinks = links.filter((item) => item.key !== 'projects');

const { isOpen, shortcut, openCapture, restoreFocus } = useQuickCapture();
const { isCurrentOrParentUrl } = useCurrentUrl();

function destination(key: (typeof links)[number]['key']) {
    switch (key) {
        case 'dashboard':
            return dashboard();
        case 'projects':
            return projects();
        case 'ideas':
            return ideas();
        case 'archive':
            return archive();
        case 'review':
            return triage();
    }
}

function isActive(key: (typeof links)[number]['key']) {
    if (page.component.startsWith('Review/')) {
        return key === 'review';
    }

    if (projectParent.value) {
        return key === projectParent.value.key;
    }

    const href = destination(key);

    return href !== undefined && isCurrentOrParentUrl(href);
}
</script>

<template>
    <div
        class="min-h-dvh bg-background text-body text-foreground md:pl-sidebar"
    >
        <aside
            class="fixed inset-y-0 left-0 hidden w-sidebar flex-col overflow-y-auto border-r bg-sidebar px-3 py-6 md:flex"
        >
            <Link
                :href="dashboard()"
                class="mx-3 flex items-center gap-3 border-b pb-6 text-section font-semibold"
            >
                <span
                    class="grid size-8 place-items-center rounded-lg bg-elevated text-primary"
                >
                    <PanelsTopLeft class="size-4" aria-hidden="true" />
                </span>
                Meu HUB
            </Link>

            <nav aria-label="Navegação principal" class="mt-6">
                <ul class="grid gap-2">
                    <li
                        v-for="item in links"
                        :key="item.key"
                        :class="{ 'border-t pt-2': item.key === 'review' }"
                    >
                        <component
                            :is="destination(item.key) ? Link : 'span'"
                            :href="destination(item.key)"
                            :aria-disabled="
                                destination(item.key) ? undefined : true
                            "
                            :aria-current="
                                isActive(item.key) ? 'page' : undefined
                            "
                            :class="[
                                'relative flex h-10 items-center gap-3 rounded-lg px-3 text-secondary-text outline-none focus-visible:ring-2 focus-visible:ring-ring',
                                isActive(item.key)
                                    ? 'bg-selected font-semibold text-foreground before:absolute before:inset-y-2 before:left-0 before:w-1 before:rounded-sm before:bg-primary'
                                    : destination(item.key) &&
                                      'hover:bg-elevated',
                            ]"
                        >
                            <component
                                :is="item.icon"
                                :class="[
                                    'size-4',
                                    { 'text-primary': isActive(item.key) },
                                ]"
                                aria-hidden="true"
                            />
                            {{ item.label }}
                        </component>
                        <p
                            v-if="
                                item.key === 'ideas' && inboxCount !== undefined
                            "
                            class="pb-1 pl-12 text-meta text-muted-foreground"
                        >
                            {{ inboxCount }}
                            {{ inboxCount === 1 ? 'ideia' : 'ideias' }} para
                            triar
                        </p>
                    </li>
                </ul>
            </nav>

            <div class="mt-auto px-3 pt-6">
                <div class="border-t pt-4">
                    <Button
                        type="button"
                        variant="outline"
                        class="h-10 w-full justify-start rounded-lg shadow-none dark:bg-elevated dark:hover:bg-selected"
                        @click="openCapture"
                    >
                        <Plus class="text-primary" aria-hidden="true" />
                        Capturar ideia
                    </Button>
                </div>
            </div>
        </aside>

        <div class="px-4 md:px-8">
            <div class="mx-auto max-w-content">
                <header
                    v-if="projectParent"
                    class="border-b py-4 md:border-b-0 md:pt-6 md:pb-0"
                >
                    <Link
                        :href="projectParent.href"
                        class="inline-flex min-h-10 items-center gap-2 rounded-lg font-semibold text-secondary-text outline-none hover:text-primary focus-visible:ring-2 focus-visible:ring-ring"
                    >
                        <ArrowLeft class="size-4" aria-hidden="true" />
                        {{ projectParent.label }}
                    </Link>
                </header>
                <header
                    v-else
                    class="md:flex md:items-center md:justify-between md:gap-4 md:border-b md:pt-6 md:pb-8"
                >
                    <div
                        class="flex items-center justify-between border-b py-4 md:hidden"
                    >
                        <Link
                            :href="dashboard()"
                            class="flex items-center gap-3 font-semibold"
                        >
                            <span
                                class="grid size-8 place-items-center rounded-lg bg-elevated text-primary"
                            >
                                <PanelsTopLeft
                                    class="size-4"
                                    aria-hidden="true"
                                />
                            </span>
                            Meu HUB
                        </Link>
                        <Button variant="ghost" size="icon-lg" as-child>
                            <Link
                                :href="editProfile()"
                                aria-label="Configurações da conta"
                            >
                                <Settings aria-hidden="true" />
                            </Link>
                        </Button>
                    </div>
                    <div class="grid gap-2">
                        <h1
                            class="pt-3 text-title font-semibold md:pt-0 md:text-page"
                        >
                            {{ title }}
                        </h1>
                        <p
                            v-if="page.component === 'Archive/Index'"
                            class="hidden text-secondary-text md:block"
                        >
                            Projetos encerrados e aprendizados registrados.
                        </p>
                    </div>
                    <div class="hidden items-center gap-2 md:flex">
                        <Button variant="ghost" size="icon-lg" as-child>
                            <Link
                                :href="editProfile()"
                                aria-label="Configurações da conta"
                            >
                                <Settings aria-hidden="true" />
                            </Link>
                        </Button>
                        <Button
                            type="button"
                            variant="outline"
                            class="h-10 rounded-lg text-secondary-text shadow-none dark:bg-sidebar dark:hover:bg-elevated"
                            aria-keyshortcuts="Control+K Meta+K"
                            @click="openCapture"
                        >
                            Comandos
                            <kbd
                                class="rounded-md bg-elevated px-2 py-1 font-sans text-meta"
                                >{{ shortcut }}</kbd
                            >
                        </Button>
                    </div>
                </header>

                <main class="mb-12 pt-4 pb-12 md:mb-0 md:pt-6">
                    <slot />
                </main>
            </div>
        </div>

        <nav
            aria-label="Navegação principal"
            class="fixed inset-x-0 bottom-0 z-30 grid grid-cols-5 items-start border-t bg-sidebar px-1 pt-2 pb-[max(--spacing(3),env(safe-area-inset-bottom))] md:hidden"
        >
            <template v-for="item in mobileLinks" :key="item.key">
                <button
                    v-if="item.key === 'review'"
                    type="button"
                    class="flex min-w-0 flex-col items-center gap-1 rounded-lg text-meta font-semibold outline-none focus-visible:ring-2 focus-visible:ring-ring"
                    @click="openCapture"
                >
                    <span
                        class="grid size-10 place-items-center rounded-xl bg-primary text-primary-foreground"
                    >
                        <Plus class="size-4" aria-hidden="true" />
                    </span>
                    Capturar
                </button>
                <component
                    :is="destination(item.key) ? Link : 'span'"
                    :href="destination(item.key)"
                    :aria-disabled="destination(item.key) ? undefined : true"
                    :aria-current="isActive(item.key) ? 'page' : undefined"
                    :class="[
                        'flex min-w-0 flex-col items-center gap-1 rounded-lg py-1 text-meta outline-none focus-visible:ring-2 focus-visible:ring-ring',
                        isActive(item.key)
                            ? 'font-semibold text-primary'
                            : 'text-secondary-text',
                    ]"
                >
                    <span
                        :class="[
                            'grid h-8 w-12 place-items-center rounded-lg',
                            { 'bg-selected': isActive(item.key) },
                        ]"
                    >
                        <component
                            :is="item.icon"
                            class="size-4"
                            aria-hidden="true"
                        />
                    </span>
                    {{ item.shortLabel }}
                </component>
            </template>
        </nav>

        <QuickCaptureDialog v-model:open="isOpen" @closed="restoreFocus" />
        <Toaster theme="dark" position="top-center" />
    </div>
</template>
