<script setup lang="ts">
import { ref } from 'vue';
import AdminShell from '@/layouts/AdminShell.vue';
import { mockWebhookLogs, type WebhookLogEntry } from '@/mock/admin';
import StatusPill from '@/components/replyflow/StatusPill.vue';
import { RefreshCw, Webhook } from '@lucide/vue';

const logs = ref<WebhookLogEntry[]>(mockWebhookLogs);
</script>

<template>
    <AdminShell>
        <div class="space-y-6">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-xl font-bold text-white">Meta & Billing Webhook Logs</h1>
                    <p class="text-xs text-slate-400 mt-1">Real-time inspection of inbound Meta Graph API webhooks and Razorpay/PayPal IPNs.</p>
                </div>
            </div>

            <!-- Table -->
            <div class="rounded-xl border border-slate-800 bg-[#13161C] overflow-hidden">
                <table class="w-full text-left text-xs text-slate-300">
                    <thead class="border-b border-slate-800 bg-slate-900/60 text-slate-400">
                        <tr>
                            <th class="p-4 font-semibold">Event ID</th>
                            <th class="p-4 font-semibold">Gateway</th>
                            <th class="p-4 font-semibold">Event Type</th>
                            <th class="p-4 font-semibold">Payload Snippet</th>
                            <th class="p-4 font-semibold">Status</th>
                            <th class="p-4 font-semibold">Latency</th>
                            <th class="p-4 font-semibold text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800">
                        <tr v-for="log in logs" :key="log.id" class="hover:bg-slate-800/40">
                            <td class="p-4 font-mono text-amber-400">{{ log.id }}</td>
                            <td class="p-4 font-semibold text-white">{{ log.gateway }}</td>
                            <td class="p-4 font-mono text-[11px] text-slate-400">{{ log.eventType }}</td>
                            <td class="p-4 font-mono text-[11px] text-slate-400 max-w-xs truncate">{{ log.payloadSnippet }}</td>
                            <td class="p-4">
                                <StatusPill :status="log.status" :variant="log.status === 'success' ? 'live' : 'failed'" />
                            </td>
                            <td class="p-4 tabular-nums">{{ log.durationMs }}ms</td>
                            <td class="p-4 text-right">
                                <button class="inline-flex items-center gap-1 text-xs text-amber-400 hover:underline">
                                    <RefreshCw class="h-3 w-3" />
                                    <span>Replay</span>
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </AdminShell>
</template>
