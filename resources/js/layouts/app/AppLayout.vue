<script setup lang="ts">
import AppShell from '@/layouts/AppShell.vue';
import type { BreadcrumbItem } from '@/types';

withDefaults(
    defineProps<{
        breadcrumbs?: BreadcrumbItem[];
        noPadding?: boolean;
    }>(),
    {
        breadcrumbs: () => [],
        noPadding: false,
    }
);
</script>

<template>
    <AppShell :no-padding="noPadding">
        <slot />
    </AppShell>
</template>
