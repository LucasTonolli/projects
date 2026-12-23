<script setup lang="ts">
import type { HTMLAttributes } from 'vue';

defineOptions({
    inheritAttrs: false,
});

defineProps<{
    className?: HTMLAttributes['class'];
}>();
</script>

<template>
    <img
        src="/favicon.svg"
        alt=""
        width="64"
        height="64"
        :class="className"
        v-bind="$attrs"
    />
</template>
