<script setup lang="ts">
import { ref, computed } from 'vue';
import { Head, Link, usePage } from '@inertiajs/vue3';
import {
    Image as ImageIcon,
    Info,
    DollarSign,
    ShoppingCart,
    Users,
    TrendingUp,
    Globe,
    BarChart3,
    Plus,
    Minus,
    RotateCcw,
    Check,
} from '@lucide/vue';
import AdminLayout from '@/layouts/admin/AdminLayout.vue';

interface MetricData {
    totalRevenue?: number;
    totalOrders?: number;
    totalCustomers?: number;
    avgOrderValue?: number;
}

interface ChartItem {
    name: string;
    revenue: number;
}

interface RecentOrder {
    id: number;
    orderNumber: string;
    customerName: string;
    total: number;
    status: string;
    date: string;
}

interface TopProduct {
    id: number;
    title: string;
    subtitle: string;
    sold: number;
    price: number;
    thumbnail?: string | null;
}

interface ActivityItem {
    id: string;
    title: string;
    description: string;
    time: string;
    type: string;
    created_at: string;
}

const props = withDefaults(
    defineProps<{
        metrics?: MetricData;
        chartData?: ChartItem[];
        recentOrders?: RecentOrder[];
        topProducts?: TopProduct[];
        activities?: ActivityItem[];
        checklist?: {
            setupPages: boolean;
            addDetails: boolean;
            addFirstProduct: boolean;
            setupPayments: boolean;
        };
        stats?: {
            totalUsers?: number;
            totalWorkspaces?: number;
            totalInstagramAccounts?: number;
            totalAutomations?: number;
        };
    }>(),
    {
        metrics: () => ({
            totalRevenue: 0,
            totalOrders: 0,
            totalCustomers: 0,
            avgOrderValue: 0,
        }),
        chartData: () => [
            { name: 'Week 1', revenue: 0 },
            { name: 'Week 2', revenue: 0 },
            { name: 'Week 3', revenue: 0 },
            { name: 'Week 4', revenue: 0 },
            { name: 'Week 5', revenue: 0 },
        ],
        recentOrders: () => [],
        topProducts: () => [],
        activities: () => [],
        checklist: () => ({
            setupPages: true,
            addDetails: true,
            addFirstProduct: true,
            setupPayments: false,
        }),
    },
);

const page = usePage<any>();
const user = computed(() => page.props.auth?.user);
const userName = computed(() => user.value?.name || 'Admin User');
const userInitial = computed(() =>
    userName.value.trim().charAt(0).toUpperCase() || 'A',
);

const timeOfDay = computed(() => {
    const hour = new Date().getHours();
    if (hour < 12) {
        return 'morning';
    }
    if (hour < 18) {
        return 'afternoon';
    }
    return 'evening';
});

const formatCurrency = (val: number | undefined) => {
    return '$' + (Number(val) || 0).toFixed(2);
};

// SVG Chart calculation
const chartWeeks = computed(() => {
    if (props.chartData && props.chartData.length > 0) {
        return props.chartData;
    }
    return [
        { name: 'Week 1', revenue: 0 },
        { name: 'Week 2', revenue: 0 },
        { name: 'Week 3', revenue: 0 },
        { name: 'Week 4', revenue: 0 },
        { name: 'Week 5', revenue: 0 },
    ];
});

const maxRevenue = computed(() => {
    const max = Math.max(...chartWeeks.value.map((w) => w.revenue));
    return max > 0 ? max * 1.2 : 1.0;
});

const yTicks = computed(() => {
    const max = maxRevenue.value;
    return [
        { label: formatCurrency(max), val: max },
        { label: formatCurrency(max * 0.8), val: max * 0.8 },
        { label: formatCurrency(max * 0.6), val: max * 0.6 },
        { label: formatCurrency(max * 0.4), val: max * 0.4 },
        { label: formatCurrency(max * 0.2), val: max * 0.2 },
        { label: '$0', val: 0 },
    ];
});

// Chart coordinates (viewBox 0 0 500 180)
const chartPoints = computed(() => {
    const points = chartWeeks.value;
    const n = points.length;
    if (n === 0) {
        return [];
    }
    const width = 500;
    const height = 180;
    const topMargin = 20;
    const max = maxRevenue.value || 1;

    return points.map((p, idx) => {
        const x = (idx / (n - 1 || 1)) * width;
        const normalizedY = p.revenue / max;
        const y = height - normalizedY * (height - topMargin);
        return { x, y, name: p.name, revenue: p.revenue };
    });
});

