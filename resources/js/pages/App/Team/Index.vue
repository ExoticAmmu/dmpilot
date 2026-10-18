<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { UserPlus, Shield, Mail, MoreHorizontal } from '@lucide/vue';

const teamMembers = [
    { name: 'Aanya Sen', email: 'aanya@studioperfect.in', role: 'Workspace Owner', status: 'Active', avatarBg: 'bg-violet-600' },
    { name: 'Karan Mehra', email: 'karan@studioperfect.in', role: 'Support Agent', status: 'Active', avatarBg: 'bg-sky-600' },
    { name: 'Rhea Patel', email: 'rhea@studioperfect.in', role: 'Content Creator', status: 'Active', avatarBg: 'bg-emerald-600' }
];
</script>

<template>
    <AppLayout>
        <div class="space-y-6 max-w-4xl">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold tracking-tight text-[var(--text)]">Team & Permissions</h1>
                    <p class="text-xs text-[var(--text-muted)] mt-1">Manage collaborators who can reply to DMs, edit flows, and view analytics.</p>
                </div>
                <button class="inline-flex items-center gap-1.5 rounded-[var(--radius-md)] bg-[var(--brand)] px-4 py-2 text-xs font-semibold text-white shadow-sm hover:bg-[var(--brand-600)]">
                    <UserPlus class="h-3.5 w-3.5" />
                    <span>Invite Teammate</span>
                </button>
            </div>

            <!-- Team Members Table -->
            <div class="rounded-[var(--radius-lg)] border border-[var(--border)] bg-[var(--surface)] overflow-hidden shadow-sm">
                <table class="w-full text-left text-xs">
                    <thead class="border-b border-[var(--border)] bg-[var(--surface-2)] text-[var(--text-muted)]">
                        <tr>
                            <th class="p-4 font-semibold">User</th>
                            <th class="p-4 font-semibold">Role</th>
                            <th class="p-4 font-semibold">Status</th>
                            <th class="p-4 font-semibold text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[var(--border)]">
                        <tr v-for="(m, idx) in teamMembers" :key="idx" class="hover:bg-[var(--surface-2)]/50">
                            <td class="p-4 flex items-center gap-3">
                                <div class="flex h-8 w-8 items-center justify-center rounded-full text-white font-bold" :class="m.avatarBg">
                                    {{ m.name[0] }}
                                </div>
                                <div>
                                    <div class="font-semibold text-[var(--text)]">{{ m.name }}</div>
                                    <div class="text-[11px] text-[var(--text-muted)]">{{ m.email }}</div>
                                </div>
                            </td>
                            <td class="p-4 font-medium text-[var(--text)]">{{ m.role }}</td>
                            <td class="p-4">
                                <span class="rounded-full bg-emerald-500/10 px-2 py-0.5 text-[10px] font-semibold text-emerald-600 dark:text-emerald-400">
                                    {{ m.status }}
                                </span>
                            </td>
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
    </AppLayout>
</template>
