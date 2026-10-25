<script setup lang="ts">
import { ref, computed } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import {
 Zap,
 Plus,
 MessageSquare,
 ExternalLink,
 AlertCircle,
 CheckCircle2,
 Calendar,
 ArrowUpRight,
 Sparkles,
 ShieldCheck,
 Workflow,
 Camera,
 RefreshCw,
 X,
 TrendingUp
} from '@lucide/vue';

interface FlowItem {
 id: number;
 name: string;
 trigger_type: string;
 trigger_label: string;
 account_username: string;
 dms_sent_count: number;
 triggers_count: number;
 completion_rate: number;
 status: string;
}

interface AlertItem {
 type: 'error' | 'warning' | 'info';
 title: string;
 desc: string;
 action_text?: string;
 action_url?: string;
 urgent?: boolean;
}

interface ProfileItem {
 id: number;
 username: string;
 name: string;
 followers_count: number;
 profile_picture_url: string | null;
 status: string;
 status_label: string;
}

interface ChartTrend {
 date: string;
 label: string;
 automated_replies: number;
 inbound_triggers: number;
}

interface Props {
 user: {
 name: string;
 email: string;
 };
 workspace?: {
 id: number;
 ulid: string;
 name: string;
 plan: string;
 monthly_dm_limit: number;
 dms_sent_this_month: number;
 } | null;
 stats: {
 instagram_accounts_count: number;
 active_automations_count: number;
 total_automations_count: number;
 total_contacts_count: number;
 new_contacts_count: number;
 total_messages_sent: number;
 monthly_dm_limit: number;
 quota_percentage: number;
 days_until_reset: number;
 automation_rate: number;
 avg_response_time: string;
 };
 chart_trends: ChartTrend[];
 top_flows: FlowItem[];
 alerts: AlertItem[];
 profiles: ProfileItem[];
 onboarding: {
 has_account: boolean;
 has_flow: boolean;
 has_message: boolean;
 completed_count: number;
 total_count: number;
 is_all_completed: boolean;
 };
}

const props = defineProps<Props>();

const showOnboarding = ref(!props.onboarding?.is_all_completed);

const firstName = computed(() => {
 const name = props.user?.name || 'Creator';
 return name.split(' ')[0] || name;
});

const greeting = computed(() => {
 const hour = new Date().getHours();
 if (hour < 12) return 'Good morning';
 if (hour < 17) return 'Good afternoon';
 return 'Good evening';
});

// Calculate total replies in chart window
const chartAutomatedTotal = computed(() => {
 return (props.chart_trends || []).reduce((acc, curr) => acc + curr.automated_replies, 0);
});

const chartInboundTotal = computed(() => {
 return (props.chart_trends || []).reduce((acc, curr) => acc + curr.inbound_triggers, 0);
});

// Dynamic SVG curve generator for 7 points
const maxChartVal = computed(() => {
 let max = 10;
 for (const t of props.chart_trends || []) {
 if (t.automated_replies > max) max = t.automated_replies;
 if (t.inbound_triggers > max) max = t.inbound_triggers;
 }
 return max;
});

const generateSvgPath = (key: 'automated_replies' | 'inbound_triggers', width = 800, height = 180, baselineY = 210) => {
 const trends = props.chart_trends || [];
 if (trends.length === 0) return { path: '', area: '' };

 const step = width / Math.max(trends.length - 1, 1);
 const points = trends.map((t, idx) => {
 const val = t[key];
 const normalized = val / maxChartVal.value;
 const x = idx * step;
 const y = baselineY - (normalized * height);
 return { x, y };
 });

 let pathD = `M ${points[0].x} ${points[0].y}`;
 for (let i = 1; i < points.length; i++) {
 const prev = points[i - 1];
 const curr = points[i];
 const cpX = (prev.x + curr.x) / 2;
 pathD += ` C ${cpX} ${prev.y}, ${cpX} ${curr.y}, ${curr.x} ${curr.y}`;
 }

 const areaD = `${pathD} L ${points[points.length - 1].x} ${baselineY} L ${points[0].x} ${baselineY} Z`;
 return { path: pathD, area: areaD };
};

const automatedCurve = computed(() => generateSvgPath('automated_replies'));
const inboundCurve = computed(() => generateSvgPath('inbound_triggers'));
</script>

