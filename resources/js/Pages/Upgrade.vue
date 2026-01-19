<script setup>
import { Head, useForm, Link } from '@inertiajs/vue3';
import { ref, watch } from 'vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

const props = defineProps({
    packages: Array,
    currentPlan: String,
    paymentToken: String,
});

const selectedPackage = ref(null);
const showPayment = ref(false);

const form = useForm({
    package_id: null,
    payment_method: 'paytr',
});

const showPayTRIframe = ref(!!props.paymentToken);
const isProcessing = ref(false);

// Watch for token changes
watch(() => props.paymentToken, (token) => {
    if (token) {
        showPayTRIframe.value = true;
        showPayment.value = true;
    }
});

const selectPackage = (pkg) => {
    selectedPackage.value = pkg;
    form.package_id = pkg.id;
    showPayment.value = true;
};

const processPayment = () => {
    if (!form.package_id) {
        return;
    }
    
    isProcessing.value = true;
    form.post(route('upgrade.process'), {
        preserveScroll: true,
        onSuccess: () => {
            isProcessing.value = false;
        },
        onError: () => {
            isProcessing.value = false;
        }
    });
};

const bankDetails = {
    bank: 'Ziraat Bankası',
    recipient: 'Davetlink Teknoloji A.Ş.',
    iban: 'TR12 3456 7890 1234 5678 9012 34',
};
</script>

<template>
    <Head title="Paket Yükselt" />

    <AuthenticatedLayout>
        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <!-- Header -->
                <div class="text-center mb-12">
                    <h1 class="text-4xl font-bold text-gray-900 mb-4">📈 Paketinizi Yükseltin</h1>
                    <p class="text-lg text-gray-600">Daha fazla özellik ve sınırsız davetiye için premium paketlere geçin</p>
                    <p v-if="currentPlan" class="mt-2 text-sm text-gray-500">
                        Mevcut Paketiniz: <span class="font-semibold">{{ currentPlan }}</span>
                    </p>
                </div>

                <!-- Package Selection -->
                <div v-if="!showPayment" class="grid md:grid-cols-3 gap-8 mb-12">
                    <div v-for="pkg in packages" :key="pkg.id"
                         class="bg-white rounded-2xl shadow-lg p-8 relative hover:shadow-xl transition-shadow border-2 border-transparent hover:border-rose-500 cursor-pointer"
                         @click="selectPackage(pkg)">
                        
                        <div v-if="pkg.slug === 'premium'" class="absolute -top-4 left-1/2 transform -translate-x-1/2">
                            <span class="bg-gradient-to-r from-rose-500 to-pink-500 text-white px-4 py-1 rounded-full text-sm font-bold">
                                En Popüler
                            </span>
                        </div>

                        <div class="text-center mb-6">
                            <h3 class="text-2xl font-bold text-gray-900 mb-2">{{ pkg.name }}</h3>
                            <div class="flex items-baseline justify-center gap-2">
                                <span class="text-4xl font-bold text-rose-600">₺{{ pkg.price }}</span>
                                <span class="text-gray-500">/aylık</span>
                            </div>
                        </div>

                        <p class="text-gray-600 text-center mb-6">{{ pkg.description }}</p>

                        <button class="w-full py-3 bg-gradient-to-r from-rose-500 to-pink-500 text-white rounded-xl font-bold hover:from-rose-600 hover:to-pink-600 transition-all">
                            Bu Paketi Seç
                        </button>
                    </div>
                </div>

                <!-- Payment Section -->
                <div v-else class="max-w-lg mx-auto">
                    <div class="bg-white rounded-2xl shadow-lg p-8">
                        <!-- Selected Package Summary -->
                        <div class="mb-6 pb-6 border-b">
                            <h3 class="font-bold text-xl text-gray-900 mb-4">Seçilen Paket</h3>
                            <div class="flex justify-between items-center">
                                <div>
                                    <p class="font-bold text-lg">{{ selectedPackage?.name }}</p>
                                    <p class="text-sm text-gray-500">{{ selectedPackage?.description }}</p>
                                </div>
                                <p class="text-2xl font-bold text-rose-600">₺{{ selectedPackage?.price }}</p>
                            </div>
                        </div>

                        <!-- Payment Method Selection -->
                        <div class="mb-6">
                            <h3 class="font-bold text-gray-900 mb-4">Ödeme Yöntemi</h3>
                            <div class="flex gap-4">
                                <button 
                                    @click="form.payment_method = 'paytr'"
                                    :class="`flex-1 py-3 rounded-lg font-medium transition-colors ${
                                        form.payment_method === 'paytr' 
                                            ? 'bg-rose-500 text-white' 
                                            : 'bg-gray-100 text-gray-700 hover:bg-gray-200'
                                    }`">
                                    💳 Kredi Kartı
                                </button>
                                <button 
                                    @click="form.payment_method = 'bank_transfer'"
                                    :class="`flex-1 py-3 rounded-lg font-medium transition-colors ${
                                        form.payment_method === 'bank_transfer' 
                                            ? 'bg-rose-500 text-white' 
                                            : 'bg-gray-100 text-gray-700 hover:bg-gray-200'
                                    }`">
                                    🏦 Havale/EFT
                                </button>
                            </div>
                        </div>

                        <!-- PayTR Iframe -->
                        <div v-if="form.payment_method === 'paytr' && showPayTRIframe && paymentToken" class="mb-6">
                            <iframe 
                                :src="`https://www.paytr.com/odeme/guvenli/${paymentToken}`" 
                                frameborder="0" 
                                scrolling="no"
                                style="width: 100%; min-height: 600px;"
                            ></iframe>
                        </div>

                        <!-- Bank Transfer Info -->
                        <div v-else-if="form.payment_method === 'bank_transfer'" class="mb-6 space-y-3">
                            <div class="p-4 bg-gray-50 rounded-lg">
                                <p class="text-xs text-gray-500 uppercase mb-1">Banka</p>
                                <p class="font-bold">{{ bankDetails.bank }}</p>
                            </div>
                            <div class="p-4 bg-gray-50 rounded-lg">
                                <p class="text-xs text-gray-500 uppercase mb-1">Alıcı</p>
                                <p class="font-bold">{{ bankDetails.recipient }}</p>
                            </div>
                            <div class="p-4 bg-gray-50 rounded-lg cursor-pointer" @click="navigator.clipboard.writeText(bankDetails.iban)">
                                <p class="text-xs text-gray-500 uppercase mb-1">IBAN (Tıklayıp Kopyala)</p>
                                <p class="font-mono font-bold break-all">{{ bankDetails.iban }}</p>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <button 
                            @click="processPayment"
                            :disabled="isProcessing"
                            class="w-full py-4 bg-gradient-to-r from-rose-500 to-pink-500 text-white rounded-xl font-bold text-lg hover:from-rose-600 hover:to-pink-600 disabled:opacity-50 transition-all">
                            <span v-if="isProcessing">İşleniyor...</span>
                            <span v-else>
                                {{ form.payment_method === 'paytr' ? `₺${selectedPackage?.price} Güvenli Öde` : 'Ödemeyi Yaptım / Bildir' }}
                            </span>
                        </button>

                        <button 
                            @click="showPayment = false; selectedPackage = null"
                            class="w-full mt-3 py-3 bg-gray-100 text-gray-700 rounded-xl font-medium hover:bg-gray-200 transition-colors">
                            ← Paketlere Geri Dön
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
