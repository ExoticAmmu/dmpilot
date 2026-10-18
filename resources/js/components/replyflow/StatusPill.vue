<script setup lang="ts">
import { computed } from 'vue';

const props = withDefaults(
    defineProps<{
        status: string;
        variant?: 'live' | 'draft' | 'paused' | 'archived' | 'connected' | 'expiring' | 'error' | 'sent' | 'delivered' | 'read' | 'failed' | 'active' | 'custom';
        pulse?: boolean;
        customClass?: string;
    }>(),
    {
        variant: 'active',
        pulse: false
    }
);

const styles = computed(() => {
    switch (props.variant) {
        case 'live':
        case 'connected':
        case 'active':
        case 'read':
            return {
                bg: 'bg-emerald-500/10 dark:bg-emerald-500/20',
                text: 'text-emerald-700 dark:text-emerald-400',
                border: 'border-emerald-500/20',
                dot: 'bg-emerald-500'
            };
        case 'expiring':
        case 'paused':
        case 'delivered':
            return {
                bg: 'bg-amber-500/10 dark:bg-amber-500/20',
                text: 'text-amber-700 dark:text-amber-400',
                border: 'border-amber-500/20',
                dot: 'bg-amber-500'
            };
        case 'error':
        case 'failed':
            return {
                bg: 'bg-rose-500/10 dark:bg-rose-500/20',
                text: 'text-rose-700 dark:text-rose-400',
                border: 'border-rose-500/20',
                dot: 'bg-rose-500'
            };
        case 'draft':
        case 'archived':
        case 'sent':
        default:
            return {
                bg: 'bg-slate-500/10 dark:bg-slate-500/20',
                text: 'text-slate-700 dark:text-slate-300',
                border: 'border-slate-500/20',
                dot: 'bg-slate-400'
            };
    }
});
</script>

<template>
    <span
        class="inline-flex items-center gap-1.5 rounded-full border px-2.5 py-0.5 text-xs font-semibold tracking-wide capitalize"
        :class="[styles.bg, styles.text, styles.border, customClass]"
    >
        <span
            class="h-1.5 w-1.5 rounded-full"
            :class="[styles.dot, pulse ? 'animate-pulse' : '']"
        />
        <span>{{ status }}</span>
    </span>
</template>
