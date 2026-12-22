<script setup lang="ts">
import { Check } from '@lucide/vue';

defineProps<{ step: 1 | 2 | 3 }>();

const steps = ['Triar ideias', 'Revisar o projeto', 'Concluir revisão'];
</script>

<template>
    <div class="grid gap-2">
        <p
            class="text-body font-semibold text-primary md:font-normal md:text-secondary-text"
        >
            Etapa {{ step }} de {{ steps.length }}
        </p>
        <ol aria-label="Etapas da revisão" class="grid grid-cols-3 gap-2">
            <li
                v-for="(label, position) in steps"
                :key="label"
                :aria-current="step === position + 1 ? 'step' : undefined"
                class="h-1 rounded-lg md:flex md:h-auto md:min-h-10 md:items-center md:gap-2 md:border md:px-3 md:py-2"
                :class="[
                    position < step ? 'bg-primary' : 'bg-border',
                    step === position + 1
                        ? 'md:border-input md:bg-elevated md:font-semibold md:text-foreground'
                        : 'md:bg-sidebar md:text-secondary-text',
                ]"
            >
                <span
                    class="hidden size-6 shrink-0 place-items-center rounded-full text-meta font-semibold md:grid"
                    :class="
                        step === position + 1
                            ? 'bg-primary text-primary-foreground'
                            : 'bg-elevated text-muted-foreground'
                    "
                >
                    <Check
                        v-if="position + 1 < step"
                        class="size-4 text-success"
                        aria-hidden="true"
                    />
                    <template v-else>{{ position + 1 }}</template>
                </span>
                <span class="sr-only md:not-sr-only">{{ label }}</span>
                <span v-if="position + 1 < step" class="sr-only"
                    >concluída</span
                >
            </li>
        </ol>
    </div>
</template>
