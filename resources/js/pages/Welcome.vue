<script setup lang="ts">
import { ref } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import MarketingLayout from '@/layouts/MarketingLayout.vue';
import {
    Sparkles,
    ArrowRight,
    CheckCircle2,
    Zap,
    ShieldCheck,
    Workflow,
    MessageSquare,
    Users,
    Clock,
    ArrowUpRight,
    Play,
    Check,
    ChevronDown,
    ChevronUp,
    Send,
    Bot,
    Smartphone,
    HeartHandshake,
    Star,
    Layers,
    Lock,
    ExternalLink,
    HelpCircle
} from '@lucide/vue';
import InstagramIcon from '@/components/icons/InstagramIcon.vue';

// Interactive Simulation Scenarios
type ScenarioKey = 'price' | 'course' | 'vip';

interface Scenario {
    id: ScenarioKey;
    tabLabel: string;
    pillLabel: string;
    triggerType: string;
    keyword: string;
    niche: string;
    userHandle: string;
    userName: string;
    userAvatar: string;
    incomingComment: string;
    publicReply: string;
    dmMessage: string;
    productCard?: {
        title: string;
        price: string;
        tag: string;
        cta: string;
    };
    quickReplies: string[];
    windowRemaining: string;
}

const scenarios: Record<ScenarioKey, Scenario> = {
    price: {
        id: 'price',
        tabLabel: 'Reel Comment "PRICE"',
        pillLabel: 'D2C & E-Commerce',
        triggerType: 'Reel Comment Trigger',
        keyword: 'PRICE',
        niche: 'Fashion & Apparel Brand',
        userHandle: '@ananya.sharma',
        userName: 'Ananya Sharma',
        userAvatar: 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=160&q=80',
        incomingComment: 'Obsessed with this linen kurta set! What is the price and shipping time? 😍✨',
        publicReply: '@ananya.sharma Sent you the direct product link and an exclusive 15% VIP discount code in your DMs! Check your requests 🛍️',
        dmMessage: 'Hey Ananya! ✨ Thank you for loving our Summer Silk-Linen Kurta. Here is the direct link with your special 15% launch discount auto-applied at checkout:',
        productCard: {
            title: 'Festive Silk-Linen Kurta Set',
            price: '₹2,199 / $28.00 (15% OFF)',
            tag: 'Free Express Shipping',
            cta: 'View Kurta & Checkout'
        },
        quickReplies: ['Check Size Chart', 'Track Order', 'Speak to Stylist'],
        windowRemaining: '23h 59m active'
    },
    course: {
        id: 'course',
        tabLabel: 'Post Keyword "GUIDE"',
        pillLabel: 'Coaches & Creators',
        triggerType: 'Carousel Keyword Trigger',
        keyword: 'GUIDE',
        niche: 'Creator Growth Studio',
        userHandle: '@rahul_dev',
        userName: 'Rahul Verma',
        userAvatar: 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=160&q=80',
        incomingComment: 'GUIDE please! Looking to scale my agency client acquisition this quarter 🚀',
        publicReply: '@rahul_dev Boom! Your 32-page client playbook + Notion tracker just landed in your DMs 📬',
        dmMessage: 'Hey Rahul! Here is your free 32-page Agency Client Playbook + Notion Template. Drop your best email below so I can also email you the spreadsheet copy:',
        productCard: {
            title: 'Agency Growth Engine 2026',
            price: 'Free Instant Download',
            tag: '32 Pages • 4 Frameworks',
            cta: 'Open Notion Template'
        },
        quickReplies: ['Send to Email', 'Book 1-on-1 Audit', 'Join Discord Community'],
        windowRemaining: '23h 58m active'
    },
    vip: {
        id: 'vip',
        tabLabel: 'Story Reply "VIP"',
        pillLabel: 'Live Events & Drops',
        triggerType: 'Story Mention / Reply Trigger',
        keyword: 'VIP',
        niche: 'Live Event / Product Drop',
        userHandle: '@sophia.creates',
        userName: 'Sophia Chen',
        userAvatar: 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&w=160&q=80',
        incomingComment: 'VIP 🔥 Dropping in for early bird access!',
        publicReply: '@sophia.creates You are on the private guestlist! Check your DMs for the pass link 🎟️',
        dmMessage: 'You are on the VIP guest list, Sophia! 🎉 Early bird tickets usually sell out in minutes, but your reservation token is locked for the next 20 minutes:',
        productCard: {
            title: 'Creator Summit 2026 • VIP Pass',
            price: '₹4,499 / $54.00 (Early Bird)',
            tag: 'Only 38 Passes Left',
            cta: 'Claim VIP Ticket'
        },
        quickReplies: ['View Agenda', 'Group Discounts', 'Venue Details'],
        windowRemaining: '23h 57m active'
    }
};

const activeScenarioKey = ref<ScenarioKey>('price');
const activeScenario = ref<Scenario>(scenarios[activeScenarioKey.value]);

const selectScenario = (key: ScenarioKey) => {
    activeScenarioKey.value = key;
    activeScenario.value = scenarios[key];
};

// FAQ Accordion State
const openFaq = ref<number | null>(0);
const toggleFaq = (idx: number) => {
    openFaq.value = openFaq.value === idx ? null : idx;
};

const faqs = [
    {
        q: 'Is ReplyFlow approved and safe to use with Instagram & Meta?',
        a: 'Yes, 100%. ReplyFlow strictly communicates through the official Meta Graph Cloud API. We do not use risky browser automation, phone emulators, or credential scraping that trigger Instagram account restrictions. Your account remains 100% policy-safe and in good standing.'
    },
    {
        q: 'Does ReplyFlow require keeping a browser tab or computer on?',
        a: 'Not at all. ReplyFlow runs entirely in our resilient cloud infrastructure on high-availability webhooks. Whether your phone is off, you are sleeping, or traveling, your automations run 24/7 with sub-second response times.'
    },
    {
        q: 'Can I automate comments on older Reels and posts, or only new ones?',
        a: 'You can automate both! You can attach keyword triggers to all historical Reels and posts or set it to automatically listen to any new post, Reel, or Story reply as soon as you publish it.'
    },
    {
        q: 'What is Meta’s 24-Hour Policy Window and how does ReplyFlow protect me?',
        a: 'Meta policies allow automated replies within 24 hours of a user-initiated interaction (such as a comment, DM, or story reply). ReplyFlow displays real-time countdown meters on all conversations and includes built-in policy guards so your brand never accidentally sends non-compliant messages.'
    },
    {
        q: 'Can multiple team members manage the inbox together?',
        a: 'Yes. ReplyFlow includes a Unified Shared Team Inbox with collision detection (so two agents never type the same reply), internal notes, conversation assignment, and 1-click canned responses.'
    },
    {
        q: 'What payment methods do you support for subscriptions?',
        a: 'We support all major Indian payment methods via Razorpay (UPI with Google Pay/PhonePe, Credit/Debit cards, Netbanking) with GST invoicing, as well as international cards and PayPal in USD.'
    }
];

