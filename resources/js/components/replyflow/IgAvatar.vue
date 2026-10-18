<script setup lang="ts">
withDefaults(
    defineProps<{
        name: string;
        initials?: string;
        avatarUrl?: string;
        bgColor?: string;
        size?: 'sm' | 'md' | 'lg' | 'xl';
        hasRing?: boolean;
        isOnline?: boolean;
    }>(),
    {
        size: 'md',
        bgColor: 'bg-violet-500',
        hasRing: true,
        isOnline: false
    }
);

const sizeClasses = {
    sm: 'h-7 w-7 text-xs',
    md: 'h-9 w-9 text-xs',
    lg: 'h-12 w-12 text-sm',
    xl: 'h-16 w-16 text-base'
};

const ringPadding = {
    sm: 'p-0.5',
    md: 'p-0.5',
    lg: 'p-1',
    xl: 'p-1'
};
</script>

<template>
    <div class="relative inline-flex items-center justify-center">
        <!-- Neutral / subtle IG ring (neutral violet/coral gradient ring, strictly non-trademark) -->
        <div
            v-if="hasRing"
            class="rounded-full bg-gradient-to-tr from-[var(--brand)] to-[var(--coral)]"
            :class="ringPadding[size]"
        >
            <div
                class="flex items-center justify-center rounded-full border-2 border-[var(--surface)] text-white font-semibold"
                :class="[sizeClasses[size], bgColor]"
            >
                <img
                    v-if="avatarUrl"
                    :src="avatarUrl"
                    :alt="name"
                    class="h-full w-full rounded-full object-cover"
                />
                <span v-else>{{ initials || name.slice(0, 2).toUpperCase() }}</span>
            </div>
        </div>

        <div
            v-else
            class="flex items-center justify-center rounded-full text-white font-semibold"
            :class="[sizeClasses[size], bgColor]"
        >
            <img
                v-if="avatarUrl"
                :src="avatarUrl"
                :alt="name"
                class="h-full w-full rounded-full object-cover"
            />
            <span v-else>{{ initials || name.slice(0, 2).toUpperCase() }}</span>
        </div>

        <!-- Online indicator dot -->
        <span
            v-if="isOnline"
            class="absolute bottom-0 right-0 h-2.5 w-2.5 rounded-full border-2 border-[var(--surface)] bg-emerald-500"
        />
    </div>
</template>
