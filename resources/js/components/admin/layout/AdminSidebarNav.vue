<script setup lang="ts">
import { ref, computed, onMounted, watch } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import {
    LayoutDashboard,
    Users,
    Building2,
    Camera,
    CreditCard,
    Webhook,
    Activity,
    Sliders,
    Tag,
    Shield,
    PanelLeft,
    Pin,
    ChevronRight,
    MessageSquare,
    Workflow,
    Radio,
} from '@lucide/vue';
import {
    Tooltip,
    TooltipContent,
    TooltipProvider,
    TooltipTrigger,
} from '@/components/ui/tooltip';

const props = withDefaults(
    defineProps<{
        isCollapsed?: boolean;
    }>(),
    {
        isCollapsed: false,
    },
);

const emit = defineEmits<{
    (e: 'navigate'): void;
    (e: 'toggle-collapse'): void;
}>();

const page = usePage<any>();
const currentPath = computed(() => page.url);
const user = computed(() => page.props.auth?.user);
const userRoles = computed<string[]>(() => page.props.auth?.roles ?? user.value?.roles ?? []);
const isAdmin = computed(() => Boolean(page.props.auth?.isAdmin) || userRoles.value.includes('admin'));

const STORAGE_KEY_OPEN_GROUPS = 'admin_sidebar_open_groups';
const STORAGE_KEY_PINNED = 'admin_sidebar_pinned_keys';

const getInitialOpenGroups = (): string[] => {
    if (typeof window === 'undefined') {
        return [];
    }
    try {
        const stored = localStorage.getItem(STORAGE_KEY_OPEN_GROUPS);
        if (stored !== null) {
            const parsed = JSON.parse(stored);
            if (Array.isArray(parsed)) {
                return parsed;
            }
        }
    } catch {
        // ignore errors
    }
    return [];
};

const openGroups = ref<string[]>(getInitialOpenGroups());
const toggleGroup = (key: string) => {
    const idx = openGroups.value.indexOf(key);
    if (idx >= 0) {
        openGroups.value.splice(idx, 1);
    } else {
        openGroups.value.push(key);
    }
    if (typeof window !== 'undefined') {
        try {
            localStorage.setItem(
                STORAGE_KEY_OPEN_GROUPS,
                JSON.stringify(openGroups.value),
            );
        } catch {
            // ignore
        }
    }
};
const isGroupOpen = (key: string) => openGroups.value.includes(key);

const getInitialPinnedKeys = (): string[] => {
    if (typeof window === 'undefined') {
        return [];
    }
    try {
        const stored = localStorage.getItem(STORAGE_KEY_PINNED);
        if (stored !== null) {
            const parsed = JSON.parse(stored);
            if (Array.isArray(parsed)) {
                return parsed;
            }
        }
    } catch {
        // ignore errors
    }
    return [];
};

const pinnedKeys = ref<string[]>(getInitialPinnedKeys());
const togglePin = (key: string) => {
    const idx = pinnedKeys.value.indexOf(key);
    if (idx >= 0) {
        pinnedKeys.value.splice(idx, 1);
    } else {
        pinnedKeys.value.push(key);
    }
    if (typeof window !== 'undefined') {
        try {
            localStorage.setItem(
                STORAGE_KEY_PINNED,
                JSON.stringify(pinnedKeys.value),
            );
        } catch {
            // ignore
        }
    }
};
const isPinned = (key: string) => pinnedKeys.value.includes(key);

const hoveredTooltip = ref<string | null>(null);

watch(
    () => props.isCollapsed,
    () => {
        hoveredTooltip.value = null;
    },
);

interface NavSubItem {
    label: string;
    href: string;
}

interface NavItem {
    key: string;
    label: string;
    href: string;
    icon: any;
    children?: NavSubItem[];
}

interface NavSection {
    id: string;
    title?: string;
    items: NavItem[];
}

const iconMap: Record<string, any> = {
    LayoutDashboard,
    Users,
    Building2,
    Camera,
    CreditCard,
    Webhook,
    Activity,
    Sliders,
    Tag,
    Shield,
    MessageSquare,
    Workflow,
    Radio,
};

const resolveIcon = (icon: any) => {
    if (typeof icon === 'string') {
        return iconMap[icon] ?? LayoutDashboard;
    }
    return icon || LayoutDashboard;
};

const serverSections = computed(() => page.props.navigation?.sections);

