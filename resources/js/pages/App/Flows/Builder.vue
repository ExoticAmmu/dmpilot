<script setup lang="ts">
import { ref } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import {
    ArrowLeft,
    CheckCircle2,
    Smartphone,
    History,
    Zap,
    Search,
    MessageSquare,
    Radio,
    Sparkles,
    Link2,
    Film,
    Layers,
    Sliders,
    HelpCircle,
    GitBranch,
    Clock,
    Split,
    Tag,
    Headphones,
    Webhook,
    MoreHorizontal,
    ThumbsUp,
    Send,
    Mail,
    Award,
    Check,
    Info,
    Minus,
    Plus,
    Wand2,
    X,
    Trash2,
    ExternalLink
} from '@lucide/vue';

const flowTitle = ref('Comment GUIDE → Public Reply & DM Lead Capture');
const zoomLevel = ref(100);
const selectedNodeId = ref('node-1');
const showSimulator = ref(true);
const isLive = ref(true);
const autosavedText = ref('Saved 4s ago');

// Keyword list for configuration drawer
const keywords = ref(['GUIDE', 'guide', 'Guide', 'send guide', 'playbook']);
const newKeyword = ref('');

function addKeyword() {
    if (newKeyword.value.trim() && !keywords.value.includes(newKeyword.value.trim())) {
        keywords.value.push(newKeyword.value.trim());
        newKeyword.value = '';
    }
}

function removeKeyword(index: number) {
    keywords.value.splice(index, 1);
}

// Canvas Panning state
const canvasX = ref(0);
const canvasY = ref(0);
const isPanning = ref(false);
const startPan = ref({ x: 0, y: 0 });

function onMouseDown(e: MouseEvent) {
    if ((e.target as HTMLElement).closest('.canvas-node') || (e.target as HTMLElement).closest('button')) {
        return;
    }
    isPanning.value = true;
    startPan.value = { x: e.clientX - canvasX.value, y: e.clientY - canvasY.value };
}

function onMouseMove(e: MouseEvent) {
    if (!isPanning.value) return;
    canvasX.value = e.clientX - startPan.value.x;
    canvasY.value = e.clientY - startPan.value.y;
}

function onMouseUp() {
    isPanning.value = false;
}

function resetZoom() {
    zoomLevel.value = 100;
    canvasX.value = 0;
    canvasY.value = 0;
}
</script>

