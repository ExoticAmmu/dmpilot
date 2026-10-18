<script setup lang="ts">
import { ref, computed } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import {
    Search,
    Download,
    UserPlus,
    Filter,
    Tag,
    Clock,
    MoreVertical,
    Check,
    MessageSquare,
    Play,
    X,
    UserCheck,
    Bot,
    ChevronLeft,
    ChevronRight,
    Pin,
    Building,
    Phone,
    Mail,
    SlidersHorizontal,
    TrendingUp,
    ShieldCheck,
    DollarSign,
    Zap,
    Trash2
} from '@lucide/vue';

interface Contact {
    id: string;
    name: string;
    handle: string;
    avatar: string;
    verified?: boolean;
    followers: string;
    title: string;
    windowRemaining: string;
    windowPercentage: number;
    windowStatus: 'active' | 'expiring' | 'expired';
    tags: string[];
    assigneeName?: string;
    assigneeInitials?: string;
    budget: string;
    city: string;
    email: string;
    phone: string;
    lastActivity: string;
}

const contacts: Contact[] = [
    {
        id: 'cnt-1',
        name: 'Priya Patel',
        handle: '@priya.creatives',
        avatar: 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=256&q=80',
        verified: true,
        followers: '24.5K',
        title: 'Design Studio Founder',
        windowRemaining: '21h left',
        windowPercentage: 88,
        windowStatus: 'active',
        tags: ['Lead', 'Mentorship'],
        assigneeName: 'Aanya Sharma',
        assigneeInitials: 'AS',
        budget: '₹25K - ₹50K',
        city: 'Mumbai',
        email: 'priya@creativestudio.in',
        phone: '+91 98201 44892',
        lastActivity: '4m ago'
    },
    {
        id: 'cnt-2',
        name: 'Marcus Vance',
        handle: '@marcus_v',
        avatar: 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=256&q=80',
        verified: false,
        followers: '52.1K',
        title: 'Agency Director',
        windowRemaining: '14h left',
        windowPercentage: 60,
        windowStatus: 'active',
        tags: ['VIP', 'Customer'],
        assigneeName: 'Aanya Sharma',
        assigneeInitials: 'AS',
        budget: '$1,200',
        city: 'London',
        email: 'marcus@londonmedia.co.uk',
        phone: '+44 20 7946 0912',
        lastActivity: '18m ago'
    },
    {
        id: 'cnt-3',
        name: 'Sneha Rao',
        handle: '@sneha_artistry',
        avatar: 'https://images.unsplash.com/photo-1517841905240-472988babdf9?auto=format&fit=crop&w=256&q=80',
        verified: false,
        followers: '18.9K',
        title: 'Independent Illustrator',
        windowRemaining: '1h 45m left',
        windowPercentage: 12,
        windowStatus: 'expiring',
        tags: ['Support', 'Lead'],
        budget: '₹10,000',
        city: 'Bengaluru',
        email: 'sneha.rao.art@gmail.com',
        phone: '+91 94481 00293',
        lastActivity: '42m ago'
    },
    {
        id: 'cnt-4',
        name: 'Liam Chen',
        handle: '@chen_media',
        avatar: 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=256&q=80',
        verified: false,
        followers: '31.4K',
        title: 'Video Strategist',
        windowRemaining: 'Expired',
        windowPercentage: 0,
        windowStatus: 'expired',
        tags: ['Customer', 'Giveaway'],
        assigneeName: 'Rahul K.',
        assigneeInitials: 'RK',
        budget: '$450',
        city: 'Singapore',
        email: 'liam@chenmedia.sg',
        phone: '+65 6789 0123',
        lastActivity: '2h ago'
    },
    {
        id: 'cnt-5',
        name: 'Kabir Mehta',
        handle: '@kabirfilms',
        avatar: 'https://images.unsplash.com/photo-1492562080023-ab3db95bfbce?auto=format&fit=crop&w=256&q=80',
        verified: false,
        followers: '45.8K',
        title: 'Commercial Filmmaker',
        windowRemaining: '8h left',
        windowPercentage: 35,
        windowStatus: 'active',
        tags: ['Lead'],
        assigneeName: 'Rahul K.',
        assigneeInitials: 'RK',
        budget: '₹75,000',
        city: 'Delhi',
        email: 'kabir@mehtafilms.in',
        phone: '+91 98110 33491',
        lastActivity: '6h ago'
    },
    {
        id: 'cnt-6',
        name: 'Zara Siddiqui',
        handle: '@zara.style',
        avatar: 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&w=256&q=80',
        verified: false,
        followers: '89.2K',
        title: 'Fashion Creator',
        windowRemaining: 'Expired',
        windowPercentage: 0,
        windowStatus: 'expired',
        tags: ['VIP', 'Influencer'],
        assigneeName: 'Aanya Sharma',
        assigneeInitials: 'AS',
        budget: '$2,500',
        city: 'Dubai',
        email: 'zara@stylepress.ae',
        phone: '+971 50 123 4567',
        lastActivity: '1d ago'
    }
];

