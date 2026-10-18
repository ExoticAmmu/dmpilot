<script setup lang="ts">
import { ref } from 'vue';
import AdminShell from '@/layouts/AdminShell.vue';
import { mockAdminUsers, type AdminUserRow } from '@/mock/admin';
import StatusPill from '@/components/replyflow/StatusPill.vue';
import { Search, UserCheck, ShieldAlert, LogIn } from '@lucide/vue';

const users = ref<AdminUserRow[]>(mockAdminUsers);
</script>

<template>
    <AdminShell>
        <div class="space-y-6">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-xl font-bold text-white">Platform Users Directory</h1>
                    <p class="text-xs text-slate-400 mt-1">Global oversight of all 1,284 registered users across workspaces.</p>
                </div>
            </div>

            <!-- Table -->
            <div class="rounded-xl border border-slate-800 bg-[#13161C] overflow-hidden">
                <div class="p-4 border-b border-slate-800 flex items-center justify-between">
                    <div class="relative w-64">
                        <Search class="absolute left-3 top-2.5 h-3.5 w-3.5 text-slate-500" />
                        <input
                            type="text"
                            placeholder="Search by email or name..."
                            class="w-full rounded-lg border border-slate-700 bg-slate-900 py-1.5 pl-9 pr-3 text-xs text-slate-200 outline-none"
                        />
                    </div>
                    <span class="text-xs text-slate-400">{{ users.length }} users shown</span>
                </div>

                <table class="w-full text-left text-xs text-slate-300">
                    <thead class="border-b border-slate-800 bg-slate-900/60 text-slate-400">
                        <tr>
                            <th class="p-4 font-semibold">User</th>
                            <th class="p-4 font-semibold">Plan</th>
                            <th class="p-4 font-semibold">Auth Provider</th>
                            <th class="p-4 font-semibold">IG Accounts</th>
                            <th class="p-4 font-semibold">Status</th>
                            <th class="p-4 font-semibold text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800">
                        <tr v-for="u in users" :key="u.id" class="hover:bg-slate-800/40">
                            <td class="p-4">
                                <div class="font-bold text-white">{{ u.name }}</div>
                                <div class="text-[11px] text-slate-400">{{ u.email }}</div>
                            </td>
                            <td class="p-4 font-semibold text-amber-400">{{ u.plan }}</td>
                            <td class="p-4 uppercase text-[10px] tracking-wider font-semibold text-slate-400">{{ u.provider }}</td>
                            <td class="p-4 tabular-nums">{{ u.connectedAccountsCount }} connected</td>
                            <td class="p-4">
                                <StatusPill :status="u.status" :variant="u.status === 'active' ? 'live' : 'error'" />
                            </td>
                            <td class="p-4 text-right">
                                <button class="inline-flex items-center gap-1 rounded bg-amber-500/10 px-2 py-1 text-xs font-semibold text-amber-400 hover:bg-amber-500/20">
                                    <LogIn class="h-3 w-3" />
                                    <span>Impersonate</span>
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </AdminShell>
</template>
