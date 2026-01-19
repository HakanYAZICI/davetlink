<script setup>
import { Head, useForm, router } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps({
    wizardData: Object,
});

const eventTypes = [
    { id: 'dugun', name: 'Düğün', icon: '💒', color: 'rose' },
    { id: 'nisan', name: 'Nişan', icon: '💍', color: 'amber' },
    { id: 'kina', name: 'Kına', icon: '💃', color: 'red' },
    { id: 'bekarliga-veda', name: 'Bekarlığa Veda', icon: '🍾', color: 'purple' },
];

const form = useForm({
    event_type: props.wizardData?.step1?.event_type || '',
    name: props.wizardData?.step1?.name || '',
    phone: props.wizardData?.step1?.phone || '',
});

const otpSent = ref(false);
const otpVerified = ref(false);
const otpCode = ref('');
const otpLoading = ref(false);
const otpError = ref('');
const otpSuccess = ref('');

const sendOtp = async () => {
    if (!form.phone || form.phone.length < 10) {
        otpError.value = 'Geçerli bir telefon numarası giriniz.';
        return;
    }
    
    otpLoading.value = true;
    otpError.value = '';
    
    try {
        const response = await fetch(route('wizard.send-otp'), {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content,
            },
            body: JSON.stringify({ phone: form.phone }),
        });
        const data = await response.json();
        
        if (data.success) {
            otpSent.value = true;
            otpSuccess.value = data.message;
        } else {
            otpError.value = data.message;
        }
    } catch (e) {
        otpError.value = 'Bir hata oluştu. Lütfen tekrar deneyin.';
    }
    otpLoading.value = false;
};

const verifyOtp = async () => {
    if (otpCode.value.length !== 6) {
        otpError.value = '6 haneli doğrulama kodunu giriniz.';
        return;
    }
    
    otpLoading.value = true;
    otpError.value = '';
    
    try {
        const response = await fetch(route('wizard.verify-otp'), {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content,
            },
            body: JSON.stringify({ phone: form.phone, code: otpCode.value }),
        });
        const data = await response.json();
        
        if (data.success) {
            otpVerified.value = true;
            otpSuccess.value = data.message;
        } else {
            otpError.value = data.message;
        }
    } catch (e) {
        otpError.value = 'Doğrulama başarısız.';
    }
    otpLoading.value = false;
};

const submit = () => {
    if (!otpVerified.value) {
        otpError.value = 'Lütfen önce telefonunuzu doğrulayın.';
        return;
    }
    form.post(route('wizard.step1'));
};
</script>

