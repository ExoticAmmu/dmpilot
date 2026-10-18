<script setup lang="ts">
import { ref } from 'vue';
import AdminLayout from '@/layouts/admin/AdminLayout.vue';
import { mockWebhookLogs, type WebhookLogEntry } from '@/mock/admin';
import StatusPill from '@/components/replyflow/StatusPill.vue';
import { RefreshCw } from '@lucide/vue';

const logs = ref<WebhookLogEntry[]>(mockWebhookLogs);
</script>

<template>
    <AdminLayout>
        <div class="space-y-6">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-xl font-bold text-gray-900">Meta & Billing Webhook Logs</h1>
                    <p class="text-xs text-gray-500 mt-1">Real-time inspection of inbound Meta Graph API webhooks and Razorpay/PayPal IPNs.</p>
                </div>
            </div>

            <!-- Table Card -->
            <div class="rounded-xl border border-gray-200/80 bg-white shadow-2xs overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs text-gray-700">
                        <thead class="border-b border-gray-100 bg-gray-50/60 text-gray-500">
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
                        <tbody class="divide-y divide-gray-100">
                            <tr v-for="log in logs" :key="log.id" class="hover:bg-gray-50/60 transition-colors">
                                <td class="p-4 font-mono text-indigo-600 font-medium">{{ log.id }}</td>
                                <td class="p-4 font-semibold text-gray-900">{{ log.gateway }}</td>
                                <td class="p-4 font-mono text-[11px] text-gray-500">{{ log.eventType }}</td>
                                <td class="p-4 font-mono text-[11px] text-gray-500 max-w-xs truncate">{{ log.payloadSnippet }}</td>
                                <td class="p-4">
                                    <StatusPill :status="log.status" :variant="log.status === 'success' ? 'live' : 'failed'" />
                                </td>
                                <td class="p-4 tabular-nums text-gray-600">{{ log.durationMs }}ms</td>
                                <td class="p-4 text-right">
                                    <button class="inline-flex cursor-pointer items-center gap-1 rounded bg-indigo-50 px-2.5 py-1 text-xs font-medium text-indigo-700 hover:bg-indigo-100 transition-colors">
                                        <RefreshCw class="h-3 w-3" />
                                        <span>Replay</span>
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