<template>
 <AppLayout>
 <Head title="Creator Dashboard • ReplyFlow" />

 <div class="flex flex-col gap-6 max-w-[1600px] w-full mx-auto">
 <!-- Top Greeting & Header Bar -->
 <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
 <div class="flex flex-col min-w-0">
 <div class="flex items-center gap-1.5 text-[var(--text-muted)] text-[11px] font-semibold uppercase tracking-wider mb-1">
 <span class="w-2 h-2 rounded-full bg-[var(--brand)] animate-pulse"></span>
 <span>Unified Creator Suite</span>
 <span class="text-[var(--border-color)]">/</span>
 <span>{{ workspace?.name || 'Live Workspace' }}</span>
 </div>
 <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-[var(--text)] flex items-center gap-2">
 {{ greeting }}, {{ firstName }} <span class="inline-block transform hover:rotate-12 transition-transform cursor-default">👋</span>
 </h1>
 <p class="text-xs sm:text-sm text-[var(--text-muted)] mt-1">
 Here is what happened across your
 <span class="font-semibold text-[var(--text)]">{{ stats.instagram_accounts_count }} connected Instagram account{{ stats.instagram_accounts_count === 1 ? '' : 's' }}</span>.
 </p>
 </div>

 <!-- Action Controls Group -->
 <div class="flex flex-wrap items-center gap-2 pt-2 lg:pt-0">
 <Link
 href="/app/flows/create"
 class="inline-flex items-center gap-2 px-4 py-2 rounded-[var(--radius-md)] bg-[var(--brand)] text-xs font-semibold text-white hover:bg-[var(--brand-600)] transition active:scale-95"
 >
 <Zap class="h-4 w-4" />
 <span>Create New Flow</span>
 </Link>

 <Link
 href="/app/instagram"
 class="inline-flex items-center gap-2 px-3.5 py-2 rounded-[var(--radius-md)] border border-[var(--border-color)] bg-[var(--surface)] text-xs font-semibold text-[var(--text)] hover:bg-[var(--surface-2)] transition"
 >
 <Camera class="h-4 w-4 text-pink-600" />
 <span>Instagram Accounts ({{ stats.instagram_accounts_count }})</span>
 </Link>

 <Link
 href="/app/contacts"
 class="inline-flex items-center gap-2 px-3.5 py-2 rounded-[var(--radius-md)] border border-[var(--border-color)] bg-[var(--surface)] text-xs font-semibold text-[var(--text)] hover:bg-[var(--surface-2)] transition"
 >
 <span>View Leads ({{ stats.total_contacts_count }})</span>
 </Link>

 <Link
 href="/app/inbox"
 class="inline-flex items-center gap-2 px-3.5 py-2 rounded-[var(--radius-md)] border border-[var(--border-color)] bg-[var(--surface)] text-xs font-semibold text-[var(--text)] hover:bg-[var(--surface-2)] transition"
 >
 <MessageSquare class="h-4 w-4 text-[var(--brand)]" />
 <span>Open Inbox</span>
 </Link>
 </div>
 </div>

 <!-- 4 High Impact Stat Cards -->
 <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
 <!-- Metric 1: New Contacts -->
 <div class="p-5 rounded-[var(--radius-lg)] border border-[var(--border-color)] bg-[var(--surface)] flex flex-col justify-between hover:border-[var(--brand)]/40 transition relative overflow-hidden group">
 <div class="flex items-center justify-between">
 <span class="text-xs font-semibold text-[var(--text-muted)]">New Leads & Contacts</span>
 <span class="inline-flex items-center gap-0.5 px-2 py-0.5 rounded-full bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 text-xs font-bold tabular-nums">
 Active
 </span>
 </div>
 <div class="flex items-baseline justify-between mt-4">
 <div class="flex flex-col">
 <span class="text-3xl font-extrabold text-[var(--text)] tabular-nums tracking-tight">
 {{ stats.new_contacts_count.toLocaleString() }}
 </span>
 <span class="text-[11px] text-[var(--text-muted)] mt-0.5">
 {{ stats.total_contacts_count.toLocaleString() }} total contacts collected
 </span>
 </div>
 <div class="w-10 h-10 rounded-lg bg-[var(--surface-2)] flex items-center justify-center text-[var(--brand)]">
 <TrendingUp class="h-5 w-5" />
 </div>
 </div>
 </div>

 <!-- Metric 2: DMs Sent This Month -->
 <div class="p-5 rounded-[var(--radius-lg)] border border-[var(--border-color)] bg-[var(--surface)] flex flex-col justify-between hover:border-[var(--brand)]/40 transition relative overflow-hidden group">
 <div class="flex items-center justify-between">
 <span class="text-xs font-semibold text-[var(--text-muted)]">Monthly DMs Dispatched</span>
 <span class="inline-flex items-center gap-0.5 px-2 py-0.5 rounded-full bg-violet-500/10 text-[var(--brand)] text-xs font-bold tabular-nums">
 {{ stats.quota_percentage }}%
 </span>
 </div>
 <div class="flex items-baseline justify-between mt-4">
 <div class="flex flex-col">
 <span class="text-3xl font-extrabold text-[var(--text)] tabular-nums tracking-tight">
 {{ stats.total_messages_sent.toLocaleString() }}
 </span>
 <span class="text-[11px] text-[var(--text-muted)] mt-0.5">
 of {{ stats.monthly_dm_limit.toLocaleString() }} plan limit
 </span>
 </div>
 <div class="w-10 h-10 rounded-lg bg-[var(--surface-2)] flex items-center justify-center text-[var(--coral)]">
 <Zap class="h-5 w-5" />
 </div>
 </div>
 </div>

 <!-- Metric 3: Active Automations -->
 <div class="p-5 rounded-[var(--radius-lg)] border border-[var(--border-color)] bg-[var(--surface)] flex flex-col justify-between hover:border-[var(--brand)]/40 transition relative overflow-hidden group">
 <div class="flex items-center justify-between">
 <span class="text-xs font-semibold text-[var(--text-muted)]">Active Automations</span>
 <span class="inline-flex items-center gap-0.5 px-2 py-0.5 rounded-full bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 text-xs font-bold tabular-nums">
 Live
 </span>
 </div>
 <div class="flex items-baseline justify-between mt-4">
 <div class="flex flex-col">
 <div class="flex items-baseline gap-1.5">
 <span class="text-3xl font-extrabold text-[var(--text)] tabular-nums tracking-tight">
 {{ stats.active_automations_count }}
 </span>
 <span class="text-[11px] font-bold text-[var(--text-muted)]">
 / {{ stats.total_automations_count }} total
 </span>
 </div>
 <span class="text-[11px] text-[var(--text-muted)] mt-0.5">
 {{ stats.active_automations_count > 0 ? 'Handling comments & DMs automatically' : 'No active flows yet' }}
 </span>
 </div>
 <div class="w-10 h-10 rounded-lg bg-[var(--surface-2)] flex items-center justify-center text-[var(--brand)]">
 <Workflow class="h-5 w-5" />
 </div>
 </div>
 </div>

 <!-- Metric 4: Avg Response Time -->
 <div class="p-5 rounded-[var(--radius-lg)] border border-[var(--border-color)] bg-[var(--surface)] flex flex-col justify-between hover:border-[var(--brand)]/40 transition relative overflow-hidden group">
 <div class="flex items-center justify-between">
 <span class="text-xs font-semibold text-[var(--text-muted)]">Average Response Time</span>
 <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 text-xs font-semibold">
 <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
 Optimal
 </span>
 </div>
 <div class="flex items-baseline justify-between mt-4">
 <div class="flex flex-col">
 <div class="flex items-baseline gap-1.5">
 <span class="text-3xl font-extrabold text-emerald-600 dark:text-emerald-400 tabular-nums tracking-tight">
 {{ stats.avg_response_time }}
 </span>
 </div>
 <span class="text-[11px] text-[var(--text-muted)] mt-0.5">Meta API paced delivery</span>
 </div>
 <div class="w-10 h-10 rounded-lg bg-[var(--surface-2)] flex items-center justify-center text-[var(--brand)]">
 <ShieldCheck class="h-5 w-5" />
 </div>
 </div>
 </div>
 </div>

 <!-- Main Grid: 2/3 Content (8 cols) + 1/3 Action Sidebar (4 cols) -->
 <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
 <!-- LEFT 2/3 COLUMN (Span 8) -->
 <div class="lg:col-span-8 flex flex-col gap-6 min-w-0">
 <!-- Message Traffic Chart Card -->
 <div class="p-6 rounded-[var(--radius-lg)] border border-[var(--border-color)] bg-[var(--surface)] flex flex-col gap-4">
 <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
 <div>
 <div class="flex items-center gap-2">
 <h2 class="text-base font-bold text-[var(--text)]">Traffic & Automation Volume</h2>
 <span class="px-2 py-0.5 rounded-full bg-[var(--surface-2)] text-[var(--text-muted)] text-[11px] font-semibold">Last 7 Days</span>
 </div>
 <p class="text-xs text-[var(--text-muted)] mt-0.5">Comparing automated replies sent vs total triggers received</p>
 </div>

 <!-- Legend Indicators -->
 <div class="flex items-center gap-4 text-xs text-[var(--text-muted)]">
 <div class="flex items-center gap-1.5">
 <span class="w-3 h-3 rounded-xs bg-[var(--brand)]"></span>
 <span>Automated Replies ({{ chartAutomatedTotal.toLocaleString() }})</span>
 </div>
 <div class="flex items-center gap-1.5">
 <span class="w-3 h-3 rounded-xs bg-[var(--coral)]"></span>
 <span>Triggers Received ({{ chartInboundTotal.toLocaleString() }})</span>
 </div>
 </div>
 </div>

 <!-- Quick Metrics Ribbon Inside Chart Header -->
 <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 p-3 rounded-[var(--radius-md)] border border-[var(--border-color)] bg-[var(--surface-2)] text-xs font-semibold">
 <div class="flex flex-col">
 <span class="text-[var(--text-muted)] text-[11px]">Triggers Logged</span>
 <span class="text-sm font-bold text-[var(--text)] tabular-nums">{{ chartInboundTotal.toLocaleString() }}</span>
 </div>
 <div class="flex flex-col">
 <span class="text-[var(--text-muted)] text-[11px]">DMs Dispatched</span>
 <span class="text-sm font-bold text-[var(--brand)] tabular-nums">{{ chartAutomatedTotal.toLocaleString() }}</span>
 </div>
 <div class="flex flex-col">
 <span class="text-[var(--text-muted)] text-[11px]">Daily Average</span>
 <span class="text-sm font-bold text-[var(--text)] tabular-nums">
 {{ Math.round(chartAutomatedTotal / Math.max(chart_trends.length, 1)).toLocaleString() }} msg/day
 </span>
 </div>
 <div class="flex flex-col">
 <span class="text-[var(--text-muted)] text-[11px]">Pacing Status</span>
 <span class="text-sm font-bold text-emerald-600">Rate-Limit Safe</span>
 </div>
 </div>

 <!-- Inline Visual Data Chart (Scalable SVG) -->
 <div class="relative w-full h-64 pt-4">
 <svg class="w-full h-full overflow-visible" fill="none" preserveAspectRatio="none" viewBox="0 0 800 240">
 <defs>
 <linearGradient id="violetGrad" x1="0" x2="0" y1="0" y2="1">
 <stop offset="0%" stop-color="#6D4AFF" stop-opacity="0.3"></stop>
 <stop offset="100%" stop-color="#6D4AFF" stop-opacity="0.0"></stop>
 </linearGradient>
 <linearGradient id="coralGrad" x1="0" x2="0" y1="0" y2="1">
 <stop offset="0%" stop-color="#FF6B5E" stop-opacity="0.25"></stop>
 <stop offset="100%" stop-color="#FF6B5E" stop-opacity="0.0"></stop>
 </linearGradient>
 </defs>
 <!-- Guides -->
 <line stroke="var(--border-color)" stroke-dasharray="4 4" stroke-width="1" x1="0" x2="800" y1="30" y2="30"></line>
 <line stroke="var(--border-color)" stroke-dasharray="4 4" stroke-width="1" x1="0" x2="800" y1="90" y2="90"></line>
 <line stroke="var(--border-color)" stroke-dasharray="4 4" stroke-width="1" x1="0" x2="800" y1="150" y2="150"></line>
 <line stroke="var(--border-color)" stroke-width="1" x1="0" x2="800" y1="210" y2="210"></line>

 <!-- Inbound Triggers Area & Stroke -->
 <path v-if="inboundCurve.area" :d="inboundCurve.area" fill="url(#coralGrad)"></path>
 <path v-if="inboundCurve.path" :d="inboundCurve.path" stroke="#FF6B5E" stroke-linecap="round" stroke-width="2.5"></path>

 <!-- Automated Replies Area & Stroke -->
 <path v-if="automatedCurve.area" :d="automatedCurve.area" fill="url(#violetGrad)"></path>
 <path v-if="automatedCurve.path" :d="automatedCurve.path" stroke="#6D4AFF" stroke-linecap="round" stroke-width="3"></path>
 </svg>

 <!-- Chart Horizontal Dates -->
 <div class="flex justify-between text-[var(--text-muted)] text-[11px] pt-2 px-1">
 <span v-for="t in chart_trends" :key="t.date">{{ t.label }}</span>
 </div>
 </div>
 </div>

 <!-- Top Performing Flows DataTable -->
 <div class="p-6 rounded-[var(--radius-lg)] border border-[var(--border-color)] bg-[var(--surface)] flex flex-col gap-4">
 <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
 <div>
 <h2 class="text-base font-bold text-[var(--text)]">Top Performing Flows</h2>
 <p class="text-xs text-[var(--text-muted)] mt-0.5">Automations generating the highest engagement and reply volumes</p>
 </div>
 <Link href="/app/flows" class="inline-flex items-center gap-1 text-xs font-semibold text-[var(--brand)] hover:underline">
 <span>View all {{ stats.total_automations_count }} flows</span>
 <span>→</span>
 </Link>
 </div>

 <!-- Empty State if no flows -->
 <div v-if="top_flows.length === 0" class="py-12 flex flex-col items-center justify-center text-center px-4 rounded-lg border border-dashed border-[var(--border-color)] bg-[var(--surface-2)]/30">
 <Workflow class="h-10 w-10 text-[var(--text-muted)] mb-3 opacity-60" />
 <h3 class="text-sm font-bold text-[var(--text)]">No automations created yet</h3>
 <p class="text-xs text-[var(--text-muted)] max-w-sm mt-1 mb-4">
 Connect keywords on your Reels, Posts, and DMs to instantly send leads resources, discounts, and links.
 </p>
 <Link
 href="/app/flows/create"
 class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-[var(--brand)] text-xs font-semibold text-white hover:bg-[var(--brand-600)] transition"
 >
 <Plus class="h-4 w-4" />
 <span>Build Your First Flow</span>
 </Link>
 </div>

 <!-- Flow Table Container -->
 <div v-else class="overflow-x-auto -mx-6 px-6">
 <table class="w-full text-left border-collapse text-xs">
 <thead>
 <tr class="border-b border-[var(--border-color)] bg-[var(--surface-2)] text-[var(--text-muted)] text-[11px] font-semibold uppercase tracking-wider">
 <th class="py-2.5 px-4 rounded-l-lg">Flow Name</th>
 <th class="py-2.5 px-4">Trigger</th>
 <th class="py-2.5 px-4">Account</th>
 <th class="py-2.5 px-4">DMs Dispatched</th>
 <th class="py-2.5 px-4">Delivery Rate</th>
 <th class="py-2.5 px-4 rounded-r-lg">Status</th>
 </tr>
 </thead>
 <tbody class="divide-y divide-[var(--border-color)]">
 <tr v-for="flow in top_flows" :key="flow.id" class="hover:bg-[var(--surface-2)]/60 transition">
 <td class="py-3.5 px-4">
 <div class="flex items-center gap-2.5">
 <div class="w-8 h-8 rounded-lg bg-[var(--brand)]/10 text-[var(--brand)] flex items-center justify-center shrink-0 font-bold">
 <Workflow class="h-4 w-4" />
 </div>
 <div class="flex flex-col min-w-0">
 <Link :href="`/app/flows/${flow.id}/edit`" class="font-bold text-[var(--text)] hover:text-[var(--brand)] truncate">
 {{ flow.name }}
 </Link>
 <span class="text-[11px] text-[var(--text-muted)]">{{ flow.triggers_count }} triggers logged</span>
 </div>
 </div>
 </td>
 <td class="py-3.5 px-4">
 <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-[var(--surface-2)] text-[var(--text)] text-[11px] font-medium border border-[var(--border-color)]">
 {{ flow.trigger_label }}
 </span>
 </td>
 <td class="py-3.5 px-4 text-[var(--text)] font-medium">@{{ flow.account_username }}</td>
 <td class="py-3.5 px-4 font-bold tabular-nums text-[var(--text)]">{{ flow.dms_sent_count.toLocaleString() }}</td>
 <td class="py-3.5 px-4">
 <div class="flex items-center gap-2">
 <div class="w-16 h-1.5 rounded-full bg-[var(--border-color)] overflow-hidden">
 <div class="h-full bg-[var(--brand)] rounded-full" :style="{ width: `${Math.min(flow.completion_rate, 100)}%` }"></div>
 </div>
 <span class="font-bold text-emerald-600 dark:text-emerald-400 tabular-nums">{{ flow.completion_rate }}%</span>
 </div>
 </td>
 <td class="py-3.5 px-4">
 <span
 class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold"
 :class="flow.status === 'active' ? 'bg-emerald-500/10 text-emerald-600 dark:text-emerald-400' : 'bg-amber-500/10 text-amber-600 dark:text-amber-400'"
 >
 <span class="w-1.5 h-1.5 rounded-full" :class="flow.status === 'active' ? 'bg-emerald-500 animate-pulse' : 'bg-amber-500'"></span>
 {{ flow.status === 'active' ? 'Active' : 'Paused' }}
 </span>
 </td>
 </tr>
 </tbody>
 </table>
 </div>
 </div>
 </div>

 <!-- RIGHT 1/3 COLUMN (Span 4) -->
 <div class="lg:col-span-4 flex flex-col gap-6">
 <!-- Attention / Critical Action Card -->
 <div class="p-6 rounded-[var(--radius-lg)] border border-[var(--border-color)] bg-[var(--surface)] flex flex-col gap-4">
 <div class="flex items-center justify-between">
 <h2 class="text-sm font-bold text-[var(--text)]">Needs Your Attention</h2>
 <span v-if="alerts.length > 0" class="px-2 py-0.5 rounded-full bg-[var(--coral)]/15 text-[var(--coral)] text-[11px] font-bold">
 {{ alerts.length }} issue{{ alerts.length === 1 ? '' : 's' }}
 </span>
 <span v-else class="px-2 py-0.5 rounded-full bg-emerald-500/10 text-emerald-600 text-[11px] font-bold">
 Healthy
 </span>
 </div>

 <!-- If alerts exist -->
 <div v-if="alerts.length > 0" class="flex flex-col gap-3">
 <div
 v-for="(alert, index) in alerts"
 :key="index"
 class="p-3.5 rounded-[var(--radius-md)] border border-[var(--border-color)] bg-[var(--surface-2)] flex flex-col gap-1.5"
 >
 <div class="flex items-center justify-between">
 <span class="text-xs font-bold text-[var(--text)] flex items-center gap-1.5">
 <AlertCircle class="h-3.5 w-3.5 text-amber-500" />
 <span>{{ alert.title }}</span>
 </span>
 <span v-if="alert.urgent" class="text-[10px] text-[var(--coral)] font-bold uppercase tracking-wider">Urgent</span>
 </div>
 <p class="text-[11px] text-[var(--text-muted)] leading-relaxed">{{ alert.desc }}</p>
 <div v-if="alert.action_url" class="flex items-center gap-2 mt-1">
 <Link
 :href="alert.action_url"
 class="px-2.5 py-1 rounded-[var(--radius-sm)] border border-[var(--border-color)] bg-[var(--surface)] text-[var(--brand)] text-[11px] font-bold hover:bg-[var(--surface-2)] transition"
 >
 {{ alert.action_text || 'Resolve Issue →' }}
 </Link>
 </div>
 </div>
 </div>

 <!-- No alerts: all operational -->
 <div v-else class="p-4 rounded-[var(--radius-md)] border border-emerald-500/20 bg-emerald-500/5 flex items-start gap-3">
 <CheckCircle2 class="h-5 w-5 text-emerald-600 shrink-0 mt-0.5" />
 <div class="flex flex-col">
 <span class="text-xs font-bold text-[var(--text)]">All Systems Operational</span>
 <span class="text-[11px] text-[var(--text-muted)] mt-0.5 leading-relaxed">
 All webhook subscriptions, token signatures, and rate limiters are healthy.
 </span>
 </div>
 </div>
 </div>

 <!-- Account Health & Limits Card -->
 <div class="p-6 rounded-[var(--radius-lg)] border border-[var(--border-color)] bg-[var(--surface)] flex flex-col gap-4">
 <div class="flex items-center justify-between">
 <h2 class="text-sm font-bold text-[var(--text)]">Account Health & Limits</h2>
 <Link href="/app/instagram" class="text-xs font-bold text-[var(--brand)] hover:underline">
 Manage →
 </Link>
 </div>

 <!-- Handles List -->
 <div class="flex flex-col gap-2">
 <span class="text-[10px] font-bold uppercase tracking-wider text-[var(--text-muted)]">
 Instagram Profiles ({{ profiles.length }} connected)
 </span>

 <div v-if="profiles.length === 0" class="p-4 text-center rounded-[var(--radius-md)] border border-dashed border-[var(--border-color)] bg-[var(--surface-2)]/30">
 <Camera class="h-8 w-8 text-pink-600 mx-auto mb-2 opacity-80" />
 <span class="text-xs text-[var(--text-muted)] block">No Instagram account connected yet.</span>
 <div class="mt-2.5">
 <a
 href="/app/instagram/connect"
 class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-[var(--radius-sm)] bg-pink-600 text-white text-xs font-semibold hover:bg-pink-700 transition"
 >
 <Plus class="h-3.5 w-3.5" />
 <span>Connect Professional Account</span>
 </a>
 </div>
 </div>

 <div
 v-for="profile in profiles"
 :key="profile.id"
 class="flex items-center justify-between p-2.5 rounded-[var(--radius-md)] border border-[var(--border-color)] bg-[var(--surface-2)] text-xs"
 >
 <div class="flex items-center gap-2.5">
 <div class="w-7 h-7 rounded-full bg-[var(--brand)] text-white font-bold flex items-center justify-center text-[11px] overflow-hidden">
 <img v-if="profile.profile_picture_url" :src="profile.profile_picture_url" :alt="profile.username" class="w-full h-full object-cover" />
 <span v-else>{{ profile.username.slice(0, 2).toUpperCase() }}</span>
 </div>
 <div class="flex flex-col">
 <span class="font-bold text-[var(--text)]">@{{ profile.username }}</span>
 <span class="text-[10px] text-[var(--text-muted)]">{{ profile.followers_count.toLocaleString() }} followers</span>
 </div>
 </div>
 <span
 class="px-2 py-0.5 rounded-full font-bold text-[10px]"
 :class="profile.status === 'connected' ? 'bg-emerald-500/10 text-emerald-600 dark:text-emerald-400' : 'bg-rose-500/10 text-rose-600'"
 >
 {{ profile.status_label }}
 </span>
 </div>

 <div v-if="profiles.length > 0" class="pt-2 flex items-center justify-between border-t border-[var(--border-color)] mt-1">
 <Link
 href="/app/instagram"
 class="text-xs font-semibold text-[var(--text-muted)] hover:text-[var(--text)]"
 >
 View Accounts
 </Link>
 <a
 href="/app/instagram/connect"
 class="inline-flex items-center gap-1 px-2.5 py-1 rounded-[var(--radius-sm)] bg-[var(--brand)]/10 text-[var(--brand)] text-[11px] font-bold hover:bg-[var(--brand)] hover:text-white transition"
 >
 <Plus class="h-3 w-3" />
 <span>Connect Account</span>
 </a>
 </div>
 </div>

 <!-- Monthly Quota Meter -->
 <div class="p-3.5 rounded-[var(--radius-md)] border border-[var(--border-color)] bg-[var(--surface-2)] flex flex-col gap-2">
 <div class="flex items-center justify-between text-xs">
 <span class="text-[var(--text-muted)] font-medium">Monthly Message Quota</span>
 <span class="font-bold text-[var(--text)] tabular-nums">{{ stats.quota_percentage }}%</span>
 </div>
 <div class="w-full h-2 rounded-full bg-[var(--border-color)] overflow-hidden">
 <div class="h-full bg-[var(--brand)] rounded-full transition-all duration-500" :style="{ width: `${Math.min(stats.quota_percentage, 100)}%` }"></div>
 </div>
 <div class="flex items-center justify-between text-[11px] text-[var(--text-muted)]">
 <span>{{ stats.total_messages_sent.toLocaleString() }} used</span>
 <span>{{ stats.monthly_dm_limit.toLocaleString() }} allowance</span>
 </div>
 <span class="text-[10px] text-[var(--text-muted)] text-right">
 {{ stats.days_until_reset }} days left in billing cycle
 </span>
 </div>

 <!-- 24h Policy Window Gauge -->
 <div class="flex items-center justify-between p-3 rounded-[var(--radius-md)] border border-[var(--border-color)] bg-[var(--surface-2)] text-xs">
 <div class="flex items-center gap-2">
 <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
 <div class="flex flex-col">
 <span class="font-bold text-[var(--text)]">24h Meta Messaging Policy</span>
 <span class="text-[10px] text-[var(--text-muted)]">Strict compliance mode</span>
 </div>
 </div>
 <span class="text-sm font-extrabold text-[var(--text)] tabular-nums">100%</span>
 </div>
 </div>

 <!-- Onboarding Progress Card (Dynamic & Dismissible) -->
 <div
 v-if="showOnboarding"
 class="p-6 rounded-[var(--radius-lg)] border border-[var(--brand)]/30 bg-gradient-to-br from-[var(--brand)]/10 via-[var(--surface)] to-[var(--surface)] flex flex-col gap-3 relative"
 >
 <button
 class="absolute top-4 right-4 text-[var(--text-muted)] hover:text-[var(--text)] cursor-pointer"
 @click="showOnboarding = false"
 type="button"
 title="Dismiss guide"
 >
 ✕
 </button>
 <div class="flex items-center gap-2">
 <span class="w-6 h-6 rounded-full bg-[var(--brand)] text-white flex items-center justify-center text-[10px] font-bold">
 {{ onboarding.completed_count }}/{{ onboarding.total_count }}
 </span>
 <span class="text-sm font-bold text-[var(--text)]">Workspace Setup</span>
 </div>
 <p class="text-xs text-[var(--text-muted)] leading-relaxed">
 {{ onboarding.is_all_completed ? 'Your workspace is fully initialized and operational!' : 'Complete these quick steps to automate your Instagram DMs.' }}
 </p>
 <div class="flex flex-col gap-2 mt-1 text-xs">
 <div class="flex items-center gap-2" :class="onboarding.has_account ? 'text-[var(--text-muted)] line-through' : 'text-[var(--text)] font-semibold'">
 <span :class="onboarding.has_account ? 'text-emerald-500 font-bold' : 'text-[var(--text-muted)]'">{{ onboarding.has_account ? '✓' : '○' }}</span>
 <span>Connect Instagram Business Account</span>
 </div>
 <div class="flex items-center gap-2" :class="onboarding.has_flow ? 'text-[var(--text-muted)] line-through' : 'text-[var(--text)] font-semibold'">
 <span :class="onboarding.has_flow ? 'text-emerald-500 font-bold' : 'text-[var(--text-muted)]'">{{ onboarding.has_flow ? '✓' : '○' }}</span>
 <span>Build your first comment or DM flow</span>
 </div>
 <div class="flex items-center gap-2" :class="onboarding.has_message ? 'text-[var(--text-muted)] line-through' : 'text-[var(--text)] font-semibold'">
 <span :class="onboarding.has_message ? 'text-emerald-500 font-bold' : 'text-[var(--text-muted)]'">{{ onboarding.has_message ? '✓' : '○' }}</span>
 <span>Capture your first lead or dispatch a DM</span>
 </div>

 <div v-if="!onboarding.is_all_completed" class="flex items-center justify-between p-2 rounded-[var(--radius-md)] border border-[var(--border-color)] bg-[var(--surface)] mt-1">
 <div class="flex items-center gap-2">
 <span class="w-2 h-2 rounded-full bg-[var(--brand)] animate-pulse"></span>
 <span class="font-bold text-[var(--text)] text-xs">
 {{ !onboarding.has_account ? 'Connect Instagram' : (!onboarding.has_flow ? 'Create Flow' : 'Test Flow') }}
 </span>
 </div>
 <Link
 :href="!onboarding.has_account ? '/app/instagram/connect' : '/app/flows/create'"
 class="px-2.5 py-1 rounded bg-[var(--brand)] text-white font-bold hover:bg-[var(--brand-600)] text-xs transition"
 >
 Resume →
 </Link>
 </div>
 </div>
 </div>
 </div>
 </div>
 </div>
 </AppLayout>
</template>
