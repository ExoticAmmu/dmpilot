<script setup lang="ts">
import { ref } from 'vue';
import { Form, Head } from '@inertiajs/vue3';
import InputError from '@/components/InputError.vue';
import PasswordInput from '@/components/PasswordInput.vue';
import SocialAuthButtons from '@/components/SocialAuthButtons.vue';
import TextLink from '@/components/TextLink.vue';
import { Button } from '@/components/ui/button';
import { Checkbox } from '@/components/ui/checkbox';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import { register } from '@/routes';
import { store } from '@/routes/login';
import { request } from '@/routes/password';
import { Shield, UserCheck } from '@lucide/vue';

defineOptions({
    layout: {
        title: 'Log in to your account',
        description: 'Enter your email and password below to log in',
    },
});

defineProps<{
    status?: string;
    canResetPassword: boolean;
}>();

const email = ref('');
const password = ref('');
const selectedRole = ref<string | null>(null);

const demoAccounts = [
    {
        role: 'admin',
        label: 'Admin',
        email: 'admin@replyflow.com',
        password: 'password',
        icon: Shield,
        badgeClass:
            'bg-purple-100 text-purple-800 hover:bg-purple-200 border-purple-300',
    },
    {
        role: 'user',
        label: 'User',
        email: 'creator@replyflow.com',
        password: 'password',
        icon: UserCheck,
        badgeClass:
            'bg-blue-100 text-primary hover:bg-blue-200 border-blue-300',
    },
] as const;

const fillCredentials = (account: (typeof demoAccounts)[number]) => {
    email.value = account.email;
    password.value = account.password;
    selectedRole.value = account.role;
};
</script>

<template>
    <Head title="Log in" />

    <div
        v-if="status"
        class="mb-4 text-center text-sm font-medium text-green-600"
    >
        {{ status }}
    </div>

    <!-- 1-Click Auto Fill Demo Roles -->
    <div class="bg-muted/30 space-y-2.5 rounded-xl border p-3.5">
        <div class="flex items-center justify-between">
            <span
                class="text-muted-foreground flex items-center gap-1.5 text-xs font-semibold tracking-wider uppercase"
            >
                <span
                    class="size-2 animate-pulse rounded-full bg-emerald-500"
                />
                1-Click Demo Login
            </span>
            <span class="text-muted-foreground text-[11px]">Click to fill</span>
        </div>
        <div class="grid grid-cols-2 gap-2">
            <button
                v-for="account in demoAccounts"
                :key="account.role"
                type="button"
                @click="fillCredentials(account)"
                :class="[
                    'flex cursor-pointer items-center justify-center gap-1.5 rounded-lg border px-2.5 py-1.5 text-xs font-medium shadow-xs transition-all active:scale-95',
                    account.badgeClass,
                    selectedRole === account.role
                        ? 'ring-primary font-semibold ring-2 ring-offset-1'
                        : 'opacity-85 hover:opacity-100',
                ]"
            >
                <component :is="account.icon" class="size-3.5 shrink-0" />
                <span>{{ account.label }}</span>
            </button>
        </div>
    </div>

    <Form
        v-bind="store.form()"
        :reset-on-success="['password']"
        v-slot="{ errors, processing }"
        class="flex flex-col gap-6"
    >
        <div class="grid gap-6">
            <div class="grid gap-2">
                <Label for="email">Email address</Label>
                <Input
                    id="email"
                    v-model="email"
                    type="email"
                    name="email"
                    required
                    autofocus
                    :tabindex="1"
                    autocomplete="email"
                    placeholder="email@example.com"
                />
                <InputError :message="errors.email" />
            </div>

            <div class="grid gap-2">
                <div class="flex items-center justify-between">
                    <Label for="password">Password</Label>
                    <TextLink
                        v-if="canResetPassword"
                        :href="request()"
                        class="text-sm"
                        :tabindex="5"
                    >
                        Forgot your password?
                    </TextLink>
                </div>
                <PasswordInput
                    id="password"
                    v-model="password"
                    name="password"
                    required
                    :tabindex="2"
                    autocomplete="current-password"
                    placeholder="Password"
                />
                <InputError :message="errors.password" />
            </div>

            <div class="flex items-center justify-between">
                <Label for="remember" class="flex items-center space-x-3">
                    <Checkbox id="remember" name="remember" :tabindex="3" />
                    <span>Remember me</span>
                </Label>
            </div>

            <Button
                type="submit"
                class="mt-4 w-full"
                :tabindex="4"
                :disabled="processing"
                data-test="login-button"
            >
                <Spinner v-if="processing" />
                Log in
            </Button>

            <SocialAuthButtons class="mt-2" />
        </div>

        <div class="text-muted-foreground text-center text-sm">
            Don't have an account?
            <TextLink :href="register()" :tabindex="5">Sign up</TextLink>
        </div>
    </Form>
</template>
