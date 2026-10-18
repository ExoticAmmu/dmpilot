<script setup lang="ts">
import { ref } from 'vue';
import AdminLayout from '@/layouts/admin/AdminLayout.vue';
import { mockAdminUsers, type AdminUserRow } from '@/mock/admin';
import StatusPill from '@/components/replyflow/StatusPill.vue';
import { Search, LogIn } from '@lucide/vue';

const users = ref<AdminUserRow[]>(mockAdminUsers);
</script>

<template>
    <AdminLayout>
        <div class="space-y-6">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-xl font-bold text-gray-900">Platform Users Directory</h1>
                    <p class="text-xs text-gray-500 mt-1">Global oversight of all registered users across workspaces.</p>
                </div>
            </div>

            <!-- Table Card -->
            <div class="rounded-xl border border-gray-200/80 bg-white shadow-2xs overflow-hidden">
                <div class="p-4 border-b border-gray-100 flex items-center justify-between">
                    <div class="relative w-72">
                        <Search class="absolute left-3 top-2.5 h-3.5 w-3.5 text-gray-400" />
                        <input
                            type="text"
                            placeholder="Search by email or name..."
                            class="w-full rounded-lg border border-gray-200 bg-white py-1.5 pl-9 pr-3 text-xs text-gray-800 placeholder-gray-400 focus:border-indigo-500 focus:outline-none"
                        />
                    </div>
                    <span class="text-xs text-gray-400">{{ users.length }} users shown</span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs text-gray-700">
                        <thead class="border-b border-gray-100 bg-gray-50/60 text-gray-500">
                            <tr>
                                <th class="p-4 font-semibold">User</th>
                                <th class="p-4 font-semibold">Plan</th>
                                <th class="p-4 font-semibold">Auth Provider</th>
                                <th class="p-4 font-semibold">IG Accounts</th>
                                <th class="p-4 font-semibold">Status</th>
                                <th class="p-4 font-semibold text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            <tr v-for="u in users" :key="u.id" class="hover:bg-gray-50/60 transition-colors">
                                <td class="p-4">
                                    <div class="font-semibold text-gray-900">{{ u.name }}</div>
                                    <div class="text-[11px] text-gray-400">{{ u.email }}</div>
                                </td>
                                <td class="p-4 font-semibold text-indigo-600">{{ u.plan }}</td>
                                <td class="p-4 uppercase text-[10px] tracking-wider font-semibold text-gray-500">{{ u.provider }}</td>
                                <td class="p-4 tabular-nums text-gray-600">{{ u.connectedAccountsCount }} connected</td>
                                <td class="p-4">
                                    <StatusPill :status="u.status" :variant="u.status === 'active' ? 'live' : 'error'" />
                                </td>
                                <td class="p-4 text-right">
                                    <button class="inline-flex cursor-pointer items-center gap-1 rounded-lg bg-indigo-50 px-2.5 py-1 text-xs font-semibold text-indigo-700 hover:bg-indigo-100 transition-colors">
                                        <LogIn class="h-3 w-3" />
                                        <span>Impersonate</span>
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
