<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import {
    BarChart3,
    CreditCard,
    GitFork,
    LayoutGrid,
    MessageSquare,
    Radio,
    Shield,
    Users,
    Zap,
} from '@lucide/vue';
import AppLogo from '@/components/AppLogo.vue';
import NavMain from '@/components/NavMain.vue';
import NavUser from '@/components/NavUser.vue';
import {
    Sidebar,
    SidebarContent,
    SidebarFooter,
    SidebarHeader,
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
} from '@/components/ui/sidebar';
import { dashboard } from '@/routes';
import type { NavItem } from '@/types';

const mainNavItems: NavItem[] = [
    {
        title: 'Dashboard',
        href: '/app/dashboard',
        icon: LayoutGrid,
    },
    {
        title: 'Direct Inbox',
        href: '/app/inbox',
        icon: MessageSquare,
    },
    {
        title: 'Visual Flows',
        href: '/app/flows',
        icon: GitFork,
    },
    {
        title: 'Contacts & CRM',
        href: '/app/contacts',
        icon: Users,
    },
    {
        title: 'Connected Accounts',
        href: '/app/growth',
        icon: Zap,
    },
    {
        title: 'Broadcasts',
        href: '/app/broadcasts',
        icon: Radio,
    },
    {
        title: 'Analytics',
        href: '/app/analytics',
        icon: BarChart3,
    },
    {
        title: 'Plans & Billing',
        href: '/app/billing',
        icon: CreditCard,
    },
    {
        title: 'Team Members',
        href: '/app/team',
        icon: Shield,
    },
];
</script>

<template>
    <Sidebar collapsible="icon" variant="inset">
        <SidebarHeader>
            <SidebarMenu>
                <SidebarMenuItem>
                    <SidebarMenuButton size="lg" as-child>
                        <Link :href="dashboard()">
                            <AppLogo />
                        </Link>
                    </SidebarMenuButton>
                </SidebarMenuItem>
            </SidebarMenu>
        </SidebarHeader>

        <SidebarContent>
            <NavMain :items="mainNavItems" />
        </SidebarContent>

        <SidebarFooter>
            <NavUser />
        </SidebarFooter>
    </Sidebar>
    <slot />
</template>