<template>
    <AppLayout :no-padding="true">
        <Head title="Visual Flow Builder • ReplyFlow" />

        <div class="flex flex-col w-full h-[calc(100vh-4rem)] overflow-hidden bg-[var(--surface)] relative select-none">
            <!-- Builder Sub-Header / Control Strip -->
            <header class="w-full h-14 bg-[var(--surface)] border-b border-[var(--border)] px-4 flex items-center justify-between z-30 shrink-0 shadow-xs">
                <!-- Left: Navigation & Flow Identity -->
                <div class="flex items-center gap-3 min-w-0">
                    <Link
                        href="/app/flows"
                        class="p-2 rounded-lg text-[var(--text-muted)] hover:bg-[var(--surface-2)] hover:text-[var(--text)] transition-colors flex items-center justify-center"
                    >
                        <ArrowLeft class="h-4 w-4" />
                    </Link>
                    <div class="flex items-center gap-2 min-w-0">
                        <div class="flex items-center gap-1.5 group cursor-pointer px-2 py-1 rounded-lg hover:bg-[var(--surface-2)] transition-colors">
                            <input
                                v-model="flowTitle"
                                class="bg-transparent text-sm sm:text-base text-[var(--text)] font-bold focus:outline-none focus:bg-[var(--surface-2)] px-1.5 py-0.5 rounded cursor-pointer w-64 lg:w-96 truncate"
                                type="text"
                            />
                        </div>
                        <div class="flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 font-semibold text-xs border border-emerald-500/20">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                            <span>Live</span>
                        </div>
                    </div>
                </div>

                <!-- Center: Autosave & Sandbox Testing -->
                <div class="hidden md:flex items-center gap-4">
                    <div class="flex items-center gap-1.5 text-xs text-[var(--text-muted)]">
                        <CheckCircle2 class="h-3.5 w-3.5 text-emerald-500" />
                        <span>{{ autosavedText }}</span>
                    </div>
                    <button
                        type="button"
                        @click="showSimulator = !showSimulator"
                        class="flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-[var(--border)] bg-[var(--surface-2)] hover:bg-[var(--surface)] text-[var(--text)] text-xs font-semibold transition-all shadow-xs cursor-pointer"
                    >
                        <Smartphone class="h-3.5 w-3.5 text-[var(--brand)]" />
                        <span>{{ showSimulator ? 'Hide DM Sandbox' : 'Test in DM Sandbox' }}</span>
                    </button>
                </div>

                <!-- Right: Version History & Publish CTA -->
                <div class="flex items-center gap-2">
                    <button
                        type="button"
                        class="flex items-center gap-1 px-3 py-1.5 rounded-lg border border-[var(--border)] bg-[var(--surface-2)] hover:bg-[var(--surface)] text-[var(--text)] text-xs font-semibold transition-colors cursor-pointer"
                    >
                        <History class="h-3.5 w-3.5 text-[var(--text-muted)]" />
                        <span>v1.4</span>
                    </button>
                    <button
                        type="button"
                        class="flex items-center gap-1.5 px-4 py-1.5 rounded-lg bg-[var(--brand)] hover:opacity-90 text-white text-xs font-bold shadow-xs transition-all active:scale-95 cursor-pointer"
                    >
                        <Zap class="h-3.5 w-3.5 fill-current" />
                        <span>Validate & Publish</span>
                    </button>
                </div>
            </header>

            <!-- Flow Studio Tri-Pane Body -->
            <div class="flex-1 flex relative overflow-hidden">
                <!-- Left Pane: Component Node Palette -->
                <aside class="w-72 bg-[var(--surface)] border-r border-[var(--border)] flex flex-col z-20 shrink-0 shadow-xs transition-all duration-300">
                    <!-- Search Input -->
                    <div class="p-3 border-b border-[var(--border)]">
                        <div class="flex items-center gap-2 px-3 py-1.5 rounded-lg bg-[var(--surface-2)] border border-[var(--border)] text-[var(--text-muted)] text-xs">
                            <Search class="h-3.5 w-3.5 text-[var(--text-muted)] shrink-0" />
                            <input
                                class="bg-transparent text-xs text-[var(--text)] placeholder-[var(--text-muted)] focus:outline-none w-full"
                                placeholder="Search nodes..."
                                type="text"
                            />
                        </div>
                    </div>

                    <!-- Scrollable Node List -->
                    <div class="flex-1 overflow-y-auto p-3.5 flex flex-col gap-5 text-xs">
                        <!-- Group 1: Triggers -->
                        <div class="flex flex-col gap-2">
                            <div class="flex items-center justify-between text-[11px] text-[var(--text-muted)] font-bold uppercase tracking-wider">
                                <span>Triggers</span>
                                <span>4</span>
                            </div>
                            <div class="flex flex-col gap-1.5">
                                <div class="flex items-center gap-3 p-2.5 rounded-lg bg-[var(--brand)]/10 border border-[var(--brand)]/20 text-[var(--brand)] cursor-grab active:cursor-grabbing transition-all shadow-2xs">
                                    <div class="w-7 h-7 rounded-md bg-[var(--brand)] flex items-center justify-center text-white shrink-0">
                                        <MessageSquare class="h-3.5 w-3.5" />
                                    </div>
                                    <div class="flex flex-col min-w-0">
                                        <span class="font-bold text-[var(--text)] truncate">Post / Reel Comment</span>
                                        <span class="text-[10px] text-[var(--text-muted)] truncate">Auto-reply & send DM</span>
                                    </div>
                                </div>
                                <div class="flex items-center gap-3 p-2.5 rounded-lg bg-[var(--surface-2)] hover:bg-[var(--surface)] border border-[var(--border)] text-[var(--text)] cursor-grab active:cursor-grabbing transition-colors">
                                    <div class="w-7 h-7 rounded-md bg-[var(--surface)] flex items-center justify-center text-[var(--text-muted)] shrink-0">
                                        <Radio class="h-3.5 w-3.5" />
                                    </div>
                                    <div class="flex flex-col min-w-0">
                                        <span class="font-medium truncate">DM Keyword</span>
                                        <span class="text-[10px] text-[var(--text-muted)] truncate">Inbound DM phrase</span>
                                    </div>
                                </div>
                                <div class="flex items-center gap-3 p-2.5 rounded-lg bg-[var(--surface-2)] hover:bg-[var(--surface)] border border-[var(--border)] text-[var(--text)] cursor-grab active:cursor-grabbing transition-colors">
                                    <div class="w-7 h-7 rounded-md bg-[var(--surface)] flex items-center justify-center text-[var(--text-muted)] shrink-0">
                                        <Sparkles class="h-3.5 w-3.5" />
                                    </div>
                                    <div class="flex flex-col min-w-0">
                                        <span class="font-medium truncate">Story Mention / Reply</span>
                                        <span class="text-[10px] text-[var(--text-muted)] truncate">React to story tags</span>
                                    </div>
                                </div>
                                <div class="flex items-center gap-3 p-2.5 rounded-lg bg-[var(--surface-2)] hover:bg-[var(--surface)] border border-[var(--border)] text-[var(--text)] cursor-grab active:cursor-grabbing transition-colors">
                                    <div class="w-7 h-7 rounded-md bg-[var(--surface)] flex items-center justify-center text-[var(--text-muted)] shrink-0">
                                        <Link2 class="h-3.5 w-3.5" />
                                    </div>
                                    <div class="flex flex-col min-w-0">
                                        <span class="font-medium truncate">ig.me Referral Link</span>
                                        <span class="text-[10px] text-[var(--text-muted)] truncate">Direct chat deep-links</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Group 2: Messages -->
                        <div class="flex flex-col gap-2">
                            <div class="flex items-center justify-between text-[11px] text-[var(--text-muted)] font-bold uppercase tracking-wider">
                                <span>Messages</span>
                                <span>4</span>
                            </div>
                            <div class="grid grid-cols-1 gap-1.5">
                                <div class="flex items-center gap-3 p-2 rounded-lg bg-[var(--surface-2)] hover:bg-[var(--surface)] border border-[var(--border)] text-[var(--text)] cursor-grab">
                                    <div class="w-6 h-6 rounded bg-[var(--brand)]/10 flex items-center justify-center text-[var(--brand)] shrink-0">
                                        <Send class="h-3 w-3" />
                                    </div>
                                    <span class="font-medium">Send DM Text</span>
                                </div>
                                <div class="flex items-center gap-3 p-2 rounded-lg bg-[var(--surface-2)] hover:bg-[var(--surface)] border border-[var(--border)] text-[var(--text)] cursor-grab">
                                    <div class="w-6 h-6 rounded bg-[var(--brand)]/10 flex items-center justify-center text-[var(--brand)] shrink-0">
                                        <Film class="h-3 w-3" />
                                    </div>
                                    <span class="font-medium">Image / Reel Video</span>
                                </div>
                                <div class="flex items-center gap-3 p-2 rounded-lg bg-[var(--surface-2)] hover:bg-[var(--surface)] border border-[var(--border)] text-[var(--text)] cursor-grab">
                                    <div class="w-6 h-6 rounded bg-[var(--brand)]/10 flex items-center justify-center text-[var(--brand)] shrink-0">
                                        <Layers class="h-3 w-3" />
                                    </div>
                                    <span class="font-medium">Product Carousel</span>
                                </div>
                                <div class="flex items-center gap-3 p-2 rounded-lg bg-[var(--surface-2)] hover:bg-[var(--surface)] border border-[var(--border)] text-[var(--text)] cursor-grab">
                                    <div class="w-6 h-6 rounded bg-[var(--brand)]/10 flex items-center justify-center text-[var(--brand)] shrink-0">
                                        <Sliders class="h-3 w-3" />
                                    </div>
                                    <span class="font-medium">Quick Reply Options</span>
                                </div>
                            </div>
                        </div>

                        <!-- Group 3: Logic & Flow -->
                        <div class="flex flex-col gap-2">
                            <div class="flex items-center justify-between text-[11px] text-[var(--text-muted)] font-bold uppercase tracking-wider">
                                <span>Logic & Flow</span>
                                <span>4</span>
                            </div>
                            <div class="grid grid-cols-1 gap-1.5">
                                <div class="flex items-center gap-3 p-2 rounded-lg bg-[var(--surface-2)] hover:bg-[var(--surface)] border border-[var(--border)] text-[var(--text)] cursor-grab">
                                    <div class="w-6 h-6 rounded bg-blue-500/10 flex items-center justify-center text-blue-600 shrink-0">
                                        <HelpCircle class="h-3 w-3" />
                                    </div>
                                    <span class="font-medium">Ask Question (Lead Info)</span>
                                </div>
                                <div class="flex items-center gap-3 p-2 rounded-lg bg-[var(--surface-2)] hover:bg-[var(--surface)] border border-[var(--border)] text-[var(--text)] cursor-grab">
                                    <div class="w-6 h-6 rounded bg-blue-500/10 flex items-center justify-center text-blue-600 shrink-0">
                                        <GitBranch class="h-3 w-3" />
                                    </div>
                                    <span class="font-medium">Condition (If/Else)</span>
                                </div>
                                <div class="flex items-center gap-3 p-2 rounded-lg bg-[var(--surface-2)] hover:bg-[var(--surface)] border border-[var(--border)] text-[var(--text)] cursor-grab">
                                    <div class="w-6 h-6 rounded bg-blue-500/10 flex items-center justify-center text-blue-600 shrink-0">
                                        <Clock class="h-3 w-3" />
                                    </div>
                                    <span class="font-medium">Smart Delay</span>
                                </div>
                                <div class="flex items-center gap-3 p-2 rounded-lg bg-[var(--surface-2)] hover:bg-[var(--surface)] border border-[var(--border)] text-[var(--text)] cursor-grab">
                                    <div class="w-6 h-6 rounded bg-blue-500/10 flex items-center justify-center text-blue-600 shrink-0">
                                        <Split class="h-3 w-3" />
                                    </div>
                                    <span class="font-medium">A/B Traffic Split</span>
                                </div>
                            </div>
                        </div>

                        <!-- Group 4: CRM Actions -->
                        <div class="flex flex-col gap-2">
                            <div class="flex items-center justify-between text-[11px] text-[var(--text-muted)] font-bold uppercase tracking-wider">
                                <span>CRM & Integrations</span>
                                <span>3</span>
                            </div>
                            <div class="grid grid-cols-1 gap-1.5">
                                <div class="flex items-center gap-3 p-2 rounded-lg bg-[var(--surface-2)] hover:bg-[var(--surface)] border border-[var(--border)] text-[var(--text)] cursor-grab">
                                    <div class="w-6 h-6 rounded bg-[var(--coral)]/10 flex items-center justify-center text-[var(--coral)] shrink-0">
                                        <Tag class="h-3 w-3" />
                                    </div>
                                    <span class="font-medium">Add / Remove Tag</span>
                                </div>
                                <div class="flex items-center gap-3 p-2 rounded-lg bg-[var(--surface-2)] hover:bg-[var(--surface)] border border-[var(--border)] text-[var(--text)] cursor-grab">
                                    <div class="w-6 h-6 rounded bg-[var(--coral)]/10 flex items-center justify-center text-[var(--coral)] shrink-0">
                                        <Headphones class="h-3 w-3" />
                                    </div>
                                    <span class="font-medium">Live Agent Hand-off</span>
                                </div>
                                <div class="flex items-center gap-3 p-2 rounded-lg bg-[var(--surface-2)] hover:bg-[var(--surface)] border border-[var(--border)] text-[var(--text)] cursor-grab">
                                    <div class="w-6 h-6 rounded bg-[var(--coral)]/10 flex items-center justify-center text-[var(--coral)] shrink-0">
                                        <Webhook class="h-3 w-3" />
                                    </div>
                                    <span class="font-medium">Zapier / Webhook</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </aside>

                <!-- Center Canvas Workspace -->
                <main
                    id="canvas-workspace"
                    @mousedown="onMouseDown"
                    @mousemove="onMouseMove"
                    @mouseup="onMouseUp"
                    class="flex-1 relative bg-[var(--bg)] overflow-hidden select-none cursor-grab active:cursor-grabbing"
                >
                    <!-- SVG Dot Grid Pattern -->
                    <svg class="absolute inset-0 w-full h-full pointer-events-none opacity-30" xmlns="http://www.w3.org/2000/svg">
                        <defs>
                            <pattern id="dot-grid" width="24" height="24" patternUnits="userSpaceOnUse">
                                <circle cx="2" cy="2" r="1.5" fill="currentColor" class="text-[var(--text-muted)]" opacity="0.4"></circle>
                            </pattern>
                        </defs>
                        <rect width="100%" height="100%" fill="url(#dot-grid)"></rect>
                    </svg>

                    <!-- Connection Bezier SVGs Layer -->
                    <svg
                        class="absolute inset-0 w-full h-full pointer-events-none z-0"
                        style="overflow: visible;"
                        :style="{ transform: `translate(${canvasX}px, ${canvasY}px) scale(${zoomLevel / 100})`, transformOrigin: '0 0' }"
                    >
                        <!-- Wire 1: Node 1 to Node 2 -->
                        <path d="M 328 128 C 380 128, 400 128, 440 128" fill="none" stroke="#6d4aff" stroke-width="2.5" stroke-linecap="round"></path>
                        <circle cx="440" cy="128" r="4" fill="#6d4aff"></circle>

                        <!-- Wire 2: Node 2 to Node 3 -->
                        <path d="M 728 128 C 760 128, 770 200, 810 200" fill="none" stroke="#6d4aff" stroke-width="2.5" stroke-linecap="round"></path>
                        <circle cx="810" cy="200" r="4" fill="#6d4aff"></circle>

                        <!-- Wire 3: Node 3 Branch A to Node 4 -->
                        <path d="M 1098 180 C 1140 180, 1150 110, 1200 110" fill="none" stroke="#2563eb" stroke-dasharray="6 4" stroke-width="2.5" stroke-linecap="round"></path>
                        <circle cx="1200" cy="110" r="4" fill="#2563eb"></circle>

                        <!-- Wire 4: Node 3 Branch B to Node 5 -->
                        <path d="M 1098 240 C 1140 240, 1150 330, 1200 330" fill="none" stroke="#fc695c" stroke-width="2.5" stroke-linecap="round"></path>
                        <circle cx="1200" cy="330" r="4" fill="#fc695c"></circle>
                    </svg>

                    <!-- Canvas Interactive Node Layer -->
                    <div
                        class="relative w-full h-full z-10"
                        :style="{ transform: `translate(${canvasX}px, ${canvasY}px) scale(${zoomLevel / 100})`, transformOrigin: '0 0' }"
                    >
                        <!-- NODE 1: Trigger (Selected State) -->
                        <div
                            @click="selectedNodeId = 'node-1'"
                            class="canvas-node absolute left-10 top-16 w-72 rounded-xl bg-[var(--surface)] border border-[var(--border)] shadow-md transition-all cursor-pointer"
                            :class="selectedNodeId === 'node-1' ? 'ring-2 ring-[var(--brand)] shadow-lg' : 'hover:border-[var(--brand)]/50'"
                        >
                            <div class="h-2 w-full bg-[var(--brand)] rounded-t-xl"></div>
                            <div class="p-4 flex flex-col gap-2">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-2">
                                        <span class="w-6 h-6 rounded-md bg-[var(--brand)]/10 text-[var(--brand)] flex items-center justify-center">
                                            <MessageSquare class="h-3.5 w-3.5" />
                                        </span>
                                        <span class="text-xs font-bold text-[var(--text)]">Comment Trigger</span>
                                    </div>
                                    <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-[var(--brand)] text-white">Active</span>
                                </div>
                                <div class="p-2.5 rounded-lg bg-[var(--surface-2)] flex flex-col gap-1 text-xs">
                                    <div class="flex items-center gap-1.5 text-[var(--text)] font-semibold">
                                        <Film class="h-3.5 w-3.5 text-[var(--brand)]" />
                                        <span class="truncate">2025 Growth Secrets</span>
                                    </div>
                                    <div class="flex items-center gap-1.5 text-[var(--text-muted)] text-[11px]">
                                        <span>Keyword:</span>
                                        <span class="px-1.5 py-0.5 rounded bg-[var(--surface)] border border-[var(--border)] text-[var(--text)] font-bold">"GUIDE"</span>
                                    </div>
                                </div>
                                <div class="flex items-center justify-between pt-1 text-[11px] text-[var(--text-muted)]">
                                    <span>Meta Graph v20.0</span>
                                    <MoreHorizontal class="h-4 w-4 cursor-pointer hover:text-[var(--text)]" />
                                </div>
                            </div>
                            <!-- Output Port -->
                            <div class="absolute -right-3 top-1/2 -translate-y-1/2 w-6 h-6 rounded-full bg-[var(--surface)] border border-[var(--border)] shadow-sm flex items-center justify-center">
                                <div class="w-3 h-3 rounded-full bg-[var(--brand)]"></div>
                            </div>
                        </div>

                        <!-- NODE 2: Public Comment Reply -->
                        <div
                            @click="selectedNodeId = 'node-2'"
                            class="canvas-node absolute left-[440px] top-16 w-72 rounded-xl bg-[var(--surface)] border border-[var(--border)] shadow-sm hover:shadow-md transition-all cursor-pointer"
                            :class="selectedNodeId === 'node-2' ? 'ring-2 ring-emerald-500' : ''"
                        >
                            <div class="h-2 w-full bg-emerald-600 rounded-t-xl"></div>
                            <!-- Input Port -->
                            <div class="absolute -left-3 top-1/2 -translate-y-1/2 w-6 h-6 rounded-full bg-[var(--surface)] border border-[var(--border)] shadow-sm flex items-center justify-center">
                                <div class="w-3 h-3 rounded-full bg-emerald-600"></div>
                            </div>
                            <div class="p-4 flex flex-col gap-2">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-2">
                                        <span class="w-6 h-6 rounded-md bg-emerald-500/10 text-emerald-600 flex items-center justify-center">
                                            <Send class="h-3.5 w-3.5" />
                                        </span>
                                        <span class="text-xs font-bold text-[var(--text)]">Public Comment Reply</span>
                                    </div>
                                    <span class="text-[10px] text-[var(--text-muted)] font-medium">3 variants</span>
                                </div>
                                <div class="p-2.5 rounded-lg bg-[var(--surface-2)] flex flex-col gap-1 text-xs">
                                    <span class="text-[10px] text-[var(--text-muted)] uppercase font-semibold">Random Rotation</span>
                                    <p class="text-[var(--text)] italic line-clamp-2">"Sent to your DMs! Check inbox 📩"</p>
                                </div>
                                <div class="flex items-center justify-between pt-1 text-[11px]">
                                    <div class="flex items-center gap-1 text-emerald-600 dark:text-emerald-400 font-medium">
                                        <ThumbsUp class="h-3.5 w-3.5" />
                                        <span>Auto-like enabled</span>
                                    </div>
                                    <Sliders class="h-3.5 w-3.5 text-[var(--text-muted)] cursor-pointer hover:text-[var(--text)]" />
                                </div>
                            </div>
                            <!-- Output Port -->
                            <div class="absolute -right-3 top-1/2 -translate-y-1/2 w-6 h-6 rounded-full bg-[var(--surface)] border border-[var(--border)] shadow-sm flex items-center justify-center">
                                <div class="w-3 h-3 rounded-full bg-emerald-600"></div>
                            </div>
                        </div>

                        <!-- NODE 3: Send DM with Quick Replies -->
                        <div
                            @click="selectedNodeId = 'node-3'"
                            class="canvas-node absolute left-[810px] top-28 w-72 rounded-xl bg-[var(--surface)] border border-[var(--border)] shadow-sm hover:shadow-md transition-all cursor-pointer"
                            :class="selectedNodeId === 'node-3' ? 'ring-2 ring-[var(--brand)]' : ''"
                        >
                            <div class="h-2 w-full bg-[var(--brand)] rounded-t-xl"></div>
                            <!-- Input Port -->
                            <div class="absolute -left-3 top-1/2 -translate-y-1/2 w-6 h-6 rounded-full bg-[var(--surface)] border border-[var(--border)] shadow-sm flex items-center justify-center">
                                <div class="w-3 h-3 rounded-full bg-[var(--brand)]"></div>
                            </div>
                            <div class="p-4 flex flex-col gap-2.5">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-2">
                                        <span class="w-6 h-6 rounded-md bg-[var(--brand)]/10 text-[var(--brand)] flex items-center justify-center">
                                            <Send class="h-3.5 w-3.5" />
                                        </span>
                                        <span class="text-xs font-bold text-[var(--text)]">Send Instagram DM</span>
                                    </div>
                                    <span class="px-1.5 py-0.5 rounded bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 font-bold text-[10px]">24h Safe</span>
                                </div>
                                <div class="p-2.5 rounded-lg bg-[var(--surface-2)] text-[var(--text)] text-xs">
                                    Hey <span class="bg-[var(--brand)]/10 text-[var(--brand)] px-1 py-0.5 rounded font-mono text-[10px] font-bold" v-text="'{{first_name}}'"></span>! Are you looking to scale your personal brand or agency?
                                </div>
                                <!-- Quick Reply Branches -->
                                <div class="flex flex-col gap-1.5 pt-1">
                                    <div class="relative flex items-center justify-between px-3 py-1.5 rounded-lg bg-[var(--surface-2)] text-[var(--text)] text-xs font-medium border border-[var(--border)]">
                                        <span>1. Personal Brand</span>
                                        <div class="absolute -right-3 top-1/2 -translate-y-1/2 w-4 h-4 rounded-full bg-[var(--surface)] border border-[var(--border)] flex items-center justify-center">
                                            <div class="w-2 h-2 rounded-full bg-blue-600"></div>
                                        </div>
                                    </div>
                                    <div class="relative flex items-center justify-between px-3 py-1.5 rounded-lg bg-[var(--surface-2)] text-[var(--text)] text-xs font-medium border border-[var(--border)]">
                                        <span>2. Agency / Client Work</span>
                                        <div class="absolute -right-3 top-1/2 -translate-y-1/2 w-4 h-4 rounded-full bg-[var(--surface)] border border-[var(--border)] flex items-center justify-center">
                                            <div class="w-2 h-2 rounded-full bg-[var(--coral)]"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- NODE 4: Ask Question (Branch A) -->
                        <div
                            @click="selectedNodeId = 'node-4'"
                            class="canvas-node absolute left-[1200px] top-10 w-72 rounded-xl bg-[var(--surface)] border border-[var(--border)] shadow-sm hover:shadow-md transition-all cursor-pointer"
                            :class="selectedNodeId === 'node-4' ? 'ring-2 ring-blue-500' : ''"
                        >
                            <div class="h-2 w-full bg-blue-600 rounded-t-xl"></div>
                            <!-- Input Port -->
                            <div class="absolute -left-3 top-1/2 -translate-y-1/2 w-6 h-6 rounded-full bg-[var(--surface)] border border-[var(--border)] shadow-sm flex items-center justify-center">
                                <div class="w-3 h-3 rounded-full bg-blue-600"></div>
                            </div>
                            <div class="p-4 flex flex-col gap-2">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-2">
                                        <span class="w-6 h-6 rounded-md bg-blue-500/10 text-blue-600 flex items-center justify-center">
                                            <Mail class="h-3.5 w-3.5" />
                                        </span>
                                        <span class="text-xs font-bold text-[var(--text)]">Ask: Email Capture</span>
                                    </div>
                                    <span class="text-[10px] px-1.5 py-0.5 rounded bg-blue-500/10 text-blue-600 font-bold">Validated</span>
                                </div>
                                <div class="p-2.5 rounded-lg bg-[var(--surface-2)] flex flex-col gap-1 text-xs">
                                    <div class="flex items-center justify-between text-[11px]">
                                        <span class="text-[var(--text-muted)]">Store attribute:</span>
                                        <span class="font-mono text-[10px] bg-[var(--surface)] px-1 py-0.5 rounded border border-[var(--border)]" v-text="'{{contact.email}}'"></span>
                                    </div>
                                    <span class="text-[10px] text-[var(--text-muted)]">Auto-retry on invalid regex (1x)</span>
                                </div>
                                <div class="flex items-center justify-between text-[var(--text-muted)] text-[11px] pt-1">
                                    <span>Next: Sync to Kit / ActiveCamp</span>
                                    <Sliders class="h-3.5 w-3.5" />
                                </div>
                            </div>
                            <!-- Output Port -->
                            <div class="absolute -right-3 top-1/2 -translate-y-1/2 w-6 h-6 rounded-full bg-[var(--surface)] border border-[var(--border)] shadow-sm flex items-center justify-center">
                                <div class="w-3 h-3 rounded-full bg-blue-600"></div>
                            </div>
                        </div>

                        <!-- NODE 5: Add Tag & Resource (Branch B) -->
                        <div
                            @click="selectedNodeId = 'node-5'"
                            class="canvas-node absolute left-[1200px] top-64 w-72 rounded-xl bg-[var(--surface)] border border-[var(--border)] shadow-sm hover:shadow-md transition-all cursor-pointer"
                            :class="selectedNodeId === 'node-5' ? 'ring-2 ring-[var(--coral)]' : ''"
                        >
                            <div class="h-2 w-full bg-[var(--coral)] rounded-t-xl"></div>
                            <!-- Input Port -->
                            <div class="absolute -left-3 top-1/2 -translate-y-1/2 w-6 h-6 rounded-full bg-[var(--surface)] border border-[var(--border)] shadow-sm flex items-center justify-center">
                                <div class="w-3 h-3 rounded-full bg-[var(--coral)]"></div>
                            </div>
                            <div class="p-4 flex flex-col gap-2">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-2">
                                        <span class="w-6 h-6 rounded-md bg-[var(--coral)]/10 text-[var(--coral)] flex items-center justify-center">
                                            <Award class="h-3.5 w-3.5" />
                                        </span>
                                        <span class="text-xs font-bold text-[var(--text)]">Add Tag & Resource</span>
                                    </div>
                                    <span class="px-2 py-0.5 rounded-full bg-[var(--coral)]/10 text-[var(--coral)] text-[10px] font-bold">CRM</span>
                                </div>
                                <div class="p-2.5 rounded-lg bg-[var(--surface-2)] flex flex-col gap-1.5 text-xs">
                                    <div class="flex items-center gap-1.5">
                                        <Tag class="h-3.5 w-3.5 text-[var(--coral)]" />
                                        <span class="font-bold text-[var(--text)]">"Lead - High Intent"</span>
                                    </div>
                                    <div class="flex items-center gap-1.5 text-xs text-[var(--brand)] truncate">
                                        <ExternalLink class="h-3.5 w-3.5" />
                                        <span class="truncate">replyflow.com/guide/pdf</span>
                                    </div>
                                </div>
                                <div class="flex items-center justify-between text-[var(--text-muted)] text-[11px] pt-1">
                                    <span>Execution: Instant</span>
                                    <Check class="h-3.5 w-3.5 text-emerald-500" />
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Bottom-Left Validation Pill & Zoom Controls -->
                    <div class="absolute left-6 bottom-6 z-30 flex items-center gap-4">
                        <!-- Validation Info Pill -->
                        <div class="flex items-center gap-2.5 px-3.5 py-2 rounded-xl bg-[var(--surface)] border border-[var(--border)] shadow-md text-xs">
                            <div class="w-2.5 h-2.5 rounded-full bg-emerald-500"></div>
                            <span class="font-bold text-[var(--text)]">0 errors</span>
                            <span class="text-[var(--border)]">/</span>
                            <span class="text-[var(--text-muted)] flex items-center gap-1">
                                <Info class="h-3.5 w-3.5 text-[var(--brand)]" />
                                1 recommendation: Add fallback
                            </span>
                        </div>

                        <!-- Zoom & View Tools -->
                        <div class="flex items-center rounded-xl bg-[var(--surface)] border border-[var(--border)] shadow-md p-1">
                            <button
                                type="button"
                                @click="zoomLevel = Math.max(50, zoomLevel - 10)"
                                class="w-8 h-8 rounded-lg flex items-center justify-center text-[var(--text-muted)] hover:bg-[var(--surface-2)] hover:text-[var(--text)] transition-colors cursor-pointer"
                                title="Zoom Out"
                            >
                                <Minus class="h-4 w-4" />
                            </button>
                            <span class="px-2 text-xs font-bold text-[var(--text)] select-none">{{ zoomLevel }}%</span>
                            <button
                                type="button"
                                @click="zoomLevel = Math.min(150, zoomLevel + 10)"
                                class="w-8 h-8 rounded-lg flex items-center justify-center text-[var(--text-muted)] hover:bg-[var(--surface-2)] hover:text-[var(--text)] transition-colors cursor-pointer"
                                title="Zoom In"
                            >
                                <Plus class="h-4 w-4" />
                            </button>
                            <div class="w-px h-5 bg-[var(--border)] mx-1"></div>
                            <button
                                type="button"
                                @click="resetZoom"
                                class="px-2.5 h-8 rounded-lg flex items-center gap-1 text-[var(--text-muted)] hover:bg-[var(--surface-2)] hover:text-[var(--text)] transition-colors text-xs font-semibold cursor-pointer"
                                title="Auto-layout Nodes"
                            >
                                <Wand2 class="h-3.5 w-3.5" />
                                <span>Reset / Center</span>
                            </button>
                        </div>
                    </div>

                    <!-- Mini-map Overlay (Bottom-Right Canvas) -->
                    <div class="absolute right-6 bottom-6 z-20 hidden xl:flex flex-col w-44 h-28 rounded-xl bg-[var(--surface)] border border-[var(--border)] shadow-md p-2 overflow-hidden pointer-events-none opacity-85">
                        <span class="text-[10px] text-[var(--text-muted)] font-bold uppercase tracking-wider mb-1">Canvas Map</span>
                        <div class="relative w-full flex-1 bg-[var(--surface-2)] rounded-lg overflow-hidden">
                            <div class="absolute top-2 left-2 w-7 h-4 rounded bg-[var(--brand)]/70"></div>
                            <div class="absolute top-2 left-11 w-7 h-4 rounded bg-emerald-500/70"></div>
                            <div class="absolute top-5 left-20 w-7 h-5 rounded bg-[var(--brand)]/70"></div>
                            <div class="absolute top-1 left-28 w-7 h-4 rounded bg-blue-500/70"></div>
                            <div class="absolute top-7 left-28 w-7 h-4 rounded bg-[var(--coral)]/70"></div>
                            <div class="absolute inset-0.5 rounded border border-[var(--brand)]/40 bg-[var(--brand)]/5"></div>
                        </div>
                    </div>
                </main>

                <!-- Right Configuration Drawer (Comment Trigger) -->
                <aside
                    v-if="showSimulator"
                    class="w-96 bg-[var(--surface)] border-l border-[var(--border)] flex flex-col z-20 shrink-0 shadow-xs overflow-y-auto"
                >
                    <!-- Drawer Header -->
                    <div class="p-4 border-b border-[var(--border)] flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <div class="w-8 h-8 rounded-lg bg-[var(--brand)]/10 text-[var(--brand)] flex items-center justify-center">
                                <MessageSquare class="h-4 w-4" />
                            </div>
                            <div class="flex flex-col">
                                <span class="text-xs font-bold text-[var(--text)]">Comment Trigger</span>
                                <span class="text-[10px] text-[var(--text-muted)]">Configuration Panel</span>
                            </div>
                        </div>
                        <button
                            type="button"
                            @click="showSimulator = false"
                            class="p-1 rounded-lg text-[var(--text-muted)] hover:text-[var(--text)] hover:bg-[var(--surface-2)] transition-colors cursor-pointer"
                        >
                            <X class="h-4 w-4" />
                        </button>
                    </div>

                    <div class="p-4 flex flex-col gap-5 text-xs">
                        <!-- Setting: Target Post Selection -->
                        <div class="flex flex-col gap-2">
                            <label class="font-bold text-[var(--text)] flex items-center justify-between">
                                <span>Target Instagram Post</span>
                                <span class="text-[var(--brand)] text-[11px] cursor-pointer hover:underline">Change Post</span>
                            </label>
                            <div class="p-2.5 rounded-xl bg-[var(--surface-2)] border border-[var(--border)] flex items-center gap-3">
                                <img
                                    class="w-14 h-16 rounded-lg object-cover shrink-0"
                                    src="https://images.unsplash.com/photo-1618005182384-a83a8bd57fbe?auto=format&fit=crop&w=200&q=80"
                                    alt="Reel cover"
                                />
                                <div class="flex flex-col min-w-0">
                                    <span class="font-bold text-[var(--text)] truncate">2025 Growth Secrets</span>
                                    <span class="text-[11px] text-[var(--text-muted)]">Reel • Published 2d ago</span>
                                    <div class="flex items-center gap-2 mt-1 text-[11px]">
                                        <span class="font-bold text-[var(--text)]">32.4K views</span>
                                        <span class="text-[var(--border)]">•</span>
                                        <span class="font-bold text-[var(--text)]">1,890 comments</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Setting: Trigger Matching Condition -->
                        <div class="flex flex-col gap-2">
                            <span class="font-bold text-[var(--text)]">Trigger Condition</span>
                            <div class="flex flex-col gap-2">
                                <label class="flex items-start gap-2.5 p-2.5 rounded-xl bg-[var(--surface-2)] border border-[var(--brand)]/30 cursor-pointer">
                                    <input checked class="mt-0.5 accent-[var(--brand)] h-4 w-4" name="trigger_cond" type="radio" />
                                    <div class="flex flex-col">
                                        <span class="font-bold text-[var(--text)]">Comments matching specific keywords</span>
                                        <span class="text-[11px] text-[var(--text-muted)]">Only triggers when matched comment text is entered</span>
                                    </div>
                                </label>
                                <label class="flex items-start gap-2.5 p-2.5 rounded-xl bg-[var(--surface-2)] border border-[var(--border)] cursor-pointer">
                                    <input class="mt-0.5 accent-[var(--brand)] h-4 w-4" name="trigger_cond" type="radio" />
                                    <div class="flex flex-col">
                                        <span class="font-bold text-[var(--text)]">Any comment</span>
                                        <span class="text-[11px] text-[var(--text-muted)]">Sends DM on every single comment received</span>
                                    </div>
                                </label>
                            </div>
                        </div>

                        <!-- Setting: Keyword Tags -->
                        <div class="flex flex-col gap-2">
                            <div class="flex items-center justify-between">
                                <label class="font-bold text-[var(--text)]">Active Keywords</label>
                                <span class="text-[10px] text-[var(--text-muted)]">Case-insensitive</span>
                            </div>
                            <div class="p-2.5 rounded-xl bg-[var(--surface-2)] border border-[var(--border)] flex flex-wrap gap-1.5 items-center">
                                <span
                                    v-for="(kw, idx) in keywords"
                                    :key="kw"
                                    class="px-2 py-0.5 rounded-full bg-[var(--brand)]/15 text-[var(--brand)] font-bold text-[11px] flex items-center gap-1"
                                >
                                    {{ kw }}
                                    <X @click="removeKeyword(idx)" class="h-3 w-3 hover:text-rose-500 cursor-pointer" />
                                </span>
                                <input
                                    v-model="newKeyword"
                                    @keydown.enter.prevent="addKeyword"
                                    class="bg-transparent text-[11px] text-[var(--text)] placeholder-[var(--text-muted)] focus:outline-none px-1 py-0.5 w-24"
                                    placeholder="+ Add keyword..."
                                    type="text"
                                />
                            </div>
                        </div>

                        <!-- Setting: Public Reply Variants (Anti-Spam) -->
                        <div class="flex flex-col gap-2">
                            <div class="flex items-center justify-between">
                                <label class="font-bold text-[var(--text)]">Public Comment Responses</label>
                                <span class="text-emerald-600 dark:text-emerald-400 font-bold text-[10px]">Anti-Spam Safe</span>
                            </div>
                            <span class="text-[11px] text-[var(--text-muted)]">ReplyFlow alternates these replies publicly under comments to maximize reach.</span>
                            <div class="flex flex-col gap-2">
                                <div class="flex items-center gap-2 p-2 rounded-lg bg-[var(--surface-2)] border border-[var(--border)]">
                                    <span class="w-4 h-4 rounded-full bg-[var(--surface)] text-[var(--text-muted)] flex items-center justify-center text-[10px] font-bold">1</span>
                                    <input class="bg-transparent text-xs text-[var(--text)] w-full focus:outline-none" type="text" value="Sent to your DMs! Check inbox 📩" />
                                </div>
                                <div class="flex items-center gap-2 p-2 rounded-lg bg-[var(--surface-2)] border border-[var(--border)]">
                                    <span class="w-4 h-4 rounded-full bg-[var(--surface)] text-[var(--text-muted)] flex items-center justify-center text-[10px] font-bold">2</span>
                                    <input class="bg-transparent text-xs text-[var(--text)] w-full focus:outline-none" type="text" value="Just sent you the full access link via DM! ✨" />
                                </div>
                                <div class="flex items-center gap-2 p-2 rounded-lg bg-[var(--surface-2)] border border-[var(--border)]">
                                    <span class="w-4 h-4 rounded-full bg-[var(--surface)] text-[var(--text-muted)] flex items-center justify-center text-[10px] font-bold">3</span>
                                    <input class="bg-transparent text-xs text-[var(--text)] w-full focus:outline-none" type="text" value="Sent it over! Let me know what you think 🙌" />
                                </div>
                            </div>
                        </div>

                        <!-- Instagram Direct Mobile Sandbox Simulator Preview -->
                        <div class="mt-2 p-3.5 rounded-2xl bg-[var(--surface-2)] border border-[var(--border)] flex flex-col gap-2.5">
                            <span class="text-[10px] text-[var(--text-muted)] font-bold uppercase tracking-wider">Instagram Direct Preview</span>
                            <!-- Mock Phone Screen Preview -->
                            <div class="w-full bg-[var(--surface)] border border-[var(--border)] rounded-xl p-3 flex flex-col gap-2.5 shadow-xs">
                                <div class="flex items-center gap-2">
                                    <div class="w-5 h-5 rounded-full bg-gradient-to-tr from-amber-500 via-rose-500 to-[var(--brand)] p-0.5">
                                        <div class="w-full h-full bg-[var(--surface)] rounded-full"></div>
                                    </div>
                                    <span class="text-xs font-bold text-[var(--text)]">@aanya.designs</span>
                                </div>
                                <!-- Inbound user comment trigger simulated -->
                                <div class="self-start max-w-[85%] px-3 py-1.5 rounded-2xl rounded-tl-xs bg-[var(--surface-2)] text-[var(--text)] text-xs border border-[var(--border)]">
                                    GUIDE please!!
                                </div>
                                <!-- Outbound Bot Response -->
                                <div class="self-end max-w-[85%] px-3 py-1.5 rounded-2xl rounded-tr-xs bg-[var(--brand)] text-white text-xs shadow-xs">
                                    Hey Aanya! Are you looking to scale your personal brand or agency?
                                </div>
                                <!-- Outbound Quick Replies mockup -->
                                <div class="flex flex-wrap gap-1 justify-end pt-1">
                                    <span class="px-2.5 py-1 rounded-full bg-[var(--surface-2)] text-[var(--brand)] border border-[var(--brand)]/30 text-[10px] font-bold">Personal Brand</span>
                                    <span class="px-2.5 py-1 rounded-full bg-[var(--surface-2)] text-[var(--brand)] border border-[var(--brand)]/30 text-[10px] font-bold">Agency Work</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Action Footer -->
                    <div class="p-3.5 bg-[var(--surface)] border-t border-[var(--border)] flex items-center justify-between shrink-0 shadow-xs mt-auto">
                        <button class="text-rose-600 text-xs font-bold hover:underline flex items-center gap-1 cursor-pointer" type="button">
                            <Trash2 class="h-3.5 w-3.5" />
                            <span>Delete Node</span>
                        </button>
                        <button class="px-4 py-1.5 rounded-lg bg-[var(--brand)] hover:opacity-90 text-white text-xs font-bold transition-all cursor-pointer" type="button">
                            Apply Changes
                        </button>
                    </div>
                </aside>
            </div>
        </div>
    </AppLayout>
</template>
