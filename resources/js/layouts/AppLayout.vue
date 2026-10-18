<script setup lang="ts">
import AppLayout from '@/layouts/app/AppLayout.vue';
import type { BreadcrumbItem } from '@/types';

defineProps<{
    breadcrumbs?: BreadcrumbItem[];
    noPadding?: boolean;
}>();
</script>

<template>
    <AppLayout :breadcrumbs="breadcrumbs" :no-padding="noPadding">
        <slot />
    </AppLayout>
</template>