const chartPath = computed(() => {
    const pts = chartPoints.value;
    if (pts.length === 0) {
        return '';
    }
    return pts.reduce(
        (acc, pt, i) => (i === 0 ? `M ${pt.x},${pt.y}` : `${acc} L ${pt.x},${pt.y}`),
        '',
    );
});

const hoveredPoint = ref<{ x: number; y: number; name: string; revenue: number } | null>(null);

// Checklist items
const checklistItems = computed(() => [
    { label: 'Platform Workspaces Active', done: props.checklist.setupPages, href: '/admin/workspaces' },
    { label: 'Instagram Graph API Webhooks', done: props.checklist.addDetails, href: '/admin/webhooks' },
    { label: 'Subscription Plans Configured', done: props.checklist.addFirstProduct, href: '/admin/plans' },
    { label: 'Payment Gateway Webhooks Live', done: props.checklist.setupPayments, href: '/admin/settings' },
]);

// Activities Filter
type ActivityFilter = 'all' | 'today' | 'yesterday' | 'week';
const currentFilter = ref<ActivityFilter>('all');

const filteredActivities = computed(() => {
    if (currentFilter.value === 'all') {
        return props.activities;
    }
    const now = new Date();
    const todayStr = now.toISOString().slice(0, 10);
    const yesterday = new Date(now.getTime() - 24 * 60 * 60 * 1000);
    const yesterdayStr = yesterday.toISOString().slice(0, 10);
    const weekAgo = new Date(now.getTime() - 7 * 24 * 60 * 60 * 1000);

    return props.activities.filter((act) => {
        const actDate = new Date(act.created_at);
        const actDateStr = act.created_at.slice(0, 10);

        if (currentFilter.value === 'today') {
            return actDateStr === todayStr;
        }
        if (currentFilter.value === 'yesterday') {
            return actDateStr === yesterdayStr;
        }
        if (currentFilter.value === 'week') {
            return actDate >= weekAgo;
        }
        return true;
    });
});

// Heat map controls
const heatMapTab = ref<'map' | 'bar'>('map');
const mapZoom = ref<number>(1);
</script>

