<script setup lang="ts">
import { ref, onMounted, onUnmounted } from 'vue';
import { Link } from '@inertiajs/vue3';
import { Sparkles, MessageCircle, Heart } from '@lucide/vue';

const testimonials = [
    {
        quote: "ReplyFlow automated over 14,000 comments during our festive launch and doubled our WhatsApp/checkout conversions effortlessly.",
        author: "Aanya Sen",
        handle: "@aanya.designs",
        stats: "48.2K Followers • Fashion Creator",
        color: "bg-violet-500"
    },
    {
        quote: "The visual flow builder is lightning fast. We set up an automatic lookbook delivery in 5 minutes with zero coding.",
        author: "Rohan Mehta",
        handle: "@rohanmehta_arch",
        stats: "Agency Director • Bengaluru",
        color: "bg-sky-500"
    },
    {
        quote: "The dual currency INR & USD billing with Razorpay UPI made onboarding clients across India and Dubai seamless.",
        author: "Elena Rostova",
        handle: "@elena_travels",
        stats: "Luxury Travel Creator",
        color: "bg-pink-500"
    }
];

const activeTestimonialIndex = ref(0);
let intervalTimer: any = null;

onMounted(() => {
    intervalTimer = setInterval(() => {
        activeTestimonialIndex.value = (activeTestimonialIndex.value + 1) % testimonials.length;
    }, 6000);
});

onUnmounted(() => {
    if (intervalTimer) clearInterval(intervalTimer);
});
</script>

