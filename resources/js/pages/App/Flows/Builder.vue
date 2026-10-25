<script setup lang="ts">
import { ref, computed, onMounted, watch } from 'vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import {
 ArrowLeft,
 CheckCircle2,
 Smartphone,
 Zap,
 MessageSquare,
 Link2,
 Film,
 Sliders,
 HelpCircle,
 Clock,
 Plus,
 X,
 Trash2,
 ExternalLink,
 Sparkles,
 UserCheck,
 Mail,
 Send,
 AlertCircle,
 Info
} from '@lucide/vue';

interface Account {
 id: number;
 username: string;
 name: string;
 profile_picture_url?: string;
}

interface MediaItem {
 id: string;
 caption?: string;
 media_type: string;
 permalink?: string;
 thumbnail_url?: string;
 media_url?: string;
 timestamp?: string;
}

const props = defineProps<{
 accounts: Account[];
 automation?: any;
 mode: 'create' | 'edit';
}>();

const selectedAccount = computed(() => {
 return props.accounts.find(a => a.id === form.instagram_account_id) || props.accounts[0];
});

// Form state
const form = useForm({
 instagram_account_id: props.automation?.instagram_account_id || (props.accounts[0]?.id ?? 0),
 name: props.automation?.name || 'Comment to DM Lead Automation',
 priority: props.automation?.priority ?? 0,
 trigger_type: props.automation?.trigger_type || 'comment',
 media_scope: props.automation?.media_scope || 'specific',
 target_media_id: props.automation?.target_media_id || '',
 target_media_permalink: props.automation?.target_media_permalink || '',
 match_type: props.automation?.match_type || 'contains',
 whole_word: props.automation?.whole_word ?? true,
 keywords: (props.automation?.keywords || ['LINK', 'GUIDE', 'ACCESS']) as string[],
 include_replies: props.automation?.include_replies ?? false,
 allow_repeat: props.automation?.allow_repeat ?? false,
 repeat_cooldown_hours: props.automation?.repeat_cooldown_hours ?? 24,
 reply_to_comment: props.automation?.reply_to_comment ?? true,
 comment_reply_variations: (props.automation?.comment_reply_variations || [
"Sent you a DM! Check your requests folder 📥",
"Just sent the link to your inbox! 🎁",
"Check your DMs! Sent it over ✨"
 ]) as string[],
 require_follow: props.automation?.require_follow ?? false,
 collect_email: props.automation?.collect_email ?? false,
 follow_gate_payload: props.automation?.follow_gate_payload || {
 text:"Thanks for commenting! You need to be following us to unlock this link. Follow our page, then tap the button below 👇",
 quick_replies: [{ title:"I've followed ✅", action:"FOLLOWED" }]
 },
 email_prompt_payload: props.automation?.email_prompt_payload || {
 text:"Reply with your email address and I'll send the download link straight to your inbox! (Reply STOP anytime to opt-out)"
 },
 dm_payload: props.automation?.dm_payload || {
 text:"Here is the exclusive resource you requested! Tap below to open it 🚀",
 buttons: [
 { title:"Get Access Now", url:"https://example.com/guide" }
 ],
 quick_replies: []
 }
});

// Keyword input
const keywordInput = ref('');
function addKeyword() {
 const val = keywordInput.value.trim().toUpperCase();
 if (val && !form.keywords.includes(val)) {
 form.keywords.push(val);
 keywordInput.value = '';
 }
}
function removeKeyword(index: number) {
 form.keywords.splice(index, 1);
}

// Public reply variation input
const newVariation = ref('');
function addVariation() {
 const val = newVariation.value.trim();
 if (val && !form.comment_reply_variations.includes(val)) {
 form.comment_reply_variations.push(val);
 newVariation.value = '';
 }
}
function removeVariation(index: number) {
 form.comment_reply_variations.splice(index, 1);
}

