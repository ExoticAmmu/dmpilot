<script setup lang="ts">
import { ref, onMounted } from 'vue';
import { Link } from '@inertiajs/vue3';
import { Sparkles, Sun, Moon, ArrowRight, Menu, X } from '@lucide/vue';

const isDark = ref(false);
const mobileMenuOpen = ref(false);

const toggleTheme = () => {
    isDark.value = !isDark.value;
    if (isDark.value) {
        document.documentElement.classList.add('dark');
        localStorage.setItem('replyflow-theme', 'dark');
    } else {
        document.documentElement.classList.remove('dark');
        localStorage.setItem('replyflow-theme', 'light');
    }
};

onMounted(() => {
    const saved = localStorage.getItem('replyflow-theme');
    if (saved === 'dark' || (!saved && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
        isDark.value = true;
        document.documentElement.classList.add('dark');
    } else {
        isDark.value = false;
        document.documentElement.classList.remove('dark');
    }
});
</script>

<template>
    <div class="min-h-screen bg-[var(--bg)] text-[var(--text)] transition-colors duration-200">
        <!-- Sticky Top Navigation -->
        <header class="sticky top-0 z-40 w-full border-b border-[var(--border)] bg-[var(--surface)]/80 backdrop-blur-md">
            <div class="mx-auto flex h-16 max-w-[1200px] items-center justify-between px-4 sm:px-6 lg:px-8">
                <!-- Logo & Brand Mark -->
                <Link href="/" class="flex items-center gap-2.5 transition opacity-90 hover:opacity-100">
                    <div class="flex h-9 w-9 items-center justify-center rounded-[var(--radius-md)] bg-gradient-to-tr from-[var(--brand)] to-[var(--coral)] text-white shadow-sm">
                        <Sparkles class="h-5 w-5" />
                    </div>
                    <span class="text-lg font-bold tracking-tight text-[var(--text)]">ReplyFlow</span>
                </Link>

                <!-- Desktop Nav Links -->
                <nav class="hidden md:flex items-center gap-8 text-sm font-medium text-[var(--text-muted)]">
                    <Link href="/features" class="transition hover:text-[var(--text)]">Features</Link>
                    <Link href="/pricing" class="transition hover:text-[var(--text)]">Pricing</Link>
                    <a href="#templates" class="transition hover:text-[var(--text)]">Templates</a>
                    <a href="#docs" class="transition hover:text-[var(--text)]">Docs</a>
                    <Link href="/styleguide" class="text-xs text-[var(--brand)] hover:underline">UI Kit</Link>
                </nav>

                <!-- Right Action Bar -->
                <div class="hidden md:flex items-center gap-4">
                    <!-- Theme Toggle -->
                    <button
                        type="button"
                        @click="toggleTheme"
                        class="rounded-full p-2 text-[var(--text-muted)] hover:bg-[var(--surface-2)] hover:text-[var(--text)] transition"
                        aria-label="Toggle theme"
                    >
                        <Sun v-if="isDark" class="h-4 w-4" />
                        <Moon v-else class="h-4 w-4" />
                    </button>

                    <template v-if="$page.props.auth?.user">
                        <Link
                            href="/app/dashboard"
                            class="inline-flex items-center gap-1.5 rounded-[var(--radius-md)] bg-[var(--brand)] px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:opacity-95 focus:outline-none"
                        >
                            <span>Dashboard</span>
                            <ArrowRight class="h-4 w-4" />
                        </Link>
                    </template>
                    <template v-else>
                        <Link href="/login" class="text-sm font-medium text-[var(--text)] hover:text-[var(--brand)] transition">
                            Log in
                        </Link>

                        <Link
                            href="/register"
                            class="inline-flex items-center gap-1.5 rounded-[var(--radius-md)] bg-[var(--coral)] px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:opacity-95 focus:outline-none"
                        >
                            <span>Start free</span>
                            <ArrowRight class="h-4 w-4" />
                        </Link>
                    </template>
                </div>

                <!-- Mobile Menu Hamburger -->
                <div class="flex md:hidden items-center gap-2">
                    <button
                        type="button"
                        @click="toggleTheme"
                        class="rounded-full p-2 text-[var(--text-muted)] hover:bg-[var(--surface-2)]"
                        aria-label="Toggle theme"
                    >
                        <Sun v-if="isDark" class="h-4 w-4" />
                        <Moon v-else class="h-4 w-4" />
                    </button>
                    <button
                        type="button"
                        @click="mobileMenuOpen = !mobileMenuOpen"
                        class="rounded-lg p-2 text-[var(--text-muted)] hover:bg-[var(--surface-2)]"
                        aria-label="Open mobile menu"
                    >
                        <component :is="mobileMenuOpen ? X : Menu" class="h-6 w-6" />
                    </button>
                </div>
            </div>

            <!-- Mobile Dropdown -->
            <div v-if="mobileMenuOpen" class="border-b border-[var(--border)] bg-[var(--surface)] px-4 py-4 md:hidden">
                <nav class="flex flex-col space-y-3 text-sm font-medium">
                    <Link href="/features" class="py-1 text-[var(--text)]">Features</Link>
                    <Link href="/pricing" class="py-1 text-[var(--text)]">Pricing</Link>
                    <a href="#how-it-works" class="py-1 text-[var(--text)]">How it works</a>
                    <Link href="/styleguide" class="py-1 text-[var(--brand)]">UI Styleguide</Link>
                    <div class="pt-3 border-t border-[var(--border)] flex flex-col gap-2">
                        <template v-if="$page.props.auth?.user">
                            <Link href="/app/dashboard" class="rounded-[var(--radius-md)] bg-[var(--brand)] py-2 text-center text-sm font-semibold text-white">
                                Go to Dashboard
                            </Link>
                        </template>
                        <template v-else>
                            <Link href="/login" class="py-2 text-center text-sm font-semibold text-[var(--text)]">Log in</Link>
                            <Link href="/register" class="rounded-[var(--radius-md)] bg-[var(--coral)] py-2 text-center text-sm font-semibold text-white">
                                Start free
                            </Link>
                        </template>
                    </div>
                </nav>
            </div>
        </header>

        <!-- Main Slot -->
        <main>
            <slot />
        </main>

        <!-- 4-Column Footer -->
        <footer class="mt-24 border-t border-[var(--border)] bg-[var(--surface)] py-16">
            <div class="mx-auto max-w-[1200px] px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-2 gap-8 md:grid-cols-5">
                    <!-- Brand Column -->
                    <div class="col-span-2 space-y-3">
                        <div class="flex items-center gap-2">
                            <div class="flex h-8 w-8 items-center justify-center rounded-[var(--radius-md)] bg-gradient-to-tr from-[var(--brand)] to-[var(--coral)] text-white">
                                <Sparkles class="h-4 w-4" />
                            </div>
                            <span class="text-base font-bold text-[var(--text)]">ReplyFlow</span>
                        </div>
                        <p class="max-w-xs text-xs text-[var(--text-muted)] leading-relaxed">
                            Turn Instagram comments, story replies, and DMs into active customers on autopilot. Designed for creators, brands, and agencies worldwide.
                        </p>
                        <div class="pt-2 text-xs text-[var(--text-muted)]">
                            Official Meta Tech Provider Compliant • 100% Policy Safe
                        </div>
                    </div>

                    <!-- Col 1: Product -->
                    <div>
                        <h4 class="text-xs font-semibold uppercase tracking-wider text-[var(--text)]">Product</h4>
                        <ul class="mt-4 space-y-2 text-xs text-[var(--text-muted)]">
                            <li><Link href="/features" class="hover:text-[var(--text)]">Comment to DM</Link></li>
                            <li><Link href="/features" class="hover:text-[var(--text)]">Visual Flow Builder</Link></li>
                            <li><Link href="/features" class="hover:text-[var(--text)]">Team Shared Inbox</Link></li>
                            <li><Link href="/features" class="hover:text-[var(--text)]">CRM Contacts</Link></li>
                            <li><Link href="/pricing" class="hover:text-[var(--text)]">Pricing & Plans</Link></li>
                        </ul>
                    </div>

                    <!-- Col 2: Resources -->
                    <div>
                        <h4 class="text-xs font-semibold uppercase tracking-wider text-[var(--text)]">Resources</h4>
                        <ul class="mt-4 space-y-2 text-xs text-[var(--text-muted)]">
                            <li><a href="#templates" class="hover:text-[var(--text)]">Flow Templates</a></li>
                            <li><a href="#docs" class="hover:text-[var(--text)]">Meta Graph Docs</a></li>
                            <li><a href="#compliance" class="hover:text-[var(--text)]">24h Window Guide</a></li>
                            <li><a href="#community" class="hover:text-[var(--text)]">Creator Community</a></li>
                        </ul>
                    </div>

                    <!-- Col 3: Legal & Company -->
                    <div>
                        <h4 class="text-xs font-semibold uppercase tracking-wider text-[var(--text)]">Company</h4>
                        <ul class="mt-4 space-y-2 text-xs text-[var(--text-muted)]">
                            <li><a href="#about" class="hover:text-[var(--text)]">About Us</a></li>
                            <li><a href="#privacy" class="hover:text-[var(--text)]">Privacy Policy</a></li>
                            <li><a href="#terms" class="hover:text-[var(--text)]">Terms of Service</a></li>
                            <li><a href="#security" class="hover:text-[var(--text)]">Security & Compliance</a></li>
                        </ul>
                    </div>
                </div>

                <div class="mt-12 flex flex-col items-center justify-between border-t border-[var(--border)] pt-8 text-xs text-[var(--text-muted)] sm:flex-row">
                    <p>© 2026 ReplyFlow Inc. All rights reserved. Razorpay & PayPal billing enabled.</p>
                    <p class="mt-4 sm:mt-0">Built for Indian & Global Creators.</p>
                </div>
            </div>
        </footer>
    </div>
</template>
