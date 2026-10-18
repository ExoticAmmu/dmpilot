<script setup lang="ts">
import { ref } from 'vue';
import { Head } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import {
    Search,
    Clock,
    Lock,
    Send,
    Smile,
    Image,
    MoreVertical,
    Check,
    CheckCheck,
    Film,
    Bot,
    UserCheck,
    ChevronDown,
    Info,
    Play,
    Tag,
    X,
    MessageSquare,
    PauseCircle
} from '@lucide/vue';

interface ConversationItem {
    id: string;
    name: string;
    handle: string;
    followers: string;
    avatar: string;
    lastMessage: string;
    time: string;
    unreadCount: number;
    windowRemaining: string;
    windowStatus: 'active' | 'expiring' | 'expired';
    tag: string;
    needsHuman: boolean;
    automationActive: boolean;
    assigneeAvatar?: string;
    assigneeName?: string;
}

const conversations: ConversationItem[] = [
    {
        id: 'c-1',
        name: 'Priya Patel',
        handle: '@priya.creatives',
        followers: '24.5K',
        avatar: 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=256&q=80',
        lastMessage: 'Can you send the pricing guide for the mentorship program?',
        time: '4m ago',
        unreadCount: 2,
        windowRemaining: '22h left',
        windowStatus: 'active',
        tag: 'Lead',
        needsHuman: true,
        automationActive: false,
        assigneeName: 'Aanya S.'
    },
    {
        id: 'c-2',
        name: 'Marcus Vance',
        handle: '@marcus_v',
        followers: '52.1K',
        avatar: 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=256&q=80',
        lastMessage: 'Shared your story: "Obsessed with these templates!"',
        time: '18m ago',
        unreadCount: 0,
        windowRemaining: '14h left',
        windowStatus: 'active',
        tag: 'VIP',
        needsHuman: false,
        automationActive: true
    },
    {
        id: 'c-3',
        name: 'Sneha Rao',
        handle: '@sneha_artistry',
        followers: '8.4K',
        avatar: 'https://images.unsplash.com/photo-1517841905240-472988babdf9?auto=format&fit=crop&w=256&q=80',
        lastMessage: 'Payment failed on Razorpay checkout link...',
        time: '42m ago',
        unreadCount: 1,
        windowRemaining: '2h left',
        windowStatus: 'expiring',
        tag: 'Support',
        needsHuman: true,
        automationActive: false
    },
    {
        id: 'c-4',
        name: 'Liam Chen',
        handle: '@chen_media',
        followers: '19.8K',
        avatar: 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=256&q=80',
        lastMessage: 'Triggered flow: Comment GUIDE → sent PDF download link',
        time: '2h ago',
        unreadCount: 0,
        windowRemaining: 'Expired',
        windowStatus: 'expired',
        tag: 'Customer',
        needsHuman: false,
        automationActive: false
    },
    {
        id: 'c-5',
        name: 'Ananya Verma',
        handle: '@ananyastyle',
        followers: '31.2K',
        avatar: 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=256&q=80',
        lastMessage: 'Thanks so much! Exactly what I needed.',
        time: '5h ago',
        unreadCount: 0,
        windowRemaining: 'Closed',
        windowStatus: 'expired',
        tag: 'Closed',
        needsHuman: false,
        automationActive: false
    }
];

const selectedConv = ref<ConversationItem>(conversations[0]);
const activeFilter = ref<'all' | 'unread' | 'mine' | 'needs_human' | 'automated' | 'closed'>('all');
const composerMode = ref<'dm' | 'note'>('dm');
const messageText = ref('');
const isPaused = ref(false);
const showPolicyHint = ref(false);

const appendCannedReply = (snippet: string) => {
    messageText.value += (messageText.value ? ' ' : '') + snippet;
};
</script>

