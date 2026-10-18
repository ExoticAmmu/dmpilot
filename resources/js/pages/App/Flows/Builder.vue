<script setup lang="ts">
import { ref } from 'vue';
import { Link } from '@inertiajs/vue3';
import { mockFlows } from '@/mock/flows';
import StatusPill from '@/components/replyflow/StatusPill.vue';
import {
    ArrowLeft,
    Play,
    Save,
    Sparkles,
    MessageSquare,
    HelpCircle,
    Zap,
    Tag,
    Clock,
    Plus,
    Check,
    Send
} from '@lucide/vue';

const flow = ref(mockFlows[0]);
const selectedNode = ref(flow.value.nodes[0]);
const previewOpen = ref(true);

const nodePalette = [
    { title: 'Text Message', icon: MessageSquare, category: 'message', desc: 'Send DM with text and buttons' },
    { title: 'Ask Question', icon: HelpCircle, category: 'logic', desc: 'Collect email, phone, or custom answer' },
    { title: 'Condition / Filter', icon: Zap, category: 'logic', desc: 'Branch based on tags or custom fields' },
    { title: 'Add Tag', icon: Tag, category: 'data', desc: 'Tag contact as Lead, Customer, or VIP' },
    { title: 'Smart Delay', icon: Clock, category: 'action', desc: 'Wait 5 mins or respect business hours' }
];
</script>

