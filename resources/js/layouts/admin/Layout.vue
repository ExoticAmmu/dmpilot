<script setup lang="ts">
import AdminLayout from '@/layouts/admin/AdminLayout.vue';

withDefaults(
    defineProps<{
        noPadding?: boolean;
    }>(),
    {
        noPadding: false,
    }
);
</script>

<template>
    <AdminLayout :no-padding="noPadding">
        <slot />
    </AdminLayout>
</template>
