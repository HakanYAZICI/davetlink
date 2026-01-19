<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const form = useForm({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
});

const submit = () => {
    form.post(route('register'), {
        onFinish: () => form.reset('password', 'password_confirmation'),
    });
};
</script>

<template>
    <GuestLayout>
        <Head title="Üye Ol" />

        <div class="text-center mb-6">
            <h2 class="text-2xl font-bold text-gray-900 dark:text-gray-100">Hesap Oluşturun</h2>
            <p class="text-sm text-gray-600 dark:text-gray-400 mt-2">Hemen ücretsiz üye olun ve davetiyelerinizi tasarlamaya başlayın.</p>
        </div>

        <form @submit.prevent="submit">
            <div>
                <InputLabel for="name" value="Ad Soyad" />

                <TextInput
                    id="name"
                    type="text"
                    class="mt-1 block w-full rounded-xl border-gray-200 focus:border-rose-500 focus:ring-rose-500 bg-gray-50/50"
                    v-model="form.name"
                    required
                    autofocus
                    autocomplete="name"
                    placeholder="Adınız Soyadınız"
                />

                <InputError class="mt-2" :message="form.errors.name" />
            </div>

            <div class="mt-4">
                <InputLabel for="email" value="E-posta Adresi" />

                <TextInput
                    id="email"
                    type="email"
                    class="mt-1 block w-full rounded-xl border-gray-200 focus:border-rose-500 focus:ring-rose-500 bg-gray-50/50"
                    v-model="form.email"
                    required
                    autocomplete="username"
                    placeholder="ornek@email.com"
                />

                <InputError class="mt-2" :message="form.errors.email" />
            </div>

            <div class="mt-4">
                <InputLabel for="password" value="Şifre" />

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
                <InputLabel for="password_confirmation" value="Şifre Tekrarı" />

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
                    Üye Ol
                </PrimaryButton>
            </div>

            <div class="mt-6 text-center text-sm text-gray-600 dark:text-gray-400">
                Zaten hesabınız var mı?
                <Link
                    :href="route('login')"
                    class="text-rose-600 hover:text-rose-700 font-bold transition-colors"
                >
                    Giriş Yap
                </Link>
            </div>
        </form>
    </GuestLayout>
</template>
