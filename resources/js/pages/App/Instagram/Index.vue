<script setup lang="ts">
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import { ShieldCheck, AlertCircle, Plus, Activity, Trash2, Send, CheckCircle2, RefreshCw, Sparkles, ExternalLink, Key } from '@lucide/vue';
import InstagramIcon from '@/components/icons/InstagramIcon.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';

interface Account {
    id: number;
    username: string;
    name: string;
    account_type: string;
    followers_count: number;
    profile_picture_url: string | null;
    status: string;
    is_active: boolean;
    webhook_subscribed: boolean;
    expires_in_days: number | null;
    last_webhook_at: string | null;
}

interface Props {
    accounts: Account[];
    is_configured?: boolean;
    client_id?: string | null;
}

const props = withDefaults(defineProps<Props>(), {
    is_configured: false,
    client_id: null,
});

const page = usePage();
const flashStatus = computed(() => (page.props.flash as Record<string, unknown>)?.status as string | undefined);
const instagramError = computed(() => (page.props.errors as Record<string, unknown>)?.instagram as string | undefined);

// Simulator state
const isSimulating = ref(false);
const simAccountId = ref<number | null>(props.accounts[0]?.id || null);
const simType = ref<'message' | 'comment'>('message');
const simText = ref('Hello, I am interested in your pricing!');
const simSuccess = ref<string | null>(null);

// Demo connection state
const isConnectingDemo = ref(false);

const connectDemo = (username?: string) => {
    isConnectingDemo.value = true;
    router.post('/app/instagram/connect-demo', { username }, {
        preserveScroll: true,
        onFinish: () => {
            isConnectingDemo.value = false;
        },
    });
};

const runSimulation = () => {
    if (!simAccountId.value) return;

    isSimulating.value = true;
    simSuccess.value = null;

    router.post(
        '/app/instagram/simulate',
        {
            instagram_account_id: simAccountId.value,
            type: simType.value,
            text: simText.value,
        },
        {
            preserveScroll: true,
            onSuccess: () => {
                simSuccess.value = `Successfully simulated incoming ${simType.value}! Message and contact records created.`;
                isSimulating.value = false;
            },
            onError: () => {
                isSimulating.value = false;
            },
        }
    );
};

const disconnect = (account: Account) => {
    if (confirm(`Are you sure you want to disconnect @${account.username}? All active automations for this account will be paused.`)) {
        router.delete(`/app/instagram/${account.id}`);
    }
};
</script>

