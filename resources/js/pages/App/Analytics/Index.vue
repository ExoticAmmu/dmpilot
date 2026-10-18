<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import StatCard from '@/components/replyflow/StatCard.vue';
import { mockAnalyticsSummary, mockDailyMetrics } from '@/mock/analytics';
import { BarChart3, TrendingUp, Users, MessageSquare, Download } from '@lucide/vue';
</script>

<template>
    <AppLayout>
        <div class="space-y-6">
            <!-- Header -->
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h1 class="text-2xl font-bold tracking-tight text-[var(--text)]">Analytics & Performance</h1>
                    <p class="text-xs text-[var(--text-muted)] mt-1">Real-time metrics for Instagram DM conversations, automation rates, and top keywords.</p>
                </div>
                <button class="inline-flex items-center gap-1.5 rounded-[var(--radius-md)] border border-[var(--border)] bg-[var(--surface)] px-3 py-2 text-xs font-semibold text-[var(--text)] hover:bg-[var(--surface-2)]">
                    <Download class="h-3.5 w-3.5" />
                    <span>Export Report</span>
                </button>
            </div>

            <!-- KPI Row -->
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <StatCard
                    title="Total Messages (30d)"
                    :value="mockAnalyticsSummary.totalMessages.toLocaleString()"
                    :delta="mockAnalyticsSummary.totalMessagesDelta"
                    subtitle="Inbound & Outbound"
                    :sparkline-data="[80, 95, 110, 105, 130, 145, 160, 175]"
                />
                <StatCard
                    title="New CRM Contacts"
                    :value="mockAnalyticsSummary.newContacts"
                    :delta="mockAnalyticsSummary.newContactsDelta"
                    subtitle="Captured via flows"
                    :sparkline-data="[12, 16, 14, 22, 28, 26, 34, 38]"
                />
                <StatCard
                    title="Automation Rate"
                    :value="mockAnalyticsSummary.automationRate"
                    :delta="mockAnalyticsSummary.automationRateDelta"
                    subtitle="Resolved without human"
                    :sparkline-data="[88, 89, 90, 91, 91, 92, 92, 93]"
                />
                <StatCard
                    title="Avg Response Time"
                    :value="mockAnalyticsSummary.avgResponseTime"
                    :delta="mockAnalyticsSummary.avgResponseTimeDelta"
                    subtitle="Sub-second delivery"
                    :sparkline-data="[2.5, 2.1, 1.9, 1.6, 1.4, 1.3, 1.2, 1.2]"
                />
            </div>

            <!-- Top Flows Performance Table -->
            <div class="rounded-[var(--radius-lg)] border border-[var(--border)] bg-[var(--surface)] p-6 shadow-sm">
                <h3 class="text-sm font-bold text-[var(--text)] mb-4">Top Converting Automation Flows</h3>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="border-b border-[var(--border)] text-[var(--text-muted)]">
                            <tr>
                                <th class="pb-3 font-semibold">Flow</th>
                                <th class="pb-3 font-semibold">Total Runs</th>
                                <th class="pb-3 font-semibold">Completion %</th>
                                <th class="pb-3 font-semibold">Human Handoffs</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[var(--border)]">
                            <tr v-for="f in mockAnalyticsSummary.topFlows" :key="f.id" class="hover:bg-[var(--surface-2)]/50">
                                <td class="py-3 font-semibold text-[var(--text)]">{{ f.name }}</td>
                                <td class="py-3 tabular-nums">{{ f.runs.toLocaleString() }}</td>
                                <td class="py-3 font-bold text-emerald-600 dark:text-emerald-400">{{ f.completed }}</td>
                                <td class="py-3 text-[var(--text-muted)]">{{ f.handoffs }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
