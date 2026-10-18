<script setup lang="ts">
import { ref, computed, onMounted, onUnmounted } from 'vue';
import { router } from '@inertiajs/vue3';
import {
    Search,
    MessageSquare,
    Workflow,
    Users,
    Camera,
    Radio,
    BarChart3,
    CreditCard,
    Settings,
    Shield
} from '@lucide/vue';

const isOpen = ref(false);
const searchQuery = ref('');

const commands = [
    { name: 'Open Inbox', category: 'Navigation', icon: MessageSquare, url: '/app/inbox', shortcut: 'G I' },
    { name: 'View Automations & Flows', category: 'Navigation', icon: Workflow, url: '/app/flows', shortcut: 'G F' },
    { name: 'CRM Contacts', category: 'Navigation', icon: Users, url: '/app/contacts', shortcut: 'G C' },
    { name: 'Connected Instagram Accounts', category: 'Navigation', icon: Camera, url: '/app/instagram' },
    { name: 'Broadcasts', category: 'Navigation', icon: Radio, url: '/app/broadcasts' },
    { name: 'Analytics & Reporting', category: 'Navigation', icon: BarChart3, url: '/app/analytics' },
    { name: 'Billing & Plans', category: 'Settings', icon: CreditCard, url: '/app/billing' },
    { name: 'General Settings', category: 'Settings', icon: Settings, url: '/app/settings/profile' },
    { name: 'Admin Dashboard (Operator Mode)', category: 'Admin', icon: Shield, url: '/admin/dashboard' }
];

const filteredCommands = computed(() => {
    if (!searchQuery.value.trim()) return commands;
    const q = searchQuery.value.toLowerCase();
    return commands.filter((cmd) => cmd.name.toLowerCase().includes(q) || cmd.category.toLowerCase().includes(q));
});

const executeCommand = (cmd: (typeof commands)[0]) => {
    isOpen.value = false;
    searchQuery.value = '';
    router.visit(cmd.url);
};

const handleKeyDown = (e: KeyboardEvent) => {
    if ((e.metaKey || e.ctrlKey) && e.key === 'k') {
        e.preventDefault();
        isOpen.value = !isOpen.value;
    }
    if (e.key === 'Escape' && isOpen.value) {
        isOpen.value = false;
    }
};

onMounted(() => {
    window.addEventListener('keydown', handleKeyDown);
});

onUnmounted(() => {
    window.removeEventListener('keydown', handleKeyDown);
});

defineExpose({
    open: () => {
        isOpen.value = true;
    },
    close: () => {
        isOpen.value = false;
    }
});
</script>

<template>
    <div v-if="isOpen" class="fixed inset-0 z-50 flex items-start justify-center pt-20 sm:pt-28">
        <!-- Backdrop -->
        <div class="fixed inset-0 bg-black/50 backdrop-blur-sm transition-opacity" @click="isOpen = false"></div>

        <!-- Modal Box -->
        <div class="relative w-full max-w-lg overflow-hidden rounded-[var(--radius-lg)] border border-[var(--border)] bg-[var(--surface)] shadow-2xl">
            <!-- Search Input Header -->
            <div class="flex items-center border-b border-[var(--border)] px-4">
                <Search class="h-4 w-4 text-[var(--text-muted)]" />
                <input
                    v-model="searchQuery"
                    type="text"
                    placeholder="Search commands, flows, contacts, or pages... (Esc to exit)"
                    class="h-12 w-full bg-transparent px-3 text-sm text-[var(--text)] outline-none placeholder:text-[var(--text-muted)]"
                    autofocus
                />
                <span class="rounded bg-[var(--surface-2)] px-1.5 py-0.5 text-[10px] font-semibold text-[var(--text-muted)] border border-[var(--border)]">ESC</span>
            </div>

            <!-- Command List -->
            <div class="max-h-80 overflow-y-auto p-2">
                <div v-if="filteredCommands.length === 0" class="p-6 text-center text-xs text-[var(--text-muted)]">
                    No matching results found for "{{ searchQuery }}"
                </div>
                <div
                    v-for="(cmd, idx) in filteredCommands"
                    :key="idx"
                    @click="executeCommand(cmd)"
                    class="flex cursor-pointer items-center justify-between rounded-[var(--radius-md)] px-3 py-2 text-xs font-medium text-[var(--text)] transition hover:bg-[var(--brand)]/10 hover:text-[var(--brand)]"
                >
                    <div class="flex items-center gap-3">
                        <component :is="cmd.icon" class="h-4 w-4 text-[var(--text-muted)] group-hover:text-[var(--brand)]" />
                        <span>{{ cmd.name }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="text-[10px] text-[var(--text-muted)]">{{ cmd.category }}</span>
                        <span v-if="cmd.shortcut" class="rounded bg-[var(--surface-2)] px-1.5 py-0.5 text-[10px] font-mono text-[var(--text-muted)]">
                            {{ cmd.shortcut }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Footer Hints -->
            <div class="flex items-center justify-between border-t border-[var(--border)] bg-[var(--surface-2)] px-4 py-2 text-[11px] text-[var(--text-muted)]">
                <span>Navigation & Actions</span>
                <span class="font-mono">⌘K / Ctrl+K</span>
            </div>
        </div>
    </div>
</template>
