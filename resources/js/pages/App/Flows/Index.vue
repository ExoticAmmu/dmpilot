<script setup lang="ts">
import { ref } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import StatusPill from '@/components/replyflow/StatusPill.vue';
import {
 Plus,
 Search,
 Workflow,
 Play,
 Pause,
 MoreVertical,
 Edit,
 Trash2,
 Sparkles,
 MousePointerClick,
 Mail,
 Send,
 MessageSquare,
 Zap,
 ExternalLink,
 CheckCircle2,
 XCircle,
 Sliders,
 X
} from '@lucide/vue';

interface AutomationItem {
 id: number;
 name: string;
 status: 'active' | 'paused' | 'draft';
 priority: number;
 trigger_type: string;
 media_scope: string;
 match_type: string;
 whole_word: boolean;
 keywords: string[] | null;
 require_follow: boolean;
 collect_email: boolean;
 reply_to_comment: boolean;
 triggers_count: number;
 dms_sent_count: number;
 clicks_count: number;
 leads_count: number;
 instagram_account?: {
 id: number;
 username: string;
 name: string;
 };
 created_at: string;
}

interface AccountItem {
 id: number;
 username: string;
 name: string;
}

const props = defineProps<{
 automations: {
 data: AutomationItem[];
 links: any[];
 total: number;
 };
 accounts: AccountItem[];
 metrics: {
 triggers: number;
 dms_sent: number;
 clicks: number;
 leads: number;
 ctr: number;
 };
 filters: {
 account_id?: string;
 status?: string;
 };
}>();

const searchFilter = ref('');
const selectedAccount = ref(props.filters.account_id || '');
const selectedStatus = ref(props.filters.status || '');

// Match tester modal state
const showTester = ref(false);
const testText = ref('');
const testingAutomationId = ref<number | null>(null);
const testResult = ref<{ matches: boolean; normalized_text: string } | null>(null);
const isTesting = ref(false);

function applyFilters() {
 router.get(
 '/app/flows',
 {
 account_id: selectedAccount.value || undefined,
 status: selectedStatus.value || undefined,
 },
 { preserveState: true, replace: true }
 );
}

function toggleStatus(automation: AutomationItem) {
 router.post(`/app/flows/${automation.id}/toggle`, {}, { preserveScroll: true });
}

function deleteAutomation(automation: AutomationItem) {
 if (confirm(`Are you sure you want to delete automation"${automation.name}"?`)) {
 router.delete(`/app/flows/${automation.id}`);
 }
}

function openTester(automationId?: number) {
 testingAutomationId.value = automationId || null;
 testText.value = '';
 testResult.value = null;
 showTester.value = true;
}

async function runTestMatch() {
 if (!testText.value.trim()) return;
 isTesting.value = true;
 try {
 const response = await fetch('/app/flows/test-match', {
 method: 'POST',
 headers: {
 'Content-Type': 'application/json',
 'X-CSRF-TOKEN': (document.querySelector('meta[name="csrf-token"]') as HTMLMetaElement)?.content || '',
 },
 body: JSON.stringify({
 automation_id: testingAutomationId.value,
 text: testText.value,
 }),
 });
 testResult.value = await response.json();
 } catch (e) {
 console.error(e);
 } finally {
 isTesting.value = false;
 }
}
</script>

