<template>
    <Head title="Log in" />

    <div class="flex min-h-screen items-center justify-center bg-gray-100 p-4">
        <div class="mx-auto w-full max-w-4xl">
            <div class="flex flex-col overflow-hidden rounded-xl bg-white shadow-md md:flex-row">
                <div class="flex w-full flex-col justify-center p-6 sm:p-8 md:w-1/2">
                    <div class="mb-6 text-center">
                        <div class="mx-auto mb-4 block flex items-center justify-center gap-2 sm:hidden">
                            <div
                                class="flex size-10 items-center justify-center rounded-lg bg-gradient-to-br from-green-500 to-emerald-600 text-white"
                            >
                                <AppLogoIcon class="size-6 fill-current" />
                            </div>
                            <span class="text-xl font-bold text-gray-800">Roomly</span>
                        </div>
                        <h2 class="text-xl font-bold text-gray-800 sm:text-2xl">Log in to your account</h2>
                        <p class="mt-2 text-sm text-gray-600 sm:text-base">Enter your email and password below to log in</p>
                    </div>

                    <div v-if="status" class="mb-4 text-center text-sm font-medium text-green-600">
                        {{ status }}
                    </div>

                    <Form
                        method="post"
                        :action="route('login')"
                        :reset-on-success="['password']"
                        v-slot="{ errors, processing }"
                        class="flex flex-col gap-6"
                    >
                        <div class="grid gap-4">
                            <div class="grid gap-2">
                                <Label for="email" class="text-sm font-bold text-gray-700"> Email address </Label>
                                <Input
                                    id="email"
                                    type="email"
                                    name="email"
                                    required
                                    autofocus
                                    autocomplete="email"
                                    placeholder="email@example.com"
                                    class="w-full rounded border px-3 py-2 text-gray-700 focus:ring-2 focus:ring-green-400 focus:outline-none"
                                />
                                <InputError :message="errors.email" />
                            </div>

                            <div class="grid gap-2">
                                <div class="flex items-center justify-between">
                                    <Label for="password" class="text-sm font-bold text-gray-700"> Password </Label>
                                    <TextLink
                                        v-if="canResetPassword"
                                        :href="route('password.request')"
                                        class="text-xs text-green-500 hover:underline sm:text-sm"
                                    >
                                        Forgot password?
                                    </TextLink>
                                </div>
                                <div class="relative">
                                    <Input
                                        id="password"
                                        :type="showPassword ? 'text' : 'password'"
                                        name="password"
                                        required
                                        autocomplete="current-password"
                                        placeholder="Password"
                                        class="w-full rounded border px-3 py-2 pr-10 text-gray-700 focus:ring-2 focus:ring-green-400 focus:outline-none"
                                    />
                                    <span
                                        class="absolute inset-y-0 right-0 flex cursor-pointer items-center pr-3 text-gray-600"
                                        @click="showPassword = !showPassword"
                                    >
                                        <i :class="showPassword ? 'far fa-eye-slash' : 'far fa-eye'"></i>
                                    </span>
                                </div>
                                <InputError :message="errors.password" />
                            </div>

                            <div class="flex items-center space-x-2">
                                <Checkbox id="remember" name="remember" />
                                <Label for="remember" class="text-sm text-gray-700"> Remember me </Label>
                            </div>

                            <Button
                                type="submit"
                                class="mt-2 w-full rounded-lg bg-gradient-to-r from-green-400 to-green-600 px-4 py-2 font-bold text-white hover:from-green-500 hover:to-green-700 focus:ring-2 focus:ring-green-400 focus:outline-none"
                                :disabled="processing"
                            >
                                <LoaderCircle v-if="processing" class="mr-2 inline h-4 w-4 animate-spin" />
                                Log in
                            </Button>
                        </div>

                        <div class="mt-4 text-center text-xs text-gray-600 sm:text-sm">
                            Don't have an account?
                            <a :href="route('register')" class="text-green-500 hover:underline"> Sign up </a>
                        </div>
                    </Form>
                </div>

                <div class="hidden items-center justify-center p-6 md:flex md:w-1/2" style="background-color: #79b51f">
                    <div class="text-center">
                        <img src="/img/roomly-mascot.svg" alt="Roomly Mascot" class="mx-auto h-72 object-contain lg:h-80" />
                        <h3 class="mt-4 text-lg font-bold text-white lg:text-2xl">Welcome Back!</h3>
                        <p class="text-sm text-white lg:text-base">Stay connected with our community</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup lang="ts">
import AppLogoIcon from '@/components/AppLogoIcon.vue';
import InputError from '@/components/InputError.vue';
import TextLink from '@/components/TextLink.vue';
import { Button } from '@/components/ui/button';
import { Checkbox } from '@/components/ui/checkbox';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Form, Head } from '@inertiajs/vue3';
import { LoaderCircle } from 'lucide-vue-next';
import { ref } from 'vue';

defineProps<{
    status?: string;
    canResetPassword: boolean;
}>();

const showPassword = ref(false);
</script>
