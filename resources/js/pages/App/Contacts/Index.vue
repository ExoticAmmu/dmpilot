<script setup lang="ts">
import { ref } from 'vue';
import AppShell from '@/layouts/AppShell.vue';
import { mockContacts } from '@/mock/contacts';
import IgAvatar from '@/components/replyflow/IgAvatar.vue';
import { Search, Filter, Download, UserPlus, Tag, MoreHorizontal } from '@lucide/vue';

const contacts = ref(mockContacts);
const searchQuery = ref('');
</script>

<template>
    <AppShell>
        <div class="space-y-6">
            <!-- Header -->
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h1 class="text-2xl font-bold tracking-tight text-[var(--text)]">Contacts (CRM)</h1>
                    <p class="text-xs text-[var(--text-muted)] mt-1">
                        Manage your audience, custom fields, tags, and Instagram DM engagement history.
                    </p>
                </div>

                <div class="flex items-center gap-3">
                    <button class="inline-flex items-center gap-1.5 rounded-[var(--radius-md)] border border-[var(--border)] bg-[var(--surface)] px-3 py-2 text-xs font-semibold text-[var(--text)] hover:bg-[var(--surface-2)]">
                        <Download class="h-3.5 w-3.5" />
                        <span>Export CSV</span>
                    </button>
                    <button class="inline-flex items-center gap-1.5 rounded-[var(--radius-md)] bg-[var(--brand)] px-4 py-2 text-xs font-semibold text-white shadow-sm hover:bg-[var(--brand-600)]">
                        <UserPlus class="h-3.5 w-3.5" />
                        <span>Import Contacts</span>
                    </button>
                </div>
            </div>

            <!-- Contacts DataTable -->
            <div class="rounded-[var(--radius-lg)] border border-[var(--border)] bg-[var(--surface)] overflow-hidden shadow-sm">
                <!-- Toolbar -->
                <div class="flex items-center justify-between border-b border-[var(--border)] p-4">
                    <div class="relative w-72">
                        <Search class="absolute left-3 top-2.5 h-3.5 w-3.5 text-[var(--text-muted)]" />
                        <input
                            v-model="searchQuery"
                            type="text"
                            placeholder="Search by name, @handle, city, or email..."
                            class="w-full rounded-[var(--radius-md)] border border-[var(--border)] bg-[var(--surface-2)] py-1.5 pl-9 pr-3 text-xs text-[var(--text)] outline-none"
                        />
                    </div>
                    <span class="text-xs text-[var(--text-muted)]">{{ contacts.length }} total contacts</span>
                </div>

                <!-- Table -->
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="border-b border-[var(--border)] bg-[var(--surface-2)] text-[var(--text-muted)]">
                            <tr>
                                <th class="p-4 font-semibold">Contact</th>
                                <th class="p-4 font-semibold">City</th>
                                <th class="p-4 font-semibold">Tags</th>
                                <th class="p-4 font-semibold">Interest & Budget</th>
                                <th class="p-4 font-semibold">Last Interaction</th>
                                <th class="p-4 font-semibold text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[var(--border)]">
                            <tr v-for="c in contacts.slice(0, 15)" :key="c.id" class="hover:bg-[var(--surface-2)]/50 transition">
                                <td class="p-4 flex items-center gap-3">
                                    <IgAvatar
                                        :name="c.name"
                                        :initials="c.initials"
                                        :bg-color="c.avatarColor"
                                        size="sm"
                                        :has-ring="true"
                                    />
                                    <div>
                                        <div class="font-semibold text-[var(--text)]">{{ c.name }}</div>
                                        <div class="text-[11px] text-[var(--text-muted)]">{{ c.handle }}</div>
                                    </div>
                                </td>
                                <td class="p-4 text-[var(--text)]">{{ c.customFields.city || '—' }}</td>
                                <td class="p-4">
                                    <div class="flex flex-wrap gap-1">
                                        <span
                                            v-for="t in c.tags"
                                            :key="t"
                                            class="rounded bg-[var(--brand)]/10 px-2 py-0.5 text-[10px] font-semibold text-[var(--brand)]"
                                        >
                                            {{ t }}
                                        </span>
                                    </div>
                                </td>
                                <td class="p-4 text-[var(--text-muted)]">
                                    <div class="font-medium text-[var(--text)]">{{ c.customFields.interest || '—' }}</div>
                                    <div class="text-[11px] font-mono">{{ c.customFields.budget || '' }}</div>
                                </td>
                                <td class="p-4 text-[var(--text-muted)]">{{ c.lastInteraction }}</td>
                                <td class="p-4 text-right">
                                    <button class="p-1 text-[var(--text-muted)] hover:text-[var(--text)]">
                                        <MoreHorizontal class="h-4 w-4" />
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </AppShell>
</template>
