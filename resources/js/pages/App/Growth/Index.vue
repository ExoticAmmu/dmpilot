<script setup lang="ts">
import { ref } from 'vue';
import AppLayout from '@/layouts/AppLayout.vue';
import CopyField from '@/components/replyflow/CopyField.vue';
import { Sprout, QrCode, Link2, MessageSquare, Plus } from '@lucide/vue';

const igMeLink = ref('https://ig.me/m/aanya.designs?ref=creator_festive');
</script>

<template>
    <AppLayout>
        <div class="space-y-6 max-w-5xl">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-[var(--text)]">Growth Tools</h1>
                <p class="text-xs text-[var(--text-muted)] mt-1">Generate ig.me click-to-chat links, QR codes, ice breakers, and persistent menus.</p>
            </div>

            <!-- Growth Cards Grid -->
            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                <!-- ig.me Links & QR Generator -->
                <div class="rounded-[var(--radius-lg)] border border-[var(--border)] bg-[var(--surface)] p-6 space-y-4">
                    <div class="flex items-center gap-3">
                        <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-violet-500/10 text-[var(--brand)]">
                            <Link2 class="h-5 w-5" />
                        </div>
                        <div>
                            <h3 class="text-sm font-bold text-[var(--text)]">ig.me Click-to-Chat Link</h3>
                            <p class="text-xs text-[var(--text-muted)]">Direct followers into an automated sequence from your bio or stories.</p>
                        </div>
                    </div>

                    <CopyField
                        label="Campaign ig.me Link"
                        :value="igMeLink"
                        help-text="Tapping this link automatically launches the festive lookbook flow."
                    />
                </div>

                <!-- Ice Breakers -->
                <div class="rounded-[var(--radius-lg)] border border-[var(--border)] bg-[var(--surface)] p-6 space-y-4">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-500/10 text-emerald-600 dark:text-emerald-400">
                                <MessageSquare class="h-5 w-5" />
                            </div>
                            <div>
                                <h3 class="text-sm font-bold text-[var(--text)]">Ice Breakers</h3>
                                <p class="text-xs text-[var(--text-muted)]">FAQs shown to first-time direct messagers.</p>
                            </div>
                        </div>
                        <button class="inline-flex items-center gap-1 rounded bg-[var(--brand)]/10 px-2 py-1 text-xs font-semibold text-[var(--brand)]">
                            <Plus class="h-3 w-3" />
                            <span>Add</span>
                        </button>
                    </div>

                    <div class="space-y-2">
                        <div class="rounded-[var(--radius-md)] border border-[var(--border)] bg-[var(--surface-2)] p-2.5 text-xs text-[var(--text)] flex justify-between">
                            <span>👗 "What is in the new Bridal Collection?"</span>
                            <span class="text-[10px] text-[var(--brand)] font-semibold">Flow: GUIDE</span>
                        </div>
                        <div class="rounded-[var(--radius-md)] border border-[var(--border)] bg-[var(--surface-2)] p-2.5 text-xs text-[var(--text)] flex justify-between">
                            <span>📦 "How can I track my existing order?"</span>
                            <span class="text-[10px] text-[var(--brand)] font-semibold">Flow: Order status</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
