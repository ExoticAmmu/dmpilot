<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import MarketingLayout from '@/layouts/MarketingLayout.vue';
import { FileText, ArrowLeft, CheckCircle } from '@lucide/vue';
</script>

<template>
    <MarketingLayout>
        <Head title="Terms of Service - DMpilot" />

        <div class="mx-auto max-w-4xl px-4 py-16 sm:px-6 lg:px-8">
            <div class="mb-8">
                <Link
                    href="/"
                    class="inline-flex items-center gap-1.5 text-xs font-semibold text-muted-foreground transition hover:text-foreground"
                >
                    <ArrowLeft class="h-3.5 w-3.5" />
                    <span>Back to Home</span>
                </Link>
                <div class="mt-4 flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-primary">
                    <FileText class="h-4 w-4" />
                    <span>Legal Agreement</span>
                </div>
                <h1 class="mt-2 text-3xl font-extrabold tracking-tight text-foreground sm:text-4xl">
                    Terms of Service
                </h1>
                <p class="mt-2 text-xs text-muted-foreground sm:text-sm">
                    Last updated: October 25, 2026 • Acceptable Use & Meta Platform Terms Agreement
                </p>
            </div>

            <div class="space-y-10 rounded-2xl border border-border bg-card p-6 text-sm leading-relaxed text-muted-foreground shadow-sm sm:p-10">
                <section>
                    <h2 class="text-lg font-bold text-foreground">1. Acceptance of Terms</h2>
                    <p class="mt-2">
                        By accessing or using DMpilot ("the Service"), you agree to be bound by these Terms of Service. If you do not agree to these terms, do not access or use the Service.
                    </p>
                </section>

                <section>
                    <h2 class="text-lg font-bold text-foreground">2. Meta Platform & Instagram Community Guidelines</h2>
                    <p class="mt-2">
                        DMpilot operates using the official Meta and Instagram Graph APIs. When using our Service, you agree to strictly comply with:
                    </p>
                    <ul class="mt-3 list-disc space-y-1.5 pl-5">
                        <li>The <a href="https://developers.facebook.com/terms/" target="_blank" class="text-primary underline">Meta Platform Terms</a> and Developer Policies.</li>
                        <li>The <a href="https://help.instagram.com/477434105621119" target="_blank" class="text-primary underline">Instagram Community Guidelines</a>.</li>
                        <li>Meta's 24-hour Standard Messaging Window policy for direct messages.</li>
                    </ul>
                    <p class="mt-3 font-semibold text-destructive">
                        You may NOT use DMpilot to send unsolicited bulk messages (SPAM), harvest non-consensual contact information, or engage in abusive or deceptive practices. Violations result in immediate account termination.
                    </p>
                </section>

                <section>
                    <h2 class="text-lg font-bold text-foreground">3. Account Eligibility & Responsibilities</h2>
                    <p class="mt-2">
                        You must be at least 18 years of age to use DMpilot. You are responsible for safeguarding your login credentials and ensuring that all automations configured on your connected accounts adhere to local advertising and disclosure laws.
                    </p>
                </section>

                <section>
                    <h2 class="text-lg font-bold text-foreground">4. Subscriptions & Billing</h2>
                    <p class="mt-2">
                        Certain features are billed on a recurring monthly or annual basis. You may cancel your subscription at any time through the Billing settings page. Fees paid are non-refundable except as required by applicable law.
                    </p>
                </section>

                <section>
                    <h2 class="text-lg font-bold text-foreground">5. Limitation of Liability</h2>
                    <p class="mt-2">
                        To the maximum extent permitted by law, DMpilot shall not be liable for any indirect, incidental, or consequential damages resulting from third-party API interruptions, Instagram platform policy changes, or account restrictions imposed by Meta.
                    </p>
                </section>

                <section>
                    <h2 class="text-lg font-bold text-foreground">6. Contact Information</h2>
                    <p class="mt-2">
                        For questions concerning these Terms, contact us at <a href="mailto:legal@dmpilot.com" class="text-primary underline">legal@dmpilot.com</a>.
                    </p>
                </section>
            </div>
        </div>
    </MarketingLayout>
</template>
