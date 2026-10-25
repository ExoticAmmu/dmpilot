<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import MarketingLayout from '@/layouts/MarketingLayout.vue';
import { ShieldCheck, Lock, Eye, Trash2, ArrowLeft } from '@lucide/vue';
</script>

<template>
    <MarketingLayout>
        <Head title="Privacy Policy - DMpilot" />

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
                    <ShieldCheck class="h-4 w-4" />
                    <span>Legal & Compliance</span>
                </div>
                <h1 class="mt-2 text-3xl font-extrabold tracking-tight text-foreground sm:text-4xl">
                    Privacy Policy
                </h1>
                <p class="mt-2 text-xs text-muted-foreground sm:text-sm">
                    Last updated: October 25, 2026 • Official Meta Platform & Instagram Graph API Compliance
                </p>
            </div>

            <div class="space-y-10 rounded-2xl border border-border bg-card p-6 text-sm leading-relaxed text-muted-foreground shadow-sm sm:p-10">
                <!-- Section 1 -->
                <section>
                    <h2 class="text-lg font-bold text-foreground">1. Introduction</h2>
                    <p class="mt-2">
                        DMpilot ("we", "our", or "us") provides automation, contact management, and analytics tools for creators and businesses using the official Meta and Instagram Graph APIs. We respect your privacy and are committed to protecting personal data collected through our service.
                    </p>
                    <p class="mt-2">
                        This Privacy Policy describes how we collect, use, store, and disclose information when you connect your Instagram Professional (Business or Creator) account to DMpilot.
                    </p>
                </section>

                <!-- Section 2 -->
                <section>
                    <h2 class="text-lg font-bold text-foreground">2. Data We Collect via Instagram API</h2>
                    <p class="mt-2">
                        When you connect your Instagram Professional account to DMpilot using Meta OAuth, we only request permissions necessary to deliver the automation services you configure:
                    </p>
                    <ul class="mt-3 list-disc space-y-1.5 pl-5">
                        <li><strong class="text-foreground">Profile Information:</strong> Instagram username, name, profile picture, account type (Business/Creator), and follower count.</li>
                        <li><strong class="text-foreground">Direct Messages & Interactions:</strong> Incoming direct messages, sender scoped IDs, comment content, and timestamps required to trigger and execute your keyword-based automation flows.</li>
                        <li><strong class="text-foreground">Lead Capture Data:</strong> Any email addresses, phone numbers, or custom attributes explicitly submitted by users in response to your automation prompts.</li>
                        <li><strong class="text-foreground">Account Tokens:</strong> Encrypted access tokens necessary to communicate securely with Meta Graph API endpoints on your behalf.</li>
                    </ul>
                </section>

                <!-- Section 3 -->
                <section>
                    <h2 class="text-lg font-bold text-foreground">3. How We Use Your Information</h2>
                    <p class="mt-2">We use collected data solely to:</p>
                    <ul class="mt-3 list-disc space-y-1.5 pl-5">
                        <li>Send automated replies to comments and direct messages according to workflows you design.</li>
                        <li>Maintain conversation records and analytics (open rates, click-through rates, trigger matches) in your private workspace dashboard.</li>
                        <li>Sync captured leads into your contact CRM or export list upon your instruction.</li>
                        <li>Monitor API token health and send alerts when re-authorization is required.</li>
                    </ul>
                    <p class="mt-3 font-medium text-foreground">
                        We never sell, rent, or trade your personal data or your followers' data to third parties or advertising networks.
                    </p>
                </section>

                <!-- Section 4 -->
                <section>
                    <h2 class="text-lg font-bold text-foreground">4. Data Security & Storage</h2>
                    <p class="mt-2">
                        All access tokens and sensitive data are encrypted at rest using industry-standard AES-256 encryption. API communications occur strictly over TLS 1.3/HTTPS. Access to our database is isolated per tenant workspace and protected by strict multi-factor authentication controls.
                    </p>
                </section>

                <!-- Section 5 -->
                <section>
                    <h2 class="text-lg font-bold text-foreground">5. Data Retention & Deletion</h2>
                    <p class="mt-2">
                        We retain data only as long as your workspace remains active. When you disconnect an Instagram account or delete your workspace:
                    </p>
                    <ul class="mt-3 list-disc space-y-1.5 pl-5">
                        <li>All stored OAuth access tokens and webhook subscriptions are revoked immediately.</li>
                        <li>Cached messages and automation logs associated with the account are purged permanently within 30 days.</li>
                    </ul>
                </section>

                <!-- Section 6: Meta Compliance & Data Deletion Instructions -->
                <section class="rounded-xl border border-primary/20 bg-primary/5 p-6">
                    <div class="flex items-center gap-2 text-foreground font-bold">
                        <Trash2 class="h-4 w-4 text-primary" />
                        <span>6. User Data Deletion Request (Meta Platform Requirement)</span>
                    </div>
                    <p class="mt-2">
                        In accordance with Meta Platform Rules, users have the right to request the deletion of their data at any time:
                    </p>
                    <ol class="mt-3 list-decimal space-y-2 pl-5">
                        <li>
                            <strong class="text-foreground">From within DMpilot:</strong> Log into your dashboard, navigate to <em>Settings &rarr; Connected Accounts</em>, and click <em>Disconnect Account</em> or <em>Delete Workspace Data</em>.
                        </li>
                        <li>
                            <strong class="text-foreground">From Facebook/Instagram:</strong> Go to your Facebook/Instagram profile &rarr; <em>Settings & Privacy</em> &rarr; <em>Settings</em> &rarr; <em>Apps and Websites</em> &rarr; find <strong>DMpilot</strong> &rarr; click <strong>Remove</strong>.
                        </li>
                        <li>
                            <strong class="text-foreground">By Email Request:</strong> Send an email to <a href="mailto:privacy@dmpilot.com" class="font-semibold text-primary underline">privacy@dmpilot.com</a> with your Instagram username. Our team will verify and execute complete data erasure within 48 hours.
                        </li>
                    </ol>
                </section>

                <!-- Section 7 -->
                <section>
                    <h2 class="text-lg font-bold text-foreground">7. Contact Us</h2>
                    <p class="mt-2">
                        If you have any questions regarding this Privacy Policy or our data handling practices, please contact our Data Protection Officer at:
                    </p>
                    <p class="mt-2 font-medium text-foreground">
                        Email: <a href="mailto:privacy@dmpilot.com" class="text-primary underline">privacy@dmpilot.com</a><br>
                        Support: <a href="mailto:support@dmpilot.com" class="text-primary underline">support@dmpilot.com</a>
                    </p>
                </section>
            </div>
        </div>
    </MarketingLayout>
</template>
