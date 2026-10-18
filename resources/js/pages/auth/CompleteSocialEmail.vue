<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3';
import InstagramIcon from '@/components/icons/InstagramIcon.vue';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';

interface Props {
    token: string;
    provider: string;
    provider_username?: string | null;
    provider_avatar?: string | null;
}

const props = defineProps<Props>();

const form = useForm({
    token: props.token,
    name: props.provider_username || '',
    email: '',
});

const submit = () => {
    form.post('/auth/social/complete-email');
};
</script>

<template>
    <div class="flex min-h-screen items-center justify-center bg-background px-4 py-12 sm:px-6 lg:px-8">
        <Head title="Complete Your Registration" />

        <div class="w-full max-w-md space-y-6 rounded-2xl border border-border bg-card p-8 shadow-xl">
            <!-- Header -->
            <div class="text-center">
                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-tr from-amber-500 via-pink-500 to-purple-600 text-white shadow-md">
                    <InstagramIcon class="h-7 w-7 text-white" />
                </div>

                <h1 class="mt-4 text-2xl font-bold tracking-tight text-foreground">
                    Complete Your Registration
                </h1>
                <p class="mt-2 text-xs text-muted-foreground sm:text-sm">
                    You've authorized via <span class="font-semibold capitalize text-foreground">{{ provider }}</span>. Meta does not share your email address directly, so please enter your email below to finish setting up your account.
                </p>

                <div v-if="provider_username" class="mt-3 inline-flex items-center gap-2 rounded-full bg-accent/60 px-3 py-1 text-xs font-medium text-foreground">
                    <img
                        v-if="provider_avatar"
                        :src="provider_avatar"
                        alt="Profile avatar"
                        class="h-4 w-4 rounded-full object-cover"
                    />
                    <span>@{{ provider_username }}</span>
                </div>
            </div>

            <!-- Form -->
            <form @submit.prevent="submit" class="space-y-4">
                <div class="space-y-1.5">
                    <Label for="name">Your Name</Label>
                    <Input
                        id="name"
                        v-model="form.name"
                        type="text"
                        required
                        autocomplete="name"
                        placeholder="Your full name"
                    />
                    <InputError :message="form.errors.name" />
                </div>

                <div class="space-y-1.5">
                    <Label for="email">Email Address</Label>
                    <Input
                        id="email"
                        v-model="form.email"
                        type="email"
                        required
                        autocomplete="email"
                        placeholder="you@company.com"
                    />
                    <InputError :message="form.errors.email" />
                </div>

                <Button
                    type="submit"
                    class="w-full font-semibold"
                    :disabled="form.processing"
                >
                    <Spinner v-if="form.processing" />
                    <span>Complete & Access Dashboard</span>
                </Button>
            </form>

            <div class="text-center text-xs text-muted-foreground">
                By continuing, you agree to DMPilot's Terms of Service and Privacy Policy.
            </div>
        </div>
    </div>
</template>
