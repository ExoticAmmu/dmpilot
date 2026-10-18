<script setup lang="ts">
import { ref, computed } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import {
    LayoutGrid,
    Inbox,
    Workflow,
    Users,
    Radio,
    TrendingUp,
    BarChart3,
    Shield,
    CreditCard,
    Settings,
    ChevronsUpDown,
    ChevronDown,
    Check,
    BadgeCheck,
    Search,
    Bell,
    HelpCircle,
    Menu,
    X,
    LogOut,
    Sparkles,
} from '@lucide/vue';
import { Toaster } from '@/components/ui/sonner';
import type { BreadcrumbItem } from '@/types';

type Props = {
    breadcrumbs?: BreadcrumbItem[];
    noPadding?: boolean;
};

withDefaults(defineProps<Props>(), {
    breadcrumbs: () => [],
    noPadding: false,
});

const page = usePage();
const mobileNavOpen = ref(false);
const accountDropdownOpen = ref(false);
const userMenuOpen = ref(false);
const notificationsOpen = ref(false);

const user = computed(() => (page.props.auth as any)?.user);
const userName = computed(() => user.value?.name || 'Aanya Sharma');
const userEmail = computed(() => user.value?.email || 'aanya@studioperfect.in');
const userAvatar = computed(
    () =>
        user.value?.avatar ||
        'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=256&q=80',
);

const workspaceName = computed(() => (page.props as any)?.workspace?.name || 'Studio Aanya');
const workspaceInitials = computed(() => {
    const parts = workspaceName.value.split(' ');
    if (parts.length > 1 && parts[0] && parts[1]) {
        return (parts[0][0] + parts[1][0]).toUpperCase();
    }
    return workspaceName.value.slice(0, 2).toUpperCase();
});

// Mock Instagram Accounts for Account Switcher
const instagramAccounts = ref([
    { id: 1, handle: '@aanya.designs', followers: '48.2K', status: 'connected' },
    { id: 2, handle: '@aanyastudio.official', followers: '12.4K', status: 'connected' },
    { id: 3, handle: '@festive_drops_in', followers: '8.9K', status: 'rate_limited' },
]);

const selectedAccount = ref(instagramAccounts.value[0]);

const navItems = [
    {
        title: 'Dashboard',
        href: '/app/dashboard',
        icon: LayoutGrid,
        isActive: (url: string) => url === '/app/dashboard',
    },
    {
        title: 'Inbox',
        href: '/app/inbox',
        icon: Inbox,
        badge: '4',
        isActive: (url: string) => url.startsWith('/app/inbox'),
    },
    {
        title: 'Flows',
        href: '/app/flows',
        icon: Workflow,
        isActive: (url: string) => url.startsWith('/app/flows'),
    },
    {
        title: 'Contacts CRM',
        href: '/app/contacts',
        icon: Users,
        isActive: (url: string) => url.startsWith('/app/contacts'),
    },
    {
        title: 'Broadcasts',
        href: '/app/broadcasts',
        icon: Radio,
        isActive: (url: string) => url.startsWith('/app/broadcasts'),
    },
    {
        title: 'Growth Tools',
        href: '/app/growth',
        icon: TrendingUp,
        isActive: (url: string) => url.startsWith('/app/growth'),
    },
    {
        title: 'Analytics',
        href: '/app/analytics',
        icon: BarChart3,
        isActive: (url: string) => url.startsWith('/app/analytics'),
    },
    {
        title: 'Team',
        href: '/app/team',
        icon: Shield,
        isActive: (url: string) => url.startsWith('/app/team'),
    },
    {
        title: 'Billing',
        href: '/app/billing',
        icon: CreditCard,
        isActive: (url: string) => url.startsWith('/app/billing'),
    },
    {
        title: 'Settings',
        href: '/settings/profile',
        icon: Settings,
        isActive: (url: string) => url.startsWith('/settings'),
    },
];

