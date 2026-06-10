<template>
    <Head title="Reset password" />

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
                        <h2 class="text-xl font-bold text-gray-800 sm:text-2xl">Reset your password</h2>
                        <p class="mt-2 text-sm text-gray-600 sm:text-base">Please enter your new password below</p>
                    </div>

                    <Form
                        method="post"
                        :action="route('password.store')"
                        :transform="(data) => ({ ...data, token, email })"
                        :reset-on-success="['password', 'password_confirmation']"
                        v-slot="{ errors, processing }"
                        class="flex flex-col gap-6"
                    >
                        <div class="grid gap-4">
                            <div class="grid gap-2">
                                <Label for="email" class="text-sm font-bold text-gray-700">Email</Label>
                                <Input
                                    id="email"
                                    type="email"
                                    name="email"
                                    v-model="inputEmail"
                                    readonly
                                    autocomplete="email"
                                    class="w-full rounded border bg-gray-100 px-3 py-2 text-gray-700"
                                />
                                <InputError :message="errors.email" />
                            </div>

                            <div class="grid gap-2">
                                <Label for="password" class="text-sm font-bold text-gray-700"> New Password </Label>
                                <Input
                                    id="password"
                                    type="password"
                                    name="password"
                                    autocomplete="new-password"
                                    required
                                    placeholder="Enter new password"
                                    class="w-full rounded border px-3 py-2 text-gray-700 focus:ring-2 focus:ring-green-400 focus:outline-none"
                                />
                                <InputError :message="errors.password" />
                            </div>

                            <div class="grid gap-2">
                                <Label for="password_confirmation" class="text-sm font-bold text-gray-700"> Confirm Password </Label>
                                <Input
                                    id="password_confirmation"
                                    type="password"
                                    name="password_confirmation"
                                    autocomplete="new-password"
                                    required
                                    placeholder="Confirm password"
                                    class="w-full rounded border px-3 py-2 text-gray-700 focus:ring-2 focus:ring-green-400 focus:outline-none"
                                />
                                <InputError :message="errors.password_confirmation" />
                            </div>

                            <Button
                                type="submit"
                                class="mt-2 w-full rounded-lg bg-gradient-to-r from-green-400 to-green-600 px-4 py-2 font-bold text-white hover:from-green-500 hover:to-green-700 focus:ring-2 focus:ring-green-400 focus:outline-none"
                                :disabled="processing"
                            >
                                <LoaderCircle v-if="processing" class="mr-2 inline h-4 w-4 animate-spin" />
                                Reset password
                            </Button>
                        </div>
                    </Form>
                </div>

                <div class="hidden items-center justify-center p-6 md:flex md:w-1/2" style="background-color: #79b51f">
                    <div class="text-center">
                        <img src="/img/roomly-mascot.svg" alt="Roomly Mascot" class="mx-auto h-72 object-contain lg:h-80" />
                        <h3 class="mt-4 text-lg font-bold text-white lg:text-2xl">Reset Password</h3>
                        <p class="text-sm text-white lg:text-base">Secure your account with a new password</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup lang="ts">
import AppLogoIcon from '@/components/AppLogoIcon.vue';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Form, Head } from '@inertiajs/vue3';
import { LoaderCircle } from 'lucide-vue-next';
import { ref } from 'vue';

const props = defineProps<{
    token: string;
    email: string;
}>();

const inputEmail = ref(props.email);
</script>
