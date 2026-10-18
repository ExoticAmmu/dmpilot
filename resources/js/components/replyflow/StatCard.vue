<script setup lang="ts">
import { computed } from 'vue';
import { ArrowUpRight, ArrowDownRight } from '@lucide/vue';

const props = withDefaults(
    defineProps<{
        title: string;
        value: string | number;
        delta?: string;
        deltaPositive?: boolean;
        subtitle?: string;
        sparklineData?: number[];
    }>(),
    {
        deltaPositive: true,
        sparklineData: () => [12, 18, 14, 22, 28, 25, 34, 40]
    }
);

// Generate simple SVG path for sparkline
const sparklinePath = computed(() => {
    const data = props.sparklineData;
    if (!data.length) return '';
    const min = Math.min(...data);
    const max = Math.max(...data);
    const range = max - min || 1;
    const width = 100;
    const height = 32;

    const points = data.map((val, idx) => {
        const x = (idx / (data.length - 1)) * width;
        const y = height - ((val - min) / range) * (height - 8) - 4;
        return `${x},${y}`;
    });

    return `M ${points.join(' L ')}`;
});
</script>

<template>
    <div class="relative overflow-hidden rounded-[var(--radius-lg)] border border-[var(--border)] bg-[var(--surface)] p-5 transition-all hover:border-[var(--brand)]/30">
        <div class="flex items-start justify-between">
            <span class="text-xs font-medium text-[var(--text-muted)]">{{ title }}</span>
            <div
                v-if="delta"
                class="inline-flex items-center gap-1 rounded-full px-2 py-0.5 text-xs font-semibold tabular-nums"
                :class="deltaPositive ? 'bg-emerald-500/10 text-emerald-600 dark:text-emerald-400' : 'bg-rose-500/10 text-rose-600 dark:text-rose-400'"
            >
                <component :is="deltaPositive ? ArrowUpRight : ArrowDownRight" class="h-3.5 w-3.5" />
                <span>{{ delta }}</span>
            </div>
        </div>

        <div class="mt-3 flex items-baseline justify-between">
            <div class="text-2xl font-bold tracking-tight text-[var(--text)] tabular-nums">
                {{ value }}
            </div>

            <!-- Mini Sparkline -->
            <svg v-if="sparklineData.length" class="h-8 w-24 overflow-visible" viewBox="0 0 100 32" fill="none">
                <path
                    :d="sparklinePath"
                    stroke="var(--brand)"
                    stroke-width="2"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                />
            </svg>
        </div>

        <p v-if="subtitle" class="mt-2 text-xs text-[var(--text-muted)]">
            {{ subtitle }}
        </p>
    </div>
</template>