// Button management
function addButton() {
 if (!form.dm_payload.buttons) form.dm_payload.buttons = [];
 if (form.dm_payload.buttons.length < 3) {
 form.dm_payload.buttons.push({ title: 'Download Link', url: 'https://' });
 }
}
function removeButton(index: number) {
 form.dm_payload.buttons.splice(index, 1);
}

// Media fetching
const mediaList = ref<MediaItem[]>([]);
const isLoadingMedia = ref(false);

async function fetchMedia() {
 if (!form.instagram_account_id) return;
 isLoadingMedia.value = true;
 try {
 const res = await fetch(`/app/instagram/${form.instagram_account_id}/media`);
 const json = await res.json();
 mediaList.value = json.data || [];
 } catch (e) {
 console.error(e);
 } finally {
 isLoadingMedia.value = false;
 }
}

onMounted(() => {
 fetchMedia();
});

watch(() => form.instagram_account_id, () => {
 fetchMedia();
});

function selectMedia(media: MediaItem) {
 form.target_media_id = media.id;
 form.target_media_permalink = media.permalink || '';
}

function submitForm() {
 if (props.mode === 'create') {
 form.post('/app/flows');
 } else {
 form.put(`/app/flows/${props.automation.id}`);
 }
}
</script>

<template>
 <AppLayout :no-padding="true">
 <Head :title="mode === 'create' ? 'Create Automation • DM Pilot' : 'Edit Automation • DM Pilot'" />

 <div class="flex flex-col w-full h-[calc(100vh-4rem)] overflow-hidden bg-[var(--surface)]">
 <!-- Top Action Header -->
 <header class="w-full h-14 bg-[var(--surface)] border-b border-[var(--border)] px-6 flex items-center justify-between shrink-0 z-20">
 <div class="flex items-center gap-3">
 <Link
 href="/app/flows"
 class="rounded-[var(--radius-md)] p-1.5 text-[var(--text-muted)] hover:bg-[var(--surface-2)] hover:text-[var(--text)] transition"
 >
 <ArrowLeft class="h-4 w-4" />
 </Link>
 <div>
 <input
 v-model="form.name"
 type="text"
 placeholder="Automation Name"
 class="font-bold text-sm text-[var(--text)] bg-transparent border-b border-transparent hover:border-[var(--border)] focus:border-[var(--brand)] outline-none px-1 py-0.5"
 />
 </div>
 </div>

 <div class="flex items-center gap-3">
 <button
 @click="submitForm"
 :disabled="form.processing"
 type="button"
 class="inline-flex items-center gap-1.5 rounded-[var(--radius-md)] bg-[var(--brand)] px-4 py-2 text-xs font-semibold text-white hover:bg-[var(--brand-600)] disabled:opacity-50 transition"
 >
 <CheckCircle2 class="h-3.5 w-3.5" />
 <span>{{ mode === 'create' ? 'Save & Activate Automation' : 'Update Automation' }}</span>
 </button>
 </div>
 </header>

 <!-- Main Workspace: Split Pane (Config on Left, Live Simulator on Right) -->
 <div class="flex-1 flex overflow-hidden">
 <!-- Left Pane: Configuration Panels -->
 <div class="flex-1 overflow-y-auto p-6 lg:p-8 space-y-6 max-w-4xl border-r border-[var(--border)]">
 <!-- Error Summary -->
 <div v-if="Object.keys(form.errors).length > 0" class="rounded-[var(--radius-md)] border border-rose-500/30 bg-rose-500/10 p-4">
 <div class="flex items-center gap-2 text-rose-600 font-semibold text-xs">
 <AlertCircle class="h-4 w-4" />
 <span>Please review the errors below:</span>
 </div>
 <ul class="mt-2 list-disc list-inside text-xs text-rose-600 space-y-1">
 <li v-for="(err, key) in form.errors" :key="key">{{ err }}</li>
 </ul>
 </div>

 <!-- Step 1: Instagram Account & Trigger -->
 <section class="rounded-[var(--radius-lg)] border border-[var(--border)] bg-[var(--surface)] p-6 space-y-4">
 <div class="flex items-center gap-2 border-b border-[var(--border)] pb-3">
 <Zap class="h-4 w-4 text-[var(--brand)]" />
 <h2 class="text-sm font-bold text-[var(--text)]">1. Choose Trigger & Account</h2>
 </div>

 <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
 <div>
 <label class="block text-xs font-semibold text-[var(--text)] mb-1">Instagram Business Account</label>
 <select
 v-model="form.instagram_account_id"
 class="w-full rounded-[var(--radius-md)] border border-[var(--border)] bg-[var(--surface-2)] p-2 text-xs text-[var(--text)]"
 >
 <option v-for="a in accounts" :key="a.id" :value="a.id">@{{ a.username }} ({{ a.name }})</option>
 </select>
 </div>

 <div>
 <label class="block text-xs font-semibold text-[var(--text)] mb-1">Trigger Event</label>
 <select
 v-model="form.trigger_type"
 class="w-full rounded-[var(--radius-md)] border border-[var(--border)] bg-[var(--surface-2)] p-2 text-xs text-[var(--text)]"
 >
 <option value="comment">User comments on a Post or Reel</option>
 <option value="story_reply">User replies to your Story</option>
 <option value="story_mention">User mentions your @handle in their Story</option>
 <option value="dm_keyword">User sends a Direct Message keyword</option>
 </select>
 </div>
 </div>

 <!-- Media Scope (for comments) -->
 <div v-if="form.trigger_type === 'comment'" class="space-y-3 pt-2">
 <label class="block text-xs font-semibold text-[var(--text)]">Which Post or Reel?</label>
 <div class="grid grid-cols-3 gap-3">
 <label
 :class="[
 'flex flex-col items-center justify-center p-3 rounded-[var(--radius-md)] border text-center cursor-pointer transition',
 form.media_scope === 'specific' ? 'border-[var(--brand)] bg-[var(--brand)]/5 text-[var(--brand)] font-semibold' : 'border-[var(--border)] hover:bg-[var(--surface-2)] text-[var(--text)]'
 ]"
 >
 <input type="radio" value="specific" v-model="form.media_scope" class="sr-only" />
 <Film class="h-4 w-4 mb-1" />
 <span class="text-xs">Specific Post / Reel</span>
 </label>

 <label
 :class="[
 'flex flex-col items-center justify-center p-3 rounded-[var(--radius-md)] border text-center cursor-pointer transition',
 form.media_scope === 'next_post' ? 'border-[var(--brand)] bg-[var(--brand)]/5 text-[var(--brand)] font-semibold' : 'border-[var(--border)] hover:bg-[var(--surface-2)] text-[var(--text)]'
 ]"
 >
 <input type="radio" value="next_post" v-model="form.media_scope" class="sr-only" />
 <Clock class="h-4 w-4 mb-1" />
 <span class="text-xs">Next Post (Auto-bind)</span>
 </label>

 <label
 :class="[
 'flex flex-col items-center justify-center p-3 rounded-[var(--radius-md)] border text-center cursor-pointer transition',
 form.media_scope === 'all' ? 'border-[var(--brand)] bg-[var(--brand)]/5 text-[var(--brand)] font-semibold' : 'border-[var(--border)] hover:bg-[var(--surface-2)] text-[var(--text)]'
 ]"
 >
 <input type="radio" value="all" v-model="form.media_scope" class="sr-only" />
 <Sparkles class="h-4 w-4 mb-1" />
 <span class="text-xs">All Posts & Reels</span>
 </label>
 </div>

 <!-- Media Picker Grid -->
 <div v-if="form.media_scope === 'specific'" class="mt-4 border border-[var(--border)] rounded-[var(--radius-md)] p-4 bg-[var(--surface-2)]/30">
 <div class="flex items-center justify-between mb-3">
 <span class="text-xs font-semibold text-[var(--text)]">Select Post or Reel:</span>
 <span v-if="isLoadingMedia" class="text-[11px] text-[var(--text-muted)]">Loading posts from Instagram...</span>
 </div>

 <div v-if="mediaList.length > 0" class="grid grid-cols-4 sm:grid-cols-6 gap-3">
 <div
 v-for="item in mediaList"
 :key="item.id"
 @click="selectMedia(item)"
 :class="[
 'aspect-square relative rounded-[var(--radius-md)] overflow-hidden cursor-pointer border-2 transition group',
 form.target_media_id === item.id ? 'border-[var(--brand)] ring-2 ring-[var(--brand)]/30' : 'border-transparent hover:border-[var(--border)]'
 ]"
 >
 <img
 :src="item.thumbnail_url || item.media_url || 'https://via.placeholder.com/150'"
 class="w-full h-full object-cover"
 alt="media"
 />
 <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition flex items-end p-1">
 <span class="text-[10px] text-white line-clamp-1">{{ item.caption || 'Post' }}</span>
 </div>
 </div>
 </div>
 <div v-else-if="!isLoadingMedia" class="text-xs text-[var(--text-muted)] text-center py-4">
 No posts found for this account or token permission needed. You can paste the target Media ID manually below.
 </div>

 <div class="mt-3">
 <label class="block text-[11px] text-[var(--text-muted)] mb-1">Target Media ID (manual or selected)</label>
 <input
 v-model="form.target_media_id"
 type="text"
 placeholder="e.g. 1792837482910"
 class="w-full rounded-[var(--radius-md)] border border-[var(--border)] bg-[var(--surface)] p-2 text-xs text-[var(--text)] outline-none font-mono"
 />
 </div>
 </div>
 </div>
 </section>

 <!-- Step 2: Keywords & Match Rules -->
 <section class="rounded-[var(--radius-lg)] border border-[var(--border)] bg-[var(--surface)] p-6 space-y-4">
 <div class="flex items-center gap-2 border-b border-[var(--border)] pb-3">
 <Sliders class="h-4 w-4 text-[var(--brand)]" />
 <h2 class="text-sm font-bold text-[var(--text)]">2. Keywords & Matching Rules</h2>
 </div>

 <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
 <div>
 <label class="block text-xs font-semibold text-[var(--text)] mb-1">Match Type</label>
 <select
 v-model="form.match_type"
 class="w-full rounded-[var(--radius-md)] border border-[var(--border)] bg-[var(--surface-2)] p-2 text-xs text-[var(--text)]"
 >
 <option value="contains">Contains keyword (Whole word by default)</option>
 <option value="exact">Exact match only</option>
 <option value="any">Any comment / message (Trigger on all)</option>
 </select>
 </div>

 <div class="flex items-center pt-5">
 <label class="flex items-center gap-2 text-xs text-[var(--text)] cursor-pointer">
 <input type="checkbox" v-model="form.whole_word" class="rounded text-[var(--brand)]" />
 <span>Whole-word boundary (prevents"unlink" matching"link")</span>
 </label>
 </div>
 </div>

 <!-- Keyword Chips -->
 <div v-if="form.match_type !== 'any'" class="space-y-2">
 <label class="block text-xs font-semibold text-[var(--text)]">Trigger Keywords (case-insensitive & accent-normalizing)</label>
 <div class="flex flex-wrap gap-2 p-3 rounded-[var(--radius-md)] border border-[var(--border)] bg-[var(--surface-2)]/30 min-h-[48px] items-center">
 <span
 v-for="(kw, idx) in form.keywords"
 :key="idx"
 class="inline-flex items-center gap-1 rounded bg-[var(--surface)] border border-[var(--border)] px-2.5 py-1 text-xs font-mono font-medium text-[var(--text)]"
 >
 <span>{{ kw }}</span>
 <button @click="removeKeyword(idx)" type="button" class="text-[var(--text-muted)] hover:text-rose-500">
 <X class="h-3 w-3" />
 </button>
 </span>

 <div class="flex items-center gap-1">
 <input
 v-model="keywordInput"
 @keydown.enter.prevent="addKeyword"
 type="text"
 placeholder="Type keyword & press Enter..."
 class="bg-transparent text-xs text-[var(--text)] outline-none min-w-[140px] px-1"
 />
 <button @click="addKeyword" type="button" class="text-xs text-[var(--brand)] font-semibold px-2">Add</button>
 </div>
 </div>
 </div>

 <!-- Deduplication -->
 <div class="pt-2 flex items-center justify-between border-t border-[var(--border)]">
 <div>
 <div class="text-xs font-semibold text-[var(--text)]">Per-User Deduplication</div>
 <div class="text-[11px] text-[var(--text-muted)]">Prevent spamming followers who comment multiple times</div>
 </div>
 <div class="flex items-center gap-3">
 <label class="flex items-center gap-2 text-xs text-[var(--text)] cursor-pointer">
 <input type="checkbox" v-model="form.allow_repeat" class="rounded text-[var(--brand)]" />
 <span>Allow repeat triggers</span>
 </label>
 <div v-if="form.allow_repeat" class="flex items-center gap-1">
 <input
 v-model="form.repeat_cooldown_hours"
 type="number"
 min="1"
 class="w-16 rounded border border-[var(--border)] bg-[var(--surface-2)] p-1 text-xs text-center text-[var(--text)]"
 />
 <span class="text-[11px] text-[var(--text-muted)]">hours cooldown</span>
 </div>
 </div>
 </div>
 </section>

 <!-- Step 3: Rotating Public Replies -->
 <section v-if="form.trigger_type === 'comment'" class="rounded-[var(--radius-lg)] border border-[var(--border)] bg-[var(--surface)] p-6 space-y-4">
 <div class="flex items-center justify-between border-b border-[var(--border)] pb-3">
 <div class="flex items-center gap-2">
 <MessageSquare class="h-4 w-4 text-[var(--brand)]" />
 <h2 class="text-sm font-bold text-[var(--text)]">3. Rotating Public Comment Replies</h2>
 </div>
 <label class="flex items-center gap-2 text-xs text-[var(--text)] cursor-pointer">
 <input type="checkbox" v-model="form.reply_to_comment" class="rounded text-[var(--brand)]" />
 <span>Enable Public Reply</span>
 </label>
 </div>

 <div v-if="form.reply_to_comment" class="space-y-3">
 <p class="text-xs text-[var(--text-muted)]">
 A rotating comment reply is posted only <em>after</em> the DM is successfully delivered, with a random 10–90 second delay to simulate human response time.
 </p>

 <div class="space-y-2">
 <div
 v-for="(variation, idx) in form.comment_reply_variations"
 :key="idx"
 class="flex items-center gap-2"
 >
 <input
 v-model="form.comment_reply_variations[idx]"
 type="text"
 class="flex-1 rounded-[var(--radius-md)] border border-[var(--border)] bg-[var(--surface-2)] p-2 text-xs text-[var(--text)]"
 />
 <button @click="removeVariation(idx)" type="button" class="text-[var(--text-muted)] hover:text-rose-500">
 <Trash2 class="h-4 w-4" />
 </button>
 </div>
 </div>

 <div class="flex items-center gap-2">
 <input
 v-model="newVariation"
 @keydown.enter.prevent="addVariation"
 type="text"
 placeholder="Add reply variation..."
 class="flex-1 rounded-[var(--radius-md)] border border-[var(--border)] bg-[var(--surface-2)] p-2 text-xs text-[var(--text)]"
 />
 <button
 @click="addVariation"
 type="button"
 class="rounded-[var(--radius-md)] border border-[var(--border)] bg-[var(--surface)] px-3 py-2 text-xs font-semibold text-[var(--text)] hover:bg-[var(--surface-2)]"
 >
 Add
 </button>
 </div>
 </div>
 </section>

 <!-- Step 4: Follow Gate & Lead Capture -->
 <section class="rounded-[var(--radius-lg)] border border-[var(--border)] bg-[var(--surface)] p-6 space-y-4">
 <div class="flex items-center gap-2 border-b border-[var(--border)] pb-3">
 <UserCheck class="h-4 w-4 text-[var(--brand)]" />
 <h2 class="text-sm font-bold text-[var(--text)]">4. Growth Gates (Follow Gate & Email Capture)</h2>
 </div>

 <!-- Follow Gate -->
 <div class="rounded-[var(--radius-md)] border border-[var(--border)] p-4 space-y-3">
 <div class="flex items-center justify-between">
 <div>
 <div class="text-xs font-semibold text-[var(--text)] flex items-center gap-1.5">
 <span>Follower Gate (Follow-to-Unlock)</span>
 <span class="rounded bg-amber-500/10 px-1.5 py-0.2 text-[10px] text-amber-600 font-semibold">Growth Booster</span>
 </div>
 <div class="text-[11px] text-[var(--text-muted)]">Checks if the user follows @{{ selectedAccount?.username }} before sending the link</div>
 </div>
 <input type="checkbox" v-model="form.require_follow" class="rounded text-[var(--brand)]" />
 </div>

 <div v-if="form.require_follow" class="pt-2 space-y-2">
 <label class="block text-xs font-semibold text-[var(--text)]">Nudge Message Text</label>
 <textarea
 v-model="form.follow_gate_payload.text"
 rows="2"
 class="w-full rounded-[var(--radius-md)] border border-[var(--border)] bg-[var(--surface-2)] p-2 text-xs text-[var(--text)]"
 ></textarea>
 </div>
 </div>

 <!-- Email Capture -->
 <div class="rounded-[var(--radius-md)] border border-[var(--border)] p-4 space-y-3">
 <div class="flex items-center justify-between">
 <div>
 <div class="text-xs font-semibold text-[var(--text)] flex items-center gap-1.5">
 <span>Lead Capture (Email Verification)</span>
 <span class="rounded bg-indigo-500/10 px-1.5 py-0.2 text-[10px] text-indigo-600 font-semibold">CRM Sync</span>
 </div>
 <div class="text-[11px] text-[var(--text-muted)]">Asks user for email in DM and records GDPR-compliant consent before sending link</div>
 </div>
 <input type="checkbox" v-model="form.collect_email" class="rounded text-[var(--brand)]" />
 </div>

 <div v-if="form.collect_email" class="pt-2 space-y-2">
 <label class="block text-xs font-semibold text-[var(--text)]">Email Prompt Message</label>
 <textarea
 v-model="form.email_prompt_payload.text"
 rows="2"
 class="w-full rounded-[var(--radius-md)] border border-[var(--border)] bg-[var(--surface-2)] p-2 text-xs text-[var(--text)]"
 ></textarea>
 </div>
 </div>
 </section>

 <!-- Step 5: Direct Message Delivery Composer -->
 <section class="rounded-[var(--radius-lg)] border border-[var(--border)] bg-[var(--surface)] p-6 space-y-4">
 <div class="flex items-center justify-between border-b border-[var(--border)] pb-3">
 <div class="flex items-center gap-2">
 <Send class="h-4 w-4 text-[var(--brand)]" />
 <h2 class="text-sm font-bold text-[var(--text)]">5. Direct Message Content (Final Resource Delivery)</h2>
 </div>
 <span class="text-xs text-[var(--text-muted)] font-mono">
 {{ form.dm_payload.text.length }} / {{ form.dm_payload.buttons?.length ? 640 : 1000 }} chars
 </span>
 </div>

 <div class="space-y-3">
 <div>
 <label class="block text-xs font-semibold text-[var(--text)] mb-1">Message Text</label>
 <textarea
 v-model="form.dm_payload.text"
 rows="4"
 :maxlength="form.dm_payload.buttons?.length ? 640 : 1000"
 class="w-full rounded-[var(--radius-md)] border border-[var(--border)] bg-[var(--surface-2)] p-3 text-xs text-[var(--text)] outline-none"
 ></textarea>
 </div>

 <!-- Link Buttons -->
 <div class="space-y-3 pt-2">
 <div class="flex items-center justify-between">
 <label class="text-xs font-semibold text-[var(--text)] flex items-center gap-1.5">
 <Link2 class="h-3.5 w-3.5 text-[var(--brand)]" />
 <span>Link Buttons (Meta Button Template, max 3)</span>
 </label>
 <button
 v-if="!form.dm_payload.buttons || form.dm_payload.buttons.length < 3"
 @click="addButton"
 type="button"
 class="inline-flex items-center gap-1 text-xs text-[var(--brand)] font-semibold hover:underline"
 >
 <Plus class="h-3.5 w-3.5" />
 <span>Add Button</span>
 </button>
 </div>

 <div v-if="form.dm_payload.buttons && form.dm_payload.buttons.length > 0" class="space-y-2">
 <div
 v-for="(btn, idx) in form.dm_payload.buttons"
 :key="idx"
 class="flex items-center gap-2 rounded-[var(--radius-md)] border border-[var(--border)] p-2.5 bg-[var(--surface-2)]/40"
 >
 <input
 v-model="btn.title"
 type="text"
 maxlength="20"
 placeholder="Button Title (max 20)"
 class="w-40 rounded border border-[var(--border)] bg-[var(--surface)] p-1.5 text-xs text-[var(--text)]"
 />
 <input
 v-model="btn.url"
 type="url"
 placeholder="https://..."
 class="flex-1 rounded border border-[var(--border)] bg-[var(--surface)] p-1.5 text-xs text-[var(--text)] font-mono"
 />
 <button @click="removeButton(idx)" type="button" class="text-[var(--text-muted)] hover:text-rose-500">
 <Trash2 class="h-4 w-4" />
 </button>
 </div>
 <p class="text-[11px] text-[var(--text-muted)]">
 URLs are automatically converted to trackable short links with tamper-proof follower attribution.
 </p>
 </div>
 </div>
 </div>
 </section>
 </div>

 <!-- Right Pane: Real-Time Mobile Phone Simulator Preview -->
 <div class="hidden xl:flex w-[420px] shrink-0 bg-[var(--surface-2)]/50 p-8 flex-col items-center justify-center border-l border-[var(--border)]">
 <div class="text-xs font-semibold text-[var(--text-muted)] mb-4 flex items-center gap-1.5">
 <Smartphone class="h-4 w-4 text-[var(--brand)]" />
 <span>Live Instagram DM Preview</span>
 </div>

 <!-- Smartphone Device Frame -->
 <div class="w-[320px] h-[640px] rounded-[40px] border-4 border-zinc-800 bg-white dark:bg-black overflow-hidden flex flex-col relative">
 <!-- Top Notch -->
 <div class="w-full h-8 bg-zinc-900 flex items-center justify-between px-6 text-white text-[10px]">
 <span>9:41</span>
 <div class="w-16 h-4 bg-black rounded-full mx-auto"></div>
 <span>5G</span>
 </div>

 <!-- Instagram Header Bar -->
 <div class="h-12 border-b border-zinc-200 dark:border-zinc-800 flex items-center justify-between px-4">
 <div class="flex items-center gap-2">
 <div class="h-7 w-7 rounded-full bg-gradient-to-tr from-amber-500 via-rose-500 to-purple-600 p-[1.5px]">
 <div class="h-full w-full rounded-full bg-zinc-900 flex items-center justify-center text-white text-[10px] font-bold">
 {{ selectedAccount?.username?.charAt(0).toUpperCase() || 'I' }}
 </div>
 </div>
 <div>
 <div class="text-[11px] font-bold text-zinc-900 dark:text-white leading-tight">
 {{ selectedAccount?.username || 'instagram' }}
 </div>
 <div class="text-[9px] text-zinc-500">Active now</div>
 </div>
 </div>
 <div class="text-[11px] text-zinc-500">•••</div>
 </div>

 <!-- Conversation Messages Area -->
 <div class="flex-1 p-4 overflow-y-auto space-y-4 text-xs">
 <!-- Inbound Comment / Trigger representation -->
 <div class="flex justify-end">
 <div class="bg-blue-600 text-white rounded-2xl rounded-br-xs px-3.5 py-2 max-w-[80%] text-xs">
 {{ form.keywords[0] || 'LINK' }}
 </div>
 </div>

 <!-- Follow Gate Stage (if enabled) -->
 <div v-if="form.require_follow" class="flex justify-start">
 <div class="bg-zinc-100 dark:bg-zinc-800 text-zinc-900 dark:text-zinc-100 rounded-2xl rounded-bl-xs p-3 max-w-[85%] text-xs space-y-2 border border-zinc-200 dark:border-zinc-700">
 <p>{{ form.follow_gate_payload.text }}</p>
 <div class="pt-1">
 <div class="rounded-lg bg-zinc-200 dark:bg-zinc-700 py-1.5 text-center font-bold text-[11px] text-blue-600 dark:text-blue-400">
 I've followed ✅
 </div>
 </div>
 </div>
 </div>

 <!-- Email Capture Stage (if enabled) -->
 <div v-if="form.collect_email" class="flex justify-start">
 <div class="bg-zinc-100 dark:bg-zinc-800 text-zinc-900 dark:text-zinc-100 rounded-2xl rounded-bl-xs p-3 max-w-[85%] text-xs border border-zinc-200 dark:border-zinc-700">
 <p>{{ form.email_prompt_payload.text }}</p>
 </div>
 </div>

 <!-- Final Delivery DM Message Bubble -->
 <div class="flex justify-start">
 <div class="bg-zinc-100 dark:bg-zinc-800 text-zinc-900 dark:text-zinc-100 rounded-2xl rounded-bl-xs max-w-[90%] text-xs overflow-hidden border border-zinc-200 dark:border-zinc-700">
 <div class="p-3">
 <p class="whitespace-pre-wrap">{{ form.dm_payload.text || 'Your direct message will appear here...' }}</p>
 </div>

 <!-- Rendered Buttons -->
 <div v-if="form.dm_payload.buttons && form.dm_payload.buttons.length > 0" class="border-t border-zinc-200 dark:border-zinc-700 divide-y divide-zinc-200 dark:divide-zinc-700">
 <div
 v-for="(btn, i) in form.dm_payload.buttons"
 :key="i"
 class="py-2.5 px-3 text-center text-[11px] font-semibold text-blue-600 dark:text-blue-400 hover:bg-zinc-200/50 dark:hover:bg-zinc-700/50 flex items-center justify-center gap-1"
 >
 <span>{{ btn.title || 'Button' }}</span>
 <ExternalLink class="h-3 w-3" />
 </div>
 </div>
 </div>
 </div>
 </div>

 <!-- Instagram Bottom Input Bar Mock -->
 <div class="h-12 border-t border-zinc-200 dark:border-zinc-800 px-3 flex items-center justify-between text-zinc-400">
 <span class="text-[11px]">Message...</span>
 <div class="flex items-center gap-2">
 <span class="text-xs">🎤</span>
 <span class="text-xs">🖼️</span>
 </div>
 </div>
 </div>
 </div>
 </div>
 </div>
 </AppLayout>
</template>