<template>
    <div class="flex min-h-screen bg-[var(--bg)] text-[var(--text)]">
        <!-- Left Side: Form Container -->
        <div class="flex w-full flex-col justify-between px-6 py-8 sm:px-12 md:w-1/2 lg:w-5/12 xl:px-16">
            <!-- Brand Header -->
            <div class="flex items-center justify-between">
                <Link href="/" class="flex items-center gap-2.5">
                    <div class="flex h-9 w-9 items-center justify-center rounded-[var(--radius-md)] bg-gradient-to-tr from-[var(--brand)] to-[var(--coral)] text-white shadow-sm">
                        <Sparkles class="h-5 w-5" />
                    </div>
                    <span class="text-lg font-bold tracking-tight text-[var(--text)]">ReplyFlow</span>
                </Link>
                <Link href="/" class="text-xs font-medium text-[var(--text-muted)] hover:text-[var(--text)]">
                    ← Back to home
                </Link>
            </div>

            <!-- Main Form Slot -->
            <div class="my-auto py-8">
                <slot />
            </div>

            <!-- Footer / Disclaimer -->
            <div class="text-xs text-[var(--text-muted)]">
                By continuing, you agree to ReplyFlow's Terms of Service and Privacy Policy. Official Meta API Partner compliant.
            </div>
        </div>

        <!-- Right Side: Brand Panel with Rotating Testimonials & Animated Mini Chat Mock -->
        <div class="hidden flex-col justify-between bg-gradient-to-br from-[var(--surface-2)] via-[var(--surface)] to-[var(--brand)]/10 p-12 md:flex md:w-1/2 lg:w-7/12 border-l border-[var(--border)]">
            <!-- Subtle Top Tagline -->
            <div class="flex items-center justify-between">
                <span class="inline-flex items-center gap-1.5 rounded-full border border-[var(--border)] bg-[var(--surface)] px-3 py-1 text-xs font-semibold text-[var(--text)]">
                    <span class="h-2 w-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    Instagram Direct Automation
                </span>
                <span class="text-xs font-medium text-[var(--text-muted)]">Live in 120+ countries</span>
            </div>

            <!-- Mini Animated Chat Mock Card -->
            <div class="my-auto mx-auto w-full max-w-sm rounded-[var(--radius-lg)] border border-[var(--border)] bg-[var(--surface)] p-5 shadow-xl">
                <!-- Chat Header -->
                <div class="flex items-center justify-between border-b border-[var(--border)] pb-3">
                    <div class="flex items-center gap-2.5">
                        <div class="h-8 w-8 rounded-full bg-gradient-to-tr from-[var(--brand)] to-[var(--coral)] p-0.5">
                            <div class="flex h-full w-full items-center justify-center rounded-full bg-violet-600 text-xs font-bold text-white">
                                RF
                            </div>
                        </div>
                        <div>
                            <div class="text-xs font-semibold text-[var(--text)]">@aanya.designs</div>
                            <div class="text-[10px] text-emerald-500 font-medium">● Active now • Automation Running</div>
                        </div>
                    </div>
                    <span class="rounded bg-[var(--surface-2)] px-2 py-0.5 text-[10px] font-semibold text-[var(--brand)]">
                        Flow: GUIDE
                    </span>
                </div>

                <!-- Chat Message Stream -->
                <div class="space-y-3 py-4 text-xs">
                    <!-- User Comment Inbound -->
                    <div class="flex justify-start">
                        <div class="max-w-[85%] rounded-2xl rounded-bl-sm bg-[var(--surface-2)] px-3.5 py-2 text-[var(--text)]">
                            <p class="font-medium">GUIDE</p>
                            <span class="text-[9px] text-[var(--text-muted)]">Sent via Reel Comment</span>
                        </div>
                    </div>

                    <!-- Bot Outbound Automation -->
                    <div class="flex justify-end">
                        <div class="max-w-[85%] rounded-2xl rounded-br-sm bg-[var(--brand)] px-3.5 py-2 text-white shadow-sm">
                            <p>Hey Priya! ✨ Here is your Festive Bridal Lookbook 2026. Tap to browse:</p>
                            <div class="mt-2 rounded-lg bg-white/20 p-2 text-center font-semibold text-[11px] backdrop-blur-sm">
                                📄 Open Lookbook PDF
                            </div>
                        </div>
                    </div>

                    <!-- Quick Reply Bubble -->
                    <div class="flex justify-end gap-1.5">
                        <span class="rounded-full border border-[var(--border)] bg-[var(--surface)] px-2.5 py-1 text-[10px] font-medium text-[var(--brand)]">
                            Email me the discount code
                        </span>
                    </div>
                </div>

                <div class="border-t border-[var(--border)] pt-2 text-center text-[10px] text-[var(--text-muted)]">
                    ⚡ Automated in 0.8s via Meta Webhooks
                </div>
            </div>

            <!-- Rotating Testimonials Carousel -->
            <div class="rounded-[var(--radius-lg)] border border-[var(--border)] bg-[var(--surface)]/80 p-6 backdrop-blur-md">
                <transition mode="out-in" enter-active-class="transition duration-200" enter-from-class="opacity-0 translate-y-1" leave-active-class="transition duration-150" leave-to-class="opacity-0 -translate-y-1">
                    <div :key="activeTestimonialIndex">
                        <p class="text-sm font-medium italic text-[var(--text)] leading-relaxed">
                            "{{ testimonials[activeTestimonialIndex].quote }}"
                        </p>
                        <div class="mt-4 flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <div
                                    class="flex h-9 w-9 items-center justify-center rounded-full text-xs font-bold text-white"
                                    :class="testimonials[activeTestimonialIndex].color"
                                >
                                    {{ testimonials[activeTestimonialIndex].author[0] }}
                                </div>
                                <div>
                                    <div class="text-xs font-semibold text-[var(--text)]">
                                        {{ testimonials[activeTestimonialIndex].author }}
                                    </div>
                                    <div class="text-[11px] text-[var(--text-muted)]">
                                        {{ testimonials[activeTestimonialIndex].stats }}
                                    </div>
                                </div>
                            </div>

                            <!-- Carousel Indicators -->
                            <div class="flex gap-1.5">
                                <span
                                    v-for="(_, idx) in testimonials"
                                    :key="idx"
                                    class="h-1.5 rounded-full transition-all"
                                    :class="idx === activeTestimonialIndex ? 'w-5 bg-[var(--brand)]' : 'w-1.5 bg-[var(--border)]'"
                                />
                            </div>
                        </div>
                    </div>
                </transition>
            </div>
        </div>
    </div>
</template>
