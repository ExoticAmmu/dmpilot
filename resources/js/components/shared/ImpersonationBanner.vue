<script setup lang="ts">
import { usePage, router } from '@inertiajs/vue3';
import { computed } from 'vue';
import { ShieldAlert, LogOut } from '@lucide/vue';

const page = usePage<any>();
const isImpersonating = computed(() => page.props.auth?.is_impersonating);
const currentUser = computed(() => page.props.auth?.user);

const leaveImpersonation = () => {
    router.post('/impersonate/leave');
};
</script>

<template>
    <div
        v-if="isImpersonating"
        class="relative z-50 flex items-center justify-between bg-amber-500 px-4 py-2 text-xs font-bold text-slate-950 shadow-md"
    >
        <div class="flex items-center gap-2">
            <ShieldAlert class="h-4 w-4 text-slate-950" />
            <span>
                Impersonation Session Active: Viewing as
                <u>{{ currentUser?.name }}</u> ({{ currentUser?.email }})
            </span>
        </div>
        <button
            @click="leaveImpersonation"
            class="inline-flex cursor-pointer items-center gap-1 rounded-lg bg-slate-950 px-3 py-1 text-xs text-white transition-colors hover:bg-slate-900"
        >
            <LogOut class="h-3.5 w-3.5" />
            Exit Impersonation
        </button>
    </div>
</template>
