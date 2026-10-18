<script setup lang="ts">
import { ref } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import {
    Shield,
    LayoutDashboard,
    Users,
    Building2,
    Camera,
    CreditCard,
    Webhook,
    Activity,
    Settings,
    LogOut,
    Tag,
    Radio,
    FileText,
    ArrowLeft
} from '@lucide/vue';

const page = usePage();
const isImpersonating = ref(false); // Can be toggled for previewing impersonation banner
</script>

<template>
    <div class="flex h-screen bg-[#0B0D11] text-slate-100 overflow-hidden font-sans">
        <!-- Thin Amber Top Stripe Indicating Admin Mode (Strict Prompt Requirement) -->
        <div class="fixed top-0 left-0 right-0 z-50 flex h-6 items-center justify-between bg-amber-500 px-4 text-[11px] font-bold text-slate-950 uppercase tracking-wider">
            <div class="flex items-center gap-2">
                <Shield class="h-3.5 w-3.5" />
                <span>Admin Mode — Platform Operator Workspace</span>
            </div>
            <div class="flex items-center gap-4 lowercase font-mono font-normal">
                <span>production-v2.4</span>
                <Link href="/app/dashboard" class="font-bold underline hover:opacity-80 uppercase">
                    Return to User App →
                </Link>
            </div>
        </div>

        <!-- Persistent Red Impersonation Banner (Demonstration mode) -->
        <div
            v-if="isImpersonating"
            class="fixed top-6 left-0 right-0 z-40 flex h-8 items-center justify-between bg-rose-600 px-4 text-xs font-semibold text-white shadow-md"
        >
            <div class="flex items-center gap-2">
                <span>⚠️ Impersonating User: <strong>Aanya Sen (aanya@studioperfect.in)</strong></span>
                <span class="rounded bg-black/20 px-2 py-0.5 text-[11px] font-mono">28m 42s left</span>
            </div>
            <button
                type="button"
                @click="isImpersonating = false"
                class="rounded bg-white px-2.5 py-0.5 text-[11px] font-bold text-rose-700 hover:bg-slate-100"
            >
                Stop Impersonating
            </button>
        </div>

        <!-- Charcoal Sidebar (Strict Prompt Requirement: #13161C) -->
        <aside class="mt-6 flex w-64 flex-col border-r border-slate-800 bg-[#13161C]">
            <!-- Admin Brand Header -->
            <div class="flex h-16 items-center justify-between border-b border-slate-800/80 px-4">
                <div class="flex items-center gap-2.5">
                    <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-amber-500/20 text-amber-400 ring-1 ring-amber-500/30">
                        <Shield class="h-4 w-4" />
                    </div>
                    <div>
                        <div class="text-xs font-bold text-white tracking-tight">ReplyFlow Ops</div>
                        <div class="text-[10px] font-semibold text-amber-400 uppercase tracking-wider">Superadmin</div>
                    </div>
                </div>
            </div>

            <!-- Admin Navigation -->
            <nav class="flex-1 overflow-y-auto p-3 space-y-5 text-xs font-medium text-slate-400">
                <!-- Group: Platform Stats -->
                <div class="space-y-1">
                    <div class="px-2 text-[10px] font-bold text-slate-500 uppercase tracking-wider">Platform Analytics</div>
                    <Link
                        href="/admin/dashboard"
                        class="flex items-center gap-2.5 rounded-lg px-2.5 py-2 transition"
                        :class="page.url === '/admin/dashboard' ? 'bg-amber-500/10 text-amber-400 font-semibold' : 'hover:bg-slate-800/60 hover:text-slate-200'"
                    >
                        <LayoutDashboard class="h-4 w-4 shrink-0" />
                        <span>Admin Dashboard</span>
                    </Link>
                </div>

                <!-- Group: Users & Workspaces -->
                <div class="space-y-1">
                    <div class="px-2 text-[10px] font-bold text-slate-500 uppercase tracking-wider">Directory</div>
                    <Link
                        href="/admin/users"
                        class="flex items-center gap-2.5 rounded-lg px-2.5 py-2 transition"
                        :class="page.url.startsWith('/admin/users') ? 'bg-amber-500/10 text-amber-400 font-semibold' : 'hover:bg-slate-800/60 hover:text-slate-200'"
                    >
                        <Users class="h-4 w-4 shrink-0" />
                        <span>Users (1,284)</span>
                    </Link>
                    <Link
                        href="/admin/workspaces"
                        class="flex items-center gap-2.5 rounded-lg px-2.5 py-2 transition hover:bg-slate-800/60 hover:text-slate-200"
                    >
                        <Building2 class="h-4 w-4 shrink-0" />
                        <span>Workspaces</span>
                    </Link>
                    <Link
                        href="/admin/instagram-accounts"
                        class="flex items-center gap-2.5 rounded-lg px-2.5 py-2 transition hover:bg-slate-800/60 hover:text-slate-200"
                    >
                        <Camera class="h-4 w-4 shrink-0" />
                        <span>Connected IG (1,820)</span>
                    </Link>
                </div>

                <!-- Group: Billing & Commercial -->
                <div class="space-y-1">
                    <div class="px-2 text-[10px] font-bold text-slate-500 uppercase tracking-wider">Revenue & Gateway</div>
                    <Link
                        href="/admin/plans"
                        class="flex items-center gap-2.5 rounded-lg px-2.5 py-2 transition hover:bg-slate-800/60 hover:text-slate-200"
                    >
                        <Tag class="h-4 w-4 shrink-0" />
                        <span>Plans & Pricing (₹ / $)</span>
                    </Link>
                    <Link
                        href="/admin/subscriptions"
                        class="flex items-center gap-2.5 rounded-lg px-2.5 py-2 transition hover:bg-slate-800/60 hover:text-slate-200"
                    >
                        <CreditCard class="h-4 w-4 shrink-0" />
                        <span>Subscriptions (312)</span>
                    </Link>
                </div>

                <!-- Group: Logs & Diagnostics -->
                <div class="space-y-1">
                    <div class="px-2 text-[10px] font-bold text-slate-500 uppercase tracking-wider">Observability</div>
                    <Link
                        href="/admin/webhooks"
                        class="flex items-center gap-2.5 rounded-lg px-2.5 py-2 transition hover:bg-slate-800/60 hover:text-slate-200"
                    >
                        <Webhook class="h-4 w-4 shrink-0" />
                        <span>Meta & Billing Webhooks</span>
                    </Link>
                    <Link
                        href="/admin/audit"
                        class="flex items-center gap-2.5 rounded-lg px-2.5 py-2 transition hover:bg-slate-800/60 hover:text-slate-200"
                    >
                        <Activity class="h-4 w-4 shrink-0" />
                        <span>Audit Logs</span>
                    </Link>
                    <Link
                        href="/admin/settings"
                        class="flex items-center gap-2.5 rounded-lg px-2.5 py-2 transition hover:bg-slate-800/60 hover:text-slate-200"
                    >
                        <Settings class="h-4 w-4 shrink-0" />
                        <span>Platform Settings</span>
                    </Link>
                </div>
            </nav>

            <!-- Bottom Back to App Action -->
            <div class="border-t border-slate-800/80 p-3">
                <Link
                    href="/app/dashboard"
                    class="flex w-full items-center justify-between rounded-lg bg-slate-800/50 px-3 py-2 text-xs font-semibold text-slate-300 hover:bg-slate-800 hover:text-white transition"
                >
                    <div class="flex items-center gap-2">
                        <ArrowLeft class="h-3.5 w-3.5" />
                        <span>Back to App</span>
                    </div>
                    <span class="rounded bg-slate-700/60 px-1.5 py-0.5 text-[10px] text-slate-400">User</span>
                </Link>
            </div>
        </aside>

        <!-- Main Admin Canvas -->
        <div class="mt-6 flex flex-1 flex-col overflow-hidden">
            <!-- Admin Header -->
            <header class="flex h-16 items-center justify-between border-b border-slate-800 bg-[#0F1218] px-6">
                <div class="flex items-center gap-3 text-xs text-slate-400">
                    <span>System Status:</span>
                    <span class="inline-flex items-center gap-1.5 font-semibold text-emerald-400">
                        <span class="h-2 w-2 rounded-full bg-emerald-500 animate-pulse"></span>
                        99.2% Webhook Health • Redis Horizon Active
                    </span>
                </div>

                <div class="flex items-center gap-3">
                    <button
                        type="button"
                        @click="isImpersonating = !isImpersonating"
                        class="rounded-md border border-slate-700 bg-slate-800/60 px-2.5 py-1 text-xs text-slate-300 hover:bg-slate-800"
                    >
                        {{ isImpersonating ? 'Hide Demo Impersonation' : 'Test Impersonation Banner' }}
                    </button>
                    <div class="flex items-center gap-2 rounded-full bg-slate-800/80 px-2.5 py-1 text-xs text-slate-300">
                        <div class="h-2 w-2 rounded-full bg-amber-400"></div>
                        <span>Operator: root@replyflow</span>
                    </div>
                </div>
            </header>

            <!-- Main Content Slot -->
            <main class="flex-1 overflow-y-auto p-6 lg:p-8">
                <slot />
            </main>
        </div>
    </div>
</template>
