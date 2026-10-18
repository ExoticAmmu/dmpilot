<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { Activity, ArrowLeft, CheckCircle2, AlertTriangle, ShieldCheck, MessageSquare, Users, Database } from '@lucide/vue';
import InstagramIcon from '@/components/icons/InstagramIcon.vue';
import AppLayout from '@/layouts/AppLayout.vue';

interface WebhookItem {
    id: number;
    event_type: string | null;
    signature_valid: boolean;
    status: string;
    received_at: string | null;
}

interface AccountHealth {
    id: number;
    name: string;
    username: string;
    account_type: string;
    status: string;
    webhook_subscribed: boolean;
    token_expires_at: string | null;
    expires_in_days: number | null;
    last_webhook_at: string | null;
    total_contacts: number;
    total_messages: number;
    total_conversations: number;
}

interface Props {
    account: AccountHealth;
    recent_webhooks: WebhookItem[];
}

defineProps<Props>();
</script>

<template>
    <AppLayout>
        <Head :title="`Health Diagnostics – @${account.username}`" />

        <div class="flex flex-1 flex-col gap-6 p-6">
            <!-- Navigation Header -->
            <div class="flex items-center justify-between">
                <Link
                    href="/app/instagram"
                    class="inline-flex items-center gap-1.5 text-xs font-semibold text-muted-foreground transition-colors hover:text-foreground"
                >
                    <ArrowLeft class="h-4 w-4" />
                    <span>Back to Instagram Accounts</span>
                </Link>

                <div class="flex items-center gap-2">
                    <span
                        class="inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-semibold"
                        :class="account.status === 'connected' ? 'bg-emerald-500/10 text-emerald-600 dark:text-emerald-400' : 'bg-amber-500/10 text-amber-600 dark:text-amber-400'"
                    >
                        <span class="h-2 w-2 rounded-full" :class="account.status === 'connected' ? 'bg-emerald-500' : 'bg-amber-500'" />
                        Status: {{ account.status }}
                    </span>
                </div>
            </div>

            <!-- Account Header Card -->
            <div class="flex items-center gap-4 rounded-2xl border border-border bg-card p-6 shadow-xs">
                <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-tr from-amber-500 via-pink-500 to-purple-600 text-white shadow-md">
                    <InstagramIcon class="h-7 w-7 text-white" />
                </div>
                <div>
                    <h1 class="text-2xl font-bold tracking-tight text-foreground">@{{ account.username }}</h1>
                    <p class="text-xs text-muted-foreground">{{ account.name }} &bull; Account Type: {{ account.account_type }}</p>
                </div>
            </div>

            <!-- Health Diagnostics Grid -->
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <div class="rounded-xl border border-border bg-card p-5 shadow-xs">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-medium text-muted-foreground uppercase tracking-wider">OAuth Token</span>
                        <CheckCircle2 v-if="account.status === 'connected'" class="h-4 w-4 text-emerald-500" />
                        <AlertTriangle v-else class="h-4 w-4 text-amber-500" />
                    </div>
                    <div class="mt-3">
                        <div class="text-2xl font-bold text-foreground">
                            {{ account.expires_in_days !== null ? `${account.expires_in_days} days` : 'Permanent' }}
                        </div>
                        <span class="text-xs text-muted-foreground">Until 60-day auto-refresh</span>
                    </div>
                </div>

                <div class="rounded-xl border border-border bg-card p-5 shadow-xs">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-medium text-muted-foreground uppercase tracking-wider">Webhook Sync</span>
                        <ShieldCheck class="h-4 w-4 text-emerald-500" />
                    </div>
                    <div class="mt-3">
                        <div class="text-2xl font-bold text-foreground">
                            {{ account.webhook_subscribed ? 'Subscribed' : 'Inactive' }}
                        </div>
                        <span class="text-xs text-muted-foreground">Subscribed to Meta events</span>
                    </div>
                </div>

                <div class="rounded-xl border border-border bg-card p-5 shadow-xs">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-medium text-muted-foreground uppercase tracking-wider">Contacts Captured</span>
                        <Users class="h-4 w-4 text-indigo-500" />
                    </div>
                    <div class="mt-3">
                        <div class="text-2xl font-bold text-foreground">{{ account.total_contacts }}</div>
                        <span class="text-xs text-muted-foreground">Audience CRM records</span>
                    </div>
                </div>

                <div class="rounded-xl border border-border bg-card p-5 shadow-xs">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-medium text-muted-foreground uppercase tracking-wider">Messages Stored</span>
                        <MessageSquare class="h-4 w-4 text-pink-500" />
                    </div>
                    <div class="mt-3">
                        <div class="text-2xl font-bold text-foreground">{{ account.total_messages }}</div>
                        <span class="text-xs text-muted-foreground">Across {{ account.total_conversations }} conversations</span>
                    </div>
                </div>
            </div>

            <!-- Recent Webhook Events Log -->
            <div class="rounded-2xl border border-border bg-card p-6 shadow-xs">
                <div class="flex items-center gap-2 border-b border-border pb-4">
                    <Activity class="h-4 w-4 text-pink-600" />
                    <h2 class="text-sm font-bold text-foreground">Recent Inbound Webhook Events</h2>
                </div>

                <div v-if="recent_webhooks.length > 0" class="mt-4 overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead>
                            <tr class="border-b border-border text-muted-foreground">
                                <th class="py-2.5 font-semibold">Event ID</th>
                                <th class="py-2.5 font-semibold">Type</th>
                                <th class="py-2.5 font-semibold">Signature (HMAC-256)</th>
                                <th class="py-2.5 font-semibold">Status</th>
                                <th class="py-2.5 font-semibold">Received</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-border">
                            <tr v-for="ev in recent_webhooks" :key="ev.id">
                                <td class="py-2.5 font-mono text-muted-foreground">#{{ ev.id }}</td>
                                <td class="py-2.5 font-semibold text-foreground">{{ ev.event_type || 'messaging' }}</td>
                                <td class="py-2.5">
                                    <span
                                        class="inline-flex items-center gap-1 rounded-full px-2 py-0.5 text-[10px] font-semibold"
                                        :class="ev.signature_valid ? 'bg-emerald-500/10 text-emerald-600 dark:text-emerald-400' : 'bg-red-500/10 text-red-600 dark:text-red-400'"
                                    >
                                        {{ ev.signature_valid ? 'Verified' : 'Invalid' }}
                                    </span>
                                </td>
                                <td class="py-2.5 capitalize text-foreground">{{ ev.status }}</td>
                                <td class="py-2.5 text-muted-foreground">{{ ev.received_at || 'Just now' }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div v-else class="py-8 text-center text-xs text-muted-foreground">
                    No webhooks received yet for this account. Use the Webhook Simulator on the accounts page to test events.
                </div>
            </div>
        </div>
    </AppLayout>
</template>
