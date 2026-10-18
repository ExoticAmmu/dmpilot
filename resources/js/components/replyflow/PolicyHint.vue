<script setup lang="ts">
import { ref } from 'vue';
import { Info, HelpCircle } from '@lucide/vue';

withDefaults(
    defineProps<{
        title: string;
        description: string;
        ruleType?: '24h-window' | 'professional-account' | 'human-agent' | 'custom';
        learnMoreUrl?: string;
    }>(),
    {
        ruleType: '24h-window'
    }
);

const isOpen = ref(false);
</script>

<template>
    <div class="relative inline-block text-left">
        <button
            type="button"
            class="inline-flex items-center text-[var(--text-muted)] transition-colors hover:text-[var(--brand)] focus:outline-none"
            @mouseenter="isOpen = true"
            @mouseleave="isOpen = false"
            @click="isOpen = !isOpen"
            aria-label="Instagram policy explanation"
        >
            <HelpCircle class="h-4 w-4" />
        </button>

        <!-- Popover Card -->
        <transition
            enter-active-class="transition duration-150 ease-out"
            enter-from-class="opacity-0 translate-y-1"
            enter-to-class="opacity-100 translate-y-0"
            leave-active-class="transition duration-100 ease-in"
            leave-from-class="opacity-100 translate-y-0"
            leave-to-class="opacity-0 translate-y-1"
        >
            <div
                v-if="isOpen"
                class="absolute bottom-full left-1/2 z-50 mb-2 w-72 -translate-x-1/2 rounded-[var(--radius-md)] border border-[var(--border)] bg-[var(--surface)] p-3.5 shadow-lg"
            >
                <div class="flex items-start gap-2.5">
                    <div class="mt-0.5 rounded-full bg-[var(--brand)]/10 p-1 text-[var(--brand)]">
                        <Info class="h-3.5 w-3.5" />
                    </div>
                    <div class="flex-1 text-xs">
                        <h4 class="font-semibold text-[var(--text)]">{{ title }}</h4>
                        <p class="mt-1 text-[var(--text-muted)] leading-relaxed">{{ description }}</p>
                        <a
                            v-if="learnMoreUrl"
                            :href="learnMoreUrl"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="mt-2 inline-block font-medium text-[var(--brand)] hover:underline"
                        >
                            Meta Platform Policy →
                        </a>
                    </div>
                </div>
            </div>
        </transition>
    </div>
</template>