<template>
    <AppLayout>
        <Head title="Shared Team Inbox • ReplyFlow" />

        <div class="h-[calc(100vh-8.5rem)] flex rounded-[var(--radius-lg)] border border-[var(--border)] bg-[var(--surface)] overflow-hidden shadow-xs">
            <!-- PANEL 1: CONVERSATION LIST (340px) -->
            <section class="w-full sm:w-[340px] shrink-0 flex flex-col border-r border-[var(--border)] bg-[var(--surface)] z-10 overflow-hidden">
                <!-- Panel Header -->
                <div class="p-3.5 flex flex-col gap-2.5 border-b border-[var(--border)] bg-[var(--surface)]">
                    <div class="flex items-center justify-between">
                        <div class="flex items-baseline gap-2">
                            <h1 class="text-base font-bold text-[var(--text)]">Inbox</h1>
                            <span class="px-2 py-0.5 rounded-full bg-[var(--brand)]/10 text-[var(--brand)] font-bold text-[10px]">
                                25 open
                            </span>
                        </div>
                        <div class="flex items-center gap-1.5 px-2 py-1 rounded-[var(--radius-md)] border border-[var(--border)] bg-[var(--surface-2)] text-xs text-[var(--text)]">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                            <span class="font-mono text-[11px] font-medium">@aanya.designs</span>
                        </div>
                    </div>

                    <!-- Search Bar -->
                    <div class="relative flex items-center">
                        <Search class="absolute left-3 text-[var(--text-muted)] h-3.5 w-3.5 pointer-events-none" />
                        <input
                            class="w-full h-8 pl-8 pr-7 bg-[var(--surface-2)] rounded-[var(--radius-md)] border border-[var(--border)] text-xs text-[var(--text)] placeholder:text-[var(--text-muted)] focus:outline-none focus:border-[var(--brand)] transition"
                            placeholder="Search conversations..."
                            type="text"
                        />
                        <kbd class="absolute right-2 px-1 rounded bg-[var(--surface)] border border-[var(--border)] text-[9px] font-mono text-[var(--text-muted)]">
                            /
                        </kbd>
                    </div>

                    <!-- Filter Chips Row (Scrollable) -->
                    <div class="flex items-center gap-1 overflow-x-auto no-scrollbar py-0.5 text-[11px]">
                        <button
                            type="button"
                            @click="activeFilter = 'all'"
                            class="px-2.5 py-0.5 rounded-full font-semibold transition"
                            :class="activeFilter === 'all' ? 'bg-[var(--brand)] text-white shadow-xs' : 'bg-[var(--surface-2)] text-[var(--text-muted)] hover:text-[var(--text)]'"
                        >
                            All (25)
                        </button>
                        <button
                            type="button"
                            @click="activeFilter = 'unread'"
                            class="px-2.5 py-0.5 rounded-full font-semibold transition flex items-center gap-1"
                            :class="activeFilter === 'unread' ? 'bg-[var(--brand)] text-white shadow-xs' : 'bg-[var(--surface-2)] text-[var(--text-muted)] hover:text-[var(--text)]'"
                        >
                            Unread <span class="w-3.5 h-3.5 rounded-full bg-[var(--coral)] text-white flex items-center justify-center text-[9px]">4</span>
                        </button>
                        <button
                            type="button"
                            @click="activeFilter = 'needs_human'"
                            class="px-2.5 py-0.5 rounded-full font-semibold transition whitespace-nowrap"
                            :class="activeFilter === 'needs_human' ? 'bg-[var(--coral)] text-white shadow-xs' : 'bg-[var(--coral)]/10 text-[var(--coral)]'"
                        >
                            Needs Human (3)
                        </button>
                        <button
                            type="button"
                            @click="activeFilter = 'automated'"
                            class="px-2.5 py-0.5 rounded-full font-semibold transition"
                            :class="activeFilter === 'automated' ? 'bg-[var(--brand)] text-white shadow-xs' : 'bg-[var(--surface-2)] text-[var(--text-muted)] hover:text-[var(--text)]'"
                        >
                            Automated
                        </button>
                    </div>
                </div>

                <!-- Conversations Scroll List -->
                <div class="flex-1 overflow-y-auto divide-y divide-[var(--border)] p-1 flex flex-col">
                    <div
                        v-for="c in conversations"
                        :key="c.id"
                        @click="selectedConv = c"
                        class="p-3 rounded-[var(--radius-md)] transition-all cursor-pointer relative"
                        :class="selectedConv.id === c.id ? 'bg-[var(--surface-2)] shadow-xs' : 'hover:bg-[var(--surface-2)]/50'"
                    >
                        <div v-if="selectedConv.id === c.id" class="absolute left-1 top-2.5 bottom-2.5 w-1 bg-[var(--brand)] rounded-full"></div>

                        <div class="flex items-start gap-2.5 pl-1.5">
                            <!-- Instagram Avatar with active gradient story ring -->
                            <div class="relative shrink-0">
                                <div class="p-0.5 rounded-full bg-gradient-to-tr from-[#f59e0b] via-[#ec4899] to-[#8b5cf6]">
                                    <img :src="c.avatar" :alt="c.name" class="w-9 h-9 rounded-full object-cover bg-[var(--surface-2)]" />
                                </div>
                                <span
                                    v-if="c.unreadCount > 0"
                                    class="absolute -bottom-0.5 -right-0.5 w-3.5 h-3.5 bg-[var(--coral)] text-white rounded-full flex items-center justify-center font-bold text-[8px] shadow-xs"
                                >
                                    {{ c.unreadCount }}
                                </span>
                            </div>

                            <div class="flex-1 min-w-0">
                                <div class="flex items-center justify-between gap-1">
                                    <span class="text-xs text-[var(--text)] truncate" :class="c.unreadCount > 0 ? 'font-bold' : 'font-semibold'">
                                        {{ c.name }}
                                    </span>
                                    <span class="text-[10px] text-[var(--brand)] font-semibold shrink-0">{{ c.time }}</span>
                                </div>
                                <div class="text-[11px] text-[var(--text-muted)] truncate">{{ c.handle }}</div>
                                <p class="text-xs text-[var(--text)] truncate mt-0.5" :class="c.unreadCount > 0 ? 'font-medium' : 'text-[var(--text-muted)]'">
                                    {{ c.lastMessage }}
                                </p>

                                <!-- Badges & Indicators -->
                                <div class="flex items-center justify-between mt-2 pt-1 gap-1">
                                    <div class="flex items-center gap-1.5 flex-wrap">
                                        <span
                                            class="px-1.5 py-0.2 rounded-full text-[10px] font-semibold"
                                            :class="c.windowStatus === 'active' ? 'bg-emerald-500/10 text-emerald-600 dark:text-emerald-400' : c.windowStatus === 'expiring' ? 'bg-amber-500/10 text-amber-600 dark:text-amber-400' : 'bg-slate-500/10 text-slate-500'"
                                        >
                                            {{ c.windowRemaining }}
                                        </span>
                                        <span class="px-1.5 py-0.2 rounded bg-[var(--surface-2)] text-[var(--text)] text-[10px] font-medium border border-[var(--border)]">
                                            {{ c.tag }}
                                        </span>
                                    </div>

                                    <div class="shrink-0 flex items-center gap-1 text-[10px]">
                                        <span v-if="c.needsHuman" class="text-[var(--coral)] font-bold">🎧 Hand-off</span>
                                        <span v-else-if="c.automationActive" class="text-[var(--brand)] font-bold">⚡ Flow</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- PANEL 2: ACTIVE CHAT THREAD (Fluid Center) -->
            <section class="hidden sm:flex flex-1 flex-col bg-[var(--surface)] overflow-hidden">
                <!-- Active Chat Top Navigation Header -->
                <div class="h-16 px-4 flex items-center justify-between border-b border-[var(--border)] bg-[var(--surface)] z-20">
                    <!-- Contact Meta Header -->
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="p-0.5 rounded-full bg-gradient-to-tr from-[#f59e0b] via-[#ec4899] to-[#8b5cf6] shrink-0">
                            <img :src="selectedConv.avatar" :alt="selectedConv.name" class="w-9 h-9 rounded-full object-cover" />
                        </div>
                        <div class="flex flex-col min-w-0">
                            <div class="flex items-center gap-2">
                                <span class="text-sm font-bold text-[var(--text)] truncate">{{ selectedConv.name }}</span>
                                <span class="text-xs text-[var(--text-muted)] font-mono">{{ selectedConv.handle }}</span>
                                <span class="px-1.5 py-0.2 rounded bg-[var(--surface-2)] font-mono text-[10px] text-[var(--text-muted)] border border-[var(--border)]">
                                    {{ selectedConv.followers }}
                                </span>
                            </div>

                            <!-- Policy Hint Badge -->
                            <div class="flex items-center gap-1 mt-0.5 relative">
                                <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                                <span class="text-[11px] text-emerald-600 dark:text-emerald-400 font-semibold">
                                    Window open (21h 56m remaining)
                                </span>
                                <button
                                    type="button"
                                    @mouseenter="showPolicyHint = true"
                                    @mouseleave="showPolicyHint = false"
                                    class="text-[var(--text-muted)] hover:text-[var(--text)]"
                                >
                                    <Info class="h-3 w-3" />
                                </button>

                                <!-- Hover Policy Hint Popover -->
                                <div
                                    v-if="showPolicyHint"
                                    class="absolute left-0 top-5 w-64 p-3 bg-slate-900 text-white rounded-[var(--radius-md)] shadow-xl z-50 text-[11px] leading-relaxed border border-slate-700"
                                >
                                    <span class="font-bold text-[var(--brand)]">Instagram 24-Hour Policy Window</span>
                                    <p class="mt-1 text-slate-300">
                                        You can send automated and promotional messages freely within 24 hours of customer engagement. Meta Graph API compliance active.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Thread Actions Bar -->
                    <div class="flex items-center gap-2 shrink-0">
                        <!-- Assignee Dropdown -->
                        <div class="flex items-center gap-1.5 px-2.5 py-1.5 rounded-[var(--radius-md)] border border-[var(--border)] bg-[var(--surface-2)] text-xs text-[var(--text)] font-medium">
                            <div class="w-4 h-4 rounded-full bg-[var(--brand)] text-white text-[9px] flex items-center justify-center font-bold">
                                AS
                            </div>
                            <span>Aanya S.</span>
                            <ChevronDown class="h-3.5 w-3.5 text-[var(--text-muted)]" />
                        </div>

                        <!-- Status Dropdown -->
                        <div class="flex items-center gap-1 px-2.5 py-1.5 rounded-[var(--radius-md)] border border-[var(--border)] bg-[var(--surface-2)] text-xs text-[var(--text)] font-medium">
                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                            <span>Open</span>
                            <ChevronDown class="h-3.5 w-3.5 text-[var(--text-muted)]" />
                        </div>

                        <!-- Pause / Resume Bot -->
                        <button
                            type="button"
                            @click="isPaused = !isPaused"
                            class="flex items-center gap-1 px-2.5 py-1.5 rounded-[var(--radius-md)] text-xs font-semibold shadow-xs transition"
                            :class="isPaused ? 'bg-emerald-500/10 text-emerald-600 dark:text-emerald-400' : 'bg-amber-500/10 text-amber-600 dark:text-amber-400'"
                        >
                            <PauseCircle class="h-3.5 w-3.5" />
                            <span>{{ isPaused ? 'Resume Bot' : 'Pause Bot' }}</span>
                        </button>
                    </div>
                </div>

                <!-- Chat Thread Messages Area -->
                <div class="flex-1 overflow-y-auto p-4 sm:p-6 flex flex-col gap-4">
                    <!-- Date Divider -->
                    <div class="flex items-center justify-center my-1">
                        <span class="px-3 py-0.5 rounded-full bg-[var(--surface-2)] text-[11px] text-[var(--text-muted)] font-semibold border border-[var(--border)]">
                            Today, Oct 24
                        </span>
                    </div>

                    <!-- Inbound User Trigger Event (Comment on Reel) -->
                    <div class="flex items-center justify-center">
                        <div class="flex items-center gap-2 px-4 py-1.5 rounded-full border border-[var(--border)] bg-[var(--surface-2)] shadow-xs text-[var(--text)] text-xs">
                            <Film class="h-3.5 w-3.5 text-[var(--brand)]" />
                            <span>Commented on <strong>Reel #104</strong>: <span class="text-[var(--brand)] font-bold">"GUIDE please!"</span></span>
                            <span class="text-[10px] text-[var(--text-muted)]">10:10 AM</span>
                        </div>
                    </div>

                    <!-- Outbound Bot Automation Message -->
                    <div class="flex flex-col items-end gap-1 max-w-lg self-end">
                        <div class="flex items-center gap-1 text-[11px] text-[var(--text-muted)] mr-1">
                            <Bot class="h-3.5 w-3.5 text-[var(--brand)]" />
                            <span class="text-[var(--brand)] font-bold">Comment GUIDE Flow</span>
                            <span>• 10:10 AM</span>
                        </div>
                        <div class="p-4 rounded-2xl rounded-tr-xs bg-[var(--brand)] text-white shadow-xs space-y-2 text-xs">
                            <p class="leading-relaxed">
                                Hey Priya! ✨ Here is your free 2025 Instagram Growth Playbook:
                            </p>
                            <div class="p-2.5 rounded-xl bg-white/15 flex items-center justify-between gap-2 border border-white/20 backdrop-blur-xs">
                                <span class="font-bold text-white font-mono">replyflow.com/guide/aanya</span>
                                <span class="text-[11px] bg-white/20 px-2 py-0.5 rounded font-semibold">Open PDF</span>
                            </div>
                        </div>
                        <div class="flex items-center gap-1 text-[10px] text-[var(--text-muted)] mr-1">
                            <CheckCheck class="h-3.5 w-3.5 text-emerald-500" />
                            <span>Delivered via IG Direct</span>
                        </div>
                    </div>

                    <!-- Inbound User Reply -->
                    <div class="flex flex-col items-start gap-1 max-w-lg self-start">
                        <div class="flex items-center gap-1 text-[11px] text-[var(--text-muted)] ml-1">
                            <span class="font-bold text-[var(--text)]">Priya Patel</span>
                            <span>• 10:14 AM</span>
                        </div>
                        <div class="p-4 rounded-2xl rounded-tl-xs border border-[var(--border)] bg-[var(--surface-2)] text-[var(--text)] shadow-xs text-xs">
                            <p class="leading-relaxed">
                                Thank you! Just went through page 4. Do you also do 1:1 strategy audits or team training?
                            </p>
                        </div>
                    </div>

                    <!-- Internal Team Note Card (Yellow/Warm tint) -->
                    <div class="w-full max-w-xl mx-auto my-1 p-3.5 rounded-xl border border-amber-300 dark:border-amber-900 bg-[#fef9c3] dark:bg-amber-950/40 text-amber-900 dark:text-amber-200 shadow-xs flex items-start gap-3">
                        <div class="p-1 rounded-md bg-[#fef08a] dark:bg-amber-900 shrink-0 text-amber-900 dark:text-amber-200">
                            <Lock class="h-4 w-4" />
                        </div>
                        <div class="flex-1 text-xs leading-snug">
                            <div class="flex items-center justify-between">
                                <span class="font-bold text-amber-900 dark:text-amber-200">Internal Team Note • Aanya Sharma</span>
                                <span class="text-[10px] text-amber-700 dark:text-amber-400">10m ago</span>
                            </div>
                            <p class="mt-1 text-amber-800 dark:text-amber-300">
                                Qualified high-ticket lead. Mention our Agency tier ₹24,999/mo and link the private Cal booking link.
                            </p>
                        </div>
                    </div>

                    <!-- Live Typing Indicator -->
                    <div class="flex items-center gap-2 self-start pl-1 py-1">
                        <div class="flex items-center gap-1.5 px-3 py-1.5 rounded-full border border-[var(--border)] bg-[var(--surface-2)] text-[var(--text-muted)] text-xs shadow-xs">
                            <span class="w-1.5 h-1.5 rounded-full bg-[var(--brand)] animate-bounce"></span>
                            <span class="w-1.5 h-1.5 rounded-full bg-[var(--brand)] animate-bounce [animation-delay:0.2s]"></span>
                            <span class="w-1.5 h-1.5 rounded-full bg-[var(--brand)] animate-bounce [animation-delay:0.4s]"></span>
                            <span class="ml-1 text-[var(--text)] font-semibold text-[11px]">Priya is typing...</span>
                        </div>
                    </div>
                </div>

                <!-- Thread Composer -->
                <div class="p-4 border-t border-[var(--border)] bg-[var(--surface)] shadow-xs flex flex-col gap-2 z-10">
                    <!-- Composer Switcher Tabs -->
                    <div class="flex items-center justify-between pb-1">
                        <div class="flex items-center gap-1 bg-[var(--surface-2)] p-0.5 rounded-[var(--radius-md)] border border-[var(--border)] text-xs">
                            <button
                                type="button"
                                @click="composerMode = 'dm'"
                                class="px-3 py-1 rounded-[var(--radius-sm)] font-semibold transition"
                                :class="composerMode === 'dm' ? 'bg-[var(--surface)] text-[var(--text)] shadow-xs' : 'text-[var(--text-muted)]'"
                            >
                                Direct Message
                            </button>
                            <button
                                type="button"
                                @click="composerMode = 'note'"
                                class="px-3 py-1 rounded-[var(--radius-sm)] font-semibold transition flex items-center gap-1"
                                :class="composerMode === 'note' ? 'bg-[var(--surface)] text-[var(--text)] shadow-xs' : 'text-[var(--text-muted)]'"
                            >
                                <Lock class="h-3 w-3" />
                                <span>Private Note</span>
                            </button>
                        </div>

                        <div class="flex items-center gap-1 text-[var(--text-muted)] text-[11px]">
                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                            <span>Official IG Graph API</span>
                        </div>
                    </div>

                    <!-- Textarea input -->
                    <div
                        class="relative rounded-[var(--radius-lg)] border p-3 transition"
                        :class="composerMode === 'note' ? 'border-amber-300 bg-[#fef9c3]/50 dark:bg-amber-950/20' : 'border-[var(--border)] bg-[var(--surface-2)] focus-within:border-[var(--brand)]'"
                    >
                        <textarea
                            v-model="messageText"
                            class="w-full bg-transparent resize-none text-xs text-[var(--text)] placeholder:text-[var(--text-muted)] focus:outline-none"
                            :placeholder="composerMode === 'note' ? 'Write an internal note visible only to your team...' : `Reply to ${selectedConv.name}... Type / for saved quick replies`"
                            rows="2"
                        ></textarea>

                        <!-- Quick Action Toolbar -->
                        <div class="flex items-center justify-between pt-1">
                            <div class="flex items-center gap-1">
                                <button type="button" class="p-1 rounded text-[var(--text-muted)] hover:text-[var(--text)]" title="Insert Emoji">
                                    <Smile class="h-4 w-4" />
                                </button>
                                <button type="button" class="p-1 rounded text-[var(--text-muted)] hover:text-[var(--text)]" title="Attach Media">
                                    <Image class="h-4 w-4" />
                                </button>
                                <div class="h-4 w-px bg-[var(--border)] mx-1"></div>
                                <!-- Saved Reply Chips -->
                                <div class="flex items-center gap-1">
                                    <button
                                        type="button"
                                        @click="appendCannedReply('Here is our complete pricing structure: ₹999/mo Starter or ₹2,499/mo Pro.')"
                                        class="px-2 py-0.5 rounded border border-[var(--border)] bg-[var(--surface)] hover:bg-[var(--surface-2)] text-[var(--text)] text-[11px] font-semibold transition"
                                    >
                                        /pricing
                                    </button>
                                    <button
                                        type="button"
                                        @click="appendCannedReply('Book a 20-min strategy call here: cal.com/replyflow/aanya')"
                                        class="px-2 py-0.5 rounded border border-[var(--border)] bg-[var(--surface)] hover:bg-[var(--surface-2)] text-[var(--text)] text-[11px] font-semibold transition"
                                    >
                                        /calendar
                                    </button>
                                    <button
                                        type="button"
                                        @click="appendCannedReply('Download the Festive Lookbook: https://replyflow.com/guide/aanya')"
                                        class="px-2 py-0.5 rounded border border-[var(--border)] bg-[var(--surface)] hover:bg-[var(--surface-2)] text-[var(--text)] text-[11px] font-semibold transition"
                                    >
                                        /guide
                                    </button>
                                </div>
                            </div>

                            <!-- Send Button -->
                            <button
                                type="button"
                                class="h-8 px-4 rounded-[var(--radius-md)] text-xs font-semibold flex items-center gap-1.5 shadow-sm active:scale-95 transition"
                                :class="composerMode === 'note' ? 'bg-amber-600 text-white hover:bg-amber-700' : 'bg-[var(--brand)] text-white hover:bg-[var(--brand-600)]'"
                            >
                                <span>{{ composerMode === 'note' ? 'Add Note' : 'Send' }}</span>
                                <span class="text-[10px] opacity-75">⌘↵</span>
                                <Send class="h-3 w-3" />
                            </button>
                        </div>
                    </div>
                </div>
            </section>

            <!-- PANEL 3: CONTACT DETAILS & CRM SIDEBAR (320px) -->
            <aside class="hidden lg:flex w-80 shrink-0 flex-col border-l border-[var(--border)] bg-[var(--surface)] shadow-xs z-10 overflow-y-auto">
                <!-- Profile Header -->
                <div class="p-6 flex flex-col items-center text-center border-b border-[var(--border)] bg-[var(--surface-2)]/40">
                    <div class="relative mb-2">
                        <div class="p-1 rounded-full bg-gradient-to-tr from-[#f59e0b] via-[#ec4899] to-[#8b5cf6]">
                            <img :src="selectedConv.avatar" :alt="selectedConv.name" class="w-16 h-16 rounded-full object-cover bg-[var(--surface-2)]" />
                        </div>
                        <span class="absolute bottom-0 right-1 w-4 h-4 rounded-full bg-emerald-500 ring-2 ring-[var(--surface)]" title="Active Instagram window"></span>
                    </div>
                    <h2 class="text-base font-bold text-[var(--text)]">{{ selectedConv.name }}</h2>
                    <span class="text-xs font-bold text-[var(--brand)] font-mono">{{ selectedConv.handle }}</span>
                    <div class="flex items-center gap-1 text-[var(--text-muted)] text-xs mt-1">
                        <span>Mumbai, India</span>
                    </div>
                    <p class="text-xs text-[var(--text-muted)] mt-2 line-clamp-2 px-2">
                        Content Strategist & Agency Founder. Helping DTC brands scale visual storytelling.
                    </p>

                    <!-- Quick Action Buttons -->
                    <div class="grid grid-cols-3 gap-2 w-full mt-4">
                        <button type="button" class="h-8 rounded-[var(--radius-md)] bg-[var(--brand)]/10 text-[var(--brand)] hover:bg-[var(--brand)]/20 text-xs font-bold transition">
                            DM
                        </button>
                        <button type="button" class="h-8 rounded-[var(--radius-md)] border border-[var(--border)] bg-[var(--surface)] hover:bg-[var(--surface-2)] text-[var(--text)] text-xs font-bold transition">
                            Flow
                        </button>
                        <button type="button" class="h-8 rounded-[var(--radius-md)] border border-[var(--border)] bg-[var(--surface)] hover:bg-[var(--surface-2)] text-[var(--text)] text-xs font-bold transition">
                            Assign
                        </button>
                    </div>
                </div>

                <!-- Content Sections -->
                <div class="p-4 flex flex-col gap-6">
                    <!-- Instagram Metadata Card -->
                    <div class="flex flex-col gap-2 p-3.5 rounded-[var(--radius-md)] border border-[var(--border)] bg-[var(--surface-2)] shadow-xs">
                        <div class="flex items-center justify-between pb-1 border-b border-[var(--border)]">
                            <span class="text-[10px] text-[var(--text-muted)] font-bold uppercase tracking-wider">IG Profile Data</span>
                            <span class="text-[10px] font-bold text-[var(--brand)]">Verified Graph</span>
                        </div>
                        <div class="grid grid-cols-2 gap-2 text-xs">
                            <div class="flex flex-col">
                                <span class="text-[11px] text-[var(--text-muted)]">Followers</span>
                                <span class="text-sm font-bold text-[var(--text)] tabular-nums">{{ selectedConv.followers }}</span>
                            </div>
                            <div class="flex flex-col">
                                <span class="text-[11px] text-[var(--text-muted)]">Following</span>
                                <span class="text-sm font-bold text-[var(--text)] tabular-nums">412</span>
                            </div>
                            <div class="flex flex-col">
                                <span class="text-[11px] text-[var(--text-muted)]">Account Type</span>
                                <span class="font-semibold text-[var(--text)]">Creator</span>
                            </div>
                            <div class="flex flex-col">
                                <span class="text-[11px] text-[var(--text-muted)]">Follows You</span>
                                <span class="font-bold text-emerald-600 dark:text-emerald-400">✓ Yes</span>
                            </div>
                        </div>
                    </div>

                    <!-- Tags Management -->
                    <div class="flex flex-col gap-2">
                        <div class="flex items-center justify-between">
                            <span class="text-[10px] text-[var(--text-muted)] font-bold uppercase tracking-wider">Segment Tags</span>
                            <button type="button" class="text-[11px] text-[var(--brand)] hover:underline font-bold">+ Add Tag</button>
                        </div>
                        <div class="flex flex-wrap gap-1.5">
                            <span class="px-2 py-0.5 rounded-full bg-[var(--brand)]/10 text-[var(--brand)] text-[11px] font-bold">
                                Lead
                            </span>
                            <span class="px-2 py-0.5 rounded-full bg-[var(--coral)]/15 text-[var(--coral)] text-[11px] font-bold">
                                Agency Owner
                            </span>
                            <span class="px-2 py-0.5 rounded-full bg-[var(--surface-2)] text-[var(--text)] text-[11px] font-medium border border-[var(--border)]">
                                High Intent
                            </span>
                            <span class="px-2 py-0.5 rounded-full bg-[var(--surface-2)] text-[var(--text)] text-[11px] font-medium border border-[var(--border)]">
                                Mentorship
                            </span>
                        </div>
                    </div>

                    <!-- Custom CRM Fields -->
                    <div class="flex flex-col gap-2">
                        <div class="flex items-center justify-between">
                            <span class="text-[10px] text-[var(--text-muted)] font-bold uppercase tracking-wider">CRM Attributes</span>
                            <span class="text-[11px] text-[var(--brand)] cursor-pointer">Edit</span>
                        </div>
                        <div class="flex flex-col gap-2 p-3.5 rounded-[var(--radius-md)] border border-[var(--border)] bg-[var(--surface-2)] text-xs">
                            <div class="flex items-center justify-between">
                                <span class="text-[var(--text-muted)]">Email</span>
                                <span class="font-mono font-medium text-[var(--text)]">priya@creativestudio.in</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-[var(--text-muted)]">Phone</span>
                                <span class="font-mono font-medium text-[var(--text)]">+91 98201 44892</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-[var(--text-muted)]">City</span>
                                <span class="font-medium text-[var(--text)]">Mumbai</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-[var(--text-muted)]">Budget</span>
                                <span class="font-bold text-emerald-600 dark:text-emerald-400 bg-emerald-500/10 px-1.5 py-0.5 rounded">
                                    ₹25,000 - ₹50,000
                                </span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-[var(--text-muted)]">Interest</span>
                                <span class="font-semibold text-[var(--text)]">1:1 Agency Mentorship</span>
                            </div>
                        </div>
                    </div>

                    <!-- Active Flow Runs -->
                    <div class="flex flex-col gap-2">
                        <span class="text-[10px] text-[var(--text-muted)] font-bold uppercase tracking-wider">Active Flow Runs</span>
                        <div class="flex flex-col gap-2">
                            <div class="p-2.5 rounded-[var(--radius-md)] border border-[var(--border)] bg-[var(--surface-2)] flex items-center justify-between text-xs">
                                <div class="flex items-center gap-1.5">
                                    <span class="text-emerald-500 font-bold">✓</span>
                                    <span class="font-medium text-[var(--text)]">Comment GUIDE → send PDF</span>
                                </div>
                                <span class="text-[10px] text-[var(--text-muted)]">Done</span>
                            </div>

                            <div class="p-2.5 rounded-[var(--radius-md)] border border-[var(--coral)]/30 bg-[var(--coral)]/5 flex flex-col gap-1.5 text-xs">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-1.5">
                                        <Bot class="h-3.5 w-3.5 text-[var(--coral)]" />
                                        <span class="font-bold text-[var(--text)]">Lead Qualification Bot</span>
                                    </div>
                                    <span class="px-1.5 py-0.2 rounded bg-[var(--coral)] text-white text-[9px] font-bold">Handoff</span>
                                </div>
                                <div class="flex items-center justify-between text-[11px] text-[var(--text-muted)]">
                                    <span>Human intervention requested</span>
                                    <button class="font-bold text-[var(--coral)] hover:underline">Stop Flow</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Activity Timeline -->
                    <div class="flex flex-col gap-2 pb-6">
                        <span class="text-[10px] text-[var(--text-muted)] font-bold uppercase tracking-wider">Live Activity</span>
                        <div class="relative pl-4 space-y-3 before:absolute before:left-1.5 before:top-1.5 before:bottom-1.5 before:w-0.5 before:bg-[var(--border)] text-xs">
                            <div class="relative flex flex-col">
                                <span class="absolute -left-4 top-1 w-2 h-2 rounded-full bg-[var(--brand)]"></span>
                                <span class="font-semibold text-[var(--text)]">10:14 AM: Replied in DM</span>
                                <span class="text-[10px] text-[var(--text-muted)]">Asked about 1:1 strategy pricing</span>
                            </div>
                            <div class="relative flex flex-col">
                                <span class="absolute -left-4 top-1 w-2 h-2 rounded-full bg-[var(--border)]"></span>
                                <span class="font-semibold text-[var(--text)]">10:12 AM: Tag 'Lead' assigned</span>
                                <span class="text-[10px] text-[var(--text-muted)]">Rule: Keyword Intent Trigger</span>
                            </div>
                            <div class="relative flex flex-col">
                                <span class="absolute -left-4 top-1 w-2 h-2 rounded-full bg-[var(--border)]"></span>
                                <span class="font-semibold text-[var(--text)]">10:10 AM: Commented 'GUIDE' on Reel #104</span>
                                <span class="text-[10px] text-[var(--text-muted)]">Organic viral reel engagement</span>
                            </div>
                            <div class="relative flex flex-col">
                                <span class="absolute -left-4 top-1 w-2 h-2 rounded-full bg-emerald-500"></span>
                                <span class="font-semibold text-[var(--text)]">10:10 AM: Flow 'Comment GUIDE' triggered</span>
                                <span class="text-[10px] text-[var(--text-muted)]">Auto-sent playbook link to inbox</span>
                            </div>
                        </div>
                    </div>
                </div>
            </aside>
        </div>
    </AppLayout>
</template>
