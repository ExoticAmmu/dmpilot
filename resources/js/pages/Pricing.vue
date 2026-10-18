<script setup lang="ts">
import { ref } from 'vue';
import { Link } from '@inertiajs/vue3';
import MarketingLayout from '@/layouts/MarketingLayout.vue';
import { mockPlans, formatPrice } from '@/mock/billing';
import { Check, Sparkles, HelpCircle } from '@lucide/vue';

const billingInterval = ref<'monthly' | 'yearly'>('monthly');
const currency = ref<'INR' | 'USD'>('INR');

const faqs = [
    {
        q: 'Do I need an Instagram Professional account?',
        a: 'Yes. Meta Graph API policy requires a free Instagram Professional (Creator or Business) account connected to a Facebook page to enable automated messaging.'
    },
    {
        q: 'Is ReplyFlow allowed by Meta / Instagram?',
        a: 'Yes, 100%. ReplyFlow strictly communicates through the official Meta Graph API and complies with the 24-hour customer care window.'
    },
    {
        q: 'What payment methods do you accept?',
        a: 'In India: UPI (Google Pay, PhonePe, Paytm), Netbanking, and Debit/Credit cards via Razorpay. Internationally: Cards and PayPal.'
    }
];
</script>

<template>
    <MarketingLayout>
        <div class="mx-auto max-w-[1200px] px-4 py-16 sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="text-center">
                <div class="inline-flex items-center gap-1.5 rounded-full border border-[var(--brand)]/20 bg-[var(--brand)]/10 px-3 py-1 text-xs font-semibold text-[var(--brand)]">
                    <Sparkles class="h-3.5 w-3.5" />
                    <span>Simple, Transparent Pricing</span>
                </div>
                <h1 class="mt-4 text-4xl font-extrabold tracking-tight text-[var(--text)] sm:text-5xl">
                    Pick a plan that scales <span class="font-serif italic font-normal text-[var(--brand)]">with your audience</span>
                </h1>
                <p class="mx-auto mt-4 max-w-2xl text-sm text-[var(--text-muted)]">
                    No hidden setup fees. Upgrade, downgrade, or cancel anytime. Choose between Indian Rupee (₹) with GST support or USD ($).
                </p>

                <!-- Toggles: Currency & Interval -->
                <div class="mt-8 flex flex-wrap items-center justify-center gap-4">
                    <!-- Currency Switcher -->
                    <div class="flex rounded-[var(--radius-md)] border border-[var(--border)] bg-[var(--surface)] p-1 text-xs font-semibold">
                        <button
                            type="button"
                            @click="currency = 'INR'"
                            class="rounded-[var(--radius-sm)] px-3 py-1.5 transition"
                            :class="currency === 'INR' ? 'bg-[var(--brand)] text-white shadow-sm' : 'text-[var(--text-muted)] hover:text-[var(--text)]'"
                        >
                            INR (₹ Razorpay)
                        </button>
                        <button
                            type="button"
                            @click="currency = 'USD'"
                            class="rounded-[var(--radius-sm)] px-3 py-1.5 transition"
                            :class="currency === 'USD' ? 'bg-[var(--brand)] text-white shadow-sm' : 'text-[var(--text-muted)] hover:text-[var(--text)]'"
                        >
                            USD ($ PayPal)
                        </button>
                    </div>

                    <!-- Monthly / Yearly Interval -->
                    <div class="flex items-center gap-2 rounded-[var(--radius-md)] border border-[var(--border)] bg-[var(--surface)] p-1 text-xs font-semibold">
                        <button
                            type="button"
                            @click="billingInterval = 'monthly'"
                            class="rounded-[var(--radius-sm)] px-3 py-1.5 transition"
                            :class="billingInterval === 'monthly' ? 'bg-[var(--surface-2)] text-[var(--text)]' : 'text-[var(--text-muted)]'"
                        >
                            Monthly
                        </button>
                        <button
                            type="button"
                            @click="billingInterval = 'yearly'"
                            class="flex items-center gap-1.5 rounded-[var(--radius-sm)] px-3 py-1.5 transition"
                            :class="billingInterval === 'yearly' ? 'bg-[var(--surface-2)] text-[var(--text)]' : 'text-[var(--text-muted)]'"
                        >
                            <span>Yearly</span>
                            <span class="rounded bg-emerald-500/10 px-1.5 py-0.2 text-[10px] font-bold text-emerald-600 dark:text-emerald-400">
                                2 months free
                            </span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- 4 Plan Cards Grid -->
            <div class="mt-12 grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-4">
                <div
                    v-for="plan in mockPlans"
                    :key="plan.id"
                    class="relative flex flex-col justify-between rounded-[var(--radius-lg)] border p-6 transition-all duration-200"
                    :class="plan.is_popular ? 'border-[var(--brand)] bg-gradient-to-b from-[var(--brand)]/5 via-[var(--surface)] to-[var(--surface)] shadow-lg ring-1 ring-[var(--brand)]' : 'border-[var(--border)] bg-[var(--surface)] shadow-sm'"
                >
                    <div v-if="plan.is_popular" class="absolute -top-3 left-1/2 -translate-x-1/2 rounded-full bg-[var(--brand)] px-3 py-0.5 text-[10px] font-bold uppercase tracking-wider text-white shadow-sm">
                        Most Popular
                    </div>

                    <div>
                        <div class="flex items-center justify-between">
                            <h3 class="text-base font-bold text-[var(--text)]">{{ plan.name }}</h3>
                            <span class="text-[11px] font-medium text-[var(--text-muted)]">{{ plan.limits.accounts }} IG {{ plan.limits.accounts === 1 ? 'account' : 'accounts' }}</span>
                        </div>
                        <p class="mt-1 text-xs text-[var(--text-muted)] leading-relaxed">{{ plan.description }}</p>

                        <!-- Price -->
                        <div class="mt-5 flex items-baseline gap-1">
                            <span class="text-3xl font-extrabold text-[var(--text)] tabular-nums">
                                {{ formatPrice(billingInterval === 'yearly' ? plan.pricing[currency].yearly : plan.pricing[currency].monthly, currency) }}
                            </span>
                            <span class="text-xs text-[var(--text-muted)]">
                                /{{ billingInterval === 'yearly' ? 'year' : 'month' }}
                            </span>
                        </div>
                        <div v-if="currency === 'INR' && plan.pricing.INR.monthly > 0" class="mt-1 text-[10px] text-[var(--text-muted)]">
                            + 18% GST applicable for Indian businesses
                        </div>

                        <!-- Features list -->
                        <ul class="mt-6 space-y-2.5 border-t border-[var(--border)] pt-5 text-xs text-[var(--text)]">
                            <li class="flex items-center gap-2">
                                <Check class="h-3.5 w-3.5 text-emerald-500 shrink-0" />
                                <span><strong>{{ plan.limits.messages_per_month.toLocaleString() }}</strong> messages / mo</span>
                            </li>
                            <li v-for="(feat, fIdx) in plan.features" :key="fIdx" class="flex items-center gap-2">
                                <Check class="h-3.5 w-3.5 text-emerald-500 shrink-0" />
                                <span>{{ feat }}</span>
                            </li>
                        </ul>
                    </div>

                    <!-- CTA Button -->
                    <div class="mt-8 pt-4">
                        <Link
                            :href="plan.id === 'free' ? '/register' : '/register?plan=' + plan.id"
                            class="block w-full rounded-[var(--radius-md)] py-2 text-center text-xs font-bold transition shadow-sm"
                            :class="plan.is_popular ? 'bg-[var(--brand)] text-white hover:bg-[var(--brand-600)]' : 'border border-[var(--border)] bg-[var(--surface-2)] text-[var(--text)] hover:bg-[var(--surface)]'"
                        >
                            {{ plan.id === 'free' ? 'Get started free' : 'Start 14-day trial' }}
                        </Link>
                    </div>
                </div>
            </div>

            <!-- FAQ Section -->
            <div class="mt-20 border-t border-[var(--border)] pt-12">
                <h2 class="text-center text-2xl font-bold text-[var(--text)]">Frequently Asked Questions</h2>
                <div class="mx-auto mt-8 max-w-3xl divide-y divide-[var(--border)]">
                    <div v-for="(faq, idx) in faqs" :key="idx" class="py-5">
                        <h4 class="text-sm font-semibold text-[var(--text)]">{{ faq.q }}</h4>
                        <p class="mt-2 text-xs text-[var(--text-muted)] leading-relaxed">{{ faq.a }}</p>
                    </div>
                </div>
            </div>
        </div>
    </MarketingLayout>
</template>