const mockNotifications = [
    { id: 1, title: 'Comment spike detected', desc: 'Reel #4 received 142 comments in 10 mins', time: '5m ago', unread: true },
    { id: 2, title: 'Flow triggered', desc: 'Guide delivery sent to @rahul_v', time: '18m ago', unread: true },
    { id: 3, title: 'Quota alert', desc: 'Monthly message usage reached 42%', time: '2h ago', unread: false },
];
</script>

<template>
    <div class="min-h-screen bg-[var(--bg)] text-[#1a1b21] antialiased">
        <!-- Mobile Sidebar Backdrop -->
        <div
            v-if="mobileNavOpen"
            class="fixed inset-0 bg-black/40 z-40 lg:hidden transition-opacity"
            @click="mobileNavOpen = false"
        />

        <!-- SIDEBAR (Fixed Left w-72, exact ReplyFlow stitch design) -->
        <aside
            class="fixed left-0 top-0 h-full w-72 bg-white z-50 flex flex-col justify-between shadow-[0_1px_8px_rgba(0,0,0,0.04)] border-r border-[#e8e7ef] overflow-y-auto transition-transform duration-200"
            :class="mobileNavOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
        >
            <div class="flex flex-col">
                <!-- Top Brand Header -->
                <div class="h-16 px-6 flex items-center justify-between border-b border-[#ededf4]">
                    <Link href="/app/dashboard" class="flex items-center gap-2.5">
                        <div class="w-8 h-8 rounded-lg bg-gradient-to-tr from-[#6d4aff] to-[#fc695c] flex items-center justify-center text-white shadow-xs">
                            <Sparkles class="h-4 w-4" />
                        </div>
                        <span class="font-bold text-base text-[#1a1b21] tracking-tight">ReplyFlow</span>
                    </Link>
                    <div class="flex items-center gap-2">
                        <span class="px-2 py-0.5 rounded-full bg-[#e5deff] text-[#1b0063] font-bold text-[11px]">v2.4</span>
                        <button
                            type="button"
                            class="lg:hidden p-1 rounded-md text-[#6b6f7a] hover:bg-[#f3f3fa]"
                            @click="mobileNavOpen = false"
                        >
                            <X class="h-4 w-4" />
                        </button>
                    </div>
                </div>

                <!-- Workspace & Connected Instagram Account Cards -->
                <div class="p-4 flex flex-col gap-2.5">
                    <!-- Workspace Card -->
                    <div class="flex items-center justify-between p-2 rounded-lg bg-[#f3f3fa] hover:bg-[#ededf4] transition-colors cursor-pointer">
                        <div class="flex items-center gap-2.5 min-w-0">
                            <div class="w-7 h-7 rounded-lg bg-[#5427e6] flex items-center justify-center text-white font-bold text-xs shrink-0 shadow-2xs">
                                {{ workspaceInitials }}
                            </div>
                            <div class="flex flex-col min-w-0">
                                <span class="font-bold text-xs text-[#1a1b21] truncate">{{ workspaceName }}</span>
                                <span class="text-[10px] text-[#6b6f7a]">Workspace</span>
                            </div>
                        </div>
                        <div class="flex items-center gap-1.5 shrink-0">
                            <span class="px-1.5 py-0.5 rounded-full bg-[#6d4aff] text-white font-bold text-[10px]">PRO</span>
                            <ChevronsUpDown class="h-3.5 w-3.5 text-[#797588]" />
                        </div>
                    </div>

                    <!-- Connected Instagram Account Dropdown Card -->
                    <div class="relative">
                        <div class="p-2.5 rounded-lg bg-white border border-[#e8e7ef] flex flex-col gap-1 shadow-2xs">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-1.5 min-w-0">
                                    <span class="w-2 h-2 rounded-full bg-[#15803d] shrink-0"></span>
                                    <span class="font-bold text-xs text-[#1a1b21] truncate">{{ selectedAccount.handle }}</span>
                                </div>
                                <span class="text-[11px] text-[#6b6f7a] font-medium shrink-0">{{ selectedAccount.followers }}</span>
                            </div>
                            <button
                                type="button"
                                @click="accountDropdownOpen = !accountDropdownOpen"
                                class="flex items-center justify-between pt-1 border-t border-[#ededf4] text-[#797588] hover:text-[#1a1b21] transition-colors text-[11px] text-left w-full cursor-pointer"
                            >
                                <span>Switch account</span>
                                <ChevronDown class="h-3 w-3" />
                            </button>
                        </div>

                        <!-- Dropdown Menu -->
                        <div
                            v-if="accountDropdownOpen"
                            class="absolute left-0 right-0 top-full mt-1.5 rounded-xl border border-[#e8e7ef] bg-white p-1.5 shadow-lg z-50 text-xs"
                        >
                            <div
                                v-for="acc in instagramAccounts"
                                :key="acc.id"
                                @click="selectedAccount = acc; accountDropdownOpen = false"
                                class="flex items-center justify-between p-2 rounded-lg cursor-pointer hover:bg-[#f3f3fa] transition-colors"
                            >
                                <div class="flex items-center gap-2 truncate">
                                    <span
                                        class="w-2 h-2 rounded-full shrink-0"
                                        :class="acc.status === 'connected' ? 'bg-[#15803d]' : 'bg-amber-500'"
                                    />
                                    <span class="font-medium truncate" :class="acc.id === selectedAccount.id ? 'font-bold text-[#5427e6]' : 'text-[#1a1b21]'">
                                        {{ acc.handle }}
                                    </span>
                                </div>
                                <div class="flex items-center gap-1 shrink-0">
                                    <span class="text-[10px] text-[#6b6f7a]">{{ acc.followers }}</span>
                                    <Check v-if="acc.id === selectedAccount.id" class="h-3.5 w-3.5 text-[#5427e6]" />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Primary Navigation Links -->
                <nav class="flex flex-col px-4 gap-1">
                    <Link
                        v-for="item in navItems"
                        :key="item.title"
                        :href="item.href"
                        @click="mobileNavOpen = false"
                        class="flex items-center justify-between px-3.5 py-2.5 rounded-lg text-xs transition-all"
                        :class="[
                            item.isActive(page.url)
                                ? 'bg-[#6d4aff] text-white font-bold shadow-xs'
                                : 'text-[#484556] hover:bg-[#e8e7ef] hover:text-[#1a1b21] font-medium'
                        ]"
                    >
                        <div class="flex items-center gap-3">
                            <component :is="item.icon" class="h-4 w-4 shrink-0" />
                            <span>{{ item.title }}</span>
                        </div>
                        <span
                            v-if="item.badge"
                            class="px-2 py-0.5 rounded-full font-bold text-[10px]"
                            :class="item.isActive(page.url) ? 'bg-white/20 text-white' : 'bg-[#fc695c] text-white'"
                        >
                            {{ item.badge }}
                        </span>
                    </Link>
                </nav>
            </div>

            <!-- Bottom Cards (Quota & Plan) -->
            <div class="p-4 flex flex-col gap-3 border-t border-[#ededf4] mt-auto">
                <!-- Monthly Quota Card -->
                <div class="p-3 rounded-xl bg-[#f3f3fa] flex flex-col gap-1.5">
                    <div class="flex items-center justify-between text-xs">
                        <span class="text-[11px] font-medium text-[#6b6f7a]">Monthly Quota</span>
                        <span class="text-[11px] font-bold text-[#1a1b21]">42%</span>
                    </div>
                    <div class="w-full h-1.5 rounded-full bg-[#e2e2e9] overflow-hidden">
                        <div class="h-full bg-[#5427e6] rounded-full" style="width: 42%"></div>
                    </div>
                    <span class="text-[11px] text-[#6b6f7a]">2,140 / 5,000 messages</span>
                </div>

                <!-- Pro Plan Card -->
                <div class="p-3 rounded-xl bg-[#e8e7ef] flex items-center justify-between">
                    <div class="flex flex-col">
                        <span class="font-bold text-xs text-[#1a1b21]">Pro Plan</span>
                        <Link href="/app/billing" class="text-[11px] font-medium text-[#5427e6] hover:underline">Manage plan</Link>
                    </div>
                    <BadgeCheck class="h-5 w-5 text-[#5427e6]" />
                </div>
            </div>
        </aside>

        <!-- MAIN LAYOUT WRAPPER (Shifted right by 72 on desktop) -->
        <div class="lg:pl-72 flex flex-col min-h-screen">
            <!-- TOP HEADER (Fixed top-0, left-72, exact ReplyFlow stitch design) -->
            <header class="fixed top-0 lg:left-72 left-0 right-0 h-16 bg-white/80 backdrop-blur-xl border-b border-[#ededf4] shadow-[0_1px_8px_rgba(0,0,0,0.04)] z-40 flex items-center justify-between px-4 sm:px-6">
                <!-- Left: Mobile Toggle & Global Search Box -->
                <div class="flex items-center gap-3 flex-1 max-w-md">
                    <button
                        type="button"
                        class="lg:hidden p-2 rounded-lg text-[#6b6f7a] hover:bg-[#f3f3fa]"
                        @click="mobileNavOpen = true"
                    >
                        <Menu class="h-5 w-5" />
                    </button>

                    <div class="w-full flex items-center gap-2 px-3 py-1.5 rounded-lg bg-[#f3f3fa] border border-[#e8e7ef] text-[#484556]">
                        <Search class="h-4 w-4 text-[#797588] shrink-0" />
                        <input
                            type="text"
                            placeholder="Search or type ⌘K..."
                            class="bg-transparent border-none text-xs text-[#1a1b21] placeholder-[#797588] focus:outline-none w-full"
                        />
                    </div>
                </div>

                <!-- Right: Status Badge, Role Switcher, Notifications, Profile Dropdown -->
                <div class="flex items-center gap-3">
                    <!-- 24h Window Active -->
                    <div class="hidden sm:flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#e8e7ef]">
                        <span class="w-2 h-2 rounded-full bg-[#15803d]"></span>
                        <span class="text-xs font-semibold text-[#1a1b21]">24h Window Active</span>
                    </div>

                    <!-- Role Switcher Pill -->
                    <div class="flex items-center bg-[#f3f3fa] p-0.5 rounded-full border border-[#e8e7ef] text-xs">
                        <button type="button" class="px-2.5 py-0.5 rounded-full bg-white shadow-xs font-semibold text-[#1a1b21]">User</button>
                        <Link href="/admin/dashboard" class="px-2.5 py-0.5 rounded-full font-medium text-[#6b6f7a] hover:text-[#1a1b21]">Admin (demo)</Link>
                    </div>

                    <!-- Notifications Dropdown -->
                    <div class="relative">
                        <button
                            type="button"
                            @click="notificationsOpen = !notificationsOpen; userMenuOpen = false"
                            class="relative p-2 rounded-lg text-[#6b6f7a] hover:bg-[#f3f3fa] hover:text-[#1a1b21] transition-colors"
                        >
                            <Bell class="h-4 w-4" />
                            <span class="absolute top-1.5 right-1.5 w-2 h-2 rounded-full bg-[#fc695c]"></span>
                        </button>

                        <div
                            v-if="notificationsOpen"
                            class="absolute right-0 top-full mt-2 w-80 rounded-xl border border-[#e8e7ef] bg-white p-2 shadow-lg z-50 text-xs"
                        >
                            <div class="flex items-center justify-between px-2.5 py-1.5 border-b border-[#ededf4]">
                                <span class="font-bold text-[#1a1b21]">Notifications</span>
                                <span class="text-[10px] text-[#5427e6] font-semibold cursor-pointer">Mark all read</span>
                            </div>
                            <div class="divide-y divide-[#ededf4] max-h-64 overflow-y-auto">
                                <div
                                    v-for="notif in mockNotifications"
                                    :key="notif.id"
                                    class="p-2.5 hover:bg-[#f3f3fa] transition-colors"
                                >
                                    <div class="flex items-center justify-between">
                                        <span class="font-bold text-[#1a1b21]">{{ notif.title }}</span>
                                        <span class="text-[10px] text-[#6b6f7a]">{{ notif.time }}</span>
                                    </div>
                                    <p class="text-[11px] text-[#6b6f7a] mt-0.5">{{ notif.desc }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Help Button -->
                    <button
                        type="button"
                        class="p-2 rounded-lg text-[#6b6f7a] hover:bg-[#f3f3fa] hover:text-[#1a1b21] transition-colors"
                        title="Help Center"
                    >
                        <HelpCircle class="h-4 w-4" />
                    </button>

                    <!-- User Profile Dropdown -->
                    <div class="relative">
                        <button
                            type="button"
                            @click="userMenuOpen = !userMenuOpen; notificationsOpen = false"
                            class="flex items-center gap-2 pl-3 border-l border-[#e8e7ef] cursor-pointer"
                        >
                            <img
                                :src="userAvatar"
                                alt="Profile"
                                class="w-8 h-8 rounded-full object-cover shadow-2xs"
                            />
                            <span class="hidden lg:inline-block font-semibold text-xs text-[#1a1b21]">{{ userName }}</span>
                            <ChevronDown class="h-3.5 w-3.5 text-[#797588]" />
                        </button>

                        <!-- Dropdown Menu -->
                        <div
                            v-if="userMenuOpen"
                            class="absolute right-0 top-full mt-2 w-56 rounded-xl border border-[#e8e7ef] bg-white p-1.5 shadow-lg z-50 text-xs"
                        >
                            <div class="px-3 py-2 border-b border-[#ededf4]">
                                <div class="font-bold text-[#1a1b21]">{{ userName }}</div>
                                <div class="text-[11px] text-[#6b6f7a] truncate">{{ userEmail }}</div>
                            </div>
                            <div class="py-1">
                                <Link
                                    href="/settings/profile"
                                    @click="userMenuOpen = false"
                                    class="flex items-center gap-2 px-3 py-2 rounded-lg hover:bg-[#f3f3fa] text-[#1a1b21] transition-colors"
                                >
                                    <Settings class="h-4 w-4 text-[#6b6f7a]" />
                                    <span>Account Settings</span>
                                </Link>
                                <Link
                                    href="/app/billing"
                                    @click="userMenuOpen = false"
                                    class="flex items-center gap-2 px-3 py-2 rounded-lg hover:bg-[#f3f3fa] text-[#1a1b21] transition-colors"
                                >
                                    <CreditCard class="h-4 w-4 text-[#6b6f7a]" />
                                    <span>Billing & Quota</span>
                                </Link>
                            </div>
                            <div class="pt-1 border-t border-[#ededf4]">
                                <Link
                                    href="/logout"
                                    method="post"
                                    as="button"
                                    class="flex items-center gap-2 w-full text-left px-3 py-2 rounded-lg text-red-600 hover:bg-red-50 transition-colors font-medium cursor-pointer"
                                >
                                    <LogOut class="h-4 w-4" />
                                    <span>Log out</span>
                                </Link>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- MAIN PAGE CONTENT (Padded top by 16 for fixed header) -->
            <main
                class="relative pt-16 flex-1 flex flex-col min-w-0"
                :class="noPadding ? 'p-0' : 'p-4 sm:p-6 lg:p-8'"
            >
                <slot />
            </main>
        </div>

        <Toaster />
    </div>
</template>