const selectedContact = ref<Contact>(contacts[0]);
const drawerOpen = ref(true);
const activeTab = ref<'all' | 'leads' | 'vip' | 'followup'>('all');
const searchQuery = ref('');
const selectedIds = ref<string[]>(['cnt-1', 'cnt-2', 'cnt-3']);

const filteredContacts = computed(() => {
    return contacts.filter(contact => {
        if (activeTab.value === 'leads' && !contact.tags.includes('Lead')) return false;
        if (activeTab.value === 'vip' && !contact.tags.includes('VIP')) return false;
        if (activeTab.value === 'followup' && contact.windowStatus !== 'expiring') return false;

        if (searchQuery.value) {
            const q = searchQuery.value.toLowerCase();
            return (
                contact.name.toLowerCase().includes(q) ||
                contact.handle.toLowerCase().includes(q) ||
                contact.city.toLowerCase().includes(q) ||
                contact.email.toLowerCase().includes(q)
            );
        }
        return true;
    });
});

function toggleSelect(id: string) {
    const idx = selectedIds.value.indexOf(id);
    if (idx >= 0) {
        selectedIds.value.splice(idx, 1);
    } else {
        selectedIds.value.push(id);
    }
}

function selectAll() {
    if (selectedIds.value.length === contacts.length) {
        selectedIds.value = [];
    } else {
        selectedIds.value = contacts.map(c => c.id);
    }
}

function openContact(c: Contact) {
    selectedContact.value = c;
    drawerOpen.value = true;
}
</script>

