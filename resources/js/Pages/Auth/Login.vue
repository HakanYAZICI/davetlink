<script setup>
import Checkbox from '@/Components/Checkbox.vue';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

defineProps({
    canResetPassword: {
        type: Boolean,
    },
    status: {
        type: String,
    },
});

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

const submit = () => {
    form.post(route('login'), {
        onFinish: () => form.reset('password'),
    });
};

// Demo quick login functions
const loginAsAdmin = () => {
    form.email = 'admin@davetlink.tr';
    form.password = 'password';
    form.remember = true;
    submit();
};

const loginAsDealer = () => {
    form.email = 'bayi@davetlink.tr';
    form.password = 'password';
    form.remember = true;
    submit();
};
</script>

<template>
    <GuestLayout>
        <Head title="Giriş Yap" />

        <div class="text-center mb-6">
            <h2 class="text-2xl font-bold text-gray-900 dark:text-gray-100">Tekrar Hoşgeldiniz</h2>
            <p class="text-sm text-gray-600 dark:text-gray-400 mt-2">Hesabınıza giriş yapın ve davetiyelerinizi yönetin.</p>
        </div>

        <div v-if="status" class="mb-4 font-medium text-sm text-green-600">
            {{ status }}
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
                <InputLabel for="password" value="Şifre" />

                <TextInput
                    id="password"
                    type="password"
                    class="mt-1 block w-full rounded-xl border-gray-200 focus:border-rose-500 focus:ring-rose-500 bg-gray-50/50"
                    v-model="form.password"
                    required
                    autocomplete="current-password"
                    placeholder="••••••••"
                />

                <InputError class="mt-2" :message="form.errors.password" />
            </div>

            <div class="flex items-center justify-between mt-4">
                <label class="flex items-center">
                    <Checkbox name="remember" v-model:checked="form.remember" class="text-rose-600 focus:ring-rose-500 border-gray-300 rounded" />
                    <span class="ms-2 text-sm text-gray-600 dark:text-gray-400">Beni hatırla</span>
                </label>

                <Link
                    v-if="canResetPassword"
                    :href="route('password.request')"
                    class="text-sm text-rose-600 hover:text-rose-700 font-medium hover:underline"
                >
                    Şifremi Unuttum
                </Link>
            </div>

            <div class="mt-6">
                <PrimaryButton 
                    class="w-full justify-center py-3 text-base rounded-xl bg-rose-600 hover:bg-rose-700 focus:bg-rose-700 active:bg-rose-800 shadow-lg shadow-rose-500/20 transition-all hover:-translate-y-0.5" 
                    :class="{ 'opacity-25': form.processing }" 
                    :disabled="form.processing"
                >
                    Giriş Yap
                </PrimaryButton>
            </div>
            
            <div class="mt-6 text-center text-sm text-gray-600 dark:text-gray-400">
                Hesabınız yok mu? 
                <Link :href="route('register')" class="text-rose-600 hover:text-rose-700 font-bold transition-colors">
                    Hemen Üye Olun
                </Link>
            </div>

            <!-- Demo Quick Login Buttons -->
            <div class="mt-8 pt-6 border-t border-gray-200 dark:border-gray-700">
                <p class="text-center text-xs text-gray-500 dark:text-gray-400 mb-4">
                    🎯 Demo Hızlı Giriş
                </p>
                <div class="flex gap-3">
                    <button
                        type="button"
                        @click="loginAsAdmin"
                        :disabled="form.processing"
                        class="flex-1 py-2.5 px-4 text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 rounded-xl transition-all hover:-translate-y-0.5 shadow-lg shadow-indigo-500/20 disabled:opacity-50"
                    >
                        👨‍💼 Admin Girişi
                    </button>
                    <button
                        type="button"
                        @click="loginAsDealer"
                        :disabled="form.processing"
                        class="flex-1 py-2.5 px-4 text-sm font-medium text-white bg-emerald-600 hover:bg-emerald-700 rounded-xl transition-all hover:-translate-y-0.5 shadow-lg shadow-emerald-500/20 disabled:opacity-50"
                    >
                        🏪 Bayii Girişi
                    </button>
                </div>
            </div>
        </form>
    </GuestLayout>
</template>
