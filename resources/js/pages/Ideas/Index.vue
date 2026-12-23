<script setup lang="ts">
import { Head, Link, router, setLayoutProps, useForm } from '@inertiajs/vue3';
import {
    ArrowRight,
    ChevronRight,
    ListFilter,
    MoreHorizontal,
    X,
} from '@lucide/vue';
import { useMediaQuery } from '@vueuse/core';
import { computed, nextTick, ref, useTemplateRef } from 'vue';
import DiscardIdeaForm from '@/components/hub/DiscardIdeaForm.vue';
import EmptyState from '@/components/hub/EmptyState.vue';
import PromoteIdeaForm from '@/components/hub/PromoteIdeaForm.vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card } from '@/components/ui/card';
import {
    Dialog,
    DialogClose,
    DialogContent,
    DialogDescription,
    DialogTitle,
} from '@/components/ui/dialog';
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuItem,
    DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
import { decided, index } from '@/routes/ideas';
import { create as promotionPage } from '@/routes/ideas/promotion';
import { store as storeIdea } from '@/routes/ideas/storage';
import type { IdeaListItem, IdeasIndexProps } from '@/types/pages/ideas';

const props = defineProps<IdeasIndexProps>();
setLayoutProps({ title: 'Ideias' });

const desktop = useMediaQuery('(min-width: 48rem)');
const inboxHeading = useTemplateRef<HTMLHeadingElement>('inboxHeading');
const showStored = ref(false);
const showFilters = ref(false);
const filtering = ref(false);
const modal = ref<{ kind: 'promote' | 'discard'; idea: IdeaListItem } | null>(
    null,
);
const storageForm = useForm({});
const storingIdeaId = ref<number | null>(null);

const focusIdea = computed(() => props.inbox[0]);
const remainingIdeas = computed(() => props.inbox.slice(1));
const visibleStored = computed(() =>
    showStored.value ? props.stored : props.stored.slice(0, 3),
);
const dateFormat = new Intl.DateTimeFormat('pt-BR', { dateStyle: 'medium' });

function captureDate(value: string) {
    const date = dateFormat.format(new Date(value));

    return date === dateFormat.format(new Date()) ? 'Hoje' : date;
}

function changeFilter(filter: 'tag' | 'excitement', value: unknown) {
    if (typeof value !== 'string' || filtering.value) {
        return;
    }

    const query = {
        ...props.filters,
        [filter]: value === 'all' ? null : value,
    };
    router.get(
        index(),
        {
            tag: query.tag ?? undefined,
            excitement: query.excitement ?? undefined,
        },
        {
            preserveState: true,
            preserveScroll: true,
            onStart: () => {
                filtering.value = true;
            },
            onFinish: () => {
                filtering.value = false;
            },
        },
    );
}

function keepIdea(idea: IdeaListItem) {
    if (storageForm.processing || storingIdeaId.value !== null) {
        return;
    }

    storageForm.submit(storeIdea(idea.id), {
        preserveScroll: true,
        onStart: () => {
            storingIdeaId.value = idea.id;
        },
        onFinish: () => {
            storingIdeaId.value = null;
        },
    });
}

function promote(idea: IdeaListItem) {
    if (desktop.value) {
        modal.value = { kind: 'promote', idea };
        return;
    }

    router.visit(promotionPage(idea.id));
}

function dismissModal() {
    modal.value = null;
    void nextTick(() => inboxHeading.value?.focus({ preventScroll: true }));
}
</script>

