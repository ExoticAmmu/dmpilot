<script setup lang="ts">
import { ref } from 'vue';
import { Link } from '@inertiajs/vue3';
import { Sparkles, Check, ArrowRight, Camera, Users, Zap, ShieldCheck } from '@lucide/vue';
import PolicyHint from '@/components/replyflow/PolicyHint.vue';

const currentStep = ref(1);

const useCases = [
    { id: 'sell', title: 'Sell products & Lookbooks', desc: 'Auto-send catalogs, coupons, and checkout links' },
    { id: 'leads', title: 'Capture high-ticket leads', desc: 'Collect phone numbers, emails, and budget ranges' },
    { id: 'support', title: 'Customer Support on Autopilot', desc: 'Instant answers for shipping, returns, and FAQs' },
    { id: 'agency', title: 'Digital Agency / Multi-client', desc: 'Manage multiple creator accounts in one place' }
];

const selectedUseCase = ref('sell');
</script>

<template>
    <div class="min-h-screen bg-[var(--bg)] text-[var(--text)] flex flex-col justify-between p-6 sm:p-12 font-sans">
        <!-- Top Progress Header -->
        <div class="mx-auto w-full max-w-2xl flex items-center justify-between border-b border-[var(--border)] pb-6">
            <div class="flex items-center gap-2.5">
                <div class="flex h-8 w-8 items-center justify-center rounded-[var(--radius-md)] bg-gradient-to-tr from-[var(--brand)] to-[var(--coral)] text-white">
                    <Sparkles class="h-4 w-4" />
                </div>
                <span class="text-base font-bold text-[var(--text)]">ReplyFlow Setup Wizard</span>
            </div>
            <div class="text-xs font-semibold text-[var(--text-muted)]">
                Step {{ currentStep }} of 5
            </div>
        </div>

        <!-- Wizard Step Containers -->
        <div class="mx-auto my-auto w-full max-w-xl py-8">
            <!-- Step 1: Goals -->
            <div v-if="currentStep === 1" class="space-y-6">
                <div>
                    <h2 class="text-2xl font-bold tracking-tight text-[var(--text)]">What will you use ReplyFlow for?</h2>
                    <p class="text-xs text-[var(--text-muted)] mt-1">We will tailor your starting templates and automations to your primary workflow.</p>
                </div>

                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                    <div
                        v-for="item in useCases"
                        :key="item.id"
                        @click="selectedUseCase = item.id"
                        class="cursor-pointer rounded-[var(--radius-lg)] border p-4 transition"
                        :class="selectedUseCase === item.id ? 'border-[var(--brand)] bg-[var(--brand)]/5 ring-1 ring-[var(--brand)]' : 'border-[var(--border)] bg-[var(--surface)] hover:border-[var(--brand)]/40'"
                    >
                        <h4 class="text-xs font-bold text-[var(--text)]">{{ item.title }}</h4>
                        <p class="text-[11px] text-[var(--text-muted)] mt-1">{{ item.desc }}</p>
                    </div>
                </div>
            </div>

            <!-- Step 2: Connect Instagram -->
            <div v-else-if="currentStep === 2" class="space-y-6">
                <div>
                    <div class="flex items-center gap-2">
                        <h2 class="text-2xl font-bold tracking-tight text-[var(--text)]">Connect Instagram Account</h2>
                        <PolicyHint
                            title="Meta Professional Account Rule"
                            description="Only Instagram Business or Creator accounts connected to a Facebook Page are permitted by Meta Graph API."
                        />
                    </div>
                    <p class="text-xs text-[var(--text-muted)] mt-1">Secure OAuth connection directly through Meta Graph API.</p>
                </div>

                <div class="rounded-[var(--radius-lg)] border border-[var(--border)] bg-[var(--surface)] p-6 text-center space-y-4">
                    <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-tr from-[var(--brand)] to-[var(--coral)] text-white shadow-md">
                        <Camera class="h-7 w-7" />
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-[var(--text)]">Meta Graph API Authorization</h3>
                        <p class="text-xs text-[var(--text-muted)] max-w-sm mx-auto mt-1">
                            Grant permissions for `instagram_manage_messages` and `pages_messaging` to enable auto-replies.
                        </p>
                    </div>

                    <a
                        href="/auth/facebook/redirect"
                        class="inline-flex items-center gap-2 rounded-[var(--radius-md)] bg-[#1877F2] px-6 py-2.5 text-xs font-bold text-white shadow-sm hover:opacity-95"
                    >
                        <span>Continue with Facebook / Instagram</span>
                    </a>
                </div>
            </div>

            <!-- Step 3: Pick a Starter Template -->
            <div v-else-if="currentStep === 3" class="space-y-6">
                <div>
                    <h2 class="text-2xl font-bold tracking-tight text-[var(--text)]">Pick a Starter Template</h2>
                    <p class="text-xs text-[var(--text-muted)] mt-1">Pre-tested conversational flows you can deploy in one click.</p>
                </div>

                <div class="space-y-3">
                    <div class="rounded-[var(--radius-lg)] border border-[var(--brand)] bg-[var(--brand)]/5 p-4 flex items-center justify-between">
                        <div>
                            <span class="text-xs font-bold text-[var(--text)]">Comment "GUIDE" → Send Lookbook PDF</span>
                            <p class="text-[11px] text-[var(--text-muted)]">Auto-replies to comments and DMs your catalog link instantly.</p>
                        </div>
                        <Check class="h-5 w-5 text-[var(--brand)]" />
                    </div>

                    <div class="rounded-[var(--radius-lg)] border border-[var(--border)] bg-[var(--surface)] p-4 flex items-center justify-between hover:border-[var(--brand)]/40">
                        <div>
                            <span class="text-xs font-bold text-[var(--text)]">DM Welcome Menu & Pricing Inquiry</span>
                            <p class="text-[11px] text-[var(--text-muted)]">Greets incoming DMs with interactive quick action buttons.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Step 4: Interactive Test -->
            <div v-else-if="currentStep === 4" class="space-y-6">
                <div>
                    <h2 class="text-2xl font-bold tracking-tight text-[var(--text)]">Test Your First Flow</h2>
                    <p class="text-xs text-[var(--text-muted)] mt-1">Simulate what your followers see when they comment or DM your account.</p>
                </div>

                <div class="rounded-[var(--radius-lg)] border border-[var(--border)] bg-[var(--surface)] p-6 space-y-4">
                    <div class="text-xs font-bold text-[var(--text)]">Simulated Instagram DM Thread</div>
                    <div class="rounded-xl bg-[var(--surface-2)] p-4 space-y-2 text-xs">
                        <div class="text-right">
                            <span class="inline-block rounded-xl bg-[var(--surface)] border border-[var(--border)] px-3 py-1.5 font-medium">GUIDE</span>
                        </div>
                        <div class="text-left">
                            <span class="inline-block rounded-xl bg-[var(--brand)] text-white px-3.5 py-2 font-medium">
                                ✨ Hey! Here is your exclusive lookbook: [Download PDF]
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Step 5: Ready -->
            <div v-else class="space-y-6 text-center">
                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-emerald-500/10 text-emerald-600 dark:text-emerald-400">
                    <ShieldCheck class="h-8 w-8" />
                </div>
                <div>
                    <h2 class="text-2xl font-bold tracking-tight text-[var(--text)]">You're All Set!</h2>
                    <p class="text-xs text-[var(--text-muted)] mt-1 max-w-sm mx-auto">
                        Your workspace is ready. You can now build flows, reply to direct messages in the shared inbox, and view conversions.
                    </p>
                </div>
                <div>
                    <Link
                        href="/app/dashboard"
                        class="inline-flex items-center gap-2 rounded-[var(--radius-md)] bg-[var(--brand)] px-6 py-2.5 text-xs font-bold text-white shadow-sm hover:bg-[var(--brand-600)]"
                    >
                        <span>Launch App Dashboard</span>
                        <ArrowRight class="h-4 w-4" />
                    </Link>
                </div>
            </div>

            <!-- Bottom Navigation Controls -->
            <div v-if="currentStep < 5" class="mt-8 flex items-center justify-between border-t border-[var(--border)] pt-4">
                <button
                    v-if="currentStep > 1"
                    type="button"
                    @click="currentStep--"
                    class="rounded-[var(--radius-md)] border border-[var(--border)] bg-[var(--surface)] px-4 py-2 text-xs font-semibold text-[var(--text)]"
                >
                    Back
                </button>
                <div v-else></div>

                <button
                    type="button"
                    @click="currentStep++"
                    class="inline-flex items-center gap-1.5 rounded-[var(--radius-md)] bg-[var(--brand)] px-5 py-2 text-xs font-semibold text-white shadow-sm hover:bg-[var(--brand-600)]"
                >
                    <span>Continue</span>
                    <ArrowRight class="h-3.5 w-3.5" />
                </button>
            </div>
        </div>

        <div class="text-center text-[11px] text-[var(--text-muted)]">
            ReplyFlow Automation Platform • Meta Verified Developer
        </div>
    </div>
</template>
