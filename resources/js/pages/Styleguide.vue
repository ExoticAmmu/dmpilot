<script setup lang="ts">
import { ref } from 'vue';
import { Link } from '@inertiajs/vue3';
import MarketingLayout from '@/layouts/MarketingLayout.vue';
import StatCard from '@/components/replyflow/StatCard.vue';
import StatusPill from '@/components/replyflow/StatusPill.vue';
import PolicyHint from '@/components/replyflow/PolicyHint.vue';
import IgAvatar from '@/components/replyflow/IgAvatar.vue';
import EmptyState from '@/components/replyflow/EmptyState.vue';
import CopyField from '@/components/replyflow/CopyField.vue';
import { Sparkles, ArrowRight, Check, AlertCircle, Copy, HelpCircle } from '@lucide/vue';

const sampleCopyText = ref('https://ig.me/m/aanya.designs?ref=lookbook2026');
</script>

<template>
    <MarketingLayout>
        <div class="mx-auto max-w-[1200px] px-4 py-12 sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="border-b border-[var(--border)] pb-8">
                <div class="inline-flex items-center gap-2 rounded-full border border-[var(--brand)]/30 bg-[var(--brand)]/10 px-3 py-1 text-xs font-semibold text-[var(--brand)]">
                    <Sparkles class="h-3.5 w-3.5" />
                    <span>Design System & Master Token Kit</span>
                </div>
                <h1 class="mt-4 text-3xl font-extrabold tracking-tight text-[var(--text)] sm:text-4xl">
                    ReplyFlow Component Styleguide
                </h1>
                <p class="mt-2 text-sm text-[var(--text-muted)] max-w-2xl">
                    Full catalog of design system primitives, color tokens, typography scales, interactive states, and policy hints in both light and dark mode.
                </p>
            </div>

            <!-- 1. Color Tokens Palette -->
            <section class="mt-12 space-y-4">
                <h2 class="text-lg font-bold text-[var(--text)]">1. Color Tokens & Brand Surfaces</h2>
                <div class="grid grid-cols-2 gap-4 sm:grid-cols-4 lg:grid-cols-6 text-xs">
                    <div class="rounded-[var(--radius-md)] border border-[var(--border)] bg-[var(--bg)] p-4 shadow-sm">
                        <div class="font-bold text-[var(--text)]">--bg</div>
                        <div class="text-[11px] text-[var(--text-muted)]">Base Canvas</div>
                    </div>
                    <div class="rounded-[var(--radius-md)] border border-[var(--border)] bg-[var(--surface)] p-4 shadow-sm">
                        <div class="font-bold text-[var(--text)]">--surface</div>
                        <div class="text-[11px] text-[var(--text-muted)]">Cards & Panels</div>
                    </div>
                    <div class="rounded-[var(--radius-md)] border border-[var(--border)] bg-[var(--surface-2)] p-4 shadow-sm">
                        <div class="font-bold text-[var(--text)]">--surface-2</div>
                        <div class="text-[11px] text-[var(--text-muted)]">Inputs & Hovers</div>
                    </div>
                    <div class="rounded-[var(--radius-md)] bg-[var(--brand)] p-4 text-white shadow-sm">
                        <div class="font-bold">--brand</div>
                        <div class="text-[11px] opacity-80">#6D4AFF Violet</div>
                    </div>
                    <div class="rounded-[var(--radius-md)] bg-[var(--coral)] p-4 text-white shadow-sm">
                        <div class="font-bold">--accent / --coral</div>
                        <div class="text-[11px] opacity-80">#FF6B5E Coral</div>
                    </div>
                    <div class="rounded-[var(--radius-md)] border border-[var(--border)] bg-gradient-to-tr from-[var(--brand)] to-[var(--coral)] p-4 text-white shadow-sm">
                        <div class="font-bold">Brand Gradient</div>
                        <div class="text-[11px] opacity-90">Violet → Coral</div>
                    </div>
                </div>
            </section>

            <!-- 2. Typography & Serif Emphasis -->
            <section class="mt-12 space-y-4">
                <h2 class="text-lg font-bold text-[var(--text)]">2. Typography & Serif Accents</h2>
                <div class="rounded-[var(--radius-lg)] border border-[var(--border)] bg-[var(--surface)] p-6 space-y-4">
                    <div class="text-3xl font-extrabold text-[var(--text)]">
                        Turn Instagram DMs into customers, <span class="font-serif italic font-normal text-[var(--brand)]">on autopilot</span>
                    </div>
                    <p class="text-xs text-[var(--text-muted)]">
                        Headline pairing: <strong>Plus Jakarta Sans</strong> with a single italic emphasis word in <strong>Instrument Serif</strong>.
                    </p>
                    <div class="flex flex-wrap gap-4 pt-2 text-xs">
                        <span class="font-bold text-[var(--text)]">Tabular Numerals:</span>
                        <span class="tabular-nums font-mono text-[var(--text)]">₹4,82,000 / $9,420.00 • 2,140 / 5,000</span>
                    </div>
                </div>
            </section>

            <!-- 3. StatCards & Metrics with Sparklines -->
            <section class="mt-12 space-y-4">
                <h2 class="text-lg font-bold text-[var(--text)]">3. StatCards with Sparklines</h2>
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    <StatCard
                        title="New Contacts (30d)"
                        value="384"
                        delta="+24.1%"
                        subtitle="Contacts captured via DM"
                        :sparkline-data="[10, 14, 20, 24, 32, 28, 42, 48]"
                    />
                    <StatCard
                        title="Messages Processed"
                        value="4,328"
                        delta="+18.4%"
                        subtitle="Automated & inbound"
                        :sparkline-data="[50, 60, 55, 75, 80, 95, 110, 130]"
                    />
                    <StatCard
                        title="Automation Rate"
                        value="92.6%"
                        delta="+3.2%"
                        subtitle="Zero human intervention"
                        :sparkline-data="[84, 86, 88, 89, 90, 91, 92, 93]"
                    />
                    <StatCard
                        title="Avg Response Time"
                        value="1.2s"
                        delta="-0.4s"
                        subtitle="Lightning fast webhook"
                        :sparkline-data="[3, 2.5, 2, 1.8, 1.5, 1.4, 1.2, 1.2]"
                    />
                </div>
            </section>

            <!-- 4. Status Pills & Badges -->
            <section class="mt-12 space-y-4">
                <h2 class="text-lg font-bold text-[var(--text)]">4. Status Pills (Flows, Accounts, Messages)</h2>
                <div class="flex flex-wrap gap-3 rounded-[var(--radius-lg)] border border-[var(--border)] bg-[var(--surface)] p-6">
                    <StatusPill status="Live Flow" variant="live" :pulse="true" />
                    <StatusPill status="Draft Flow" variant="draft" />
                    <StatusPill status="Paused" variant="paused" />
                    <StatusPill status="Connected" variant="connected" />
                    <StatusPill status="Token Expiring in 3d" variant="expiring" />
                    <StatusPill status="Needs Reconnect" variant="error" />
                    <StatusPill status="Read" variant="read" />
                    <StatusPill status="Delivered" variant="delivered" />
                    <StatusPill status="Failed" variant="failed" />
                </div>
            </section>

            <!-- 5. Policy Hint Components (Instagram Rules in Plain Language) -->
            <section class="mt-12 space-y-4">
                <h2 class="text-lg font-bold text-[var(--text)]">5. PolicyHint (Instagram Rules & Explainers)</h2>
                <div class="flex flex-col gap-4 rounded-[var(--radius-lg)] border border-[var(--border)] bg-[var(--surface)] p-6 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="text-sm font-semibold text-[var(--text)]">Standard 24-Hour Messaging Window</span>
                            <PolicyHint
                                title="Instagram 24-Hour Messaging Window"
                                description="Under Meta Platform Policy, businesses may send automated messages to users within 24 hours of their last interaction. Outside this window, automated sends pause to prevent spam."
                                learn-more-url="https://developers.facebook.com/docs/messenger-platform/policy/policy-overview"
                            />
                        </div>
                        <p class="text-xs text-[var(--text-muted)] mt-1">Hover the icon to preview Meta compliance explanation.</p>
                    </div>

                    <div>
                        <div class="flex items-center gap-2">
                            <span class="text-sm font-semibold text-[var(--text)]">Professional Account Requirement</span>
                            <PolicyHint
                                title="Instagram Business / Creator Account"
                                description="Meta Graph API only supports Instagram Professional (Business or Creator) accounts connected to a Facebook Page. Personal profiles cannot receive webhook events."
                            />
                        </div>
                        <p class="text-xs text-[var(--text-muted)] mt-1">Plain-language explanation component.</p>
                    </div>
                </div>
            </section>

            <!-- 6. Avatars with IG Rings -->
            <section class="mt-12 space-y-4">
                <h2 class="text-lg font-bold text-[var(--text)]">6. Avatars with Gradient IG Rings</h2>
                <div class="flex items-center gap-6 rounded-[var(--radius-lg)] border border-[var(--border)] bg-[var(--surface)] p-6">
                    <IgAvatar name="Aanya Sen" initials="AS" size="xl" :has-ring="true" :is-online="true" bg-color="bg-violet-600" />
                    <IgAvatar name="Rohan Mehta" initials="RM" size="lg" :has-ring="true" bg-color="bg-sky-600" />
                    <IgAvatar name="Priya Sharma" initials="PS" size="md" :has-ring="true" bg-color="bg-emerald-600" />
                    <IgAvatar name="Elena Rostova" initials="ER" size="sm" :has-ring="true" bg-color="bg-pink-600" />
                </div>
            </section>

            <!-- 7. Interactive Form Elements & CopyField -->
            <section class="mt-12 space-y-4">
                <h2 class="text-lg font-bold text-[var(--text)]">7. Form Primitives & CopyField</h2>
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 rounded-[var(--radius-lg)] border border-[var(--border)] bg-[var(--surface)] p-6">
                    <CopyField
                        label="Shareable ig.me Link"
                        :value="sampleCopyText"
                        help-text="Share this link in your Instagram bio or story swipe-up to trigger the flow."
                    />

                    <div class="space-y-1.5">
                        <label class="block text-xs font-medium text-[var(--text)]">Buttons Hierarchy</label>
                        <div class="flex flex-wrap items-center gap-3 pt-1">
                            <button class="rounded-[var(--radius-md)] bg-[var(--brand)] px-4 py-2 text-xs font-semibold text-white shadow-sm hover:bg-[var(--brand-600)] transition">
                                Primary Action
                            </button>
                            <button class="rounded-[var(--radius-md)] bg-[var(--coral)] px-4 py-2 text-xs font-semibold text-white shadow-sm hover:opacity-95 transition">
                                Coral Highlight
                            </button>
                            <button class="rounded-[var(--radius-md)] border border-[var(--border)] bg-[var(--surface-2)] px-4 py-2 text-xs font-semibold text-[var(--text)] hover:bg-[var(--surface)] transition">
                                Secondary
                            </button>
                            <button class="rounded-[var(--radius-md)] bg-rose-500/10 px-4 py-2 text-xs font-semibold text-rose-600 hover:bg-rose-500/20 transition">
                                Destructive
                            </button>
                        </div>
                    </div>
                </div>
            </section>

            <!-- 8. Empty States -->
            <section class="mt-12 space-y-4">
                <h2 class="text-lg font-bold text-[var(--text)]">8. EmptyState Component</h2>
                <EmptyState
                    title="No automations configured yet"
                    description="Create your first Instagram DM flow using our visual drag-and-drop builder or pick from our pre-built creator templates."
                    action-label="Pick a Template"
                    secondary-label="Build from Scratch"
                />
            </section>

            <!-- Quick Action Links -->
            <div class="mt-16 flex flex-wrap items-center justify-between border-t border-[var(--border)] pt-8">
                <Link href="/app/dashboard" class="inline-flex items-center gap-2 rounded-[var(--radius-md)] bg-[var(--brand)] px-5 py-2.5 text-xs font-bold text-white shadow-sm hover:bg-[var(--brand-600)] transition">
                    <span>Explore User App (/app/dashboard)</span>
                    <ArrowRight class="h-4 w-4" />
                </Link>

                <Link href="/admin/dashboard" class="inline-flex items-center gap-2 rounded-[var(--radius-md)] bg-slate-900 border border-slate-700 px-5 py-2.5 text-xs font-bold text-amber-400 hover:bg-slate-800 transition">
                    <span>Preview Admin Mode (/admin/dashboard)</span>
                    <ArrowRight class="h-4 w-4" />
                </Link>
            </div>
        </div>
    </MarketingLayout>
</template>
