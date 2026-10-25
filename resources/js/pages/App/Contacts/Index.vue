<script setup lang="ts">
import { ref } from 'vue';
import { Head, router } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import {
 Search,
 Download,
 Mail,
 Phone,
 Calendar,
 ShieldCheck,
 Camera,
 Workflow,
 ExternalLink,
 Filter
} from '@lucide/vue';

interface LeadItem {
 id: number;
 email?: string;
 phone?: string;
 consented_at?: string;
 consent_text?: string;
 sync_status?: string;
 contact?: {
 id: number;
 igsid: string;
 username?: string;
 name?: string;
 };
 automation?: {
 id: number;
 name: string;
 };
 instagram_account?: {
 id: number;
 username: string;
 };
 created_at: string;
}

interface AutomationOption {
 id: number;
 name: string;
}

const props = defineProps<{
 leads: {
 data: LeadItem[];
 links: any[];
 total: number;
 from: number;
 to: number;
 };
 automations: AutomationOption[];
 filters: {
 automation_id?: string;
 search?: string;
 };
}>();

const search = ref(props.filters.search || '');
const selectedAutomation = ref(props.filters.automation_id || '');

function applyFilters() {
 router.get(
 '/app/contacts',
 {
 search: search.value || undefined,
 automation_id: selectedAutomation.value || undefined,
 },
 { preserveState: true, replace: true }
 );
}

function exportCsv() {
 const url = new URL('/app/contacts/export', window.location.origin);
 if (selectedAutomation.value) {
 url.searchParams.set('automation_id', selectedAutomation.value);
 }
 window.location.href = url.toString();
}
</script>

<template>
 <AppLayout>
 <Head title="Leads & Contacts CRM • DM Pilot" />

 <div class="space-y-6">
 <!-- Header -->
 <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
 <div>
 <h1 class="text-2xl font-bold tracking-tight text-[var(--text)]">Leads CRM</h1>
 <p class="text-xs text-[var(--text-muted)] mt-1">
 Followers who voluntarily provided their email or phone number in Instagram DMs with recorded GDPR/DPDP consent.
 </p>
 </div>

 <div class="flex items-center gap-3">
 <button
 @click="exportCsv"
 type="button"
 class="inline-flex items-center gap-1.5 rounded-[var(--radius-md)] border border-[var(--border)] bg-[var(--surface)] px-3 py-2 text-xs font-semibold text-[var(--text)] hover:bg-[var(--surface-2)] transition"
 >
 <Download class="h-3.5 w-3.5 text-[var(--brand)]" />
 <span>Export CSV</span>
 </button>
 </div>
 </div>

 <!-- Leads Table Card -->
 <div class="rounded-[var(--radius-lg)] border border-[var(--border)] bg-[var(--surface)] overflow-hidden">
 <!-- Toolbar -->
 <div class="flex flex-col gap-3 border-b border-[var(--border)] p-4 sm:flex-row sm:items-center sm:justify-between">
 <div class="flex items-center gap-3 flex-1 max-w-lg">
 <div class="relative flex-1">
 <Search class="absolute left-3 top-2.5 h-3.5 w-3.5 text-[var(--text-muted)]" />
 <input
 v-model="search"
 @keydown.enter="applyFilters"
 type="text"
 placeholder="Search by email, phone, or IG username..."
 class="w-full rounded-[var(--radius-md)] border border-[var(--border)] bg-[var(--surface-2)] py-1.5 pl-9 pr-3 text-xs text-[var(--text)] outline-none"
 />
 </div>

 <select
 v-model="selectedAutomation"
 @change="applyFilters"
 class="rounded-[var(--radius-md)] border border-[var(--border)] bg-[var(--surface-2)] px-3 py-1.5 text-xs text-[var(--text)] outline-none"
 >
 <option value="">All Automations</option>
 <option v-for="a in automations" :key="a.id" :value="a.id">{{ a.name }}</option>
 </select>
 </div>

 <span class="text-xs text-[var(--text-muted)]">{{ leads.total }} total leads captured</span>
 </div>

 <!-- Table -->
 <div class="overflow-x-auto">
 <table class="w-full text-left text-xs">
 <thead class="border-b border-[var(--border)] bg-[var(--surface-2)] text-[var(--text-muted)]">
 <tr>
 <th class="p-4 font-semibold">Follower / Contact</th>
 <th class="p-4 font-semibold">Email & Phone</th>
 <th class="p-4 font-semibold">Automation Origin</th>
 <th class="p-4 font-semibold">Account</th>
 <th class="p-4 font-semibold">Consent & Compliance</th>
 <th class="p-4 font-semibold">Captured Date</th>
 </tr>
 </thead>
 <tbody class="divide-y divide-[var(--border)]">
 <tr v-if="leads.data.length === 0">
 <td colspan="6" class="p-8 text-center text-[var(--text-muted)]">
 <Mail class="mx-auto h-8 w-8 text-[var(--text-muted)]/50 mb-2" />
 <p class="font-medium">No leads captured yet.</p>
 <p class="text-[11px] mt-1">Enable"Lead Capture" on your automations to collect emails automatically in Instagram DMs.</p>
 </td>
 </tr>
 <tr v-for="lead in leads.data" :key="lead.id" class="hover:bg-[var(--surface-2)]/50 transition">
 <td class="p-4">
 <div class="font-semibold text-[var(--text)] flex items-center gap-1.5">
 <Camera class="h-3.5 w-3.5 text-pink-500" />
 <span>@{{ lead.contact?.username || lead.contact?.name || 'follower' }}</span>
 </div>
 <div class="text-[10px] text-[var(--text-muted)] font-mono">IGSID: {{ lead.contact?.igsid }}</div>
 </td>
 <td class="p-4">
 <div v-if="lead.email" class="font-medium text-[var(--text)] flex items-center gap-1.5">
 <Mail class="h-3 w-3 text-indigo-500" />
 <span>{{ lead.email }}</span>
 </div>
 <div v-if="lead.phone" class="text-[11px] text-[var(--text-muted)] flex items-center gap-1.5 mt-0.5">
 <Phone class="h-3 w-3 text-emerald-500" />
 <span>{{ lead.phone }}</span>
 </div>
 </td>
 <td class="p-4">
 <span class="inline-flex items-center gap-1 rounded bg-[var(--surface-2)] px-2 py-0.5 text-[11px] font-medium text-[var(--text)]">
 <Workflow class="h-3 w-3 text-[var(--brand)]" />
 <span>{{ lead.automation?.name || 'Automation' }}</span>
 </span>
 </td>
 <td class="p-4 font-mono text-[var(--text-muted)]">
 {{ lead.instagram_account ? `@${lead.instagram_account.username}` : '—' }}
 </td>
 <td class="p-4">
 <div class="flex items-center gap-1 text-[11px] text-emerald-600 dark:text-emerald-400 font-semibold">
 <ShieldCheck class="h-3.5 w-3.5" />
 <span>Opt-In Consented</span>
 </div>
 <div class="text-[10px] text-[var(--text-muted)] line-clamp-1 mt-0.5">
 {{ lead.consent_text }}
 </div>
 </td>
 <td class="p-4 text-[var(--text-muted)]">
 {{ lead.consented_at ? new Date(lead.consented_at).toLocaleDateString() : new Date(lead.created_at).toLocaleDateString() }}
 </td>
 </tr>
 </tbody>
 </table>
 </div>
 </div>
 </div>
 </AppLayout>
</template>
