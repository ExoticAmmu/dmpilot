<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import MarketingLayout from '@/layouts/MarketingLayout.vue';
import { Sparkles, MessageSquare, Workflow, Users, Zap, Shield, HeartHandshake } from '@lucide/vue';
</script>

<template>
    <MarketingLayout>
        <div class="mx-auto max-w-[1200px] px-4 py-16 sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="text-center max-w-3xl mx-auto">
                <div class="inline-flex items-center gap-1.5 rounded-full border border-[var(--brand)]/20 bg-[var(--brand)]/10 px-3 py-1 text-xs font-semibold text-[var(--brand)]">
                    <Sparkles class="h-3.5 w-3.5" />
                    <span>Engineered for Maximum DM Conversions</span>
                </div>
                <h1 class="mt-4 text-4xl font-extrabold tracking-tight text-[var(--text)] sm:text-5xl">
                    Every tool you need to turn <span class="font-serif italic font-normal text-[var(--brand)]">followers into buyers</span>
                </h1>
                <p class="mt-4 text-sm text-[var(--text-muted)] leading-relaxed">
                    Designed specifically for modern digital creators, direct-to-consumer fashion brands, and agencies running multi-account operations.
                </p>
            </div>

            <!-- Features Grid -->
            <div class="mt-16 grid grid-cols-1 gap-8 md:grid-cols-2 lg:grid-cols-3">
                <div class="rounded-[var(--radius-lg)] border border-[var(--border)] bg-[var(--surface)] p-6 shadow-sm">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-violet-500/10 text-violet-600 dark:text-violet-400">
                        <MessageSquare class="h-5 w-5" />
                    </div>
                    <h3 class="mt-4 text-base font-bold text-[var(--text)]">Comment-to-DM Autopilot</h3>
                    <p class="mt-2 text-xs text-[var(--text-muted)] leading-relaxed">
                        Instantly DM users who comment specific keywords like "PRICE", "GUIDE", or "LINK" on your Reels, Posts, and Live broadcasts.
                    </p>
                </div>

                <div class="rounded-[var(--radius-lg)] border border-[var(--border)] bg-[var(--surface)] p-6 shadow-sm">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-500/10 text-emerald-600 dark:text-emerald-400">
                        <Workflow class="h-5 w-5" />
                    </div>
                    <h3 class="mt-4 text-base font-bold text-[var(--text)]">Visual Flow Builder</h3>
                    <p class="mt-2 text-xs text-[var(--text-muted)] leading-relaxed">
                        Drag-and-drop conversational decision trees, ask qualifying questions, collect phone numbers and emails, and route VIPs to agents.
                    </p>
                </div>

                <div class="rounded-[var(--radius-lg)] border border-[var(--border)] bg-[var(--surface)] p-6 shadow-sm">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-sky-500/10 text-sky-600 dark:text-sky-400">
                        <Users class="h-5 w-5" />
                    </div>
                    <h3 class="mt-4 text-base font-bold text-[var(--text)]">Shared Team Inbox</h3>
                    <p class="mt-2 text-xs text-[var(--text-muted)] leading-relaxed">
                        A multi-agent inbox with 24-hour window countdown timers, collision detection, internal team notes, and quick canned responses.
                    </p>
                </div>

                <div class="rounded-[var(--radius-lg)] border border-[var(--border)] bg-[var(--surface)] p-6 shadow-sm">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-500/10 text-amber-600 dark:text-amber-400">
                        <Zap class="h-5 w-5" />
                    </div>
                    <h3 class="mt-4 text-base font-bold text-[var(--text)]">Sub-Second Response Times</h3>
                    <p class="mt-2 text-xs text-[var(--text-muted)] leading-relaxed">
                        Powered by queued background jobs and Redis Horizon. Your followers get responses in under 1.2 seconds, boosting checkout urgency.
                    </p>
                </div>

                <div class="rounded-[var(--radius-lg)] border border-[var(--border)] bg-[var(--surface)] p-6 shadow-sm">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-pink-500/10 text-pink-600 dark:text-pink-400">
                        <Shield class="h-5 w-5" />
                    </div>
                    <h3 class="mt-4 text-base font-bold text-[var(--text)]">100% Meta Graph API Compliant</h3>
                    <p class="mt-2 text-xs text-[var(--text-muted)] leading-relaxed">
                        Zero risky browser scraping or private session hijacking. Uses official Meta tokens and webhooks to keep accounts safe from bans.
                    </p>
                </div>

                <div class="rounded-[var(--radius-lg)] border border-[var(--border)] bg-[var(--surface)] p-6 shadow-sm">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-rose-500/10 text-rose-600 dark:text-rose-400">
                        <HeartHandshake class="h-5 w-5" />
                    </div>
                    <h3 class="mt-4 text-base font-bold text-[var(--text)]">Razorpay & PayPal Ready</h3>
                    <p class="mt-2 text-xs text-[var(--text-muted)] leading-relaxed">
                        Pay in Indian Rupees via UPI, Netbanking, or international USD via PayPal. Automatic GST invoice generation with SAC codes.
                    </p>
                </div>
            </div>

            <div class="mt-16 text-center">
                <Link
                    href="/register"
                    class="inline-flex items-center gap-2 rounded-[var(--radius-md)] bg-[var(--coral)] px-6 py-3 text-sm font-bold text-white shadow-sm hover:opacity-95 transition"
                >
                    <span>Start free 14-day trial</span>
                </Link>
            </div>
        </div>
    </MarketingLayout>
</template>
