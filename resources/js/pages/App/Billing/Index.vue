<script setup lang="ts">
import { ref } from 'vue';
import { Link } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import { mockPlans, mockInvoices, formatPrice } from '@/mock/billing';
import StatusPill from '@/components/replyflow/StatusPill.vue';
import { CreditCard, Check, Download, ArrowUpRight, ShieldCheck, AlertTriangle } from '@lucide/vue';

const invoices = ref(mockInvoices);
const selectedCurrency = ref<'INR' | 'USD'>('INR');
</script>

<template>
    <AppLayout>
        <div class="space-y-8 max-w-5xl">
            <!-- Header -->
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-[var(--text)]">Billing & Plans</h1>
                <p class="text-xs text-[var(--text-muted)] mt-1">
                    Manage your subscription, invoices with GST lines, payment methods (Razorpay / PayPal), and message quotas.
                </p>
            </div>

            <!-- Current Plan Card -->
            <div class="rounded-[var(--radius-lg)] border border-[var(--brand)]/30 bg-gradient-to-r from-[var(--surface)] via-[var(--surface)] to-[var(--brand)]/5 p-6 shadow-sm">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="text-lg font-bold text-[var(--text)]">Pro Plan</span>
                            <StatusPill status="Active" variant="live" />
                            <span class="rounded bg-violet-500/10 px-2 py-0.5 text-[10px] font-bold text-[var(--brand)] uppercase">
                                Razorpay UPI Autopay
                            </span>
                        </div>
                        <p class="mt-1 text-xs text-[var(--text-muted)]">
                            Next renewal on <strong>November 18, 2026</strong> for <strong>₹2,499.00</strong> + 18% GST.
                        </p>
                    </div>

                    <div class="flex items-center gap-3">
                        <Link
                            href="/pricing"
                            class="rounded-[var(--radius-md)] border border-[var(--border)] bg-[var(--surface)] px-4 py-2 text-xs font-semibold text-[var(--text)] hover:bg-[var(--surface-2)]"
                        >
                            Change Plan
                        </Link>
                        <button class="rounded-[var(--radius-md)] bg-rose-500/10 px-4 py-2 text-xs font-semibold text-rose-600 hover:bg-rose-500/20">
                            Cancel Plan
                        </button>
                    </div>
                </div>

                <!-- Usage Progress -->
                <div class="mt-6 border-t border-[var(--border)] pt-4">
                    <div class="flex items-center justify-between text-xs">
                        <span class="font-medium text-[var(--text-muted)]">Monthly Message Quota (42.8% used)</span>
                        <span class="font-bold text-[var(--text)] tabular-nums">2,140 / 5,000</span>
                    </div>
                    <div class="mt-2 h-2 w-full overflow-hidden rounded-full bg-[var(--border)]">
                        <div class="h-full rounded-full bg-[var(--brand)]" style="width: 42.8%"></div>
                    </div>
                </div>
            </div>

            <!-- Invoices Table -->
            <div class="rounded-[var(--radius-lg)] border border-[var(--border)] bg-[var(--surface)] overflow-hidden shadow-sm">
                <div class="border-b border-[var(--border)] p-4 flex items-center justify-between">
                    <h3 class="text-sm font-bold text-[var(--text)]">Billing History & GST Invoices</h3>
                    <span class="text-xs text-[var(--text-muted)]">GSTIN: 27AADCS1234F1Z8</span>
                </div>

                <table class="w-full text-left text-xs">
                    <thead class="border-b border-[var(--border)] bg-[var(--surface-2)] text-[var(--text-muted)]">
                        <tr>
                            <th class="p-4 font-semibold">Invoice #</th>
                            <th class="p-4 font-semibold">Date</th>
                            <th class="p-4 font-semibold">Gateway</th>
                            <th class="p-4 font-semibold">Tax (GST)</th>
                            <th class="p-4 font-semibold">Total Amount</th>
                            <th class="p-4 font-semibold">Status</th>
                            <th class="p-4 font-semibold text-right">PDF</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[var(--border)]">
                        <tr v-for="inv in invoices" :key="inv.id" class="hover:bg-[var(--surface-2)]/50">
                            <td class="p-4 font-mono font-bold text-[var(--text)]">{{ inv.number }}</td>
                            <td class="p-4 text-[var(--text-muted)]">{{ inv.date }}</td>
                            <td class="p-4">
                                <span class="rounded bg-sky-500/10 px-2 py-0.5 text-[10px] font-semibold text-sky-600 dark:text-sky-400">
                                    {{ inv.gateway }}
                                </span>
                            </td>
                            <td class="p-4 font-mono text-[var(--text-muted)]">
                                {{ inv.has_gst ? `${inv.cgst || ''} + ${inv.sgst || ''}` : '—' }}
                            </td>
                            <td class="p-4 font-bold tabular-nums text-[var(--text)]">
                                {{ inv.amount }}
                            </td>
                            <td class="p-4">
                                <StatusPill status="Paid" variant="live" />
                            </td>
                            <td class="p-4 text-right">
                                <button class="inline-flex items-center gap-1 text-[var(--brand)] font-semibold hover:underline">
                                    <Download class="h-3 w-3" />
                                    <span>Download</span>
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </AppLayout>
</template>