<template>
 <AppLayout>
 <Head title="Instagram Automations • DM Pilot" />

 <div class="space-y-6">
 <!-- Header -->
 <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
 <div>
 <h1 class="text-2xl font-bold tracking-tight text-[var(--text)]">Instagram Automations</h1>
 <p class="text-xs text-[var(--text-muted)] mt-1">
 Comment-to-DM, Story replies, keyword triggers, follow gates, and automated lead capture.
 </p>
 </div>

 <div class="flex items-center gap-3">
 <button
 @click="openTester()"
 type="button"
 class="inline-flex items-center gap-1.5 rounded-[var(--radius-md)] border border-[var(--border)] bg-[var(--surface)] px-3 py-2 text-xs font-semibold text-[var(--text)] hover:bg-[var(--surface-2)] transition"
 >
 <Sparkles class="h-3.5 w-3.5 text-amber-500" />
 <span>Test Keywords</span>
 </button>

 <Link
 href="/app/flows/create"
 class="inline-flex items-center gap-1.5 rounded-[var(--radius-md)] bg-[var(--brand)] px-4 py-2 text-xs font-semibold text-white hover:bg-[var(--brand-600)] transition"
 >
 <Plus class="h-3.5 w-3.5" />
 <span>New Automation</span>
 </Link>
 </div>
 </div>

 <!-- KPI Row -->
 <div class="grid grid-cols-2 gap-4 lg:grid-cols-5">
 <div class="rounded-[var(--radius-lg)] border border-[var(--border)] bg-[var(--surface)] p-4">
 <div class="flex items-center justify-between text-xs text-[var(--text-muted)]">
 <span>Total Triggers</span>
 <Zap class="h-3.5 w-3.5 text-blue-500" />
 </div>
 <div class="mt-2 text-xl font-bold text-[var(--text)] tabular-nums">{{ metrics.triggers.toLocaleString() }}</div>
 <div class="mt-1 text-[11px] text-[var(--text-muted)]">Comments & DMs matched</div>
 </div>

 <div class="rounded-[var(--radius-lg)] border border-[var(--border)] bg-[var(--surface)] p-4">
 <div class="flex items-center justify-between text-xs text-[var(--text-muted)]">
 <span>DMs Sent</span>
 <Send class="h-3.5 w-3.5 text-purple-500" />
 </div>
 <div class="mt-2 text-xl font-bold text-[var(--text)] tabular-nums">{{ metrics.dms_sent.toLocaleString() }}</div>
 <div class="mt-1 text-[11px] text-[var(--text-muted)]">Delivered via Meta Graph</div>
 </div>

 <div class="rounded-[var(--radius-lg)] border border-[var(--border)] bg-[var(--surface)] p-4">
 <div class="flex items-center justify-between text-xs text-[var(--text-muted)]">
 <span>Link Clicks</span>
 <MousePointerClick class="h-3.5 w-3.5 text-emerald-500" />
 </div>
 <div class="mt-2 text-xl font-bold text-[var(--text)] tabular-nums">{{ metrics.clicks.toLocaleString() }}</div>
 <div class="mt-1 text-[11px] text-[var(--text-muted)]">Tracked short link visits</div>
 </div>

 <div class="rounded-[var(--radius-lg)] border border-[var(--border)] bg-[var(--surface)] p-4">
 <div class="flex items-center justify-between text-xs text-[var(--text-muted)]">
 <span>Leads Captured</span>
 <Mail class="h-3.5 w-3.5 text-indigo-500" />
 </div>
 <div class="mt-2 text-xl font-bold text-[var(--text)] tabular-nums">{{ metrics.leads.toLocaleString() }}</div>
 <div class="mt-1 text-[11px] text-[var(--text-muted)]">Verified emails in CRM</div>
 </div>

 <div class="rounded-[var(--radius-lg)] border border-[var(--border)] bg-[var(--surface)] p-4 col-span-2 lg:col-span-1">
 <div class="flex items-center justify-between text-xs text-[var(--text-muted)]">
 <span>Click-Through Rate</span>
 <Sparkles class="h-3.5 w-3.5 text-amber-500" />
 </div>
 <div class="mt-2 text-xl font-bold text-emerald-600 dark:text-emerald-400 tabular-nums">{{ metrics.ctr }}%</div>
 <div class="mt-1 text-[11px] text-[var(--text-muted)]">Clicks per outbound DM</div>
 </div>
 </div>

 <!-- Automations DataTable Card -->
 <div class="rounded-[var(--radius-lg)] border border-[var(--border)] bg-[var(--surface)] overflow-hidden">
 <!-- Toolbar -->
 <div class="flex flex-col gap-3 border-b border-[var(--border)] p-4 sm:flex-row sm:items-center sm:justify-between">
 <div class="flex items-center gap-3">
 <select
 v-model="selectedAccount"
 @change="applyFilters"
 class="rounded-[var(--radius-md)] border border-[var(--border)] bg-[var(--surface-2)] px-3 py-1.5 text-xs text-[var(--text)] outline-none"
 >
 <option value="">All Instagram Accounts</option>
 <option v-for="acc in accounts" :key="acc.id" :value="acc.id">@{{ acc.username }}</option>
 </select>

 <select
 v-model="selectedStatus"
 @change="applyFilters"
 class="rounded-[var(--radius-md)] border border-[var(--border)] bg-[var(--surface-2)] px-3 py-1.5 text-xs text-[var(--text)] outline-none"
 >
 <option value="">All Statuses</option>
 <option value="active">Active</option>
 <option value="paused">Paused</option>
 <option value="draft">Draft</option>
 </select>
 </div>

 <span class="text-xs text-[var(--text-muted)]">{{ automations.total }} automations configured</span>
 </div>

 <!-- Table -->
 <div class="overflow-x-auto">
 <table class="w-full text-left text-xs">
 <thead class="border-b border-[var(--border)] bg-[var(--surface-2)] text-[var(--text-muted)]">
 <tr>
 <th class="p-4 font-semibold">Automation</th>
 <th class="p-4 font-semibold">Account</th>
 <th class="p-4 font-semibold">Trigger & Keywords</th>
 <th class="p-4 font-semibold">Status</th>
 <th class="p-4 font-semibold text-right">Triggers</th>
 <th class="p-4 font-semibold text-right">DMs Sent</th>
 <th class="p-4 font-semibold text-right">Clicks</th>
 <th class="p-4 font-semibold text-right">Leads</th>
 <th class="p-4 font-semibold text-right">Actions</th>
 </tr>
 </thead>
 <tbody class="divide-y divide-[var(--border)]">
 <tr v-if="automations.data.length === 0">
 <td colspan="9" class="p-8 text-center text-[var(--text-muted)]">
 <Workflow class="mx-auto h-8 w-8 text-[var(--text-muted)]/50 mb-2" />
 <p class="font-medium">No automations found.</p>
 <p class="text-[11px] mt-1">Create your first Instagram comment-to-DM or keyword automation.</p>
 <Link
 href="/app/flows/create"
 class="mt-3 inline-flex items-center gap-1.5 rounded-[var(--radius-md)] bg-[var(--brand)] px-3 py-1.5 text-xs font-semibold text-white"
 >
 <Plus class="h-3.5 w-3.5" />
 <span>Create Automation</span>
 </Link>
 </td>
 </tr>
 <tr v-for="auto in automations.data" :key="auto.id" class="hover:bg-[var(--surface-2)]/50 transition">
 <td class="p-4">
 <Link :href="`/app/flows/${auto.id}/edit`" class="font-semibold text-[var(--text)] hover:text-[var(--brand)]">
 {{ auto.name }}
 </Link>
 <div class="flex items-center gap-2 mt-1">
 <span v-if="auto.require_follow" class="inline-flex items-center gap-1 rounded bg-amber-500/10 px-1.5 py-0.5 text-[10px] font-medium text-amber-600 dark:text-amber-400">
 Follow Gate
 </span>
 <span v-if="auto.collect_email" class="inline-flex items-center gap-1 rounded bg-indigo-500/10 px-1.5 py-0.5 text-[10px] font-medium text-indigo-600 dark:text-indigo-400">
 Email Capture
 </span>
 <span v-if="auto.reply_to_comment" class="inline-flex items-center gap-1 rounded bg-blue-500/10 px-1.5 py-0.5 text-[10px] font-medium text-blue-600 dark:text-blue-400">
 Public Reply
 </span>
 </div>
 </td>
 <td class="p-4 font-mono text-[var(--text-muted)]">
 {{ auto.instagram_account ? `@${auto.instagram_account.username}` : '—' }}
 </td>
 <td class="p-4">
 <div class="flex items-center gap-1.5">
 <span class="rounded bg-[var(--surface-2)] px-2 py-0.5 text-[11px] font-medium text-[var(--text)]">
 {{ auto.trigger_type }}
 </span>
 <span class="text-[11px] text-[var(--text-muted)]">({{ auto.match_type }})</span>
 </div>
 <div v-if="auto.keywords && auto.keywords.length > 0" class="mt-1 flex flex-wrap gap-1">
 <span
 v-for="(kw, idx) in auto.keywords.slice(0, 3)"
 :key="idx"
 class="rounded bg-zinc-100 dark:bg-zinc-800 px-1.5 py-0.2 text-[10px] font-mono text-[var(--text)]"
 >
 {{ kw }}
 </span>
 <span v-if="auto.keywords.length > 3" class="text-[10px] text-[var(--text-muted)]">
 +{{ auto.keywords.length - 3 }} more
 </span>
 </div>
 </td>
 <td class="p-4">
 <span
 :class="[
 'inline-flex items-center gap-1 rounded-full px-2.5 py-0.5 text-[11px] font-semibold',
 auto.status === 'active' ? 'bg-emerald-500/10 text-emerald-600 dark:text-emerald-400' : 'bg-zinc-500/10 text-zinc-600 dark:text-zinc-400'
 ]"
 >
 <span class="h-1.5 w-1.5 rounded-full" :class="auto.status === 'active' ? 'bg-emerald-500' : 'bg-zinc-400'"></span>
 {{ auto.status === 'active' ? 'Active' : 'Paused' }}
 </span>
 </td>
 <td class="p-4 text-right tabular-nums font-medium text-[var(--text)]">{{ auto.triggers_count.toLocaleString() }}</td>
 <td class="p-4 text-right tabular-nums font-semibold text-purple-600 dark:text-purple-400">{{ auto.dms_sent_count.toLocaleString() }}</td>
 <td class="p-4 text-right tabular-nums font-medium text-emerald-600 dark:text-emerald-400">{{ auto.clicks_count.toLocaleString() }}</td>
 <td class="p-4 text-right tabular-nums font-semibold text-indigo-600 dark:text-indigo-400">{{ auto.leads_count.toLocaleString() }}</td>
 <td class="p-4 text-right">
 <div class="flex items-center justify-end gap-1.5">
 <button
 @click="toggleStatus(auto)"
 type="button"
 :title="auto.status === 'active' ? 'Pause' : 'Activate'"
 class="rounded p-1.5 text-[var(--text-muted)] hover:bg-[var(--surface-2)] hover:text-[var(--text)]"
 >
 <Pause v-if="auto.status === 'active'" class="h-3.5 w-3.5 text-amber-500" />
 <Play v-else class="h-3.5 w-3.5 text-emerald-500" />
 </button>

 <button
 @click="openTester(auto.id)"
 type="button"
 title="Test Keyword Match"
 class="rounded p-1.5 text-[var(--text-muted)] hover:bg-[var(--surface-2)] hover:text-amber-500"
 >
 <Sparkles class="h-3.5 w-3.5" />
 </button>

 <Link
 :href="`/app/flows/${auto.id}/edit`"
 class="rounded p-1.5 text-[var(--text-muted)] hover:bg-[var(--surface-2)] hover:text-[var(--text)]"
 >
 <Edit class="h-3.5 w-3.5" />
 </Link>

 <button
 @click="deleteAutomation(auto)"
 type="button"
 class="rounded p-1.5 text-[var(--text-muted)] hover:bg-[var(--surface-2)] hover:text-rose-500"
 >
 <Trash2 class="h-3.5 w-3.5" />
 </button>
 </div>
 </td>
 </tr>
 </tbody>
 </table>
 </div>
 </div>

 <!-- Match Tester Modal -->
 <div v-if="showTester" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4 backdrop-blur-xs">
 <div class="w-full max-w-md rounded-[var(--radius-lg)] border border-[var(--border)] bg-[var(--surface)] p-6">
 <div class="flex items-center justify-between border-b border-[var(--border)] pb-3">
 <div class="flex items-center gap-2">
 <Sparkles class="h-4 w-4 text-amber-500" />
 <h3 class="text-sm font-bold text-[var(--text)]">Keyword Match Tester</h3>
 </div>
 <button @click="showTester = false" class="text-[var(--text-muted)] hover:text-[var(--text)]">
 <X class="h-4 w-4" />
 </button>
 </div>

 <div class="mt-4 space-y-4">
 <p class="text-xs text-[var(--text-muted)]">
 Test any comment or DM text against your automation keywords (supports Unicode accents, Hindi matras, emojis, and whole-word boundaries).
 </p>

 <div>
 <label class="block text-xs font-semibold text-[var(--text)] mb-1">Target Automation</label>
 <select v-model="testingAutomationId" class="w-full rounded-[var(--radius-md)] border border-[var(--border)] bg-[var(--surface-2)] p-2 text-xs text-[var(--text)]">
 <option :value="null">Any Active Automation</option>
 <option v-for="a in automations.data" :key="a.id" :value="a.id">{{ a.name }}</option>
 </select>
 </div>

 <div>
 <label class="block text-xs font-semibold text-[var(--text)] mb-1">Sample Comment / DM Text</label>
 <textarea
 v-model="testText"
 rows="3"
 placeholder="e.g., Send me the LINK please!! 🚀"
 class="w-full rounded-[var(--radius-md)] border border-[var(--border)] bg-[var(--surface-2)] p-2 text-xs text-[var(--text)] outline-none"
 ></textarea>
 </div>

 <button
 @click="runTestMatch"
 :disabled="isTesting || !testText.trim()"
 type="button"
 class="w-full rounded-[var(--radius-md)] bg-[var(--brand)] py-2 text-xs font-semibold text-white hover:bg-[var(--brand-600)] disabled:opacity-50"
 >
 <span v-if="isTesting">Testing...</span>
 <span v-else>Evaluate Match</span>
 </button>

 <div v-if="testResult" class="rounded-[var(--radius-md)] p-3 border" :class="testResult.matches ? 'border-emerald-500/30 bg-emerald-500/10' : 'border-rose-500/30 bg-rose-500/10'">
 <div class="flex items-center gap-2">
 <CheckCircle2 v-if="testResult.matches" class="h-4 w-4 text-emerald-600" />
 <XCircle v-else class="h-4 w-4 text-rose-600" />
 <span class="text-xs font-bold" :class="testResult.matches ? 'text-emerald-700 dark:text-emerald-400' : 'text-rose-700 dark:text-rose-400'">
 {{ testResult.matches ? 'Match Successful! DM would be triggered.' : 'No Match. Ignored.' }}
 </span>
 </div>
 <div class="mt-2 text-[11px] text-[var(--text-muted)]">
 Normalized tokens: <code class="font-mono text-[var(--text)] bg-[var(--surface)] px-1 rounded">{{ testResult.normalized_text }}</code>
 </div>
 </div>
 </div>
 </div>
 </div>
 </div>
 </AppLayout>
</template>
