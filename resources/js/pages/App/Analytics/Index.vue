<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import {
 BarChart3,
 TrendingUp,
 Users,
 MessageSquare,
 Zap,
 Send,
 MousePointerClick,
 Mail,
 Sparkles,
 CheckCircle2,
 XCircle,
 Clock,
 AlertTriangle
} from '@lucide/vue';

interface FunnelData {
 triggers: number;
 dms_sent: number;
 clicks: number;
 leads: number;
 ctr: number;
 conversion_rate: number;
}

interface LogItem {
 id: number;
 status: string;
 skip_reason?: string;
 comment_id?: string;
 recipient_username?: string;
 trigger_text?: string;
 scheduled_for?: string;
 dm_sent_at?: string;
 clicked_at?: string;
 error_message?: string;
 created_at: string;
 automation?: {
 name: string;
 };
 contact?: {
 username: string;
 };
}

defineProps<{
 funnel: FunnelData;
 daily_stats: Record<string, { triggers: number; dms_sent: number; clicks: number; leads: number }>;
 recent_logs: LogItem[];
}>();
</script>

<template>
 <AppLayout>
 <Head title="Analytics & Funnel Performance • DM Pilot" />

 <div class="space-y-6">
 <!-- Header -->
 <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
 <div>
 <h1 class="text-2xl font-bold tracking-tight text-[var(--text)]">Conversion Funnel & Analytics</h1>
 <p class="text-xs text-[var(--text-muted)] mt-1">
 End-to-end Instagram conversion rates from follower comments to outbound DMs, link clicks, and captured leads.
 </p>
 </div>
 </div>

 <!-- Funnel Stage Cards -->
 <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
 <div class="rounded-[var(--radius-lg)] border border-[var(--border)] bg-[var(--surface)] p-5 relative overflow-hidden">
 <div class="flex items-center justify-between text-xs text-[var(--text-muted)]">
 <span class="font-semibold">Stage 1: Inbound Triggers</span>
 <Zap class="h-4 w-4 text-blue-500" />
 </div>
 <div class="mt-3 text-2xl font-bold text-[var(--text)] tabular-nums">{{ funnel.triggers.toLocaleString() }}</div>
 <div class="mt-1 text-[11px] text-[var(--text-muted)]">Matching comments & DMs</div>
 <div class="h-1 bg-blue-500/20 rounded-full mt-3 overflow-hidden">
 <div class="h-full bg-blue-500 w-full"></div>
 </div>
 </div>

 <div class="rounded-[var(--radius-lg)] border border-[var(--border)] bg-[var(--surface)] p-5 relative overflow-hidden">
 <div class="flex items-center justify-between text-xs text-[var(--text-muted)]">
 <span class="font-semibold">Stage 2: Outbound DMs</span>
 <Send class="h-4 w-4 text-purple-500" />
 </div>
 <div class="mt-3 text-2xl font-bold text-[var(--text)] tabular-nums">{{ funnel.dms_sent.toLocaleString() }}</div>
 <div class="mt-1 text-[11px] text-[var(--text-muted)]">
 {{ funnel.triggers > 0 ? `${Math.round((funnel.dms_sent / funnel.triggers) * 100)}% delivery rate` : 'Delivered to followers' }}
 </div>
 <div class="h-1 bg-purple-500/20 rounded-full mt-3 overflow-hidden">
 <div
 class="h-full bg-purple-500"
 :style="{ width: `${funnel.triggers > 0 ? Math.min(100, (funnel.dms_sent / funnel.triggers) * 100) : 100}%` }"
 ></div>
 </div>
 </div>

 <div class="rounded-[var(--radius-lg)] border border-[var(--border)] bg-[var(--surface)] p-5 relative overflow-hidden">
 <div class="flex items-center justify-between text-xs text-[var(--text-muted)]">
 <span class="font-semibold">Stage 3: Link Clicks</span>
 <MousePointerClick class="h-4 w-4 text-emerald-500" />
 </div>
 <div class="mt-3 text-2xl font-bold text-emerald-600 dark:text-emerald-400 tabular-nums">{{ funnel.clicks.toLocaleString() }}</div>
 <div class="mt-1 text-[11px] text-emerald-600 dark:text-emerald-400 font-semibold">
 {{ funnel.ctr }}% Click-Through Rate
 </div>
 <div class="h-1 bg-emerald-500/20 rounded-full mt-3 overflow-hidden">
 <div
 class="h-full bg-emerald-500"
 :style="{ width: `${funnel.dms_sent > 0 ? Math.min(100, (funnel.clicks / funnel.dms_sent) * 100) : 0}%` }"
 ></div>
 </div>
 </div>

 <div class="rounded-[var(--radius-lg)] border border-[var(--border)] bg-[var(--surface)] p-5 relative overflow-hidden">
 <div class="flex items-center justify-between text-xs text-[var(--text-muted)]">
 <span class="font-semibold">Stage 4: Captured Leads</span>
 <Mail class="h-4 w-4 text-indigo-500" />
 </div>
 <div class="mt-3 text-2xl font-bold text-indigo-600 dark:text-indigo-400 tabular-nums">{{ funnel.leads.toLocaleString() }}</div>
 <div class="mt-1 text-[11px] text-indigo-600 dark:text-indigo-400 font-semibold">
 {{ funnel.conversion_rate }}% Lead Conversion
 </div>
 <div class="h-1 bg-indigo-500/20 rounded-full mt-3 overflow-hidden">
 <div
 class="h-full bg-indigo-500"
 :style="{ width: `${funnel.triggers > 0 ? Math.min(100, (funnel.leads / funnel.triggers) * 100) : 0}%` }"
 ></div>
 </div>
 </div>
 </div>

 <!-- Recent Execution Logs Table -->
 <div class="rounded-[var(--radius-lg)] border border-[var(--border)] bg-[var(--surface)] p-6">
 <div class="flex items-center justify-between mb-4">
 <div>
 <h3 class="text-sm font-bold text-[var(--text)]">Recent Automation Activity & Execution Logs</h3>
 <p class="text-xs text-[var(--text-muted)] mt-0.5">Real-time status of webhook jobs, rate-limit slots, and DM delivery</p>
 </div>
 </div>

 <div class="overflow-x-auto">
 <table class="w-full text-left text-xs">
 <thead class="border-b border-[var(--border)] text-[var(--text-muted)] bg-[var(--surface-2)]">
 <tr>
 <th class="p-3 font-semibold">Follower</th>
 <th class="p-3 font-semibold">Automation</th>
 <th class="p-3 font-semibold">Trigger Content</th>
 <th class="p-3 font-semibold">Status</th>
 <th class="p-3 font-semibold">Scheduled / Sent At</th>
 </tr>
 </thead>
 <tbody class="divide-y divide-[var(--border)]">
 <tr v-if="recent_logs.length === 0">
 <td colspan="5" class="p-6 text-center text-[var(--text-muted)]">
 No execution logs yet. Logs will appear here when follower interactions occur.
 </td>
 </tr>
 <tr v-for="log in recent_logs" :key="log.id" class="hover:bg-[var(--surface-2)]/50">
 <td class="p-3 font-medium text-[var(--text)]">
 @{{ log.recipient_username || log.contact?.username || 'follower' }}
 </td>
 <td class="p-3">
 {{ log.automation?.name || 'Automation' }}
 </td>
 <td class="p-3 text-[var(--text-muted)] font-mono text-[11px] max-w-[200px] truncate">
