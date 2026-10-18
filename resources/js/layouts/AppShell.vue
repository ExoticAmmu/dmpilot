<script setup lang="ts">
import { ref, computed, onMounted } from 'vue';
import { Link, usePage, router } from '@inertiajs/vue3';
import {
    Sparkles,
    LayoutDashboard,
    MessageSquare,
    Workflow,
    Users,
    Camera,
    Radio,
    Sprout,
    BarChart3,
    CreditCard,
    Settings,
    Bell,
    Search,
    ChevronDown,
    Moon,
    Sun,
    LogOut,
    Shield,
    Check,
    PanelLeftClose,
    PanelLeftOpen,
    Menu,
    X,
    ExternalLink
} from '@lucide/vue';
import { mockWorkspace } from '@/mock/workspace';
import { mockInstagramAccounts } from '@/mock/accounts';
import CommandPaletteModal from '@/components/replyflow/CommandPaletteModal.vue';

const page = usePage();
const commandPaletteRef = ref<any>(null);

const isCollapsed = ref(false);
const isDark = ref(false);
const notificationsOpen = ref(false);
const userMenuOpen = ref(false);
const mobileSidebarOpen = ref(false);
const accountDropdownOpen = ref(false);

const selectedAccount = ref(mockInstagramAccounts[0]);

const mockNotifications = [
    { id: 1, title: 'Comment spike detected', desc: '142 comments on Reel #849 within 15 minutes', time: '12m ago', unread: true },
    { id: 2, title: 'Token expiring soon', desc: 'Account @aanya.shop access token expires in 3 days', time: '1h ago', unread: true },
    { id: 3, title: 'New VIP contact added', desc: 'Priya Sharma tagged as VIP by Flow: GUIDE', time: '2h ago', unread: false },
    { id: 4, title: 'Monthly limit warning', desc: 'You have used 42% of your monthly message quota', time: '1d ago', unread: false },
    { id: 5, title: 'Meta Webhook Healthy', desc: '100% of event deliveries succeeded over 24h', time: '2d ago', unread: false }
];

const unreadNotificationsCount = computed(() => mockNotifications.filter(n => n.unread).length);

const toggleTheme = () => {
    isDark.value = !isDark.value;
    if (isDark.value) {
        document.documentElement.classList.add('dark');
        localStorage.setItem('replyflow-theme', 'dark');
    } else {
        document.documentElement.classList.remove('dark');
        localStorage.setItem('replyflow-theme', 'light');
    }
};

const switchRole = (role: 'user' | 'admin') => {
    userMenuOpen.value = false;
    if (role === 'admin') {
        router.visit('/admin/dashboard');
    } else {
        router.visit('/app/dashboard');
    }
};