// Testimonials
const testimonials = [
    {
        quote: 'We generated over ₹4.2 Lakhs in sales from a single viral Reel. Over 5,800 comments were answered in under 2 seconds without our team lifting a finger. The ROI was instantaneous.',
        name: 'Priya Sundaram',
        handle: '@thefashioncraft',
        role: 'Founder & Designer',
        niche: 'Fashion & Handcrafted Apparel',
        metric: '₹4.2L Sales • 5.8k DMs in 24h',
        avatar: 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=160&q=80'
    },
    {
        quote: 'Before ReplyFlow, my team spent 4 hours every evening copy-pasting links in DMs. Now, every person who comments "COURSE" gets qualified and sent the checkout link instantly. Conversions jumped 340%.',
        name: 'Marcus Vance',
        handle: '@marcusvancefit',
        role: 'Fitness Coach & Creator',
        niche: 'Online Coaching & Training',
        metric: '340% Higher Conversion Rate',
        avatar: 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=160&q=80'
    },
    {
        quote: 'As an agency managing 14 creator accounts, ReplyFlow is our secret weapon. The visual flow builder and Meta-compliant rate guard mean zero headaches and happy clients every single month.',
        name: 'Aanya Kapoor',
        handle: '@scalewithaanya',
        role: 'Growth Agency Director',
        niche: 'Social Performance Agency',
        metric: '14 Accounts Managed • 0 Bans',
        avatar: 'https://images.unsplash.com/photo-1580489944761-15a19d654956?auto=format&fit=crop&w=160&q=80'
    }
];
</script>

