<script setup lang="ts">
import GoogleIcon from '@/components/icons/GoogleIcon.vue';
import FacebookIcon from '@/components/icons/FacebookIcon.vue';
import InstagramIcon from '@/components/icons/InstagramIcon.vue';

withDefaults(
    defineProps<{
        actionText?: string;
    }>(),
    {
        actionText: 'continue',
    },
);
</script>

<template>
    <div class="space-y-4">
        <div class="relative">
            <div class="absolute inset-0 flex items-center">
                <span class="w-full border-t border-border" />
            </div>
            <div class="relative flex justify-center text-xs uppercase">
                <span class="bg-background px-2 text-muted-foreground">
                    Or {{ actionText }} with
                </span>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-2.5 sm:grid-cols-3">
            <!-- Google -->
            <a
                href="/auth/google/redirect"
                class="inline-flex h-9 items-center justify-center gap-2 rounded-lg border border-input bg-background px-3 text-xs font-medium shadow-xs transition-colors hover:bg-accent hover:text-accent-foreground"
            >
                <GoogleIcon class="h-4 w-4" />
                <span>Google</span>
            </a>

            <!-- Facebook -->
            <a
                href="/auth/facebook/redirect"
                class="inline-flex h-9 items-center justify-center gap-2 rounded-lg border border-input bg-background px-3 text-xs font-medium shadow-xs transition-colors hover:bg-accent hover:text-accent-foreground"
            >
                <FacebookIcon class="h-4 w-4" />
                <span>Facebook</span>
            </a>

            <!-- Instagram -->
            <a
                href="/auth/instagram/redirect"
                class="group relative inline-flex h-9 items-center justify-center gap-2 rounded-lg border border-input bg-background px-3 text-xs font-medium shadow-xs transition-colors hover:bg-accent hover:text-accent-foreground"
                title="Only Instagram Professional accounts (Business / Creator) can authorize"
            >
                <InstagramIcon class="h-4 w-4 text-pink-600" />
                <span>Instagram</span>
            </a>
        </div>
    </div>
</template>