<template>
    <div class="flex h-screen flex-col bg-[var(--bg)] text-[var(--text)] overflow-hidden font-sans">
        <!-- Top Builder Bar -->
        <header class="flex h-16 items-center justify-between border-b border-[var(--border)] bg-[var(--surface)] px-4 sm:px-6">
            <div class="flex items-center gap-4">
                <Link href="/app/flows" class="rounded-lg p-2 text-[var(--text-muted)] hover:bg-[var(--surface-2)]">
                    <ArrowLeft class="h-4 w-4" />
                </Link>
                <div>
                    <div class="flex items-center gap-2">
                        <span class="text-sm font-bold text-[var(--text)]">{{ flow.name }}</span>
                        <StatusPill status="Live" variant="live" :pulse="true" />
                    </div>
                    <span class="text-[11px] text-[var(--text-muted)]">Autosaved 2s ago • {{ flow.accountHandle }}</span>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <button
                    type="button"
                    @click="previewOpen = !previewOpen"
                    class="rounded-[var(--radius-md)] border border-[var(--border)] bg-[var(--surface-2)] px-3 py-1.5 text-xs font-semibold text-[var(--text)] hover:bg-[var(--surface)]"
                >
                    {{ previewOpen ? 'Hide Mobile Mock' : 'Show Mobile Mock' }}
                </button>
                <button
                    type="button"
                    class="inline-flex items-center gap-1.5 rounded-[var(--radius-md)] bg-[var(--brand)] px-4 py-1.5 text-xs font-semibold text-white shadow-sm hover:bg-[var(--brand-600)]"
                >
                    <Save class="h-3.5 w-3.5" />
                    <span>Publish Changes</span>
                </button>
            </div>
        </header>

        <!-- Canvas Body (Palette | Canvas | Config Drawer | Phone Mock) -->
        <div class="flex flex-1 overflow-hidden">
            <!-- Left Palette (220px) -->
            <div class="hidden md:flex w-56 flex-col border-r border-[var(--border)] bg-[var(--surface)] p-3 overflow-y-auto">
                <div class="text-[10px] font-bold uppercase tracking-wider text-[var(--text-muted)] px-1">
                    Node Palette
                </div>
                <div class="mt-3 space-y-2">
                    <div
                        v-for="(item, idx) in nodePalette"
                        :key="idx"
                        class="flex cursor-grab items-start gap-2.5 rounded-[var(--radius-md)] border border-[var(--border)] bg-[var(--surface-2)] p-2.5 text-xs transition hover:border-[var(--brand)]"
                    >
                        <component :is="item.icon" class="h-4 w-4 text-[var(--brand)] shrink-0 mt-0.5" />
                        <div>
                            <div class="font-semibold text-[var(--text)]">{{ item.title }}</div>
                            <div class="text-[10px] text-[var(--text-muted)] leading-tight">{{ item.desc }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Center Flow Canvas Area (Dotted Background) -->
            <div class="flex-1 relative overflow-auto bg-[radial-gradient(var(--border)_1px,transparent_1px)] [background-size:16px_16px] p-8">
                <div class="flex items-center gap-8 min-w-max">
                    <!-- Flow Nodes Pipeline Preview -->
                    <div
                        v-for="node in flow.nodes"
                        :key="node.id"
                        @click="selectedNode = node"
                        class="relative w-64 rounded-[var(--radius-lg)] border bg-[var(--surface)] p-4 shadow-sm cursor-pointer transition"
                        :class="selectedNode.id === node.id ? 'border-[var(--brand)] ring-2 ring-[var(--brand)]/20' : 'border-[var(--border)] hover:border-[var(--brand)]/40'"
                    >
                        <div class="flex items-center justify-between pb-2 border-b border-[var(--border)]">
                            <span class="text-xs font-bold text-[var(--text)]">{{ node.title }}</span>
                            <span class="rounded bg-[var(--brand)]/10 px-1.5 py-0.2 text-[9px] font-bold text-[var(--brand)] uppercase">
                                {{ node.category }}
                            </span>
                        </div>
                        <p class="mt-2 text-[11px] text-[var(--text-muted)]">{{ node.subtitle }}</p>
                        <!-- Node Handle Indicator -->
                        <div class="mt-3 flex justify-end">
                            <span class="inline-flex items-center gap-1 text-[10px] font-semibold text-emerald-600 dark:text-emerald-400">
                                <Check class="h-3 w-3" />
                                <span>Connected</span>
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Phone Preview (Instagram DM Mockup) -->
            <div v-if="previewOpen" class="hidden xl:flex w-80 flex-col border-l border-[var(--border)] bg-[var(--surface)] p-4">
                <div class="text-xs font-bold text-[var(--text)] mb-3 flex items-center justify-between">
                    <span>Live DM Simulation</span>
                    <span class="text-[10px] text-emerald-500 font-semibold">● Ready</span>
                </div>
                <!-- Phone Mock Frame -->
                <div class="flex-1 rounded-[2rem] border-4 border-slate-800 bg-[var(--surface-2)] p-4 shadow-2xl flex flex-col justify-between overflow-hidden">
                    <!-- Phone Chat Header -->
                    <div class="border-b border-[var(--border)] pb-2 flex items-center gap-2">
                        <div class="h-6 w-6 rounded-full bg-violet-600 text-white flex items-center justify-center text-[10px] font-bold">
                            AS
                        </div>
                        <span class="text-xs font-bold text-[var(--text)]">@aanya.designs</span>
                    </div>

                    <!-- Chat Bubbles -->
                    <div class="space-y-3 py-4 text-xs">
                        <div class="flex justify-start">
                            <div class="rounded-xl bg-[var(--surface)] border border-[var(--border)] p-2 text-[var(--text)] text-[11px]">
                                GUIDE
                            </div>
                        </div>
                        <div class="flex justify-end">
                            <div class="rounded-xl bg-[var(--brand)] p-2.5 text-white text-[11px] shadow-sm">
                                Hey Priya! ✨ Thanks for asking for our Festive Bridal Lookbook. Tap below to download the PDF:
                                <div class="mt-2 rounded bg-white/20 p-1.5 text-center font-bold">
                                    📄 Download Lookbook
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Phone Input -->
                    <div class="rounded-full border border-[var(--border)] bg-[var(--surface)] px-3 py-1.5 text-[10px] text-[var(--text-muted)] flex items-center justify-between">
                        <span>Message...</span>
                        <Send class="h-3 w-3 text-[var(--brand)]" />
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
