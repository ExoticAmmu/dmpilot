<script setup lang="ts">
import { computed } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import { Bell, Menu, Search, User as UserIcon, LogOut } from '@lucide/vue';
import HeaderDropdown from '@/components/admin/shared/HeaderDropdown.vue';

const emit = defineEmits<{
    (e: 'toggle-sidebar'): void;
}>();

const page = usePage<any>();
const user = computed(() => page.props.auth?.user);
const currentPath = computed(() => page.url);

const userRoles = computed<string[]>(() => page.props.auth?.roles ?? user.value?.roles ?? []);
const isAdmin = computed(() => Boolean(page.props.auth?.isAdmin) || userRoles.value.includes('admin'));

const dashboardHref = computed(() => {
    if (page.props.navigation?.dashboard_url) {
        return page.props.navigation.dashboard_url;
    }
    if (isAdmin.value) return '/admin/dashboard';
    return '/app/dashboard';
});

interface HeaderNavItem {
    label: string;
    href: string;
    children?: { label: string; href: string }[];
}

const headerNav = computed<HeaderNavItem[]>(() => {
    if (page.props.navigation?.header_nav && Array.isArray(page.props.navigation.header_nav) && page.props.navigation.header_nav.length > 0) {
        return page.props.navigation.header_nav;
    }

    if (isAdmin.value) {
        return [
            { label: 'Dashboard', href: '/admin/dashboard' },
            {
                label: 'Directory',
                href: '/admin/users',
                children: [
                    { label: 'Users Directory', href: '/admin/users' },
                    { label: 'Workspaces', href: '/admin/workspaces' },
                    { label: 'Connected Instagram Accounts', href: '/admin/instagram-accounts' },
                ],
            },
            {
                label: 'Commercial',
                href: '/admin/plans',
                children: [
                    { label: 'Plans & Pricing', href: '/admin/plans' },
                    { label: 'Subscriptions', href: '/admin/subscriptions' },
                ],
            },
            { label: 'Webhooks', href: '/admin/webhooks' },
            { label: 'Audit Logs', href: '/admin/audit' },
            { label: 'Settings', href: '/admin/settings' },
        ];
    }

    return [
        { label: 'Dashboard', href: '/app/dashboard' },
        { label: 'Direct Inbox', href: '/app/inbox' },
        { label: 'Flows', href: '/app/flows' },
        { label: 'Contacts', href: '/app/contacts' },
        { label: 'Instagram', href: '/app/instagram' },
        { label: 'Analytics', href: '/app/analytics' },
        { label: 'Billing', href: '/app/billing' },
    ];
});

function isActive(href: string): boolean {
    if (!href || href === '#') return false;
    return (
        currentPath.value === href ||
        (href !== '/' && currentPath.value.startsWith(href))
    );
}

function hasActiveChild(item: HeaderNavItem): boolean {
    if (!item.children) return false;
    return item.children.some((child) => isActive(child.href));
}
</script>

<template>
    <header
        class="sticky top-0 z-30 flex shrink-0 items-center justify-between border-b border-gray-200 bg-white px-4"
    >
        <!-- ── LEFT: Logo ─────────────────────────────────── -->
        <div class="flex shrink-0 items-center gap-6">
            <!-- Mobile sidebar toggle -->
            <button
                type="button"
                class="flex h-8 w-8 cursor-pointer items-center justify-center rounded-lg border border-gray-200 text-text-body hover:bg-system-hover hover:text-primary md:hidden transition-colors"
                aria-label="Toggle navigation"
                @click="emit('toggle-sidebar')"
            >
                <Menu class="h-4 w-4" />
            </button>

            <!-- Logo -->
            <Link
                :href="dashboardHref"
                aria-label="DMPilot"
                class="flex shrink-0 items-center gap-2"
            >
                <svg
                    width="139"
                    height="32"
                    viewBox="0 0 252 58"
                    fill="none"
                    xmlns="http://www.w3.org/2000/svg"
                >
                    <rect width="58" height="58" rx="8" fill="#4f46e5" />
                    <path
                        d="M18 19h13a10 10 0 0 1 10 10v0a10 10 0 0 1-10 10H18V19z"
                        stroke="white"
                        stroke-width="5"
                        stroke-linejoin="round"
                    />
                    <path
                        d="M26 19v20"
                        stroke="white"
                        stroke-width="5"
                        stroke-linecap="round"
                    />
                    <text
                        x="72"
                        y="38"
                        font-family="'Inter', sans-serif"
                        font-weight="700"
                        font-size="24"
                        fill="#1e293b"
                        letter-spacing="-0.5px"
                    >
                        DMPilot
                    </text>
                </svg>
            </Link>
        </div>

        <!-- ── CENTER: Main nav ───────────────────────────── -->
        <nav class="hidden items-center justify-center gap-1 py-3.5 md:flex">
            <template v-for="item in headerNav" :key="item.label">
                <!-- Dropdown nav item -->
                <HeaderDropdown
                    v-if="item.children && item.children.length > 0"
                    :label="item.label"
                    :active="isActive(item.href) || hasActiveChild(item)"
                    :items="item.children"
                />

                <!-- Direct link item -->
                <Link
                    v-else
                    :href="item.href"
                    class="flex items-center rounded-lg px-3 py-[10px] text-sm font-medium leading-none transition-colors select-none"
                    :class="[
                        isActive(item.href) || hasActiveChild(item)
                            ? 'bg-system-hover text-primary font-semibold'
                            : 'text-text-body hover:bg-system-hover hover:text-primary',
                    ]"
                >
                    {{ item.label }}
                </Link>
            </template>
        </nav>

        <!-- ── RIGHT: Actions ─────────────────────────────── -->
        <div class="flex shrink-0 items-center gap-2">
            <!-- Search -->
            <button
                type="button"
                class="flex items-center gap-1.5 rounded-lg border border-gray-200 bg-white px-2.5 py-1.5 text-xs text-text-body transition-colors hover:border-gray-300 hover:bg-system-hover hover:text-primary cursor-pointer"
                aria-label="Search"
            >
                <Search class="h-3.5 w-3.5" />
                <kbd
                    class="hidden items-center rounded border border-gray-200 bg-gray-50 px-1 text-[10px] text-gray-400 sm:inline-flex"
                    >/</kbd
                >
            </button>

            <!-- Notifications -->
            <button
                type="button"
                class="relative flex h-8 w-8 cursor-pointer items-center justify-center rounded-lg border border-gray-200 bg-white text-text-body transition-colors hover:border-gray-300 hover:bg-system-hover hover:text-primary"
                aria-label="Notifications"
            >
                <Bell class="h-4 w-4" />
            </button>

            <!-- User Profile Dropdown -->
            <HeaderDropdown
                v-if="user"
                align="end"
                :label="user.name || 'User'"
                :active="isActive('/settings/profile')"
                :items="[
                    {
                        label: 'Profile Settings',
                        href: '/settings/profile',
                        icon: UserIcon,
                    },
                    {
                        label: 'Log out',
                        href: '/logout',
                        method: 'post',
                        as: 'button',
                        icon: LogOut,
                        class: '!text-[#f04438] hover:!bg-[#fdf5f3] hover:!text-[#d92d20]',
                    },
                ]"
            >
                <template #header>
                    <div class="border-b border-gray-100 px-3 py-2 mb-1">
                        <p class="truncate text-xs font-semibold text-gray-900">
                            {{ user?.name }}
                        </p>
                        <p class="truncate text-[11px] text-gray-500 mt-0.5">
                            {{ user?.email }}
                        </p>
                    </div>
                </template>
            </HeaderDropdown>
        </div>
    </header>
</template>
