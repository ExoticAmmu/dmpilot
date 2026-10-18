<script setup lang="ts">
import { ref } from 'vue';
import { Copy, Check } from '@lucide/vue';

const props = defineProps<{
    value: string;
    label?: string;
    helpText?: string;
    readOnly?: boolean;
}>();

const copied = ref(false);

const handleCopy = async () => {
    try {
        await navigator.clipboard.writeText(props.value);
        copied.value = true;
        setTimeout(() => {
            copied.value = false;
        }, 2000);
    } catch {
        // Fallback
    }
};
</script>

<template>
    <div class="space-y-1.5">
        <label v-if="label" class="block text-xs font-medium text-[var(--text)]">{{ label }}</label>
        <div class="flex rounded-[var(--radius-md)] border border-[var(--border)] bg-[var(--surface-2)] shadow-sm focus-within:border-[var(--brand)]">
            <input
                type="text"
                :value="value"
                readonly
                class="flex-1 bg-transparent px-3 py-2 text-xs font-mono text-[var(--text)] outline-none"
            />
            <button
                type="button"
                @click="handleCopy"
                class="inline-flex items-center gap-1.5 border-l border-[var(--border)] px-3 text-xs font-medium text-[var(--text-muted)] transition hover:bg-[var(--surface)] hover:text-[var(--text)]"
            >
                <component :is="copied ? Check : Copy" class="h-3.5 w-3.5" :class="copied ? 'text-emerald-500' : ''" />
                <span>{{ copied ? 'Copied' : 'Copy' }}</span>
            </button>
        </div>
        <p v-if="helpText" class="text-[11px] text-[var(--text-muted)]">{{ helpText }}</p>
    </div>
</template>