<template>
    <AppLayout>
        <Head title="Connected Instagram Accounts" />

        <div class="flex flex-1 flex-col gap-6 p-6">
            <!-- Header -->
            <div class="flex flex-col justify-between gap-4 rounded-lg border border-border bg-card p-6 md:flex-row md:items-center">
                <div>
                    <div class="inline-flex items-center gap-2 rounded-full bg-pink-500/10 px-3 py-1 text-xs font-semibold text-pink-600 dark:text-pink-400">
                        <InstagramIcon class="h-3.5 w-3.5" />
                        <span>Instagram Integration</span>
                    </div>
                    <h1 class="mt-2 text-2xl font-bold tracking-tight text-foreground md:text-3xl">
                        Connected Instagram Accounts
                    </h1>
                    <p class="mt-1 text-xs text-muted-foreground sm:text-sm">
                        Manage your connected Instagram Professional accounts, token health, and webhook subscriptions.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-2.5">
                    <Button
                        type="button"
                        variant="outline"
                        @click="() => connectDemo()"
                        :disabled="isConnectingDemo"
                        class="gap-1.5 text-xs font-medium"
                    >
                        <Sparkles class="h-3.5 w-3.5 text-amber-500" />
                        <span>{{ isConnectingDemo ? 'Connecting Demo...' : 'Connect Demo Sandbox' }}</span>
                    </Button>

                    <a
                        href="/app/instagram/connect"
                        class="inline-flex items-center gap-2 rounded-lg bg-pink-600 px-4 py-2 text-xs font-semibold text-white transition-colors hover:bg-pink-700"
                    >
                        <Plus class="h-4 w-4" />
                        <span>Connect Professional Account</span>
                    </a>
                </div>
            </div>

            <!-- Flash & Error Banners -->
            <div v-if="flashStatus" class="flex items-center gap-2 rounded-lg border border-emerald-500/30 bg-emerald-500/10 p-4 text-xs font-medium text-emerald-700 dark:text-emerald-400">
                <CheckCircle2 class="h-4 w-4 shrink-0" />
                <span>{{ flashStatus }}</span>
            </div>

            <div v-if="instagramError" class="flex items-start gap-2.5 rounded-lg border border-destructive/30 bg-destructive/10 p-4 text-xs text-destructive">
                <AlertCircle class="mt-0.5 h-4 w-4 shrink-0" />
                <div class="flex-1">
                    <p class="font-semibold">Unable to start Instagram authorization</p>
                    <p class="mt-0.5 text-muted-foreground">{{ instagramError }}</p>
                </div>
            </div>

            <!-- Setup Notice if Meta App ID not configured -->
            <div v-if="!is_configured" class="rounded-lg border border-amber-500/30 bg-amber-500/5 p-4 text-xs">
                <div class="flex items-start gap-3">
                    <div class="rounded-md bg-amber-500/10 p-2 text-amber-600 dark:text-amber-400">
                        <Key class="h-4 w-4" />
                    </div>
                    <div class="flex-1">
                        <div class="flex items-center gap-2">
                            <h3 class="font-semibold text-foreground">Meta App Credentials Not Yet Set</h3>
                            <span class="rounded bg-amber-500/20 px-1.5 py-0.5 text-[10px] font-bold text-amber-700 dark:text-amber-300">Local / Staging</span>
                        </div>
                        <p class="mt-1 text-muted-foreground">
                            To connect a live Instagram account via Meta OAuth, add <code class="rounded bg-accent px-1.5 py-0.5 font-medium text-foreground">INSTAGRAM_APP_ID</code> and <code class="rounded bg-accent px-1.5 py-0.5 font-medium text-foreground">INSTAGRAM_APP_SECRET</code> to your <code class="rounded bg-accent px-1.5 py-0.5 font-medium text-foreground">.env</code> file.
                        </p>
                        <p class="mt-2 text-muted-foreground">
                            For local development and testing, click <strong class="text-foreground">"Connect Demo Sandbox"</strong> above to instantly attach a test business account and begin creating flows, testing triggers, and viewing analytics.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Accounts List -->
            <div v-if="accounts.length > 0" class="grid grid-cols-1 gap-4 lg:grid-cols-2">
                <div
                    v-for="account in accounts"
                    :key="account.id"
                    class="flex flex-col justify-between rounded-lg border border-border bg-card p-5 transition-all hover:border-pink-500/40"
                >
                    <div>
                        <div class="flex items-start justify-between">
                            <div class="flex items-center gap-3">
                                <img
                                    v-if="account.profile_picture_url"
                                    :src="account.profile_picture_url"
                                    :alt="account.username"
                                    class="h-12 w-12 rounded-full border border-border object-cover"
                                />
                                <div
                                    v-else
                                    class="flex h-12 w-12 items-center justify-center rounded-full bg-pink-500/10 font-bold text-pink-600"
                                >
                                    {{ account.username.substring(0, 2).toUpperCase() }}
                                </div>

                                <div>
                                    <div class="flex items-center gap-2">
                                        <h2 class="text-base font-bold text-foreground">@{{ account.username }}</h2>
                                        <span class="rounded-full bg-secondary px-2 py-0.5 text-[10px] font-semibold uppercase text-secondary-foreground">
                                            {{ account.account_type }}
                                        </span>
                                    </div>
                                    <p class="text-xs text-muted-foreground">{{ account.name }}</p>
                                </div>
                            </div>

                            <span
                                class="inline-flex items-center gap-1 rounded-full px-2.5 py-0.5 text-[11px] font-semibold"
                                :class="account.status === 'connected' ? 'bg-emerald-500/10 text-emerald-600 dark:text-emerald-400' : 'bg-amber-500/10 text-amber-600 dark:text-amber-400'"
                            >
                                <span class="h-1.5 w-1.5 rounded-full" :class="account.status === 'connected' ? 'bg-emerald-500' : 'bg-amber-500'" />
                                {{ account.status === 'connected' ? 'Active' : account.status }}
                            </span>
                        </div>

                        <!-- Account Diagnostics Summary -->
                        <div class="mt-4 grid grid-cols-2 gap-2 text-xs">
                            <div class="rounded-lg bg-accent/40 p-2.5">
                                <span class="text-muted-foreground">Token Expiry</span>
                                <div class="mt-0.5 font-semibold text-foreground">
                                    {{ account.expires_in_days !== null ? `${account.expires_in_days} days left` : 'Lifetime' }}
                                </div>
                            </div>

                            <div class="rounded-lg bg-accent/40 p-2.5">
                                <span class="text-muted-foreground">Webhooks</span>
                                <div class="mt-0.5 flex items-center gap-1 font-semibold text-foreground">
                                    <CheckCircle2 v-if="account.webhook_subscribed" class="h-3.5 w-3.5 text-emerald-500" />
                                    <span>{{ account.webhook_subscribed ? 'Subscribed' : 'Pending' }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Actions Bar -->
                    <div class="mt-5 flex items-center justify-between border-t border-border pt-4">
                        <Link
                            :href="`/app/instagram/${account.id}/health`"
                            class="inline-flex items-center gap-1.5 text-xs font-semibold text-foreground hover:text-pink-600"
                        >
                            <Activity class="h-3.5 w-3.5" />
                            <span>Health Check</span>
                        </Link>

                        <button
                            @click="disconnect(account)"
                            class="inline-flex items-center gap-1 text-xs font-medium text-destructive hover:underline"
                        >
                            <Trash2 class="h-3.5 w-3.5" />
                            <span>Disconnect</span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Empty State -->
            <div v-else class="rounded-lg border border-dashed border-border p-12 text-center">
                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-lg bg-pink-500/10 text-pink-600">
                    <InstagramIcon class="h-7 w-7" />
                </div>
                <h3 class="mt-4 text-lg font-bold text-foreground">No Instagram Accounts Connected</h3>
                <p class="mx-auto mt-2 max-w-sm text-xs text-muted-foreground">
                    Connect your Instagram Professional (Business or Creator) account to automate direct messages and post comments.
                </p>
                <div class="mt-6 flex flex-wrap items-center justify-center gap-3">
                    <Button
                        type="button"
                        variant="outline"
                        @click="() => connectDemo()"
                        :disabled="isConnectingDemo"
                        class="gap-1.5 text-xs font-medium"
                    >
                        <Sparkles class="h-3.5 w-3.5 text-amber-500" />
                        <span>{{ isConnectingDemo ? 'Connecting Demo...' : 'Connect Demo Sandbox' }}</span>
                    </Button>

                    <a
                        href="/app/instagram/connect"
                        class="inline-flex items-center gap-2 rounded-lg bg-pink-600 px-4 py-2 text-xs font-semibold text-white hover:bg-pink-700"
                    >
                        <Plus class="h-4 w-4" />
                        <span>Connect Account</span>
                    </a>
                </div>
            </div>

            <!-- Webhook Simulator Card -->
            <div v-if="accounts.length > 0" class="rounded-lg border border-border bg-card p-6">
                <div class="flex items-center justify-between border-b border-border pb-4">
                    <div class="flex items-center gap-2.5">
                        <div class="rounded-lg bg-purple-500/10 p-2 text-purple-600 dark:text-purple-400">
                            <Send class="h-4 w-4" />
                        </div>
                        <div>
                            <h2 class="text-sm font-bold text-foreground">Webhook & Message Simulator</h2>
                            <p class="text-xs text-muted-foreground">Simulate incoming user events to test message persistence and automations</p>
                        </div>
                    </div>
                </div>

                <div v-if="simSuccess" class="mt-4 rounded-lg bg-emerald-500/10 p-3 text-xs font-medium text-emerald-600 dark:text-emerald-400">
                    {{ simSuccess }}
                </div>

                <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-3">
                    <div class="space-y-1.5">
                        <Label for="sim-account">Target Instagram Account</Label>
                        <select
                            id="sim-account"
                            v-model="simAccountId"
                            class="flex h-9 w-full rounded-md border border-input bg-transparent px-3 py-1 text-xs focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring"
                        >
                            <option v-for="acc in accounts" :key="acc.id" :value="acc.id">
                                @{{ acc.username }}
                            </option>
                        </select>
                    </div>

                    <div class="space-y-1.5">
                        <Label for="sim-type">Event Type</Label>
                        <select
                            id="sim-type"
                            v-model="simType"
                            class="flex h-9 w-full rounded-md border border-input bg-transparent px-3 py-1 text-xs focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring"
                        >
                            <option value="message">Direct Message (DM)</option>
                            <option value="comment">Post Comment</option>
                        </select>
                    </div>

                    <div class="space-y-1.5">
                        <Label for="sim-text">Message / Comment Content</Label>
                        <Input
                            id="sim-text"
                            v-model="simText"
                            type="text"
                            class="text-xs"
                            placeholder="Type simulated message..."
                        />
                    </div>
                </div>

                <div class="mt-4 flex justify-end">
                    <Button
                        @click="runSimulation"
                        :disabled="isSimulating || !simAccountId"
                        class="text-xs font-semibold"
                    >
                        <RefreshCw v-if="isSimulating" class="mr-1.5 h-3.5 w-3.5 animate-spin" />
                        <span>Send Simulated Event</span>
                    </Button>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
