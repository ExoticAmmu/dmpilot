<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { Users, Building2, Bot, Server, CheckCircle2, Shield, Activity, RefreshCw, Webhook, CreditCard } from '@lucide/vue';
import AdminShell from '@/layouts/AdminShell.vue';
import { mockAdminKpis, mockWebhookLogs, mockAuditLogs } from '@/mock/admin';

interface Props {
    metrics?: {
        total_users: number;
        total_workspaces: number;
        total_instagram_accounts: number;
        total_automations: number;
    };
    system_health?: {
        status: string;
        php_version: string;
        laravel_version: string;
    };
}

withDefaults(
    defineProps<Props>(),
    {
        metrics: () => ({
            total_users: 1284,
            total_workspaces: 948,
            total_instagram_accounts: 1820,
            total_automations: 8
        }),
        system_health: () => ({
            status: 'Operational',
            php_version: '8.4.0',
            laravel_version: '13.0.0'
        })
    }
);
</script>

<template>
    <AdminShell>
        <Head title="Platform Operator Dashboard" />

        <div class="space-y-6">
            <!-- Header Banner -->
            <div class="flex flex-col justify-between gap-4 rounded-2xl border border-slate-800 bg-gradient-to-r from-slate-900 via-slate-900 to-amber-950/40 p-6 md:flex-row md:items-center">
                <div>
                    <div class="inline-flex items-center gap-2 rounded-full bg-amber-500/10 px-3 py-1 text-xs font-semibold text-amber-400 ring-1 ring-amber-500/20">
                        <Shield class="h-3.5 w-3.5" />
                        <span>Superadmin Operations</span>
                    </div>
                    <h1 class="mt-3 text-2xl font-bold tracking-tight text-white md:text-3xl">
                        Platform Operator Overview
                    </h1>
                    <p class="mt-1 text-xs text-slate-400 md:text-sm">
                        Global oversight of DMPilot multi-tenant workspaces, connected Meta accounts, and system queues.
                    </p>
                </div>

                <div class="flex items-center gap-3">
                    <span class="inline-flex items-center gap-1.5 rounded-xl border border-slate-700 bg-slate-800/80 px-3 py-2 text-xs font-medium text-slate-200">
                        <span class="h-2 w-2 rounded-full bg-emerald-400 animate-pulse" />
                        System: {{ system_health.status }}
                    </span>
                </div>
            </div>

            <!-- Global Metrics Grid -->
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <div class="rounded-xl border border-slate-800 bg-slate-900/60 p-5 backdrop-blur-sm">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-medium text-slate-400 uppercase tracking-wider">Total Users</span>
                        <div class="rounded-lg bg-blue-500/10 p-2 text-blue-400">
                            <Users class="h-5 w-5" />
                        </div>
                    </div>
                    <div class="mt-3">
                        <span class="text-3xl font-bold text-white">{{ metrics.total_users }}</span>
                        <span class="ml-2 text-xs text-slate-400">Registered</span>
                    </div>
                </div>

                <div class="rounded-xl border border-slate-800 bg-slate-900/60 p-5 backdrop-blur-sm">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-medium text-slate-400 uppercase tracking-wider">Workspaces</span>
                        <div class="rounded-lg bg-indigo-500/10 p-2 text-indigo-400">
                            <Building2 class="h-5 w-5" />
                        </div>
                    </div>
                    <div class="mt-3">
                        <span class="text-3xl font-bold text-white">{{ metrics.total_workspaces }}</span>
                        <span class="ml-2 text-xs text-slate-400">Active tenants</span>
                    </div>
                </div>

                <div class="rounded-xl border border-slate-800 bg-slate-900/60 p-5 backdrop-blur-sm">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-medium text-slate-400 uppercase tracking-wider">Instagram Pages</span>
                        <div class="rounded-lg bg-pink-500/10 p-2 text-pink-400">
                            <InstagramIcon class="h-5 w-5" />
                        </div>
                    </div>
                    <div class="mt-3">
                        <span class="text-3xl font-bold text-white">{{ metrics.total_instagram_accounts }}</span>
                        <span class="ml-2 text-xs text-slate-400">Tokens encrypted</span>
                    </div>
                </div>

                <div class="rounded-xl border border-slate-800 bg-slate-900/60 p-5 backdrop-blur-sm">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-medium text-slate-400 uppercase tracking-wider">Live Automations</span>
                        <div class="rounded-lg bg-amber-500/10 p-2 text-amber-400">
                            <Bot class="h-5 w-5" />
                        </div>
                    </div>
                    <div class="mt-3">
                        <span class="text-3xl font-bold text-white">{{ metrics.total_automations }}</span>
                        <span class="ml-2 text-xs text-slate-400">Configured workflows</span>
                    </div>
                </div>
            </div>

            <!-- Health & Quick Actions Grid -->
            <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
                <!-- System Diagnostics -->
                <div class="rounded-xl border border-slate-800 bg-slate-900/60 p-6 backdrop-blur-sm lg:col-span-2">
                    <div class="flex items-center justify-between border-b border-slate-800 pb-4">
                        <div class="flex items-center gap-2.5">
                            <Server class="h-5 w-5 text-amber-400" />
                            <h2 class="text-sm font-bold text-white">System Environment & Infrastructure</h2>
                        </div>
                        <span class="inline-flex items-center gap-1 text-xs font-semibold text-emerald-400">
                            <CheckCircle2 class="h-3.5 w-3.5" />
                            Operational
                        </span>
                    </div>

                    <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div class="rounded-lg border border-slate-800/80 bg-slate-950/40 p-4">
                            <span class="text-xs text-slate-400">PHP Runtime</span>
                            <div class="mt-1 text-base font-semibold text-white">PHP {{ system_health.php_version }}</div>
                            <span class="text-[11px] text-emerald-400">OpCache Active</span>
                        </div>

                        <div class="rounded-lg border border-slate-800/80 bg-slate-950/40 p-4">
                            <span class="text-xs text-slate-400">Laravel Framework</span>
                            <div class="mt-1 text-base font-semibold text-white">v{{ system_health.laravel_version }}</div>
                            <span class="text-[11px] text-emerald-400">Application Key Configured</span>
                        </div>

                        <div class="rounded-lg border border-slate-800/80 bg-slate-950/40 p-4">
                            <span class="text-xs text-slate-400">Database Engine</span>
                            <div class="mt-1 text-base font-semibold text-white">MySQL / PostgreSQL</div>
                            <span class="text-[11px] text-emerald-400">Workspace Multi-Tenancy Scoped</span>
                        </div>

                        <div class="rounded-lg border border-slate-800/80 bg-slate-950/40 p-4">
                            <span class="text-xs text-slate-400">Queue & Redis</span>
                            <div class="mt-1 text-base font-semibold text-white">Redis + Horizon</div>
                            <span class="text-[11px] text-amber-400">Async Webhook Ingestion</span>
                        </div>
                    </div>
                </div>

                <!-- Admin Quick Actions -->
                <div class="rounded-xl border border-slate-800 bg-slate-900/60 p-6 backdrop-blur-sm">
                    <div class="flex items-center gap-2.5 border-b border-slate-800 pb-4">
                        <Activity class="h-5 w-5 text-amber-400" />
                        <h2 class="text-sm font-bold text-white">Operator Controls</h2>
                    </div>

                    <div class="mt-4 space-y-3">
                        <button class="flex w-full items-center justify-between rounded-lg border border-slate-800 bg-slate-800/40 px-3.5 py-2.5 text-xs font-semibold text-slate-200 transition-colors hover:bg-slate-800 hover:text-white">
                            <span>System Settings & Secrets</span>
                            <span class="text-[10px] text-amber-400 uppercase tracking-wider">AES-256</span>
                        </button>

                        <button class="flex w-full items-center justify-between rounded-lg border border-slate-800 bg-slate-800/40 px-3.5 py-2.5 text-xs font-semibold text-slate-200 transition-colors hover:bg-slate-800 hover:text-white">
                            <span>Inspect Audit Log</span>
                            <span class="text-[10px] text-slate-400 uppercase tracking-wider">Spatie</span>
                        </button>

                        <button class="flex w-full items-center justify-between rounded-lg border border-slate-800 bg-slate-800/40 px-3.5 py-2.5 text-xs font-semibold text-slate-200 transition-colors hover:bg-slate-800 hover:text-white">
                            <span>Clear Redis Cache</span>
                            <RefreshCw class="h-3 w-3 text-slate-400" />
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </AdminShell>
</template>
