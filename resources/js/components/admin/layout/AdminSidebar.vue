<script setup lang="ts">
import { ref } from 'vue';
import AdminSidebarNav from '@/components/admin/layout/AdminSidebarNav.vue';
import { X } from '@lucide/vue';

const props = defineProps<{
    isOpen?: boolean;
}>();

const emit = defineEmits<{
    (e: 'close'): void;
}>();

const isCollapsed = ref(false);
</script>

<template>
    <!-- Desktop: Collapsible sidebar (260px expanded, 64px collapsed) -->
    <aside
        :class="[
            'hidden shrink-0 flex-col overflow-hidden border-r border-gray-200 bg-white transition-[width] duration-200 ease-in-out md:flex',
            isCollapsed ? 'w-16' : 'w-[260px]',
        ]"
    >
        <AdminSidebarNav
            :is-collapsed="isCollapsed"
            @toggle-collapse="isCollapsed = !isCollapsed"
        />
    </aside>

    <!-- Mobile: slide-in drawer -->
    <Transition
        enter-active-class="transition-transform duration-200 ease-out"
        enter-from-class="-translate-x-full"
        enter-to-class="translate-x-0"
        leave-active-class="transition-transform duration-200 ease-in"
        leave-from-class="translate-x-0"
        leave-to-class="-translate-x-full"
    >
        <aside
            v-if="props.isOpen"
            class="fixed inset-y-0 left-0 z-30 flex w-64 flex-col overflow-hidden border-r border-gray-200 bg-white shadow-xl md:hidden"
        >
            <div
                class="flex h-12 shrink-0 items-center justify-between border-b border-gray-100 px-3.5"
            >
                <span class="text-sm font-semibold text-gray-700"
                    >Navigation</span
                >
                <button
                    @click="emit('close')"
                    class="cursor-pointer rounded-lg p-1 text-gray-400 transition-colors hover:bg-gray-100 hover:text-gray-700"
                    aria-label="Close navigation"
                >
                    <X class="h-4 w-4" />
                </button>
            </div>
            <AdminSidebarNav
                @navigate="emit('close')"
                @toggle-collapse="emit('close')"
            />
        </aside>
    </Transition>
</template>