<template>
    <Head>
        <title>ReplyFlow • Instagram DM Automation Platform for Creators & Brands</title>
        <meta
            name="description"
            content="Convert Instagram comments, story replies, and DMs into paying customers on autopilot with Meta Graph API compliant sub-second response flows."
        />
    </Head>

    <MarketingLayout>
        <!-- 1. HERO SECTION -->
        <section class="relative overflow-hidden pt-12 pb-20 sm:pt-16 sm:pb-24 lg:pt-20 lg:pb-32">
            <!-- Background Decorative Ambient Glows -->
            <div
                class="pointer-events-none absolute -top-40 left-1/2 -z-10 h-[500px] w-[900px] -translate-x-1/2 rounded-full bg-gradient-to-tr from-[var(--brand)]/15 via-[var(--coral)]/10 to-transparent blur-3xl"
                aria-hidden="true"
            />

            <div class="mx-auto max-w-[1240px] px-4 sm:px-6 lg:px-8">
                <!-- Eyebrow Badge -->
                <div class="flex justify-center">
                    <div
                        class="inline-flex items-center gap-2 rounded-full border border-[var(--brand)]/20 bg-[var(--brand)]/10 px-3.5 py-1.5 text-xs font-semibold text-[var(--brand)] shadow-sm backdrop-blur-sm"
                    >
                        <span class="relative flex h-2 w-2">
                            <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-400 opacity-75" />
                            <span class="relative inline-flex h-2 w-2 rounded-full bg-emerald-500" />
                        </span>
                        <span>Official Meta Graph API Tech Provider</span>
                        <span class="text-[var(--text-muted)]">•</span>
                        <span class="font-normal text-[var(--text-muted)]">100% Policy-Safe Automation</span>
                    </div>
                </div>

                <!-- Main Headline -->
                <div class="mt-8 text-center max-w-4xl mx-auto">
                    <h1 class="text-4xl font-extrabold tracking-tight text-[var(--text)] sm:text-6xl sm:leading-[1.15]">
                        Turn Instagram Comments into Customers,
                        <span class="block font-serif italic font-normal text-[var(--brand)] sm:inline">
                            on autopilot.
                        </span>
                    </h1>

                    <p class="mt-6 text-base text-[var(--text-muted)] sm:text-lg leading-relaxed max-w-2xl mx-auto">
                        Instantly send personalized DMs, deliver discount codes, and capture verified leads whenever followers comment on your Reels, posts, or stories.
                        Built for modern creators, D2C brands, and agencies.
                    </p>

                    <!-- CTA Action Row -->
                    <div class="mt-8 flex flex-col sm:flex-row items-center justify-center gap-4">
                        <Link
                            v-if="$page.props.auth?.user"
                            href="/app/dashboard"
                            class="w-full sm:w-auto inline-flex items-center justify-center gap-2 rounded-[var(--radius-md)] bg-[var(--brand)] px-7 py-3.5 text-sm font-bold text-white shadow-lg shadow-[var(--brand)]/25 transition hover:opacity-95 focus:outline-none"
                        >
                            <span>Go to Dashboard</span>
                            <ArrowRight class="h-4 w-4" />
                        </Link>
                        <template v-else>
                            <Link
                                href="/register"
                                class="w-full sm:w-auto inline-flex items-center justify-center gap-2 rounded-[var(--radius-md)] bg-[var(--coral)] px-7 py-3.5 text-sm font-bold text-white shadow-lg shadow-[var(--coral)]/25 transition hover:opacity-95 focus:outline-none"
                            >
                                <span>Start 14-Day Free Trial</span>
                                <ArrowRight class="h-4 w-4" />
                            </Link>

                            <a
                                href="#simulation-demo"
                                class="w-full sm:w-auto inline-flex items-center justify-center gap-2 rounded-[var(--radius-md)] border border-[var(--border)] bg-[var(--surface)] px-6 py-3.5 text-sm font-semibold text-[var(--text)] shadow-sm transition hover:bg-[var(--surface-2)]"
                            >
                                <Play class="h-4 w-4 text-[var(--brand)] fill-[var(--brand)]" />
                                <span>Try Interactive Simulator</span>
                            </a>
                        </template>
                    </div>

                    <!-- Micro Reassurances -->
                    <div class="mt-4 flex flex-wrap items-center justify-center gap-x-6 gap-y-2 text-xs text-[var(--text-muted)]">
                        <span class="inline-flex items-center gap-1.5">
                            <Check class="h-3.5 w-3.5 text-emerald-500 stroke-[3]" />
                            No credit card required
                        </span>
                        <span class="inline-flex items-center gap-1.5">
                            <Check class="h-3.5 w-3.5 text-emerald-500 stroke-[3]" />
                            2-minute 1-click Meta OAuth
                        </span>
                        <span class="inline-flex items-center gap-1.5">
                            <Check class="h-3.5 w-3.5 text-emerald-500 stroke-[3]" />
                            Zero risk of shadowbans
                        </span>
                    </div>

                    <!-- Social Proof Avatar Bar -->
                    <div class="mt-10 flex flex-col sm:flex-row items-center justify-center gap-3 pt-6 border-t border-[var(--border)]/60">
                        <div class="flex -space-x-2 overflow-hidden">
                            <img
                                class="inline-block h-8 w-8 rounded-full ring-2 ring-[var(--surface)] object-cover"
                                src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=80&q=80"
                                alt="Creator"
                            />
                            <img
                                class="inline-block h-8 w-8 rounded-full ring-2 ring-[var(--surface)] object-cover"
                                src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=80&q=80"
                                alt="Creator"
                            />
                            <img
                                class="inline-block h-8 w-8 rounded-full ring-2 ring-[var(--surface)] object-cover"
                                src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&w=80&q=80"
                                alt="Creator"
                            />
                            <img
                                class="inline-block h-8 w-8 rounded-full ring-2 ring-[var(--surface)] object-cover"
                                src="https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=80&q=80"
                                alt="Creator"
                            />
                        </div>
                        <div class="flex items-center gap-1 text-amber-500">
                            <Star v-for="i in 5" :key="i" class="h-3.5 w-3.5 fill-current" />
                        </div>
                        <p class="text-xs font-medium text-[var(--text-muted)]">
                            Trusted by <strong class="text-[var(--text)]">4,200+ creators & brands</strong> generating over ₹4.8Cr in sales
                        </p>
                    </div>
                </div>

                <!-- 2. LIVE INTERACTIVE SIMULATOR (THE SHOWSTOPPER) -->
                <div id="simulation-demo" class="mt-16 sm:mt-20 scroll-mt-24">
                    <!-- Section Header with Scenario Tabs -->
                    <div class="flex flex-col md:flex-row items-center justify-between gap-4 rounded-t-2xl border-t border-x border-[var(--border)] bg-[var(--surface)] p-4 sm:p-6 shadow-sm">
                        <div class="text-center md:text-left">
                            <div class="inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-[var(--brand)]">
                                <Sparkles class="h-3.5 w-3.5" />
                                <span>Interactive Experience</span>
                            </div>
                            <h2 class="text-lg font-bold text-[var(--text)]">
                                See ReplyFlow In Action: Live Instagram Automation
                            </h2>
                            <p class="text-xs text-[var(--text-muted)]">
                                Select a scenario below to watch how incoming comments trigger instant multi-step DM sequences.
                            </p>
                        </div>

                        <!-- Interactive Scenario Switcher Pills -->
                        <div class="flex flex-wrap items-center justify-center gap-2 rounded-[var(--radius-md)] border border-[var(--border)] bg-[var(--surface-2)] p-1 text-xs font-semibold">
                            <button
                                v-for="(sc, key) in scenarios"
                                :key="key"
                                type="button"
                                @click="selectScenario(key as ScenarioKey)"
                                class="rounded-[var(--radius-sm)] px-3 py-1.5 transition-all flex items-center gap-1.5"
                                :class="activeScenarioKey === key ? 'bg-[var(--surface)] text-[var(--text)] shadow-sm' : 'text-[var(--text-muted)] hover:text-[var(--text)]'"
                            >
                                <span class="h-2 w-2 rounded-full" :class="activeScenarioKey === key ? 'bg-[var(--coral)]' : 'bg-zinc-300 dark:bg-zinc-600'" />
                                <span>{{ sc.tabLabel }}</span>
                            </button>
                        </div>
                    </div>

                    <!-- Simulator Canvas: Visual Flow Builder (Left) & Mobile IG Inbox (Right) -->
                    <div class="grid grid-cols-1 lg:grid-cols-12 rounded-b-2xl border border-[var(--border)] bg-[var(--bg)] shadow-xl overflow-hidden">
                        <!-- Left Panel: Visual Automation Node Flow (Col 7) -->
                        <div class="lg:col-span-7 border-b lg:border-b-0 lg:border-r border-[var(--border)] p-6 sm:p-8 flex flex-col justify-between relative bg-gradient-to-b from-[var(--surface)]/50 to-[var(--bg)]">
                            <!-- Canvas Dot Grid Background -->
                            <div class="absolute inset-0 bg-[radial-gradient(#d1cfc7_1px,transparent_1px)] dark:bg-[radial-gradient(#2d313b_1px,transparent_1px)] [background-size:16px_16px] opacity-40 pointer-events-none" />

                            <div class="relative z-10 space-y-6">
                                <div class="flex items-center justify-between border-b border-[var(--border)] pb-3">
                                    <div class="flex items-center gap-2">
                                        <div class="h-2.5 w-2.5 rounded-full bg-emerald-500 animate-pulse" />
                                        <span class="text-xs font-bold uppercase tracking-wider text-[var(--text)]">Flow Orchestration Canvas</span>
                                    </div>
                                    <span class="rounded-full bg-[var(--brand)]/10 px-2.5 py-0.5 text-[11px] font-semibold text-[var(--brand)]">
                                        {{ activeScenario.niche }}
                                    </span>
                                </div>

                                <!-- Node 1: Incoming Trigger Node -->
                                <div class="relative rounded-[var(--radius-lg)] border border-[var(--brand)] bg-[var(--surface)] p-4 shadow-sm transition-all">
                                    <div class="absolute -top-2.5 left-4 rounded-full bg-[var(--brand)] px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider text-white">
                                        Step 1: Trigger Detected
                                    </div>
                                    <div class="mt-1 flex items-start gap-3">
                                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-[var(--brand)]/10 text-[var(--brand)]">
                                            <InstagramIcon class="h-5 w-5" />
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <div class="text-xs font-bold text-[var(--text)]">{{ activeScenario.triggerType }}</div>
                                            <div class="mt-1 text-xs text-[var(--text-muted)]">
                                                User comments keyword <span class="rounded bg-violet-100 dark:bg-violet-950/60 px-1.5 py-0.5 font-mono font-bold text-[var(--brand)]">"{{ activeScenario.keyword }}"</span> on post
                                            </div>
                                            <div class="mt-2 rounded-md bg-[var(--surface-2)] p-2 text-xs italic text-[var(--text)]">
                                                "{{ activeScenario.incomingComment }}"
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Flow Connector Arrow -->
                                <div class="flex justify-center -my-3">
                                    <div class="flex flex-col items-center">
                                        <div class="h-4 w-0.5 bg-[var(--brand)]/40" />
                                        <div class="h-2 w-2 rotate-45 border-b-2 border-r-2 border-[var(--brand)]/60" />
                                    </div>
                                </div>

                                <!-- Node 2: Public Reply Action -->
                                <div class="relative rounded-[var(--radius-lg)] border border-[var(--border)] bg-[var(--surface)] p-4 shadow-sm">
                                    <div class="absolute -top-2.5 left-4 rounded-full bg-amber-500 px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider text-white">
                                        Step 2: Instant Public Comment Reply
                                    </div>
                                    <div class="mt-1 flex items-start gap-3">
                                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-amber-500/10 text-amber-600 dark:text-amber-400">
                                            <MessageSquare class="h-5 w-5" />
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <div class="text-xs font-bold text-[var(--text)]">Public Comment Reply (Boosts Reel Algorithm)</div>
                                            <div class="mt-1 text-xs text-[var(--text-muted)]">
                                                Replies within 0.8s with randomized emoji & text variations to prevent spam filters.
                                            </div>
                                            <div class="mt-2 rounded-md bg-[var(--surface-2)] p-2 text-xs text-[var(--text)]">
                                                {{ activeScenario.publicReply }}
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Flow Connector Arrow -->
                                <div class="flex justify-center -my-3">
                                    <div class="flex flex-col items-center">
                                        <div class="h-4 w-0.5 bg-[var(--coral)]/40" />
                                        <div class="h-2 w-2 rotate-45 border-b-2 border-r-2 border-[var(--coral)]/60" />
                                    </div>
                                </div>

                                <!-- Node 3: Direct Message + Conversion Action -->
                                <div class="relative rounded-[var(--radius-lg)] border border-[var(--coral)] bg-[var(--surface)] p-4 shadow-sm">
                                    <div class="absolute -top-2.5 left-4 rounded-full bg-[var(--coral)] px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider text-white">
                                        Step 3: Direct Message + Lead Conversion
                                    </div>
                                    <div class="mt-1 flex items-start gap-3">
                                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-[var(--coral)]/10 text-[var(--coral)]">
                                            <Send class="h-5 w-5" />
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <div class="text-xs font-bold text-[var(--text)]">Direct Message Delivered (Official Meta API)</div>
                                            <div class="mt-1 text-xs text-[var(--text-muted)]">
                                                Sends personalized text, actionable product card, and interactive quick-reply chips.
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Bottom Status Banner -->
                            <div class="mt-6 flex flex-wrap items-center justify-between gap-2 rounded-xl border border-emerald-500/20 bg-emerald-500/10 px-4 py-2.5 text-xs">
                                <div class="flex items-center gap-2 text-emerald-700 dark:text-emerald-400 font-semibold">
                                    <ShieldCheck class="h-4 w-4" />
                                    <span>Meta Policy Window Active: {{ activeScenario.windowRemaining }}</span>
                                </div>
                                <span class="text-[11px] text-[var(--text-muted)]">Sub-second execution: ~0.94s</span>
                            </div>
                        </div>

                        <!-- Right Panel: Instagram Phone Screen Simulator (Col 5) -->
                        <div class="lg:col-span-5 p-6 sm:p-8 flex items-center justify-center bg-[var(--surface-2)]/40">
                            <!-- Mobile Device Frame -->
                            <div class="w-full max-w-[340px] rounded-[36px] border-[6px] border-zinc-800 dark:border-zinc-700 bg-white dark:bg-zinc-900 shadow-2xl overflow-hidden flex flex-col h-[580px]">
                                <!-- Phone Top Speaker / Camera Notch -->
                                <div class="h-6 bg-zinc-800 dark:bg-zinc-700 w-full flex items-center justify-center">
                                    <div class="h-3 w-24 rounded-full bg-black/60" />
                                </div>

                                <!-- Instagram Chat Header -->
                                <div class="flex items-center justify-between border-b border-zinc-100 dark:border-zinc-800 px-4 py-3 bg-white dark:bg-zinc-900">
                                    <div class="flex items-center gap-2.5">
                                        <div class="relative">
                                            <div class="h-9 w-9 rounded-full bg-gradient-to-tr from-[var(--brand)] to-[var(--coral)] p-0.5">
                                                <div class="h-full w-full rounded-full bg-white dark:bg-zinc-900 flex items-center justify-center font-bold text-xs text-[var(--brand)]">
                                                    RF
                                                </div>
                                            </div>
                                            <span class="absolute bottom-0 right-0 h-2.5 w-2.5 rounded-full border-2 border-white dark:border-zinc-900 bg-emerald-500" />
                                        </div>
                                        <div>
                                            <div class="flex items-center gap-1 text-xs font-bold text-zinc-900 dark:text-white">
                                                <span>replyflow.official</span>
                                                <svg class="h-3.5 w-3.5 text-sky-500 fill-current" viewBox="0 0 24 24">
                                                    <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z" />
                                                </svg>
                                            </div>
                                            <div class="text-[10px] text-zinc-400">Active now • Automated assistant</div>
                                        </div>
                                    </div>
                                    <div class="text-zinc-400 text-xs">
                                        •••
                                    </div>
                                </div>

                                <!-- Chat Message Stream -->
                                <div class="flex-1 overflow-y-auto p-4 space-y-3 bg-zinc-50 dark:bg-zinc-900/60 text-xs">
                                    <!-- Date Stamp -->
                                    <div class="text-center text-[10px] font-medium text-zinc-400">
                                        Today • Triggered via Reel Comment
                                    </div>

                                    <!-- Incoming Visitor Bubble -->
                                    <div class="flex justify-end">
                                        <div class="max-w-[85%] rounded-2xl rounded-tr-sm bg-zinc-200 dark:bg-zinc-700 px-3.5 py-2 text-zinc-900 dark:text-zinc-100 shadow-sm leading-relaxed">
                                            {{ activeScenario.incomingComment }}
                                        </div>
                                    </div>

                                    <!-- Outgoing Automated Bot DM Bubble -->
                                    <div class="flex justify-start items-end gap-2">
                                        <div class="h-6 w-6 rounded-full bg-[var(--brand)] flex items-center justify-center text-white text-[10px] shrink-0 font-bold">
                                            <Bot class="h-3.5 w-3.5" />
                                        </div>
                                        <div class="max-w-[85%] rounded-2xl rounded-tl-sm bg-[var(--brand)] text-white px-3.5 py-2.5 shadow-sm leading-relaxed">
                                            {{ activeScenario.dmMessage }}
                                        </div>
                                    </div>

                                    <!-- Product / Resource Card in Chat -->
                                    <div v-if="activeScenario.productCard" class="ml-8 rounded-xl border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-800 p-3 shadow-md space-y-2">
                                        <div class="flex items-center justify-between text-[10px] text-[var(--coral)] font-bold uppercase tracking-wider">
                                            <span>{{ activeScenario.productCard.tag }}</span>
                                            <Sparkles class="h-3 w-3" />
                                        </div>
                                        <div class="font-bold text-xs text-zinc-900 dark:text-white">
                                            {{ activeScenario.productCard.title }}
                                        </div>
                                        <div class="font-semibold text-xs text-emerald-600 dark:text-emerald-400 tabular-nums">
                                            {{ activeScenario.productCard.price }}
                                        </div>
                                        <button
                                            type="button"
                                            class="w-full mt-1 flex items-center justify-center gap-1.5 rounded-lg bg-[var(--brand)] py-2 text-xs font-bold text-white shadow-sm hover:opacity-95"
                                        >
                                            <span>{{ activeScenario.productCard.cta }}</span>
                                            <ExternalLink class="h-3 w-3" />
                                        </button>
                                    </div>

                                    <!-- Quick Reply Chips -->
                                    <div class="ml-8 pt-1 flex flex-wrap gap-1.5">
                                        <button
                                            v-for="(chip, i) in activeScenario.quickReplies"
                                            :key="i"
                                            type="button"
                                            class="rounded-full border border-[var(--brand)]/30 bg-[var(--brand)]/10 px-2.5 py-1 text-[11px] font-medium text-[var(--brand)] transition hover:bg-[var(--brand)] hover:text-white"
                                        >
                                            {{ chip }}
                                        </button>
                                    </div>
                                </div>

                                <!-- Instagram Chat Input Footer -->
                                <div class="border-t border-zinc-100 dark:border-zinc-800 p-2.5 bg-white dark:bg-zinc-900 flex items-center gap-2">
                                    <div class="flex-1 rounded-full bg-zinc-100 dark:bg-zinc-800 px-3.5 py-1.5 text-xs text-zinc-400 flex items-center justify-between">
                                        <span>Message...</span>
                                        <div class="flex items-center gap-2 text-zinc-400">
                                            <span class="text-sm">📷</span>
                                            <span class="text-sm">🎤</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 3. TRUST & PERFORMANCE METRICS BAR -->
        <section class="border-y border-[var(--border)] bg-[var(--surface)] py-12">
            <div class="mx-auto max-w-[1240px] px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-2 gap-8 lg:grid-cols-4">
                    <div class="text-center sm:text-left">
                        <div class="text-3xl font-extrabold tracking-tight text-[var(--text)] sm:text-4xl tabular-nums">
                            &lt; 1.2s
                        </div>
                        <div class="mt-1 text-xs font-semibold uppercase tracking-wider text-[var(--brand)]">
                            Average DM Response Speed
                        </div>
                        <p class="mt-1 text-xs text-[var(--text-muted)]">
                            Sub-second Redis queue execution before visitor attention wanders.
                        </p>
                    </div>

                    <div class="text-center sm:text-left">
                        <div class="text-3xl font-extrabold tracking-tight text-[var(--text)] sm:text-4xl tabular-nums">
                            89.4%
                        </div>
                        <div class="mt-1 text-xs font-semibold uppercase tracking-wider text-[var(--coral)]">
                            Automated Resolution Rate
                        </div>
                        <p class="mt-1 text-xs text-[var(--text-muted)]">
                            Handles price inquiries, sizing, links, and FAQs without human staffing.
                        </p>
                    </div>

                    <div class="text-center sm:text-left">
                        <div class="text-3xl font-extrabold tracking-tight text-[var(--text)] sm:text-4xl tabular-nums">
                            ₹4.8 Cr+
                        </div>
                        <div class="mt-1 text-xs font-semibold uppercase tracking-wider text-emerald-600 dark:text-emerald-400">
                            Creator Sales Enabled ($5.8M)
                        </div>
                        <p class="mt-1 text-xs text-[var(--text-muted)]">
                            Direct attribution tracked across Indian UPI and international Stripe/PayPal.
                        </p>
                    </div>

                    <div class="text-center sm:text-left">
                        <div class="text-3xl font-extrabold tracking-tight text-[var(--text)] sm:text-4xl tabular-nums">
                            0 Bans
                        </div>
                        <div class="mt-1 text-xs font-semibold uppercase tracking-wider text-sky-600 dark:text-sky-400">
                            100% Meta Graph API Compliant
                        </div>
                        <p class="mt-1 text-xs text-[var(--text-muted)]">
                            Official token authorization with zero scraping or risky login hijacking.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- 4. HOW IT WORKS IN 3 STEPS -->
        <section id="how-it-works" class="py-20 sm:py-28">
            <div class="mx-auto max-w-[1240px] px-4 sm:px-6 lg:px-8">
                <div class="text-center max-w-3xl mx-auto">
                    <div class="inline-flex items-center gap-1.5 rounded-full border border-[var(--brand)]/20 bg-[var(--brand)]/10 px-3 py-1 text-xs font-semibold text-[var(--brand)]">
                        <Workflow class="h-3.5 w-3.5" />
                        <span>Simple 3-Step Setup</span>
                    </div>
                    <h2 class="mt-4 text-3xl font-extrabold tracking-tight text-[var(--text)] sm:text-4xl">
                        Go live in under <span class="font-serif italic font-normal text-[var(--brand)]">two minutes</span>
                    </h2>
                    <p class="mt-3 text-sm text-[var(--text-muted)] leading-relaxed">
                        No technical knowledge required. No code. No servers. Just seamless Instagram growth.
                    </p>
                </div>

                <div class="mt-16 grid grid-cols-1 gap-8 md:grid-cols-3">
                    <!-- Step 1 -->
                    <div class="relative rounded-[var(--radius-lg)] border border-[var(--border)] bg-[var(--surface)] p-8 shadow-sm">
                        <div class="text-5xl font-black text-[var(--brand)]/20 tabular-nums">01</div>
                        <h3 class="mt-4 text-lg font-bold text-[var(--text)]">Connect Your Instagram</h3>
                        <p class="mt-2 text-xs text-[var(--text-muted)] leading-relaxed">
                            Log in with your official Facebook/Meta credentials. Connect your Instagram Professional (Creator or Business) account in 1-click.
                        </p>
                        <div class="mt-6 flex items-center gap-2 text-xs font-semibold text-emerald-600 dark:text-emerald-400">
                            <CheckCircle2 class="h-4 w-4" />
                            <span>Zero password sharing needed</span>
                        </div>
                    </div>

                    <!-- Step 2 -->
                    <div class="relative rounded-[var(--radius-lg)] border border-[var(--border)] bg-[var(--surface)] p-8 shadow-sm">
                        <div class="text-5xl font-black text-[var(--coral)]/20 tabular-nums">02</div>
                        <h3 class="mt-4 text-lg font-bold text-[var(--text)]">Pick Keywords & Triggers</h3>
                        <p class="mt-2 text-xs text-[var(--text-muted)] leading-relaxed">
                            Choose which Reels, Posts, or Stories to automate. Set trigger keywords like "PRICE", "LINK", "FREE", or "GUIDE" to launch sequences.
                        </p>
                        <div class="mt-6 flex items-center gap-2 text-xs font-semibold text-[var(--coral)]">
                            <Zap class="h-4 w-4" />
                            <span>Supports all past and future Reels</span>
                        </div>
                    </div>

                    <!-- Step 3 -->
                    <div class="relative rounded-[var(--radius-lg)] border border-[var(--border)] bg-[var(--surface)] p-8 shadow-sm">
                        <div class="text-5xl font-black text-[var(--brand)]/20 tabular-nums">03</div>
                        <h3 class="mt-4 text-lg font-bold text-[var(--text)]">Convert Followers into Cash</h3>
                        <p class="mt-2 text-xs text-[var(--text-muted)] leading-relaxed">
                            Sit back and watch ReplyFlow instantly deliver links, collect verified emails, qualify leads, and boost checkout urgency around the clock.
                        </p>
                        <div class="mt-6 flex items-center gap-2 text-xs font-semibold text-[var(--brand)]">
                            <ArrowUpRight class="h-4 w-4" />
                            <span>Real-time revenue attribution</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 5. 6 CORE PILLARS & FEATURES -->
        <section class="border-t border-[var(--border)] bg-[var(--surface)] py-20 sm:py-28">
            <div class="mx-auto max-w-[1240px] px-4 sm:px-6 lg:px-8">
                <div class="text-center max-w-3xl mx-auto">
                    <div class="inline-flex items-center gap-1.5 rounded-full border border-[var(--brand)]/20 bg-[var(--brand)]/10 px-3 py-1 text-xs font-semibold text-[var(--brand)]">
                        <Layers class="h-3.5 w-3.5" />
                        <span>Comprehensive Suite</span>
                    </div>
                    <h2 class="mt-4 text-3xl font-extrabold tracking-tight text-[var(--text)] sm:text-4xl">
                        Engineered for serious <span class="font-serif italic font-normal text-[var(--brand)]">creators & high-growth brands</span>
                    </h2>
                    <p class="mt-3 text-sm text-[var(--text-muted)]">
                        Every tool you need to turn casual engagement into qualified leads and repeat customers.
                    </p>
                </div>

                <div class="mt-16 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    <!-- Feature 1 -->
                    <div class="rounded-[var(--radius-lg)] border border-[var(--border)] bg-[var(--bg)] p-6 transition hover:border-[var(--brand)]/50">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-violet-500/10 text-violet-600 dark:text-violet-400">
                            <MessageSquare class="h-5 w-5" />
                        </div>
                        <h3 class="mt-4 text-base font-bold text-[var(--text)]">Comment-to-DM Trigger Autopilot</h3>
                        <p class="mt-2 text-xs text-[var(--text-muted)] leading-relaxed">
                            Detect comments in under 1 second. Send customized direct messages with product links, free resources, or discount codes automatically.
                        </p>
                    </div>

                    <!-- Feature 2 -->
                    <div class="rounded-[var(--radius-lg)] border border-[var(--border)] bg-[var(--bg)] p-6 transition hover:border-[var(--brand)]/50">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-500/10 text-emerald-600 dark:text-emerald-400">
                            <Workflow class="h-5 w-5" />
                        </div>
                        <h3 class="mt-4 text-base font-bold text-[var(--text)]">Visual Drag-and-Drop Flow Builder</h3>
                        <p class="mt-2 text-xs text-[var(--text-muted)] leading-relaxed">
                            Build multi-branch conversational trees with conditional routing, delay timers, quick-reply buttons, and dynamic variables.
                        </p>
                    </div>

                    <!-- Feature 3 -->
                    <div class="rounded-[var(--radius-lg)] border border-[var(--border)] bg-[var(--bg)] p-6 transition hover:border-[var(--brand)]/50">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-sky-500/10 text-sky-600 dark:text-sky-400">
                            <Users class="h-5 w-5" />
                        </div>
                        <h3 class="mt-4 text-base font-bold text-[var(--text)]">Unified Multi-Agent Shared Inbox</h3>
                        <p class="mt-2 text-xs text-[var(--text-muted)] leading-relaxed">
                            Bring your support team into one inbox with real-time collision detection, internal team notes, conversation tags, and canned macros.
                        </p>
                    </div>

                    <!-- Feature 4 -->
                    <div class="rounded-[var(--radius-lg)] border border-[var(--border)] bg-[var(--bg)] p-6 transition hover:border-[var(--brand)]/50">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-pink-500/10 text-pink-600 dark:text-pink-400">
                            <Clock class="h-5 w-5" />
                        </div>
                        <h3 class="mt-4 text-base font-bold text-[var(--text)]">24-Hour Policy Window Guardian</h3>
                        <p class="mt-2 text-xs text-[var(--text-muted)] leading-relaxed">
                            Real-time countdown indicators and automated policy guards ensure your account stays compliant with Meta’s customer care rules.
                        </p>
                    </div>

                    <!-- Feature 5 -->
                    <div class="rounded-[var(--radius-lg)] border border-[var(--border)] bg-[var(--bg)] p-6 transition hover:border-[var(--brand)]/50">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-500/10 text-amber-600 dark:text-amber-400">
                            <Bot class="h-5 w-5" />
                        </div>
                        <h3 class="mt-4 text-base font-bold text-[var(--text)]">Human Handoff & Smart Pause</h3>
                        <p class="mt-2 text-xs text-[var(--text-muted)] leading-relaxed">
                            Detect when a customer needs personalized human help. Automations pause instantly so your agents can take over smoothly.
                        </p>
                    </div>

                    <!-- Feature 6 -->
                    <div class="rounded-[var(--radius-lg)] border border-[var(--border)] bg-[var(--bg)] p-6 transition hover:border-[var(--brand)]/50">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-rose-500/10 text-rose-600 dark:text-rose-400">
                            <HeartHandshake class="h-5 w-5" />
                        </div>
                        <h3 class="mt-4 text-base font-bold text-[var(--text)]">Dual Currency & Indian UPI Ready</h3>
                        <p class="mt-2 text-xs text-[var(--text-muted)] leading-relaxed">
                            Seamless billing with Razorpay for Indian Rupee (₹ UPI, Cards, Netbanking with GST invoices) and PayPal for global USD payments.
                        </p>
                    </div>
                </div>

                <div class="mt-12 text-center">
                    <Link
                        href="/features"
                        class="inline-flex items-center gap-2 text-sm font-bold text-[var(--brand)] hover:underline"
                    >
                        <span>Explore all technical features and API specs</span>
                        <ArrowRight class="h-4 w-4" />
                    </Link>
                </div>
            </div>
        </section>

        <!-- 6. COMPARISON MATRIX (REPLYFLOW VS RISKY BOTS VS MANUAL) -->
        <section class="py-20 sm:py-28">
            <div class="mx-auto max-w-[1240px] px-4 sm:px-6 lg:px-8">
                <div class="text-center max-w-3xl mx-auto">
                    <h2 class="text-3xl font-extrabold tracking-tight text-[var(--text)] sm:text-4xl">
                        Why smart brands choose <span class="font-serif italic font-normal text-[var(--brand)]">ReplyFlow</span>
                    </h2>
                    <p class="mt-3 text-sm text-[var(--text-muted)]">
                        Avoid risky browser extensions and account bans. Use the certified platform built for enterprise reliability.
                    </p>
                </div>

                <div class="mt-12 overflow-x-auto">
                    <table class="w-full text-left text-xs border-collapse">
                        <thead>
                            <tr class="border-b border-[var(--border)] text-[var(--text)] font-bold">
                                <th class="py-4 px-4 sm:px-6">Feature & Safety Checklist</th>
                                <th class="py-4 px-4 sm:px-6 bg-[var(--brand)]/10 text-[var(--brand)] font-extrabold rounded-t-xl text-center">
                                    ReplyFlow (Certified)
                                </th>
                                <th class="py-4 px-4 sm:px-6 text-center text-[var(--text-muted)]">Unofficial Bot / Scrapers</th>
                                <th class="py-4 px-4 sm:px-6 text-center text-[var(--text-muted)]">Manual DM Reply Team</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[var(--border)]">
                            <tr>
                                <td class="py-4 px-4 sm:px-6 font-semibold text-[var(--text)]">Official Meta Graph API Tech Provider</td>
                                <td class="py-4 px-4 sm:px-6 bg-[var(--brand)]/5 text-center font-bold text-emerald-600 dark:text-emerald-400">
                                    <Check class="h-5 w-5 mx-auto" />
                                </td>
                                <td class="py-4 px-4 sm:px-6 text-center text-rose-500 font-semibold">✕ Violates Terms</td>
                                <td class="py-4 px-4 sm:px-6 text-center text-[var(--text-muted)]">N/A (Manual)</td>
                            </tr>
                            <tr>
                                <td class="py-4 px-4 sm:px-6 font-semibold text-[var(--text)]">Risk of Account Shadowban or Disablement</td>
                                <td class="py-4 px-4 sm:px-6 bg-[var(--brand)]/5 text-center font-bold text-emerald-600 dark:text-emerald-400">
                                    0% Risk (Policy Compliant)
                                </td>
                                <td class="py-4 px-4 sm:px-6 text-center text-rose-500 font-semibold">High (Immediate Flag)</td>
                                <td class="py-4 px-4 sm:px-6 text-center text-amber-600">Medium (If spam flagged)</td>
                            </tr>
                            <tr>
                                <td class="py-4 px-4 sm:px-6 font-semibold text-[var(--text)]">Response Time to Viral Comments</td>
                                <td class="py-4 px-4 sm:px-6 bg-[var(--brand)]/5 text-center font-bold text-[var(--brand)] tabular-nums">
                                    &lt; 1.2 Seconds
                                </td>
                                <td class="py-4 px-4 sm:px-6 text-center text-[var(--text-muted)]">15 - 60 Minutes</td>
                                <td class="py-4 px-4 sm:px-6 text-center text-[var(--text-muted)]">3 - 12 Hours</td>
                            </tr>
                            <tr>
                                <td class="py-4 px-4 sm:px-6 font-semibold text-[var(--text)]">Multi-Agent Shared Inbox & Collision Detection</td>
                                <td class="py-4 px-4 sm:px-6 bg-[var(--brand)]/5 text-center font-bold text-emerald-600 dark:text-emerald-400">
                                    <Check class="h-5 w-5 mx-auto" />
                                </td>
                                <td class="py-4 px-4 sm:px-6 text-center text-rose-500">✕ None</td>
                                <td class="py-4 px-4 sm:px-6 text-center text-rose-500">✕ Constant collisions</td>
                            </tr>
                            <tr>
                                <td class="py-4 px-4 sm:px-6 font-semibold text-[var(--text)]">Razorpay UPI (India) & Global PayPal Invoicing</td>
                                <td class="py-4 px-4 sm:px-6 bg-[var(--brand)]/5 text-center font-bold text-emerald-600 dark:text-emerald-400 rounded-b-xl">
                                    <Check class="h-5 w-5 mx-auto" />
                                </td>
                                <td class="py-4 px-4 sm:px-6 text-center text-rose-500">✕ USD Card Only</td>
                                <td class="py-4 px-4 sm:px-6 text-center text-[var(--text-muted)]">Manual Links</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        <!-- 7. CREATOR REVIEWS & TESTIMONIALS -->
        <section class="border-t border-[var(--border)] bg-[var(--surface)] py-20 sm:py-28">
            <div class="mx-auto max-w-[1240px] px-4 sm:px-6 lg:px-8">
                <div class="text-center max-w-3xl mx-auto">
                    <div class="inline-flex items-center gap-1 text-amber-500">
                        <Star v-for="i in 5" :key="i" class="h-4 w-4 fill-current" />
                    </div>
                    <h2 class="mt-3 text-3xl font-extrabold tracking-tight text-[var(--text)] sm:text-4xl">
                        Loved by thousands of <span class="font-serif italic font-normal text-[var(--brand)]">creators and brands</span>
                    </h2>
                    <p class="mt-3 text-sm text-[var(--text-muted)]">
                        Here is how creators are converting viral Reels into predictable recurring revenue.
                    </p>
                </div>

                <div class="mt-16 grid grid-cols-1 gap-8 md:grid-cols-3">
                    <div
                        v-for="(t, i) in testimonials"
                        :key="i"
                        class="flex flex-col justify-between rounded-[var(--radius-lg)] border border-[var(--border)] bg-[var(--bg)] p-6 shadow-sm"
                    >
                        <div>
                            <div class="rounded-full bg-emerald-500/10 px-3 py-1 text-[11px] font-bold text-emerald-600 dark:text-emerald-400 inline-block">
                                {{ t.metric }}
                            </div>
                            <p class="mt-4 text-xs text-[var(--text)] leading-relaxed italic">
                                "{{ t.quote }}"
                            </p>
                        </div>

                        <div class="mt-6 pt-4 border-t border-[var(--border)] flex items-center gap-3">
                            <img
                                :src="t.avatar"
                                :alt="t.name"
                                class="h-10 w-10 rounded-full object-cover ring-2 ring-[var(--brand)]/30"
                            />
                            <div>
                                <div class="text-xs font-bold text-[var(--text)]">{{ t.name }}</div>
                                <div class="text-[11px] text-[var(--brand)] font-medium">{{ t.handle }}</div>
                                <div class="text-[10px] text-[var(--text-muted)]">{{ t.role }} • {{ t.niche }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 8. TRANSPARENT PRICING CALLOUT -->
        <section class="py-20 sm:py-28">
            <div class="mx-auto max-w-[1240px] px-4 sm:px-6 lg:px-8">
                <div class="rounded-3xl border border-[var(--border)] bg-gradient-to-br from-[var(--surface)] via-[var(--surface)] to-[var(--surface-2)] p-8 sm:p-12 shadow-lg text-center max-w-4xl mx-auto">
                    <span class="rounded-full bg-[var(--brand)]/10 px-3.5 py-1 text-xs font-bold uppercase tracking-wider text-[var(--brand)]">
                        Predictable Pricing
                    </span>
                    <h2 class="mt-4 text-3xl font-extrabold tracking-tight text-[var(--text)] sm:text-4xl">
                        Plans that scale with your audience
                    </h2>
                    <p class="mt-3 text-sm text-[var(--text-muted)] max-w-xl mx-auto">
                        Start on our 14-day free trial. Plans start as low as ₹1,499/mo ($19/mo). Full support for Indian UPI via Razorpay and global cards via PayPal.
                    </p>

                    <div class="mt-8 flex flex-wrap justify-center gap-4">
                        <Link
                            href="/pricing"
                            class="inline-flex items-center gap-2 rounded-[var(--radius-md)] bg-[var(--brand)] px-6 py-3 text-sm font-bold text-white shadow-md transition hover:opacity-95"
                        >
                            <span>View All Pricing Plans</span>
                            <ArrowRight class="h-4 w-4" />
                        </Link>
                    </div>

                    <div class="mt-6 text-xs text-[var(--text-muted)]">
                        Includes unlimited trigger keywords • No setup fees • Cancel anytime in 1 click
                    </div>
                </div>
            </div>
        </section>

        <!-- 9. FREQUENTLY ASKED QUESTIONS (FAQ) -->
        <section class="border-t border-[var(--border)] bg-[var(--surface)] py-20 sm:py-28">
            <div class="mx-auto max-w-[800px] px-4 sm:px-6 lg:px-8">
                <div class="text-center">
                    <div class="inline-flex items-center gap-1.5 rounded-full border border-[var(--brand)]/20 bg-[var(--brand)]/10 px-3 py-1 text-xs font-semibold text-[var(--brand)]">
                        <HelpCircle class="h-3.5 w-3.5" />
                        <span>Got Questions?</span>
                    </div>
                    <h2 class="mt-4 text-3xl font-extrabold tracking-tight text-[var(--text)] sm:text-4xl">
                        Frequently Asked Questions
                    </h2>
                    <p class="mt-3 text-sm text-[var(--text-muted)]">
                        Everything you need to know about Instagram DM automation and Meta compliance.
                    </p>
                </div>

                <div class="mt-12 space-y-4">
                    <div
                        v-for="(faq, idx) in faqs"
                        :key="idx"
                        class="rounded-[var(--radius-lg)] border border-[var(--border)] bg-[var(--bg)] transition"
                    >
                        <button
                            type="button"
                            @click="toggleFaq(idx)"
                            class="flex w-full items-center justify-between p-5 text-left text-sm font-bold text-[var(--text)] focus:outline-none"
                        >
                            <span>{{ faq.q }}</span>
                            <component
                                :is="openFaq === idx ? ChevronUp : ChevronDown"
                                class="h-4 w-4 text-[var(--text-muted)] shrink-0 ml-4"
                            />
                        </button>
                        <div
                            v-if="openFaq === idx"
                            class="px-5 pb-5 text-xs text-[var(--text-muted)] leading-relaxed border-t border-[var(--border)] pt-4"
                        >
                            {{ faq.a }}
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- 10. FINAL HIGH-IMPACT CONVERSION BANNER -->
        <section class="relative overflow-hidden bg-gradient-to-tr from-[#5427E6] via-[#6D4AFF] to-[#FC695C] py-20 text-white">
            <div class="mx-auto max-w-[1240px] px-4 text-center sm:px-6 lg:px-8">
                <div class="inline-flex items-center gap-2 rounded-full bg-white/10 px-4 py-1.5 text-xs font-semibold text-white/90 backdrop-blur-md">
                    <Sparkles class="h-3.5 w-3.5" />
                    <span>Instant 2-Minute Setup</span>
                </div>
                <h2 class="mt-6 text-3xl font-extrabold tracking-tight sm:text-5xl">
                    Stop letting viral comments slip through the cracks.
                </h2>
                <p class="mx-auto mt-4 max-w-2xl text-sm sm:text-base text-white/80 leading-relaxed">
                    Join over 4,200+ creators, influencers, and brands turning Instagram DMs into their most profitable sales channel today.
                </p>

                <div class="mt-8 flex flex-col sm:flex-row items-center justify-center gap-4">
                    <Link
                        v-if="$page.props.auth?.user"
                        href="/app/dashboard"
                        class="w-full sm:w-auto inline-flex items-center justify-center gap-2 rounded-[var(--radius-md)] bg-white px-8 py-3.5 text-sm font-bold text-[#5427E6] shadow-xl hover:bg-zinc-100 transition"
                    >
                        <span>Go to Dashboard</span>
                        <ArrowRight class="h-4 w-4" />
                    </Link>
                    <template v-else>
                        <Link
                            href="/register"
                            class="w-full sm:w-auto inline-flex items-center justify-center gap-2 rounded-[var(--radius-md)] bg-white px-8 py-3.5 text-sm font-bold text-[#5427E6] shadow-xl hover:bg-zinc-100 transition"
                        >
                            <span>Start 14-Day Free Trial</span>
                            <ArrowRight class="h-4 w-4" />
                        </Link>
                        <Link
                            href="/pricing"
                            class="w-full sm:w-auto inline-flex items-center justify-center gap-2 rounded-[var(--radius-md)] border border-white/30 bg-white/10 px-6 py-3.5 text-sm font-semibold text-white backdrop-blur-sm hover:bg-white/20 transition"
                        >
                            <span>Explore Plans</span>
                        </Link>
                    </template>
                </div>

                <div class="mt-6 text-xs text-white/70">
                    Meta Tech Provider Certified • No credit card required • Cancel anytime
                </div>
            </div>
        </section>
    </MarketingLayout>
</template>
