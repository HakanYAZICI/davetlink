<script setup>
import { Head, useForm } from '@inertiajs/vue3';

const props = defineProps({
    wizardData: Object,
    paymentFailed: Boolean,
    existingUser: Object, // { name, email } if user already exists
});

const form = useForm({
    password: '',
    password_confirmation: '',
});

const submit = () => {
    form.post(route('wizard.register'));
};
</script>

<template>
    <Head title="Hesap Oluştur" />

    <div class="min-h-screen bg-gradient-to-b from-rose-50 to-white">
        <!-- Progress Bar -->
        <div class="bg-white shadow-sm">
            <div class="max-w-lg mx-auto px-4 py-4">
                <div class="flex items-center gap-2 mb-2">
                    <span class="text-sm font-medium text-gray-600">Son Adım</span>
                </div>
                <div class="h-2 bg-gray-200 rounded-full overflow-hidden">
                    <div class="h-full w-full bg-gradient-to-r from-rose-500 to-pink-500 rounded-full"></div>
                </div>
            </div>
        </div>

        <div class="max-w-lg mx-auto px-4 py-8">
            <!-- Payment Failed Warning -->
            <div v-if="paymentFailed" class="mb-6 p-4 bg-yellow-50 border border-yellow-200 rounded-xl">
                <p class="text-yellow-800 font-medium">⚠️ Ödeme başarısız oldu</p>
                <p class="text-yellow-700 text-sm mt-1">Ücretsiz paket ile devam edebilirsiniz. Daha sonra paket yükseltme yapabilirsiniz.</p>
            </div>

            <!-- Header -->
            <div class="text-center mb-8">
                <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                </div>
                <h1 class="text-3xl font-bold text-gray-900 mb-2">Neredeyse Bitti!</h1>
                <p v-if="existingUser" class="text-gray-600">Telefon numaranız kayıtlı. Davetiyeniz hesabınıza eklenecek.</p>
                <p v-else class="text-gray-600">Hesabınızı oluşturmak için bir şifre belirleyin.</p>
            </div>

            <!-- Existing User Info -->
            <div v-if="existingUser" class="bg-blue-50 border border-blue-200 rounded-2xl p-6 mb-6">
                <div class="flex gap-3">
                    <div class="text-3xl">👋</div>
                    <div>
                        <h3 class="font-bold text-blue-900 mb-1">Hoş geldiniz, {{ existingUser.name }}!</h3>
                        <p class="text-blue-700 text-sm">{{ existingUser.email }} - Davetiyeniz mevcut hesabınıza eklenecek.</p>
                    </div>
                </div>
            </div>

            <!-- User Info Summary -->
            <div v-else class="bg-white rounded-2xl shadow-lg p-6 mb-6">
                <h3 class="font-bold text-gray-900 mb-4">Hesap Bilgileri</h3>
                
                <div class="space-y-3 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-500">Ad Soyad</span>
                        <span class="font-medium text-gray-900">{{ wizardData?.step1?.name }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Telefon</span>
                        <span class="font-medium text-gray-900">{{ wizardData?.step1?.phone }}</span>
                    </div>
                    <div v-if="wizardData?.step1?.email" class="flex justify-between">
                        <span class="text-gray-500">E-posta</span>
                        <span class="font-medium text-gray-900">{{ wizardData?.step1?.email }}</span>
                    </div>
                </div>
            </div>

            <!-- Password Form (only for new users) -->
            <form @submit.prevent="submit" class="space-y-6">
                <div v-if="!existingUser" class="bg-white rounded-2xl shadow-lg p-6">
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Şifre *</label>
                            <input 
                                v-model="form.password" 
                                type="password" 
                                placeholder="Minimum 8 karakter"
                                class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-rose-200"
                                required
                                minlength="8"
                            >
                            <p v-if="form.errors.password" class="text-red-500 text-sm mt-1">{{ form.errors.password }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Şifre Tekrar *</label>
                            <input 
                                v-model="form.password_confirmation" 
                                type="password" 
                                placeholder="Şifrenizi tekrar girin"
                                class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-rose-200"
                                required
                            >
                        </div>
                    </div>
                </div>

                <!-- Terms -->
                <div class="flex items-start gap-3">
                    <input type="checkbox" id="terms" required class="mt-1 w-4 h-4 rounded border-gray-300 text-rose-600 focus:ring-rose-500">
                    <label for="terms" class="text-sm text-gray-600">
                        <a href="/kullanim-kosullari" target="_blank" class="text-rose-600 hover:underline">Kullanım Koşulları</a> 
                        ve 
                        <a href="/gizlilik-politikasi" target="_blank" class="text-rose-600 hover:underline">Gizlilik Politikası</a>'nı 
                        okudum ve kabul ediyorum.
                    </label>
                </div>

                <!-- Submit -->
                <button 
                    type="submit"
                    :disabled="form.processing"
                    class="w-full py-4 bg-gradient-to-r from-green-500 to-emerald-500 text-white rounded-xl font-bold text-lg disabled:opacity-50 hover:shadow-lg active:scale-[0.98] transition-all"
                >
                    <span v-if="form.processing">{{ existingUser ? 'Ekleniyor...' : 'Oluşturuluyor...' }}</span>
                    <span v-else>{{ existingUser ? 'Davetiyeyi Hesabıma Ekle 🎉' : 'Hesabı Oluştur ve Davetiyeyi Gör 🎉' }}</span>
                </button>
            </form>
        </div>
    </div>
</template>