<template>
    <Head title="Davetiye Oluştur - Adım 1" />

    <div class="min-h-screen bg-gradient-to-b from-rose-50 to-white">
        <!-- Progress Bar -->
        <div class="bg-white shadow-sm">
            <div class="max-w-lg mx-auto px-4 py-4">
                <div class="flex items-center gap-2 mb-2">
                    <span class="text-sm font-medium text-gray-600">Adım 1/4</span>
                </div>
                <div class="h-2 bg-gray-200 rounded-full overflow-hidden">
                    <div class="h-full w-1/4 bg-gradient-to-r from-rose-500 to-pink-500 rounded-full"></div>
                </div>
            </div>
        </div>

        <div class="max-w-lg mx-auto px-4 py-8">
            <!-- Header -->
            <div class="text-center mb-8">
                <h1 class="text-3xl font-bold text-gray-900 mb-2">Davetiyenizi Oluşturun</h1>
                <p class="text-gray-600">Önce davetiye türünü seçin ve bilgilerinizi girin.</p>
            </div>

            <form @submit.prevent="submit" class="space-y-6">
                <!-- Event Type Selection -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-3">Davetiye Türü</label>
                    <div class="grid grid-cols-2 gap-3">
                        <label v-for="type in eventTypes" :key="type.id" class="cursor-pointer">
                            <input type="radio" v-model="form.event_type" :value="type.id" class="peer sr-only">
                            <div :class="[
                                'p-4 rounded-2xl border-2 text-center transition-all',
                                form.event_type === type.id 
                                    ? 'border-rose-500 bg-rose-50 shadow-lg shadow-rose-100' 
                                    : 'border-gray-200 hover:border-gray-300'
                            ]">
                                <div class="text-4xl mb-2">{{ type.icon }}</div>
                                <div class="font-bold text-gray-900">{{ type.name }}</div>
                            </div>
                        </label>
                    </div>
                    <p v-if="form.errors.event_type" class="text-red-500 text-sm mt-1">{{ form.errors.event_type }}</p>
                </div>

                <!-- Name -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Adınız Soyadınız *</label>
                    <input 
                        v-model="form.name" 
                        type="text" 
                        placeholder="Örn: Ayşe Yılmaz"
                        class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-rose-200 focus:border-rose-400 transition-colors"
                        required
                    >
                    <p v-if="form.errors.name" class="text-red-500 text-sm mt-1">{{ form.errors.name }}</p>
                </div>

                <!-- Phone with OTP -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Telefon Numarası *</label>
                    <div class="flex gap-2">
                        <input 
                            v-model="form.phone" 
                            type="tel" 
                            placeholder="5XX XXX XX XX"
                            :disabled="otpVerified"
                            class="flex-1 px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-rose-200 focus:border-rose-400 transition-colors disabled:bg-gray-100"
                            required
                        >
                        <button 
                            v-if="!otpVerified"
                            type="button" 
                            @click="sendOtp"
                            :disabled="otpLoading || otpSent"
                            class="px-4 py-3 bg-rose-500 text-white rounded-xl font-medium hover:bg-rose-600 disabled:opacity-50 transition-colors whitespace-nowrap"
                        >
                            {{ otpLoading ? '...' : (otpSent ? 'Gönderildi' : 'Kod Gönder') }}
                        </button>
                        <div v-else class="px-4 py-3 bg-green-100 text-green-700 rounded-xl font-medium flex items-center gap-2">
                            ✓ Doğrulandı
                        </div>
                    </div>
                    <p v-if="form.errors.phone" class="text-red-500 text-sm mt-1">{{ form.errors.phone }}</p>
                </div>

                <!-- OTP Input -->
                <div v-if="otpSent && !otpVerified" class="bg-gray-50 p-4 rounded-xl">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Doğrulama Kodu</label>
                    <div class="flex gap-2">
                        <input 
                            v-model="otpCode"
                            type="text"
                            maxlength="6"
                            placeholder="6 haneli kod"
                            class="flex-1 px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-rose-200 focus:border-rose-400 text-center text-xl tracking-widest font-mono"
                        >
                        <button 
                            type="button"
                            @click="verifyOtp"
                            :disabled="otpLoading"
                            class="px-6 py-3 bg-green-500 text-white rounded-xl font-medium hover:bg-green-600 disabled:opacity-50 transition-colors"
                        >
                            {{ otpLoading ? '...' : 'Doğrula' }}
                        </button>
                    </div>
                    <p class="text-sm text-gray-500 mt-2">SMS ile gönderilen 6 haneli kodu giriniz.</p>
                </div>

                <!-- Error/Success Messages -->
                <p v-if="otpError" class="text-red-500 text-sm bg-red-50 p-3 rounded-xl">{{ otpError }}</p>
                <p v-if="otpSuccess && !otpError" class="text-green-600 text-sm bg-green-50 p-3 rounded-xl">{{ otpSuccess }}</p>



                <!-- Submit -->
                <button 
                    type="submit"
                    :disabled="form.processing || !otpVerified || !form.event_type"
                    class="w-full py-4 bg-gradient-to-r from-rose-500 to-pink-500 text-white rounded-xl font-bold text-lg disabled:opacity-50 hover:shadow-lg active:scale-[0.98] transition-all"
                >
                    Devam Et →
                </button>

                <p class="text-center text-sm text-gray-500">
                    Zaten hesabınız var mı? 
                    <a :href="route('login')" class="text-rose-600 font-medium hover:underline">Giriş Yap</a>
                </p>
            </form>
        </div>
    </div>
</template>
