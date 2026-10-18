<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import EmptyState from '@/components/replyflow/EmptyState.vue';
import PolicyHint from '@/components/replyflow/PolicyHint.vue';
import { Radio, Plus } from '@lucide/vue';
</script>

<template>
    <AppLayout>
        <div class="space-y-6">
            <div class="flex items-center justify-between">
                <div>
                    <div class="flex items-center gap-2">
                        <h1 class="text-2xl font-bold tracking-tight text-[var(--text)]">Broadcasts</h1>
                        <PolicyHint
                            title="Meta Broadcast Policy"
                            description="Broadcast messages can only be sent to users who have interacted with your account within the past 24 hours, or using approved Meta Recurring Notifications."
                        />
                    </div>
                    <p class="text-xs text-[var(--text-muted)] mt-1">Send targeted outbound updates to eligible segments.</p>
                </div>
                <button class="inline-flex items-center gap-1.5 rounded-[var(--radius-md)] bg-[var(--brand)] px-4 py-2 text-xs font-semibold text-white shadow-sm hover:bg-[var(--brand-600)]">
                    <Plus class="h-3.5 w-3.5" />
                    <span>New Broadcast</span>
                </button>
            </div>

            <EmptyState
                title="No broadcast campaigns created yet"
                description="Draft an outbound message campaign to notify your followers about fresh drops, live events, or exclusive flash sales."
                action-label="Create Broadcast"
            />
        </div>
    </AppLayout>
</template>
