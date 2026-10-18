<script setup lang="ts">
import { ref } from 'vue';
import { Link } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import { mockFlows } from '@/mock/flows';
import StatusPill from '@/components/replyflow/StatusPill.vue';
import { Plus, Search, Workflow, Play, Pause, MoreVertical, Edit, Sparkles } from '@lucide/vue';

const flows = ref(mockFlows);
</script>

<template>
    <AppLayout>
        <div class="space-y-6">
            <!-- Header -->
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h1 class="text-2xl font-bold tracking-tight text-[var(--text)]">Automations & Flows</h1>
                    <p class="text-xs text-[var(--text-muted)] mt-1">
                        Build and manage automated Instagram conversational sequences for comments, DMs, and story replies.
                    </p>
                </div>

                <div class="flex items-center gap-3">
                    <Link
                        href="/app/flows/new/builder"
                        class="inline-flex items-center gap-1.5 rounded-[var(--radius-md)] bg-[var(--brand)] px-4 py-2 text-xs font-semibold text-white shadow-sm hover:bg-[var(--brand-600)] transition"
                    >
                        <Plus class="h-3.5 w-3.5" />
                        <span>New Flow</span>
                    </Link>
                </div>
            </div>

            <!-- Flows DataTable Card -->
            <div class="rounded-[var(--radius-lg)] border border-[var(--border)] bg-[var(--surface)] overflow-hidden shadow-sm">
                <!-- Toolbar -->
                <div class="flex items-center justify-between border-b border-[var(--border)] p-4">
                    <div class="relative w-64">
                        <Search class="absolute left-3 top-2.5 h-3.5 w-3.5 text-[var(--text-muted)]" />
                        <input
                            type="text"
                            placeholder="Filter flows..."
                            class="w-full rounded-[var(--radius-md)] border border-[var(--border)] bg-[var(--surface-2)] py-1.5 pl-9 pr-3 text-xs text-[var(--text)] outline-none"
                        />
                    </div>
                    <span class="text-xs text-[var(--text-muted)]">{{ flows.length }} total flows</span>
                </div>

                <!-- Table -->
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="border-b border-[var(--border)] bg-[var(--surface-2)] text-[var(--text-muted)]">
                            <tr>
                                <th class="p-4 font-semibold">Flow Name</th>
                                <th class="p-4 font-semibold">Trigger</th>
                                <th class="p-4 font-semibold">Account</th>
                                <th class="p-4 font-semibold">Status</th>
                                <th class="p-4 font-semibold">Runs (7d)</th>
                                <th class="p-4 font-semibold">Completion %</th>
                                <th class="p-4 font-semibold text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[var(--border)]">
                            <tr v-for="flow in flows" :key="flow.id" class="hover:bg-[var(--surface-2)]/50 transition">
                                <td class="p-4">
                                    <Link :href="`/app/flows/${flow.id}/builder`" class="font-semibold text-[var(--text)] hover:text-[var(--brand)]">
                                        {{ flow.name }}
                                    </Link>
                                    <div class="text-[11px] text-[var(--text-muted)] line-clamp-1">{{ flow.description }}</div>
                                </td>
                                <td class="p-4">
                                    <span class="inline-flex items-center gap-1.5 rounded bg-[var(--surface-2)] px-2 py-0.5 text-[11px] font-medium text-[var(--text)]">
                                        <Workflow class="h-3.5 w-3.5 text-[var(--brand)]" />
                                        <span>{{ flow.trigger.label }}</span>
                                    </span>
                                </td>
                                <td class="p-4 font-mono text-[var(--text-muted)]">{{ flow.accountHandle }}</td>
                                <td class="p-4">
                                    <StatusPill :status="flow.status" :variant="flow.status === 'live' ? 'live' : flow.status === 'paused' ? 'paused' : 'draft'" />
                                </td>
                                <td class="p-4 tabular-nums font-semibold text-[var(--text)]">{{ flow.runs7d.toLocaleString() }}</td>
                                <td class="p-4 tabular-nums font-semibold text-emerald-600 dark:text-emerald-400">
                                    {{ flow.completionRate > 0 ? `${flow.completionRate}%` : '—' }}
                                </td>
                                <td class="p-4 text-right">
                                    <Link
                                        :href="`/app/flows/${flow.id}/builder`"
                                        class="inline-flex items-center gap-1 rounded-[var(--radius-md)] border border-[var(--border)] bg-[var(--surface)] px-2.5 py-1 text-xs font-semibold text-[var(--text)] hover:bg-[var(--surface-2)]"
                                    >
                                        <Edit class="h-3 w-3" />
                                        <span>Edit</span>
                                    </Link>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