<template>
    <div class="grid gap-6">
        <Head title="Ideias" />

        <section class="grid gap-3" aria-labelledby="ideas-inbox-title">
            <div class="flex items-center gap-3">
                <h2
                    id="ideas-inbox-title"
                    ref="inboxHeading"
                    tabindex="-1"
                    class="text-section font-semibold"
                >
                    Caixa de entrada
                </h2>
                <Badge
                    variant="secondary"
                    class="rounded-md bg-elevated px-3 text-meta text-secondary-text"
                >
                    {{ inbox.length }}
                </Badge>
            </div>

            <Card
                v-if="focusIdea"
                class="gap-4 p-4 shadow-none md:gap-6 md:p-6"
            >
                <div class="grid gap-2">
                    <h3 class="text-section font-semibold wrap-break-word">
                        {{ focusIdea.title }}
                    </h3>
                    <div
                        class="flex flex-wrap items-center gap-x-3 gap-y-2 text-meta text-secondary-text"
                    >
                        <time
                            class="hidden md:inline"
                            :datetime="focusIdea.capturedAt"
                            >{{ captureDate(focusIdea.capturedAt) }}</time
                        >
                        <span
                            v-for="tag in focusIdea.tags"
                            :key="tag.id"
                            class="rounded-md bg-elevated px-2 py-1 md:bg-transparent md:p-0"
                        >
                            {{ tag.name }}
                        </span>
                        <span v-if="focusIdea.excitement !== null"
                            >Empolgação {{ focusIdea.excitement }}/3</span
                        >
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3 md:flex md:flex-wrap">
                    <Button
                        type="button"
                        class="col-span-2 h-10 rounded-lg font-semibold hover:bg-primary-hover"
                        :disabled="storageForm.processing"
                        @click="promote(focusIdea)"
                    >
                        Promover a projeto
                    </Button>
                    <Button
                        type="button"
                        variant="outline"
                        class="h-10 rounded-lg font-semibold shadow-none dark:bg-elevated"
                        :disabled="storageForm.processing"
                        @click="keepIdea(focusIdea)"
                    >
                        {{
                            storingIdeaId === focusIdea.id
                                ? 'Guardando…'
                                : 'Guardar'
                        }}
                    </Button>
                    <Button
                        type="button"
                        variant="outline"
                        class="h-10 rounded-lg font-semibold shadow-none dark:bg-background"
                        :disabled="storageForm.processing"
                        @click="modal = { kind: 'discard', idea: focusIdea }"
                    >
                        Descartar
                    </Button>
                </div>
            </Card>
            <EmptyState v-else title="Caixa de entrada vazia" />

            <ul
                v-if="remainingIdeas.length"
                aria-label="Outras ideias na caixa de entrada"
                class="divide-y rounded-xl border bg-card px-4 md:bg-sidebar"
            >
                <li
                    v-for="idea in remainingIdeas"
                    :key="idea.id"
                    class="flex min-w-0 items-center justify-between gap-3 py-2"
                >
                    <div class="grid min-w-0 gap-1">
                        <h3 class="text-component font-medium wrap-break-word">
                            {{ idea.title }}
                        </h3>
                        <div
                            v-if="idea.tags.length || idea.excitement !== null"
                            class="flex flex-wrap items-center gap-x-3 gap-y-1 text-meta text-secondary-text"
                        >
                            <span v-for="tag in idea.tags" :key="tag.id">{{
                                tag.name
                            }}</span>
                            <span v-if="idea.excitement !== null"
                                >Empolgação {{ idea.excitement }}/3</span
                            >
                        </div>
                    </div>
                    <span
                        v-if="storingIdeaId === idea.id"
                        class="shrink-0 text-meta text-muted-foreground"
                        role="status"
                        >Guardando…</span
                    >
                    <DropdownMenu v-else>
                        <DropdownMenuTrigger as-child>
                            <Button
                                type="button"
                                variant="ghost"
                                size="icon-lg"
                                class="text-secondary-text"
                                :disabled="storageForm.processing"
                                :aria-label="`Ações para ${idea.title}`"
                            >
                                <MoreHorizontal aria-hidden="true" />
                            </Button>
                        </DropdownMenuTrigger>
                        <DropdownMenuContent align="end">
                            <DropdownMenuItem @select="promote(idea)"
                                >Promover a projeto</DropdownMenuItem
                            >
                            <DropdownMenuItem @select="keepIdea(idea)"
                                >Guardar</DropdownMenuItem
                            >
                            <DropdownMenuItem
                                @select="modal = { kind: 'discard', idea }"
                                >Descartar</DropdownMenuItem
                            >
                        </DropdownMenuContent>
                    </DropdownMenu>
                </li>
            </ul>
        </section>

        <section class="grid gap-3" aria-labelledby="ideas-stored-title">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div class="flex flex-wrap items-center gap-3">
                    <h2
                        id="ideas-stored-title"
                        class="text-section font-semibold"
                    >
                        Guardadas
                    </h2>
                    <span class="text-meta text-muted-foreground"
                        >{{ storedCount }}
                        {{ storedCount === 1 ? 'ideia' : 'ideias' }}</span
                    >
                </div>
                <Button
                    type="button"
                    variant="ghost"
                    size="icon-lg"
                    class="text-primary md:hidden"
                    aria-label="Filtros das ideias guardadas"
                    aria-controls="stored-idea-filters"
                    :aria-expanded="showFilters"
                    @click="showFilters = !showFilters"
                >
                    <ListFilter aria-hidden="true" />
                </Button>

                <div
                    id="stored-idea-filters"
                    class="w-full flex-wrap gap-3 md:flex md:w-auto"
                    :class="showFilters ? 'flex' : 'hidden'"
                >
                    <Select
                        :model-value="
                            filters.tag === null ? 'all' : String(filters.tag)
                        "
                        :disabled="filtering"
                        @update:model-value="changeFilter('tag', $event)"
                    >
                        <SelectTrigger
                            aria-label="Filtrar por tag"
                            class="rounded-lg data-[size=default]:h-10"
                        >
                            <SelectValue />
                        </SelectTrigger>
                        <SelectContent>
                            <SelectItem value="all">Todas as tags</SelectItem>
                            <SelectItem
                                v-for="tag in tags"
                                :key="tag.id"
                                :value="String(tag.id)"
                                >{{ tag.name }}</SelectItem
                            >
                        </SelectContent>
                    </Select>
                    <Select
                        :model-value="
                            filters.excitement === null
                                ? 'all'
                                : String(filters.excitement)
                        "
                        :disabled="filtering"
                        @update:model-value="changeFilter('excitement', $event)"
                    >
                        <SelectTrigger
                            aria-label="Filtrar por empolgação"
                            class="rounded-lg data-[size=default]:h-10"
                        >
                            <SelectValue />
                        </SelectTrigger>
                        <SelectContent>
                            <SelectItem value="all">Empolgação</SelectItem>
                            <SelectItem
                                v-for="level in 3"
                                :key="level"
                                :value="String(level)"
                                >{{ level }}/3</SelectItem
                            >
                        </SelectContent>
                    </Select>
                </div>
            </div>

            <ul
                v-if="stored.length"
                class="grid gap-3 md:gap-0 md:divide-y md:rounded-xl md:border md:bg-sidebar md:px-4"
            >
                <li
                    v-for="(idea, position) in visibleStored"
                    :key="idea.id"
                    class="flex min-w-0 items-start justify-between gap-3 rounded-xl border bg-card p-4 md:grid md:grid-cols-12 md:items-center md:rounded-none md:border-0 md:bg-transparent md:px-1 md:py-1"
                    :class="{ 'max-md:hidden': position === 2 && !showStored }"
                >
                    <div class="grid min-w-0 gap-2 md:contents">
                        <h3
                            class="text-component font-semibold wrap-break-word md:col-span-6"
                        >
                            {{ idea.title }}
                        </h3>
                        <div
                            class="flex flex-wrap items-center gap-2 text-meta text-secondary-text md:col-span-3"
                        >
                            <span
                                v-for="tag in idea.tags"
                                :key="tag.id"
                                class="rounded-md bg-elevated px-2 py-1 md:bg-transparent md:p-0"
                                >{{ tag.name }}</span
                            >
                            <span
                                v-if="idea.excitement !== null"
                                class="md:hidden"
                                >Empolgação {{ idea.excitement }}/3</span
                            >
                        </div>
                        <p
                            class="hidden text-meta text-muted-foreground md:col-span-2 md:block"
                        >
                            <template v-if="idea.excitement !== null"
                                >Empolgação {{ idea.excitement }}/3</template
                            >
                        </p>
                    </div>
                    <DropdownMenu>
                        <DropdownMenuTrigger as-child>
                            <Button
                                type="button"
                                variant="ghost"
                                size="icon-lg"
                                class="text-secondary-text md:justify-self-end"
                                :aria-label="`Ações para ${idea.title}`"
                            >
                                <ChevronRight
                                    class="md:hidden"
                                    aria-hidden="true"
                                />
                                <MoreHorizontal
                                    class="hidden md:block"
                                    aria-hidden="true"
                                />
                            </Button>
                        </DropdownMenuTrigger>
                        <DropdownMenuContent align="end">
                            <DropdownMenuItem @select="promote(idea)"
                                >Promover a projeto</DropdownMenuItem
                            >
                            <DropdownMenuItem
                                @select="modal = { kind: 'discard', idea }"
                                >Descartar</DropdownMenuItem
                            >
                        </DropdownMenuContent>
                    </DropdownMenu>
                </li>
            </ul>
            <EmptyState
                v-else
                :title="
                    storedCount
                        ? 'Nenhuma ideia corresponde aos filtros'
                        : 'Nenhuma ideia guardada'
                "
            />

            <div class="flex flex-wrap items-center justify-between gap-3">
                <Button
                    v-if="stored.length > 2"
                    type="button"
                    variant="link"
                    class="h-10 px-0"
                    :class="{ 'md:hidden': stored.length === 3 && !showStored }"
                    :aria-expanded="showStored"
                    @click="showStored = !showStored"
                >
                    {{
                        showStored ? 'Mostrar menos' : 'Ver todas as guardadas'
                    }}
                    <ArrowRight class="hidden md:block" aria-hidden="true" />
                </Button>
                <Link
                    :href="decided()"
                    class="ml-auto inline-flex min-h-10 items-center gap-2 rounded-lg text-secondary-text outline-none hover:text-primary focus-visible:ring-2 focus-visible:ring-ring"
                >
                    Descartadas e promovidas
                    <ChevronRight class="size-4" aria-hidden="true" />
                </Link>
            </div>
        </section>

        <Dialog :open="modal !== null" @update:open="!$event && dismissModal()">
            <DialogContent
                v-if="modal"
                :show-close-button="false"
                class="max-h-dvh overflow-y-auto rounded-xl border-input bg-card shadow-none sm:max-w-xl"
            >
                <div class="flex items-start justify-between gap-3">
                    <div class="grid gap-2">
                        <DialogTitle class="text-page font-semibold">{{
                            modal.kind === 'promote'
                                ? 'Promover a projeto'
                                : 'Descartar ideia'
                        }}</DialogTitle>
                        <DialogDescription
                            class="wrap-break-word text-secondary-text"
                            >{{ modal.idea.title }}</DialogDescription
                        >
                    </div>
                    <DialogClose as-child>
                        <Button
                            type="button"
                            variant="outline"
                            size="icon-lg"
                            class="rounded-lg shadow-none"
                            aria-label="Fechar"
                        >
                            <X aria-hidden="true" />
                        </Button>
                    </DialogClose>
                </div>
                <PromoteIdeaForm
                    v-if="modal.kind === 'promote'"
                    :key="modal.idea.id"
                    :idea="modal.idea"
                    :active-project="activeProject"
                    @promoted="dismissModal"
                />
                <DiscardIdeaForm
                    v-else
                    :key="modal.idea.id"
                    :idea-id="modal.idea.id"
                    @discarded="dismissModal"
                />
            </DialogContent>
        </Dialog>
    </div>
</template>