"{{ log.trigger_text || '—' }}"
 </td>
 <td class="p-3">
 <span
 :class="[
 'inline-flex items-center gap-1 rounded-full px-2 py-0.5 text-[10px] font-semibold',
 log.status === 'sent' ? 'bg-emerald-500/10 text-emerald-600 dark:text-emerald-400' :
 log.status === 'scheduled' ? 'bg-blue-500/10 text-blue-600 dark:text-blue-400' :
 log.status === 'queued' ? 'bg-amber-500/10 text-amber-600 dark:text-amber-400' :
 log.status === 'skipped' ? 'bg-zinc-500/10 text-zinc-600 dark:text-zinc-400' :
 'bg-rose-500/10 text-rose-600 dark:text-rose-400'
 ]"
 >
 <CheckCircle2 v-if="log.status === 'sent'" class="h-3 w-3" />
 <Clock v-else-if="log.status === 'scheduled' || log.status === 'queued'" class="h-3 w-3" />
 <AlertTriangle v-else-if="log.status === 'skipped'" class="h-3 w-3" />
 <XCircle v-else class="h-3 w-3" />
 <span class="capitalize">{{ log.status }}</span>
 <span v-if="log.skip_reason" class="text-[9px] opacity-75">({{ log.skip_reason }})</span>
 </span>
 </td>
 <td class="p-3 text-[var(--text-muted)] text-[11px]">
 {{ log.dm_sent_at ? new Date(log.dm_sent_at).toLocaleTimeString() : (log.scheduled_for ? `Slot: ${new Date(log.scheduled_for).toLocaleTimeString()}` : new Date(log.created_at).toLocaleTimeString()) }}
 </td>
 </tr>
 </tbody>
 </table>
 </div>
 </div>
 </div>
 </AppLayout>
</template>
