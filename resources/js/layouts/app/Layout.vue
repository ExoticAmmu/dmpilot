<script setup lang="ts">
import AppLayout from '@/layouts/app/AppLayout.vue';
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
    <AppLayout :breadcrumbs="breadcrumbs" :no-padding="noPadding">
        <slot />
    </AppLayout>
</template>
