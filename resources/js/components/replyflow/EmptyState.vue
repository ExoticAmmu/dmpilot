<script setup lang="ts">
import { MessageSquare } from '@lucide/vue';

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
 <div class="relative flex h-16 w-16 items-center justify-center rounded-2xl border border-[var(--border)] bg-[var(--surface)]">
 <MessageSquare class="h-8 w-8 text-[var(--brand)]" />
 </div>
 <!-- Secondary tiny accent badge -->
 <div class="absolute -right-1 -top-1 flex h-6 w-6 items-center justify-center rounded-full bg-[var(--coral)] text-white ring-2 ring-[var(--surface)]">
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
 class="inline-flex items-center justify-center rounded-[var(--radius-md)] bg-[var(--brand)] px-4 py-2 text-xs font-semibold text-white transition hover:bg-[var(--brand-600)] focus:outline-none focus:ring-2 focus:ring-[var(--brand)]/30"
 >
 {{ actionLabel }}
 </button>
 <button
 v-if="secondaryLabel"
 type="button"
 @click="$emit('secondary')"
 class="inline-flex items-center justify-center rounded-[var(--radius-md)] border border-[var(--border)] bg-[var(--surface)] px-4 py-2 text-xs font-semibold text-[var(--text)] transition hover:bg-[var(--surface-2)] focus:outline-none"
 >
 {{ secondaryLabel }}
 </button>
 </div>
 </div>
</template>
