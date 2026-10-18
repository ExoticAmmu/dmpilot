<script setup lang="ts">
import { ref, computed } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import { ChevronDown } from '@lucide/vue';
import {
    DropdownMenuRoot,
    DropdownMenuTrigger,
    DropdownMenuPortal,
    DropdownMenuContent,
    DropdownMenuItem,
} from 'reka-ui';

export interface HeaderDropdownItem {
    label: string;
    href?: string;
    method?: 'get' | 'post' | 'put' | 'delete' | 'patch';
    as?: string;
    class?: string;
    icon?: any;
    onClick?: () => void;
}

const props = defineProps<{
    label: string;
    active?: boolean;
    items: HeaderDropdownItem[];
    align?: 'start' | 'center' | 'end';
}>();

const page = usePage();
const currentPath = computed(() => page.url);

function isActive(href?: string): boolean {
    if (!href || href === '#') return false;
    if (currentPath.value === href) {
        return true;
    }
    if (href !== '/' && currentPath.value.startsWith(href)) {
        const hasMoreSpecificSiblingMatch = props.items.some(
            (sibling) =>
                sibling.href &&
                sibling.href !== href &&
                sibling.href.length > href.length &&
                currentPath.value.startsWith(sibling.href)
        );
        return !hasMoreSpecificSiblingMatch;
    }
    return false;
}

const isOpen = ref(false);
let timeoutId: any = null;

function onMouseEnter() {
    if (timeoutId) clearTimeout(timeoutId);
    isOpen.value = true;
}

function onMouseLeave() {
    timeoutId = setTimeout(() => {
        isOpen.value = false;
    }, 120);
}
</script>

<template>
    <div class="relative inline-flex items-center">
        <DropdownMenuRoot
            :open="isOpen"
            :modal="false"
            @update:open="(val) => (isOpen = val)"
        >
            <DropdownMenuTrigger as-child>
                <button
                    type="button"
                    aria-haspopup="menu"
                    class="inline-flex cursor-pointer items-center gap-1 rounded-lg px-3 py-[10px] text-sm font-medium leading-none transition-colors outline-none select-none"
                    :class="[
                        active || isOpen
                            ? 'bg-system-hover text-primary font-semibold'
                            : 'text-text-body hover:bg-system-hover hover:text-primary',
                    ]"
                    @mouseenter="onMouseEnter"
                    @mouseleave="onMouseLeave"
                >
                    <span>{{ label }}</span>
                    <ChevronDown
                        class="h-4 w-4 shrink-0 transition-transform duration-200"
                        :class="{ 'rotate-180': isOpen }"
                    />
                </button>
            </DropdownMenuTrigger>

            <DropdownMenuPortal>
                <DropdownMenuContent
                    class="z-50 min-w-[170px] rounded-lg border border-gray-100 bg-white p-1.5 shadow-[0_4px_20px_rgba(28,39,50,0.12)] flex flex-col gap-0.5 animate-in fade-in zoom-in-95 data-[state=closed]:animate-out data-[state=closed]:fade-out-0 data-[state=closed]:zoom-out-95 outline-none"
                    :align="align || 'start'"
                    :side-offset="4"
                    @mouseenter="onMouseEnter"
                    @mouseleave="onMouseLeave"
                >
                    <!-- Optional Header Slot (e.g. for User Name / Email) -->
                    <slot name="header" />

                    <DropdownMenuItem
                        v-for="child in items"
                        :key="child.href || child.label"
                        as-child
                    >
                        <Link
                            v-if="child.href"
                            :href="child.href"
                            :method="child.method"
                            :as="child.as"
                            class="flex w-full cursor-pointer select-none items-center gap-2 rounded-lg px-3 py-2 text-left text-sm font-medium transition-colors outline-none"
                            :class="[
                                child.class || (isActive(child.href)
                                    ? 'bg-system-hover text-primary font-semibold'
                                    : 'text-text-body hover:bg-system-hover hover:text-primary'),
                            ]"
                            @click="isOpen = false"
                        >
                            <component
                                :is="child.icon"
                                v-if="child.icon"
                                class="h-4 w-4 shrink-0 text-current"
                            />
                            <span>{{ child.label }}</span>
                        </Link>
                        <button
                            v-else
                            type="button"
                            @click="() => { child.onClick?.(); isOpen = false; }"
                            class="flex w-full cursor-pointer select-none items-center gap-2 rounded-lg px-3 py-2 text-left text-sm font-medium transition-colors outline-none"
                            :class="[child.class || 'text-text-body hover:bg-system-hover hover:text-primary']"
                        >
                            <component
                                :is="child.icon"
                                v-if="child.icon"
                                class="h-4 w-4 shrink-0 text-current"
                            />
                            <span>{{ child.label }}</span>
                        </button>
                    </DropdownMenuItem>
                </DropdownMenuContent>
            </DropdownMenuPortal>
        </DropdownMenuRoot>
    </div>
</template>