const navSections = computed<NavSection[]>(() => {
    if (serverSections.value && Array.isArray(serverSections.value) && serverSections.value.length > 0) {
        return serverSections.value.map((section: any) => ({
            ...section,
            items: (section.items || []).map((item: any) => ({
                ...item,
                icon: resolveIcon(item.icon),
            })),
        }));
    }

    if (isAdmin.value) {
        return [
            {
                id: 'overview',
                items: [
                    {
                        key: 'dashboard',
                        label: 'Dashboard',
                        href: '/admin/dashboard',
                        icon: LayoutDashboard,
                    },
                ],
            },
            {
                id: 'directory',
                title: 'Directory',
                items: [
                    {
                        key: 'users',
                        label: 'Users',
                        href: '/admin/users',
                        icon: Users,
                    },
                    {
                        key: 'workspaces',
                        label: 'Workspaces',
                        href: '/admin/workspaces',
                        icon: Building2,
                    },
                    {
                        key: 'instagram',
                        label: 'Connected IG Accounts',
                        href: '/admin/instagram-accounts',
                        icon: Camera,
                    },
                ],
            },
            {
                id: 'billing',
                title: 'Revenue & Plans',
                items: [
                    {
                        key: 'plans',
                        label: 'Plans & Pricing',
                        href: '/admin/plans',
                        icon: Tag,
                    },
                    {
                        key: 'subscriptions',
                        label: 'Subscriptions',
                        href: '/admin/subscriptions',
                        icon: CreditCard,
                    },
                ],
            },
            {
                id: 'system',
                title: 'Observability & System',
                items: [
                    {
                        key: 'webhooks',
                        label: 'Webhook Logs',
                        href: '/admin/webhooks',
                        icon: Webhook,
                    },
                    {
                        key: 'audit',
                        label: 'Audit & Health',
                        href: '/admin/audit',
                        icon: Activity,
                    },
                    {
                        key: 'settings',
                        label: 'Platform Settings',
                        href: '/admin/settings',
                        icon: Sliders,
                    },
                ],
            },
        ];
    }

    // User/Creator navigation
    return [
        {
            id: 'overview',
            items: [
                {
                    key: 'dashboard',
                    label: 'Dashboard',
                    href: '/app/dashboard',
                    icon: LayoutDashboard,
                },
                {
                    key: 'inbox',
                    label: 'Direct Inbox',
                    href: '/app/inbox',
                    icon: MessageSquare,
                },
                {
                    key: 'flows',
                    label: 'Flow Builder',
                    href: '/app/flows',
                    icon: Workflow,
                },
                {
                    key: 'contacts',
                    label: 'Contacts & CRM',
                    href: '/app/contacts',
                    icon: Users,
                },
            ],
        },
        {
            id: 'channels',
            title: 'Channels & Broadcast',
            items: [
                {
                    key: 'instagram',
                    label: 'Connected Accounts',
                    href: '/app/instagram',
                    icon: Camera,
                },
                {
                    key: 'broadcasts',
                    label: 'Broadcasts',
                    href: '/app/broadcasts',
                    icon: Radio,
                },
                {
                    key: 'analytics',
                    label: 'Analytics',
                    href: '/app/analytics',
                    icon: Activity,
                },
            ],
        },
        {
            id: 'account',
            title: 'Account & Billing',
            items: [
                {
                    key: 'billing',
                    label: 'Plans & Billing',
                    href: '/app/billing',
                    icon: CreditCard,
                },
                {
                    key: 'settings',
                    label: 'Account Settings',
                    href: '/settings/profile',
                    icon: Sliders,
                },
            ],
        },
    ];
});

const isActive = (href: string) => {
    if (href.includes('?')) {
        return currentPath.value === href || (href.endsWith('?tab=general') && currentPath.value === '/admin/settings');
    }
    const pathOnly = currentPath.value.split('?')[0];
    return pathOnly === href || pathOnly.startsWith(href + '/');
};

const isItemActive = (item: NavItem) => {
    if (item.children && item.children.length > 0) {
        return item.children.some((c) => isActive(c.href));
    }
    return isActive(item.href);
};

onMounted(() => {
    for (const section of navSections.value) {
        for (const item of section.items) {
            if (item.children?.some((c) => isActive(c.href))) {
                if (!openGroups.value.includes(item.key)) {
                    openGroups.value.push(item.key);
                }
            }
        }
    }
});
</script>

