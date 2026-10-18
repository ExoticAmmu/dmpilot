<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import { Shield, LayoutDashboard, Users, Building2, CreditCard, Webhook, Activity, Settings, LogOut } from '@lucide/vue';
import InstagramIcon from '@/components/icons/InstagramIcon.vue';
import { Toaster } from '@/components/ui/sonner';

const page = usePage();
</script>

<template>
    <div class="flex min-h-screen bg-slate-950 text-slate-100">
        <!-- Admin Dark Sidebar with Amber/Violet Accent -->
        <aside class="flex w-64 flex-col border-r border-slate-800 bg-slate-900/80 backdrop-blur-md">
            <!-- Brand Header -->
            <div class="flex h-16 items-center gap-2.5 border-b border-slate-800 px-6">
                <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-amber-500/10 text-amber-400 ring-1 ring-amber-500/30">
                    <Shield class="h-5 w-5" />
                </div>
                <div>
                    <span class="text-sm font-bold tracking-tight text-white">DMPilot Admin</span>
                    <span class="block text-[10px] font-semibold text-amber-400 uppercase tracking-wider">Platform Operator</span>
                </div>
            </div>

            <!-- Navigation Links -->
            <nav class="flex-1 space-y-1.5 p-4 text-xs font-medium text-slate-400">
                <Link
                    href="/admin/dashboard"
                    class="flex items-center gap-3 rounded-lg px-3 py-2 text-slate-200 transition-colors hover:bg-slate-800 hover:text-white"
                    :class="{ 'bg-slate-800/90 text-amber-400': page.url === '/admin/dashboard' }"
                >
                    <LayoutDashboard class="h-4 w-4" />
                    <span>Dashboard</span>
                </Link>

                <div class="pt-4 pb-1 text-[10px] font-semibold text-slate-500 uppercase tracking-wider">Management</div>

                <a href="#users" class="flex items-center gap-3 rounded-lg px-3 py-2 transition-colors hover:bg-slate-800 hover:text-white">
                    <Users class="h-4 w-4" />
                    <span>Users & Access</span>
                </a>

                <a href="#workspaces" class="flex items-center gap-3 rounded-lg px-3 py-2 transition-colors hover:bg-slate-800 hover:text-white">
                    <Building2 class="h-4 w-4" />
                    <span>Workspaces</span>
                </a>

                <a href="#accounts" class="flex items-center gap-3 rounded-lg px-3 py-2 transition-colors hover:bg-slate-800 hover:text-white">
                    <InstagramIcon class="h-4 w-4" />
                    <span>Instagram Accounts</span>
                </a>

                <a href="#billing" class="flex items-center gap-3 rounded-lg px-3 py-2 transition-colors hover:bg-slate-800 hover:text-white">
                    <CreditCard class="h-4 w-4" />
                    <span>Subscriptions & Billing</span>
                </a>

                <div class="pt-4 pb-1 text-[10px] font-semibold text-slate-500 uppercase tracking-wider">Observability</div>

                <a href="#webhooks" class="flex items-center gap-3 rounded-lg px-3 py-2 transition-colors hover:bg-slate-800 hover:text-white">
                    <Webhook class="h-4 w-4" />
                    <span>Meta Webhook Logs</span>
                </a>

                <a href="#audit" class="flex items-center gap-3 rounded-lg px-3 py-2 transition-colors hover:bg-slate-800 hover:text-white">
                    <Activity class="h-4 w-4" />
                    <span>Audit Trail</span>
                </a>

                <a href="#settings" class="flex items-center gap-3 rounded-lg px-3 py-2 transition-colors hover:bg-slate-800 hover:text-white">
                    <Settings class="h-4 w-4" />
                    <span>Platform Settings</span>
                </a>
            </nav>

            <!-- Admin Footer -->
            <div class="border-t border-slate-800 p-4">
                <Link
                    href="/app/dashboard"
                    class="flex w-full items-center justify-between rounded-lg bg-slate-800/60 px-3 py-2 text-xs font-semibold text-slate-300 hover:bg-slate-800 hover:text-white"
                >
                    <span>Back to User App</span>
                    <LogOut class="h-3.5 w-3.5 text-slate-400" />
                </Link>
            </div>
        </aside>

        <!-- Main Content Area -->
        <main class="flex-1 overflow-y-auto">
            <header class="flex h-16 items-center justify-between border-b border-slate-800 bg-slate-900/40 px-8">
                <div class="text-xs text-slate-400">
                    Environment: <span class="font-semibold text-emerald-400">Production Ready</span>
                </div>
                <div class="flex items-center gap-3">
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-500/10 px-2.5 py-1 text-xs font-semibold text-amber-400 ring-1 ring-amber-500/20">
                        Admin Role Verified
                    </span>
                </div>
            </header>

            <div class="p-8">
                <slot />
            </div>
        </main>
        <Toaster />
    </div>
</template>
