<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, useForm } from '@inertiajs/vue3';

const props = defineProps({
    email: {
        type: String,
        required: true,
    },
    token: {
        type: String,
        required: true,
    },
});

const form = useForm({
    token: props.token,
    email: props.email,
    password: '',
    password_confirmation: '',
});

const submit = () => {
    form.post(route('password.store'), {
        onFinish: () => form.reset('password', 'password_confirmation'),
    });
};
</script>

<template>
    <GuestLayout>
        <Head title="Şifre Sıfırla" />

        <div class="text-center mb-6">
            <h2 class="text-2xl font-bold text-gray-900 dark:text-gray-100">Yeni Şifrenizi Belirleyin</h2>
            <p class="text-sm text-gray-600 dark:text-gray-400 mt-2">Lütfen hesabınız için yeni bir güvenli şifre belirleyin.</p>
        </div>

        <form @submit.prevent="submit">
            <div>
                <InputLabel for="email" value="E-posta Adresi" />

                <TextInput
                    id="email"
                    type="email"
                    class="mt-1 block w-full rounded-xl border-gray-200 focus:border-rose-500 focus:ring-rose-500 bg-gray-50/50"
                    v-model="form.email"
                    required
                    autofocus
                    autocomplete="username"
                    placeholder="ornek@email.com"
                />

                <InputError class="mt-2" :message="form.errors.email" />
            </div>

            <div class="mt-4">
                <InputLabel for="password" value="Yeni Şifre" />

                <TextInput
                    id="password"
                    type="password"
                    class="mt-1 block w-full rounded-xl border-gray-200 focus:border-rose-500 focus:ring-rose-500 bg-gray-50/50"
                    v-model="form.password"
                    required
                    autocomplete="new-password"
                    placeholder="••••••••"
                />

                <InputError class="mt-2" :message="form.errors.password" />
            </div>

            <div class="mt-4">
                <InputLabel for="password_confirmation" value="Yeni Şifre Tekrarı" />

                <TextInput
                    id="password_confirmation"
                    type="password"
                    class="mt-1 block w-full rounded-xl border-gray-200 focus:border-rose-500 focus:ring-rose-500 bg-gray-50/50"
                    v-model="form.password_confirmation"
                    required
                    autocomplete="new-password"
                    placeholder="••••••••"
                />

                <InputError class="mt-2" :message="form.errors.password_confirmation" />
            </div>

            <div class="mt-6">
                <PrimaryButton 
                    class="w-full justify-center py-3 text-base rounded-xl bg-rose-600 hover:bg-rose-700 focus:bg-rose-700 active:bg-rose-800 shadow-lg shadow-rose-500/20 transition-all hover:-translate-y-0.5" 
                    :class="{ 'opacity-25': form.processing }" 
                    :disabled="form.processing"
                >
                    Şifreyi Sıfırla
                </PrimaryButton>
            </div>
        </form>
    </GuestLayout>
</template>
