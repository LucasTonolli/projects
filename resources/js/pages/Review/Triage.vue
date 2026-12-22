<script setup lang="ts">
import { Head, Link, setLayoutProps, useForm } from '@inertiajs/vue3';
import { nextTick, ref, useTemplateRef } from 'vue';
import DiscardIdeaForm from '@/components/hub/DiscardIdeaForm.vue';
import EmptyState from '@/components/hub/EmptyState.vue';
import PromoteIdeaForm from '@/components/hub/PromoteIdeaForm.vue';
import ReviewSteps from '@/components/hub/ReviewSteps.vue';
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
import { dashboard } from '@/routes';
import { create as promotionPage } from '@/routes/ideas/promotion';
import { store } from '@/routes/ideas/storage';
import { project } from '@/routes/review';
import type { IdeaListItem } from '@/types/pages/ideas';
import type { ReviewTriageProps } from '@/types/pages/review';

const { idea } = defineProps<ReviewTriageProps>();
setLayoutProps({ title: 'Revisão semanal' });

const heading = useTemplateRef<HTMLHeadingElement>('heading');
const form = useForm({});
const decision = ref<{
    action: 'promote' | 'discard';
    idea: IdeaListItem;
} | null>(null);

function keepIdea() {
    if (idea && !form.processing) {
        form.submit(store(idea.id), { preserveScroll: true });
    }
}

function dismiss() {
    decision.value = null;
    void nextTick(() => heading.value?.focus({ preventScroll: true }));
}
</script>

<template>
    <div class="grid gap-6 md:gap-8">
        <Head title="Triar ideias · Revisão semanal" />
        <ReviewSteps :step="1" />

        <section aria-labelledby="review-triage-title" class="grid gap-3">
            <div class="flex flex-wrap items-start justify-between gap-2">
                <h2
                    id="review-triage-title"
                    ref="heading"
                    tabindex="-1"
                    class="text-section font-semibold"
                >
                    <span class="md:hidden">Triar ideias</span>
                    <span class="hidden md:inline">Caixa de entrada</span>
                </h2>
                <div class="hidden min-w-48 gap-2 md:grid">
                    <p class="text-right text-meta text-muted-foreground">
                        {{ reviewed }}
                        {{ reviewed === 1 ? 'revisada' : 'revisadas' }} ·
                        {{ remaining }}
                        {{ remaining === 1 ? 'restante' : 'restantes' }}
                    </p>
                    <progress
                        :value="reviewed"
                        :max="total || 1"
                        class="h-1 w-full accent-primary"
                        aria-label="Progresso da triagem"
                    />
                </div>
            </div>

            <Card v-if="idea" class="gap-4 p-4 shadow-none md:gap-6 md:p-6">
                <div class="grid gap-3" aria-live="polite">
                    <p class="text-meta font-semibold text-muted-foreground">
                        Ideia {{ position }} de {{ total }}
                    </p>
                    <h3
                        class="text-page font-semibold wrap-break-word md:text-title"
                    >
                        {{ idea.title }}
                    </h3>
                    <div
                        v-if="idea.tags.length || idea.excitement !== null"
                        class="flex flex-wrap items-center gap-2 text-meta text-secondary-text"
                    >
                        <Badge
                            v-for="tag in idea.tags"
                            :key="tag.id"
                            variant="secondary"
                            class="rounded-md bg-elevated text-secondary-text"
                        >
                            {{ tag.name }}
                        </Badge>
                        <span v-if="idea.excitement !== null"
                            >Empolgação {{ idea.excitement }}/3</span
                        >
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3 md:flex md:flex-wrap">
                    <Button
                        type="button"
                        :disabled="form.processing"
                        class="col-span-2 h-10 rounded-lg font-semibold hover:bg-primary-hover"
                        @click="keepIdea"
                    >
                        {{ form.processing ? 'Guardando…' : 'Guardar ideia' }}
                    </Button>
                    <Button
                        v-if="form.processing"
                        type="button"
                        variant="outline"
                        class="h-10 rounded-lg md:hidden"
                        disabled
                        >Promover</Button
                    >
                    <Button
                        v-else
                        variant="outline"
                        class="h-10 rounded-lg shadow-none md:hidden"
                        as-child
                    >
                        <Link
                            :href="
                                promotionPage(idea.id, {
                                    query: { return_to: 'review' },
                                })
                            "
                        >
                            Promover
                        </Link>
                    </Button>
                    <Button
                        type="button"
                        variant="outline"
                        :disabled="form.processing"
                        class="hidden h-10 rounded-lg shadow-none md:inline-flex dark:bg-elevated"
                        @click="decision = { action: 'promote', idea }"
                    >
                        Promover a projeto
                    </Button>
                    <Button
                        type="button"
                        variant="outline"
                        :disabled="form.processing"
                        class="h-10 rounded-lg shadow-none dark:bg-background"
                        @click="decision = { action: 'discard', idea }"
                    >
                        Descartar
                    </Button>
                </div>
            </Card>
            <EmptyState
                v-else
                title="Caixa de entrada vazia"
                description="Você pode seguir para a revisão do projeto."
            />
        </section>

        <div
            class="flex flex-col-reverse gap-3 border-t pt-4 md:flex-row md:justify-between"
        >
            <Button
                variant="outline"
                class="h-10 rounded-lg shadow-none"
                as-child
            >
                <Link :href="dashboard()">Voltar ao Painel</Link>
            </Button>
            <Button
                :variant="idea ? 'outline' : 'default'"
                class="h-10 rounded-lg font-semibold shadow-none"
                as-child
            >
                <Link :href="project()">Revisar o projeto</Link>
            </Button>
        </div>

        <Dialog :open="decision !== null" @update:open="!$event && dismiss()">
            <DialogContent
                v-if="decision"
                :show-close-button="false"
                class="max-h-dvh overflow-y-auto rounded-xl border-input bg-card shadow-none sm:max-w-xl"
            >
                <div class="flex items-start justify-between gap-3">
                    <div class="grid gap-2">
                        <DialogTitle class="text-page font-semibold">{{
                            decision.action === 'promote'
                                ? 'Promover a projeto'
                                : 'Descartar ideia'
                        }}</DialogTitle>
                        <DialogDescription
                            class="wrap-break-word text-secondary-text"
                            >{{ decision.idea.title }}</DialogDescription
                        >
                    </div>
                    <DialogClose v-if="decision.action === 'promote'" as-child>
                        <Button
                            type="button"
                            variant="outline"
                            class="h-10 rounded-lg shadow-none"
                            >Cancelar</Button
                        >
                    </DialogClose>
                </div>
                <PromoteIdeaForm
                    v-if="decision.action === 'promote'"
                    :key="decision.idea.id"
                    :idea="decision.idea"
                    :active-project="activeProject"
                    return-to="review"
                    @promoted="dismiss"
                />
                <DiscardIdeaForm
                    v-else
                    :key="decision.idea.id"
                    :idea-id="decision.idea.id"
                    @discarded="dismiss"
                />
            </DialogContent>
        </Dialog>
    </div>
</template>
