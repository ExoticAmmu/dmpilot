<script setup lang="ts">
withDefaults(
    defineProps<{
        title: string;
        description: string;
        actionLabel?: string;
        secondaryLabel?: string;
    }>(),
    {}
);

defineEmits<{
    (e: 'action'): void;
    (e: 'secondary'): void;
}>();
</script>

<template>
    <div class="flex flex-col items-center justify-center rounded-[var(--radius-lg)] border border-dashed border-[var(--border)] bg-[var(--surface)]/50 px-6 py-12 text-center">
        <!-- Geometric SVG Composition in Brand Tints -->
        <div class="relative mb-5 flex h-20 w-20 items-center justify-center">
            <div class="absolute inset-0 rounded-full bg-[var(--brand)]/10 blur-xl"></div>
            <div class="relative flex h-16 w-16 items-center justify-center rounded-2xl border border-[var(--border)] bg-[var(--surface)] shadow-sm">
                <svg class="h-8 w-8 text-[var(--brand)]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 8.25h9m-9 3H12m-9.75 1.51c0 1.6 1.123 2.994 2.707 3.227 1.129.166 2.27.293 3.423.379.35.026.67.21.865.501L12 21l2.755-4.133a1.14 1.14 0 0 1 .865-.501 48.172 48.172 0 0 0 3.423-.379c1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0 0 12 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v7.518Z" />
                </svg>
            </div>
            <!-- Secondary tiny accent badge -->
            <div class="absolute -right-1 -top-1 flex h-6 w-6 items-center justify-center rounded-full bg-[var(--coral)] text-white shadow-sm ring-2 ring-[var(--surface)]">
                <span class="text-xs font-bold">+</span>
            </div>
        </div>

        <h3 class="text-base font-semibold text-[var(--text)]">{{ title }}</h3>
        <p class="mx-auto mt-1 max-w-sm text-xs text-[var(--text-muted)] leading-relaxed">
            {{ description }}
        </p>

        <div v-if="actionLabel || secondaryLabel" class="mt-6 flex items-center gap-3">
            <button
                v-if="actionLabel"
                type="button"
                @click="$emit('action')"
                class="inline-flex items-center justify-center rounded-[var(--radius-md)] bg-[var(--brand)] px-4 py-2 text-xs font-semibold text-white shadow-sm transition hover:bg-[var(--brand-600)] focus:outline-none focus:ring-2 focus:ring-[var(--brand)]/30"
            >
                {{ actionLabel }}
            </button>
            <button
                v-if="secondaryLabel"
                type="button"
                @click="$emit('secondary')"
                class="inline-flex items-center justify-center rounded-[var(--radius-md)] border border-[var(--border)] bg-[var(--surface)] px-4 py-2 text-xs font-semibold text-[var(--text)] shadow-sm transition hover:bg-[var(--surface-2)] focus:outline-none"
            >
                {{ secondaryLabel }}
            </button>
        </div>
    </div>
</template>