<template>
    <Head title="Admin Dashboard" />
    <AdminLayout>
        <!-- ── Main Dashboard Layout ──────────────────────────── -->
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-[1fr_280px] xl:grid-cols-[1fr_300px]">
            <!-- ── Main Content Column ────────────────────────── -->
            <div class="min-w-0 flex flex-col space-y-6">
                <!-- User Greeting Header -->
                <div>
                    <div class="flex items-center gap-3">
                        <span class="relative flex size-8 shrink-0 items-center justify-center overflow-hidden rounded-full bg-blue-50 text-base font-bold text-primary">
                            <span class="flex h-full w-full items-center justify-center rounded-full bg-blue-50 text-base font-bold text-primary">
                                {{ userInitial }}
                            </span>
                        </span>
                        <div>
                            <h4 class="text-base font-semibold text-gray-900">
                                Good {{ timeOfDay }}, {{ userName }} 👋🏻
                            </h4>
                            <p class="text-xs text-gray-500">
                                Welcome to DMPilot
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Period Hint -->
                <div class="-mt-2 flex items-center justify-start gap-1 text-xs text-gray-500">
                    <Info class="h-4 w-4 text-gray-400" />
                    <span>Last 30 Days</span>
                </div>

                <!-- 4 Stat Widgets -->
                <div class="grid grid-cols-2 gap-3.5 sm:grid-cols-4">
                    <!-- Total Revenue -->
                    <div class="rounded-xl border border-gray-200/80 bg-white p-4 shadow-2xs transition-shadow hover:shadow-xs">
                        <Link href="/admin/subscriptions" class="block no-underline">
                            <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-blue-50 text-primary">
                                <DollarSign class="h-5 w-5" />
                            </div>
                            <div class="mt-3">
                                <h3 class="text-xs font-medium text-gray-500">
                                    <span>Total Revenue</span>
                                </h3>
                                <span class="mt-0.5 block text-base font-bold text-gray-900 sm:text-lg">
                                    {{ formatCurrency(props.metrics.totalRevenue) }}
                                </span>
                            </div>
                        </Link>
                    </div>

                    <!-- Total Subscriptions -->
                    <div class="rounded-xl border border-gray-200/80 bg-white p-4 shadow-2xs transition-shadow hover:shadow-xs">
                        <Link href="/admin/subscriptions" class="block no-underline">
                            <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-amber-50 text-amber-600">
                                <ShoppingCart class="h-5 w-5" />
                            </div>
                            <div class="mt-3">
                                <h3 class="text-xs font-medium text-gray-500">
                                    <span>Total Subscriptions</span>
                                </h3>
                                <span class="mt-0.5 block text-base font-bold text-gray-900 sm:text-lg">
                                    {{ props.metrics.totalOrders ?? 0 }}
                                </span>
                            </div>
                        </Link>
                    </div>

                    <!-- Total Users -->
                    <div class="rounded-xl border border-gray-200/80 bg-white p-4 shadow-2xs transition-shadow hover:shadow-xs">
                        <Link href="/admin/users" class="block no-underline">
                            <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-emerald-50 text-emerald-600">
                                <Users class="h-5 w-5" />
                            </div>
                            <div class="mt-3">
                                <h3 class="text-xs font-medium text-gray-500">
                                    <span>Total Users</span>
                                </h3>
                                <span class="mt-0.5 block text-base font-bold text-gray-900 sm:text-lg">
                                    {{ props.metrics.totalCustomers ?? 0 }}
                                </span>
                            </div>
                        </Link>
                    </div>

                    <!-- Avg. Subscription Value -->
                    <div class="rounded-xl border border-gray-200/80 bg-white p-4 shadow-2xs">
                        <div class="block">
                            <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-purple-50 text-purple-600">
                                <TrendingUp class="h-5 w-5" />
                            </div>
                            <div class="mt-3">
                                <h3 class="text-xs font-medium text-gray-500">
                                    <span>Avg. Subscription Value</span>
                                </h3>
                                <span class="mt-0.5 block text-base font-bold text-gray-900 sm:text-lg">
                                    {{ formatCurrency(props.metrics.avgOrderValue) }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Revenue Overview Chart Card -->
                <div class="rounded-xl border border-gray-200/80 bg-white p-5 shadow-2xs">
                    <div class="mb-4">
                        <h3 class="text-sm font-semibold text-gray-900">
                            Revenue Overview
                        </h3>
                    </div>
                    <div style="height: 220px;" class="relative flex">
                        <!-- Y-axis values -->
                        <div class="flex flex-col justify-between pr-3 text-right text-[10px] text-gray-400 select-none" style="height: 180px;">
                            <span v-for="tick in yTicks" :key="tick.label">{{ tick.label }}</span>
                        </div>

                        <!-- SVG Canvas -->
                        <div class="relative flex-1">
                            <svg
                                class="h-[180px] w-full overflow-visible"
                                viewBox="0 0 500 180"
                                preserveAspectRatio="none"
                            >
                                <!-- Horizontal Grid Lines -->
                                <line x1="0" y1="20" x2="500" y2="20" stroke="#f1f5f9" stroke-width="1" />
                                <line x1="0" y1="52" x2="500" y2="52" stroke="#f1f5f9" stroke-width="1" />
                                <line x1="0" y1="84" x2="500" y2="84" stroke="#f1f5f9" stroke-width="1" />
                                <line x1="0" y1="116" x2="500" y2="116" stroke="#f1f5f9" stroke-width="1" />
                                <line x1="0" y1="148" x2="500" y2="148" stroke="#f1f5f9" stroke-width="1" />
                                <line x1="0" y1="180" x2="500" y2="180" stroke="#e2e8f0" stroke-width="1" />

                                <!-- Chart Polyline -->
                                <path
                                    :d="chartPath"
                                    fill="none"
                                    stroke="#017EF3"
                                    stroke-width="2.5"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                />

                                <!-- Interactive Data points -->
                                <circle
                                    v-for="pt in chartPoints"
                                    :key="pt.name"
                                    :cx="pt.x"
                                    :cy="pt.y"
                                    r="3.5"
                                    class="cursor-pointer fill-[#017EF3] stroke-white transition-all hover:scale-150"
                                    stroke-width="2"
                                    @mouseenter="hoveredPoint = pt"
                                    @mouseleave="hoveredPoint = null"
                                />
                            </svg>

                            <!-- Chart hover tooltip -->
                            <div
                                v-if="hoveredPoint"
                                class="pointer-events-none absolute z-50 rounded bg-white px-3 py-2 text-xs text-gray-700 shadow-md border border-gray-200/80"
                                :style="{
                                    left: `${(hoveredPoint.x / 500) * 100}%`,
                                    top: `${Math.max(10, hoveredPoint.y - 65)}px`,
                                    transform: 'translateX(-50%)'
                                }"
                            >
                                <div class="font-semibold text-[#2F3448] mb-1">{{ hoveredPoint.name }}</div>
                                <div class="flex items-center gap-1.5">
                                    <span class="inline-block h-2 w-2 rounded-full bg-[#017EF3]"></span>
                                    <span>Revenue: <strong>{{ formatCurrency(hoveredPoint.revenue) }}</strong></span>
                                </div>
                            </div>

                            <!-- X-axis labels -->
                            <div class="mt-3 flex justify-between text-[11px] text-gray-400">
                                <span v-for="w in chartWeeks" :key="w.name">{{ w.name }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Subscriptions & Top Subscription Plans Grid -->
                <div class="mt-6 grid grid-cols-1 gap-6 xl:grid-cols-2">
                    <!-- Recent Subscriptions -->
                    <div class="flex flex-col justify-between rounded-xl border border-gray-200/80 bg-white p-5 shadow-2xs">
                        <div class="flex items-center justify-between border-b border-gray-100 pb-3">
                            <h3 class="text-sm font-semibold text-gray-900">Recent Subscriptions</h3>
                            <Link class="text-xs font-medium text-gray-500 transition-colors hover:text-gray-900" href="/admin/subscriptions">
                                View All
                            </Link>
                        </div>
                        <div class="flex-1 py-10">
                            <div v-if="!props.recentOrders || props.recentOrders.length === 0" class="flex items-center justify-center text-sm text-gray-400">
                                No subscriptions yet.
                            </div>
                            <div v-else class="divide-y divide-gray-50">
                                <div
                                    v-for="ord in props.recentOrders"
                                    :key="ord.id"
                                    class="flex items-center justify-between py-2 text-xs"
                                >
                                    <div>
                                        <p class="font-medium text-gray-800">#{{ ord.orderNumber }}</p>
                                        <p class="text-[11px] text-gray-400">{{ ord.customerName }}</p>
                                    </div>
                                    <div class="text-right">
                                        <p class="font-semibold text-gray-900">{{ formatCurrency(ord.total) }}</p>
                                        <p class="text-[10px] uppercase text-emerald-600">{{ ord.status }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Top Subscription Plans -->
                    <div class="flex flex-col justify-between rounded-xl border border-gray-200/80 bg-white p-5 shadow-2xs">
                        <div class="flex items-center justify-between border-b border-gray-100 pb-3">
                            <h3 class="text-sm font-semibold text-gray-900">Top Subscription Plans</h3>
                            <Link class="text-xs font-medium text-gray-500 transition-colors hover:text-gray-900" href="/admin/plans">
                                View All
                            </Link>
                        </div>
                        <div class="flex-1 py-4">
                            <ul v-if="props.topProducts && props.topProducts.length > 0" class="divide-y divide-gray-50">
                                <li v-for="prod in props.topProducts.slice(0, 3)" :key="prod.id">
                                    <Link class="no-underline flex items-center justify-between py-2.5 px-1 rounded-lg transition-colors hover:bg-gray-50/60" href="/admin/plans">
                                        <div class="flex items-center gap-3 min-w-0">
                                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-gray-100 text-gray-400 overflow-hidden">
                                                <img v-if="prod.thumbnail" :src="prod.thumbnail" :alt="prod.title" class="h-full w-full object-cover">
                                                <ImageIcon v-else class="h-4 w-4" />
                                            </div>
                                            <div class="min-w-0">
                                                <div class="truncate text-xs font-medium text-gray-900" :title="prod.title">
                                                    {{ prod.title }}
                                                </div>
                                                <div class="text-[11px] text-gray-400">
                                                    {{ prod.subtitle }}
                                                </div>
                                            </div>
                                        </div>
                                        <div class="shrink-0 text-right">
                                            <div class="text-xs font-bold text-gray-900">
                                                {{ prod.sold }} Active
                                            </div>
                                            <div class="text-[11px] text-gray-400">
                                                {{ formatCurrency(prod.price) }}
                                            </div>
                                        </div>
                                    </Link>
                                </li>
                            </ul>
                            <div v-else class="py-10 text-center text-sm text-gray-400">
                                No plans found.
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Global Activity Map Section -->
                <div class="mt-6">
                    <div class="relative rounded-xl border border-gray-200/80 bg-white p-5 shadow-2xs">
                        <div class="flex items-center justify-between border-b border-gray-100 pb-3">
                            <h3 class="text-sm font-semibold text-gray-900">
                                Global Activity Map
                            </h3>
                            <div>
                                <div class="flex items-center rounded-lg bg-gray-100 p-0.5">
                                    <button
                                        type="button"
                                        :class="[
                                            'cursor-pointer rounded-md p-1.5 transition-colors',
                                            heatMapTab === 'map' ? 'bg-white shadow-xs text-primary font-semibold' : 'text-gray-400 hover:text-gray-600'
                                        ]"
                                        title="Map View"
                                        @click="heatMapTab = 'map'"
                                    >
                                        <Globe class="h-4 w-4" />
                                    </button>
                                    <button
                                        type="button"
                                        :class="[
                                            'cursor-pointer rounded-md p-1.5 transition-colors',
                                            heatMapTab === 'bar' ? 'bg-white shadow-xs text-primary font-semibold' : 'text-gray-400 hover:text-gray-600'
                                        ]"
                                        title="Bar Chart View"
                                        @click="heatMapTab = 'bar'"
                                    >
                                        <BarChart3 class="h-4 w-4" />
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="relative overflow-hidden p-0">
                            <!-- Action Zoom Buttons -->
                            <div class="absolute top-4 right-4 z-10 flex flex-col gap-1">
                                <button
                                    type="button"
                                    class="inline-flex h-8 w-8 cursor-pointer items-center justify-center rounded-md border border-gray-200/80 bg-white/90 p-1 text-gray-700 shadow-xs backdrop-blur-xs transition-all hover:bg-gray-100 focus:outline-none"
                                    title="Zoom In"
                                    @click="mapZoom = Math.min(mapZoom + 0.25, 2.5)"
                                >
                                    <Plus class="h-3.5 w-3.5" />
                                </button>
                                <button
                                    type="button"
                                    class="inline-flex h-8 w-8 cursor-pointer items-center justify-center rounded-md border border-gray-200/80 bg-white/90 p-1 text-gray-700 shadow-xs backdrop-blur-xs transition-all hover:bg-gray-100 focus:outline-none"
                                    title="Zoom Out"
                                    @click="mapZoom = Math.max(mapZoom - 0.25, 0.75)"
                                >
                                    <Minus class="h-3.5 w-3.5" />
                                </button>
                                <button
                                    type="button"
                                    class="inline-flex h-8 w-8 cursor-pointer items-center justify-center rounded-md border border-gray-200/80 bg-white/90 p-1 text-gray-700 shadow-xs backdrop-blur-xs transition-all hover:bg-gray-100 focus:outline-none"
                                    title="Reset Zoom"
                                    @click="mapZoom = 1"
                                >
                                    <RotateCcw class="h-3.5 w-3.5" />
                                </button>
                            </div>

                            <!-- Heat Map Canvas / SVG -->
                            <div class="flex items-center justify-center py-16 bg-slate-50/50 min-h-[300px]">
                                <div v-if="heatMapTab === 'map'" class="text-center transition-transform duration-200" :style="{ transform: `scale(${mapZoom})` }">
                                    <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-blue-50 text-primary mb-3">
                                        <Globe class="h-8 w-8" />
                                    </div>
                                    <p class="text-xs font-medium text-gray-600">Global Workspace & Customer Distribution</p>
                                    <p class="text-[11px] text-gray-400 mt-0.5">Platform activity will display geographically as new accounts and webhooks connect.</p>
                                </div>
                                <div v-else class="text-center py-8">
                                    <p class="text-xs text-gray-400">No regional breakdown data available yet.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ── Sidebar Column ──────────────────────────────── -->
            <div class="w-full">
                <div class="rounded-xl border border-gray-200/80 bg-white p-5 shadow-2xs space-y-6">
                    <!-- Onboarding Checklist -->
                    <div>
                        <h3 class="text-sm font-semibold text-gray-900 mb-3.5">
                            Onboarding Checklist
                        </h3>
                        <div class="space-y-3">
                            <Link
                                v-for="item in checklistItems"
                                :key="item.label"
                                :href="item.href"
                                :class="[
                                    'flex items-center gap-2.5 text-xs no-underline transition-colors group',
                                    item.done ? 'text-gray-700 hover:text-gray-900' : 'text-gray-500 hover:text-gray-700'
                                ]"
                            >
                                <span
                                    v-if="item.done"
                                    class="flex h-4 w-4 shrink-0 items-center justify-center rounded-full bg-slate-800 text-white"
                                >
                                    <Check class="h-3 w-3" />
                                </span>
                                <span
                                    v-else
                                    class="flex h-4 w-4 shrink-0 rounded-full border border-dashed border-gray-300 group-hover:border-gray-400"
                                />
                                <div class="font-medium">
                                    {{ item.label }}
                                </div>
                            </Link>
                        </div>
                    </div>

                    <!-- Recent Activities -->
                    <div class="pt-5 border-t border-gray-100">
                        <div>
                            <h4 class="text-sm font-semibold text-gray-900">
                                Recent Activities
                            </h4>
                            <p class="text-[11px] text-gray-400 mt-0.5">
                                {{ filteredActivities.length }} new activities
                            </p>
                            <div class="mt-3 flex items-center gap-1 border-b border-gray-100 pb-3">
                                <button
                                    type="button"
                                    :class="[
                                        'cursor-pointer rounded-md px-2 py-1 text-[11px] font-medium transition-colors',
                                        currentFilter === 'all'
                                            ? 'bg-gray-100 font-semibold text-gray-900'
                                            : 'text-gray-500 hover:text-gray-900',
                                    ]"
                                    @click="currentFilter = 'all'"
                                >
                                    All
                                </button>
                                <button
                                    type="button"
                                    :class="[
                                        'cursor-pointer rounded-md px-2 py-1 text-[11px] font-medium transition-colors',
                                        currentFilter === 'today'
                                            ? 'bg-gray-100 font-semibold text-gray-900'
                                            : 'text-gray-500 hover:text-gray-900',
                                    ]"
                                    @click="currentFilter = 'today'"
                                >
                                    Today
                                </button>
                                <button
                                    type="button"
                                    :class="[
                                        'cursor-pointer rounded-md px-2 py-1 text-[11px] font-medium transition-colors',
                                        currentFilter === 'yesterday'
                                            ? 'bg-gray-100 font-semibold text-gray-900'
                                            : 'text-gray-500 hover:text-gray-900',
                                    ]"
                                    @click="currentFilter = 'yesterday'"
                                >
                                    Yesterday
                                </button>
                                <button
                                    type="button"
                                    :class="[
                                        'cursor-pointer rounded-md px-2 py-1 text-[11px] font-medium transition-colors',
                                        currentFilter === 'week'
                                            ? 'bg-gray-100 font-semibold text-gray-900'
                                            : 'text-gray-500 hover:text-gray-900',
                                    ]"
                                    @click="currentFilter = 'week'"
                                >
                                    This Week
                                </button>
                            </div>
                        </div>

                        <!-- Activity List / Empty State -->
                        <div class="py-10 text-center">
                            <template v-if="filteredActivities.length > 0">
                                <div class="space-y-3 text-left">
                                    <div
                                        v-for="act in filteredActivities"
                                        :key="act.id"
                                        class="text-xs"
                                    >
                                        <p class="font-medium text-gray-800">{{ act.title }}</p>
                                        <p class="text-[11px] text-gray-400">{{ act.description }} • {{ act.time }}</p>
                                    </div>
                                </div>
                            </template>
                            <template v-else>
                                <div class="py-6 text-center text-xs text-gray-400">
                                    No activity found.
                                </div>
                            </template>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
