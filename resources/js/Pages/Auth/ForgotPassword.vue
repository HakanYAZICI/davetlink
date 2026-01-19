<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, useForm } from '@inertiajs/vue3';

defineProps({
    status: {
        type: String,
    },
});

const form = useForm({
    email: '',
});

const submit = () => {
    form.post(route('password.email'));
};
</script>

<template>
    <GuestLayout>
        <Head title="Şifremi Unuttum" />

        <div class="text-center mb-6">
            <h2 class="text-2xl font-bold text-gray-900 dark:text-gray-100">Şifrenizi mi Unuttunuz?</h2>
            <p class="text-sm text-gray-600 dark:text-gray-400 mt-2">
                Sorun değil. E-posta adresinizi girin, size şifrenizi sıfırlamanız için bir bağlantı gönderelim.
            </p>
        </div>

        <div v-if="status" class="mb-4 text-sm font-medium text-green-600 dark:text-green-400 bg-green-50 p-4 rounded-xl border border-green-200">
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

            <div class="mt-6">
                <PrimaryButton 
                    class="w-full justify-center py-3 text-base rounded-xl bg-rose-600 hover:bg-rose-700 focus:bg-rose-700 active:bg-rose-800 shadow-lg shadow-rose-500/20 transition-all hover:-translate-y-0.5" 
                    :class="{ 'opacity-25': form.processing }" 
                    :disabled="form.processing"
                >
                    Şifre Sıfırlama Bağlantısı Gönder
                </PrimaryButton>
            </div>
            
            <div class="mt-6 text-center text-sm text-gray-600 dark:text-gray-400">
                <Link :href="route('login')" class="text-rose-600 hover:text-rose-700 font-bold transition-colors">
                    Giriş Sayfasına Dön
                </Link>
            </div>
        </form>
    </GuestLayout>
</template>
