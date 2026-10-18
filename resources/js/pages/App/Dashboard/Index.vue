<script setup lang="ts">
import { ref } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';

interface Props {
    workspace?: {
        id: number;
        ulid: string;
        name: string;
        timezone: string;
    } | null;
    stats?: {
        instagram_accounts_count: number;
        active_automations_count: number;
        total_contacts_count: number;
        total_messages_sent: number;
    };
}

withDefaults(defineProps<Props>(), {
    workspace: null,
    stats: () => ({
        instagram_accounts_count: 3,
        active_automations_count: 8,
        total_contacts_count: 1420,
        total_messages_sent: 24890
    })
});

const showOnboarding = ref(true);
</script>

<template>
    <AppLayout>
        <Head title="Creator Dashboard • ReplyFlow" />

        <div class="flex flex-col gap-6 max-w-[1600px] w-full mx-auto">
            <!-- Top Greeting & Header Bar -->
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                <div class="flex flex-col min-w-0">
                    <div class="flex items-center gap-1.5 text-[var(--text-muted)] text-[11px] font-semibold uppercase tracking-wider mb-1">
                        <span class="w-2 h-2 rounded-full bg-[var(--brand)] animate-pulse"></span>
                        <span>Unified Creator Suite</span>
                        <span class="text-[var(--border)]">/</span>
                        <span>Live Workspace</span>
                    </div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-[var(--text)] flex items-center gap-2">
                        Good morning, Aanya <span class="inline-block transform hover:rotate-12 transition-transform cursor-default">👋</span>
                    </h1>
                    <p class="text-xs sm:text-sm text-[var(--text-muted)] mt-1">
                        Here is what happened across your <span class="font-semibold text-[var(--text)]">3 Instagram accounts</span> today.
                    </p>
                </div>

                <!-- Action Controls Group -->
                <div class="flex flex-wrap items-center gap-2 pt-2 lg:pt-0">
                    <!-- Date Selector Pill -->
                    <button class="inline-flex items-center gap-2 px-3.5 py-2 rounded-[var(--radius-md)] border border-[var(--border)] bg-[var(--surface)] text-xs font-semibold text-[var(--text)] shadow-xs hover:bg-[var(--surface-2)] transition" type="button">
                        <svg class="h-4 w-4 text-[var(--text-muted)]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                            <line x1="16" y1="2" x2="16" y2="6"></line>
                            <line x1="8" y1="2" x2="8" y2="6"></line>
                            <line x1="3" y1="10" x2="21" y2="10"></line>
                        </svg>
                        <span>Last 30 Days</span>
                        <svg class="h-3.5 w-3.5 text-[var(--text-muted)]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polyline points="6 9 12 15 18 9"></polyline>
                        </svg>
                    </button>

                    <!-- Secondary Action: Open Inbox -->
                    <Link href="/app/inbox" class="inline-flex items-center gap-2 px-3.5 py-2 rounded-[var(--radius-md)] border border-[var(--border)] bg-[var(--surface)] text-xs font-semibold text-[var(--text)] shadow-xs hover:bg-[var(--surface-2)] transition">
                        <svg class="h-4 w-4 text-[var(--brand)]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polyline points="22 12 16 12 14 15 10 15 8 12 2 12"></polyline>
                            <path d="M5.45 5.11L2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.45-6.89A2 2 0 0 0 16.76 4H7.24a2 2 0 0 0-1.79 1.11z"></path>
                        </svg>
                        <span>Open Inbox</span>
                        <span class="px-1.5 py-0.2 rounded-full bg-[var(--coral)]/15 text-[var(--coral)] font-bold text-[10px]">4</span>
                    </Link>

                    <!-- Primary Violet Action: Create New Flow -->
                    <Link href="/app/flows/new/builder" class="inline-flex items-center gap-2 px-4 py-2 rounded-[var(--radius-md)] bg-[var(--brand)] text-xs font-semibold text-white shadow-sm hover:bg-[var(--brand-600)] transition active:scale-95">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor">
                            <polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polygon>
                        </svg>
                        <span>Create New Flow</span>
                    </Link>
                </div>
            </div>

            <!-- 4 High Impact Stat Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
                <!-- Metric 1: New Contacts -->
                <div class="p-5 rounded-[var(--radius-lg)] border border-[var(--border)] bg-[var(--surface)] shadow-xs flex flex-col justify-between hover:border-[var(--brand)]/40 transition relative overflow-hidden group">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-semibold text-[var(--text-muted)]">New Contacts</span>
                        <span class="inline-flex items-center gap-0.5 px-2 py-0.5 rounded-full bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 text-xs font-bold tabular-nums">
                            +18.4%
                        </span>
                    </div>
                    <div class="flex items-baseline justify-between mt-4">
                        <div class="flex flex-col">
                            <span class="text-3xl font-extrabold text-[var(--text)] tabular-nums tracking-tight">1,420</span>
                            <span class="text-[11px] text-[var(--text-muted)] mt-0.5">vs 1,199 last month</span>
                        </div>
                        <!-- Sparkline in Primary Violet -->
                        <svg class="w-20 h-10 overflow-visible text-[var(--brand)]" fill="none" viewBox="0 0 100 40">
                            <path d="M0 32 Q 20 28, 35 18 T 65 22 T 100 4" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"></path>
                            <path d="M0 32 Q 20 28, 35 18 T 65 22 T 100 4 L 100 40 L 0 40 Z" fill="currentColor" fill-opacity="0.12"></path>
                            <circle cx="100" cy="4" fill="currentColor" r="3.5"></circle>
                        </svg>
                    </div>
                </div>

                <!-- Metric 2: Messages Processed -->
                <div class="p-5 rounded-[var(--radius-lg)] border border-[var(--border)] bg-[var(--surface)] shadow-xs flex flex-col justify-between hover:border-[var(--brand)]/40 transition relative overflow-hidden group">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-semibold text-[var(--text-muted)]">Messages Processed</span>
                        <span class="inline-flex items-center gap-0.5 px-2 py-0.5 rounded-full bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 text-xs font-bold tabular-nums">
                            +12.1%
                        </span>
                    </div>
                    <div class="flex items-baseline justify-between mt-4">
                        <div class="flex flex-col">
                            <span class="text-3xl font-extrabold text-[var(--text)] tabular-nums tracking-tight">24,890</span>
                            <span class="text-[11px] text-[var(--text-muted)] mt-0.5">Inbound & outbound</span>
                        </div>
                        <!-- Sparkline in Primary Container -->
                        <svg class="w-20 h-10 overflow-visible text-[var(--coral)]" fill="none" viewBox="0 0 100 40">
                            <path d="M0 36 Q 25 30, 40 24 T 75 14 T 100 8" stroke="currentColor" stroke-linecap="round" stroke-width="2.5"></path>
                            <path d="M0 36 Q 25 30, 40 24 T 75 14 T 100 8 L 100 40 L 0 40 Z" fill="currentColor" fill-opacity="0.12"></path>
                            <circle cx="100" cy="8" fill="currentColor" r="3.5"></circle>
                        </svg>
                    </div>
                </div>

                <!-- Metric 3: Automation Rate -->
                <div class="p-5 rounded-[var(--radius-lg)] border border-[var(--border)] bg-[var(--surface)] shadow-xs flex flex-col justify-between hover:border-[var(--brand)]/40 transition relative overflow-hidden group">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-semibold text-[var(--text-muted)]">Automation Rate</span>
                        <span class="inline-flex items-center gap-0.5 px-2 py-0.5 rounded-full bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 text-xs font-bold tabular-nums">
                            +3.2%
                        </span>
                    </div>
                    <div class="flex items-baseline justify-between mt-4">
                        <div class="flex flex-col">
                            <div class="flex items-baseline gap-1.5">
                                <span class="text-3xl font-extrabold text-[var(--text)] tabular-nums tracking-tight">89.4%</span>
                                <span class="text-[11px] font-bold text-[var(--brand)] uppercase tracking-wider">Tier 1</span>
                            </div>
                            <span class="text-[11px] text-[var(--text-muted)] mt-0.5">22,251 auto-resolved</span>
                        </div>
                        <!-- Progress Ring mini indicator -->
                        <div class="relative w-11 h-11 flex items-center justify-center">
                            <svg class="w-full h-full -rotate-90" viewBox="0 0 36 36">
                                <path class="text-[var(--border)]" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" fill="none" stroke="currentColor" stroke-width="3.5"></path>
                                <path class="text-[var(--brand)]" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" fill="none" stroke="currentColor" stroke-dasharray="89.4, 100" stroke-linecap="round" stroke-width="3.5"></path>
                            </svg>
                            <span class="absolute text-[10px] font-bold text-[var(--text)]">89%</span>
                        </div>
                    </div>
                </div>

                <!-- Metric 4: Avg Response Time -->
                <div class="p-5 rounded-[var(--radius-lg)] border border-[var(--border)] bg-[var(--surface)] shadow-xs flex flex-col justify-between hover:border-[var(--brand)]/40 transition relative overflow-hidden group">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-semibold text-[var(--text-muted)]">Avg Response Time</span>
                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 text-xs font-semibold">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                            Optimal
                        </span>
                    </div>
                    <div class="flex items-baseline justify-between mt-4">
                        <div class="flex flex-col">
                            <div class="flex items-baseline gap-1.5">
                                <span class="text-3xl font-extrabold text-emerald-600 dark:text-emerald-400 tabular-nums tracking-tight">1.2s</span>
                                <span class="text-xs line-through text-[var(--text-muted)]">4.5m</span>
                            </div>
                            <span class="text-[11px] text-[var(--text-muted)] mt-0.5">3.7x faster than target</span>
                        </div>
                        <div class="w-10 h-10 rounded-lg bg-[var(--surface-2)] flex items-center justify-center text-[var(--brand)]">
                            <Zap class="h-5 w-5" />
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Grid: 2/3 Content (8 cols) + 1/3 Action Sidebar (4 cols) -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                <!-- LEFT 2/3 COLUMN (Span 8) -->
                <div class="lg:col-span-8 flex flex-col gap-6 min-w-0">
                    <!-- Message Traffic Chart Card -->
                    <div class="p-6 rounded-[var(--radius-lg)] border border-[var(--border)] bg-[var(--surface)] shadow-xs flex flex-col gap-4">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                            <div>
                                <div class="flex items-center gap-2">
                                    <h2 class="text-base font-bold text-[var(--text)]">Traffic & Automation Volume</h2>
                                    <span class="px-2 py-0.5 rounded-full bg-[var(--surface-2)] text-[var(--text-muted)] text-[11px] font-semibold">30d Real-time</span>
                                </div>
                                <p class="text-xs text-[var(--text-muted)] mt-0.5">Comparing automatic replies triggered vs total inbound inquiries</p>
                            </div>

                            <!-- Legend Indicators -->
                            <div class="flex items-center gap-4 text-xs text-[var(--text-muted)]">
                                <div class="flex items-center gap-1.5">
                                    <span class="w-3 h-3 rounded-xs bg-[var(--brand)]"></span>
                                    <span>Automated Replies (24.8K)</span>
                                </div>
                                <div class="flex items-center gap-1.5">
                                    <span class="w-3 h-3 rounded-xs bg-[var(--coral)]"></span>
                                    <span>Inbound DMs & Comments (14.2K)</span>
                                </div>
                            </div>
                        </div>

                        <!-- Quick Metrics Ribbon Inside Chart Header -->
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 p-3 rounded-[var(--radius-md)] border border-[var(--border)] bg-[var(--surface-2)] text-xs font-semibold">
                            <div class="flex flex-col">
                                <span class="text-[var(--text-muted)] text-[11px]">Inbound Volume</span>
                                <span class="text-sm font-bold text-[var(--text)] tabular-nums">14,210</span>
                            </div>
                            <div class="flex flex-col">
                                <span class="text-[var(--text-muted)] text-[11px]">Outbound Flow Runs</span>
                                <span class="text-sm font-bold text-[var(--brand)] tabular-nums">24,890</span>
                            </div>
                            <div class="flex flex-col">
                                <span class="text-[var(--text-muted)] text-[11px]">Avg Daily Volume</span>
                                <span class="text-sm font-bold text-[var(--text)] tabular-nums">1,303 msg/d</span>
                            </div>
                            <div class="flex flex-col">
                                <span class="text-[var(--text-muted)] text-[11px]">Peak Hours</span>
                                <span class="text-sm font-bold text-[var(--text)]">7PM - 10PM IST</span>
                            </div>
                        </div>

                        <!-- Inline Visual Data Chart (Scalable SVG) -->
                        <div class="relative w-full h-64 pt-4">
                            <svg class="w-full h-full overflow-visible" fill="none" preserveAspectRatio="none" viewBox="0 0 800 240">
                                <defs>
                                    <linearGradient id="violetGrad" x1="0" x2="0" y1="0" y2="1">
                                        <stop offset="0%" stop-color="#6D4AFF" stop-opacity="0.3"></stop>
                                        <stop offset="100%" stop-color="#6D4AFF" stop-opacity="0.0"></stop>
                                    </linearGradient>
                                    <linearGradient id="coralGrad" x1="0" x2="0" y1="0" y2="1">
                                        <stop offset="0%" stop-color="#FF6B5E" stop-opacity="0.25"></stop>
                                        <stop offset="100%" stop-color="#FF6B5E" stop-opacity="0.0"></stop>
                                    </linearGradient>
                                </defs>
                                <!-- Guides -->
                                <line stroke="var(--border)" stroke-dasharray="4 4" stroke-width="1" x1="0" x2="800" y1="30" y2="30"></line>
                                <line stroke="var(--border)" stroke-dasharray="4 4" stroke-width="1" x1="0" x2="800" y1="90" y2="90"></line>
                                <line stroke="var(--border)" stroke-dasharray="4 4" stroke-width="1" x1="0" x2="800" y1="150" y2="150"></line>
                                <line stroke="var(--border)" stroke-width="1" x1="0" x2="800" y1="210" y2="210"></line>

                                <!-- Inbound Coral Area & Stroke -->
                                <path d="M 0 170 Q 70 180, 130 160 T 260 140 T 390 125 T 520 135 T 650 90 T 800 70 L 800 210 L 0 210 Z" fill="url(#coralGrad)"></path>
                                <path d="M 0 170 Q 70 180, 130 160 T 260 140 T 390 125 T 520 135 T 650 90 T 800 70" stroke="#FF6B5E" stroke-linecap="round" stroke-width="2.5"></path>

                                <!-- Automated Violet Area & Line -->
                                <path d="M 0 140 Q 60 120, 130 110 T 260 80 T 390 70 T 520 60 T 650 45 T 800 35 L 800 210 L 0 210 Z" fill="url(#violetGrad)"></path>
                                <path d="M 0 140 Q 60 120, 130 110 T 260 80 T 390 70 T 520 60 T 650 45 T 800 35" stroke="#6D4AFF" stroke-linecap="round" stroke-width="3"></path>

                                <!-- High Watermark Pins -->
                                <circle cx="650" cy="45" fill="#6D4AFF" r="5" stroke="#ffffff" stroke-width="2"></circle>
                                <circle cx="650" cy="90" fill="#FF6B5E" r="4" stroke="#ffffff" stroke-width="2"></circle>
                            </svg>
                            <!-- Chart Horizontal Dates -->
                            <div class="flex justify-between text-[var(--text-muted)] text-[11px] pt-2 px-1">
                                <span>May 01</span>
                                <span>May 07</span>
                                <span>May 14</span>
                                <span>May 21</span>
                                <span>May 28</span>
                                <span class="font-bold text-[var(--brand)]">Yesterday</span>
                            </div>
                        </div>
                    </div>

                    <!-- Top Performing Flows DataTable -->
                    <div class="p-6 rounded-[var(--radius-lg)] border border-[var(--border)] bg-[var(--surface)] shadow-xs flex flex-col gap-4">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                            <div>
                                <h2 class="text-base font-bold text-[var(--text)]">Top Performing Flows</h2>
                                <p class="text-xs text-[var(--text-muted)] mt-0.5">Automations generating the highest conversion and response volume</p>
                            </div>
                            <Link href="/app/flows" class="inline-flex items-center gap-1 text-xs font-semibold text-[var(--brand)] hover:underline">
                                <span>View all 8 flows</span>
                                <span>→</span>
                            </Link>
                        </div>

                        <!-- Flow Table Container -->
                        <div class="overflow-x-auto -mx-6 px-6">
                            <table class="w-full text-left border-collapse text-xs">
                                <thead>
                                    <tr class="border-b border-[var(--border)] bg-[var(--surface-2)] text-[var(--text-muted)] text-[11px] font-semibold uppercase tracking-wider">
                                        <th class="py-2.5 px-4 rounded-l-lg">Flow Name</th>
                                        <th class="py-2.5 px-4">Trigger</th>
                                        <th class="py-2.5 px-4">Account</th>
                                        <th class="py-2.5 px-4">Runs (7d)</th>
                                        <th class="py-2.5 px-4">Completion</th>
                                        <th class="py-2.5 px-4 rounded-r-lg">Status</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-[var(--border)]">
                                    <!-- Row 1 -->
                                    <tr class="hover:bg-[var(--surface-2)]/60 transition">
                                        <td class="py-3.5 px-4">
                                            <div class="flex items-center gap-2.5">
                                                <div class="w-8 h-8 rounded-lg bg-[var(--brand)]/10 text-[var(--brand)] flex items-center justify-center shrink-0 font-bold">
                                                    PDF
                                                </div>
                                                <div class="flex flex-col min-w-0">
                                                    <Link href="/app/flows/flow-01/builder" class="font-bold text-[var(--text)] hover:text-[var(--brand)] truncate">
                                                        Comment GUIDE → Send PDF
                                                    </Link>
                                                    <span class="text-[11px] text-[var(--text-muted)]">Lead magnet delivery flow</span>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="py-3.5 px-4">
                                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-[var(--surface-2)] text-[var(--text)] text-[11px] font-medium border border-[var(--border)]">
                                                Comment Trigger
                                            </span>
                                        </td>
                                        <td class="py-3.5 px-4 text-[var(--text)] font-mono">@aanya.designs</td>
                                        <td class="py-3.5 px-4 font-bold tabular-nums text-[var(--text)]">6,420</td>
                                        <td class="py-3.5 px-4">
                                            <div class="flex items-center gap-2">
                                                <div class="w-16 h-1.5 rounded-full bg-[var(--border)] overflow-hidden">
                                                    <div class="h-full bg-[var(--brand)] rounded-full" style="width: 94.2%"></div>
                                                </div>
                                                <span class="font-bold text-emerald-600 dark:text-emerald-400 tabular-nums">94.2%</span>
                                            </div>
                                        </td>
                                        <td class="py-3.5 px-4">
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 text-xs font-semibold">
                                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                                                Live
                                            </span>
                                        </td>
                                    </tr>

                                    <!-- Row 2 -->
                                    <tr class="hover:bg-[var(--surface-2)]/60 transition">
                                        <td class="py-3.5 px-4">
                                            <div class="flex items-center gap-2.5">
                                                <div class="w-8 h-8 rounded-lg bg-[var(--surface-2)] text-[var(--text)] flex items-center justify-center shrink-0 font-bold">
                                                    ₹
                                                </div>
                                                <div class="flex flex-col min-w-0">
                                                    <span class="font-bold text-[var(--text)] truncate">Price Enquiry & Catalog</span>
                                                    <span class="text-[11px] text-[var(--text-muted)]">Storefront price card router</span>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="py-3.5 px-4">
                                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-[var(--brand)]/10 text-[var(--brand)] text-[11px] font-bold">
                                                DM "PRICE"
                                            </span>
                                        </td>
                                        <td class="py-3.5 px-4 text-[var(--text)] font-mono">@aanya.shop</td>
                                        <td class="py-3.5 px-4 font-bold tabular-nums text-[var(--text)]">3,110</td>
                                        <td class="py-3.5 px-4">
                                            <div class="flex items-center gap-2">
                                                <div class="w-16 h-1.5 rounded-full bg-[var(--border)] overflow-hidden">
                                                    <div class="h-full bg-[var(--brand)] rounded-full" style="width: 88.5%"></div>
                                                </div>
                                                <span class="font-bold text-emerald-600 dark:text-emerald-400 tabular-nums">88.5%</span>
                                            </div>
                                        </td>
                                        <td class="py-3.5 px-4">
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 text-xs font-semibold">
                                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                                Live
                                            </span>
                                        </td>
                                    </tr>

                                    <!-- Row 3 -->
                                    <tr class="hover:bg-[var(--surface-2)]/60 transition">
                                        <td class="py-3.5 px-4">
                                            <div class="flex items-center gap-2.5">
                                                <div class="w-8 h-8 rounded-lg bg-[var(--surface-2)] text-[var(--text)] flex items-center justify-center shrink-0 font-bold">
                                                    ✨
                                                </div>
                                                <div class="flex flex-col min-w-0">
                                                    <span class="font-bold text-[var(--text)] truncate">Welcome & Story Mention</span>
                                                    <span class="text-[11px] text-[var(--text-muted)]">UGC repost discount perk</span>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="py-3.5 px-4">
                                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-[var(--surface-2)] text-[var(--text)] text-[11px] font-medium border border-[var(--border)]">
                                                Story Reply
                                            </span>
                                        </td>
                                        <td class="py-3.5 px-4 text-[var(--text)] font-mono">@aanya.designs</td>
                                        <td class="py-3.5 px-4 font-bold tabular-nums text-[var(--text)]">1,840</td>
                                        <td class="py-3.5 px-4">
                                            <div class="flex items-center gap-2">
                                                <div class="w-16 h-1.5 rounded-full bg-[var(--border)] overflow-hidden">
                                                    <div class="h-full bg-[var(--brand)] rounded-full" style="width: 91%"></div>
                                                </div>
                                                <span class="font-bold text-emerald-600 dark:text-emerald-400 tabular-nums">91.0%</span>
                                            </div>
                                        </td>
                                        <td class="py-3.5 px-4">
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 text-xs font-semibold">
                                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                                Live
                                            </span>
                                        </td>
                                    </tr>

                                    <!-- Row 4 -->
                                    <tr class="hover:bg-[var(--surface-2)]/60 transition">
                                        <td class="py-3.5 px-4">
                                            <div class="flex items-center gap-2.5">
                                                <div class="w-8 h-8 rounded-lg bg-[var(--surface-2)] text-[var(--text-muted)] flex items-center justify-center shrink-0 font-bold">
                                                    🎁
                                                </div>
                                                <div class="flex flex-col min-w-0">
                                                    <span class="font-bold text-[var(--text)] truncate">Giveaway Entry Qualifier</span>
                                                    <span class="text-[11px] text-[var(--text-muted)]">Follower check & ticket issue</span>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="py-3.5 px-4">
                                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-[var(--brand)]/10 text-[var(--brand)] text-[11px] font-bold">
                                                DM "WIN"
                                            </span>
                                        </td>
                                        <td class="py-3.5 px-4 text-[var(--text)] font-mono">@aanya.studio</td>
                                        <td class="py-3.5 px-4 font-bold tabular-nums text-[var(--text)]">980</td>
                                        <td class="py-3.5 px-4">
                                            <div class="flex items-center gap-2">
                                                <div class="w-16 h-1.5 rounded-full bg-[var(--border)] overflow-hidden">
                                                    <div class="h-full bg-slate-400 rounded-full" style="width: 76.4%"></div>
                                                </div>
                                                <span class="font-bold text-[var(--text-muted)] tabular-nums">76.4%</span>
                                            </div>
                                        </td>
                                        <td class="py-3.5 px-4">
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-amber-500/10 text-amber-600 dark:text-amber-400 text-xs font-semibold">
                                                <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                                Paused
                                            </span>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- RIGHT 1/3 COLUMN (Span 4) -->
                <div class="lg:col-span-4 flex flex-col gap-6">
                    <!-- Attention / Critical Action Card -->
                    <div class="p-6 rounded-[var(--radius-lg)] border border-[var(--border)] bg-[var(--surface)] shadow-xs flex flex-col gap-4">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <span class="w-2.5 h-2.5 rounded-full bg-[var(--coral)] animate-pulse"></span>
                                <h2 class="text-sm font-bold text-[var(--text)]">Needs Your Attention</h2>
                            </div>
                            <span class="px-2 py-0.5 rounded-full bg-[var(--coral)]/15 text-[var(--coral)] text-[11px] font-bold">
                                3 Actions
                            </span>
                        </div>

                        <div class="flex flex-col gap-3">
                            <!-- Alert 1: Human Handoff -->
                            <div class="p-3.5 rounded-[var(--radius-md)] border border-[var(--border)] bg-[var(--surface-2)] flex flex-col gap-1.5">
                                <div class="flex items-center justify-between">
                                    <span class="text-xs font-bold text-[var(--text)] flex items-center gap-1.5">
                                        <span>🎧 3 human handoffs requested</span>
                                    </span>
                                    <span class="text-[10px] text-[var(--coral)] font-bold uppercase tracking-wider">Urgent</span>
                                </div>
                                <p class="text-[11px] text-[var(--text-muted)] leading-relaxed">
                                    Users <strong class="text-[var(--text)]">Priya Patel</strong>, <strong class="text-[var(--text)]">Marcus Vance</strong>, and <strong class="text-[var(--text)]">Sneha Rao</strong> hit unhandled queries.
                                </p>
                                <div class="flex items-center gap-2 mt-1">
                                    <Link href="/app/inbox" class="px-2.5 py-1 rounded-[var(--radius-sm)] bg-[var(--brand)] text-white text-[11px] font-semibold hover:bg-[var(--brand-600)] transition">
                                        Assign to Me
                                    </Link>
                                    <Link href="/app/inbox" class="px-2.5 py-1 rounded-[var(--radius-sm)] border border-[var(--border)] bg-[var(--surface)] text-[var(--text)] text-[11px] font-semibold hover:bg-[var(--surface-2)] transition">
                                        View in Inbox
                                    </Link>
                                </div>
                            </div>

                            <!-- Alert 2: Token Expiring -->
                            <div class="p-3.5 rounded-[var(--radius-md)] border border-[var(--border)] bg-[var(--surface-2)] flex flex-col gap-1.5">
                                <div class="flex items-center justify-between">
                                    <span class="text-xs font-bold text-[var(--text)] flex items-center gap-1.5">
                                        <span>🔑 Meta token expiring in 3 days</span>
                                    </span>
                                </div>
                                <p class="text-[11px] text-[var(--text-muted)] leading-relaxed">
                                    Permissions for <span class="font-mono text-[var(--text)]">@aanya.shop</span> require scheduled re-authentication.
                                </p>
                                <div class="flex items-center mt-1">
                                    <Link href="/app/instagram" class="px-2.5 py-1 rounded-[var(--radius-sm)] border border-[var(--border)] bg-[var(--surface)] text-[var(--brand)] text-[11px] font-bold hover:bg-[var(--surface-2)] transition">
                                        Reconnect Now →
                                    </Link>
                                </div>
                            </div>

                            <!-- Alert 3: Failed Delivery -->
                            <div class="p-3.5 rounded-[var(--radius-md)] border border-[var(--border)] bg-[var(--surface-2)] flex flex-col gap-1.5">
                                <div class="flex items-center justify-between">
                                    <span class="text-xs font-bold text-[var(--text)] flex items-center gap-1.5">
                                        <span>⚠️ 1 failed message delivery</span>
                                    </span>
                                    <span class="text-[10px] text-[var(--text-muted)]">12m ago</span>
                                </div>
                                <p class="text-[11px] text-[var(--text-muted)] leading-relaxed">
                                    Meta Graph rate limit temporarily triggered during broadcast.
                                </p>
                                <div class="flex items-center gap-2 mt-1">
                                    <button type="button" class="px-2.5 py-1 rounded-[var(--radius-sm)] border border-[var(--border)] bg-[var(--surface)] text-[var(--text)] text-[11px] font-semibold hover:bg-[var(--surface-2)] transition">
                                        Retry Queued Batch
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Account Health & Limits Card -->
                    <div class="p-6 rounded-[var(--radius-lg)] border border-[var(--border)] bg-[var(--surface)] shadow-xs flex flex-col gap-4">
                        <div class="flex items-center justify-between">
                            <h2 class="text-sm font-bold text-[var(--text)]">Account Health & Limits</h2>
                            <span class="text-xs font-bold text-emerald-600 dark:text-emerald-400">100% Meta Safe</span>
                        </div>

                        <!-- Handles List -->
                        <div class="flex flex-col gap-2">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-[var(--text-muted)]">Instagram Profiles (2 / 3 used)</span>

                            <!-- Handle 1 -->
                            <div class="flex items-center justify-between p-2.5 rounded-[var(--radius-md)] border border-[var(--border)] bg-[var(--surface-2)] text-xs">
                                <div class="flex items-center gap-2.5">
                                    <div class="w-7 h-7 rounded-full bg-violet-600 text-white font-bold flex items-center justify-center text-[11px]">
                                        AD
                                    </div>
                                    <div class="flex flex-col">
                                        <span class="font-bold text-[var(--text)]">@aanya.designs</span>
                                        <span class="text-[10px] text-[var(--text-muted)]">48.2K followers</span>
                                    </div>
                                </div>
                                <span class="px-2 py-0.5 rounded-full bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 font-bold text-[10px]">
                                    Connected
                                </span>
                            </div>

                            <!-- Handle 2 -->
                            <div class="flex items-center justify-between p-2.5 rounded-[var(--radius-md)] border border-[var(--border)] bg-[var(--surface-2)] text-xs">
                                <div class="flex items-center gap-2.5">
                                    <div class="w-7 h-7 rounded-full bg-sky-600 text-white font-bold flex items-center justify-center text-[11px]">
                                        AS
                                    </div>
                                    <div class="flex flex-col">
                                        <span class="font-bold text-[var(--text)]">@aanya.shop</span>
                                        <span class="text-[10px] text-[var(--text-muted)]">12.1K followers</span>
                                    </div>
                                </div>
                                <span class="px-2 py-0.5 rounded-full bg-amber-500/10 text-amber-600 dark:text-amber-400 font-bold text-[10px]">
                                    Expires in 3d
                                </span>
                            </div>

                            <!-- Handle 3 (Warning) -->
                            <div class="flex items-center justify-between p-2.5 rounded-[var(--radius-md)] border border-[var(--border)] bg-[var(--surface-2)] text-xs opacity-75">
                                <div class="flex items-center gap-2.5">
                                    <div class="w-7 h-7 rounded-full bg-slate-500 text-white font-bold flex items-center justify-center text-[11px]">
                                        ST
                                    </div>
                                    <div class="flex flex-col">
                                        <span class="font-bold text-[var(--text)]">@aanya.studio</span>
                                        <span class="text-[10px] text-rose-500 font-semibold">Token Stale</span>
                                    </div>
                                </div>
                                <Link href="/app/instagram" class="px-2 py-0.5 rounded border border-[var(--border)] bg-[var(--surface)] text-[var(--brand)] font-bold text-[10px]">
                                    Reconnect
                                </Link>
                            </div>
                        </div>

                        <!-- Monthly Quota Meter -->
                        <div class="p-3.5 rounded-[var(--radius-md)] border border-[var(--border)] bg-[var(--surface-2)] flex flex-col gap-2">
                            <div class="flex items-center justify-between text-xs">
                                <span class="text-[var(--text-muted)] font-medium">Monthly Message Quota</span>
                                <span class="font-bold text-[var(--text)] tabular-nums">42.8%</span>
                            </div>
                            <div class="w-full h-2 rounded-full bg-[var(--border)] overflow-hidden">
                                <div class="h-full bg-[var(--brand)] rounded-full transition-all duration-500" style="width: 42.8%"></div>
                            </div>
                            <div class="flex items-center justify-between text-[11px] text-[var(--text-muted)]">
                                <span>2,140 used</span>
                                <span>5,000 allowance</span>
                            </div>
                            <span class="text-[10px] text-[var(--text-muted)] text-right">18 days left in billing cycle</span>
                        </div>

                        <!-- 24h Policy Window Gauge -->
                        <div class="flex items-center justify-between p-3 rounded-[var(--radius-md)] border border-[var(--border)] bg-[var(--surface-2)] text-xs">
                            <div class="flex items-center gap-2">
                                <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                                <div class="flex flex-col">
                                    <span class="font-bold text-[var(--text)]">24h Meta Window Policy</span>
                                    <span class="text-[10px] text-[var(--text-muted)]">Compliance rating</span>
                                </div>
                            </div>
                            <span class="text-sm font-extrabold text-[var(--text)] tabular-nums">99.8%</span>
                        </div>
                    </div>

                    <!-- Onboarding Progress Card (Dismissible) -->
                    <div v-if="showOnboarding" class="p-6 rounded-[var(--radius-lg)] border border-[var(--brand)]/30 bg-gradient-to-br from-[var(--brand)]/10 via-[var(--surface)] to-[var(--surface)] shadow-xs flex flex-col gap-3 relative">
                        <button class="absolute top-4 right-4 text-[var(--text-muted)] hover:text-[var(--text)]" @click="showOnboarding = false" type="button">
                            ✕
                        </button>
                        <div class="flex items-center gap-2">
                            <span class="w-6 h-6 rounded-full bg-[var(--brand)] text-white flex items-center justify-center text-[10px] font-bold">4/5</span>
                            <span class="text-sm font-bold text-[var(--text)]">Workspace Setup</span>
                        </div>
                        <p class="text-xs text-[var(--text-muted)] leading-relaxed">
                            You're one quick step away from a fully automated Instagram DM system.
                        </p>
                        <div class="flex flex-col gap-2 mt-1 text-xs">
                            <div class="flex items-center gap-2 text-[var(--text-muted)] line-through">
                                <span class="text-emerald-500 font-bold">✓</span>
                                <span>Connect Instagram account</span>
                            </div>
                            <div class="flex items-center gap-2 text-[var(--text-muted)] line-through">
                                <span class="text-emerald-500 font-bold">✓</span>
                                <span>Setup first keyword reply flow</span>
                            </div>
                            <div class="flex items-center gap-2 text-[var(--text-muted)] line-through">
                                <span class="text-emerald-500 font-bold">✓</span>
                                <span>Test flow inside DM sandbox</span>
                            </div>
                            <div class="flex items-center gap-2 text-[var(--text-muted)] line-through">
                                <span class="text-emerald-500 font-bold">✓</span>
                                <span>Invite team member</span>
                            </div>
                            <div class="flex items-center justify-between p-2 rounded-[var(--radius-md)] border border-[var(--border)] bg-[var(--surface)] shadow-xs mt-1">
                                <div class="flex items-center gap-2">
                                    <span class="w-2 h-2 rounded-full bg-[var(--brand)] animate-pulse"></span>
                                    <span class="font-bold text-[var(--text)] text-xs">Setup fallback default reply</span>
                                </div>
                                <Link href="/app/flows" class="px-2.5 py-1 rounded bg-[var(--brand)] text-white font-bold hover:bg-[var(--brand-600)] text-xs">
                                    Resume
                                </Link>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
