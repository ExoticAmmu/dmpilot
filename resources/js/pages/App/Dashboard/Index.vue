<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { Bot, MessageSquare, Users, ArrowRight, Zap, CheckCircle2, ShieldCheck } from '@lucide/vue';
import InstagramIcon from '@/components/icons/InstagramIcon.vue';
import AppLayout from '@/layouts/AppLayout.vue';

interface Props {
    workspace: {
        id: number;
        ulid: string;
        name: string;
        timezone: string;
    } | null;
    stats: {
        instagram_accounts_count: number;
        active_automations_count: number;
        total_contacts_count: number;
        total_messages_sent: number;
    };
}

defineProps<Props>();
</script>

<template>
    <AppLayout>
        <Head title="App Dashboard" />

        <div class="flex flex-1 flex-col gap-6 p-6">
            <!-- Header Banner -->
            <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-pink-600 via-purple-600 to-indigo-600 p-8 text-white shadow-xl">
                <div class="relative z-10 max-w-2xl">
                    <div class="inline-flex items-center gap-2 rounded-full bg-white/20 px-3 py-1 text-xs font-semibold backdrop-blur-sm">
                        <Zap class="h-3.5 w-3.5" />
                        <span>Workspace: {{ workspace?.name ?? 'Personal Workspace' }}</span>
                    </div>
                    <h1 class="mt-4 text-3xl font-extrabold tracking-tight sm:text-4xl">
                        Instagram DM Automation Platform
                    </h1>
                    <p class="mt-2 text-sm text-pink-100 sm:text-base">
                        Scale your creator funnel, turn comments into automated DMs, and manage conversations with zero delay.
                    </p>
                </div>
                <div class="absolute -right-12 -top-12 h-64 w-64 rounded-full bg-white/10 blur-2xl" />
            </div>

            <!-- Stats Grid -->
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <div class="rounded-xl border border-sidebar-border bg-card p-5 shadow-xs">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-medium text-muted-foreground uppercase tracking-wider">Connected Accounts</span>
                        <div class="rounded-lg bg-pink-500/10 p-2 text-pink-600 dark:text-pink-400">
                            <InstagramIcon class="h-5 w-5" />
                        </div>
                    </div>
                    <div class="mt-3">
                        <span class="text-3xl font-bold">{{ stats.instagram_accounts_count }}</span>
                        <span class="ml-2 text-xs text-muted-foreground">Professional</span>
                    </div>
                </div>

                <div class="rounded-xl border border-sidebar-border bg-card p-5 shadow-xs">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-medium text-muted-foreground uppercase tracking-wider">Active Automations</span>
                        <div class="rounded-lg bg-purple-500/10 p-2 text-purple-600 dark:text-purple-400">
                            <Bot class="h-5 w-5" />
                        </div>
                    </div>
                    <div class="mt-3">
                        <span class="text-3xl font-bold">{{ stats.active_automations_count }}</span>
                        <span class="ml-2 text-xs text-muted-foreground">Running live</span>
                    </div>
                </div>

                <div class="rounded-xl border border-sidebar-border bg-card p-5 shadow-xs">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-medium text-muted-foreground uppercase tracking-wider">Audience & CRM</span>
                        <div class="rounded-lg bg-indigo-500/10 p-2 text-indigo-600 dark:text-indigo-400">
                            <Users class="h-5 w-5" />
                        </div>
                    </div>
                    <div class="mt-3">
                        <span class="text-3xl font-bold">{{ stats.total_contacts_count }}</span>
                        <span class="ml-2 text-xs text-muted-foreground">Contacts tracked</span>
                    </div>
                </div>

                <div class="rounded-xl border border-sidebar-border bg-card p-5 shadow-xs">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-medium text-muted-foreground uppercase tracking-wider">Automated DMs Sent</span>
                        <div class="rounded-lg bg-emerald-500/10 p-2 text-emerald-600 dark:text-emerald-400">
                            <MessageSquare class="h-5 w-5" />
                        </div>
                    </div>
                    <div class="mt-3">
                        <span class="text-3xl font-bold">{{ stats.total_messages_sent }}</span>
                        <span class="ml-2 text-xs text-emerald-600 dark:text-emerald-400">100% delivered</span>
                    </div>
                </div>
            </div>

            <!-- Getting Started Checklist -->
            <div class="rounded-2xl border border-sidebar-border bg-card p-6 shadow-xs">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-lg font-bold">Quick Start Checklist</h2>
                        <p class="text-xs text-muted-foreground">Complete these steps to activate your Instagram automations</p>
                    </div>
                    <span class="inline-flex items-center gap-1 rounded-full bg-emerald-500/10 px-2.5 py-0.5 text-xs font-semibold text-emerald-600 dark:text-emerald-400">
                        <ShieldCheck class="h-3.5 w-3.5" />
                        Meta Compliance Ready
                    </span>
                </div>

                <div class="mt-6 space-y-3">
                    <div class="flex items-center justify-between rounded-xl border border-sidebar-border/60 p-4 transition-all hover:bg-accent/40">
                        <div class="flex items-center gap-3">
                            <div class="flex h-8 w-8 items-center justify-center rounded-full bg-pink-500/10 text-pink-600 font-semibold text-sm">1</div>
                            <div>
                                <h3 class="text-sm font-semibold">Connect Instagram Business Account</h3>
                                <p class="text-xs text-muted-foreground">Authorize your Instagram Professional page via Meta OAuth</p>
                            </div>
                        </div>
                        <button class="inline-flex items-center gap-1 rounded-lg bg-pink-600 px-3 py-1.5 text-xs font-semibold text-white shadow-xs hover:bg-pink-700">
                            Connect
                            <ArrowRight class="h-3 w-3" />
                        </button>
                    </div>

                    <div class="flex items-center justify-between rounded-xl border border-sidebar-border/60 p-4 transition-all hover:bg-accent/40">
                        <div class="flex items-center gap-3">
                            <div class="flex h-8 w-8 items-center justify-center rounded-full bg-purple-500/10 text-purple-600 font-semibold text-sm">2</div>
                            <div>
                                <h3 class="text-sm font-semibold">Build a Visual Comment-to-DM Flow</h3>
                                <p class="text-xs text-muted-foreground">Set keyword triggers on your posts and connect auto-DM links in Vue Flow</p>
                            </div>
                        </div>
                        <button class="inline-flex items-center gap-1 rounded-lg bg-secondary px-3 py-1.5 text-xs font-semibold text-secondary-foreground shadow-xs hover:bg-accent">
                            New Flow
                            <ArrowRight class="h-3 w-3" />
                        </button>
                    </div>

                    <div class="flex items-center justify-between rounded-xl border border-sidebar-border/60 p-4 transition-all hover:bg-accent/40">
                        <div class="flex items-center gap-3">
                            <div class="flex h-8 w-8 items-center justify-center rounded-full bg-indigo-500/10 text-indigo-600 font-semibold text-sm">3</div>
                            <div>
                                <h3 class="text-sm font-semibold">Test with Webhook Simulator</h3>
                                <p class="text-xs text-muted-foreground">Simulate incoming comments and verify automated DM delivery</p>
                            </div>
                        </div>
                        <button class="inline-flex items-center gap-1 rounded-lg bg-secondary px-3 py-1.5 text-xs font-semibold text-secondary-foreground shadow-xs hover:bg-accent">
                            Simulator
                            <ArrowRight class="h-3 w-3" />
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
