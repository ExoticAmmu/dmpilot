<script setup lang="ts">
import { ref } from 'vue';
import AppShell from '@/layouts/AppShell.vue';
import { mockConversations, type Conversation } from '@/mock/conversations';
import StatusPill from '@/components/replyflow/StatusPill.vue';
import IgAvatar from '@/components/replyflow/IgAvatar.vue';
import PolicyHint from '@/components/replyflow/PolicyHint.vue';
import { Search, Send, Clock, AlertCircle, Bot, User, Check, Paperclip, Smile } from '@lucide/vue';

const conversations = ref<Conversation[]>(mockConversations);
const activeConv = ref<Conversation>(mockConversations[0]);
const filter = ref('all');
const replyText = ref('');
</script>

<template>
    <AppShell>
        <div class="flex h-[calc(100vh-8.5rem)] rounded-[var(--radius-lg)] border border-[var(--border)] bg-[var(--surface)] overflow-hidden shadow-sm">
            <!-- Left Panel: Conversation List (340px) -->
            <div class="flex w-full sm:w-80 md:w-[340px] flex-col border-r border-[var(--border)] bg-[var(--surface)]">
                <!-- Search & Filters -->
                <div class="border-b border-[var(--border)] p-3 space-y-2">
                    <div class="relative">
                        <Search class="absolute left-3 top-2.5 h-3.5 w-3.5 text-[var(--text-muted)]" />
                        <input
                            type="text"
                            placeholder="Search conversations..."
                            class="w-full rounded-[var(--radius-md)] border border-[var(--border)] bg-[var(--surface-2)] py-1.5 pl-9 pr-3 text-xs text-[var(--text)] outline-none focus:border-[var(--brand)]"
                        />
                    </div>
                    <!-- Filter Chips -->
                    <div class="flex gap-1.5 overflow-x-auto text-[11px] pb-1">
                        <button
                            type="button"
                            @click="filter = 'all'"
                            class="rounded-full px-2.5 py-0.5 font-medium transition"
                            :class="filter === 'all' ? 'bg-[var(--brand)] text-white' : 'bg-[var(--surface-2)] text-[var(--text-muted)] hover:text-[var(--text)]'"
                        >
                            All
                        </button>
                        <button
                            type="button"
                            @click="filter = 'unread'"
                            class="rounded-full px-2.5 py-0.5 font-medium transition"
                            :class="filter === 'unread' ? 'bg-[var(--brand)] text-white' : 'bg-[var(--surface-2)] text-[var(--text-muted)] hover:text-[var(--text)]'"
                        >
                            Unread (3)
                        </button>
                        <button
                            type="button"
                            @click="filter = 'needs_human'"
                            class="rounded-full px-2.5 py-0.5 font-medium transition"
                            :class="filter === 'needs_human' ? 'bg-[var(--brand)] text-white' : 'bg-[var(--surface-2)] text-[var(--text-muted)] hover:text-[var(--text)]'"
                        >
                            Needs Human
                        </button>
                    </div>
                </div>

                <!-- Conversations Stream -->
                <div class="flex-1 overflow-y-auto divide-y divide-[var(--border)]">
                    <div
                        v-for="conv in conversations"
                        :key="conv.id"
                        @click="activeConv = conv"
                        class="flex cursor-pointer items-start gap-3 p-3 transition hover:bg-[var(--surface-2)]/60"
                        :class="activeConv.id === conv.id ? 'bg-[var(--surface-2)]' : ''"
                    >
                        <IgAvatar
                            :name="conv.contactName"
                            :initials="conv.contactInitials"
                            :bg-color="conv.contactAvatarColor"
                            size="md"
                            :has-ring="true"
                        />
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center justify-between">
                                <span class="font-semibold text-xs text-[var(--text)] truncate">{{ conv.contactName }}</span>
                                <span class="text-[10px] text-[var(--text-muted)]">{{ conv.lastMessageRelative }}</span>
                            </div>
                            <div class="text-[11px] text-[var(--text-muted)] truncate">{{ conv.contactHandle }}</div>
                            <p class="mt-1 text-xs text-[var(--text)] line-clamp-1" :class="conv.isUnread ? 'font-semibold' : ''">
                                {{ conv.lastMessageSnippet }}
                            </p>
                            <div class="mt-2 flex items-center justify-between text-[10px]">
                                <!-- 24h Window Timer -->
                                <span
                                    class="inline-flex items-center gap-1 rounded px-1.5 py-0.2 font-semibold"
                                    :class="conv.windowStatus === 'active' ? 'bg-emerald-500/10 text-emerald-600 dark:text-emerald-400' : conv.windowStatus === 'expiring' ? 'bg-amber-500/10 text-amber-600 dark:text-amber-400' : 'bg-rose-500/10 text-rose-600 dark:text-rose-400'"
                                >
                                    <Clock class="h-3 w-3" />
                                    <span>{{ conv.windowStatus === 'expired' ? 'Window expired' : `${conv.windowHoursRemaining}h left` }}</span>
                                </span>

                                <span v-if="conv.automationRunning" class="text-[var(--brand)] font-semibold">
                                    ⚡ Flow active
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Center Panel: Active Chat Thread -->
            <div class="hidden sm:flex flex-1 flex-col justify-between bg-[var(--surface)]">
                <!-- Chat Header -->
                <div class="flex h-14 items-center justify-between border-b border-[var(--border)] px-4">
                    <div class="flex items-center gap-3">
                        <IgAvatar
                            :name="activeConv.contactName"
                            :initials="activeConv.contactInitials"
                            :bg-color="activeConv.contactAvatarColor"
                            size="sm"
                        />
                        <div>
                            <div class="text-xs font-bold text-[var(--text)]">{{ activeConv.contactName }}</div>
                            <div class="text-[10px] text-[var(--text-muted)]">{{ activeConv.contactHandle }} • {{ activeConv.accountHandle }}</div>
                        </div>
                    </div>

                    <div class="flex items-center gap-2">
                        <!-- Policy Hint -->
                        <PolicyHint
                            title="24h Customer Care Window"
                            description="You can send freeform replies to this contact while the 24h window is active. If expired, only approved Human Agent tags can send a message within 7 days."
                        />
                        <StatusPill :status="activeConv.status" :variant="activeConv.status === 'open' ? 'live' : 'draft'" />
                    </div>
                </div>

                <!-- Messages Stream -->
                <div class="flex-1 overflow-y-auto p-4 space-y-3">
                    <div
                        v-for="msg in activeConv.messages"
                        :key="msg.id"
                        class="flex flex-col"
                        :class="msg.sender === 'user' ? 'items-end' : msg.isNote ? 'items-center' : 'items-start'"
                    >
                        <!-- Internal Agent Note (Yellow Tinted Style) -->
                        <div
                            v-if="msg.isNote"
                            class="my-2 max-w-md rounded-lg border border-amber-500/30 bg-amber-500/10 p-2.5 text-xs text-amber-800 dark:text-amber-200"
                        >
                            <div class="font-bold flex items-center gap-1">
                                <span>📌 Internal Note by {{ msg.noteAuthor }}</span>
                                <span class="font-normal text-[10px] text-[var(--text-muted)]">({{ msg.relativeTime }})</span>
                            </div>
                            <div class="mt-1">{{ msg.text }}</div>
                        </div>

                        <!-- Outbound Automated or Manual Message -->
                        <div
                            v-else-if="msg.sender === 'user'"
                            class="max-w-[75%] rounded-2xl rounded-br-sm bg-[var(--brand)] px-4 py-2 text-xs text-white shadow-sm"
                        >
                            <div v-if="msg.flowName" class="mb-1 text-[10px] font-bold text-white/80">
                                ⚡ Flow: {{ msg.flowName }}
                            </div>
                            <p>{{ msg.text }}</p>
                            <div class="mt-1 flex items-center justify-end gap-1 text-[9px] text-white/70">
                                <span>{{ msg.relativeTime }}</span>
                                <Check v-if="msg.status === 'read'" class="h-3 w-3" />
                            </div>
                        </div>

                        <!-- Inbound Contact Message -->
                        <div
                            v-else
                            class="max-w-[75%] rounded-2xl rounded-bl-sm border border-[var(--border)] bg-[var(--surface-2)] px-4 py-2 text-xs text-[var(--text)]"
                        >
                            <p>{{ msg.text }}</p>
                            <div class="mt-1 text-[9px] text-[var(--text-muted)]">{{ msg.relativeTime }}</div>
                        </div>
                    </div>
                </div>

                <!-- Composer -->
                <div class="border-t border-[var(--border)] p-3">
                    <div v-if="activeConv.windowStatus === 'expired'" class="mb-2 rounded bg-rose-500/10 p-2 text-xs text-rose-600 flex items-center justify-between">
                        <span>24-Hour window expired. Freeform automated responses are disabled.</span>
                        <button class="font-bold underline text-[11px]">Use Human Agent Tag (7d)</button>
                    </div>

                    <div class="flex items-center gap-2 rounded-[var(--radius-md)] border border-[var(--border)] bg-[var(--surface-2)] p-2">
                        <input
                            v-model="replyText"
                            type="text"
                            placeholder="Type a message or press '/' for saved replies..."
                            class="flex-1 bg-transparent text-xs text-[var(--text)] outline-none"
                            :disabled="activeConv.windowStatus === 'expired'"
                        />
                        <button type="button" class="p-1 text-[var(--text-muted)] hover:text-[var(--text)]">
                            <Smile class="h-4 w-4" />
                        </button>
                        <button type="button" class="p-1 text-[var(--text-muted)] hover:text-[var(--text)]">
                            <Paperclip class="h-4 w-4" />
                        </button>
                        <button
                            type="button"
                            class="rounded-[var(--radius-md)] bg-[var(--brand)] px-3 py-1.5 text-xs font-semibold text-white hover:bg-[var(--brand-600)]"
                            :disabled="activeConv.windowStatus === 'expired'"
                        >
                            Send
                        </button>
                    </div>
                </div>
            </div>

            <!-- Right Panel: Contact Profile & CRM Details (320px) -->
            <div class="hidden lg:flex w-80 flex-col border-l border-[var(--border)] bg-[var(--surface)] p-4 overflow-y-auto">
                <div class="flex flex-col items-center text-center pb-4 border-b border-[var(--border)]">
                    <IgAvatar
                        :name="activeConv.contactName"
                        :initials="activeConv.contactInitials"
                        :bg-color="activeConv.contactAvatarColor"
                        size="lg"
                    />
                    <h3 class="mt-2 text-sm font-bold text-[var(--text)]">{{ activeConv.contactName }}</h3>
                    <div class="text-xs text-[var(--text-muted)]">{{ activeConv.contactHandle }}</div>
                </div>

                <!-- Custom Fields -->
                <div class="mt-4 space-y-3">
                    <div class="text-xs font-bold uppercase tracking-wider text-[var(--text-muted)]">Custom Fields</div>
                    <div v-for="(val, key) in activeConv.customFields" :key="key" class="flex justify-between text-xs">
                        <span class="text-[var(--text-muted)]">{{ key }}</span>
                        <span class="font-semibold text-[var(--text)]">{{ val }}</span>
                    </div>
                </div>

                <!-- Tags -->
                <div class="mt-6 space-y-2">
                    <div class="text-xs font-bold uppercase tracking-wider text-[var(--text-muted)]">Tags</div>
                    <div class="flex flex-wrap gap-1.5">
                        <span
                            v-for="tag in activeConv.tags"
                            :key="tag"
                            class="rounded-full bg-[var(--brand)]/10 px-2.5 py-0.5 text-xs font-semibold text-[var(--brand)]"
                        >
                            {{ tag }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </AppShell>
</template>