<template>
    <div class="flex h-full flex-col overflow-hidden bg-white select-none">
        <TooltipProvider :delay-duration="150" :ignore-non-keyboard-focus="true">
            <!-- ── Top Collapse Button Wrapper ──────────────────── -->
            <div class="shrink-0 border-b border-gray-100 px-5 py-3">
                <Tooltip :open="hoveredTooltip === 'collapse'">
                    <TooltipTrigger :as-child="true">
                        <button
                            type="button"
                            :class="[
                                'flex cursor-e-resize items-center gap-2 rounded-lg p-1 text-base font-semibold text-gray-700',
                                props.isCollapsed
                                    ? 'w-full justify-center'
                                    : 'w-fit',
                            ]"
                            aria-label="Toggle settings navigation"
                            @mouseenter="hoveredTooltip = 'collapse'"
                            @mouseleave="hoveredTooltip = null"
                            @click="hoveredTooltip = null; emit('toggle-collapse')"
                        >
                            <span
                                class="inline-flex shrink-0 items-center justify-center text-gray-600"
                            >
                                <PanelLeft class="h-5 w-5" />
                            </span>
                            <span
                                v-if="!props.isCollapsed"
                                class="truncate text-base font-medium text-gray-700"
                                >Navigation</span
                            >
                        </button>
                    </TooltipTrigger>
                    <TooltipContent side="right" :side-offset="2">
                        Toggle settings
                    </TooltipContent>
                </Tooltip>
            </div>

            <!-- ── Navigation List with Sections ─────────────────── -->
            <nav class="flex flex-1 flex-col gap-3 overflow-y-auto p-4">
                <div
                    v-for="(section, sectionIdx) in navSections"
                    :key="section.id"
                    class="flex flex-col gap-1"
                >
                    <!-- Divider when collapsed (between sections) -->
                    <div
                        v-if="props.isCollapsed && sectionIdx > 0"
                        class="my-1 border-t border-gray-100"
                    />

                    <!-- Section Title Header (when expanded) -->
                    <div
                        v-if="section.title && !props.isCollapsed"
                        class="px-2.5 pt-2 pb-0.5 text-[10px] font-bold tracking-wider text-gray-400 uppercase select-none"
                    >
                        {{ section.title }}
                    </div>

                    <!-- Items in this section -->
                    <ul class="flex flex-col gap-1.5">
                        <li
                            v-for="item in section.items"
                            :key="item.key"
                            :data-state="
                                item.children
                                    ? isGroupOpen(item.key)
                                        ? 'open'
                                        : 'closed'
                                    : undefined
                            "
                            class="relative"
                        >
                            <!-- Item WITH children (Collapsible trigger) -->
                            <div v-if="item.children">
                                <Tooltip :open="props.isCollapsed && hoveredTooltip === item.key">
                                    <TooltipTrigger :as-child="true">
                                        <button
                                            type="button"
                                            :aria-expanded="isGroupOpen(item.key)"
                                            :class="[
                                                'group relative flex w-full cursor-pointer items-center rounded-lg text-sm font-medium transition-colors select-none',
                                                props.isCollapsed
                                                    ? 'justify-center p-2'
                                                    : 'gap-2.5 px-2.5 py-2',
                                                isItemActive(item)
                                                    ? 'bg-system-hover font-semibold text-primary'
                                                    : 'text-text-body hover:bg-system-hover hover:text-primary',
                                            ]"
                                            @mouseenter="props.isCollapsed ? (hoveredTooltip = item.key) : null"
                                            @mouseleave="props.isCollapsed ? (hoveredTooltip = null) : null"
                                            @click="hoveredTooltip = null; toggleGroup(item.key)"
                                        >
                                            <div
                                                :class="[
                                                    'flex h-4 w-4 shrink-0 items-center justify-center',
                                                    isItemActive(item)
                                                        ? 'text-primary'
                                                        : 'group-hover:text-primary',
                                                ]"
                                            >
                                                <component
                                                    :is="item.icon"
                                                    class="h-4 w-4"
                                                />
                                            </div>

                                            <span
                                                v-if="!props.isCollapsed"
                                                class="flex-1 truncate text-left"
                                                >{{ item.label }}</span
                                            >

                                            <!-- Pin button -->
                                            <button
                                                v-if="!props.isCollapsed"
                                                type="button"
                                                :class="[
                                                    'absolute top-1/2 right-7 z-10 -translate-y-1/2 cursor-pointer rounded p-1 transition-opacity duration-200 hover:bg-system-border',
                                                    isPinned(item.key)
                                                        ? 'opacity-100'
                                                        : 'opacity-0 group-hover:opacity-100',
                                                ]"
                                                :title="
                                                    isPinned(item.key)
                                                        ? 'Unpin'
                                                        : 'Pin to top'
                                                "
                                                @click.stop="togglePin(item.key)"
                                            >
                                                <Pin
                                                    :class="[
                                                        'h-3.5 w-3.5 transition-transform',
                                                        isPinned(item.key)
                                                            ? 'fill-primary text-primary'
                                                            : 'text-system-light hover:text-primary',
                                                    ]"
                                                />
                                            </button>

                                            <!-- Chevron indicator -->
                                            <div
                                                v-if="!props.isCollapsed"
                                                class="flex shrink-0 items-center justify-center"
                                            >
                                                <ChevronRight
                                                    :class="[
                                                        'h-3.5 w-3.5 text-system-light transition-transform duration-200',
                                                        isGroupOpen(item.key)
                                                            ? 'rotate-90'
                                                            : '',
                                                    ]"
                                                />
                                            </div>
                                        </button>
                                    </TooltipTrigger>
                                    <TooltipContent
                                        v-if="props.isCollapsed"
                                        side="right"
                                        :side-offset="4"
                                    >
                                        {{ item.label }}
                                    </TooltipContent>
                                </Tooltip>

                                <!-- Collapsible Child list -->
                                <div
                                    v-if="!props.isCollapsed && isGroupOpen(item.key)"
                                    class="mt-1.5 ml-4 border-l border-system-border pl-3"
                                >
                                    <ul class="flex flex-col gap-1.5">
                                        <li
                                            v-for="child in item.children"
                                            :key="child.href"
                                            class="relative"
                                        >
                                            <span
                                                v-if="isActive(child.href)"
                                                class="absolute -left-[13px] top-1/2 z-10 h-5 w-[2px] -translate-y-1/2 rounded-full bg-primary"
                                            />
                                            <Link
                                                :href="child.href"
                                                :class="[
                                                    'block rounded-lg px-2.5 py-2 text-sm font-medium transition-colors',
                                                    isActive(child.href)
                                                        ? 'bg-system-hover font-semibold text-primary'
                                                        : 'text-text-body hover:bg-system-hover hover:text-primary',
                                                ]"
                                                @click="emit('navigate')"
                                            >
                                                {{ child.label }}
                                            </Link>
                                        </li>
                                    </ul>
                                </div>
                            </div>

                            <!-- Item WITHOUT children (Direct Link) -->
                            <div v-else>
                                <Tooltip :open="props.isCollapsed && hoveredTooltip === item.key">
                                    <TooltipTrigger :as-child="true">
                                        <Link
                                            :href="item.href"
                                            :class="[
                                                'group relative flex items-center rounded-lg text-sm font-medium transition-colors select-none',
                                                props.isCollapsed
                                                    ? 'justify-center p-2'
                                                    : 'gap-2.5 px-2.5 py-2',
                                                isItemActive(item)
                                                    ? 'bg-system-hover font-semibold text-primary'
                                                    : 'text-text-body hover:bg-system-hover hover:text-primary',
                                            ]"
                                            @mouseenter="props.isCollapsed ? (hoveredTooltip = item.key) : null"
                                            @mouseleave="props.isCollapsed ? (hoveredTooltip = null) : null"
                                            @click="hoveredTooltip = null; emit('navigate')"
                                        >
                                            <div
                                                :class="[
                                                    'flex h-4 w-4 shrink-0 items-center justify-center',
                                                    isItemActive(item)
                                                        ? 'text-primary'
                                                        : 'group-hover:text-primary',
                                                ]"
                                            >
                                                <component
                                                    :is="item.icon"
                                                    class="h-4 w-4"
                                                />
                                            </div>

                                            <span
                                                v-if="!props.isCollapsed"
                                                class="flex-1 truncate"
                                                >{{ item.label }}</span
                                            >

                                            <!-- Pin button -->
                                            <button
                                                v-if="!props.isCollapsed"
                                                type="button"
                                                :class="[
                                                    'absolute top-1/2 right-3 z-10 -translate-y-1/2 cursor-pointer rounded p-1 transition-opacity duration-200 hover:bg-gray-200/80',
                                                    isPinned(item.key)
                                                        ? 'opacity-100'
                                                        : 'opacity-0 group-hover:opacity-100',
                                                ]"
                                                :title="
                                                    isPinned(item.key)
                                                        ? 'Unpin'
                                                        : 'Pin to top'
                                                "
                                                @click.prevent.stop="togglePin(item.key)"
                                            >
                                                <Pin
                                                    :class="[
                                                        'h-3.5 w-3.5 transition-transform',
                                                        isPinned(item.key)
                                                            ? 'fill-blue-600 text-primary'
                                                            : 'text-gray-400 hover:text-primary',
                                                    ]"
                                                />
                                            </button>
                                        </Link>
                                    </TooltipTrigger>
                                    <TooltipContent
                                        v-if="props.isCollapsed"
                                        side="right"
                                        :side-offset="4"
                                    >
                                        {{ item.label }}
                                    </TooltipContent>
                                </Tooltip>
                            </div>
                        </li>
                    </ul>
                </div>
            </nav>
        </TooltipProvider>
    </div>
</template>