<template>
    <AppLayout>
        <Head title="Contacts CRM • ReplyFlow" />

        <div class="flex flex-col gap-6 max-w-[1600px] w-full mx-auto">
            <!-- Meta 24-Hour Policy Rule Banner -->
            <div class="p-3.5 rounded-xl border border-emerald-500/20 bg-emerald-500/5 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
                <div class="flex items-center gap-2.5">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse shrink-0"></span>
                    <span class="text-[var(--text)]">
                        <strong>Meta 24-Hour Messaging Policy:</strong> Standard messages can only be sent to contacts who engaged within the last 24h.
                        <span class="text-emerald-600 dark:text-emerald-400 font-bold ml-1">418 eligible conversations</span>
                    </span>
                </div>
                <div class="flex items-center gap-2 text-[var(--text-muted)] text-[11px] shrink-0">
                    <span>Last synced: Just now</span>
                    <button class="text-[var(--brand)] font-bold hover:underline cursor-pointer">Refresh</button>
                </div>
            </div>

            <!-- Top CRM Header -->
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                <div class="flex flex-col gap-1">
                    <div class="flex items-center gap-2">
                        <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-[var(--text)]">Contacts</h1>
                        <span class="px-2.5 py-0.5 rounded-full bg-[var(--brand)]/10 text-[var(--brand)] font-bold text-xs">
                            1,420 total
                        </span>
                    </div>
                    <p class="text-xs text-[var(--text-muted)]">
                        Automated lead scoring, 24h Meta conversation windows, and custom CRM attributes.
                    </p>
                </div>

                <!-- Action Group -->
                <div class="flex items-center gap-2.5">
                    <button
                        type="button"
                        class="flex items-center gap-1.5 px-3.5 py-2 rounded-lg border border-[var(--border)] bg-[var(--surface-2)] hover:bg-[var(--surface)] text-[var(--text)] text-xs font-semibold transition-all shadow-xs cursor-pointer"
                    >
                        <Download class="h-3.5 w-3.5 text-[var(--text-muted)]" />
                        <span>Export CSV</span>
                    </button>
                    <button
                        type="button"
                        class="flex items-center gap-1.5 px-4 py-2 rounded-lg bg-[var(--brand)] hover:opacity-90 text-white text-xs font-bold shadow-xs transition-all active:scale-95 cursor-pointer"
                    >
                        <UserPlus class="h-3.5 w-3.5" />
                        <span>Add Contact</span>
                    </button>
                </div>
            </div>

            <!-- Segmented View Filter Tabs -->
            <div class="flex items-center gap-1 border-b border-[var(--border)] pb-2 overflow-x-auto text-xs">
                <button
                    @click="activeTab = 'all'"
                    class="px-3 py-1.5 rounded-lg font-semibold transition-colors cursor-pointer"
                    :class="activeTab === 'all' ? 'bg-[var(--brand)] text-white shadow-xs' : 'text-[var(--text-muted)] hover:text-[var(--text)] hover:bg-[var(--surface-2)]'"
                >
                    All Contacts (1,420)
                </button>
                <button
                    @click="activeTab = 'leads'"
                    class="px-3 py-1.5 rounded-lg font-semibold transition-colors cursor-pointer flex items-center gap-1.5"
                    :class="activeTab === 'leads' ? 'bg-[var(--brand)] text-white shadow-xs' : 'text-[var(--text-muted)] hover:text-[var(--text)] hover:bg-[var(--surface-2)]'"
                >
                    <span>Leads This Week</span>
                    <span class="px-1.5 py-0.2 rounded-full text-[10px]" :class="activeTab === 'leads' ? 'bg-white/20 text-white' : 'bg-[var(--surface-2)] text-[var(--text-muted)]'">142</span>
                </button>
                <button
                    @click="activeTab = 'vip'"
                    class="px-3 py-1.5 rounded-lg font-semibold transition-colors cursor-pointer flex items-center gap-1.5"
                    :class="activeTab === 'vip' ? 'bg-[var(--brand)] text-white shadow-xs' : 'text-[var(--text-muted)] hover:text-[var(--text)] hover:bg-[var(--surface-2)]'"
                >
                    <span>VIP Customers</span>
                    <span class="px-1.5 py-0.2 rounded-full text-[10px]" :class="activeTab === 'vip' ? 'bg-white/20 text-white' : 'bg-[var(--surface-2)] text-[var(--text-muted)]'">58</span>
                </button>
                <button
                    @click="activeTab = 'followup'"
                    class="px-3 py-1.5 rounded-lg font-semibold transition-colors cursor-pointer flex items-center gap-1.5"
                    :class="activeTab === 'followup' ? 'bg-[var(--brand)] text-white shadow-xs' : 'text-[var(--text-muted)] hover:text-[var(--text)] hover:bg-[var(--surface-2)]'"
                >
                    <span>Needs Follow-up</span>
                    <span class="px-1.5 py-0.2 rounded-full text-[10px]" :class="activeTab === 'followup' ? 'bg-white/20 text-white' : 'bg-amber-500/10 text-amber-600'">23</span>
                </button>
            </div>

            <!-- Metrics Strip (4 KPIs) -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="p-4 rounded-xl border border-[var(--border)] bg-[var(--surface)] shadow-xs flex flex-col gap-1">
                    <span class="text-[11px] font-bold text-[var(--text-muted)] uppercase tracking-wider">Active 24h Window</span>
                    <div class="flex items-baseline justify-between mt-1">
                        <span class="text-2xl font-extrabold text-[var(--text)]">418</span>
                        <span class="text-xs font-bold text-emerald-600 dark:text-emerald-400 bg-emerald-500/10 px-1.5 py-0.5 rounded">+12%</span>
                    </div>
                    <span class="text-[11px] text-[var(--text-muted)]">Eligible for instant automation</span>
                </div>

                <div class="p-4 rounded-xl border border-[var(--border)] bg-[var(--surface)] shadow-xs flex flex-col gap-1">
                    <span class="text-[11px] font-bold text-[var(--text-muted)] uppercase tracking-wider">Leads Identified</span>
                    <div class="flex items-baseline justify-between mt-1">
                        <span class="text-2xl font-extrabold text-[var(--text)]">632</span>
                        <span class="text-xs font-bold text-[var(--brand)] bg-[var(--brand)]/10 px-1.5 py-0.5 rounded">44.5%</span>
                    </div>
                    <span class="text-[11px] text-[var(--text-muted)]">Qualified via DM question flows</span>
                </div>

                <div class="p-4 rounded-xl border border-[var(--border)] bg-[var(--surface)] shadow-xs flex flex-col gap-1">
                    <span class="text-[11px] font-bold text-[var(--text-muted)] uppercase tracking-wider">Pipeline Value</span>
                    <div class="flex items-baseline justify-between mt-1">
                        <span class="text-2xl font-extrabold text-[var(--text)]">₹4.2M</span>
                        <span class="text-xs font-bold text-emerald-600 dark:text-emerald-400 bg-emerald-500/10 px-1.5 py-0.5 rounded">High Intent</span>
                    </div>
                    <span class="text-[11px] text-[var(--text-muted)]">Sum of custom budget attributes</span>
                </div>

                <div class="p-4 rounded-xl border border-[var(--border)] bg-[var(--surface)] shadow-xs flex flex-col gap-1">
                    <span class="text-[11px] font-bold text-[var(--text-muted)] uppercase tracking-wider">Avg Response Speed</span>
                    <div class="flex items-baseline justify-between mt-1">
                        <span class="text-2xl font-extrabold text-[var(--text)]">2.4m</span>
                        <span class="text-xs font-bold text-blue-600 dark:text-blue-400 bg-blue-500/10 px-1.5 py-0.5 rounded">Bot + Human</span>
                    </div>
                    <span class="text-[11px] text-[var(--text-muted)]">Across 18,920 interactions</span>
                </div>
            </div>

            <!-- Filter Toolbar & Bulk Action Bar -->
            <div class="flex flex-col gap-3">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <!-- Search Input -->
                    <div class="relative flex-1 max-w-md">
                        <Search class="absolute left-3 top-2.5 h-3.5 w-3.5 text-[var(--text-muted)]" />
                        <input
                            v-model="searchQuery"
                            type="text"
                            placeholder="Search by name, @handle, city, or email..."
                            class="w-full rounded-lg border border-[var(--border)] bg-[var(--surface)] py-2 pl-9 pr-3 text-xs text-[var(--text)] placeholder-[var(--text-muted)] focus:outline-none focus:border-[var(--brand)]"
                        />
                    </div>

                    <!-- Dropdowns -->
                    <div class="flex items-center gap-2 text-xs">
                        <div class="px-3 py-2 rounded-lg border border-[var(--border)] bg-[var(--surface)] text-[var(--text)] flex items-center gap-1.5 cursor-pointer">
                            <Tag class="h-3.5 w-3.5 text-[var(--text-muted)]" />
                            <span>Tags: All</span>
                        </div>
                        <div class="px-3 py-2 rounded-lg border border-[var(--border)] bg-[var(--surface)] text-[var(--text)] flex items-center gap-1.5 cursor-pointer">
                            <Clock class="h-3.5 w-3.5 text-[var(--text-muted)]" />
                            <span>Window: 24h</span>
                        </div>
                    </div>
                </div>

                <!-- Bulk Toolbar when selected -->
                <div v-if="selectedIds.length > 0" class="p-2.5 rounded-xl border border-[var(--brand)]/30 bg-[var(--brand)]/5 flex flex-wrap items-center justify-between gap-2 text-xs">
                    <div class="flex items-center gap-3">
                        <span class="font-bold text-[var(--text)]">{{ selectedIds.length }} contacts selected</span>
                        <button @click="selectAll" class="text-[var(--brand)] hover:underline font-semibold cursor-pointer">
                            {{ selectedIds.length === contacts.length ? 'Deselect all' : 'Select all 1,420' }}
                        </button>
                    </div>

                    <div class="flex items-center gap-2">
                        <button class="px-2.5 py-1 rounded bg-[var(--surface)] border border-[var(--border)] text-[var(--text)] font-semibold hover:bg-[var(--surface-2)] cursor-pointer">
                            Add Tag
                        </button>
                        <button class="px-2.5 py-1 rounded bg-[var(--surface)] border border-[var(--border)] text-[var(--text)] font-semibold hover:bg-[var(--surface-2)] cursor-pointer">
                            Assign Agent
                        </button>
                        <button class="px-2.5 py-1 rounded bg-[var(--surface)] border border-[var(--border)] text-[var(--text)] font-semibold hover:bg-[var(--surface-2)] cursor-pointer">
                            Trigger Flow
                        </button>
                        <button class="p-1 rounded bg-[var(--surface)] border border-[var(--border)] text-rose-600 hover:bg-rose-50 cursor-pointer" title="Delete">
                            <Trash2 class="h-3.5 w-3.5" />
                        </button>
                    </div>
                </div>
            </div>

            <!-- Main Split Workspace: Table (8 cols) + Detail Drawer (4 cols) -->
            <div class="grid grid-cols-1 xl:grid-cols-12 gap-6 items-start">
                <!-- Contacts Table -->
                <div
                    class="flex flex-col bg-[var(--surface)] border border-[var(--border)] rounded-xl shadow-xs overflow-hidden"
                    :class="drawerOpen ? 'xl:col-span-8' : 'xl:col-span-12'"
                >
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse text-xs">
                            <thead>
                                <tr class="border-b border-[var(--border)] bg-[var(--surface-2)] text-[var(--text-muted)] font-bold uppercase tracking-wider text-[10px]">
                                    <th class="py-3 px-3.5 w-10">
                                        <input
                                            type="checkbox"
                                            :checked="selectedIds.length === contacts.length"
                                            @change="selectAll"
                                            class="rounded text-[var(--brand)] focus:ring-[var(--brand)] accent-[var(--brand)] cursor-pointer"
                                        />
                                    </th>
                                    <th class="py-3 px-3.5">Contact & Handle</th>
                                    <th class="py-3 px-3.5">24h Meta Window</th>
                                    <th class="py-3 px-3.5">Tags</th>
                                    <th class="py-3 px-3.5">Assignee</th>
                                    <th class="py-3 px-3.5">Budget & City</th>
                                    <th class="py-3 px-3.5">Activity</th>
                                    <th class="py-3 px-3.5 text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[var(--border)] text-[var(--text)]">
                                <tr
                                    v-for="contact in filteredContacts"
                                    :key="contact.id"
                                    @click="openContact(contact)"
                                    class="transition-colors cursor-pointer group"
                                    :class="selectedContact.id === contact.id ? 'bg-[var(--brand)]/5' : 'hover:bg-[var(--surface-2)]'"
                                >
                                    <td class="py-3 px-3.5" @click.stop>
                                        <input
                                            type="checkbox"
                                            :checked="selectedIds.includes(contact.id)"
                                            @change="toggleSelect(contact.id)"
                                            class="rounded text-[var(--brand)] focus:ring-[var(--brand)] accent-[var(--brand)] cursor-pointer"
                                        />
                                    </td>
                                    <td class="py-3 px-3.5">
                                        <div class="flex items-center gap-2.5">
                                            <div class="relative w-8 h-8 rounded-full overflow-hidden shrink-0 border border-[var(--border)]">
                                                <img :src="contact.avatar" :alt="contact.name" class="w-full h-full object-cover" />
                                            </div>
                                            <div class="flex flex-col min-w-0">
                                                <div class="flex items-center gap-1">
                                                    <span class="font-bold text-[var(--text)] truncate">{{ contact.name }}</span>
                                                    <span v-if="contact.verified" class="w-1.5 h-1.5 rounded-full bg-blue-500"></span>
                                                </div>
                                                <span class="text-[11px] text-[var(--text-muted)] font-mono truncate">{{ contact.handle }}</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-3 px-3.5">
                                        <span
                                            v-if="contact.windowStatus === 'active'"
                                            class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 font-bold text-[10px]"
                                        >
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                                            {{ contact.windowRemaining }}
                                        </span>
                                        <span
                                            v-else-if="contact.windowStatus === 'expiring'"
                                            class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-amber-500/10 text-amber-600 font-bold text-[10px]"
                                        >
                                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                                            {{ contact.windowRemaining }}
                                        </span>
                                        <span
                                            v-else
                                            class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-[var(--surface-2)] text-[var(--text-muted)] font-bold text-[10px]"
                                        >
                                            Expired
                                        </span>
                                    </td>
                                    <td class="py-3 px-3.5">
                                        <div class="flex flex-wrap gap-1">
                                            <span
                                                v-for="t in contact.tags"
                                                :key="t"
                                                class="px-1.5 py-0.5 rounded text-[10px] font-bold"
                                                :class="t === 'Lead' ? 'bg-[var(--brand)]/10 text-[var(--brand)]' : 'bg-[var(--surface-2)] text-[var(--text-muted)] border border-[var(--border)]'"
                                            >
                                                {{ t }}
                                            </span>
                                        </div>
                                    </td>
                                    <td class="py-3 px-3.5">
                                        <span v-if="contact.assigneeName" class="font-medium text-[var(--text)]">
                                            {{ contact.assigneeName }}
                                        </span>
                                        <span v-else class="text-[var(--text-muted)] italic text-[11px]">Unassigned</span>
                                    </td>
                                    <td class="py-3 px-3.5">
                                        <div class="flex flex-col">
                                            <span class="font-bold text-emerald-600 dark:text-emerald-400">{{ contact.budget }}</span>
                                            <span class="text-[10px] text-[var(--text-muted)]">{{ contact.city }}</span>
                                        </div>
                                    </td>
                                    <td class="py-3 px-3.5 text-[var(--text-muted)] text-[11px] whitespace-nowrap">
                                        {{ contact.lastActivity }}
                                    </td>
                                    <td class="py-3 px-3.5 text-right whitespace-nowrap" @click.stop>
                                        <div class="flex items-center justify-end gap-1">
                                            <Link
                                                href="/app/inbox"
                                                class="p-1.5 rounded-lg bg-[var(--brand)]/10 text-[var(--brand)] hover:bg-[var(--brand)] hover:text-white transition-colors"
                                                title="Open Chat in Inbox"
                                            >
                                                <MessageSquare class="h-3.5 w-3.5" />
                                            </Link>
                                            <button class="p-1.5 rounded-lg hover:bg-[var(--surface-2)] text-[var(--text-muted)]">
                                                <MoreVertical class="h-3.5 w-3.5" />
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination Footer -->
                    <div class="p-3.5 border-t border-[var(--border)] flex items-center justify-between text-xs text-[var(--text-muted)]">
                        <span>Showing <strong>1 to {{ filteredContacts.length }}</strong> of <strong>1,420</strong> contacts</span>
                        <div class="flex items-center gap-1">
                            <button class="p-1 rounded hover:bg-[var(--surface-2)]" disabled>
                                <ChevronLeft class="h-4 w-4" />
                            </button>
                            <span class="px-2 py-0.5 rounded bg-[var(--brand)] text-white font-bold text-xs">1</span>
                            <span class="px-2 py-0.5 rounded hover:bg-[var(--surface-2)] cursor-pointer">2</span>
                            <span class="px-2 py-0.5 rounded hover:bg-[var(--surface-2)] cursor-pointer">3</span>
                            <button class="p-1 rounded hover:bg-[var(--surface-2)]">
                                <ChevronRight class="h-4 w-4" />
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Right Quick Dossier Drawer -->
                <aside
                    v-if="drawerOpen"
                    class="xl:col-span-4 flex flex-col bg-[var(--surface)] border border-[var(--border)] rounded-xl shadow-xs overflow-hidden"
                >
                    <!-- Header -->
                    <div class="p-4 border-b border-[var(--border)] bg-[var(--surface-2)] flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <span class="font-bold text-xs text-[var(--text)]">Contact Profile</span>
                            <span class="px-2 py-0.5 rounded-full bg-[var(--brand)]/10 text-[var(--brand)] font-bold text-[10px]">
                                Live Lead
                            </span>
                        </div>
                        <div class="flex items-center gap-1">
                            <button @click="drawerOpen = false" class="p-1 rounded hover:bg-[var(--surface)] text-[var(--text-muted)] cursor-pointer">
                                <X class="h-4 w-4" />
                            </button>
                        </div>
                    </div>

                    <div class="p-5 flex flex-col gap-5 text-xs">
                        <!-- Avatar & Basic Info -->
                        <div class="flex items-start gap-3.5">
                            <img :src="selectedContact.avatar" :alt="selectedContact.name" class="w-14 h-14 rounded-2xl object-cover border border-[var(--border)] shrink-0 shadow-xs" />
                            <div class="flex flex-col min-w-0">
                                <div class="flex items-center gap-1.5">
                                    <h3 class="text-base font-bold text-[var(--text)] truncate">{{ selectedContact.name }}</h3>
                                    <span v-if="selectedContact.verified" class="w-2 h-2 rounded-full bg-blue-500"></span>
                                </div>
                                <span class="font-mono text-[var(--brand)] text-xs font-semibold">{{ selectedContact.handle }}</span>
                                <span class="text-[11px] text-[var(--text-muted)] mt-0.5">{{ selectedContact.followers }} followers • {{ selectedContact.title }}</span>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="grid grid-cols-2 gap-2">
                            <Link
                                href="/app/inbox"
                                class="flex items-center justify-center gap-1.5 py-2 rounded-lg bg-[var(--brand)] hover:opacity-90 text-white font-bold text-xs shadow-xs transition-all"
                            >
                                <MessageSquare class="h-3.5 w-3.5" />
                                <span>Open in Inbox</span>
                            </Link>
                            <button
                                type="button"
                                class="flex items-center justify-center gap-1.5 py-2 rounded-lg border border-[var(--border)] bg-[var(--surface-2)] hover:bg-[var(--surface)] text-[var(--text)] font-semibold text-xs cursor-pointer"
                            >
                                <Play class="h-3.5 w-3.5 text-[var(--text-muted)]" />
                                <span>Enroll in Flow</span>
                            </button>
                        </div>

                        <!-- 24-Hour Policy Window Card -->
                        <div class="p-3.5 rounded-xl border border-emerald-500/20 bg-emerald-500/5 flex flex-col gap-1.5">
                            <div class="flex items-center justify-between text-xs">
                                <span class="text-emerald-600 dark:text-emerald-400 font-bold flex items-center gap-1.5">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                                    Meta 24h Window Active
                                </span>
                                <span class="font-bold text-emerald-600 dark:text-emerald-400">{{ selectedContact.windowRemaining }}</span>
                            </div>
                            <div class="w-full h-1.5 bg-emerald-500/20 rounded-full overflow-hidden mt-1">
                                <div class="h-full bg-emerald-500 rounded-full" :style="{ width: `${selectedContact.windowPercentage}%` }"></div>
                            </div>
                            <span class="text-[10px] text-[var(--text-muted)] mt-0.5">
                                Eligible for instant automated responses and follow-ups.
                            </span>
                        </div>

                        <!-- Custom CRM Attributes -->
                        <div class="flex flex-col gap-2">
                            <div class="flex items-center justify-between text-[11px] font-bold uppercase tracking-wider text-[var(--text-muted)]">
                                <span>CRM Attributes</span>
                                <span class="text-[var(--brand)] cursor-pointer">Edit</span>
                            </div>
                            <div class="flex flex-col gap-2 p-3.5 rounded-xl border border-[var(--border)] bg-[var(--surface-2)] text-xs">
                                <div class="flex items-center justify-between">
                                    <span class="text-[var(--text-muted)]">Email</span>
                                    <span class="font-mono text-[var(--text)] font-medium">{{ selectedContact.email }}</span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="text-[var(--text-muted)]">Phone</span>
                                    <span class="font-mono text-[var(--text)] font-medium">{{ selectedContact.phone }}</span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="text-[var(--text-muted)]">City</span>
                                    <span class="text-[var(--text)] font-medium">{{ selectedContact.city }}</span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="text-[var(--text-muted)]">Budget</span>
                                    <span class="font-bold text-emerald-600 dark:text-emerald-400 bg-emerald-500/10 px-1.5 py-0.5 rounded">
                                        {{ selectedContact.budget }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Live Activity Timeline -->
                        <div class="flex flex-col gap-2">
                            <span class="text-[11px] font-bold uppercase tracking-wider text-[var(--text-muted)]">Live Activity</span>
                            <div class="relative pl-4 space-y-3 before:absolute before:left-1.5 before:top-1.5 before:bottom-1.5 before:w-0.5 before:bg-[var(--border)] text-xs">
                                <div class="relative flex flex-col">
                                    <span class="absolute -left-4 top-1 w-2 h-2 rounded-full bg-[var(--brand)]"></span>
                                    <span class="font-bold text-[var(--text)]">Replied in DM</span>
                                    <span class="text-[10px] text-[var(--text-muted)]">Requested 1:1 strategy pricing</span>
                                </div>
                                <div class="relative flex flex-col">
                                    <span class="absolute -left-4 top-1 w-2 h-2 rounded-full bg-emerald-500"></span>
                                    <span class="font-bold text-[var(--text)]">Commented 'GUIDE' on Reel #104</span>
                                    <span class="text-[10px] text-[var(--text-muted)]">Flow 'Comment GUIDE' triggered</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </AppLayout>
</template>