onMounted(() => {
    const saved = localStorage.getItem('replyflow-theme');
    if (saved === 'dark' || (!saved && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
        isDark.value = true;
        document.documentElement.classList.add('dark');
    } else {
        isDark.value = false;
        document.documentElement.classList.remove('dark');
    }
});
</script>

<template>
    <div class="flex h-screen bg-[var(--bg)] text-[var(--text)] overflow-hidden font-sans">
        <!-- ⌘K Command Palette Modal -->
        <CommandPaletteModal ref="commandPaletteRef" />

        <!-- Desktop Sidebar -->
        <aside
            class="hidden md:flex flex-col border-r border-[var(--border)] bg-[var(--surface)] transition-all duration-200"
            :class="isCollapsed ? 'w-16' : 'w-64'"
        >
            <!-- Top App Logo & Brand -->
            <div class="flex h-16 items-center justify-between border-b border-[var(--border)] px-4">
                <Link href="/app/dashboard" class="flex items-center gap-2.5 overflow-hidden">
                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-[var(--radius-md)] bg-gradient-to-tr from-[var(--brand)] to-[var(--coral)] text-white shadow-sm">
                        <Sparkles class="h-5 w-5" />
                    </div>
                    <div v-if="!isCollapsed" class="flex flex-col truncate">
                        <span class="text-sm font-bold tracking-tight text-[var(--text)]">ReplyFlow</span>
                        <span class="text-[10px] font-medium text-[var(--brand)] font-mono">v2.4 • Pro</span>
                    </div>
                </Link>

                <button
                    type="button"
                    @click="isCollapsed = !isCollapsed"
                    class="rounded-lg p-1.5 text-[var(--text-muted)] hover:bg-[var(--surface-2)] hover:text-[var(--text)] transition"
                    :title="isCollapsed ? 'Expand sidebar' : 'Collapse sidebar'"
                >
                    <component :is="isCollapsed ? PanelLeftOpen : PanelLeftClose" class="h-4 w-4" />
                </button>
            </div>

            <!-- Workspace & Instagram Account Selectors (Full view only) -->
            <div v-if="!isCollapsed" class="border-b border-[var(--border)] p-3 space-y-2">
                <!-- Workspace Switcher Pill -->
                <div class="flex items-center justify-between rounded-[var(--radius-md)] bg-[var(--surface-2)] px-2.5 py-1.5 text-xs">
                    <div class="flex items-center gap-2 truncate">
                        <div class="h-2 w-2 rounded-full bg-[var(--brand)]"></div>
                        <span class="font-semibold text-[var(--text)] truncate">{{ mockWorkspace.name }}</span>
                    </div>
                    <span class="rounded bg-[var(--brand)]/10 px-1.5 py-0.5 text-[10px] font-bold text-[var(--brand)] uppercase tracking-wider">
                        {{ mockWorkspace.plan }}
                    </span>
                </div>

                <!-- Instagram Account Switcher Dropdown -->
                <div class="relative">
                    <button
                        type="button"
                        @click="accountDropdownOpen = !accountDropdownOpen"
                        class="flex w-full items-center justify-between rounded-[var(--radius-md)] border border-[var(--border)] bg-[var(--surface)] px-2.5 py-1.5 text-xs hover:border-[var(--brand)]/40 transition"
                    >
                        <div class="flex items-center gap-2 truncate">
                            <span class="h-2 w-2 rounded-full" :class="selectedAccount.status === 'connected' ? 'bg-emerald-500' : 'bg-amber-500'" />
                            <span class="font-medium text-[var(--text)] truncate">{{ selectedAccount.handle }}</span>
                        </div>
                        <ChevronDown class="h-3.5 w-3.5 text-[var(--text-muted)]" />
                    </button>

                    <!-- Dropdown Menu -->
                    <div
                        v-if="accountDropdownOpen"
                        class="absolute left-0 right-0 top-full z-50 mt-1 rounded-[var(--radius-md)] border border-[var(--border)] bg-[var(--surface)] p-1 shadow-lg"
                    >
                        <div
                            v-for="acc in mockInstagramAccounts"
                            :key="acc.id"
                            @click="selectedAccount = acc; accountDropdownOpen = false"
                            class="flex cursor-pointer items-center justify-between rounded px-2 py-1.5 text-xs hover:bg-[var(--surface-2)]"
                        >
                            <div class="flex items-center gap-2 truncate">
                                <span class="h-2 w-2 rounded-full" :class="acc.status === 'connected' ? 'bg-emerald-500' : 'bg-amber-500'" />
                                <span class="truncate" :class="acc.id === selectedAccount.id ? 'font-semibold text-[var(--brand)]' : 'text-[var(--text)]'">
                                    {{ acc.handle }}
                                </span>
                            </div>
                            <Check v-if="acc.id === selectedAccount.id" class="h-3.5 w-3.5 text-[var(--brand)]" />
                        </div>
                    </div>
                </div>
            </div>

            <!-- Navigation Links -->
            <nav class="flex-1 overflow-y-auto p-3 space-y-6">
                <!-- Group 1: Core Navigation -->
                <div class="space-y-1">
                    <div v-if="!isCollapsed" class="px-2 text-[10px] font-bold text-[var(--text-muted)] uppercase tracking-wider">
                        Automation Core
                    </div>

                    <Link
                        href="/app/dashboard"
                        class="flex items-center gap-3 rounded-[var(--radius-md)] px-2.5 py-2 text-xs font-medium transition"
                        :class="page.url === '/app/dashboard' ? 'bg-[var(--brand)] text-white font-semibold' : 'text-[var(--text-muted)] hover:bg-[var(--surface-2)] hover:text-[var(--text)]'"
                        :title="isCollapsed ? 'Dashboard' : undefined"
                    >
                        <LayoutDashboard class="h-4 w-4 shrink-0" />
                        <span v-if="!isCollapsed">Dashboard</span>
                    </Link>

                    <Link
                        href="/app/inbox"
                        class="flex items-center justify-between rounded-[var(--radius-md)] px-2.5 py-2 text-xs font-medium transition"
                        :class="page.url.startsWith('/app/inbox') ? 'bg-[var(--brand)] text-white font-semibold' : 'text-[var(--text-muted)] hover:bg-[var(--surface-2)] hover:text-[var(--text)]'"
                        :title="isCollapsed ? 'Shared Inbox' : undefined"
                    >
                        <div class="flex items-center gap-3">
                            <MessageSquare class="h-4 w-4 shrink-0" />
                            <span v-if="!isCollapsed">Inbox</span>
                        </div>
                        <span
                            v-if="!isCollapsed"
                            class="rounded-full px-1.5 py-0.2 text-[10px] font-bold"
                            :class="page.url.startsWith('/app/inbox') ? 'bg-white text-[var(--brand)]' : 'bg-[var(--coral)] text-white'"
                        >
                            3
                        </span>
                    </Link>

                    <Link
                        href="/app/flows"
                        class="flex items-center gap-3 rounded-[var(--radius-md)] px-2.5 py-2 text-xs font-medium transition"
                        :class="page.url.startsWith('/app/flows') ? 'bg-[var(--brand)] text-white font-semibold' : 'text-[var(--text-muted)] hover:bg-[var(--surface-2)] hover:text-[var(--text)]'"
                        :title="isCollapsed ? 'Flows' : undefined"
                    >
                        <Workflow class="h-4 w-4 shrink-0" />
                        <span v-if="!isCollapsed">Flows & Builder</span>
                    </Link>

                    <Link
                        href="/app/contacts"
                        class="flex items-center gap-3 rounded-[var(--radius-md)] px-2.5 py-2 text-xs font-medium transition"
                        :class="page.url.startsWith('/app/contacts') ? 'bg-[var(--brand)] text-white font-semibold' : 'text-[var(--text-muted)] hover:bg-[var(--surface-2)] hover:text-[var(--text)]'"
                        :title="isCollapsed ? 'Contacts (CRM)' : undefined"
                    >
                        <Users class="h-4 w-4 shrink-0" />
                        <span v-if="!isCollapsed">Contacts (CRM)</span>
                    </Link>

                    <Link
                        href="/app/broadcasts"
                        class="flex items-center gap-3 rounded-[var(--radius-md)] px-2.5 py-2 text-xs font-medium transition"
                        :class="page.url.startsWith('/app/broadcasts') ? 'bg-[var(--brand)] text-white font-semibold' : 'text-[var(--text-muted)] hover:bg-[var(--surface-2)] hover:text-[var(--text)]'"
                        :title="isCollapsed ? 'Broadcasts' : undefined"
                    >
                        <Radio class="h-4 w-4 shrink-0" />
                        <span v-if="!isCollapsed">Broadcasts</span>
                    </Link>

                    <Link
                        href="/app/growth"
                        class="flex items-center gap-3 rounded-[var(--radius-md)] px-2.5 py-2 text-xs font-medium transition"
                        :class="page.url.startsWith('/app/growth') ? 'bg-[var(--brand)] text-white font-semibold' : 'text-[var(--text-muted)] hover:bg-[var(--surface-2)] hover:text-[var(--text)]'"
                        :title="isCollapsed ? 'Growth Tools' : undefined"
                    >
                        <Sprout class="h-4 w-4 shrink-0" />
                        <span v-if="!isCollapsed">Growth Tools</span>
                    </Link>

                    <Link
                        href="/app/analytics"
                        class="flex items-center gap-3 rounded-[var(--radius-md)] px-2.5 py-2 text-xs font-medium transition"
                        :class="page.url.startsWith('/app/analytics') ? 'bg-[var(--brand)] text-white font-semibold' : 'text-[var(--text-muted)] hover:bg-[var(--surface-2)] hover:text-[var(--text)]'"
                        :title="isCollapsed ? 'Analytics' : undefined"
                    >
                        <BarChart3 class="h-4 w-4 shrink-0" />
                        <span v-if="!isCollapsed">Analytics</span>
                    </Link>
                </div>

                <!-- Group 2: Account & Settings -->
                <div class="space-y-1">
                    <div v-if="!isCollapsed" class="px-2 text-[10px] font-bold text-[var(--text-muted)] uppercase tracking-wider">
                        Management
                    </div>

                    <Link
                        href="/app/instagram"
                        class="flex items-center gap-3 rounded-[var(--radius-md)] px-2.5 py-2 text-xs font-medium transition"
                        :class="page.url.startsWith('/app/instagram') ? 'bg-[var(--brand)] text-white font-semibold' : 'text-[var(--text-muted)] hover:bg-[var(--surface-2)] hover:text-[var(--text)]'"
                        :title="isCollapsed ? 'Instagram Accounts' : undefined"
                    >
                        <Camera class="h-4 w-4 shrink-0" />
                        <span v-if="!isCollapsed">Instagram Accounts</span>
                    </Link>

                    <Link
                        href="/app/billing"
                        class="flex items-center gap-3 rounded-[var(--radius-md)] px-2.5 py-2 text-xs font-medium transition"
                        :class="page.url.startsWith('/app/billing') ? 'bg-[var(--brand)] text-white font-semibold' : 'text-[var(--text-muted)] hover:bg-[var(--surface-2)] hover:text-[var(--text)]'"
                        :title="isCollapsed ? 'Billing & Invoices' : undefined"
                    >
                        <CreditCard class="h-4 w-4 shrink-0" />
                        <span v-if="!isCollapsed">Billing & Invoices</span>
                    </Link>

                    <Link
                        href="/app/settings/profile"
                        class="flex items-center gap-3 rounded-[var(--radius-md)] px-2.5 py-2 text-xs font-medium transition"
                        :class="page.url.startsWith('/app/settings') ? 'bg-[var(--brand)] text-white font-semibold' : 'text-[var(--text-muted)] hover:bg-[var(--surface-2)] hover:text-[var(--text)]'"
                        :title="isCollapsed ? 'Settings' : undefined"
                    >
                        <Settings class="h-4 w-4 shrink-0" />
                        <span v-if="!isCollapsed">Settings</span>
                    </Link>
                </div>
            </nav>

            <!-- Bottom Usage Meter (Full view only) -->
            <div v-if="!isCollapsed" class="border-t border-[var(--border)] p-3">
                <div class="rounded-[var(--radius-md)] border border-[var(--border)] bg-[var(--surface-2)] p-3">
                    <div class="flex items-center justify-between text-[11px]">
                        <span class="font-medium text-[var(--text-muted)]">Messages Used</span>
                        <span class="font-bold text-[var(--text)] tabular-nums">2,140 / 5,000</span>
                    </div>
                    <!-- Progress Bar -->
                    <div class="mt-2 h-1.5 w-full overflow-hidden rounded-full bg-[var(--border)]">
                        <div class="h-full rounded-full bg-[var(--brand)]" style="width: 42.8%"></div>
                    </div>
                    <div class="mt-2.5 flex items-center justify-between text-[10px]">
                        <span class="text-[var(--text-muted)]">Resets in 12 days</span>
                        <Link href="/app/billing" class="font-semibold text-[var(--brand)] hover:underline">
                            Upgrade plan →
                        </Link>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Main Workspace Area -->
        <div class="flex flex-1 flex-col overflow-hidden">
            <!-- Top Header Bar -->
            <header class="flex h-16 items-center justify-between border-b border-[var(--border)] bg-[var(--surface)] px-4 sm:px-6">
                <!-- Left: ⌘K Search Trigger & Mobile Toggle -->
                <div class="flex items-center gap-3">
                    <button
                        type="button"
                        @click="mobileSidebarOpen = true"
                        class="rounded-lg p-2 text-[var(--text-muted)] hover:bg-[var(--surface-2)] md:hidden"
                        aria-label="Open mobile navigation"
                    >
                        <Menu class="h-5 w-5" />
                    </button>

                    <!-- Search / ⌘K command trigger -->
                    <button
                        type="button"
                        @click="commandPaletteRef?.open()"
                        class="flex items-center gap-2.5 rounded-[var(--radius-md)] border border-[var(--border)] bg-[var(--surface-2)] px-3 py-1.5 text-xs text-[var(--text-muted)] hover:border-[var(--brand)]/40 hover:text-[var(--text)] transition"
                    >
                        <Search class="h-3.5 w-3.5" />
                        <span class="hidden sm:inline">Search flows, contacts, commands...</span>
                        <span class="sm:hidden">Search...</span>
                        <kbd class="hidden sm:inline-block rounded bg-[var(--surface)] px-1.5 py-0.5 text-[10px] font-mono border border-[var(--border)]">⌘K</kbd>
                    </button>
                </div>

                <!-- Right Action Icons: Notification Bell, Theme, User Menu -->
                <div class="flex items-center gap-2 sm:gap-3">
                    <!-- Notification Bell Popover -->
                    <div class="relative">
                        <button
                            type="button"
                            @click="notificationsOpen = !notificationsOpen"
                            class="relative rounded-full p-2 text-[var(--text-muted)] hover:bg-[var(--surface-2)] hover:text-[var(--text)] transition"
                            aria-label="Notifications"
                        >
                            <Bell class="h-4 w-4" />
                            <span
                                v-if="unreadNotificationsCount > 0"
                                class="absolute right-1 top-1 flex h-2 w-2 rounded-full bg-[var(--coral)]"
                            />
                        </button>

                        <!-- Notification Dropdown -->
                        <div
                            v-if="notificationsOpen"
                            class="absolute right-0 top-full z-50 mt-2 w-80 rounded-[var(--radius-lg)] border border-[var(--border)] bg-[var(--surface)] p-3 shadow-xl"
                        >
                            <div class="flex items-center justify-between border-b border-[var(--border)] pb-2">
                                <span class="text-xs font-semibold text-[var(--text)]">Notifications</span>
                                <span class="text-[10px] text-[var(--brand)] font-medium cursor-pointer">Mark all read</span>
                            </div>
                            <div class="divide-y divide-[var(--border)] max-h-72 overflow-y-auto">
                                <div
                                    v-for="item in mockNotifications"
                                    :key="item.id"
                                    class="py-2.5 text-xs hover:bg-[var(--surface-2)]/50 px-1 rounded transition"
                                >
                                    <div class="flex items-center justify-between">
                                        <span class="font-medium text-[var(--text)]" :class="item.unread ? 'text-[var(--brand)]' : ''">{{ item.title }}</span>
                                        <span class="text-[10px] text-[var(--text-muted)]">{{ item.time }}</span>
                                    </div>
                                    <p class="mt-0.5 text-[11px] text-[var(--text-muted)] leading-tight">{{ item.desc }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Theme Toggle -->
                    <button
                        type="button"
                        @click="toggleTheme"
                        class="rounded-full p-2 text-[var(--text-muted)] hover:bg-[var(--surface-2)] hover:text-[var(--text)] transition"
                        aria-label="Toggle theme"
                    >
                        <Sun v-if="isDark" class="h-4 w-4" />
                        <Moon v-else class="h-4 w-4" />
                    </button>

                    <!-- User Menu with Demo Role Switcher -->
                    <div class="relative">
                        <button
                            type="button"
                            @click="userMenuOpen = !userMenuOpen"
                            class="flex items-center gap-2 rounded-full border border-[var(--border)] bg-[var(--surface-2)] p-1 pr-2 hover:border-[var(--brand)]/40 transition"
                        >
                            <div class="flex h-7 w-7 items-center justify-center rounded-full bg-[var(--brand)] text-xs font-bold text-white">
                                AS
                            </div>
                            <span class="hidden sm:inline text-xs font-semibold text-[var(--text)]">Aanya Sen</span>
                            <ChevronDown class="h-3.5 w-3.5 text-[var(--text-muted)]" />
                        </button>

                        <!-- User Profile Dropdown -->
                        <div
                            v-if="userMenuOpen"
                            class="absolute right-0 top-full z-50 mt-2 w-64 rounded-[var(--radius-lg)] border border-[var(--border)] bg-[var(--surface)] p-2 shadow-xl text-xs"
                        >
                            <!-- User Details Header -->
                            <div class="border-b border-[var(--border)] px-3 py-2">
                                <div class="font-semibold text-[var(--text)]">Aanya Sen</div>
                                <div class="text-[11px] text-[var(--text-muted)]">aanya@studioperfect.in</div>
                                <div class="mt-1 inline-flex items-center gap-1 rounded bg-[var(--brand)]/10 px-1.5 py-0.5 text-[10px] font-semibold text-[var(--brand)]">
                                    Studio Aanya (Owner)
                                </div>
                            </div>

                            <!-- Role Switcher (DEMO ONLY - Required by P1 Spec) -->
                            <div class="border-b border-[var(--border)] p-2">
                                <div class="flex items-center justify-between pb-1.5 text-[10px] font-bold text-[var(--text-muted)] uppercase tracking-wider">
                                    <span>Preview Role</span>
                                    <span class="rounded bg-amber-500/10 px-1.5 text-[9px] text-amber-600 dark:text-amber-400 font-semibold">Demo Only</span>
                                </div>
                                <div class="grid grid-cols-2 gap-1.5">
                                    <button
                                        type="button"
                                        @click="switchRole('user')"
                                        class="flex items-center justify-center gap-1.5 rounded-[var(--radius-md)] border border-[var(--brand)] bg-[var(--brand)]/10 py-1 font-semibold text-[var(--brand)]"
                                    >
                                        <Users class="h-3.5 w-3.5" />
                                        <span>User App</span>
                                    </button>
                                    <button
                                        type="button"
                                        @click="switchRole('admin')"
                                        class="flex items-center justify-center gap-1.5 rounded-[var(--radius-md)] border border-[var(--border)] bg-[var(--surface-2)] py-1 font-semibold text-[var(--text-muted)] hover:text-[var(--text)]"
                                    >
                                        <Shield class="h-3.5 w-3.5 text-amber-500" />
                                        <span>Admin Mode</span>
                                    </button>
                                </div>
                            </div>

                            <!-- Menu Options -->
                            <div class="py-1">
                                <Link href="/app/settings/profile" class="flex items-center gap-2 rounded px-3 py-1.5 text-[var(--text)] hover:bg-[var(--surface-2)]">
                                    <Settings class="h-3.5 w-3.5 text-[var(--text-muted)]" />
                                    <span>Settings & Profile</span>
                                </Link>
                                <Link href="/app/billing" class="flex items-center gap-2 rounded px-3 py-1.5 text-[var(--text)] hover:bg-[var(--surface-2)]">
                                    <CreditCard class="h-3.5 w-3.5 text-[var(--text-muted)]" />
                                    <span>Billing (₹ / $)</span>
                                </Link>
                                <Link href="/styleguide" class="flex items-center gap-2 rounded px-3 py-1.5 text-[var(--brand)] hover:bg-[var(--surface-2)]">
                                    <Sparkles class="h-3.5 w-3.5" />
                                    <span>UI Styleguide</span>
                                </Link>
                            </div>

                            <div class="border-t border-[var(--border)] pt-1">
                                <Link href="/login" class="flex items-center gap-2 rounded px-3 py-1.5 text-rose-600 hover:bg-rose-500/10">
                                    <LogOut class="h-3.5 w-3.5" />
                                    <span>Log out</span>
                                </Link>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Main Content Container with Persistent Layout -->
            <main class="flex-1 overflow-y-auto p-4 sm:p-6 lg:p-8">
                <slot />
            </main>

            <!-- Mobile Bottom Tab Bar (Inbox, Flows, Contacts, Analytics, More) -->
            <div class="flex h-14 border-t border-[var(--border)] bg-[var(--surface)] md:hidden">
                <Link
                    href="/app/dashboard"
                    class="flex flex-1 flex-col items-center justify-center text-[10px] font-medium"
                    :class="page.url === '/app/dashboard' ? 'text-[var(--brand)] font-bold' : 'text-[var(--text-muted)]'"
                >
                    <LayoutDashboard class="h-4 w-4" />
                    <span>Home</span>
                </Link>
                <Link
                    href="/app/inbox"
                    class="flex flex-1 flex-col items-center justify-center text-[10px] font-medium"
                    :class="page.url.startsWith('/app/inbox') ? 'text-[var(--brand)] font-bold' : 'text-[var(--text-muted)]'"
                >
                    <MessageSquare class="h-4 w-4" />
                    <span>Inbox</span>
                </Link>
                <Link
                    href="/app/flows"
                    class="flex flex-1 flex-col items-center justify-center text-[10px] font-medium"
                    :class="page.url.startsWith('/app/flows') ? 'text-[var(--brand)] font-bold' : 'text-[var(--text-muted)]'"
                >
                    <Workflow class="h-4 w-4" />
                    <span>Flows</span>
                </Link>
                <Link
                    href="/app/contacts"
                    class="flex flex-1 flex-col items-center justify-center text-[10px] font-medium"
                    :class="page.url.startsWith('/app/contacts') ? 'text-[var(--brand)] font-bold' : 'text-[var(--text-muted)]'"
                >
                    <Users class="h-4 w-4" />
                    <span>Contacts</span>
                </Link>
                <button
                    type="button"
                    @click="mobileSidebarOpen = true"
                    class="flex flex-1 flex-col items-center justify-center text-[10px] font-medium text-[var(--text-muted)]"
                >
                    <Menu class="h-4 w-4" />
                    <span>More</span>
                </button>
            </div>
        </div>

        <!-- Mobile Slide-over Sidebar Drawer -->
        <div v-if="mobileSidebarOpen" class="fixed inset-0 z-50 flex md:hidden">
            <div class="fixed inset-0 bg-black/50 backdrop-blur-sm" @click="mobileSidebarOpen = false"></div>
            <div class="relative flex w-72 flex-col bg-[var(--surface)] p-4 shadow-2xl">
                <div class="flex items-center justify-between border-b border-[var(--border)] pb-3">
                    <span class="text-sm font-bold text-[var(--text)]">Navigation</span>
                    <button type="button" @click="mobileSidebarOpen = false" class="p-1 text-[var(--text-muted)]">
                        <X class="h-5 w-5" />
                    </button>
                </div>
                <div class="mt-4 flex-1 space-y-2 overflow-y-auto">
                    <Link href="/app/dashboard" @click="mobileSidebarOpen = false" class="flex items-center gap-3 rounded px-3 py-2 text-xs font-semibold text-[var(--text)] hover:bg-[var(--surface-2)]">
                        <LayoutDashboard class="h-4 w-4 text-[var(--brand)]" />
                        <span>Dashboard</span>
                    </Link>
                    <Link href="/app/inbox" @click="mobileSidebarOpen = false" class="flex items-center gap-3 rounded px-3 py-2 text-xs font-semibold text-[var(--text)] hover:bg-[var(--surface-2)]">
                        <MessageSquare class="h-4 w-4 text-[var(--brand)]" />
                        <span>Inbox</span>
                    </Link>
                    <Link href="/app/flows" @click="mobileSidebarOpen = false" class="flex items-center gap-3 rounded px-3 py-2 text-xs font-semibold text-[var(--text)] hover:bg-[var(--surface-2)]">
                        <Workflow class="h-4 w-4 text-[var(--brand)]" />
                        <span>Flows</span>
                    </Link>
                    <Link href="/app/contacts" @click="mobileSidebarOpen = false" class="flex items-center gap-3 rounded px-3 py-2 text-xs font-semibold text-[var(--text)] hover:bg-[var(--surface-2)]">
                        <Users class="h-4 w-4 text-[var(--brand)]" />
                        <span>Contacts</span>
                    </Link>
                    <Link href="/app/instagram" @click="mobileSidebarOpen = false" class="flex items-center gap-3 rounded px-3 py-2 text-xs font-semibold text-[var(--text)] hover:bg-[var(--surface-2)]">
                        <Camera class="h-4 w-4 text-[var(--brand)]" />
                        <span>Instagram Accounts</span>
                    </Link>
                    <Link href="/app/billing" @click="mobileSidebarOpen = false" class="flex items-center gap-3 rounded px-3 py-2 text-xs font-semibold text-[var(--text)] hover:bg-[var(--surface-2)]">
                        <CreditCard class="h-4 w-4 text-[var(--brand)]" />
                        <span>Billing & Invoices</span>
                    </Link>
                    <Link href="/admin/dashboard" @click="mobileSidebarOpen = false" class="flex items-center gap-3 rounded px-3 py-2 text-xs font-semibold text-amber-500 hover:bg-[var(--surface-2)]">
                        <Shield class="h-4 w-4" />
                        <span>Admin Mode</span>
                    </Link>
                </div>
            </div>
        </div>
    </div>
</template>
