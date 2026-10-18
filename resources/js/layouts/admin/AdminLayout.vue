<script setup lang="ts">
import AdminHeader from '@/components/admin/layout/AdminHeader.vue';
import AdminSidebar from '@/components/admin/layout/AdminSidebar.vue';
import ImpersonationBanner from '@/components/shared/ImpersonationBanner.vue';
import { ref } from 'vue';

const props = withDefaults(
    defineProps<{
        noPadding?: boolean;
    }>(),
    {
        noPadding: false,
    }
);

const sidebarOpen = ref(false);
</script>

<template>
    <ImpersonationBanner />
    <div class="flex h-screen flex-col bg-[#f3f5fa] tracking-[0.02em]">
        <AdminHeader @toggle-sidebar="sidebarOpen = !sidebarOpen" />
        <div class="relative flex flex-1 overflow-hidden">
            <!-- Mobile overlay -->
            <Transition
                enter-active-class="transition-opacity duration-300 ease-out"
                enter-from-class="opacity-0"
                enter-to-class="opacity-100"
                leave-active-class="transition-opacity duration-200 ease-in"
                leave-from-class="opacity-100"
                leave-to-class="opacity-0"
            >
                <div
                    v-if="sidebarOpen"
                    class="fixed inset-0 z-20 bg-black/40 md:hidden"
                    @click="sidebarOpen = false"
                />
            </Transition>
            <AdminSidebar :is-open="sidebarOpen" @close="sidebarOpen = false" />
            <main
                :class="[
                    'flex-1 bg-[#f3f5fa]',
                    props.noPadding
                        ? 'flex flex-col overflow-hidden p-0'
                        : 'overflow-y-auto px-8 pt-8 pb-16',
                ]"
            >
                <slot />
            </main>
        </div>
    </div>
</template>
